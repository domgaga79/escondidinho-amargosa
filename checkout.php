<?php
include_once 'config/Database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

date_default_timezone_set('America/Sao_Paulo');

$database = new Database();
$db = $database->getConexao();

include('inc/header.php');

/**
 * Pega o extra sem quebrar no refresh (quando não há POST)
 */
$extra = trim((string)($_POST['extra_hidden'] ?? ''));
$extra_value = ($extra !== '') ? 6.99 : 0.0;

/**
 * Se não tiver carrinho, manda de volta pro cardápio
 */
if (empty($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
    header("Location: index.php");
    exit;
}

/**
 * Calcula totais do carrinho
 */
$cont = 0;
$orderTotal = 0.0;

$itens = [];
$precos = [];
$qtd = [];

foreach ($_SESSION["cart"] as $values) {
    $item_name = (string)($values['item_name'] ?? '');
    $item_price = (float)($values['item_price'] ?? 0);
    $item_quantity = (int)($values['item_quantity'] ?? 0);

    $itens[] = $item_name;
    $precos[] = $item_price;
    $qtd[] = $item_quantity;

    $orderTotal += ($item_quantity * $item_price);
    $cont++;
}

/**
 * Gera um orderNumber único
 */
function generateUniqueOrderId(mysqli $db): int {
    $maxTries = 30;

    for ($i = 0; $i < $maxTries; $i++) {
        $candidate = random_int(100000, 999999);

        $stmt = $db->prepare("SELECT 1 FROM pedidosvendas WHERE order_id = ? LIMIT 1");
        if ($stmt) {
            $stmt->bind_param("i", $candidate);
            $stmt->execute();
            $res = $stmt->get_result();
            $exists = ($res && $res->num_rows > 0);
            $stmt->close();

            if (!$exists) return $candidate;
        } else {
            // fallback simples
            $res = $db->query("SELECT 1 FROM pedidosvendas WHERE order_id = '{$candidate}' LIMIT 1");
            if ($res && $res->num_rows === 0) return $candidate;
        }
    }

    // Último recurso: timestamp
    return (int)(time() % 1000000);
}

$orderNumber = generateUniqueOrderId($db);
?>

<title>Cardápio Digital - Escondidinho & Cia</title>
<link rel="canonical" href="./">
<link rel="icon" href="./images/escondidinho2.png">
<link rel="stylesheet" type="text/css" href="css/foods.css">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
<script src="//code.jquery.com/ui/1.12.1/jquery-ui.js"></script>

<?php include('inc/container.php'); ?>

<style>
    /* Padrão visual igual às telas anteriores */
    html { padding-top: 75px; }

    body{
        background: radial-gradient(circle at top left, rgba(231, 183, 46, 0.28), transparent 32%), radial-gradient(circle at bottom right, rgba(143, 17, 26, 0.20), transparent 34%), linear-gradient(135deg, #fff4d8 0%, #ffe7b0 45%, #fff8e6 100%) !important;
        color: #251515;
    }

    .checkout-wrap{
        width: 95%;
        max-width: 1100px;
        margin: 20px auto 30px;
        background: rgba(74,7,13,0.88);
        border: 1px solid rgba(231,183,46,0.35);
        border-radius: 16px;
        box-shadow: 0 0 22px rgba(0,0,0,0.45);
        padding: 16px;
    }

    .checkout-head{
        display:flex;
        align-items:center;
        justify-content:space-between;
        flex-wrap:wrap;
        gap:12px;
        padding: 6px 4px 12px;
        border-bottom: 1px solid rgba(255,255,255,0.12);
        margin-bottom: 14px;
    }

    .checkout-title{
        margin: 0;
        font-weight: 700None;
        letter-spacing: .3px;
        color: #fff;
        font-size: 1.15rem;
    }

    .checkout-sub{
        margin: 0;
        color: rgba(255,255,255,0.75);
        font-size: .9rem;
        font-weight: 600;
    }

    .checkout-card{
        background: #fff;
        color: #000;
        border-radius: 14px;
        padding: 14px;
    }

    /* A área do top_menu (se for escura, deixa igual ao padrão) */
    .topmenu-wrap{
        margin: 0 0 12px;
    }

    /* Evita estilos “globais” atrapalharem o form */
    .checkout-card table,
    .checkout-card tr,
    .checkout-card th,
    .checkout-card td{
        all: unset;
    }

    /* Responsivo */
    @media (max-width: 560px){
        .checkout-wrap{ padding: 12px; }
        .checkout-card{ padding: 12px; }
        .checkout-title{ font-size: 1.05rem; }
    }
</style>

<div class="content">
    <div class="checkout-wrap">

        <div class="checkout-head">
            <div>
                <h3 class="checkout-title">Finalizar Pedido</h3>
                <p class="checkout-sub">Confira seus dados, pagamento e confirme.</p>
            </div>

            <div style="text-align:right;">
                <div style="font-size:.85rem; color:rgba(255,255,255,0.85); font-weight:700;">
                    Pedido Nº <span style="color:#e7b72e;">#<?php echo (int)$orderNumber; ?></span>
                </div>
            </div>
        </div>

        <div class="topmenu-wrap">
            <?php include('top_menu.php'); ?>
        </div>

        <div class="checkout-card">
            <?php
            /**
             * Disponibiliza variáveis usadas pelo form.php
             * - $orderNumber (novo, único)
             * - $orderTotal (total do carrinho)
             * - $extra e $extra_value (extra selecionado)
             * - arrays $itens, $precos, $qtd e $cont
             */
            include('form.php');
            ?>
        </div>

    </div>
</div>

<?php include('inc/footer.php'); ?>
</html>
