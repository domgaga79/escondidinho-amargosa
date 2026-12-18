<?php
require_once __DIR__ . '/inc/session.php';
include_once '../config/Database.php';
include_once '../class/Produto.php';
include_once '../class/Categoria.php';
include_once '../class/Admin.php';

$database = new Database();
$db = $database->getConexao(); // A conexão agora está nesta variável $db
$categoria = new Categoria($db);
$produto = new Produto($db);
$admin = new Admin($db);

if (!$admin->loggedIn()) {
    header("Location: login.php");
    exit();
}

// Funções de suporte
function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function money_br($v) { return number_format((float)$v, 2, ',', '.'); }

// 1. FILTROS
$today = new DateTime('today');
$dStartObj = clone $today;
$dStartObj->modify('-6 days');
$defaultStart = $dStartObj->format('Y-m-d');
$defaultEnd   = $today->format('Y-m-d');

$start = isset($_GET['start']) ? $_GET['start'] : $defaultStart;
$end   = isset($_GET['end']) ? $_GET['end'] : $defaultEnd;
$isPrint = isset($_GET['print']) ? (int)$_GET['print'] : 0;

if (isset($_GET['filtrar'])) {
    $includeDelivery = isset($_GET['delivery']) ? 1 : 0;
} else {
    $includeDelivery = 1; 
}

$DELIVERY_FEE = 6.00; 
$startDT = $start . " 00:00:00";
$endDT   = $end   . " 23:59:59";

// 2. SQL UNIFICADO (PDV + DIGITAL)
// Observação: os nomes dos bancos abaixo vêm dos .sql anexados.
// - PDV: bacuridi_brabo_pontodevenda (tabelas venda, venda_fiado, produto)
// - Digital: bacuridi_braboacai (tabela pedidosvendas)
$sqlView = "(
    SELECT
        'Balcão'  AS origem,
        v.data_venda AS data_movimento,
        p.descricao  AS produto,
        v.qte        AS qtd,
        (v.valor_venda * v.qte) AS valor_total,
        v.id_venda   AS pedido_id
    FROM bacuridi_brabo_pontodevenda.venda v
    INNER JOIN bacuridi_brabo_pontodevenda.produto p
        ON v.id_produto = p.id
    WHERE v.data_venda BETWEEN '$startDT' AND '$endDT'

    UNION ALL

    SELECT
        'Fiado' AS origem,
        vf.data_venda_fiado AS data_movimento,
        p.descricao  AS produto,
        vf.qte       AS qtd,
        (vf.valor_venda * vf.qte) AS valor_total,
        vf.id_venda_fiado AS pedido_id
    FROM bacuridi_brabo_pontodevenda.venda_fiado vf
    INNER JOIN bacuridi_brabo_pontodevenda.produto p
        ON vf.id_produto = p.id
    WHERE vf.data_venda_fiado BETWEEN '$startDT' AND '$endDT'

    UNION ALL

    SELECT
        'Digital' AS origem,
        pv.order_date AS data_movimento,
        pv.name       AS produto,
        pv.quantity   AS qtd,
        (pv.price * pv.quantity) AS valor_total,
        pv.order_id   AS pedido_id
    FROM bacuridi_braboacai.pedidosvendas pv
    WHERE pv.order_date BETWEEN '$startDT' AND '$endDT'
) AS Unificado";

// --- CORREÇÃO: Usando $db no lugar de $con ---

// Dados Diários
$sqlDiario = "SELECT DATE(data_movimento) AS dia, COUNT(DISTINCT CASE WHEN origem = 'Digital' THEN pedido_id END) AS qtd_pedidos_digital, SUM(valor_total) AS faturamento_itens FROM $sqlView GROUP BY DATE(data_movimento) ORDER BY dia ASC";
$res = $db->query($sqlDiario);
$byDay = array();
if($res){ while ($r = $res->fetch_assoc()) { $byDay[$r['dia']] = array('pedidos_digital' => (int)$r['qtd_pedidos_digital'], 'fat_itens' => (float)$r['faturamento_itens']); } }

$labels = array(); $revenueTotalDay = array();
$cursor = new DateTime($start);
$endObj = new DateTime($end);
while ($cursor <= $endObj) {
    $d = $cursor->format('Y-m-d');
    $labels[] = $cursor->format('d/m');
    $pedsDig = isset($byDay[$d]) ? $byDay[$d]['pedidos_digital'] : 0;
    $fatItens = isset($byDay[$d]) ? $byDay[$d]['fat_itens'] : 0.0;
    $taxaDev = $includeDelivery ? ($pedsDig * $DELIVERY_FEE) : 0;
    $revenueTotalDay[] = (float)$fatItens + $taxaDev;
    $cursor->modify('+1 day');
}

// KPIs
$resKPI = $db->query("SELECT COUNT(DISTINCT CONCAT(origem,'-',pedido_id)) AS total_transacoes, SUM(qtd) AS total_qtd, SUM(valor_total) AS fat_prod, SUM(CASE WHEN origem = 'Fiado' THEN valor_total ELSE 0 END) AS tot_fiado, COUNT(DISTINCT CASE WHEN origem = 'Digital' THEN pedido_id END) AS tot_dig FROM $sqlView");
$kpi = $resKPI->fetch_assoc();
$faturamentoFinal = (float)$kpi['fat_prod'] + ($includeDelivery ? ($kpi['tot_dig'] * $DELIVERY_FEE) : 0);

// Top Produtos
$topProdutos = array();
$resTop = $db->query("SELECT produto, SUM(qtd) as qtd_total, SUM(valor_total) as valor_total FROM $sqlView GROUP BY produto ORDER BY valor_total DESC LIMIT 10");
if($resTop){ while ($r = $resTop->fetch_assoc()) { $topProdutos[] = $r; } }

// Mix Origem
$mixOrigem = array();
$resOri = $db->query("SELECT origem, COUNT(DISTINCT pedido_id) AS num_vendas, SUM(valor_total) AS total_itens FROM $sqlView GROUP BY origem ORDER BY total_itens DESC");
if($resOri){ while ($r = $resOri->fetch_assoc()) { $mixOrigem[] = $r; } }

// Cabeçalhos do sistema
include('../inc/header.php');
include('./inc/nav.php'); 
?>

<style>
  /* ===========================
     BASE / LAYOUT
     =========================== */
  body{
    background-image: url(../../images/bg_acai.png);
    background-repeat: repeat-y;
    background-size: 100%;
    background-color: #000;
    font-family: 'Inter', sans-serif;
  }

  div#offcanvasDarkNavbar{ background-color: #2e0635 !important; }

  a.nav-link{ font-weight: 500; }
  a.nav-link:hover{ color:#fff; }

  .dash-wrap{
    width: 95%;
    margin: 20px auto;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 0 20px rgba(0,0,0,0.45);
    padding: 18px;
    min-height: 75vh;
  }

  .dash-head{
    display:flex;
    justify-content:space-between;
    align-items:center;
    flex-wrap:wrap;
    gap: 12px;
    margin-bottom: 14px;
  }

  .dash-title{
    margin: 0;
    font-weight: 700None;
    color:#2e0635;
    letter-spacing: .2px;
    display:flex;
    align-items:center;
    gap:10px;
  }

  .dash-actions{
    display:flex;
    gap:10px;
    flex-wrap:wrap;
    align-items:center;
    justify-content:flex-end;
  }

/* Botões médios (menores sem ficar pequenos demais) */
.btn-acao{
  font-size: .95rem;   /* ~15px */
  padding: 8px 12px;   /* altura e largura equilibradas */
  border-radius: 9px;
  line-height: 1.15;
}

.filters .btn{
  font-size: .95rem;
  padding: 8px 12px;
  border-radius: 9px;
  line-height: 1.15;
}



  /* ===========================
     FILTROS
     =========================== */
  .filters{
    display:flex;
    gap:10px;
    flex-wrap:wrap;
    align-items:end;
    margin: 12px 0 16px;
    padding: 12px;
    border: 1px solid #eee;
    border-radius: 12px;
    background: #fafafa;
  }

  .filters label{
    font-size: .85rem;
    font-weight: 600;
    color:#444;
    margin-bottom: 6px;
  }

  .filters .fitem{
    display:flex;
    flex-direction:column;
    min-width: 160px;
  }

  .filters input[type="date"]{
    border-radius: 10px;
    padding: 10px;
    border: 1px solid #ddd;
    font-weight: 500;
  }

  .filters .check{
    display:flex;
    align-items:center;
    gap:8px;
    padding: 10px 0;
    font-weight: 600;
    color:#444;
    user-select:none;
  }

  /* ===========================
     KPIs
     =========================== */
  .kpis{
    display:grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 12px;
    margin-bottom: 14px;
  }

  .kpi{
    border: 1px solid #eee;
    border-radius: 14px;
    padding: 14px;
    background: #fff;
    box-shadow: 0 6px 14px rgba(0,0,0,.06);
  }

  .kpi .label{
    font-size: .82rem;
    font-weight: 700None;
    color:#666;
    text-transform: uppercase;
    letter-spacing:.3px;
  }

  .kpi .value{
    font-size: 1.35rem;
    font-weight: 700None;
    color:#2e0635;
    margin-top: 4px;
    line-height: 1.1;
  }

  .kpi .sub{
    font-size:.85rem;
    color:#777;
    margin-top: 6px;
    font-weight: 600;
  }

  /* ===========================
     GRID / CARDS
     =========================== */
  .grid{
    display:grid;
    grid-template-columns: 2fr 1fr;
    gap: 12px;
  }

  .card{
    border: 1px solid #eee;
    border-radius: 14px;
    padding: 14px;
    background: #fff;
    box-shadow: 0 6px 14px rgba(0,0,0,.06);
  }

  .card h6{
    margin: 0 0 10px;
    font-weight: 700None;
    color:#2e0635;
  }

  /* ===========================
     TABELAS
     =========================== */
  table{
    width:100%;
    border-collapse: collapse;
    table-layout: fixed;
  }

  th, td{
    border:1px solid #eee;
    padding:8px;
    word-wrap: break-word;
  }

  th{
    background:#2e0635;
    color:#fff;
    font-size: .85rem;
    font-weight: 700None;
  }

  td{
    font-size: .92rem;
    color:#333;
  }

  .muted{
    color:#777;
    font-weight:600;
    font-size:.9rem;
  }

  /* ===========================
     RESPONSIVO
     =========================== */
  @media (max-width: 1100px){
    .kpis{ grid-template-columns: repeat(2,1fr); }
    .grid{ grid-template-columns: 1fr; }
  }

  @media (max-width: 520px){
    .kpis{ grid-template-columns: 1fr; }
    .filters .fitem{ min-width: 100%; }
  }

  /* ===========================
     PRINT
     =========================== */
  @media print{
    body{ background:#fff !important; }

    /* Esconde navegação e controles */
    #offcanvasDarkNavbar,
    .navbar,
    .offcanvas,
    .dash-actions,
    .filters,
    .filters .btn,
    .no-print{
      display:none !important;
    }

    .dash-wrap{
      width: 100% !important;
      margin:0 !important;
      box-shadow:none !important;
      border-radius:0 !important;
      padding: 0 !important;
      min-height: auto !important;
    }

    .card{ box-shadow:none !important; }

    /* Evita imprimir URLs */
    a[href]:after{ content:""; }
  }
</style>


<div class="dash-wrap">
    <div class="dash-head">
        <h3 class="dash-title">📊 Painel Unificado Brabo Açaí</h3>
        <div class="dash-actions no-print">
            <a class="btn btn-dark btn-acao" href="index.php"><i class="bi bi-arrow-left"></i> Voltar</a>
            <a class="btn btn-danger btn-acao" href="<?php echo basename($_SERVER['PHP_SELF']); ?>?start=<?php echo $start; ?>&end=<?php echo $end; ?>&delivery=<?php echo $includeDelivery; ?>&filtrar=1&print=1" target="_blank">
                <i class="bi bi-file-earmark-pdf"></i> Exportar PDF
            </a>
            <button class="btn btn-success btn-acao" onclick="window.print()"><i class="bi bi-printer"></i> Imprimir</button>
        </div>
    </div>

    <form class="filters no-print" method="get">
        <div class="fitem"><label>Data inicial</label><input type="date" name="start" value="<?php echo e($start); ?>"></div>
        <div class="fitem"><label>Data final</label><input type="date" name="end" value="<?php echo e($end); ?>"></div>
        <div class="fitem">
            <label>&nbsp;</label>
            <div class="check">
                <input type="checkbox" id="delivery" name="delivery" value="1" <?php echo $includeDelivery ? 'checked' : ''; ?>>
                <label for="delivery" style="margin:0; cursor:pointer;">Incluir Taxas</label>
            </div>
        </div>
        <div class="fitem"><button type="submit" name="filtrar" value="1" class="btn btn-primary btn-acao">Filtrar</button></div>
    </form>

    <div class="kpis">
        <div class="kpi"><div class="label">Faturamento Total</div><div class="value">R$ <?php echo money_br($faturamentoFinal); ?></div></div>
        <div class="kpi"><div class="label">Vendas (Qtd)</div><div class="value"><?php echo $kpi['total_transacoes']; ?></div></div>
        <div class="kpi"><div class="label">Itens Vendidos</div><div class="value"><?php echo (int)$kpi['total_qtd']; ?></div></div>
        <div class="kpi"><div class="label" style="color:#ef4444;">Total Fiado</div><div class="value" style="color:#ef4444;">R$ <?php echo money_br($kpi['tot_fiado']); ?></div></div>
    </div>

    <div class="grid">
        <div class="card"><h6>Desempenho Diário</h6><canvas id="chartFin" height="110"></canvas></div>
        <div class="card"><h6>Mix por Origem</h6><canvas id="chartOri" height="180"></canvas></div>
        <div class="card" style="grid-column: 1/-1;">
            <h6>Top 10 Produtos</h6>
            <table>
                <thead><tr><th>Produto</th><th>Qtd</th><th>Faturamento</th></tr></thead>
                <tbody>
                    <?php foreach($topProdutos as $p): ?>
                    <tr><td><?php echo e($p['produto']); ?></td><td style="text-align:center;"><?php echo (int)$p['qtd_total']; ?></td><td style="text-align:right;">R$ <?php echo money_br($p['valor_total']); ?></td></tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    new Chart(document.getElementById('chartFin'), {
        type: 'line',
        data: {
            labels: <?php echo json_encode($labels); ?>,
            datasets: [{ 
                label: 'Faturamento R$', 
                data: <?php echo json_encode($revenueTotalDay); ?>, 
                borderColor: '#2e0635', 
                backgroundColor: 'rgba(46, 6, 53, 0.1)',
                fill: true, tension: 0.3 
            }]
        }
    });

    new Chart(document.getElementById('chartOri'), {
        type: 'doughnut',
        data: {
            labels: <?php echo json_encode(array_column($mixOrigem, 'origem')); ?>,
            datasets: [{
                data: <?php echo json_encode(array_column($mixOrigem, 'total_itens')); ?>,
                backgroundColor: ['#8b5cf6', '#10b981', '#ef4444']
            }]
        }
    });

    <?php if ($isPrint): ?>
    window.addEventListener('load', () => { setTimeout(() => { window.print(); }, 500); });
    <?php endif; ?>
</script>

<?php include('../inc/footer.php'); ?>