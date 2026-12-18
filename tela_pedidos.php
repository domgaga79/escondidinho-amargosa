<?php
include_once 'config/Database.php';
// include('inc/header.php'); // Comentei para garantir que o código funcione isolado, descomente se necessário
date_default_timezone_set('America/Sao_Paulo');

$database = new Database();
$db = $database->getConexao();

// Captura os IDs iniciais para o JavaScript monitorar
$initial_orders = [];
$sql_ids = mysqli_query($db, "SELECT DISTINCT order_id FROM pedidosvendas WHERE DATE(order_date) = CURDATE() ORDER BY id DESC");
while ($row = mysqli_fetch_assoc($sql_ids)) {
    $initial_orders[] = $row['order_id'];
}
$initial_orders_str = implode(" ", $initial_orders);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Painel de Pedidos - Cozinha</title>
    <link rel="icon" href="../icons/acai.png">
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.14.1/themes/base/jquery-ui.css">
    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
    <script src="https://code.jquery.com/ui/1.14.1/jquery-ui.js"></script>

    <style>
        /* Estilos Gerais */
        body {
            background-image: url("/images/bg_acai.png");
            background-repeat: repeat-y;
            background-size: 100%;
            background-color: #000;
            font-family: Arial, sans-serif;
            font-size: 14px;
        }

        .loader {
            display: none;
            margin: auto;
        }

        .btn-dark {
            color: #FFF !important;
            background-color: #993399 !important;
            border: 0;
            padding: 10px;
            cursor: pointer;
        }

        /* Tabela Bonita */
        .conteudo_carrinho {
            background-color: #FFF;
            border-radius: 10px;
            padding: 2%;
            margin: 20px;
            box-shadow: 0 0 15px rgba(0,0,0,0.5);
        }

        table { width: 100%; border-collapse: collapse; }
        th { background-color: #333; color: white; padding: 10px; text-align: center; }
        td { padding: 8px; border-bottom: 1px solid #ddd; }
        
        .linha-pedido { background-color: #CCA9DD; font-weight: bold; }
        .linha-item { background-color: #fff; }

        /* Animação Pulsar */
        .pulsar-geston {
            background: #1ee800;
            border-radius: 50%;
            margin-right: 10px;
            height: 15px;
            width: 15px;
            display: inline-block;
            animation: pulse-green 2s infinite;
        }

        @keyframes pulse-green {
            0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(51, 217, 178, 0.7); }
            70% { transform: scale(1); box-shadow: 0 0 0 10px rgba(0, 0, 0, 0); }
            100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(0, 0, 0, 0); }
        }

        /* --- CONFIGURAÇÃO DA IMPRESSORA TÉRMICA --- */
        #cupom-cozinha {
            display: none; /* Escondido na tela normal */
        }

        @media print {
            /* Esconde tudo o que não é o cupom */
            body * {
                visibility: hidden;
                height: 0;
                overflow: hidden;
            }
            
            .no-print, .cart_container, .ui-dialog, .logo_brabo {
                display: none !important;
            }

            /* Configura o cupom para aparecer */
            #cupom-cozinha, #cupom-cozinha * {
                visibility: visible;
                height: auto;
                display: block;
            }

            #cupom-cozinha {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%; /* Ajuste para 80mm ou 58mm se necessário */
                font-family: 'Courier New', Courier, monospace;
                font-size: 12px;
                color: #000;
                padding: 0;
                margin: 0;
            }

            .cupom-header, .cupom-footer {
                text-align: center;
                margin-bottom: 10px;
                border-bottom: 1px dashed #000;
            }
            
            .cupom-item {
                margin-bottom: 5px;
                border-bottom: 1px dotted #ccc;
            }
            
            .cupom-total {
                font-size: 16px;
                font-weight: bold;
                text-align: right;
                margin-top: 10px;
            }
        }
    </style>
</head>
<body>

<?php // include('inc/container.php'); ?>

<div class="p-3 no-print">
    <div style="text-align: center;">
        <a href="index.php"><img src="./images/brabo.png" class="logo_brabo" alt="logo" width="250px" /></a>
    </div>
</div>

<div id="dialog" style="display:none" title="NOVO PEDIDO!">
  <p style="text-align:center; font-size:1.2em;">
      Chegou o Pedido <strong>#<span class="nr_pedido"></span></strong><br>
      <button class="btn-dark" onclick="window.print()">🖨️ IMPRIMIR PARA COZINHA</button>
  </p>
</div>

<div id="dialog2" style="display:none" title="STATUS">
  <p>Nenhum pedido novo neste momento.</p>
</div>

<div class="content cart_container">
    <div class="container-fluid">
        <div class='row conteudo_carrinho'>
            <h3 style="text-align: center;"><div class="pulsar-geston"></div> Pedidos de Hoje:</h3>
            <div style="text-align:center;"><img src="./images/loader.gif" class="loader" alt="carregando" width="50px" /></div>
            
            <div id="tabela-pedidos">
                <?php include 'tabela_pedidos_partial.php'; ?>
            </div>
        </div>
    </div>
</div>

<div id="cupom-cozinha">
    <div class="cupom-header">
        <h2>COZINHA</h2>
        <p>Pedido: <strong>#<span id="print_id">000</span></strong></p>
        <p>Data: <span id="print_data">--/--</span> Hora: <span id="print_hora">--:--</span></p>
        <p>Cliente: <span id="print_cliente">---</span></p>
    </div>
    
    <div style="text-align:left; font-weight:bold;">ITENS:</div>
    <div id="print_itens_lista">
        </div>

    <div class="cupom-footer">
        <p>Obs: <span id="print_obs">---</span></p>
        <div class="cupom-total">TOTAL: R$ <span id="print_total">0,00</span></div>
    </div>
    <br><br>.
</div>

<script>
// Variável global para armazenar os IDs já listados
var currentOrderIds = "<?= $initial_orders_str; ?>";

$(document).ready(function() {
    
    setInterval(function() {
        $.ajax({
            url: "save.php",
            type: "POST",
            dataType: "json", // Espera JSON do save.php
            data: {
                type: 14,
                first_order_id_old: currentOrderIds // Envia a lista atual que temos no JS
            },
            beforeSend: function(){
                $('.loader').css({display:"inline-block"});
            },
            success: function(data){
                $('.loader').css({display:"none"});

                // Atualiza a tabela com o HTML novo vindo do PHP
                if(data.html) {
                    $("#tabela-pedidos").html(data.html);
                }

                // Se houver novo pedido
                if (data.igual == "novo") {
                    // Toca um som (opcional)
                    // var audio = new Audio('alert.mp3'); audio.play();

                    // Atualiza a lista de IDs conhecidos para não apitar de novo no próximo loop
                    currentOrderIds = data.lista_ids_atualizada; 
                    
                    // Preenche os dados para impressão térmica
                    $("#print_id").text(data.novos_pedidos_id);
                    $("#print_cliente").text(data.cliente_nome);
                    $("#print_data").text(data.data_hora);
                    $("#print_obs").text(data.observacao);
                    $("#print_total").text(data.total_pedido);
                    
                    // Monta a lista de itens para o cupom
                    var itensHtml = "";
                    if(data.itens && data.itens.length > 0) {
                        data.itens.forEach(function(item) {
                            itensHtml += '<div class="cupom-item">'+
                                         '<span>'+ item.qtd +'x '+ item.nome +'</span><br>'+
                                         '<small>'+ item.obs +'</small>'+
                                         '</div>';
                        });
                    }
                    $("#print_itens_lista").html(itensHtml);

                    // Abre o Dialog
                    $( "#dialog" ).dialog({
                        modal: true,
                        width: 400
                    });
                    
                    $(".nr_pedido").text(data.novos_pedidos_id);

                    // Fecha o dialog automaticamente após 10 segs
                    setTimeout(function() {
                        if($( "#dialog" ).dialog('isOpen')) {
                            $( "#dialog" ).dialog( "close" );
                        }
                    }, 10000);

                } else {
                    // Opcional: Mostrar "Nada novo" apenas se for teste manual, 
                    // caso contrário, em loop automático, melhor não abrir dialog toda hora.
                    // console.log("Nenhum pedido novo.");
                }
            },
            error: function() {
                $('.loader').css({display:"none"});
                console.log("Erro na requisição Ajax");
            }
        });
    }, 10000); // 10 segundos
});
</script>

</body>
</html>