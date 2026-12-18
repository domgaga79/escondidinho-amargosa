<?php
include_once 'config/Database.php';
include('inc/header.php');
?>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery.session@1.0.0/jquery.session.min.js"></script>

<style>
    :root {
        --esc-vinho: #8f111a;
        --esc-vinho-escuro: #4a070d;
        --esc-creme: #f8f1df;
        --esc-creme-2: #efe3c2;
        --esc-dourado: #d9b24c;
        --esc-amarelo: #f2c94c;
        --esc-verde: #2f8f62;
        --esc-texto: #2b1a16;
        --esc-texto-suave: #6a5148;
        --esc-branco: #ffffff;
        --esc-borda: rgba(74, 7, 13, 0.12);
        --esc-sombra: rgba(74, 7, 13, 0.18);
        --esc-sombra-forte: rgba(74, 7, 13, 0.28);
    }

    html,
    body {
        max-width: 100%;
        overflow-x: hidden !important;
    }

    body {
        color: var(--esc-texto);
        background:
            linear-gradient(rgba(248, 241, 223, 0.88), rgba(248, 241, 223, 0.92)),
            url("./images/bg_acai.png") center top / cover fixed no-repeat !important;
    }

    a {
        cursor: pointer;
        color: var(--esc-vinho);
    }

    a:hover {
        color: var(--esc-vinho-escuro) !important;
    }

    .loader {
        display: none;
    }

    .logo_brabo {
        max-width: 150px !important;
        width: 150px !important;
        height: auto;
        object-fit: contain;
        display: block;
        margin: 0 auto 8px;
        padding: 4px;
        border-radius: 18px;

        backdrop-filter: blur(4px);
        transition: transform 0.18s ease, filter 0.18s ease;
    }

    .logo_brabo:hover {
        transform: translateY(-1px) scale(1.015);
        filter: brightness(1.02);
    }

    .cart_container {
        width: min(1080px, calc(100% - 18px));
        margin: 0 auto 42px;
    }

    .cart_container .container-fluid {
        padding-left: 0;
        padding-right: 0;
    }

    .cart_container .row {
        margin-left: 0 !important;
        margin-right: 0 !important;
    }

    .cart-panel,
    .row.conteudo_carrinho {
        width: 100%;
        position: relative;
        display: block;
        background: rgba(255, 255, 255, 0.94);
        border: 1px solid var(--esc-borda);
        border-radius: 26px;
        padding: 22px;
        box-shadow: 0 18px 44px rgba(74, 7, 13, 0.16);
        backdrop-filter: blur(4px);
        overflow: hidden;
    }

    .row.conteudo_carrinho::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 6px;
        background: linear-gradient(90deg, var(--esc-vinho), var(--esc-dourado), var(--esc-verde));
    }

    .cart-title {
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin: 4px 0 18px;
        color: var(--esc-vinho-escuro);
    }

    .cart-title h5 {
        margin: 0;
        font-size: 1.2rem;
        font-weight: 700None;
        letter-spacing: -0.02em;
    }

    .cart-title .cart-title-pill {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 34px;
        padding: 6px 12px;
        border-radius: 999px;
        background: rgba(217, 178, 76, 0.18);
        color: var(--esc-vinho-escuro);
        font-size: 0.82rem;
        font-weight: 700None;
        border: 1px solid rgba(217, 178, 76, 0.28);
    }

    .cart-table-wrap {
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        border-radius: 20px;
        border: 1px solid rgba(74, 7, 13, 0.10);
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.5);
    }

    table.cart-table,
    table.table.table-striped {
        width: 100%;
        min-width: 680px;
        margin: 0;
        border-collapse: separate;
        border-spacing: 0;
        text-align: center;
        overflow: hidden;
        background: rgba(255, 255, 255, 0.86);
    }

    .cart-table thead th,
    table.table.table-striped thead th {
        background: linear-gradient(135deg, var(--esc-vinho), var(--esc-vinho-escuro));
        color: #fff;
        border: 0 !important;
        padding: 14px 12px;
        font-size: 0.86rem;
        font-weight: 700None;
        letter-spacing: 0.01em;
        white-space: nowrap;
        vertical-align: middle;
    }

    .cart-table tbody td,
    table.table.table-striped tbody td {
        padding: 14px 12px;
        border-top: 1px solid rgba(74, 7, 13, 0.08);
        vertical-align: middle;
        color: var(--esc-texto);
        font-size: 0.92rem;
    }

    .cart-table tbody tr:nth-child(even),
    table.table.table-striped tbody tr:nth-child(even) {
        background: rgba(248, 241, 223, 0.38);
    }

    .cart-product {
        text-align: left !important;
        font-weight: 700None;
        color: var(--esc-vinho-escuro) !important;
        line-height: 1.3;
    }

    .cart-qtd {
        font-weight: 700None;
        color: var(--esc-vinho-escuro) !important;
    }

    .cart-money {
        text-align: right !important;
        white-space: nowrap;
        font-weight: 700None;
    }

    .cart-total-row td {
        background: rgba(217, 178, 76, 0.14) !important;
        border-top: 2px solid rgba(217, 178, 76, 0.36) !important;
        font-size: 1rem !important;
    }

    .cart-total-label {
        text-align: right !important;
        color: var(--esc-vinho-escuro) !important;
        font-weight: 700 !important;
    }

    .subtotal strong {
        color: var(--esc-vinho);
        font-size: 1.08rem;
    }

    .remover {
        width: 38px;
        height: 38px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 14px;
        color: #fff !important;
        background: linear-gradient(135deg, #b91c1c, #7f1d1d);
        box-shadow: 0 8px 18px rgba(127, 29, 29, 0.18);
        transition: transform 0.18s ease, box-shadow 0.18s ease;
        text-decoration: none !important;
    }

    .remover:hover {
        transform: translateY(-1px);
        box-shadow: 0 10px 22px rgba(127, 29, 29, 0.24);
    }

    .cart-actions {
        width: 100%;
        display: grid;
        grid-template-columns: 1fr auto;
        gap: 12px;
        margin-top: 20px;
        align-items: stretch;
    }

    .cart-actions-left,
    .cart-actions-right {
        display: flex;
        align-items: stretch;
        flex-wrap: wrap;
        gap: 10px;
    }

    .cart-actions-right {
        justify-content: flex-end;
    }

    .cart-actions form {
        margin: 0;
        display: flex;
        align-items: stretch;
    }

    .btn-cart-action,
    a.btn-cart-action,
    button.btn-cart-action {
        min-width: 150px;
        min-height: 46px;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 8px;
        padding: 11px 16px !important;
        border-radius: 999px !important;
        border: 1px solid rgba(255, 255, 255, 0.20) !important;
        color: #fff !important;
        background: linear-gradient(135deg, var(--esc-vinho), var(--esc-vinho-escuro)) !important;
        font-size: 0.92rem !important;
        font-weight: 700 !important;
        line-height: 1 !important;
        text-decoration: none !important;
        white-space: nowrap;
        box-shadow:
            0 10px 22px rgba(74, 7, 13, 0.18),
            inset 0 1px 0 rgba(255, 255, 255, 0.14) !important;
        transition: transform 0.18s ease, box-shadow 0.18s ease, filter 0.18s ease !important;
        cursor: pointer;
    }

    .btn-cart-action:hover,
    a.btn-cart-action:hover,
    button.btn-cart-action:hover {
        color: #fff !important;
        transform: translateY(-1px);
        filter: brightness(1.04);
        box-shadow:
            0 14px 28px rgba(74, 7, 13, 0.26),
            inset 0 1px 0 rgba(255, 255, 255, 0.18) !important;
    }

    .btn-cart-action:active {
        transform: translateY(0);
    }

    .btn-cart-action .bi {
        width: 26px;
        height: 26px;
        min-width: 26px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: rgba(242, 201, 76, 0.18);
        color: var(--esc-amarelo);
        font-size: 0.95rem;
        line-height: 1;
    }

    /* Variações padronizadas: mesmo formato, mudando só o tom */
    .btn-cart-action.is-danger {
        background: linear-gradient(135deg, #b91c1c, #7f1d1d) !important;
    }

    .btn-cart-action.is-primary {
        background: linear-gradient(135deg, var(--esc-vinho), var(--esc-vinho-escuro)) !important;
    }

    .btn-cart-action.is-success {
        background: linear-gradient(135deg, var(--esc-verde), #17623d) !important;
        min-width: 190px;
    }

    .btn-cart-action.is-success .bi {
        background: rgba(255, 255, 255, 0.16);
        color: #fff7d6;
    }

    .cart-empty-state {

        width: min(680px, 100%);
        margin: 0 auto;
        padding: 34px 18px;
        text-align: center;
        color: var(--esc-texto);
    }

    .cart-empty-icon {
        width: 76px;
        height: 76px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 24px;
        margin-bottom: 14px;
        background: linear-gradient(135deg, rgba(143, 17, 26, 0.10), rgba(217, 178, 76, 0.18));
        color: var(--esc-vinho);
        font-size: 2rem;
        border: 1px solid rgba(143, 17, 26, 0.12);
    }

    .cart-empty-state h4 {
        margin: 0 0 8px;
        font-size: 1.14rem;
        font-weight: 700None;
        color: var(--esc-vinho-escuro);
    }

    .cart-empty-state p {
        margin: 0 0 18px;
        color: var(--esc-texto-suave);
        font-size: 0.94rem;
    }

    @media (max-width: 768px) {
        .p-3 {
            padding: 12px !important;
        }

        .logo_brabo {
            max-width: 150px !important;
            width: 150px !important;
            border-radius: 16px;
            padding: 4px;
        }

        .cart_container {
            width: min(100% - 12px, 1080px);
            margin-bottom: 28px;
        }

        .row.conteudo_carrinho {
            border-radius: 22px;
            padding: 16px 12px;
        }

        .cart-title {
            align-items: flex-start;
            flex-direction: column;
            margin-bottom: 14px;
        }

        .cart-title h5 {
            font-size: 1.08rem;
        }

        .cart-table-wrap {
            border: 0;
            box-shadow: none;
            overflow: visible;
        }

        table.cart-table,
        table.table.table-striped {
            min-width: 0;
            border-spacing: 0 10px;
            background: transparent;
        }

        .cart-table thead,
        table.table.table-striped thead {
            display: none;
        }

        .cart-table tbody tr,
        table.table.table-striped tbody tr {
            display: grid;
            grid-template-columns: 1fr;
            gap: 0;
            margin-bottom: 10px;
            border-radius: 18px;
            overflow: hidden;
            background: rgba(255, 255, 255, 0.88) !important;
            border: 1px solid rgba(74, 7, 13, 0.10);
            box-shadow: 0 8px 18px rgba(74, 7, 13, 0.08);
        }

        .cart-table tbody td,
        table.table.table-striped tbody td {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            padding: 10px 12px;
            border-top: 1px solid rgba(74, 7, 13, 0.07);
            text-align: right !important;
        }

        .cart-table tbody td::before,
        table.table.table-striped tbody td::before {
            content: attr(data-label);
            min-width: 88px;
            text-align: left;
            color: var(--esc-texto-suave);
            font-size: 0.78rem;
            font-weight: 700None;
            text-transform: uppercase;
            letter-spacing: 0.03em;
        }

        .cart-product {
            align-items: flex-start !important;
            flex-direction: column;
            text-align: left !important;
        }

        .cart-product::before {
            margin-bottom: 3px;
        }

        .cart-total-row {
            background: rgba(217, 178, 76, 0.16) !important;
            border-color: rgba(217, 178, 76, 0.36) !important;
        }

        .cart-total-row td:empty,
        .cart-total-row td[data-label=""] {
            display: none !important;
        }

        .cart-total-label {
            display: none !important;
        }

        .cart-total-row .subtotal {
            justify-content: space-between !important;
            font-size: 1rem !important;
        }

        .cart-actions {
            flex-direction: column;
            align-items: stretch;
        }

        .cart-actions-left,
        .cart-actions-right,
        .cart-actions form,
        .cart-actions a,
        .cart-actions button {
            width: 100%;
        }

        .btn-cart-action {
            width: 100%;
            min-height: 46px;
        }
    }

    @media (max-width: 768px) {
        .cart-actions {
            grid-template-columns: 1fr;
            gap: 10px;
        }

        .cart-actions-left,
        .cart-actions-right,
        .cart-actions form {
            width: 100%;
        }

        .btn-cart-action,
        a.btn-cart-action,
        button.btn-cart-action,
        .btn-cart-action.is-success {
            width: 100%;
            min-width: 0;
            min-height: 46px;
            justify-content: center !important;
        }
    }


    /* PATCH 15 — uniformizar botões superiores Cardápio e Carrinho */
    .cart_container > .container-fluid > .row:first-child,
    .content.cart_container > .container-fluid > .row:first-child {
        width: 100%;
        display: flex !important;
        justify-content: center !important;
        align-items: center !important;
        margin: 0 0 16px !important;
        padding: 0 !important;
        overflow: visible !important;
    }

    .nav.nav-tabs,
    ul.nav.nav-tabs,
    .cart_container .nav.nav-tabs {
        width: 100%;
        display: flex !important;
        flex-wrap: wrap !important;

        align-items: center !important;
        gap: 10px !important;
        border: 0 !important;
        margin: 0 auto !important;
        padding: 0 8px !important;
        overflow: visible !important;
    }

    .nav.nav-tabs .nav-item,
    ul.nav.nav-tabs li,
    .cart_container .nav.nav-tabs .nav-item {
        margin: 0 !important;
        padding: 0 !important;
        display: flex !important;
        align-items: stretch !important;
    }

    .nav.nav-tabs .nav-link,
    .cart_container .nav.nav-tabs .nav-link {
        width: 178px !important;
        height: 48px !important;
        min-height: 48px !important;
        padding: 0 16px !important;
        margin: 0 !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 8px !important;
        border: 1px solid rgba(255, 255, 255, 0.22) !important;
        border-radius: 999px !important;
        background: linear-gradient(135deg, var(--esc-vinho), var(--esc-vinho-escuro)) !important;
        color: #fff !important;
        font-size: 0.92rem !important;
        font-weight: 700 !important;
        line-height: 1 !important;
        text-decoration: none !important;
        white-space: nowrap !important;
        box-shadow:
            0 10px 22px rgba(74, 7, 13, 0.18),
            inset 0 1px 0 rgba(255, 255, 255, 0.16) !important;
        transition: transform 0.18s ease, box-shadow 0.18s ease, filter 0.18s ease !important;
    }

    .nav.nav-tabs .nav-link:hover,
    .cart_container .nav.nav-tabs .nav-link:hover {
        color: #fff !important;
        transform: translateY(-1px);
        filter: brightness(1.04);
        box-shadow:
            0 14px 28px rgba(74, 7, 13, 0.26),
            inset 0 1px 0 rgba(255, 255, 255, 0.18) !important;
    }

    .nav.nav-tabs .nav-link.active,
    .cart_container .nav.nav-tabs .nav-link.active {
        background: linear-gradient(135deg, var(--esc-dourado), #b78618) !important;
        color: #3a160a !important;
        border-color: rgba(255, 255, 255, 0.38) !important;
    }

    .nav.nav-tabs .nav-link > .bi,
    .cart_container .nav.nav-tabs .nav-link > .bi,
    .cart-nav .bi,
    .cart-nav i {
        width: 26px !important;
        height: 26px !important;
        min-width: 26px !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        border-radius: 50% !important;
        background: rgba(242, 201, 76, 0.18) !important;
        color: var(--esc-amarelo) !important;
        font-size: 0.95rem !important;
        line-height: 1 !important;
    }

    .nav.nav-tabs .nav-link.active > .bi,
    .cart_container .nav.nav-tabs .nav-link.active > .bi,
    .nav.nav-tabs .nav-link.active .cart-nav .bi,
    .cart_container .nav.nav-tabs .nav-link.active .cart-nav .bi {
        background: rgba(74, 7, 13, 0.14) !important;
        color: #4a070d !important;
    }

    /* Normaliza o botão Carrinho quando ele vem dentro de .cart-nav */
    .nav.nav-tabs .cart-nav,
    .cart_container .nav.nav-tabs .cart-nav {
        width: 100% !important;
        height: 100% !important;
        min-height: 0 !important;
        padding: 0 !important;
        margin: 0 !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 8px !important;
        border: 0 !important;
        border-radius: 0 !important;
        background: transparent !important;
        color: inherit !important;
        font-size: inherit !important;
        font-weight: inherit !important;
        line-height: 1 !important;
        box-shadow: none !important;
        text-decoration: none !important;
        white-space: nowrap !important;
    }

    .nav.nav-tabs .cart-nav .item-count,
    .cart_container .nav.nav-tabs .cart-nav .item-count {
        min-width: 25px !important;
        height: 25px !important;
        padding: 0 8px !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        border-radius: 999px !important;
        background: linear-gradient(135deg, var(--esc-amarelo), var(--esc-dourado)) !important;
        color: var(--esc-vinho-escuro) !important;
        font-size: 0.78rem !important;
        font-weight: 700 !important;
        line-height: 1 !important;
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.32) !important;
    }

    .nav.nav-tabs .nav-link.active .cart-nav .item-count,
    .cart_container .nav.nav-tabs .nav-link.active .cart-nav .item-count {
        background: rgba(74, 7, 13, 0.15) !important;
        color: #3a160a !important;
    }

    @media (max-width: 768px) {
        .nav.nav-tabs,
        ul.nav.nav-tabs,
        .cart_container .nav.nav-tabs {
            gap: 8px !important;
            padding: 0 4px !important;
        }

        .nav.nav-tabs .nav-link,
        .cart_container .nav.nav-tabs .nav-link {
            width: calc(50vw - 22px) !important;
            max-width: 180px !important;
            min-width: 138px !important;
            height: 44px !important;
            min-height: 44px !important;
            padding: 0 12px !important;
            font-size: 0.86rem !important;
        }

        .nav.nav-tabs .nav-link > .bi,
        .cart-nav .bi,
        .cart-nav i {
            width: 24px !important;
            height: 24px !important;
            min-width: 24px !important;
            font-size: 0.9rem !important;
        }

        .nav.nav-tabs .cart-nav .item-count {
            min-width: 23px !important;
            height: 23px !important;
            font-size: 0.76rem !important;
            padding: 0 7px !important;
        }
    }


.cart-actions, .conteudo_carrinho > div:last-of-type {
    justify-content: center !important;
}

</style>

<?php include('inc/container.php'); ?>

<div class="p-3">
    <div class="div-flex" style="text-align: center;">
        <a href="index.php">
            <img src="./images/escondidinho.png" class="logo_brabo" alt="Escondidinho & Cia"/>
        </a>
    </div>
</div>

<div class="content cart_container">
    <div class="container-fluid">
        <div class="row">
            <?php include('top_menu.php'); ?>
        </div>

        <div class="row conteudo_carrinho">
            <?php
            if (!empty($_SESSION["cart"])) {
                $total = 0;
                $categoria = array();
                $totalItens = count($_SESSION["cart"]);
            ?>
                <div class="cart-title">
                    <h5><span class="bi bi-cart-check-fill"></span> Seu carrinho</h5>
                    <span class="cart-title-pill"><?php echo $totalItens; ?> item<?php echo $totalItens > 1 ? 's' : ''; ?> selecionado<?php echo $totalItens > 1 ? 's' : ''; ?></span>
                </div>

                <div class="cart-table-wrap">
                    <table class="table table-striped cart-table">
                        <thead class="thead-dark">
                            <tr>
                                <th style="text-align: left" width="52%">Produto</th>
                                <th style="text-align: center" width="10%">Qtd</th>
                                <th style="text-align: right" width="13%">Valor</th>
                                <th style="text-align: right" width="18%">Subtotal</th>
                                <th style="text-align: center" width="7%"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            foreach ($_SESSION["cart"] as $keys => $values) {
                                $categoria[] = $values["item_category"] ?? '';
                                $nomeProduto = htmlspecialchars($values["item_name"] ?? 'Produto', ENT_QUOTES, 'UTF-8');
                                $quantidade = (int)($values["item_quantity"] ?? 1);
                                $preco = (float)($values["item_price"] ?? 0);
                                $subtotal = $quantidade * $preco;
                                $total += $subtotal;
                            ?>
                                <tr>
                                    <td data-label="Produto" class="cart-product"><?php echo $nomeProduto; ?></td>
                                    <td data-label="Qtd" class="cart-qtd"><?php echo $quantidade; ?></td>
                                    <td data-label="Valor" class="cart-money">R$ <?php echo number_format($preco, 2, ',', '.'); ?></td>
                                    <td data-label="Subtotal" class="cart-money">R$ <?php echo number_format($subtotal, 2, ',', '.'); ?></td>
                                    <td data-label="Remover">
                                        <a class="remover bi-trash-fill" cart_key="<?php echo (int)$keys; ?>" title="Remover item" aria-label="Remover item"></a>
                                    </td>
                                </tr>
                            <?php } ?>

                            <tr class="cart-total-row">
                                <td data-label=""></td>
                                <td data-label=""></td>
                                <td data-label="" class="cart-total-label">Total:</td>
                                <td data-label="Total" class="subtotal cart-money"><strong>R$ <?php echo number_format($total, 2, ',', '.'); ?></strong></td>
                                <td data-label=""></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <?php
                $mystring = implode('', $categoria);

                $findme   = '1';
                $pos = strpos($mystring, $findme);

                $findme2   = '2';
                $pos2 = strpos($mystring, $findme2);

                $findme3   = '3';
                $pos3 = strpos($mystring, $findme3);

                // Bloco antigo de recheio adicional mantido desativado por segurança.
                ?>

                <div class="cart-actions">
                    <div class="cart-actions-left">
                        <button class="btn-cart-action is-danger limpar_carrinho" type="button">
                            <span class="bi bi-trash-fill"></span>
                            <span>Limpar</span>
                        </button>

                    </div>

                    <div class="cart-actions-right">
                        <form action="checkout.php" method="POST">
                            <input type="hidden" id="extra_hidden" name="extra_hidden" value="">
                            <button class="btn-cart-action is-success" type="submit">
                                <span class="bi bi-arrow-right-circle-fill"></span>
                                <span>Confirmar pedido</span>
                            </button>
                        </form>
                    </div>
                </div>

            <?php
            } else {
            ?>
                <div class="cart-empty-state">
                    <div class="cart-empty-icon"><span class="bi bi-basket"></span></div>
                    <h4>Seu carrinho está vazio</h4>
                    <p>Escolha seus pratos no cardápio para continuar o pedido.</p>

                </div>
            <?php
            }
            ?>
        </div>
    </div>
</div>

<script>
if (typeof window.showEscondidinhoToast !== 'function') {
    window.showEscondidinhoToast = function(message, type, timeout) {
        type = type || 'success';
        timeout = timeout || 2800;
        var icons = {success:'bi-check-circle-fill', info:'bi-info-circle-fill', warning:'bi-exclamation-triangle-fill', danger:'bi-x-circle-fill'};
        var $stack = $('.esc-toast-stack');
        if (!$stack.length) $stack = $('<div class="esc-toast-stack" aria-live="polite" aria-atomic="true"></div>').appendTo('body');
        var safeMessage = $('<div>').text(message || '').html();
        var $toast = $('<div class="esc-toast esc-toast-' + type + '"><span class="esc-toast-icon"><i class="bi ' + (icons[type] || icons.success) + '"></i></span><span class="esc-toast-message">' + safeMessage + '</span><button type="button" class="esc-toast-close" aria-label="Fechar">×</button></div>');
        $stack.append($toast);
        requestAnimationFrame(function(){ $toast.addClass('is-visible'); });
        var closeToast = function(){ $toast.removeClass('is-visible'); setTimeout(function(){ $toast.remove(); }, 240); };
        $toast.find('.esc-toast-close').on('click', closeToast);
        setTimeout(closeToast, timeout);
    };
}
$(function(){
    var pendingToast = sessionStorage.getItem('escToast');
    if (pendingToast) {
        try {
            pendingToast = JSON.parse(pendingToast);
            window.showEscondidinhoToast(pendingToast.message, pendingToast.type || 'success');
        } catch(e) {}
        sessionStorage.removeItem('escToast');
    }
});
</script>

<script>
$('.limpar_carrinho').on('click', function() {
  $.ajax({
    url: "save.php",
    type: "POST",
    data: {
        type: 7,
        action: 'empty'
    },
    cache: false,
    success: function(dataResult){
        try {
            JSON.parse(dataResult);
        } catch (e) {}

        $(".cart-nav .item-count").text('0');
        if (window.showEscondidinhoToast) {
            window.showEscondidinhoToast('Carrinho limpo com sucesso.', 'info');
        }
        $(".conteudo_carrinho").html(
            '<div class="cart-empty-state">' +
                '<div class="cart-empty-icon"><span class="bi bi-basket"></span></div>' +
                '<h4>Seu carrinho está vazio</h4>' +
                '<p>Escolha seus pratos no cardápio para continuar o pedido.</p>' +
                '<a href="index.php" class="btn-cart-action is-primary"><span class="bi bi-postcard-fill"></span> Ver cardápio</a>' +
            '</div>'
        );
    }
  })
})

$('.remover').on('click', function() {
    var cart_key = $(this).attr('cart_key');

  $.ajax({
    url: "save.php",
    type: "POST",
    data: {
        type: 8,
        action: 'delete',
        cart_key: cart_key
    },
    cache: false,
    success: function(dataResult){
        var count = parseInt($(".cart-nav .item-count").text() || '0', 10);
        if (count > 1) {
            $(".cart-nav .item-count").text(count - 1);
        }

        sessionStorage.setItem('escToast', JSON.stringify({
            message: 'Item removido do carrinho.',
            type: 'info'
        }));
        location.reload();
    }
  })
})

$("#extra").change(function(){
    var extra = $("#extra").val()
    $("#extra_hidden").val(extra)
    var preco = $(this).parent().parent().parent().find('.subtotal').children('strong')

  $.ajax({
    url: "save.php",
    type: "POST",
    data: {
        type: 11,
        extra: extra
    },
    cache: false,
    success: function(dataResult){
        const obj = JSON.parse(dataResult);
        preco.html('R$ ' + obj.subtotal)
    }
  })
})
</script>

</div>
</body>
</html>
