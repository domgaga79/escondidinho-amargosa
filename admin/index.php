<?php
require_once __DIR__ . '/inc/session.php';
include_once '../config/Database.php';
include_once '../class/Produto.php';
include_once '../class/Categoria.php';
include_once '../class/Admin.php';

$database = new Database();
$db = $database->getConexao();
$categoria = new Categoria($db);
$produto = new Produto($db);
$admin = new Admin($db);

if (!$admin->loggedIn()) {
    header("Location: login.php");
    exit();
} else {
    include('_header.php');
    include('./inc/nav.php'); 
}
?>

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
    body{
        background-image: url(../../images/bg_acai.png);
        background-repeat: repeat-y;
        background-size: 100%;
        background-color: #000;
    }

    /* -------- BOTÕES (não desloca) -------- */
    .btn-group-mobile{
        display:flex;
        flex-wrap:wrap;
        gap:8px;
        justify-content:flex-end;
        margin-bottom:15px;
    }
    .btn-group-mobile a.btn.btn-warning{
        font-weight:500;
        color:#2e0635 !important;
        background:#ffc107 !important;
        border:none !important;
        margin:0 !important;
        white-space:nowrap;
    }
    .btn-group-mobile a.btn.btn-warning:hover{
        filter:brightness(.95);
    }

    /* -------- RESPONSIVO TABELA -------- */
    .table-responsive-custom{
        overflow-x:auto;
        -webkit-overflow-scrolling:touch;
        background: rgba(0,0,0,.35);
        border-radius:10px;
        padding:6px;
    }

    table{
        width:100%;
        min-width: 900px;           /* força scroll no mobile */
        table-layout:auto !important;
        border-collapse:collapse;
    }

    /* -------- THEAD (fixo/sticky) -------- */
    thead th{
        position: sticky;
        top: 0;
        z-index: 5;
        background:#2e0635 !important;
        color:#fff !important;
        font-size:.85rem;
        border-color: rgba(255,255,255,.15) !important;
        white-space:nowrap;
    }

    /* -------- TD / TEXTO -------- */
    td.table-light{
        font-size:.86rem;
        vertical-align:middle;
        word-wrap:break-word;
        color:#333 !important;
        background:#fff !important;
        border-color:#ddd !important;
    }

    /* -------- ZEBRADO + STATUS -------- */
    /* zebradas (base) */
    tbody tr:nth-child(odd)  td.table-light{ background:#f6f6f7 !important; }
    tbody tr:nth-child(even) td.table-light{ background:#ffffff !important; }

    /* status 1 (ativo) -> SEM VERDE, só um “lilás” leve */
    tr.produto-ativo td.table-light{
        background:#efe6f6 !important;   /* lilás claro */
        color:#2e0635 !important;
        font-weight:500;
    }

    /* status 0 (inativo) -> amarelo claro (como você pediu antes) */
    tr.produto-inativo td.table-light{
        background:#fff3cd !important;   /* amarelo claro */
        color:gray !important;
        font-weight:500;
    }

    /* -------- COLUNA IMAGEM -------- */
    .img-cell{
        max-width:120px;
        overflow:hidden;
        text-overflow:ellipsis;
        white-space:nowrap;
    }

    /* -------- MOBILE -------- */
    @media (max-width:768px){
        body{ background-size:cover; }

        .container-fluid{ padding-left:12px; padding-right:12px; }

        .btn-group-mobile{
            justify-content:center;
        }
        .btn-group-mobile a{
            flex: 1 1 46%;
            font-size:.85rem;
            padding:.55rem .6rem;
        }
    }
    
    /* ===== MOBILE: tabela vira cards (sem mexer no HTML) ===== */
    @media (max-width: 768px){
    
      /* remove o "min-width" que força scroll */
      table{
        min-width: 0 !important;
        width: 100% !important;
      }
    
      /* esconde o cabeçalho no mobile */
      thead{
        display: none !important;
      }
    
      /* tabela vira lista de cards */
      table, tbody, tr, td{
        display: block !important;
        width: 100% !important;
      }
    
      tbody tr{
        margin: 10px 0 !important;
        border-radius: 12px !important;
        overflow: hidden !important;
        border: 1px solid rgba(0,0,0,.10) !important;
        box-shadow: 0 6px 18px rgba(0,0,0,.12) !important;
      }
    
      /* cada célula vira "linha" do card */
      td.table-light{
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
        gap: 12px !important;
        padding: 10px 12px !important;
        text-align: left !important;
        border-left: 0 !important;
        border-right: 0 !important;
      }
    
      /* cria o "rótulo" antes do valor (sem precisar data-label) */
      td.table-light::before{
        font-weight: 700 !important;
        color: #2e0635 !important;
        opacity: .9 !important;
        flex: 0 0 42% !important;
        max-width: 42% !important;
        white-space: nowrap !important;
      }
    
      /* mapeia as colunas (ordem da sua tabela):
         1 Nome | 2 Descrição | 3 Preço | 4 Categoria | 5 Imagem | 6 Ação */
      tbody tr td.table-light:nth-child(1)::before{ content: "Nome"; }
      tbody tr td.table-light:nth-child(2)::before{ content: "Descrição"; }
      tbody tr td.table-light:nth-child(3)::before{ content: "Preço"; }
      tbody tr td.table-light:nth-child(4)::before{ content: "Categoria"; }
      tbody tr td.table-light:nth-child(5)::before{ content: "Imagem"; }
      tbody tr td.table-light:nth-child(6)::before{ content: "Ação"; }
    
      /* valor (lado direito) não estourar */
      td.table-light{
        word-break: break-word !important;
      }
      td.table-light > *{
        max-width: 58% !important;
      }
    
      /* ações centralizadas e bonitas */
      tbody tr td.table-light:nth-child(6){
        justify-content: flex-end !important;
      }
      tbody tr td.table-light:nth-child(6)::before{
        content: "" !important;
        display: none !important;
      }
    
      /* imagem / texto longo */
      .img-cell{
        max-width: 58% !important;
        white-space: nowrap !important;
        overflow: hidden !important;
        text-overflow: ellipsis !important;
      }
    
      /* desliga o sticky no mobile (não faz sentido sem thead) */
      thead th{
        position: static !important;
      }
    
      /* a wrapper não precisa scroll no mobile */
      .table-responsive-custom{
        overflow-x: visible !important;
        padding: 0 !important;
        background: transparent !important;
      }
    }
    
    div#offcanvasDarkNavbar { background-color: #2e0635 !important; }
    
    a.btn {
        font-weight: 500;
    }
</style>


<body>

<div class="container-fluid mt-4"> <?php
    if(isset($_GET['msg'])){
        $msg = htmlspecialchars($_GET['msg']);
        echo '<div class="alert alert-warning alert-dismissible fade show" role="alert">'.$msg.'
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
    }
    ?>
    
    <div class="btn-group-mobile">
        <a href="addproduto.php" class="btn btn-warning">+ Produto</a>
        <a href="addcategoria.php" class="btn btn-warning">+ Categoria</a>
        <a href="relatorio_unificado.php" class="btn btn-success">Relatório Unificado</a>
        <a href="relatorios.php" class="btn btn-success">Relatório Pedidos</a>
        <a href="painel.php" target="_blank" class="btn btn-danger">Painel Pedidos</a>
        <a href="/pontodevenda" target="_blank" class="btn btn-outline-light">Ponto de Venda</a>
    </div>

    <div class="table-responsive-custom">
        <table class="table table-hover table-dark text-center">
            <thead>
                <tr>
                    <th scope="col" style="width: 25%;">Nome</th>
                    <th scope="col" style="width: 30%;">Descrição</th>
                    <th scope="col">Preço</th>
                    <th scope="col">Categoria</th>
                    <th scope="col">Imagem</th>
                    <th scope="col">Ação</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    $items = $admin->allProdutos();
                    while($item = $items->fetch_assoc()){
                        $st = $item['status'];
                        $rowClass = (is_numeric($st) && (int)$st === 1) || 
                                    (in_array(strtolower(trim((string)$st)), ['1', 'ativo', 'active'])) 
                                    ? 'produto-ativo' : 'produto-inativo';
                ?>
                    <tr class="<?php echo $rowClass; ?>">
                        <td class="table-light"><?php echo $item['name']; ?></td>
                        <td class="table-light"><?php echo $item['description']; ?></td>
                        <td class="table-light">R$<?php echo number_format($item['price'], 2, ',', '.'); ?></td>
                        <td class="table-light"><?php echo $categoria->nomeCategoria($item['id_categoria']); ?></td>
                        <td class="table-light"><?php echo $item['images']; ?></td>
                        <td class="table-light">
                            <a href="edit.php?id=<?php echo $item['id']; ?>" class="btn btn-primary btn-sm">
                                <i class="bi bi-pencil-fill"></i>
                            </a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    });
});
</script>

</body>
<?php include('../inc/footer.php'); ?>
</html>