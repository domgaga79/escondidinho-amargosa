document.addEventListener("DOMContentLoaded", function () {
    document.addEventListener('hide.bs.modal', function (event) {
        if (document.activeElement) {
            document.activeElement.blur();
        }
    });
});

//É importante que o seu código seja executada somente após a renderização de todos os inputs.
//Caso contrário, o script irá fazer referência a um elemento que
//não foi renderizado, por tanto não existe no momento.

//A técnica abaixo chama-se "self executing", ou seja
//automaticamente será executado o código.
function inputChar() {
    //Array com todos os elementos input.
    //Cada indice do array "inputs" representa contém um objecto input
    inputs = document.getElementsByTagName('input');

    //É atribuído o evento "keypress" a cada objecto input
    //Definimos também qual função será executa, no exemplo dei o nome de "minhaFuncao"
    for (index = 0; index < inputs.length; ++index)
        inputs[index].addEventListener("keyup", minhaFuncao);
}


function isValidInput(input) {
    const regex = /^[a-zA-Z0-9@_-]+$/;
    return regex.test(input);
}

function isValidInput_autocomplete(input) {
    const regex2 = /^[a-zA-Z0-9@_\\-\\(\\) ]+$/;
    return regex2.test(input);
}


function minhaFuncao(e) {
    var chr = String.fromCharCode(e.which);

    if (e.key === 'Enter') {
        
        if(document.activeElement.id == "autocomplete") {
            $('#autocomplete').val(document.activeElement.value);
            $('#add').attr("disabled", true)
            $(".add").fadeTo( 350, 0.2, function() {
              $(".add")
                .css( "cursor", "not-allowed" )
            });
            
            $("#select_qte").val('');
            $("#total").val('');
            
            var autocomplete = $("#autocomplete").val();
            
        	$.ajax({
        		url: "save.php",
        		type: "POST",
        		data: {
        			type:5,
        			autocomplete: autocomplete					
        		},
        		cache: false,
        		success: function(dataResult){
                    const obj = JSON.parse(dataResult);

                    $('#id_bd').val(obj["id"]);
                    //$('#cpf_bd').html(obj["cpf"]);
                    //$('#cliente_desde_bd').html(obj["cliente_desde"]);
                    $('#nome_bd').html(obj["nome"]);
                    $('#telefone_bd').html(obj["telefone"]);
                    
                    
                    if(!obj["id"]){
    				    $('#add').click();
    				}
    				
                    
        		},
                  
                  
            }).done(function() {
                $('#add').hover(function() { $( this ).tooltip('disable') });
                $(".container_dados_cliente").fadeIn( "fast" );
                $(".container_compra").fadeIn( "fast" );
                
                populaDesconto('');
                $('.form-select-desconto').attr("disabled", true);
                
                vendas_recentes_avista(autocomplete);
                vendas_recentes_fiado(autocomplete);
                popula_produtos();
                
                $('#ui-id-1').hide();
            });
            
        }
        
        
         
        var id = $(this).attr("id");
        var numsStr = id.replace(/[^0-9]/g,'');
        
        var isVisible_Ok = $( "#ok" ).is( ":visible" );
        var isVisible_User = $( "#ok_user"+ numsStr ).is( ":visible" );
        var isVisible_Clientes = $( "#ok_clientes"+ numsStr ).is( ":visible" );
        var isVisible_Add = $( "#add" ).is( ":visible" );
        
        if (isVisible_Ok) {
            $( "#ok" ).click();
            
        } else if (isVisible_User) {
            $( "#ok_user"+ numsStr ).click();
            
        } else if (isVisible_Clientes) {
            $( "#ok_clientes"+ numsStr ).click();
        
        } 

    } else if (e.which == '8') {
        return this.value.replaceAll('"','').replaceAll("'","").replaceAll('*','');
        
    } else if (isValidInput(e.key)) {
        return this.value.replaceAll('"','').replaceAll("'","").replaceAll('*','');
        
    } else {
        if (document.activeElement.id == "autocomplete") {
            if (isValidInput_autocomplete(e.key)) {
                return this.value;

            } else {
                //alert("Caractere inválido!");
                return this.value = this.value.replaceAll(e.key,'').replaceAll('*','');
            }
        }
    }
    
    return this.value = this.value.replaceAll('"','').replaceAll("'","").replaceAll('*','');
}

inputChar();