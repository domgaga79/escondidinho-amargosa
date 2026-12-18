<?php
include_once 'config/Database.php';

$database = new Database();
$db = $database->getConexao();

$extra = trim((string)($_POST["extra_hidden"] ?? ""));
$extra_value = 0.0;

?>

<style>
    body { background: #f8f9fa; }
    .checkout-container { padding: 20px; background: white; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-top: 20px; }
    
    /* Ajustes para Mobile */
    @media (max-width: 768px) {
        .checkout-payment {
            margin-left: 0 !important;
            text-align: left !important;
            margin-top: 30px;
            border-top: 1px solid #ddd;
            padding-top: 20px;
        }
        .input-group-text {
            min-width: 100px; /* Garante que os rótulos fiquem alinhados */
        }
    }
    
    .mt-3 {
        margin-top: 1rem !important;
        margin-bottom: 2rem !important;
    }
    
    .btn-lg {
        --bs-btn-padding-y: -10 !important;
    }
    
</style>


<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js"></script>

<div class="col checkout">
    <form id="dados" action="process_order.php?order=<?php echo $orderNumber; ?>" method="post">
        <h4>Dados para entrega</h4>
        <div style="display: row;">
            <div>

                <div class="input-group input-group mb-3" style="display: col-lg-6 col-12; margin-top: 15px">
                    <input class="form-control w-80" type="text" name="nome-do-input" placeholder="CEP" id="cep" value="45300-000" disabled required="true" />
                    <button class="btn btn-secondary" style="width: 150px" type="button" onclick="consultaCep()">Consultar</button>

                </div>

                <div class="input-group input-group mb-3">
                    <span class="input-group-text" id="inputGroup-sizing-sm">Rua</span>
                    <input class="form-control" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-sm" type="text" name="rua" placeholder="Rua" id="logradouro" value="<?php if (isset($_COOKIE["rua"])) { echo $_COOKIE["rua"]; } ?>" required="true" />
                </div>
                <div class="input-group input-group mb-3">
                    <span class="input-group-text" id="inputGroup-sizing-sm">Bairro</span>
                    <input class="form-control w-80" type="text" name="bairro" placeholder="Bairro" id="bairro" value="<?php if (isset($_COOKIE["bairro"])) { echo $_COOKIE["bairro"]; } ?>" required="true" />
                </div>
                <div class="input-group input-group mb-3">
                    <span class="input-group-text" id="inputGroup-sizing-sm">Número</span>
                    <input class="form-control w-80" type="text" id="numero" name="numero" placeholder="Número" value="<?php if (isset($_COOKIE["numero"])) { echo $_COOKIE["numero"]; } ?>" required="true" />
                </div>
                <div class="input-group input-group mb-3">
                    <span class="input-group-text" id="inputGroup-sizing-sm">Complemento</span>
                    <input class="form-control w-80" type="text" id="complemento" name="complemento" placeholder="Complemento" value="<?php if (isset($_COOKIE["complemento"])) { echo $_COOKIE["complemento"]; } ?>" required="true" />
                </div>
                <div class="input-group input-group mb-3">
                    <span class="input-group-text" id="inputGroup-sizing-sm">Cidade</span>
                    <input class="form-control w-80" type="text" name="cidade" placeholder="Cidade" id="cidade" value="Amargosa" disabled required="true" />
                </div>
                <div class="input-group input-group mb-3">
                    <span class="input-group-text" id="inputGroup-sizing-sm">UF</span>
                    <input class="form-control w-80" type="text" name="uf" placeholder="Estado" id="uf" value="Bahia" disabled required="true" />
                </div>
                <div class="input-group input-group mb-3">
                    <span class="input-group-text" id="inputGroup-sizing-sm">Nome</span>
                    <input class="form-control w-80" type="text" name="nome" placeholder="Nome" id="nome" value="<?php if (isset($_COOKIE["nome"])) { echo $_COOKIE["nome"]; } ?>" required="true" />
                </div>
                <div class="input-group input-group mb-3">
                    <span class="input-group-text" id="inputGroup-sizing-sm">Celular</span>
                    <input class="form-control w-80" type="text" id="celular" name="celular" placeholder="Whatsapp" value="<?php if (isset($_COOKIE["celular"])) { echo $_COOKIE["celular"]; } ?>" required="true" />
                </div>
            </div>


            <div class="checkout" style="text-align: right">
                <h4>Forma de pagamento</h4>
                <div>
                <select class="form-select w-80" name="forma_pagamento" id="forma_pagamento" required onchange="verifica(this.value)">
                    <option value="">Selecione</option>
                    <option value="3">Dinheiro</option>
                    <option value="2">Cartão</option>
                    <option value="1">Pix</option>
                </select>
                <div class="mt-3">
                    <label for="troco"> Troco para:</label>
                    <input type="text" name="troco" id="troco" class="form-control" inputmode="decimal" placeholder="0,00" disabled />
                </div>
                </div>
                <h4 class="mt-3" >Detalhes do pedido</h4>
                <p class="mb-1" id="Itens"><strong>Itens</strong>: <?php for ($i = 0; $i < $cont; $i++) echo " " . $qtd[$i] . " " . $itens[$i] . " - R$ " . number_format($precos[$i],2,',','.') . '<br>'; ?></p>
                <p class="mb-1" id="Total-Itens"><strong>Total Itens</strong>: R$ <?php echo number_format($orderTotal,2,',','.'); ?></p>
                
                
                <?php if ($extra) { ?>
                    <p class="mb-1" id="recheio"><strong>Recheio Extra</strong> (<?php echo $extra . '): R$ ' . number_format($extra_value,2,',','.'); ?>
                    <input type="hidden" id="extra_hidden" name="extra_hidden" value="<?php echo $extra; ?>">
                <?php } ?>
                
                <p class="mb-1" id="subtotal"><strong>SubTotal</strong>: R$ <?php echo number_format($orderTotal + $extra_value,2,',','.'); ?></p>
                <hr></hr>
                <?php $delivery_fee = 5.00; ?>
                <?php if ($delivery_fee > 0): ?>
                    <p class="mb-1" id="Taxa"><strong>Taxa de entrega</strong>: R$ <?php echo number_format($delivery_fee,2,',','.'); ?></p>
                <?php endif; ?>
                <p class="mb-1" id="TotalPedido"><strong>Total pedido:<font size=medium> R$ <?php echo number_format($orderTotal + $extra_value + $delivery_fee,2,',','.'); ?></font></strong></p>

                <textarea class="input-group input-group mt-3" id="obs" name="obs" rows="5" cols="33" placeholder="Observações"></textarea>
                
                <p><button id="btn" style="width: 100%" form="dados" type="submit" name="enviar" class="btn btn-success btn-lg w-100">Confirmar Pedido</button></a></p>
            </div>
        </div>
    </form>

    <script src="./api/consultaCep.js"></script>
    <script>
        function verifica(value) {
            var input = document.getElementById("troco");

            if (value == 3) {
                input.disabled = false;
            } else {
                input.disabled = true;
            }
        };
        
        
        
        
        
    $(document).on('click','.btn-success',function() {
        if (this.form && this.form.checkValidity && this.form.checkValidity() && window.showEscondidinhoToast) {
            window.showEscondidinhoToast('Pedido confirmado. Enviando...', 'success');
        }
        var rua = $('#logradouro').val()
        var numero = $('#numero').val()
        var celular = $('#celular').val()
        var bairro = $('#bairro').val()
        var complemento = $('#complemento').val()
        var nome = $('#nome').val()
        var celular = $('#celular').val()

    	$.ajax({
    		url: "save.php",
    		type: "POST",
    		data: {
    		    type: 12,
    		    rua: rua,
    		    numero: numero,
    		    bairro: bairro,
    		    complemento: complemento,
    		    nome: nome,
    		    celular: celular
    		},
    		cache: false,
    		success: function(dataResult){
                const obj = JSON.parse(dataResult)
                //alert (obj.status)
    		}
        });
    });
    
    
    $(document).ready(function(){
        // Máscara de CEP
        $('#cep').mask('00000-000');
    
        // Máscara de Celular Dinâmica (ajusta entre 8 e 9 dígitos)
        var behavior = function (val) {
            return val.replace(/\D/g, '').length === 11 ? '(00) 00000-0000' : '(00) 0000-00009';
        },
        options = {
            onKeyPress: function (val, e, field, options) {
                field.mask(behavior.apply({}, arguments), options);
            }
        };
        $('#celular').mask(behavior, options);
    
        // Máscara de Dinheiro para o campo Troco
        $('#troco').mask('#.##0,00', {reverse: true});
    });
</script>

</div>