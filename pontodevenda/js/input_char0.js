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
 const regex = /^[a-zA-Z0-9@_.,-]+$/;
 return regex.test(input);
}


function minhaFuncao(e) {
    var chr = String.fromCharCode(e.which);

    if (e.key === 'Enter') {
            var id = $(this).attr("id");
            var numsStr = id.replace(/[^0-9]/g,'');
            
            var isVisible_Ok = $( "#ok" ).is( ":visible" );
            var isVisible_User = $( "#ok_user"+ numsStr ).is( ":visible" );
            var isVisible_Clientes = $( "#ok_clientes"+ numsStr ).is( ":visible" );
            
            if (isVisible_Ok) {
                $( "#ok" ).click();
                
            } else if (isVisible_User) {
                $( "#ok_user"+ numsStr ).click();
                
            } else if (isVisible_Clientes) {
                $( "#ok_clientes"+ numsStr ).click();
                
            }
            

    } else if (e.which == '8' || e.key == ' ' || isValidInput(e.key)) {
        return this.value;

    } else {
        alert("Caractere inválido!");
        this.value = this.value.replace(e.key,'');
    }
}

inputChar();