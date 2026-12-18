<?php
require_once __DIR__ . '/inc/session.php';
include_once '../config/Database.php';
include_once '../class/Admin.php';

date_default_timezone_set('America/Sao_Paulo');

// Conexão
$database = new Database();
$db = $database->getConexao();

// Segurança
$admin = new Admin($db);
if (!$admin->loggedIn()) {
    header("Location: login.php");
    exit;
}


// ---------------------------------------------------------------------------------
// Helpers
// ---------------------------------------------------------------------------------
function e($v): string {
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}

function money_br($v): string {
    return number_format((float)$v, 2, ',', '.');
}

// Busca pedido (head + itens) para imprimir/whats
function fetchOrderData(mysqli $db, int $orderId): ?array {
    $sqlHead = "
        SELECT 
            p.order_id,
            MAX(p.cliente_nome) AS cliente_nome,
            MAX(p.cliente_endereco) AS cliente_endereco,
            MAX(p.cliente_contato) AS cliente_contato,
            MAX(p.observacao) AS observacao,
            MIN(p.order_date) AS order_date,
            MAX(fp.opcao) AS forma_pagamento,
            SUM(p.price * p.quantity) AS total_pedido,
            MAX(p.order_extra) AS order_extra,
            COALESCE(MAX(ps.status), 0) AS status
        FROM pedidosvendas p
        LEFT JOIN forma_pgto fp ON p.cliente_opc_pgt = fp.id
        LEFT JOIN pedidos_status ps ON ps.order_id = p.order_id
        WHERE p.order_id = ?
        GROUP BY p.order_id
        LIMIT 1
    ";
    $stmt = $db->prepare($sqlHead);
    if (!$stmt) {
        return null;
    }

    $stmt->bind_param("i", $orderId);
    $stmt->execute();
    $res = $stmt->get_result();

    if (!$res || $res->num_rows === 0) {
        $stmt->close();
        return null;
    }

    $head = $res->fetch_assoc();
    $stmt->close();

    $sqlItens = "
        SELECT name, quantity, price, observacao
        FROM pedidosvendas
        WHERE order_id = ?
        ORDER BY id ASC
    ";
    $stmt2 = $db->prepare($sqlItens);

    $items = [];
    $subtotal = 0.0;

    if ($stmt2) {
        $stmt2->bind_param("i", $orderId);
        $stmt2->execute();
        $res2 = $stmt2->get_result();

        while ($it = $res2->fetch_assoc()) {
            $q = (float)($it['quantity'] ?? 0);
            $p = (float)($it['price'] ?? 0);
            $sub = $q * $p;
            $subtotal += $sub;

            $items[] = [
                'qtd'  => $q,
                'nome' => (string)($it['name'] ?? ''),
                'unit' => $p,
                'sub'  => $sub,
                'obs'  => (string)($it['observacao'] ?? '')
            ];
        }

        $stmt2->close();
    }

    return [
        'head' => $head,
        'items' => $items,
        'subtotal_calc' => $subtotal
    ];
}

// ---------------------------------------------------------------------------------
// AJAX endpoints
// ---------------------------------------------------------------------------------
if (isset($_POST['action'])) {
    header('Content-Type: application/json; charset=utf-8');

    $action = (string)$_POST['action'];

    if ($action === 'check_orders') {
        $filter = trim((string)($_POST['filter'] ?? 'pendentes')); // pendentes | finalizados | todos

        $sql = "
            SELECT 
                p.order_id,
                MAX(p.cliente_nome) AS cliente_nome,
                MAX(p.cliente_endereco) AS cliente_endereco,
                MAX(p.cliente_contato) AS cliente_contato,
                MAX(p.observacao) AS observacao,
                MIN(p.order_date) AS order_date,
                MAX(fp.opcao) AS forma_pagamento,
                SUM(p.price * p.quantity) AS total_pedido,
                COALESCE(MAX(ps.status), 0) AS status
            FROM pedidosvendas p
            LEFT JOIN forma_pgto fp ON p.cliente_opc_pgt = fp.id
            LEFT JOIN pedidos_status ps ON ps.order_id = p.order_id
            WHERE p.order_date >= CURDATE()
              AND p.order_date < CURDATE() + INTERVAL 1 DAY
            GROUP BY p.order_id
            ORDER BY MAX(p.id) DESC
        ";

        $result = $db->query($sql);

        $idsAtuaisTodos = [];
        $itemsCache = [];

        ob_start();

        if ($result && $result->num_rows > 0) {
            echo '<table class="table table-hover text-center align-middle mb-0 table-admin">';
            echo '<thead><tr>
                    <th style="width:74px">ID</th>
                    <th>Cliente</th>
                    <th>Endereço</th>
                    <th style="width:150px">Pagamento</th>
                    <th style="width:120px">Total</th>
                    <th style="width:210px">Ações</th>
                  </tr></thead><tbody>';

            while ($row = $result->fetch_assoc()) {
                $orderId = (int)($row['order_id'] ?? 0);
                if ($orderId <= 0) {
                    continue;
                }

                $status = (int)($row['status'] ?? 0);
                $idsAtuaisTodos[] = $orderId;

                if ($filter === 'pendentes' && $status === 1) {
                    continue;
                }
                if ($filter === 'finalizados' && $status === 0) {
                    continue;
                }

                $totalPedido = (float)($row['total_pedido'] ?? 0);
                $hora = $row['order_date'] ? date('H:i', strtotime($row['order_date'])) : '';

                $badge = $status === 1
                    ? "<span class='badge text-bg-success'>Finalizado</span>"
                    : "<span class='badge text-bg-warning badge-pendente'>Pendente</span>";

                echo "<tr class='pedido-row'>
                        <td>#{$orderId}<br><small class='hora'>{$hora}</small></td>
                        <td>
                            " . e($row['cliente_nome']) . "
                            <br><small>" . e($row['cliente_contato']) . "</small>
                            <div class='pedido-mini'>Pedido #{$orderId}</div>
                            <div class='mt-1'>{$badge}</div>
                        </td>
                        <td>" . e($row['cliente_endereco']) . "</td>
                        <td>" . e($row['forma_pagamento']) . "</td>
                        <td style='white-space:nowrap;'>R$ " . money_br($totalPedido) . "</td>
                        <td style='white-space:nowrap;'>
                            <button class='btn btn-sm btn-outline-primary js-print' data-order-id='{$orderId}' title='Imprimir'>
                                <i class='bi bi-printer'></i>
                            </button>
                            <button class='btn btn-sm btn-success js-whats' data-order-id='{$orderId}' title='WhatsApp'>
                                <i class='bi bi-whatsapp'></i>
                            </button>
                            <button class='btn btn-sm " . ($status === 1 ? 'btn-secondary' : 'btn-warning') . " js-toggle'
                                    data-order-id='{$orderId}' data-next='" . ($status === 1 ? 0 : 1) . "' title='Alternar status'>
                                " . ($status === 1 ? 'Reabrir' : 'Finalizar') . "
                            </button>
                        </td>
                      </tr>";

                if (!isset($itemsCache[$orderId])) {
                    $itemsCache[$orderId] = [];

                    $stmtIt = $db->prepare("
                        SELECT name, quantity, price, observacao
                        FROM pedidosvendas
                        WHERE order_id = ?
                        ORDER BY id ASC
                    ");

                    if ($stmtIt) {
                        $stmtIt->bind_param("i", $orderId);
                        $stmtIt->execute();
                        $resIt = $stmtIt->get_result();

                        while ($it = $resIt->fetch_assoc()) {
                            $itemsCache[$orderId][] = $it;
                        }

                        $stmtIt->close();
                    }
                }

                foreach ($itemsCache[$orderId] as $it) {
                    $q = (float)($it['quantity'] ?? 0);
                    $p = (float)($it['price'] ?? 0);
                    $sub = $q * $p;

                    $obsItem = trim((string)($it['observacao'] ?? ''));
                    $obsHtml = $obsItem !== ''
                        ? "<br><small class='obs-item'>Obs: " . e($obsItem) . "</small>"
                        : "";

                    echo "<tr class='item-row'>
                            <td class='item-time'>item</td>
                            <td class='item-desc text-start' colspan='3'>
                                " . e($q) . "x <strong>" . e($it['name'] ?? '') . "</strong>
                                {$obsHtml}
                            </td>
                            <td class='item-sub' style='white-space:nowrap;'>R$ " . money_br($sub) . "</td>
                            <td class='item-empty'></td>
                          </tr>";
                }
            }

            echo '</tbody></table>';
        } else {
            echo '<div class="p-5 text-center text-muted"><h5 class="m-0">Nenhum pedido hoje (ainda).</h5></div>';
        }

        $htmlTabela = ob_get_clean();

        echo json_encode([
            'html' => $htmlTabela,
            'ids_atuais' => implode(',', $idsAtuaisTodos)
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    if ($action === 'get_order') {
        $orderId = (int)($_POST['order_id'] ?? 0);

        if ($orderId <= 0) {
            echo json_encode(['ok' => false, 'error' => 'order_id inválido']);
            exit;
        }

        $data = fetchOrderData($db, $orderId);
        if (!$data) {
            echo json_encode(['ok' => false, 'error' => 'Pedido não encontrado']);
            exit;
        }

        echo json_encode([
            'ok' => true,
            'head' => $data['head'],
            'items' => $data['items']
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    if ($action === 'set_status') {
        $orderId = (int)($_POST['order_id'] ?? 0);
        $status = (int)($_POST['status'] ?? 0);

        if ($orderId <= 0 || ($status !== 0 && $status !== 1)) {
            echo json_encode(['ok' => false, 'error' => 'Parâmetros inválidos']);
            exit;
        }

        $stmt = $db->prepare("
            INSERT INTO pedidos_status(order_id, status)
            VALUES(?, ?)
            ON DUPLICATE KEY UPDATE status = VALUES(status)
        ");

        if (!$stmt) {
            echo json_encode(['ok' => false, 'error' => 'Sem permissão/erro ao preparar statement']);
            exit;
        }

        $stmt->bind_param("ii", $orderId, $status);
        $ok = $stmt->execute();
        $stmt->close();

        echo json_encode(['ok' => (bool)$ok]);
        exit;
    }

    echo json_encode(['ok' => false, 'error' => 'Ação inválida']);
    exit;
}

// ---------------------------------------------------------------------------------
// PAGE (admin UI)
// ---------------------------------------------------------------------------------
include('../inc/header.php');
include('./inc/nav.php');
?>
<style>
    body {
        background-image: url(../../images/bg_acai.png);
        background-repeat: repeat-y;
        background-size: 100%;
        background-color: #000;
    }
    div#offcanvasDarkNavbar { background-color: #2e0635 !important; }
    a.nav-link { font-weight: 700; }
    a.nav-link:hover { color: #fff; }

    .kitchen-wrap{
        width: 95%;
        margin: 20px auto;
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 0 20px rgba(0,0,0,0.45);
        padding: 18px;
        min-height: 75vh;
    }
    .kitchen-head{
        display:flex;
        justify-content:space-between;
        align-items:center;
        gap:12px;
        flex-wrap:wrap;
        margin-bottom: 10px;
    }
    .kitchen-title{
        display:flex;
        align-items:center;
        gap:10px;
        margin: 0;
        color:#444;
        font-weight:700None;
        letter-spacing: .3px;
    }
    .pulsar{
        width: 12px;
        height: 12px;
        background-color: #1ee800;
        border-radius: 50%;
        display: inline-block;
        box-shadow: 0 0 0 0 rgba(30, 232, 0, 0.7);
        animation: pulse-green 2s infinite;
    }
    @keyframes pulse-green {
        0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(30, 232, 0, 0.7); }
        70% { transform: scale(1); box-shadow: 0 0 0 10px rgba(0, 0, 0, 0); }
        100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(0, 0, 0, 0); }
    }

    #status-conexao{
        text-align:center;
        font-size:0.85rem;
        color:#777;
        margin: 6px 0 12px;
    }

    .table-admin { background:#fff; color:#333; }
    .table-admin thead th{
        background:#2e0635 !important;
        color:#fff !important;
        border-color: rgba(255,255,255,.15) !important;
        font-size:.82rem;
    }
    .table-admin tbody td{
        background:#fff !important;
        color:#333 !important;
        border-color:#ddd !important;
        font-size:.92rem;
        word-wrap: break-word;
    }
    .table-admin tbody tr.pedido-row td{
        background:#CCA9DD !important;
        color:#000 !important;
        font-weight:700 !important;
    }
    .table-admin td, .table-admin th { border: 1px solid #ddd; }

    .hora { font-weight:600; color:#333; }

    .pedido-mini{
        font-size:.80rem;
        font-weight:700None;
        color:#111;
        margin-top:2px;
    }

    .badge-pendente{ color:#111 !important; }

    .table-admin tbody tr.item-row td{
        background:#fff !important;
        color:#333 !important;
        font-weight:400 !important;
        font-size:.88rem;
    }
    .item-time{
        font-size:.78rem !important;
        color:#666 !important;
        font-weight:700 !important;
        text-transform: uppercase;
    }
    .item-desc{ padding-left:16px !important; }
    .obs-item{ color:#b00020; font-weight:700; font-size:.78rem; }

    .filters{
        display:flex;
        gap:8px;
        align-items:center;
        flex-wrap:wrap;
    }
    .filters .btn{ font-weight:700; }

    .sound-toggle{
        display:flex;
        align-items:center;
        gap:8px;
        background:#f6f6f6;
        border:1px solid #ddd;
        border-radius:10px;
        padding:8px 10px;
    }
    .sound-toggle small{ color:#666; }

    #cupom-termico { display:none; }

    @media print {
        @page { margin: 0; size: auto; }
        body * { visibility: hidden; height: 0; overflow: hidden; background: transparent; }
        #cupom-termico, #cupom-termico * { visibility: visible; height: auto; display: block; }
        #cupom-termico {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            max-width: 80mm;
            padding: 5px 0;
            font-family: 'Courier New', Courier, monospace;
            font-size: 12px;
            line-height: 1.2;
            color: #000;
        }
        .termica-header {
            text-align: center;
            border-bottom: 1px dashed #000;
            padding-bottom: 5px;
            margin-bottom: 5px;
        }
        .termica-header h2 {
            font-size: 16px;
            margin: 0;
        }
        .termica-dados {
            font-size: 12px;
            margin-bottom: 10px;
            border-bottom: 1px dashed #000;
            padding-bottom: 5px;
        }
        .termica-item { display: flex; margin-bottom: 5px; }
        .termica-qtd { width: 12%; font-weight: bold; }
        .termica-nome { width: 88%; }
        .termica-obs { font-size: 10px; margin-left: 12%; font-weight: bold; }
        .termica-total {
            text-align: right;
            font-size: 16px;
            font-weight: bold;
            border-top: 1px dashed #000;
            margin-top: 10px;
            padding-top: 5px;
        }
    }
</style>

<div class="kitchen-wrap">
    <div class="kitchen-head">
        <h4 class="kitchen-title"><span class="pulsar"></span>Pedidos em tempo real</h4>

        <div class="filters">
            <div class="btn-group" role="group" aria-label="Filtro">
                <button type="button" class="btn btn-outline-dark js-filter active" data-filter="pendentes">Pendentes</button>
                <button type="button" class="btn btn-outline-dark js-filter" data-filter="finalizados">Finalizados</button>
                <button type="button" class="btn btn-outline-dark js-filter" data-filter="todos">Todos</button>
            </div>

            <div class="sound-toggle">
                <button type="button" class="btn btn-sm btn-dark" id="btn-sound">Ativar som</button>
                <small id="sound-status">desligado</small>
            </div>
        </div>
    </div>

    <div id="status-conexao">Aguardando atualização...</div>

    <div id="tabela-conteudo" class="rounded" style="overflow:hidden;">
        <div class="p-4 text-center text-muted">
            <img src="https://i.gifer.com/ZKZg.gif" width="42" alt="Carregando">
        </div>
    </div>
</div>

<div id="cupom-termico">
    <div class="termica-header">
        <h2>BRABO AÇAÍ</h2>
        <p>PEDIDO: #<span id="print-id">000</span></p>
        <p id="print-data">00/00/0000 00:00</p>
    </div>

    <div class="termica-dados">
        CLIENTE: <span id="print-cliente">---</span><br>
        END: <span id="print-endereco">---</span><br>
        OBS PEDIDO: <span id="print-obs-geral">---</span>
    </div>

    <div style="font-weight:bold; margin-bottom:5px;">ITENS:</div>
    <div id="print-itens-lista"></div>

    <div class="termica-total">
        TOTAL: R$ <span id="print-total">0,00</span>
    </div>
    <br>.
</div>

<audio id="alert-audio" preload="auto">
    <source src="assets/alert.mp3" type="audio/mpeg">
</audio>

<script src="https://code.jquery.com/jquery-3.7.1.js"></script>

<script>
    let known_ids = "";
    let currentFilter = "pendentes";
    let soundEnabled = true;
    let __knownInit = false;

    const SOUND_KEY = "brabo_admin_sound";

    try {
        const sv = localStorage.getItem(SOUND_KEY);
        if (sv !== null) soundEnabled = (sv === "1");
    } catch(e) {}

    // -----------------------------
    // Auto print (Chrome kiosk)
    // -----------------------------
    const AUTO_PRINT_KEY = "brabo_admin_autoprint";
    const PRINTED_KEY = "brabo_admin_printed_ids";
    let autoPrintEnabled = true;
    let printedIds = new Set();

    try {
        const ap = localStorage.getItem(AUTO_PRINT_KEY);
        if (ap === "0") autoPrintEnabled = false;

        const raw = localStorage.getItem(PRINTED_KEY) || "";
        raw.split(",").map(s => s.trim()).filter(Boolean).forEach(id => printedIds.add(String(id)));
    } catch(e) {}

    function rememberPrinted(orderId) {
        if (!orderId) return;
        const id = String(orderId);
        if (printedIds.has(id)) return;

        printedIds.add(id);

        try {
            localStorage.setItem(PRINTED_KEY, Array.from(printedIds).slice(-200).join(","));
        } catch(e) {}
    }

    function alreadyPrinted(orderId) {
        if (!orderId) return false;
        return printedIds.has(String(orderId));
    }

    function autoPrintOrder(orderId) {
        if (!autoPrintEnabled || !orderId) return;

        const id = String(orderId);
        if (alreadyPrinted(id)) return;
        if (printQueue.includes(id)) return;

        printQueue.push(id);
        processPrintQueue();
    }

    let printQueue = [];
    let __printingNow = false;
    let __afterPrintHooked = false;

    function hookAfterPrintOnce() {
        if (__afterPrintHooked) return;
        __afterPrintHooked = true;

        window.addEventListener('afterprint', () => {
            __printingNow = false;
            processPrintQueue();
        });
    }

    function processPrintQueue() {
        hookAfterPrintOnce();

        if (__printingNow || !printQueue.length) return;

        const nextId = printQueue.shift();
        if (!nextId) return;

        if (alreadyPrinted(nextId)) {
            processPrintQueue();
            return;
        }

        __printingNow = true;

        fetchOrder(parseInt(nextId, 10), function(err, resp) {
            if (err) {
                __printingNow = false;
                processPrintQueue();
                return;
            }

            prepararImpressaoFromResponse(resp);
            rememberPrinted(nextId);

            setTimeout(() => {
                try { window.print(); } catch(e) {}

                setTimeout(() => {
                    if (__printingNow) {
                        __printingNow = false;
                        processPrintQueue();
                    }
                }, 2500);
            }, 250);
        });
    }

    // -----------------------------
    // Audio unlock
    // -----------------------------
    let __audioUnlocked = false;

    async function unlockAudioOnce() {
        if (__audioUnlocked) return;
        __audioUnlocked = true;

        const audio = document.getElementById("alert-audio");
        if (audio) {
            try {
                audio.volume = 0.01;
                await audio.play();
                audio.pause();
                audio.currentTime = 0;
                audio.volume = 1;
            } catch(e) {}
        }

        try {
            const AC = window.AudioContext || window.webkitAudioContext;
            if (AC) {
                const ctx = new AC();
                await ctx.resume();
                ctx.close();
            }
        } catch(e) {}
    }

    window.addEventListener("pointerdown", unlockAudioOnce, { once: true, passive: true });
    window.addEventListener("keydown", unlockAudioOnce, { once: true, passive: true });

    function setSoundUI() {
        const btn = $("#btn-sound");
        const label = $("#sound-status");

        if (soundEnabled) {
            btn.text("Som ligado");
            label.text("ligado");
            btn.removeClass("btn-dark").addClass("btn-success");
        } else {
            btn.text("Ativar som");
            label.text("desligado");
            btn.removeClass("btn-success").addClass("btn-dark");
        }
    }
    setSoundUI();

    function beepFallback() {
        try {
            const AudioContext = window.AudioContext || window.webkitAudioContext;
            if (!AudioContext) return;

            const ctx = new AudioContext();
            const o = ctx.createOscillator();
            const g = ctx.createGain();

            o.type = "sine";
            o.frequency.value = 880;
            g.gain.value = 0.08;

            o.connect(g);
            g.connect(ctx.destination);

            o.start();

            setTimeout(() => {
                o.stop();
                ctx.close();
            }, 180);
        } catch (e) {}
    }

    async function tocarAlerta() {
        document.title = "🔔 NOVO PEDIDO! - BRABO AÇAÍ";
        setTimeout(() => {
            document.title = "Admin - Brabo Açaí";
        }, 5000);

        if (!soundEnabled) return;

        unlockAudioOnce();

        const audio = document.getElementById("alert-audio");
        if (!audio) {
            beepFallback();
            return;
        }

        try {
            audio.currentTime = 0;
            await audio.play();
        } catch (e) {
            beepFallback();
        }
    }

    $("#btn-sound").on("click", async function() {
        soundEnabled = !soundEnabled;

        try {
            localStorage.setItem(SOUND_KEY, soundEnabled ? "1" : "0");
        } catch(e) {}

        setSoundUI();

        if (soundEnabled) {
            unlockAudioOnce();

            const audio = document.getElementById("alert-audio");
            if (audio) {
                try {
                    audio.volume = 0.01;
                    await audio.play();
                    audio.pause();
                    audio.currentTime = 0;
                    audio.volume = 1;
                } catch(e) {}
            }
        }
    });

    function prepararImpressaoFromResponse(resp) {
        const head = resp.head || {};
        const items = resp.items || [];

        $("#print-id").text(head.order_id || '');
        $("#print-cliente").text(head.cliente_nome || '');
        $("#print-endereco").text(head.cliente_endereco || '');
        $("#print-obs-geral").text(head.observacao || '---');
        $("#print-data").text(head.order_date || '');

        const total = parseFloat(head.total_pedido || 0);
        $("#print-total").text(total.toFixed(2).replace('.', ','));

        let itensHtml = "";
        items.forEach(function(item) {
            const obs = item.obs ? '<div class="termica-obs">(' + item.obs + ')</div>' : '';
            itensHtml += '<div class="termica-item">' +
                            '<div class="termica-qtd">' + (item.qtd || '') + 'x</div>' +
                            '<div class="termica-nome">' + (item.nome || '') + obs + '</div>' +
                         '</div>';
        });

        $("#print-itens-lista").html(itensHtml);
    }

    function fetchOrder(orderId, cb) {
        $.ajax({
            url: 'painel.php',
            type: 'POST',
            dataType: 'json',
            data: { action: 'get_order', order_id: orderId },
            success: function(resp) {
                if (resp && resp.ok) cb(null, resp);
                else cb(resp?.error || "Erro ao buscar pedido");
            },
            error: function() {
                cb("Erro de conexão");
            }
        });
    }

    function atualizarPedidos() {
        $.ajax({
            url: 'painel.php',
            type: 'POST',
            dataType: 'json',
            data: { action: 'check_orders', filter: currentFilter },
            success: function(response) {
                const d = new Date();
                $("#status-conexao").text("Última verificação: " + d.toLocaleTimeString());
                $("#tabela-conteudo").html(response.html || '');

                const prevKnown = String(known_ids || "");
                const prevSet = new Set(prevKnown.split(",").map(s => s.trim()).filter(Boolean));

                const idsNowStr = (response.ids_atuais !== undefined)
                    ? String(response.ids_atuais || "")
                    : prevKnown;

                const nowSet = new Set(idsNowStr.split(",").map(s => s.trim()).filter(Boolean));

                if (!__knownInit) {
                    __knownInit = true;
                    known_ids = idsNowStr;
                    return;
                }

                known_ids = idsNowStr;

                const novos = [];
                nowSet.forEach(id => {
                    if (!prevSet.has(id)) novos.push(id);
                });

                if (novos.length) {
                    novos.sort((a, b) => parseInt(a, 10) - parseInt(b, 10));

                    tocarAlerta();

                    for (const id of novos) {
                        autoPrintOrder(parseInt(id, 10));
                    }
                }
            },
            error: function() {
                $("#status-conexao").text("Erro de conexão. Tentando novamente...");
            }
        });
    }

    $(document).on("click", ".js-filter", function() {
        $(".js-filter").removeClass("active");
        $(this).addClass("active");
        currentFilter = $(this).data("filter") || "pendentes";
        atualizarPedidos();
    });

    $(document).on("click", ".js-print", function() {
        const orderId = parseInt($(this).data("order-id"), 10) || 0;
        if (!orderId) return;

        fetchOrder(orderId, function(err, resp) {
            if (err) return alert(err);
            prepararImpressaoFromResponse(resp);
            window.print();
        });
    });

    $(document).on("click", ".js-whats", function() {
        const orderId = parseInt($(this).data("order-id"), 10) || 0;
        if (!orderId) return;

        fetchOrder(orderId, function(err, resp) {
            if (err) return alert(err);

            const head = resp.head || {};
            const items = resp.items || [];

            const itensLinha = [];
            for (let i = 0; i < items.length; i++) {
                const qtdRaw = items[i].qtd ?? items[i].quantity ?? 0;
                const qtd = Math.round(parseFloat(qtdRaw) || 0);
                const nome = String(items[i].nome ?? items[i].name ?? "").trim();

                if (!nome || qtd <= 0) continue;

                itensLinha.push(`${qtd}x ${nome}`);
                if (itensLinha.length >= 8) break;
            }

            const itensTxt = itensLinha.length ? itensLinha.join("; ") : "---";
            const nomeCliente = String(head.cliente_nome || "").trim();

            let msg =
                "*BRABO ACAI*\n" +
                "PEDIDO RECEBIDO COM SUCESSO!\n" +
                (nomeCliente ? `Cliente: ${nomeCliente}\n` : "") +
                `*Pedido:* #${orderId}\n` +
                `*Itens:* ${itensTxt}\n\n` +
                "Tempo estimado: 40 a 60 min.";

            try { msg = msg.normalize("NFC"); } catch (e) {}

            let phone = String(head.cliente_contato || "");
            phone = phone.replace(/\D/g, "");

            if ((phone.length === 10 || phone.length === 11) && !phone.startsWith("55")) {
                phone = "55" + phone;
            }

            if (!phone || phone.length < 12) {
                return alert("Telefone do cliente invalido ou nao informado no pedido.");
            }

            const url = "https://wa.me/" + phone + "?text=" + encodeURIComponent(msg);
            window.open(url, "_blank");
        });
    });

    $(document).on("click", ".js-toggle", function() {
        const orderId = parseInt($(this).data("order-id"), 10) || 0;
        const next = parseInt($(this).data("next"), 10);

        if (!orderId || (next !== 0 && next !== 1)) return;

        $.ajax({
            url: 'painel.php',
            type: 'POST',
            dataType: 'json',
            data: { action: 'set_status', order_id: orderId, status: next },
            success: function(resp) {
                if (!resp || !resp.ok) {
                    alert(resp?.error || "Não foi possível alterar o status. Verifique permissões do banco.");
                    return;
                }
                atualizarPedidos();
            },
            error: function() {
                alert("Erro de conexão ao alterar status.");
            }
        });
    });

    $(document).ready(function() {
        atualizarPedidos();
        setInterval(atualizarPedidos, 5000);
    });
</script>

</body>
</html>

<?php include('../inc/footer.php'); ?>