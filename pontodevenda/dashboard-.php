<?php
date_default_timezone_set('America/Bahia');
header('Content-Type: text/html; charset=utf-8');

require('conexao.php');

require_once __DIR__ . '/inc/session.php';

if(isset($_SESSION['usuario_brabopv']) && $_SESSION['usuario_brabopv']!='' && $_SESSION['site_brabopv']=='brabopv') {
//echo'logado';
}else{
   header('location:login.php');
   die();
}

// =================================================================================
// 1. FILTROS DE DATA E TAXA (CORREÇÃO DE VARIÁVEIS AUSENTES)
// =================================================================================
$today = new DateTime('today');
$dStartObj = clone $today;
$dStartObj->modify('-29 days'); // Padrão 30 dias

$defaultStart = $dStartObj->format('Y-m-d');
$defaultEnd   = $today->format('Y-m-d');

$start = isset($_GET['start']) ? $_GET['start'] : $defaultStart;
$end   = isset($_GET['end']) ? $_GET['end'] : $defaultEnd;

// Lógica do Checkbox: Se clicar em filtrar e não estiver marcado, desmarca.
if (isset($_GET['filtrar'])) {
    $includeDelivery = isset($_GET['delivery']) ? 1 : 0;
} else {
    $includeDelivery = 1; 
}

$DELIVERY_FEE = 6.00; 

// Variáveis que alimentam o SQL
$startDT = $start . " 00:00:00";
$endDT   = $end   . " 23:59:59";

// =================================================================================
// 2. QUERY UNIFICADA (AJUSTADA COM VARIÁVEIS)
// =================================================================================
$sql = "
SELECT 
    origem,
    DATE(data_movimento) as data_venda,
    HOUR(data_movimento) as hora_venda,
    produto,
    valor_total,
    qtd
FROM (
    SELECT 
        'Digital' as origem,
        order_date as data_movimento,
        name as produto,
        (price * quantity) as valor_total,
        quantity as qtd
    FROM bacuridi_braboacai.pedidosvendas
    WHERE order_date BETWEEN '$startDT' AND '$endDT'

    UNION ALL

    SELECT 
        'Balcão' as origem,
        v.data_venda as data_movimento,
        COALESCE(p.descricao, 'Produto S/ Descrição') as produto,
        (v.valor_venda * v.qte) as valor_total,
        v.qte as qtd
    FROM bacuridi_brabo_pontodevenda.venda v
    LEFT JOIN bacuridi_brabo_pontodevenda.produto p ON v.id_produto = p.id
    WHERE v.data_venda BETWEEN '$startDT' AND '$endDT'

    UNION ALL

    SELECT 
        'Fiado' as origem,
        vf.data_venda_fiado as data_movimento,
        COALESCE(p.descricao, 'Produto S/ Descrição') as produto,
        (vf.valor_venda * vf.qte) as valor_total,
        vf.qte as qtd
    FROM bacuridi_brabo_pontodevenda.venda_fiado vf
    LEFT JOIN bacuridi_brabo_pontodevenda.produto p ON vf.id_produto = p.id
    WHERE vf.data_venda_fiado BETWEEN '$startDT' AND '$endDT'
) AS TabelaUnificada
ORDER BY data_venda ASC;
";

$result = $con->query($sql); // Usando $con conforme seu require('conexao.php') geralmente define

// =================================================================================
// 3. PROCESSAMENTO DE DADOS
// =================================================================================
$dados_grafico_dias = [];
$dados_origem = ['Digital' => 0, 'Balcão' => 0, 'Fiado' => 0];
$total_faturado_itens = 0;
$total_pedidos_digital = 0;
$total_vendas_geral = 0;
$total_fiado = 0;

if ($result) {
    while($row = $result->fetch_assoc()) {
        $total_vendas_geral++;
        $valor = (float)$row['valor_total'];
        $data = $row['data_venda'];
        $origem = $row['origem'];

        $total_faturado_itens += $valor;
        
        if($origem == 'Digital') {
            $total_pedidos_digital++;
        }
        
        if($origem == 'Fiado') {
            $total_fiado += $valor;
        }

        // Soma por Origem
        if(isset($dados_origem[$origem])) {
            $dados_origem[$origem] += $valor;
        }

        // Soma por Dia para o gráfico
        if(!isset($dados_grafico_dias[$data])) {
            $dados_grafico_dias[$data] = 0;
        }
        $dados_grafico_dias[$data] += $valor;
    }
}

// Cálculo final incluindo taxas se marcado
$taxas_totais = $includeDelivery ? ($total_pedidos_digital * $DELIVERY_FEE) : 0;
$faturamento_final = $total_faturado_itens + $taxas_totais;
$ticket_medio = $total_vendas_geral > 0 ? $faturamento_final / $total_vendas_geral : 0;

// Preparar arrays para o gráfico (Garantir que dias sem venda apareçam ou fiquem ordenados)
ksort($dados_grafico_dias);
$js_labels_dias = json_encode(array_keys($dados_grafico_dias));
$js_values_dias = json_encode(array_values($dados_grafico_dias));
$js_values_origem = json_encode(array_values($dados_origem));

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Brabo Açaí - Dashboard Gerencial</title>
    <link rel="icon" href="../icons/acai.png" type="image/png">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        :root {
            --bg-color: #0f172a;
            --card-bg: #1e293b;
            --text-main: #f8fafc;
            --text-muted: #94a3b8;
            --accent-purple: #8b5cf6;
            --accent-green: #10b981;
            --accent-red: #ef4444;
            --accent-blue: #3b82f6;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-color);
            color: var(--text-main);
            padding: 20px;
        }

        .header {
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }
        .header h1 { font-size: 1.5rem; font-weight: 700; }
        .header span { color: var(--text-muted); font-size: 0.9rem; }

        /* Filtros */
        .filters {
            display: flex;
            gap: 10px;
            align-items: flex-end;
            background: var(--card-bg);
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 25px;
        }
        .filters input[type="date"] {
            background: #0f172a;
            border: 1px solid #334155;
            color: white;
            padding: 8px;
            border-radius: 6px;
            font-size: 13px;
            max-width: 140px; /* Caixas menores */
        }
        .filters label { font-size: 12px; font-weight: 600; color: var(--text-muted); display: block; margin-bottom: 5px; }
        .btn-filter {
            background: var(--accent-blue);
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            height: 35px;
        }

        /* KPI Cards */
        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .card {
            background-color: var(--card-bg);
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255,255,255,0.05);
        }

        .card h3 {
            font-size: 0.85rem;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 10px;
        }

        .card .value {
            font-size: 1.8rem;
            font-weight: 700;
        }

        .text-green { color: var(--accent-green); }
        .text-blue { color: var(--accent-blue); }
        .text-purple { color: var(--accent-purple); }
        .text-red { color: var(--accent-red); }

        .charts-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 20px;
        }

        @media (max-width: 768px) {
            .charts-grid { grid-template-columns: 1fr; }
            .filters { flex-direction: column; align-items: stretch; }
            .filters input[type="date"] { max-width: 100%; }
        }

        .chart-container {
            background-color: var(--card-bg);
            padding: 20px;
            border-radius: 12px;
            height: 400px;
            position: relative;
        }

        .chart-title { margin-bottom: 15px; font-weight: 600; }
    </style>
</head>
<body>

    <div class="header">
        <div>
            <h1>Painel de Controle</h1>
            <span>Visão unificada: Cardápio Digital + PDV</span>
        </div>
        
        <form class="filters" method="get">
            <div>
                <label>INÍCIO</label>
                <input type="date" name="start" value="<?php echo $start; ?>">
            </div>
            <div>
                <label>FIM</label>
                <input type="date" name="end" value="<?php echo $end; ?>">
            </div>
            <div style="display:flex; align-items:center; gap:8px; margin-bottom:8px; cursor:pointer;">
                <input type="checkbox" name="delivery" id="deliv" value="1" <?php echo $includeDelivery ? 'checked' : ''; ?>>
                <label for="deliv" style="margin:0; cursor:pointer;">+ TAXAS</label>
            </div>
            <button type="submit" name="filtrar" value="1" class="btn-filter">FILTRAR</button>
        </form>
    </div>

    <div class="kpi-grid">
        <div class="card">
            <h3>Faturamento Bruto</h3>
            <div class="value text-green">R$ <?php echo number_format($faturamento_final, 2, ',', '.'); ?></div>
            <?php if($includeDelivery): ?>
                <small style="color:var(--text-muted)">Inclui R$ <?php echo number_format($taxas_totais,2,',','.'); ?> de taxas</small>
            <?php endif; ?>
        </div>
        
        <div class="card">
            <h3>Vendas Realizadas</h3>
            <div class="value text-blue"><?php echo $total_vendas_geral; ?></div>
        </div>

        <div class="card">
            <h3>Ticket Médio</h3>
            <div class="value text-purple">R$ <?php echo number_format($ticket_medio, 2, ',', '.'); ?></div>
        </div>

        <div class="card" style="border-left: 4px solid var(--accent-red);">
            <h3>A Receber (Fiado)</h3>
            <div class="value text-red">R$ <?php echo number_format($total_fiado, 2, ',', '.'); ?></div>
            <small style="color: #666">Pendências PDV</small>
        </div>
    </div>

    <div class="charts-grid">
        <div class="chart-container">
            <div class="chart-title">Evolução de Vendas (Diário)</div>
            <canvas id="salesChart"></canvas>
        </div>

        <div class="chart-container">
            <div class="chart-title">Origem da Receita</div>
            <canvas id="sourceChart"></canvas>
        </div>
    </div>

    <script>
        Chart.defaults.color = '#94a3b8';
        Chart.defaults.borderColor = 'rgba(255, 255, 255, 0.1)';

        const ctxSales = document.getElementById('salesChart').getContext('2d');
        new Chart(ctxSales, {
            type: 'line',
            data: {
                labels: <?php echo $js_labels_dias; ?>,
                datasets: [{
                    label: 'Faturamento (R$)',
                    data: <?php echo $js_values_dias; ?>,
                    backgroundColor: 'rgba(59, 130, 246, 0.2)',
                    borderColor: '#3b82f6',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.3
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: { y: { beginAtZero: true } }
            }
        });

        const ctxSource = document.getElementById('sourceChart').getContext('2d');
        new Chart(ctxSource, {
            type: 'doughnut',
            data: {
                labels: ['Digital', 'Balcão', 'Fiado'],
                datasets: [{
                    data: <?php echo $js_values_origem; ?>,
                    backgroundColor: ['#8b5cf6', '#10b981', '#ef4444'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '70%',
                plugins: { legend: { position: 'bottom' } }
            }
        });
    </script>
</body>
</html>