<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$paginaAtual = basename($_SERVER["SCRIPT_NAME"] ?? '');

$count = 0;
if (isset($_SESSION["cart"]) && is_array($_SESSION["cart"])) {
    $count = count($_SESSION["cart"]);
}

$mostrarCardapio = true;
$mostrarCarrinho = true;

if ($paginaAtual === 'index.php') {
    $mostrarCardapio = false;
    $mostrarCarrinho = true;
} elseif ($paginaAtual === 'cart.php') {
    $mostrarCardapio = true;
    $mostrarCarrinho = false;
}
?>

<ul class="nav nav-tabs justify-content-center mt-3 mb-3 top-menu-escondidinho <?php echo ($paginaAtual === 'index.php') ? 'top-menu-index' : 'top-menu-index'; ?>">
    <?php if ($mostrarCardapio): ?>
        <li class="nav-item">
            <a href="index.php" class="nav-link top-menu-btn" aria-current="page">
                <i class="bi bi-postcard-fill"></i>
                <span>Cardápio</span>
            </a>
        </li>
    <?php endif; ?>

    <?php if ($mostrarCarrinho): ?>
        <li class="nav-item">
            <a href="cart.php" class="nav-link top-menu-btn" aria-current="page">
                <div class="cart-nav">
                    <i class="bi bi-cart-fill"></i>
                    <span class="cart-label">Carrinho</span>
                    <span class="item-count"><?php echo (int)$count; ?></span>
                </div>
            </a>
        </li>
    <?php endif; ?>
</ul>