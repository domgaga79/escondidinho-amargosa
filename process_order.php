<?php
// 1. Exibição de erros (REMOVA em produção)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include_once 'config/Database.php';
include_once 'class/Pedido.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

date_default_timezone_set('America/Sao_Paulo');

// Funções auxiliares
function e($v): string {
    return htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8');
}
function money_br($v): string {
    return number_format((float)($v ?? 0), 2, ',', '.');
}

$database = new Database();
$db = $database->getConexao();

if (!$db || $db->connect_error) {
    die("Falha na conexão: " . ($db ? $db->connect_error : 'sem conexão'));
}

$order = new Pedido($db);
$COOKIE_NAME = 'brabo_last_order';

const DELIVERY_FEE = 5.00;

/**
 * Extrai valor monetário do extra, se existir (ex: "Recheio X (R$ 6,99)")
 */
function parseExtraValue(string $extraRaw): float {
    $extraRaw = trim($extraRaw);
    if ($extraRaw === '') return 0.0;

    // procura um número com 2 casas: 6,99 ou 6.99
    if (preg_match('/(\d+[.,]\d{2})/', $extraRaw, $m)) {
        return (float)str_replace(',', '.', $m[1]);
    }
    return 0.0;
}

/**
 * Busca pedido no banco (Cabeçalho + Itens)
 * OBS: total_pedido é SOMA DOS ITENS (price*quantity). Delivery não vem do banco.
 */
function fetchOrderData(mysqli $db, string $orderId): ?array {
    $orderIdSafe = mysqli_real_escape_string($db, $orderId);

    $sqlHead = "
        SELECT 
            p.order_id,
            p.cliente_nome,
            p.cliente_endereco,
            p.cliente_contato,
            p.observacao,
            MIN(p.order_date) AS order_date,
            fp.opcao AS forma_pagamento,
            SUM(p.price * p.quantity) AS total_pedido,
            MAX(p.order_extra) AS order_extra
        FROM pedidosvendas p
        LEFT JOIN forma_pgto fp ON p.cliente_opc_pgt = fp.id
        WHERE p.order_id = '{$orderIdSafe}'
        GROUP BY p.order_id
        LIMIT 1
    ";

    $resHead = mysqli_query($db, $sqlHead);
    if (!$resHead || mysqli_num_rows($resHead) === 0) return null;
    $head = mysqli_fetch_assoc($resHead);

    $sqlItens = "
        SELECT name, quantity, price, observacao
        FROM pedidosvendas
        WHERE order_id = '{$orderIdSafe}'
        ORDER BY id ASC
    ";
    $resItens = mysqli_query($db, $sqlItens);

    $items = [];
    $subtotalItens = 0.0;

    if ($resItens) {
        while ($it = mysqli_fetch_assoc($resItens)) {
            $q = (float)($it['quantity'] ?? 0);
            $p = (float)($it['price'] ?? 0);
            $sub = $q * $p;
            $subtotalItens += $sub;

            $items[] = [
                'qtd'  => $q,
                'nome' => (string)($it['name'] ?? ''),
                'unit' => $p,
                'sub'  => $sub,
                'obs'  => (string)($it['observacao'] ?? '')
            ];
        }
    }

    $extraRaw = (string)($head['order_extra'] ?? '');
    $extraValue = parseExtraValue($extraRaw);

    // subtotal final (itens + extra)
    $subtotalFinal = $subtotalItens + $extraValue;
    $totalFinal = $subtotalFinal + DELIVERY_FEE;

    return [
        'head' => $head,
        'items' => $items,
        'subtotal_itens' => $subtotalItens,
        'extra_value' => $extraValue,
        'subtotal_final' => $subtotalFinal,
        'delivery' => DELIVERY_FEE,
        'total_final' => $totalFinal,
    ];
}

/**
 * Monta a mensagem para o WhatsApp
 * (detalhando Subtotal + Delivery + Total)
 */
function buildWhatsNote(string $orderId, array $head, array $items, float $subtotalFinal, float $delivery, float $totalFinal): string {
    $cliente = (string)($head['cliente_nome'] ?? '');
    $endereco = (string)($head['cliente_endereco'] ?? '');
    $pagamento = (string)($head['forma_pagamento'] ?? 'Não informado');
    $obsPedido = trim((string)($head['observacao'] ?? ''));
    if ($obsPedido === '') $obsPedido = '---';

    $texto  = "✅ *PEDIDO RECEBIDO - ESCONDIDINHO & CIA*\n";
    $texto .= "Olá *{$cliente}*, seu pedido foi recebido e já está em preparo!\n\n";
    $texto .= "*Pedido:* #{$orderId}\n";
    $texto .= "----------------------------------\n";
    $texto .= "*Endereço:* {$endereco}\n";
    $texto .= "*Pagamento:* {$pagamento}\n";
    $texto .= "*Obs.:* {$obsPedido}\n";
    $texto .= "----------------------------------\n";
    $texto .= "*ITENS:*\n";

    foreach ($items as $it) {
        $q = money_br((float)$it['qtd']); // só para não quebrar se vier float
        $nome = (string)$it['nome'];
        $sub = (float)$it['sub'];
        // qtd normalmente inteira; vamos imprimir sem casas se possível:
        $qtdShow = ((int)$it['qtd'] == $it['qtd']) ? (string)((int)$it['qtd']) : (string)$it['qtd'];
        $texto .= "• {$qtdShow}x {$nome} (R$ " . money_br($sub) . ")\n";
    }

    $texto .= "----------------------------------\n";
    $texto .= "*Subtotal:* R$ " . money_br($subtotalFinal) . "\n";
    if ($delivery > 0) {
        $texto .= "*Delivery:* R$ " . money_br($delivery) . "\n";
    }
    $texto .= "*TOTAL:* R$ " . money_br($totalFinal) . "\n\n";
    $texto .= "⏳ *Tempo estimado:* 40 a 60 min.\n";
    $texto .= "🚀 *Logo sairemos para entrega!*";

    return $texto;
}

// LÓGICA DE PROCESSAMENTO (POST)
$orderId = isset($_REQUEST['order']) ? trim((string)$_REQUEST['order']) : '';
$ok = isset($_GET['ok']) ? (int)$_GET['ok'] : 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['enviar']) && $orderId !== '') {
    if (empty($_SESSION["cart"]) || !is_array($_SESSION["cart"])) {
        header("Location: index.php");
        exit;
    }

    $nome     = trim($_POST['nome'] ?? 'Cliente');
    $contato  = trim($_POST['celular'] ?? '');
    $rua      = trim($_POST['rua'] ?? '');
    $num      = trim($_POST['numero'] ?? '');
    $bairro   = trim($_POST['bairro'] ?? '');
    $endereco = $rua . ", " . $num . " - " . $bairro;

    $opc_pgto = (int)($_POST['forma_pagamento'] ?? 1);
    $obs      = trim($_POST['obs'] ?? '');
    $orderDate = date('Y-m-d H:i:s');

    // Extra (se vier no POST do form)
    $extraRaw = trim((string)($_POST['extra_hidden'] ?? ''));
    $extraValue = ($extraRaw !== '') ? 6.99 : 0.0;
    // Salva no banco no mesmo padrão que você já vinha usando (string)
    $orderExtraStr = ($extraRaw !== '') ? ($extraRaw . " (R$ " . money_br($extraValue) . ")") : '';

    // Troco (se vier)
    $troco = $_POST['troco'] ?? ($_POST['order_troco'] ?? 0);

    foreach ($_SESSION["cart"] as $values) {
        $order->item_id   = (int)($values["food_id"] ?? $values["id"] ?? 0);
        $order->item_name = (string)($values["item_name"] ?? $values["name"] ?? 'Produto');

        $order->item_price = (float)($values["item_price"] ?? $values["price"] ?? 0);

        $qnt = $values["item_quantity"] ?? $values["quantity"] ?? 1;
        $qnt = (int)$qnt;
        $order->quantity = ($qnt > 0 ? $qnt : 1);

        $order->cliente_nome        = $nome;
        $order->cliente_contato     = $contato;
        $order->cliente_endereco    = $endereco;
        $order->cliente_opc_pgt     = $opc_pgto;
        $order->cliente_observacao  = $obs;
        $order->order_extra         = $orderExtraStr;
        $order->order_date          = $orderDate;
        $order->order_id            = $orderId;

        // compat: se sua classe Pedido tiver esse campo
        $order->order_troco = $troco;

        if (!$order->insert()) {
            die("Erro crítico ao gravar item. Verifique os logs do MySQL.");
        }
    }

    setcookie($COOKIE_NAME, $orderId, time() + (7 * 24 * 60 * 60), "/");
    unset($_SESSION["cart"]);
    header("Location: process_order.php?order=" . urlencode($orderId) . "&ok=1");
    exit;
}

include('inc/header.php');
include('inc/container.php');
?>

<style>
    body {
        background: radial-gradient(circle at top left, rgba(231, 183, 46, 0.28), transparent 32%), radial-gradient(circle at bottom right, rgba(143, 17, 26, 0.20), transparent 34%), linear-gradient(135deg, #fff4d8 0%, #ffe7b0 45%, #fff8e6 100%);
        color: #251515;
        min-height: 100vh;
    }
    .card-pedido {
        background: rgba(74, 7, 13, 0.94);
        border: 1px solid rgba(231,183,46,0.35);
        border-radius: 15px;
        padding: 30px;
        margin-top: 50px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.5);
    }
    .success-icon { font-size: 3.5rem; color: #28a745; margin-bottom: 15px; }
    .order-number {
        font-size: 1.5rem;
        font-weight: 700;
        color: #e7b72e;
        background: rgba(0,0,0,0.3);
        padding: 5px 15px;
        border-radius: 8px;
        display: inline-block;
    }
    .summary-box {
        background: #fff;
        color: #333;
        border-radius: 10px;
        padding: 20px;
        margin-top: 25px;
    }

    .btn-whats {
        background-color: #25d366 !important;
        border: none;
        font-weight: 700;
        padding: 15px;
        transition: 0.25s;
    }
    .btn-whats:hover {
        background-color: #128c7e !important;
        transform: scale(1.02);
    }

    .btn-new {
        font-weight: 700;
        padding: 14px;
        transition: 0.25s;
        border-width: 2px;
    }
    /* hover com outra cor (pedido seu) */
    .btn-new:hover {
        background: #ffc107 !important;
        color: #2e0635 !important;
        border-color: #ffc107 !important;
        transform: scale(1.01);
    }

    .item-list { list-style: none; padding: 0; margin: 0; }
    .item-list li {
        border-bottom: 1px solid #eee;
        padding: 8px 0;
        display: flex;
        justify-content: space-between;
        gap: 10px;
    }
    .totals {
        margin-top: 12px;
        border-top: 1px solid #e9e9e9;
        padding-top: 12px;
        text-align: right;
    }
    .totals .line {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        font-size: 0.95rem;
        margin: 2px 0;
    }
    .totals .line strong { min-width: 110px; text-align: left; }
    .totals .grand { font-size: 1.15rem; margin-top: 6px; }

    @media (max-width: 480px) {
        .card-pedido { padding: 18px; }
        .item-list li { flex-direction: column; align-items: flex-start; }
        .totals { text-align: left; }
        .totals .line { justify-content: space-between; }
        .totals .line strong { min-width: auto; }
    }
    
    .fw-bold, p {
        color: wheat;
    }


    /* PATCH 17 — marca no pedido enviado */
    .order-logo-wrap {
        width: 100%;
        display: flex;
        justify-content: center;
        margin: 0 0 16px;
    }

    .order-logo {
        width: 120px !important;
        max-width: 150px !important;
        height: auto !important;
        display: block;
        object-fit: contain;
        margin: 0 auto;
        padding: 6px;
        border-radius: 22px;

        box-shadow: 0 10px 26px rgba(0, 0, 0, 0.22);
        backdrop-filter: blur(4px);
    }

</style>

<div class="container pb-5">
    <div class="row justify-content-center">
        <div class="col-12 col-md-8 col-lg-6">
            <div class="card-pedido text-center">

                <?php if ($ok === 1 && $orderId !== ''): ?>
                    <?php
                        $data = fetchOrderData($db, $orderId);
                        if ($data) {
                            $head = $data['head'];
                            $items = $data['items'];

                            $subtotalFinal = (float)($data['subtotal_final'] ?? 0);
                            $delivery = (float)($data['delivery'] ?? DELIVERY_FEE);
                            $totalFinal = (float)($data['total_final'] ?? ($subtotalFinal + $delivery));

                            $textoWhats = buildWhatsNote($orderId, $head, $items, $subtotalFinal, $delivery, $totalFinal);

                            // Número do Whats do cliente (para abrir conversa com ele)
                            $phoneClean = "5575988115487"; // WhatsApp da loja
                            $whatsUrl = "https://api.whatsapp.com/send?phone=" . $phoneClean . "&text=" . rawurlencode($textoWhats);
                        }
                    ?>

                    <?php if (!empty($data)): ?>
                        
                        <div class="order-logo-wrap">
                            <a href="index.php" aria-label="Voltar para o cardápio">
                                <img src="./images/escondidinho.png" class="order-logo" alt="Escondidinho & Cia">
                            </a>
                        </div>
                        
                        <h4 class="fw-bold"><i class="bi bi-check-circle-fill success-icon"></i> Pedido Enviado!</h4>
                        <p>Obrigado, <strong><?php echo e($data['head']['cliente_nome']); ?></strong>! Seu pedido já está sendo preparado.</p>

                        <div class="order-number">#<?php echo e($orderId); ?></div>

                        <div class="d-grid gap-2 mt-4">
                            <a href="<?php echo e($whatsUrl); ?>" target="_blank" class="btn btn-success btn-whats">
                                <i class="bi bi-whatsapp"></i> ACOMPANHAR PELO WHATSAPP
                            </a>
                            <a href="index.php" class="btn btn-outline-light btn-new">Fazer novo pedido</a>
                        </div>

                        <div class="summary-box text-start">
                            <h6 class="fw-bold text-uppercase small text-muted">Detalhes do Pedido</h6>

                            <ul class="item-list small mt-2">
                                <?php foreach ($data['items'] as $it): ?>
                                    <li>
                                        <span><?php echo e($it['qtd']); ?>x <?php echo e($it['nome']); ?></span>
                                        <strong>R$ <?php echo money_br($it['sub']); ?></strong>
                                    </li>
                                <?php endforeach; ?>
                            </ul>

                            <?php
                                $extraRaw = trim((string)($data['head']['order_extra'] ?? ''));
                                $extraValue = (float)($data['extra_value'] ?? 0);
                            ?>

                            <div class="totals">
                                <?php if ($extraRaw !== '' && $extraValue > 0): ?>
                                    <div class="line">
                                        <strong>Extra:</strong>
                                        <span>R$ <?php echo money_br($extraValue); ?></span>
                                    </div>
                                <?php endif; ?>

                                <div class="line">
                                    <strong>Subtotal:</strong>
                                    <span>R$ <?php echo money_br($data['subtotal_final']); ?></span>
                                </div>
                                <?php if ((float)$data['delivery'] > 0): ?>
                                    <div class="line">
                                        <strong>Delivery:</strong>
                                        <span>R$ <?php echo money_br($data['delivery']); ?></span>
                                    </div>
                                <?php endif; ?>

                                <div class="line grand">
                                    <strong>Total:</strong>
                                    <span><b>R$ <?php echo money_br($data['total_final']); ?></b></span>
                                </div>
                            </div>
                        </div>

                    <?php else: ?>
                        <div class="py-5">
                            <h4>Pedido em processamento...</h4>
                            <p>Se as informações não aparecerem em 5 segundos, recarregue a página.</p>
                        </div>
                    <?php endif; ?>

                <?php else: ?>
                    <div class="py-5">
                        <i class="bi bi-bag-x" style="font-size: 3rem; opacity: 0.3;"></i>
                        <h4 class="mt-3">Nenhum pedido encontrado.</h4>
                        <a href="index.php" class="btn btn-warning mt-3">IR PARA O CARDÁPIO</a>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </div>
</div>

<?php include('inc/footer.php'); ?>
