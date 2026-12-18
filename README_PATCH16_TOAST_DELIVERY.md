# Patch 16 — Toasts, taxa de entrega e peso tipográfico

Alterações aplicadas:

- Toast global no sistema público.
- Toast ao adicionar produto ao carrinho.
- Toast ao limpar carrinho.
- Toast ao remover item do carrinho, preservado após reload.
- Toast para falhas de carregamento/pesquisa do cardápio.
- Taxa de entrega ajustada para R$ 5,00 em `form.php` e `process_order.php`.
- Total do checkout e resumo final passam a somar a taxa de entrega.
- WhatsApp do pedido passa a exibir Delivery R$ 5,00 e total com delivery.
- `inc/header.php` agora carrega `css/foods.css` globalmente quando existir.
- Todos os `font-weight` numéricos acima de 700 foram reduzidos para 700.

Arquivos principais alterados:

- `css/foods.css`
- `js/script.js`
- `cart.php`
- `form.php`
- `process_order.php`
- `inc/header.php`
- arquivos admin/public com `font-weight` acima de 700.
