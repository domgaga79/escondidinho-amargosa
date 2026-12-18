// PATCH 16 — Toasts globais do Escondidinho
(function() {
    window.showEscondidinhoToast = function(message, type, timeout) {
        type = type || 'success';
        timeout = timeout || 2800;

        var icons = {
            success: 'bi-check-circle-fill',
            info: 'bi-info-circle-fill',
            warning: 'bi-exclamation-triangle-fill',
            danger: 'bi-x-circle-fill'
        };

        var $stack = $('.esc-toast-stack');
        if (!$stack.length) {
            $stack = $('<div class="esc-toast-stack" aria-live="polite" aria-atomic="true"></div>').appendTo('body');
        }

        var safeMessage = $('<div>').text(message || '').html();
        var icon = icons[type] || icons.success;
        var $toast = $(
            '<div class="esc-toast esc-toast-' + type + '">' +
                '<span class="esc-toast-icon"><i class="bi ' + icon + '"></i></span>' +
                '<span class="esc-toast-message">' + safeMessage + '</span>' +
                '<button type="button" class="esc-toast-close" aria-label="Fechar">×</button>' +
            '</div>'
        );

        $stack.append($toast);
        requestAnimationFrame(function() { $toast.addClass('is-visible'); });

        var closeToast = function() {
            $toast.removeClass('is-visible');
            setTimeout(function() { $toast.remove(); }, 240);
        };

        $toast.find('.esc-toast-close').on('click', closeToast);
        setTimeout(closeToast, timeout);
    };

    $(function() {
        var pendingToast = sessionStorage.getItem('escToast');
        if (pendingToast) {
            try {
                pendingToast = JSON.parse(pendingToast);
                window.showEscondidinhoToast(pendingToast.message, pendingToast.type || 'success');
            } catch (e) {}
            sessionStorage.removeItem('escToast');
        }
    });
})();

// PATCH 09 — Busca robusta do cardápio
function renderMensagemBusca(texto) {
    $(".html_lanches").html(
        '<div class="col-12">' +
            '<div class="search-empty-state">' + texto + '</div>' +
        '</div>'
    );
}

function carregarTodosProdutos() {
    $(".html_lanches").html('');

    $.ajax({
        url: "save.php",
        type: "POST",
        dataType: "json",
        data: { type: 5 },
        cache: false,
        beforeSend: function() {
            $('.loader').css({ display: "block" });
        },
        success: function(obj) {
            $(".html_lanches").html(obj.html_lanches || "");
            atualizarOpcaoProdutoSelecionada($(".html_lanches"));
        },
        error: function(xhr) {
            console.error("Erro ao carregar produtos:", xhr.responseText);
            renderMensagemBusca("Não foi possível carregar o cardápio. Atualize a página e tente novamente.");
            if (window.showEscondidinhoToast) { window.showEscondidinhoToast('Falha ao carregar o cardápio.', 'danger'); }
        },
        complete: function() {
            $('.loader').css({ display: "none" });
        }
    });
}

function executarBusca(q) {
    q = $.trim(q || "");

    if (q === "") {
        carregarTodosProdutos();
        return;
    }

    $(".html_lanches").html('');

    $.ajax({
        url: "save.php",
        type: "POST",
        dataType: "json",
        data: {
            type: 3,
            q: q
        },
        cache: false,
        beforeSend: function() {
            $('.loader').css({ display: "block" });
        },
        success: function(obj) {
            var html = $.trim(obj.html_lanches || "");
            var vazio = (
                html === "" ||
                html === "<div class='row'></div>" ||
                html === '<div class="row"></div>'
            );

            if (!vazio) {
                $(".html_lanches").html(obj.html_lanches);
                atualizarOpcaoProdutoSelecionada($(".html_lanches"));
                marcarCategoriaAtiva(null);
            } else {
                renderMensagemBusca('Nenhum prato encontrado para: <strong>"' + $('<div>').text(q).html() + '"</strong>');
            }

            $("#pesquisar").val(obj.q || q);
        },
        error: function(xhr) {
            console.error("Erro na busca:", xhr.responseText);
            renderMensagemBusca("Não foi possível pesquisar agora. Tente novamente em instantes.");
            if (window.showEscondidinhoToast) { window.showEscondidinhoToast('Falha na pesquisa.', 'danger'); }
        },
        complete: function() {
            $('.loader').css({ display: "none" });
        }
    });
}


// Variáveis para armazenar o conteúdo pré-carregado
let cacheAdicionaisBasicos = "";
let cacheAdicionaisCopo = "";
let cacheAdicionaisPagos = "";
let cacheAdicionaisBurger = "";

let cacheAdicionaisBatido = "";
let cacheAdicionaisBarca = "";

let cacheMonteCopo = "";
let cacheMonteBatido = "";
let cacheMonteBarca = "";
let cacheMonteShake = "";

let cacheTipos = "";
let cacheTiposShake = "";
let cacheTiposCobertura = "";

let cacheMolhoBurger = "";



$(document).ready(function() {
    // 2. Configuração do Autocomplete
    $("#pesquisar").autocomplete({
        source: availableClientes,
        select: function(event, ui) {
            // Quando o usuário seleciona um item da lista
            executarBusca(ui.item.value);
        },
        open: function() {
            $(".ui-front").css("padding-left", "12px");
        }
    });

    $("#pesquisar").focus();

    // Permitir busca ao apertar "Enter" no teclado
    $("#pesquisar").on('keypress', function(e) {
        if(e.which == 13) {
            executarBusca($(this).val());
            $(this).autocomplete("close"); // Fecha a lista de sugestões
        }
    });
    
    //Pré-carrega tipo 15
    $.ajax({
        url: "save.php",
        type: "POST",
        data: { type: 15 },
        success: function(dataResult) {
            const obj = JSON.parse(dataResult);
            cacheAdicionaisCopo = obj.combo_copo;
        }
    });

    //Pré-carrega tipo 13
    $.ajax({
        url: "save.php",
        type: "POST",
        data: { type: 13 },
        success: function(dataResult) {
            const obj = JSON.parse(dataResult);
            cacheAdicionaisBasicos = obj.combo;
        }
    });
    
    //Pré-carrega tipo 16
    $.ajax({
        url: "save.php",
        type: "POST",
        data: { type: 16 },
        success: function(dataResult) {
            const obj = JSON.parse(dataResult);
            cacheAdicionaisPagos = obj.combo_pago;
        }
    });
    
    //Pré-carrega tipo 17
    $.ajax({
        url: "save.php",
        type: "POST",
        data: { type: 17 },
        success: function(dataResult) {
            const obj = JSON.parse(dataResult);
            cacheAdicionaisBurger = obj.combo_burger;
        }
    });
    
    //Pré-carrega tipo 18
    $.ajax({
        url: "save.php",
        type: "POST",
        data: { type: 18 },
        success: function(dataResult) {
            const obj = JSON.parse(dataResult);
            cacheAdicionaisBurgerPagos = obj.combo_burger_pagos;
        }
    });
    
    //Pré-carrega tipo 19
    $.ajax({
        url: "save.php",
        type: "POST",
        data: { type: 19 },
        success: function(dataResult) {
            const obj = JSON.parse(dataResult);
            cacheMonteCopo = obj.monte_copo;
        }
    });
    
    //Pré-carrega tipo 20
    $.ajax({
        url: "save.php",
        type: "POST",
        data: { type: 20 },
        success: function(dataResult) {
            const obj = JSON.parse(dataResult);
            cacheMonteBatido = obj.monte_batido;
        }
    });
    
    //Pré-carrega tipo 21
    $.ajax({
        url: "save.php",
        type: "POST",
        data: { type: 21 },
        success: function(dataResult) {
            const obj = JSON.parse(dataResult);
            cacheAdicionaisBatido = obj.combo_batido;
        }
    });
    
    //Pré-carrega tipo 22 - 8 Barca
    $.ajax({
        url: "save.php",
        type: "POST",
        data: { type: 22 },
        success: function(dataResult) {
            const obj = JSON.parse(dataResult);
            cacheMonteBarca = obj.monte_barca;
        }
    });
    
    //Pré-carrega tipo 23
    $.ajax({
        url: "save.php",
        type: "POST",
        data: { type: 23 },
        success: function(dataResult) {
            const obj = JSON.parse(dataResult);
            cacheAdicionaisBarca = obj.combo_barca;
        }
    });
    
    //Pré-carrega tipo 24 - Shake
    $.ajax({
        url: "save.php",
        type: "POST",
        data: { type: 24 },
        success: function(dataResult) {
            const obj = JSON.parse(dataResult);
            cacheMonteShake = obj.monte_shake;
        }
    });
    
    //Pré-carrega tipo 25 - Tipos Shake
    $.ajax({
        url: "save.php",
        type: "POST",
        data: { type: 25 },
        success: function(dataResult) {
            const obj = JSON.parse(dataResult);
            cacheTiposShake = obj.tipos_shake;
        }
    });
    
    //Pré-carrega tipo 26 - Tipos
    $.ajax({
        url: "save.php",
        type: "POST",
        data: { type: 26 },
        success: function(dataResult) {
            const obj = JSON.parse(dataResult);
            cacheTipos = obj.tipos;
        }
    });
    
    //Pré-carrega tipo 27 - Tipos cobertura
    $.ajax({
        url: "save.php",
        type: "POST",
        data: { type: 27 },
        success: function(dataResult) {
            const obj = JSON.parse(dataResult);
            cacheTiposCobertura = obj.tipos_cobertura;
        }
    });
    
    //Pré-carrega tipo 28 - Molho Burger
    $.ajax({
        url: "save.php",
        type: "POST",
        data: { type: 28 },
        success: function(dataResult) {
            const obj = JSON.parse(dataResult);
            cacheMolhoBurger = obj.molho_burger;
        }
    });

});


// PATCH 09 — Eventos da busca
$(document).on('submit', '#form_pesquisar', function(e) {
    e.preventDefault();
    executarBusca($('#pesquisar').val());
});

$(document).on('click', '#search', function(e) {
    e.preventDefault();
    executarBusca($('#pesquisar').val());
});

let timerBuscaCardapio = null;

$(document).on('input search', '#pesquisar', function() {
    const termo = $.trim($(this).val() || "");

    clearTimeout(timerBuscaCardapio);

    timerBuscaCardapio = setTimeout(function() {
        if (termo.length === 0) {
            carregarTodosProdutos();
            return;
        }

        if (termo.length >= 2) {
            executarBusca(termo);
        }
    }, 350);
});

$(document).on('keydown', '#pesquisar', function(e) {
    if (e.key === 'Enter') {
        e.preventDefault();
        executarBusca($(this).val());
    }

    if (e.key === 'Escape') {
        $(this).val('');
        carregarTodosProdutos();
    }
});


// PATCH 10 — Marcação visual do botão selecionado
function marcarCategoriaAtiva(elemento) {
    $('.categorias, .todas').removeClass('active is-selected categoria-ativa');

    if (elemento && $(elemento).length) {
        $(elemento).addClass('active is-selected categoria-ativa');
    }
}

function atualizarOpcaoProdutoSelecionada(contexto) {
    var base = contexto ? $(contexto) : $(document);

    base.find('.produto-opcoes-box').each(function() {
        var box = $(this);
        box.find('.produto-opcao-label').removeClass('is-selected opcao-ativa');
        box.find('.produto-opcao:checked').closest('.produto-opcao-label').addClass('is-selected opcao-ativa');
    });
}

$(document).on('change', '.produto-opcao', function() {
    var card = $(this).closest('.mypanel, .produto-card');
    atualizarOpcaoProdutoSelecionada(card);
});

function atualizarPrecoTotal(container) {
    var displayTotal = container.find('h5.text span');
    var inputQtd = container.find('input[name="quantity"]');
    var quantity = parseInt(inputQtd.val()) || 1;
    
    // Pegar o preço base (item_price)
    var preco_unitario = parseFloat(container.find('input[name="item_price"]').val()) || 0;

    // Somar adicionais (pagos e de burger)
    var soma_adicionais = 0;
    container.find('.add_pagos:checked, .add_burger:checked').each(function() {
        var valor = parseFloat($(this).val());
        if (!isNaN(valor)) {
            soma_adicionais += valor;
        }
    });

    // Cálculo Final
    var valorTotal = (preco_unitario + soma_adicionais) * quantity;
    
    // Atualiza a tela
    displayTotal.html(valorTotal.toFixed(2).replace('.', ','));
}


// --- FUNÇÃO DE SOMA ---
$(document).on('click', '.soma', function() {
    var container = $(this).closest('.modal-content, .mypanel, .item-lista'); 
    var input = container.find('input[name="quantity"]');
    
    var qtdAtual = parseInt(input.val()) || 0;
    input.val(qtdAtual + 1);

    atualizarPrecoTotal(container);
});

// --- FUNÇÃO DE SUBTRAI ---
$(document).on('click', '.subtrai', function() {
    var container = $(this).closest('.modal-content, .mypanel, .item-lista');
    var input = container.find('input[name="quantity"]');
    
    var qtdAtual = parseInt(input.val()) || 0;

    if (qtdAtual > 1) {
        input.val(qtdAtual - 1);
        atualizarPrecoTotal(container);
    }
});


// Agora seu evento de clique fica instantâneo
$(document).on('click', '.com_add_acai', function() {
    var id_produto = $(this).parent().parent().find('input[name="item_id"]').val();
    var img_produto = $(this).parent().parent().find('img').attr('src');
    
    var descricao_produto = $(this).parent().parent().find('p.text').html();
    var valor_produto = $(this).parent().parent().find('h5.text').html();
    var buttons_add = $(this).parent().parent().find('.buttons').html();
    
    var nome_produto = $(this).parent().parent().find('input[name="item_name"]').val();
    const checkboxes = document.querySelectorAll('.limitar-checkbox');
    var novoValor = $('input#quantity' + id_produto).not('.modal input').val();

    $("#ModalAddProduto").modal("hide");
    $("#ModalAddAdicionais").modal("show");
    
    $('input[name="tipos_acai"]').prop('checked', false);
    $('input[id="acai_puro"]').prop('checked', true);

    $("#nome_produto_acai").html(nome_produto);
    $(".descricao").html(descricao_produto);
    
    $(".foto").html("<img src='" + img_produto + "' class='img-fluid' style='border-radius:15px; padding:10px; height:175px'>");
    $(".adicionais_valor").html("<h5 class='text'>" + valor_produto + "</h5>");
    $(".buttons_add").html(buttons_add);
    
    $('#ModalAddAdicionais').find('#quantity' + id_produto).val(novoValor);
    
    // --- INÍCIO: LIMPEZA DOS CHECKBOXES ---
    checkboxes.forEach(cb => {
        cb.checked = false;   // Desmarca
        cb.disabled = false;  // Reabilita (caso estivessem bloqueados)
    });
    // --- FIM: LIMPEZA ---
    
    if(id_produto == 3) { //shake
        $(".adicionais").html('');
        $(".adicionais_batido").html('');
        $(".adicionais_barca").html('');
        $(".adicionais_copo").html('');
        $(".adicionais_pagos").html('');
        
        $(".monte_batido").html('');
        $(".monte_batido").css("padding", "0");
        $(".monte_barca").html('');
        $(".monte_barca").css("padding", "0px");
        $(".monte_seu_copo").html('');
        $(".monte_seu_copo").css("padding", "0px");
        $(".monte_shake").html(cacheMonteShake);
        $(".monte_shake").css("padding", "10px");
        
        $(".tipos").html('');
        $(".tipos").css("padding", "0px");
        
        $(".tipos_shake").html(cacheTiposShake);
        $(".tipos_shake").css("padding", "10px");
        
        $(".tipos_cobertura").html('escolha a calda:<br>' + cacheTiposCobertura);
        $(".tipos_cobertura").css("padding", "10px");
        
        $('input[name="tamanho_shake"]:first').prop('checked', true);
        $('input[name="tipos_shake"]:first').prop('checked', true);
        $('input[name="tipos_cobertura"]:first').prop('checked', true);
        
    } else if(id_produto == 4) { //copo
        //alert(id_produto)
        $(".adicionais").html('');
        $(".adicionais_batido").html('');
        $(".adicionais_barca").html('');
        
        $(".adicionais_copo").html(cacheAdicionaisCopo);
        
        $(".monte_batido").html('');
        $(".monte_batido").css("padding", "0");
        
        $(".monte_barca").html('');
        $(".monte_barca").css("padding", "0px");
        
        $(".monte_shake").html('');
        $(".monte_shake").css("padding", "0px");
        
        $(".tipos_shake").html('');
        $(".tipos_shake").css("padding", "0px");
        
        $(".tipos_cobertura").html('');
        $(".tipos_cobertura").css("padding", "0px");
        
        $(".tipos").html(cacheTipos);
        $(".tipos").css("padding", "10px");
        
        $(".monte_seu_copo").html(cacheMonteCopo);
        $(".monte_seu_copo").css("padding", "10px");
        $(".adicionais_pagos").html(cacheAdicionaisPagos);
        
        $('input[name="tipos"]:first').prop('checked', true);
        $('input[name="tamanho_copo"]:first').prop('checked', true);
        
    } else if(id_produto == 5) { //batido
        //alert(id_produto)
        $(".adicionais").html('');
        $(".adicionais_copo").html('');
        $(".adicionais_barca").html('');
        
        $(".monte_seu_copo").html('');
        $(".monte_seu_copo").css("padding", "0");
        
        $(".monte_barca").html('');
        $(".monte_barca").css("padding", "0px");
        
        $(".monte_shake").html('');
        $(".monte_shake").css("padding", "0px");
        
        $(".tipos_shake").html('');
        $(".tipos_shake").css("padding", "0px");
        
        $(".tipos_cobertura").html('');
        $(".tipos_cobertura").css("padding", "0px");
        
        $(".tipos").html(cacheTipos);
        $(".tipos").css("padding", "10px");
        
        $(".adicionais").html('');
        $(".adicionais_batido").html(cacheAdicionaisBatido);
        
        $(".monte_batido").html(cacheMonteBatido);
        $(".monte_batido").css("padding", "10px");
        
        $(".adicionais_pagos").html('');
        
        $('input[name="tipos"]:first').prop('checked', true);
        $('input[name="tamanho_batido"]:first').prop('checked', true);
        
    } else if(id_produto == 7) {
        $(".adicionais").html('');
        $(".adicionais_batido").html('');
        $(".adicionais_copo").html(cacheAdicionaisCopo);
        $(".adicionais_barca").html('');
        
        $(".monte_batido").html('');
        $(".monte_batido").css("padding", "0");
        
        $(".monte_barca").html('');
        $(".monte_barca").css("padding", "0px");
        
        $(".monte_shake").html('');
        $(".monte_shake").css("padding", "0px");
        
        $(".monte_seu_copo").html('');
        $(".monte_seu_copo").css("padding", "0px");
        
        $(".tipos_shake").html('');
        $(".tipos_shake").css("padding", "0px");
        
        $(".tipos_cobertura").html('');
        $(".tipos_cobertura").css("padding", "0px");
        
        $(".tipos").html(cacheTipos);
        $(".tipos").css("padding", "10px");
        
        $(".adicionais_pagos").html(cacheAdicionaisPagos);
        $('input[name="tipos"]:first').prop('checked', true);
        
    } else if(id_produto == 8) {
        $(".adicionais").html('');
        $(".adicionais_batido").html('');
        $(".adicionais_copo").html('');
        
        $(".monte_batido").html('');
        $(".monte_batido").css("padding", "0");
        
        $(".monte_seu_copo").html('');
        $(".monte_seu_copo").css("padding", "0px");
        
        $(".monte_barca").html(cacheMonteBarca);
        $(".monte_barca").css("padding", "10px");
        
        $(".monte_shake").html('');
        $(".monte_shake").css("padding", "0px");
        
        $(".tipos_shake").html('');
        $(".tipos_shake").css("padding", "0px");
        
        $(".tipos_cobertura").html('');
        $(".tipos_cobertura").css("padding", "0px");
        
        $(".tipos").html(cacheTipos);
        $(".tipos").css("padding", "10px");
        
        $(".adicionais_barca").html(cacheAdicionaisBarca);
        
        $(".adicionais_pagos").html('');
        $(".adicionais_pagos").css("padding", "0px");
        
        $('input[name="tipos"]:first').prop('checked', true);
        $('input[name="tamanho_barca"]:first').prop('checked', true);
        
    } else {
        $(".adicionais_copo").html('');
        $(".adicionais_batido").html('');
        $(".adicionais_barca").html('');
        
        $(".monte_seu_copo").html('');
        $(".monte_seu_copo").css("padding", "0");
        
        $(".monte_batido").html('');
        $(".monte_batido").css("padding", "0");
        
        $(".monte_barca").html('');
        $(".monte_barca").css("padding", "0px");
        
        $(".monte_shake").html('');
        $(".monte_shake").css("padding", "0px");
        
        $(".tipos_shake").html('');
        $(".tipos_shake").css("padding", "0px");
        
        $(".tipos_cobertura").html('');
        $(".tipos_cobertura").css("padding", "0px");
        
        $(".tipos").html('');
        $(".tipos").css("padding", "10px");
        
        $(".adicionais").html(cacheAdicionaisBasicos);
        $(".adicionais_pagos").html('');
    }

});


// Agora seu evento de clique fica instantâneo
$(document).on('click', '.com_add_burger', function() {
    var id_produto = $(this).parent().parent().find('input[name="item_id"]').val();
    var img_produto = $(this).parent().parent().find('img').attr('src');
    
    var descricao_produto = $(this).parent().parent().find('p.text').html();
    var valor_produto = $(this).parent().parent().find('h5.text').html();
    var buttons_add = $(this).parent().parent().find('.buttons').html();
    
    var nome_produto = $(this).parent().parent().find('input[name="item_name"]').val();
    const checkboxes = document.querySelectorAll('.limitar-checkbox');

    $("#ModalAddAdicionais").modal("hide");
    $("#ModalAddProduto").modal("show");

    var novoValor = $('input#quantity' + id_produto).not('.modal input').val();
    
    $('input[name="tipos_acai"]').prop('checked', false);
    
    $("#nome_produto").html(nome_produto);
    
    $(".descricao").html(descricao_produto);
    $(".foto").html("<img src='" + img_produto + "' class='img-fluid' style='border-radius:15px; padding:10px; height:175px'>");
    $(".adicionais_valor").html("<h5 class='text'>" + valor_produto + "</h5>");
    $(".buttons_add").html(buttons_add);
    
    $('#ModalAddProduto').find('#quantity' + id_produto).val(novoValor);
    
    // --- INÍCIO: LIMPEZA DOS CHECKBOXES ---
    checkboxes.forEach(cb => {
        cb.checked = false;   // Desmarca
        cb.disabled = false;  // Reabilita (caso estivessem bloqueados)
    });
    // --- FIM: LIMPEZA ---
    
    
    if (!nome_produto.includes("Combo")) {
        // Usa o cache em vez de fazer novo AJAX
        $(".adicionais_burger").html(cacheAdicionaisBurger);
        $(".adicionais_burger_pagos").html(cacheAdicionaisBurgerPagos);
    }
    
    $(".adicionais").html('');
    $(".adicionais_batido").html('');
    $(".adicionais_copo").html('');
    
    $(".monte_batido").html('');
    $(".monte_batido").css("padding", "0");
    
    $(".monte_seu_copo").html('');
    $(".monte_seu_copo").css("padding", "0px");
    
    $(".monte_barca").html('');
    $(".monte_barca").css("padding", "0px");
    
    $(".monte_shake").html('');
    $(".monte_shake").css("padding", "0px");
    
    $(".tipos_shake").html('');
    $(".tipos_shake").css("padding", "0px");
    
    $(".tipos_cobertura").html('');
    $(".tipos_cobertura").css("padding", "0px");
    
    $(".tipos").html(cacheTipos);
    $(".tipos").css("padding", "0px");
    
    $(".adicionais_barca").html('');
    $(".adicionais_pagos").html('');
    
    $(".molho_burger").html(cacheMolhoBurger);

    $('input[name="molho_burger"]:first').prop('checked', true);
        
});



$(document).on('click', '.sem_add', function() {
    var card = $(this).closest('.mypanel');

    var id = card.find('input[name="item_id"]').val();
    var quantity = card.find('input[name="quantity"]').val();
    var item_name = card.find('input[name="item_name"]').val();
    var item_price = card.find('input[name="item_price"]').val();
    var item_category = card.find('input[name="item_category"]').val();

    var opcaoSelecionada = card.find('.produto-opcao:checked');

    if (opcaoSelecionada.length) {
        var opcaoNome = opcaoSelecionada.data('nome') || '';
        var opcaoDescricao = opcaoSelecionada.data('descricao') || '';
        var opcaoPreco = opcaoSelecionada.data('preco') || opcaoSelecionada.val();

        var complemento = $.trim(opcaoNome + ' ' + opcaoDescricao);

        item_name = item_name + ' - ' + complemento;
        item_price = opcaoPreco;
    }

    $.ajax({
        url: "save.php",
        type: "POST",
        data: {
            type: 6,
            id: id,
            item_id: id,
            item_name: item_name,
            item_price: item_price,
            quantity: quantity,
            item_category: item_category
        },
        cache: false,
        success: function(dataResult) {
            try {
                const obj = JSON.parse(dataResult);
                if (obj.status === 200) {
                    if (obj.count !== undefined) {
                        $(".cart-nav .item-count").text(obj.count);
                    } else {
                        let count = parseInt($(".cart-nav .item-count").text() || "0", 10);
                        $(".cart-nav .item-count").text(count + 1);
                    }
                    if (window.showEscondidinhoToast) {
                        window.showEscondidinhoToast('Produto adicionado ao carrinho.', 'success');
                    }
                } else if (window.showEscondidinhoToast) {
                    window.showEscondidinhoToast('Não foi possível adicionar o produto.', 'danger');
                }
            } catch (e) {
                console.log(dataResult);
                if (window.showEscondidinhoToast) {
                    window.showEscondidinhoToast('Erro ao atualizar o carrinho.', 'danger');
                }
            }
        }
    });

    let cart = $('.cart-nav');
    let imgtodrag = card.find('img').eq(0);

    if (!imgtodrag || !imgtodrag.length || !cart.length) return;

    const start = imgtodrag.offset();
    const end = cart.offset();

    if (!start || !end) return;

    const startW = imgtodrag.outerWidth() || 200;
    const startH = imgtodrag.outerHeight() || 200;

    const $wrap = $("<div/>")
        .css({
            position: "absolute",
            top: start.top,
            left: start.left,
            width: startW,
            height: startH,
            zIndex: 1500,
            pointerEvents: "none"
        })
        .appendTo("body");

    const $clone = imgtodrag.clone().css({
        width: "100%",
        height: "100%",
        display: "block",
        objectFit: "contain",
        borderRadius: "15px"
    });

    $wrap.append($clone);

    $wrap.animate({
        top: end.top + 10,
        left: end.left + 10,
        width: 75,
        height: 75,
        opacity: 0.2
    }, 700, function() {
        $(this).remove();
    });
});


$(document).on('click', '.categorias', function (){
    var categoria_button = this.id;
    marcarCategoriaAtiva(this);
    $(".html_lanches").html('');

    $.ajax({
		url: "save.php",
		type: "POST",
		data: {
		    type: 4,
			categoria_button: categoria_button
		},
		cache: false,
		success: function(dataResult){
            const obj = JSON.parse(dataResult);

            $(".html_lanches").html(obj.html_lanches);
            atualizarOpcaoProdutoSelecionada($(".html_lanches"));
		},

        beforeSend: function(){
            $('.loader').css({display:"block"});
        }

    }).done(function() {
        $('.loader').css({display:"none"});

    });

});

$(document).on('click', '.todas', function (){
    marcarCategoriaAtiva(this);
    $(".html_lanches").html('');

    $.ajax({
    		url: "save.php",
    		type: "POST",
    		data: {
    		    type: 5
    		},
    		cache: false,
    		success: function(dataResult){
                const obj = JSON.parse(dataResult);
                $(".html_lanches").html(obj.html_lanches);
                atualizarOpcaoProdutoSelecionada($(".html_lanches"));
    		},

            beforeSend: function(){
                $('.loader').css({display:"block"});
            }

        }).done(function() {
            $('.loader').css({display:"none"});

        });

});


function conta_add() {
    const MAX_OPCOES = 4; // Ajustado para 4 conforme seu pedido anterior
    const checkboxes = document.querySelectorAll('.limitar-checkbox');
    //const aviso = document.getElementById('error_produto_modal');
    
    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const selecionados = document.querySelectorAll('.limitar-checkbox:checked');
            const checkedCount = selecionados.length;

            if (checkedCount >= MAX_OPCOES) {
                // 1. Desabilita quem não está marcado
                
                checkboxes.forEach(cb => {
                    if (!cb.checked) cb.disabled = true;
                });
                
            } else {
                // Se estiver abaixo do limite, habilita todos para novas escolhas
                checkboxes.forEach(cb => cb.disabled = false);
                //aviso.style.display = 'none';
            }
        });
    });
}


function seleciona1_checkbox() {
    const MAX_OPCOES = 1; // Ajustado para 4 conforme seu pedido anterior
    const checkboxes = document.querySelectorAll('.seleciona1_checkbox');
    //const aviso = document.getElementById('error_produto_modal');
    
    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const selecionados = document.querySelectorAll('.seleciona1_checkbox:checked');
            const checkedCount = selecionados.length;

            if (checkedCount >= MAX_OPCOES) {
                // 1. Desabilita quem não está marcado
                
                checkboxes.forEach(cb => {
                    if (!cb.checked) cb.disabled = true;
                });
                
            } else {
                // Se estiver abaixo do limite, habilita todos para novas escolhas
                checkboxes.forEach(cb => cb.disabled = false);
                //aviso.style.display = 'none';
            }
        });
    });
}


$(document).on('change', '.add_pagos', function() {
    // 1. Encontra o modal pai
    var $modal = $(this).closest('.modal-content');
    
    // 2. Pega o Preço Base (original) e a Quantidade
    // Usamos o input hidden 'item_price' para nunca perder o valor real do produto
    var precoBase = parseFloat($modal.find('input[name="item_price"]').val()) || 0;
    var quantidade = parseInt($modal.find('input[name="quantity"]').val()) || 1;
    
    // 3. Localiza onde o preço será exibido
    var $displayTotal = $modal.find('.adicionais_valor h5.text span');

    // 4. Soma TODOS os adicionais pagos que estão marcados agora
    var somaAdicionais = 0;
    $modal.find('.add_pagos:checked').each(function() {
        somaAdicionais += parseFloat($(this).val()) || 0;
    });

    // 5. CÁLCULO FINAL: (Preço Base + Soma dos Adicionais) * Quantidade
    var novoTotal = (precoBase + somaAdicionais) * quantidade;

    // 6. Atualiza o HTML formatado
    $displayTotal.html(' ' + novoTotal.toFixed(2).replace('.', ','));
});


$(document).on('click','#btn_add_produto',function() {
    var modal = $(this).closest('.modal-content');
    var adicionais = [];
    var radios = [];
    
    modal.find('input[type="checkbox"]:checked').each(function() {
        adicionais.push($(this).parent().text().trim());
    });
    
    modal.find('input[type="radio"]:checked').each(function() {
        radios.push($(this).parent().text().trim());
    });
    
    radios = radios.join(', ')
    adicionais = adicionais.join(', ')
    
    var id = $(this).parent().parent().find('input[name="item_id"]').val()
    var quantity = $(this).parent().parent().find('div').children('h6').children("[name='quantity']").val()
    var item_name = $(this).parent().parent().find('input[name="item_name"]').val()
    
    var item_price = $(this).parent().parent().find('.adicionais_valor h5.text span').html()
    var item_category = $(this).parent().parent().find('input[name="item_category"]').val()
    var nome = $(this).parent().parent().find('.text-dark')
    var nome_hidden = $(this).parent().parent().find('input[name="item_name"]')
    
    
    $.ajax({
    	url: "save.php",
    	type: "POST",
    	data: {
    	    type: 6,
    		id: id,
    		item_name: nome_hidden.val(),
    		item_price: item_price,
    		quantity: quantity,
    		item_category: item_category,
    		adicionais: adicionais,
    		radios: radios
    		
    	},
    	cache: false,
    	success: function(dataResult){
            const obj = JSON.parse(dataResult);
    	}
    })
      
    //let count = $(".cart-nav .item-count").text();
    let cart = $('.cart-nav');
    
    // find the img of that card which button is clicked by user
    let imgtodrag = modal.find('img').eq(1)
    
    if (imgtodrag) {
        // Verifica se é celular (por exemplo, largura <= 768px)
        var isMobile = $(window).width() <= 768;
        
        var initialWidth  = isMobile ? 296 : imgtodrag.width();
        var initialHeight = isMobile ? 155 : imgtodrag.height();
        
        var imgclone = imgtodrag.clone().offset({
            top: imgtodrag.offset().top,
            left: imgtodrag.offset().left
        }).css({
            'opacity': '0.8',
            'position': 'absolute',
            'width': initialWidth,
            'height': initialHeight,
            'z-index': '1500',
            'object-fit': 'cover', // Mantém o aspecto de preenchimento
            'pointer-events': 'none' // Evita que o clone interfira em cliques
        }).appendTo($('body')).animate({
            'top': cart.offset().top + 20,
            'left': cart.offset().left + 30,
            'width': 75,
            'height': 75
        }, 1000, 'easeInOutExpo');
      
      
      $("#ModalAddProduto").fadeOut("slow", function() {
        $(this).modal("hide");
      });
      
      $("#ModalAddAdicionais").fadeOut("slow", function() {
        $(this).modal("hide");
      });
      
    
      setTimeout(function() {
        $.ajax({
          url: "save.php",
          type: "POST",
          data: { type: 9 },
          cache: false,
          success: function(dataResult) {
            const obj = JSON.parse(dataResult);
            $(".cart-nav .item-count").text(obj.count++);
          }
        });
    
        $(".cart-nav").effect("shake", {
          times: 2
        }, 200);
    
      }, 1500);
    
      // Animação final para sumir
      imgclone.animate({
        'width': 0,
        'height': 0,
        'opacity': 0
      }, function() {
        $(this).detach();
      });
    }
    
    // Remove alertas anteriores para não acumular (opcional)
    $('.custom-alert-container').remove();
    
    // HTML do alerta com estrutura para fixação
    const alertHtml = `
        <div class="custom-alert-container" style="position: fixed; bottom: 20px; left: 50%; transform: translateX(-50%); z-index: 9999; width: 90%; max-width: 400px;">
            <div class="alert alert-success alert-dismissible fade show shadow-lg" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> Produto adicionado no carrinho!
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>`;
    
    // Adiciona ao corpo da página
    $('body').append(alertHtml);
    
    // Auto-fechamento após 3 segundos
    setTimeout(() => {
        $('.custom-alert-container').fadeOut('slow', function() {
            $(this).remove();
        });
    }, 3000);
    
})


$(document).on("change", ".add_pagos, .add_burger, input[name^='tamanho_']", function() {
    var container = $(this).closest('.modal-content, .mypanel, .item-lista');
    
    // Se for um radio de tamanho, ele atualiza o preço base antes de calcular o total
    if ($(this).is(':radio')) {
        container.find('input[name="item_price"]').val($(this).val());
    }
    
    atualizarPrecoTotal(container);
});
