<?php
require_once __DIR__ . '/inc/session.php';
?>

<!DOCTYPE html>
<html lang="pt-BR" data-bs-theme="light">
  <head>
    <script src="./js/color-modes.js"></script>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Login BACURI Digital">
    <meta name="author" content="BACURI Digital">
    <title>Login BACURIDigital</title>

    <link rel="canonical" href="https://getbootstrap.com/docs/5.3/examples/sign-in/">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@docsearch/css@3">
    <link rel="icon" href="../icons/acai.png"" type="image/png">

    <link href="./css/bootstrap.min.css" rel="stylesheet">
    <link href="./css/style.css" rel="stylesheet">
    
    <link href="./css/sign-in.css?v=<?php echo filemtime('./css/sign-in.css'); ?>" rel="stylesheet">

	<script src="./js/bootstrap.bundle.min.js"></script>
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
	
	<script src="//code.jquery.com/ui/1.12.1/jquery-ui.js"></script>

<style>
  .bd-placeholder-img {
    font-size: 1.125rem;
    text-anchor: middle;
    -moz-user-select: none;
    user-select: none;
  }

  @media (min-width: 768px) {
    .bd-placeholder-img-lg {
      font-size: 3.5rem;
    }
  }

  .b-example-divider {
    width: 100%;
    height: 3rem;
    background-color: rgba(0, 0, 0, .1);
    border: solid rgba(0, 0, 0, .15);
    border-width: 1px 0;
    box-shadow: inset 0 .5em 1.5em rgba(0, 0, 0, .1), inset 0 .125em .5em rgba(0, 0, 0, .15);
  }

  .b-example-vr {
    flex-shrink: 0;
    width: 1.5rem;
    height: 100vh;
  }

  .bi {
    vertical-align: -.125em;
    fill: currentColor;
  }

  .nav-scroller {
    position: relative;
    z-index: 2;
    height: 2.75rem;
    overflow-y: hidden;
  }

  .nav-scroller .nav {
    display: flex;
    flex-wrap: nowrap;
    padding-bottom: 1rem;
    margin-top: -1px;
    overflow-x: auto;
    text-align: center;
    white-space: nowrap;
    -webkit-overflow-scrolling: touch;
  }

  .bd-mode-toggle {
    z-index: 1500;
  }
  
  #senha {
      margin-top: 10px;
      margin-bottom: 10px;
      background: var(--bs-body-bg);
  }
  
  .branco {
      color: white;
  }
  
  .laranja {
      color: orange;
      cursor: pointer;
  }
  .form-esqueceu-label {
    display: flex;
    float: right;
    cursor: pointer;
  }
 
  span {
    -webkit-transition-duration: 0.4s;
    transition-duration: 0.4s;
  }
 
  span:hover {
    color: white;
  }
  
  .py-2 {
    border: none;
  }
  
  .py-2:hover {
    color: white;
    background-color: darkorange;
  }

  .dropdown-item.active, .dropdown-item:active {
    background-color: darkorange;
  }

  #form {
    display: none;
  }

  #success, #error {
    margin-top: 15px;
  }
    
  .form-control {
    border: 1px solid #ffc107;
  }
  
  .form-control:focus {
     box-shadow: rgba(255, 193, 7, 0.35) 0px 5px 20px;
     border: 1px solid #ffc107;
  }
  
  .mb-4 {
    margin-bottom: 0rem!important;
  }
  
  .my-3 {
     margin-top: 1rem!important;
     margin-bottom: 1rem!important;
  }
  .olho {
      fill: var(--bs-body-color);
      cursor: pointer;
      position: relative;
      float: right;
      top: -55px;
      right: -110px;
      z-index: 10;
  }
  
  .alert {
    width: 100%;
    display: none;
    text-align: center;
    padding-left: 40px;
}

</style>

</head>
  
  <body class="d-flex align-items-center py-4 bg-body-tertiary">

    <!-- Modal -->
    <div class="modal fade" id="ModalCenter" tabindex="-1" role="dialog" aria-labelledby="EsqueceuaSenha" aria-hidden="true">

          <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title center_title">ESQUECEU A SENHA</h5>
                <span type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                  <img aria-hidden="true" src="./images/close.png" width="35px" />
                </span>
              </div>
              
              <div class="modal-body">
                <div class="alert alert-danger alert-dismissible" id="error_forgot" style="display:none;">
                  <a href="#" class="close" data-bs-dismiss="alert" aria-label="close">×</a>
                </div>
                    	
                <div class="alert alert-success alert-dismissible" id="success_forgot" style="display:none;">
                  <a href="#" class="close" data-bs-dismiss="alert" aria-label="close">×</a>
                </div>
                 
        
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text" id="inputGroupPrepend">@</span>
                  </div>
                  <input type="email" class="form-control" id="email" name="email" autocomplete="on" onKeyUp="this.value = this.value.toLowerCase()" placeholder="insira o e-mail cadastrado" />
                </div>
    
    
              </div>
    
              <div class="modal-footer">
                <button type="button" id="fechar_enviar_senha" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                <button type="button" id="enviar_senha" class="btn btn-warning">Enviar e-mail</button>
              </div>
        	
            </div>
          </div>

    </div>
          
    <svg xmlns="http://www.w3.org/2000/svg" class="d-none">
      <symbol id="check2" viewBox="0 0 16 16">
        <path d="M13.854 3.646a.5.5 0 0 1 0 .708l-7 7a.5.5 0 0 1-.708 0l-3.5-3.5a.5.5 0 1 1 .708-.708L6.5 10.293l6.646-6.647a.5.5 0 0 1 .708 0z"/>
      </symbol>
      <symbol id="circle-half" viewBox="0 0 16 16">
        <path d="M8 15A7 7 0 1 0 8 1v14zm0 1A8 8 0 1 1 8 0a8 8 0 0 1 0 16z"/>
      </symbol>
      <symbol id="moon-stars-fill" viewBox="0 0 16 16">
        <path d="M6 .278a.768.768 0 0 1 .08.858 7.208 7.208 0 0 0-.878 3.46c0 4.021 3.278 7.277 7.318 7.277.527 0 1.04-.055 1.533-.16a.787.787 0 0 1 .81.316.733.733 0 0 1-.031.893A8.349 8.349 0 0 1 8.344 16C3.734 16 0 12.286 0 7.71 0 4.266 2.114 1.312 5.124.06A.752.752 0 0 1 6 .278z"/>
        <path d="M10.794 3.148a.217.217 0 0 1 .412 0l.387 1.162c.173.518.579.924 1.097 1.097l1.162.387a.217.217 0 0 1 0 .412l-1.162.387a1.734 1.734 0 0 0-1.097 1.097l-.387 1.162a.217.217 0 0 1-.412 0l-.387-1.162A1.734 1.734 0 0 0 9.31 6.593l-1.162-.387a.217.217 0 0 1 0-.412l1.162-.387a1.734 1.734 0 0 0 1.097-1.097l.387-1.162zM13.863.099a.145.145 0 0 1 .274 0l.258.774c.115.346.386.617.732.732l.774.258a.145.145 0 0 1 0 .274l-.774.258a1.156 1.156 0 0 0-.732.732l-.258.774a.145.145 0 0 1-.274 0l-.258-.774a1.156 1.156 0 0 0-.732-.732l-.774-.258a.145.145 0 0 1 0-.274l.774-.258c.346-.115.617-.386.732-.732L13.863.1z"/>
      </symbol>
      <symbol id="sun-fill" viewBox="0 0 16 16">
        <path d="M8 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM8 0a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-1 0v-2A.5.5 0 0 1 8 0zm0 13a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-1 0v-2A.5.5 0 0 1 8 13zm8-5a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1 0-1h2a.5.5 0 0 1 .5.5zM3 8a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1 0-1h2A.5.5 0 0 1 3 8zm10.657-5.657a.5.5 0 0 1 0 .707l-1.414 1.415a.5.5 0 1 1-.707-.708l1.414-1.414a.5.5 0 0 1 .707 0zm-9.193 9.193a.5.5 0 0 1 0 .707L3.05 13.657a.5.5 0 0 1-.707-.707l1.414-1.414a.5.5 0 0 1 .707 0zm9.193 2.121a.5.5 0 0 1-.707 0l-1.414-1.414a.5.5 0 0 1 .707-.707l1.414 1.414a.5.5 0 0 1 0 .707zM4.464 4.465a.5.5 0 0 1-.707 0L2.343 3.05a.5.5 0 1 1 .707-.707l1.414 1.414a.5.5 0 0 1 0 .708z"/>
      </symbol>
    </svg>

    <div class="dropdown position-fixed bottom-0 end-0 mb-3 me-3 bd-mode-toggle">
      <button class="btn btn-bd-warning py-2 dropdown-toggle d-flex align-items-center"
              id="bd-theme"
              type="button"
              aria-expanded="false"
              data-bs-toggle="dropdown"
              aria-label="Toggle theme (auto)">
        <svg class="bi my-1 theme-icon-active" width="1em" height="1em"><use href="#circle-half"></use></svg>
        <span class="visually-hidden" id="bd-theme-text">Toggle theme</span>
      </button>
      <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="bd-theme-text">
        <li>
          <button type="button" class="dropdown-item d-flex align-items-center" id="light" data-bs-theme-value="light" aria-pressed="false">
            <svg class="bi me-2 opacity-50 theme-icon" width="1em" height="1em"><use href="#sun-fill"></use></svg>
            Light
            <svg class="bi ms-auto d-none" width="1em" height="1em"><use href="#check2"></use></svg>
          </button>
        </li>
        <li>
          <button type="button" class="dropdown-item d-flex align-items-center" id="dark" data-bs-theme-value="dark" aria-pressed="false">
            <svg class="bi me-2 opacity-50 theme-icon" width="1em" height="1em"><use href="#moon-stars-fill"></use></svg>
            Dark
            <svg class="bi ms-auto d-none" width="1em" height="1em"><use href="#check2"></use></svg>
          </button>
        </li>
        <li>
          <button type="button" class="dropdown-item d-flex align-items-center active" id="auto" data-bs-theme-value="auto" aria-pressed="false">
            <svg class="bi me-2 opacity-50 theme-icon" width="1em" height="1em"><use href="#circle-half"></use></svg>
            Auto
            <svg class="bi ms-auto d-none" width="1em" height="1em"><use href="#check2"></use></svg>
          </button>
        </li>
      </ul>
    </div>
        
    <main class="form-signin w-100 m-auto" id="form">
      <form>
        <a href="index.php"><img class="mb-4" src="./images/logo_brabopv.png" alt="BACURIDigital" width="275px"></a>
        <h1 class="h3 mb-3 fw-normal branco">Faça o login:</h1>
    
        <div class="form-floating">
          <input type="text" class="form-control" id="usuario" name="usuario" autocomplete="off" onKeyUp="this.value = this.value.toLowerCase()" placeholder="login" value="teste" />
          <!-- <input type="text" class="form-control" id="usuario" name="usuario" autocomplete="off" onKeyUp="this.value = this.value.toLowerCase()" placeholder="login" value="< if (isset($_COOKIE["member_login"])) { echo $_COOKIE["member_login"]; } ?>" /> -->
          <label for="usuario">login</label>
        </div>
        
        <div class="form-floating">
          <input type="password" class="form-control" id="senha" name="senha" autocomplete="off" placeholder="senha"  value="teste" />
          <!-- <input type="password" class="form-control" id="senha" name="senha" autocomplete="off" placeholder="senha"  value="< if (isset($_COOKIE["member_password"])) { echo $_COOKIE["member_password"]; } ?>" /> -->
          <label for="senha">senha</label>
        </div>

        <div class="form-check text-start my-3">

          <input class="form-check-input" type="checkbox" id="remember" autocomplete="off" name="remember" <? if (isset($_COOKIE["member_login"])) { echo " checked"; } ?> />
          <label class="form-check-label laranja" for="remember">
            <span>Lembrar</span>
          </label>

          <span class="form-esqueceu-label laranja" id="esqueceu" data-bs-toggle="modal" data-bs-target="#ModalCenter">Esqueceu a senha</span>

          <div class="olho" title="Exibir senha">
            <g id="olho">
                <svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg"><path d="M12 7c2.76 0 5 2.24 5 5 0 .65-.13 1.26-.36 1.83l2.92 2.92c1.51-1.26 2.7-2.89 3.43-4.75-1.73-4.39-6-7.5-11-7.5-1.4 0-2.74.25-3.98.7l2.16 2.16C10.74 7.13 11.35 7 12 7zM2 4.27l2.28 2.28.46.46C3.08 8.3 1.78 10.02 1 12c1.73 4.39 6 7.5 11 7.5 1.55 0 3.03-.3 4.38-.84l.42.42L19.73 22 21 20.73 3.27 3 2 4.27zM7.53 9.8l1.55 1.55c-.05.21-.08.43-.08.65 0 1.66 1.34 3 3 3 .22 0 .44-.03.65-.08l1.55 1.55c-.67.33-1.41.53-2.2.53-2.76 0-5-2.24-5-5 0-.79.2-1.53.53-2.2zm4.31-.78l3.15 3.15.02-.16c0-1.66-1.34-3-3-3l-.17.01z"></path></svg>
            </g>
            
            <g id="olho_cortado">
                <svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg"><path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z"></path></svg>
            </g>
          </div>
          
        </div>
        
        <button class="btn btn-warning w-100 py-2" id="entrar" onClick="event.preventDefault();"><b>Entrar</b></button>

    	<div class="alert alert-danger alert-dismissible" id="error" style="display:none;">
    	  <a href="#" class="close" data-bs-dismiss="alert" aria-label="close">×</a>
    	</div>
    	
        <div class="alert alert-success alert-dismissible" id="success" style="display:none;">
	        <a href="#" class="close" data-bs-dismiss="alert" aria-label="close">×</a>
    	</div>
      </form>
    </main>
    
      <script type = "text/javascript" language = "javascript">
        document.addEventListener('DOMContentLoaded', () => {
          // remove backdrops presos
          document.querySelectorAll('.modal-backdrop, .offcanvas-backdrop').forEach(el => el.remove());
        
          // remove estado preso no body
          document.body.classList.remove('modal-open');
          document.body.style.removeProperty('overflow');
          document.body.style.removeProperty('padding-right');
        });
      
        $(document).ready(function(){
            //$( "#dark" ).click();
            $( "#form" ).fadeIn( 750 );
            $("#usuario").focus();
            $("#olho").hide();
            
            
            $('#entrar').on('click', function() {
                var usuario = $("#usuario").val();
                var senha = $("#senha").val();
                
                if ($('#remember').is(':checked')) {
                    var remember = "true";
                } else { var remember = "false"; }
                  
        		if(usuario != "" && senha!=""){
        			$.ajax({
        				url: "save.php",
        				type: "POST",
        				data: {
        					type:2,
        					usuario: usuario,
        					senha: senha,
        					remember: remember
        				},
        				cache: false,
        				success: function(dataResult){
        					var dataResult = JSON.parse(dataResult);
        					
        					if(dataResult.statusCode==200){
        					   $("#form").fadeOut("fast");
        						location.href = "index.php";
        						
        					} else if(dataResult.statusCode==201){
        						$("#success").hide("slow");
        						$("#error").hide("slow");
        						$("#error").slideDown("slow");
        						$('#error').html('DADOS INCORRETOS!');
        						
                				setTimeout(() => {
                                    $( "#error" ).slideUp( "slow" );
                                }, "4000");
        						
        					} else if(dataResult.statusCode==404){
        						$("#success").hide("slow");
        						$("#error").hide("slow");
        						$("#error").slideDown("slow");
        						$('#error').html('USUÁRIO DESATIVADO!');
        						
        						setTimeout(() => {
                                    $( "#error" ).slideUp( "slow" );
                                }, "4000");
                                
        						
        					} else if(dataResult.statusCode==505){
        						$("#success").hide("slow");
        						$("#error").hide("slow");
        						$("#error").slideDown("slow");
        						$('#error').html('ERRO DE CONEXÃO!');
        						
        						setTimeout(() => {
                                    $( "#error" ).slideUp( "slow" );
                                }, "4000");
        					}
        					
        					
        				}
        			});
        		}
        		else{
        		    $("#success").hide("slow");
        		    $("#error").hide("slow");
        			$("#error").slideDown("slow");
        			$('#error').html('PREENCHA OS CAMPOS!');
        			
    				setTimeout(() => {
                        $( "#error" ).slideUp( "slow" );
                    }, "4000");        			
        			
        		}
    	    });
    	    
    	       $('#esqueceu').on('click', function() {
    	            setTimeout(function () {
    	                $("#email").focus();
    	            } , 400);
    	       });

    	       $('#enviar_senha').on('click', function() {
                var email = $("#email").val();
                
                function validateEmail(email) {
                    const regex = /^[\w-]+(\.[\w-]+)*@([\w-]+\.)+[a-zA-Z]{2,7}$/;
                    return regex.test(email);
                }
                
        		if(validateEmail(email)){
        			$.ajax({
        				url: "send_smtp.php",
        				type: "POST",
        				data: {
        					type:3,
        					email: email					
        				},
        				cache: false,
        				success: function(dataResult){
        					var dataResult = JSON.parse(dataResult);
        					if(dataResult.statusCode==200){
        					    $("#success_forgot").hide("slow");
        						$("#error_forgot").hide("slow");
        						$("#success_forgot").slideDown("slow");
        						$('#success_forgot').html('DADOS ENVIADOS!');
        						
                				setTimeout(() => {
                                    $( "#success_forgot" ).slideUp( "slow" );
                                }, "4000");         						
        						
        						
        					} else if(dataResult.statusCode==201){
        						$("#success_forgot").hide("slow");
        						$("#error_forgot").hide("slow");
        						$("#error_forgot").slideDown("slow");
        						$('#error_forgot').html('E-MAIL NÃO CADASTRADO!');
        						
                				setTimeout(() => {
                                    $( "#error_forgot" ).slideUp( "slow" );
                                }, "4000");         						
        						
        						
        						$("#email").focus();
        						
        					} else if(dataResult.statusCode==505){
        						$("#success_forgot").hide("slow");
        						$("#error_forgot").hide("slow");
        						$("#error_forgot").slideDown("slow");
        						$('#error_forgot').html('ERRO DE CONEXÃO!');
        						
                				setTimeout(() => {
                                    $( "#error_forgot" ).slideUp( "slow" );
                                }, "4000");         						
        						
        						
        						$("#email").focus();
        					}
        					
        					
        					
        					
        					
        					
        				}
        			});
        		}
        		else{
        		    $("#success_forgot").hide("slow");
        		    $("#error_forgot").hide("slow");
        			$("#error_forgot").slideDown("slow");
        			$('#error_forgot').html('FORMATO DE E-MAIL INVÁLIDO!');
        			
    				setTimeout(() => {
                        $( "#error_forgot" ).slideUp( "slow" );
                    }, "4000");           			
        			
        			
        			$("#email").focus();
        		}
    	    });
    	    
    	    
    	    $('#usuario').keypress((e) => {
                // Enter key corresponds to number 13
                if (e.which === 13) {
                    $('#entrar').click();
                }
            });
            
            $('#senha').keypress((e) => {
                // Enter key corresponds to number 13
                if (e.which === 13) {
                    $('#entrar').click();
                }
            });
            
            $('#email').keypress((e) => {
                // Enter key corresponds to number 13
                if (e.which === 13) {
                    $('#enviar_senha').click();
                }
            });
            
            $('#fechar_enviar_senha').on('click', function() {
                setTimeout(function () {
                    $("#usuario").focus();
                } , 400);
            });
    	       
        })
        

        $('.olho').on('click', function() {
            if ($("#senha").attr('type') == "password") {
                $("#senha").attr("type", "text") 
                $("#olho_cortado").hide();
                $("#olho").show();
            } else {
                $("#senha").attr("type", "password")
                $("#olho").hide();
                $("#olho_cortado").show();
            }
            
        });
        
        //$('.olho').on('mousedown', function() {
        //  $("#senha").attr("type", "text");
        //});
        
        //$('.olho').on('mouseup', function() {
        //  $("#senha").attr("type", "password");
        //});
        
        // para evitar o problema de arrastar a imagem e a senha continuar exposta, 
        //$('.olho').on('mouseout', function() {
        //  $("#senha").attr("type", "password");
        //});
    </script>

</body>
</html>
