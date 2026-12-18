<?php
date_default_timezone_set('America/Bahia');
header('Content-Type: text/html; charset=utf-8');

require('conexao.php');

require_once __DIR__ . '/inc/session.php';

if(isset($_SESSION['usuario_brabopv']) && $_SESSION['usuario_brabopv']!='' && $_SESSION['site_brabopv']=='brabopv') {
//echo'logado';
}else{
   header('location:login.php');
   die();
}


require('autocomplete.php');

//var_dump($_SESSION);
?>

<!DOCTYPE html>
<html lang="pt-BR" data-bs-theme="dark">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Dashboard Brabo Açaí">
    <meta name="author" content="BACURI Digital">
    <title>Brabo Açaí - Dashboard</title>
    
    <link rel="canonical" href="https://braboacai.bacuridigital.com">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@docsearch/css@3">
    <link rel="icon" href="../icons/acai.png" type="image/png">
    <link rel="icon" href="../icons/acai.png" type="image/x-icon" />
	<link rel="shortcut icon" href="../icons/acai.png" type="image/x-icon" />

    <link href="./css/bootstrap.min.css" rel="stylesheet">
    <!-- <link href="./css/style.css" rel="stylesheet"> -->
    <link href="./css/custom.css?v=<?php echo filemtime('./css/custom.css'); ?>" rel="stylesheet">
    <link href="./css/dashboard.css?v=<?php echo filemtime('./css/dashboard.css'); ?>" rel="stylesheet">
    
	<link href="./css/offcanvas.css" rel="stylesheet">
	
	<script src="./js/color-modes.js"></script>
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
	<script src="//code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
    
	<script src="./js/bootstrap.bundle.min.js"></script>

	<style>
        @media (min-width: 576.98px) and (max-width: 991.98px) {
            .dropdown-menu {
                --bs-dropdown-font-size: 0.75rem
            }
        }
    </style>
    
    
    <script>
    (function () {
      function forceClearBootstrapBackdrop() {
        document.querySelectorAll('.modal-backdrop, .offcanvas-backdrop').forEach(el => el.remove());
    
        if (document.body) {
          document.body.classList.remove('modal-open');
          document.body.style.removeProperty('overflow');
          document.body.style.removeProperty('padding-right');
        }
      }
    
      if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', forceClearBootstrapBackdrop);
      } else {
        forceClearBootstrapBackdrop();
      }
    })();
    </script>
    
    <script>
        function bs5ShowModal(id) {
          const el = document.getElementById(id);
          if (!el) return;
          const instance = bootstrap.Modal.getOrCreateInstance(el);
          instance.show();
        }
        
        function bs5HideModal(id) {
          const el = document.getElementById(id);
          if (!el) return;
          const instance = bootstrap.Modal.getInstance(el);
          if (instance) instance.hide();
        }
    </script>

</head>

<body id="body" class="py-4 bg-body-tertiary">
    <div class="div-flex"><img src="./images/loader.gif" class="loader" alt="loader" width="50px" /></div>
    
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
      <symbol id="people-circle" viewBox="0 0 16 16">
        <path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0z"></path>
        <path fill-rule="evenodd" d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8zm8-7a7 7 0 0 0-5.468 11.37C3.242 11.226 4.805 10 8 10s4.757 1.225 5.468 2.37A7 7 0 0 0 8 1z"></path>
      </symbol>
    </svg>
    
    
    <!-- Modal -->
     <div class="modal fade" tabindex="-1" role="dialog" id="ModalAddProduto" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title center_title">ADICIONAR PRODUTO/SERVIÇO</h5>
              <span type="button" class="close" id="close_modal_produto" onclick="$( this ).tooltip('hide');" onmouseover="$( this ).tooltip('show')" onclick="$( this ).tooltip('hide');" data-bs-dismiss="modal" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="Fechar">
                  <img src="./images/close.png" width="35px" />
              </span>
          </div>
              <div class="modal-body">
                    <div class="divTabela">
                        <div class="divTableHeading_acesso">
                            <div class="divTableRow">
                                <div class="divTableHead center">DESCRIÇÃO</div>
                                <div class="divTableHead center">VALOR COMPRA</div>
                                <div class="divTableHead center">VALOR VENDA</div>
                            </div>
                        </div>
                        
                        
                        <div class="divTableRow center">
                            <div class="divTableCell"><input type="text" id="add_descricao" name="add_descricao" class="add_form_descricao center"></div>
                            <div class="divTableCell"><input type="text" inputmode="numeric" step="any" data-mask="##0.00" data-mask-reverse="true" id="add_valor_compra" name="add_valor_compra" class="add_form_valor_compra center simple-field-data-mask-reverse "></div>
                            <div class="divTableCell"><input type="text" inputmode="numeric" step="any" data-mask="##0.00" data-mask-reverse="true" id="add_valor_venda" name="add_valor_venda" class="add_form_valor_venda center simple-field-data-mask-reverse "></div>
                        </div>
                    </div>
                    
                    <div class="alert alert-danger alert-dismissible center" id="error_produto_modal"></div>
                    <div class="alert alert-success alert-dismissible center" id="success_produto_modal"></div>
                      
                    <div class="modal-footer center_btn_produto">
                        <button type="button" id="btn_add_produto" class="btn btn-primary">Enviar</button>
                    </div>
                    
              </div>
              
              <div id="carregamentos_produtos" class="center"></div>
        </div>
        
      </div>
        
    </div>
    
    
    <!-- Modal -->
     <div class="modal fade" tabindex="-1" role="dialog" id="ModalDeposito" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title center_title">DEPÓSITO</h5>
              <span type="button" class="close" id="close_modal_deposito" onclick="$( this ).tooltip('hide');" onmouseover="$( this ).tooltip('show')" onclick="$( this ).tooltip('hide');" data-bs-dismiss="modal" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="Fechar">
                  <img src="./images/close.png" width="35px" />
              </span>
          </div>
          <div class="modal-body">
            <div class="dados_bd_deposito"></div>
          </div>
          <div class="modal-footer center_btn_deposito">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
          </div>
        </div>
      </div>
    </div>
    
    
    
    <!-- Modal -->
     <div class="modal fade" tabindex="-1" role="dialog" id="ModalProdutos" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title center_title">PRODUTOS/SERVIÇOS</h5>
              <span type="button" class="close" id="close_modal_produtos" onclick="$( this ).tooltip('hide');" onmouseover="$( this ).tooltip('show')" onclick="$( this ).tooltip('hide');" data-bs-dismiss="modal" data-bs-toggle="tooltip" data-placement="top" data-bs-original-title="Fechar">
                  <img src="./images/close.png" width="35px" />
              </span>
          </div>
          <div class="modal-body">
            <div class="dados_bd_produtos"></div>
          </div>
          <div class="modal-footer center_btn_produto">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
          </div>
        </div>
      </div>
    </div>
    
    
    
    <!-- Modal -->
     <div class="modal fade" tabindex="-1" role="dialog" id="Grafico" aria-hidden="true">
      <div class="modal-dialog modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title center_title nome_grafico"></h5>
              <span type="button" class="close" id="close_modal_invalido" onclick="$( this ).tooltip('hide');" onmouseover="$( this ).tooltip('show')" onclick="$( this ).tooltip('hide');" data-bs-dismiss="modal" data-bs-toggle="tooltip" data-placement="top" data-bs-original-title="Fechar">
                  <img src="./images/close.png" width="35px" />
              </span>
          </div>
          <div class="modal-body">
            <div class="dados_rel_tipo"></div>
          </div>
        </div>
      </div>
    </div>
    
    
    
    
    
    <!-- Modal -->
     <div class="modal fade" tabindex="-1" role="dialog" id="ModalSair" aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title center_title">SAIR DO SISTEMA</h5>
              <span type="button" class="close" id="close_modal_sair" onclick="$( this ).tooltip('hide');" onmouseover="$( this ).tooltip('show')" onclick="$( this ).tooltip('hide');" data-bs-dismiss="modal" data-bs-toggle="tooltip" data-placement="top" data-bs-original-title="Fechar">
                  <img src="./images/close.png" width="35px" />
              </span>
          </div>
          <div class="modal-body">
            <p>Tem certeza que deseja sair?</p>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-warning" id="sair">Sim</button>
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Não</button>
          </div>
        </div>
      </div>
    </div>
    
    

    <!-- Modal -->
     <div class="modal fade modal_vendas" tabindex="-1" role="dialog" id="ModalVendas" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title center_title"><span id="nome_cliente"></span></h5>
              <span type="button" class="close" id="close_modal_vendas" onclick="$( this ).tooltip('hide');" onmouseover="$( this ).tooltip('show')" onclick="$( this ).tooltip('hide');" data-bs-dismiss="modal" data-bs-toggle="tooltip" data-placement="top" data-bs-original-title="Fechar">
                  <img src="./images/close.png" width="35px" />
              </span>
          </div>
          
          <div class="modal-body">
            
            <div class="divTable vendas_inserted">
            </div>

          </div>
          
          <div class="modal-footer center_btn_vendas">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
          </div>

        </div>
      </div>
    </div>
    
    
    <!-- Modal -->
    <div class="modal fade bd-carregamento-modal-lg" id="ModalAddUser" tabindex="-1" role="dialog" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title center_title"> ADICIONAR USUÁRIO </h5>
            <button type="button" id="close_add" class="close" data-bs-toggle="tooltip" data-bs-original-title="Fechar" data-placement="top" data-bs-dismiss="modal">
              <span><img src="./images/close.png" width="35px"></span>
            </button>
            
          </div>
          <div class="modal-body">
                <div class="divTabela">
                    <div class="divTableHeading_acesso">
                        <div class="divTableRow">
                            <div class="divTableHead center">USUÁRIO</div>
                            <div class="divTableHead center">E-MAIL</div>
                            <div class="divTableHead center">SENHA</div>
                            <div class="divTableHead center">NÍVEL</div>
                        </div>
                    </div>
                    
                    
                    <div class="divTableRow center">
                        <div class="divTableCell"><input type="text" onkeyup="this.value = this.value.toLowerCase()" id="add_user" name="add_user" class="add_form_user center"></div>
                        <div class="divTableCell"><input type="text" onkeyup="this.value = this.value.toLowerCase()" id="add_email" name="add_email" class="add_form_email center"></div>
                        <div class="divTableCell"><input type="text" onkeyup="this.value = this.value.toLowerCase()" id="add_senha" name="add_senha" class="add_form_senha center"></div>
                        <div class="divTableCell">   
                            <select id="add_status" name="add_status" class="select_add_status center">
                                <option value="1">1</option>
                                <option value="2">2</option>
                                <option value="3">3</option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="alert alert-danger alert-dismissible center" id="error_user_modal"></div>
                <div class="alert alert-success alert-dismissible center" id="success_user_modal"></div>
                
                <div class="divTableCell center_btn">
                    <button type="button" id="btn_add_user" class="btn btn-primary">Enviar</button>
                </div>
                
          </div>
        </div>
      </div>
    </div>
    
    
    
    
    <!-- Modal -->
    <div class="modal fade bd-carregamento-modal-lg" id="ModalCarregamento" tabindex="-1" role="dialog">
      <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title center_title"> ADICIONAR DEPÓSITO </h5>
            <button type="button" id="close_add_deposito" class="close" onclick="$( this ).tooltip('hide');" onmouseover="$( this ).tooltip('show')" onclick="$( this ).tooltip('hide');" data-bs-toggle="tooltip" data-bs-original-title="Fechar" data-placement="top" data-bs-dismiss="modal">
              <span><img src="./images/close.png" width="35px"></span>
            </button>
            
          </div>
          <div class="modal-body">
                <div class="divTabela">
                    <div class="divTableHeading_acesso">
                        <div class="divTableRow">
                            <div class="divTableHead center">SELECIONE</div>
                            <div class="divTableHead center">QTE</div>
                        </div>
                    </div>
                    
                    
                    <div class="divTableRow center">
                        <div class="divTableCell">   
                            <div class="select_add_produto_deposito center">Carregando...</div>
                        </div>
                        <div class="divTableCell">
                            <input type="number" id="add_qte_deposito" name="add_qte_deposito" class="add_form_qte_deposito center">
                        </div>
                    </div>
                </div>
                
                <div class="alert alert-danger alert-dismissible center" id="error_deposito_modal"></div>
                <div class="alert alert-success alert-dismissible center" id="success_deposito_modal"></div>
                
                <div class="divTableCell center_btn">
                    <button type="button" id="btn_add_deposito" class="btn btn-primary">Enviar</button>
                </div>
                
                <div id="carregamentos_deposito" class="center">Carregando...</div>
                
          </div>
        </div>
      </div>
    </div>
    
    
    <!-- Modal -->
     <div class="modal fade" tabindex="-1" role="dialog" id="ModalArmazem" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title center_title">ARMAZÉM</h5>
              <span type="button" class="close" id="close_modal_deposito" onclick="$( this ).tooltip('hide');" onmouseover="$( this ).tooltip('show')" onclick="$( this ).tooltip('hide');" data-bs-dismiss="modal" data-bs-toggle="tooltip" data-placement="top" data-bs-original-title="Fechar">
                  <img src="./images/close.png" width="35px" />
              </span>
          </div>
          <div class="modal-body">
            <div class="dados_bd_armazem"></div>
          </div>
          <div class="modal-footer center_btn_deposito">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
          </div>
        </div>
      </div>
    </div>
    
    
    
    <!-- Modal -->
    <div class="modal fade bd-carregamento-modal-lg" id="ModalArmazemMilho" tabindex="-1" role="dialog" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title center_title"> ADICIONAR MILHO </h5>
            <button type="button" id="close_add_armazem_milho" class="close" onclick="$( this ).tooltip('hide');" onmouseover="$( this ).tooltip('show')" onclick="$( this ).tooltip('hide');" data-bs-toggle="tooltip" data-bs-original-title="Fechar" data-placement="top" data-bs-dismiss="modal">
              <span><img src="./images/close.png" width="35px"></span>
            </button>
            
          </div>
          <div class="modal-body">
                <div class="divTabela">
                    <div class="divTableHeading_acesso">
                        <div class="divTableRow">
                            <div class="divTableHead center">FORNECEDOR</div>
                            <div class="divTableHead center">CARGA</div>
                        </div>
                    </div>
                    
                    <div class="divTableRow center">
                        <div class="divTableCell">
                            <input type="text" id="add_fornecedor_armazem_milho" name="add_fornecedor_armazem_milho" class="add_form_qte_deposito center">
                        </div>
                        <div class="divTableCell">
                            <input type="number" inputmode="numeric" step="any" data-mask="##0.000" data-mask-reverse="true" id="add_qte_armazem_milho" name="add_qte_armazem_milho" class="simple-field-data-mask-reverse add_form_qte_deposito center">
                        </div>
                    </div>
                </div>
                
                <div class="alert alert-danger alert-dismissible center" id="error_milho_modal"></div>
                <div class="alert alert-success alert-dismissible center" id="success_milho_modal"></div>
                
                <div class="divTableCell center_btn">
                    <button type="button" id="btn_add_milho" class="btn btn-primary">Enviar</button>
                </div>
                
                <div id="carregamentos_milho" class="center"></div>
                
          </div>
        </div>
      </div>
    </div>
    
    <!-- Modal -->
    <div class="modal fade bd-carregamento-modal-lg" id="ModalArmazemSoja" tabindex="-1" role="dialog" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title center_title"> ADICIONAR SOJA </h5>
            <button type="button" id="close_add_armazem_soja" class="close" onclick="$( this ).tooltip('hide');" onmouseover="$( this ).tooltip('show')" onclick="$( this ).tooltip('hide');" data-bs-toggle="tooltip" data-bs-original-title="Fechar" data-placement="top" data-bs-dismiss="modal">
              <span><img src="./images/close.png" width="35px"></span>
            </button>
            
          </div>
          <div class="modal-body">

                <div class="divTabela">
                    <div class="divTableHeading_acesso">
                        <div class="divTableRow">
                            <div class="divTableHead center">FORNECEDOR</div>
                            <div class="divTableHead center">CARGA</div>
                        </div>
                    </div>
                    
                    <div class="divTableRow center">
                        <div class="divTableCell">
                            <input type="text" id="add_fornecedor_armazem_soja" name="add_fornecedor_armazem_soja" class="add_form_qte_deposito center">
                        </div>
                        <div class="divTableCell">   
                            <input type="number" inputmode="numeric" step="any" data-mask="##0.000" data-mask-reverse="true" id="add_qte_armazem_soja" name="add_qte_armazem_soja" class="simple-field-data-mask-reverse add_form_qte_deposito center">
                        </div>
                    </div>
                </div>
                
                <div class="alert alert-danger alert-dismissible center" id="error_soja_modal"></div>
                <div class="alert alert-success alert-dismissible center" id="success_soja_modal"></div>
                
                <div class="divTableCell center_btn">
                    <button type="button" id="btn_add_soja" class="btn btn-primary">Enviar</button>
                </div>
                
                <div id="carregamentos_soja" class="center"></div>
                
          </div>
        </div>
      </div>
    </div>
    
    <!-- Modal -->
    <div class="modal fade bd-carregamento-modal-lg" id="ModalArmazemTrigo" tabindex="-1" role="dialog" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title center_title"> ADICIONAR TRIGO </h5>
            <button type="button" id="close_add_armazem_trigo" class="close" onclick="$( this ).tooltip('hide');" onmouseover="$( this ).tooltip('show')" onclick="$( this ).tooltip('hide');" data-bs-toggle="tooltip" data-bs-original-title="Fechar" data-placement="top" data-bs-dismiss="modal">
              <span><img src="./images/close.png" width="35px"></span>
            </button>
            
          </div>
          <div class="modal-body">

                <div class="divTabela">
                    <div class="divTableHeading_acesso">
                        <div class="divTableRow">
                            <div class="divTableHead center">FORNECEDOR</div>
                            <div class="divTableHead center">CARGA</div>
                        </div>
                    </div>
                    
                    <div class="divTableRow center">
                        <div class="divTableCell">
                            <input type="text" id="add_fornecedor_armazem_trigo" name="add_fornecedor_armazem_trigo" class="add_form_qte_deposito center">
                        </div>
                        <div class="divTableCell">   
                            <input type="number" inputmode="numeric" step="any" data-mask="##0.000" data-mask-reverse="true" id="add_qte_armazem_trigo" name="add_qte_armazem_trigo" class="simple-field-data-mask-reverse add_form_qte_deposito center">
                        </div>
                    </div>
                </div>
                
                <div class="alert alert-danger alert-dismissible center" id="error_trigo_modal"></div>
                <div class="alert alert-success alert-dismissible center" id="success_trigo_modal"></div>
                
                <div class="divTableCell center_btn">
                    <button type="button" id="btn_add_trigo" class="btn btn-primary">Enviar</button>
                </div>
                
                <div id="carregamentos_trigo" class="center"></div>
                
          </div>
        </div>
      </div>
    </div>
    
    
    
    
    
    <!-- Modal -->
    <div class="modal fade bd-carregamento-modal-lg" id="ModalArmazemCalcario" tabindex="-1" role="dialog" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title center_title"> ADICIONAR CALCÁRIO </h5>
            <button type="button" id="close_add_armazem_calcario" class="close" onclick="$( this ).tooltip('hide');" onmouseover="$( this ).tooltip('show')" onclick="$( this ).tooltip('hide');" data-bs-toggle="tooltip" data-bs-original-title="Fechar" data-placement="top" data-bs-dismiss="modal">
              <span><img src="./images/close.png" width="35px"></span>
            </button>
            
          </div>
          <div class="modal-body">

                <div class="divTabela">
                    <div class="divTableHeading_acesso">
                        <div class="divTableRow">
                            <div class="divTableHead center">FORNECEDOR</div>
                            <div class="divTableHead center">CARGA</div>
                        </div>
                    </div>
                    
                    <div class="divTableRow center">
                        <div class="divTableCell">
                            <input type="text" id="add_fornecedor_armazem_calcario" name="add_fornecedor_armazem_calcario" class="add_form_qte_deposito center">
                        </div>
                        <div class="divTableCell">   
                            <input type="number" inputmode="numeric" id="add_qte_armazem_calcario" name="add_qte_armazem_calcario" step="any" data-mask="##0.000" data-mask-reverse="true" class="simple-field-data-mask-reverse add_form_qte_deposito center">
                        </div>
                    </div>
                </div>
                
                <div class="alert alert-danger alert-dismissible center" id="error_calcario_modal"></div>
                <div class="alert alert-success alert-dismissible center" id="success_calcario_modal"></div>
                
                <div class="divTableCell center_btn">
                    <button type="button" id="btn_add_calcario" class="btn btn-primary">Enviar</button>
                </div>
                
                <div id="carregamentos_calcario" class="center"></div>
                
          </div>
        </div>
      </div>
    </div>
    
    
    
    
    <!-- Modal -->
    <div class="modal fade bd-carregamento-modal-lg" id="ModalArmazemOleo" tabindex="-1" role="dialog" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title center_title"> ADICIONAR ÓLEO </h5>
            <button type="button" id="close_add_armazem_oleo" class="close" onclick="$( this ).tooltip('hide');" onmouseover="$( this ).tooltip('show')" onclick="$( this ).tooltip('hide');" data-bs-toggle="tooltip" data-bs-original-title="Fechar" data-placement="top" data-bs-dismiss="modal">
              <span><img src="./images/close.png" width="35px"></span>
            </button>
            
          </div>
          <div class="modal-body">

                <div class="divTabela">
                    <div class="divTableHeading_acesso">
                        <div class="divTableRow">
                            <div class="divTableHead center">FORNECEDOR</div>
                            <div class="divTableHead center">CARGA</div>
                        </div>
                    </div>
                    
                    <div class="divTableRow center">
                        <div class="divTableCell">
                            <input type="text" id="add_fornecedor_armazem_oleo" name="add_fornecedor_armazem_oleo" class="add_form_qte_deposito center">
                        </div>
                        <div class="divTableCell">   
                            <input type="number" inputmode="numeric" id="add_qte_armazem_oleo" name="add_qte_armazem_oleo" step="any" data-mask="##0.000" data-mask-reverse="true" class="simple-field-data-mask-reverse add_form_qte_deposito center">
                        </div>
                    </div>
                </div>
                
                <div class="alert alert-danger alert-dismissible center" id="error_oleo_modal"></div>
                <div class="alert alert-success alert-dismissible center" id="success_oleo_modal"></div>
                
                <div class="divTableCell center_btn">
                    <button type="button" id="btn_add_oleo" class="btn btn-primary">Enviar</button>
                </div>
                
                <div id="carregamentos_oleo" class="center"></div>
                
          </div>
        </div>
      </div>
    </div>
    
    
    <!-- Modal -->
    <div class="modal fade bd-carregamento-modal-lg" id="ModalArmazemAcucar" tabindex="-1" role="dialog" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title center_title"> ADICIONAR AÇÚCAR </h5>
            <button type="button" id="close_add_armazem_acucar" class="close" onclick="$( this ).tooltip('hide');" onmouseover="$( this ).tooltip('show')" onclick="$( this ).tooltip('hide');" data-bs-toggle="tooltip" data-bs-original-title="Fechar" data-placement="top" data-bs-dismiss="modal">
              <span><img src="./images/close.png" width="35px"></span>
            </button>
            
          </div>
          <div class="modal-body">

                <div class="divTabela">
                    <div class="divTableHeading_acesso">
                        <div class="divTableRow">
                            <div class="divTableHead center">FORNECEDOR</div>
                            <div class="divTableHead center">CARGA</div>
                        </div>
                    </div>
                    
                    <div class="divTableRow center">
                        <div class="divTableCell">
                            <input type="text" id="add_fornecedor_armazem_acucar" name="add_fornecedor_armazem_acucar" class="add_form_qte_deposito center">
                        </div>
                        <div class="divTableCell">   
                            <input type="number" inputmode="numeric" id="add_qte_armazem_acucar" name="add_qte_armazem_acucar" step="any" data-mask="##0.000" data-mask-reverse="true" class="simple-field-data-mask-reverse add_form_qte_deposito center">
                        </div>
                    </div>
                </div>
                
                <div class="alert alert-danger alert-dismissible center" id="error_acucar_modal"></div>
                <div class="alert alert-success alert-dismissible center" id="success_acucar_modal"></div>
                
                <div class="divTableCell center_btn">
                    <button type="button" id="btn_add_acucar" class="btn btn-primary">Enviar</button>
                </div>
                
                <div id="carregamentos_acucar" class="center"></div>
                
          </div>
        </div>
      </div>
    </div>
    
    <!-- Modal -->
    <div class="modal fade bd-carregamento-modal-lg" id="ModalArmazemNucleo" tabindex="-1" role="dialog" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title center_title"> ADICIONAR NÚCLEO </h5>
            <button type="button" id="close_add_armazem_nucleo" class="close" onclick="$( this ).tooltip('hide');" onmouseover="$( this ).tooltip('show')" onclick="$( this ).tooltip('hide');" data-bs-toggle="tooltip" data-bs-original-title="Fechar" data-placement="top" data-bs-dismiss="modal">
              <span><img src="./images/close.png" width="35px"></span>
            </button>
            
          </div>
          <div class="modal-body">

                <div class="divTabela">
                    <div class="divTableHeading_acesso">
                        <div class="divTableRow">
                            <div class="divTableHead center">FORNECEDOR</div>
                            <div class="divTableHead center">CARGA</div>
                        </div>
                    </div>
                    
                    <div class="divTableRow center">
                        <div class="divTableCell">
                            <input type="text" id="add_fornecedor_armazem_nucleo" name="add_fornecedor_armazem_nucleo" class="add_form_qte_deposito center">
                        </div>
                        <div class="divTableCell">   
                            <input type="number" inputmode="numeric" id="add_qte_armazem_nucleo" name="add_qte_armazem_nucleo" step="any" data-mask="##0.000" data-mask-reverse="true" class="simple-field-data-mask-reverse add_form_qte_deposito center">
                        </div>
                    </div>
                </div>
                
                <div class="alert alert-danger alert-dismissible center" id="error_nucleo_modal"></div>
                <div class="alert alert-success alert-dismissible center" id="success_nucleo_modal"></div>
                
                <div class="divTableCell center_btn">
                    <button type="button" id="btn_add_nucleo" class="btn btn-primary">Enviar</button>
                </div>
                
                <div id="carregamentos_nucleo" class="center"></div>
                
          </div>
        </div>
      </div>
    </div>
    

    <!-- Modal -->
     <div class="modal fade" tabindex="-1" role="dialog" id="ModalRelogin" aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title center_title">SAIR DO SISTEMA</h5>
          </div>
          <div class="modal-body">
            <p>Dados de acesso alterados, necessário refazer o Login!</p>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-warning" id="sair_relogin">Ok</button>
          </div>
        </div>
      </div>
    </div>
    
    
    <!-- Modal -->
     <div class="modal fade" tabindex="-1" role="dialog" id="ModalEfetivar" aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title center_title">EFETIVAR VENDA</h5>
              <span type="button" class="close" id="close_modal_efetivar" onclick="$( this ).tooltip('hide');" onmouseover="$( this ).tooltip('show')" onclick="$( this ).tooltip('hide');" data-bs-dismiss="modal" data-bs-toggle="tooltip" data-placement="top" data-bs-original-title="Fechar">
                  <img src="./images/close.png" width="35px" />
              </span>
          </div>
          <div class="modal-body">
            <p>Deseja EFETIVAR a Venda FIADO nº <span id="id_venda_fiado"></span> ?</p>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-warning" id="efetivar_fiado">Sim</button>
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Não</button>
          </div>
        </div>
      </div>
    </div>
    
    <!-- Modal -->
     <div class="modal fade" tabindex="-1" role="dialog" id="ModalExcluiCompraAvista" aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title center_title">EXCLUIR COMPRA À VISTA</h5>
              <span type="button" class="close" id="close_modal_excluir" onclick="$( this ).tooltip('hide');" onmouseover="$( this ).tooltip('show')" onclick="$( this ).tooltip('hide');" data-bs-dismiss="modal" data-bs-toggle="tooltip" data-placement="top" data-bs-original-title="Fechar">
                  <img src="./images/close.png" width="35px" />
              </span>
          </div>
          <div class="modal-body">
            <p>Deseja EXCLUIR a Venda À VISTA nº <span id="id_exclui_avista"></span> ?</p>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-warning" id="excluirCompraAvista">Sim</button>
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Não</button>
          </div>
        </div>
      </div>
    </div>
    
    <!-- Modal -->
     <div class="modal fade" tabindex="-1" role="dialog" id="ModalExcluiCarregamentoMilho" aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title center_title">EXCLUIR MILHO</h5>
              <span type="button" class="close" id="close_modal_excluir" onclick="$( this ).tooltip('hide');" onmouseover="$( this ).tooltip('show')" onclick="$( this ).tooltip('hide');" data-bs-dismiss="modal" data-bs-toggle="tooltip" data-placement="top" data-bs-original-title="Fechar">
                  <img src="./images/close.png" width="35px" />
              </span>
          </div>
          <div class="modal-body">
            <p>Deseja EXCLUIR o CARREGAMENTO nº <span id="id_exclui_carregamento_milho"></span> ?</p>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-warning" id="excluirCarregamentoMilho">Sim</button>
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Não</button>
          </div>
        </div>
      </div>
    </div>
    
    
    
    <!-- Modal -->
     <div class="modal fade" tabindex="-1" role="dialog" id="ModalExcluiProduto" aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title center_title">EXCLUIR PRODUTO</h5>
              <span type="button" class="close" id="close_modal_excluir" onclick="$( this ).tooltip('hide');" onmouseover="$( this ).tooltip('show')" onclick="$( this ).tooltip('hide');" data-bs-dismiss="modal" data-bs-toggle="tooltip" data-placement="top" data-bs-original-title="Fechar">
                  <img src="./images/close.png" width="35px" />
              </span>
          </div>
          <div class="modal-body">
            <p>Deseja EXCLUIR o PRODUTO nº <span id="id_exclui_produto"></span> ?</p>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-warning" id="excluirProduto">Sim</button>
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Não</button>
          </div>
        </div>
      </div>
    </div>
    
    
    
    <!-- Modal -->
     <div class="modal fade" tabindex="-1" role="dialog" id="ModalExcluiDeposito" aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title center_title">EXCLUIR DEPÓSITO</h5>
              <span type="button" class="close" id="close_modal_excluir" onclick="$( this ).tooltip('hide');" onmouseover="$( this ).tooltip('show')" onclick="$( this ).tooltip('hide');" data-bs-dismiss="modal" data-bs-toggle="tooltip" data-placement="top" data-bs-original-title="Fechar">
                  <img src="./images/close.png" width="35px" />
              </span>
          </div>
          <div class="modal-body">
            <p>Deseja EXCLUIR o DEPÓSITO nº <span id="id_exclui_deposito"></span> ?</p>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-warning" id="excluirDeposito">Sim</button>
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Não</button>
          </div>
        </div>
      </div>
    </div>
    
    
    
    
    
    <!-- Modal -->
     <div class="modal fade" tabindex="-1" role="dialog" id="ModalExcluiCarregamentoSoja" aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title center_title">EXCLUIR SOJA</h5>
              <span type="button" class="close" id="close_modal_excluir" onclick="$( this ).tooltip('hide');" onmouseover="$( this ).tooltip('show')" onclick="$( this ).tooltip('hide');" data-bs-dismiss="modal" data-bs-toggle="tooltip" data-placement="top" data-bs-original-title="Fechar">
                  <img src="./images/close.png" width="35px" />
              </span>
          </div>
          <div class="modal-body">
            <p>Deseja EXCLUIR o CARREGAMENTO nº <span id="id_exclui_carregamento_soja"></span> ?</p>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-warning" id="excluirCarregamentoSoja">Sim</button>
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Não</button>
          </div>
        </div>
      </div>
    </div>
    
        <!-- Modal -->
     <div class="modal fade" tabindex="-1" role="dialog" id="ModalExcluiCarregamentoTrigo" aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title center_title">EXCLUIR TRIGO</h5>
              <span type="button" class="close" id="close_modal_excluir" onclick="$( this ).tooltip('hide');" onmouseover="$( this ).tooltip('show')" onclick="$( this ).tooltip('hide');" data-bs-dismiss="modal" data-bs-toggle="tooltip" data-placement="top" data-bs-original-title="Fechar">
                  <img src="./images/close.png" width="35px" />
              </span>
          </div>
          <div class="modal-body">
            <p>Deseja EXCLUIR o CARREGAMENTO nº <span id="id_exclui_carregamento_trigo"></span> ?</p>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-warning" id="excluirCarregamentoTrigo">Sim</button>
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Não</button>
          </div>
        </div>
      </div>
    </div>
    
        <!-- Modal -->
     <div class="modal fade" tabindex="-1" role="dialog" id="ModalExcluiCarregamentoCalcario" aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title center_title">EXCLUIR CALCÁRIO</h5>
              <span type="button" class="close" id="close_modal_excluir" onclick="$( this ).tooltip('hide');" onmouseover="$( this ).tooltip('show')" onclick="$( this ).tooltip('hide');" data-bs-dismiss="modal" data-bs-toggle="tooltip" data-placement="top" data-bs-original-title="Fechar">
                  <img src="./images/close.png" width="35px" />
              </span>
          </div>
          <div class="modal-body">
            <p>Deseja EXCLUIR o CARREGAMENTO nº <span id="id_exclui_carregamento_calcario"></span> ?</p>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-warning" id="excluirCarregamentoCalcario">Sim</button>
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Não</button>
          </div>
        </div>
      </div>
    </div>
    
        <!-- Modal -->
     <div class="modal fade" tabindex="-1" role="dialog" id="ModalExcluiCarregamentoOleo" aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title center_title">EXCLUIR ÓLEO</h5>
              <span type="button" class="close" id="close_modal_excluir" onclick="$( this ).tooltip('hide');" onmouseover="$( this ).tooltip('show')" onclick="$( this ).tooltip('hide');" data-bs-dismiss="modal" data-bs-toggle="tooltip" data-placement="top" data-bs-original-title="Fechar">
                  <img src="./images/close.png" width="35px" />
              </span>
          </div>
          <div class="modal-body">
            <p>Deseja EXCLUIR o CARREGAMENTO nº <span id="id_exclui_carregamento_oleo"></span> ?</p>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-warning" id="excluirCarregamentoOleo">Sim</button>
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Não</button>
          </div>
        </div>
      </div>
    </div>
    
        <!-- Modal -->
     <div class="modal fade" tabindex="-1" role="dialog" id="ModalExcluiCarregamentoAcucar" aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title center_title">EXCLUIR AÇÚCAR</h5>
              <span type="button" class="close" id="close_modal_excluir" onclick="$( this ).tooltip('hide');" onmouseover="$( this ).tooltip('show')" onclick="$( this ).tooltip('hide');" data-bs-dismiss="modal" data-bs-toggle="tooltip" data-placement="top" data-bs-original-title="Fechar">
                  <img src="./images/close.png" width="35px" />
              </span>
          </div>
          <div class="modal-body">
            <p>Deseja EXCLUIR o CARREGAMENTO nº <span id="id_exclui_carregamento_acucar"></span> ?</p>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-warning" id="excluirCarregamentoAcucar">Sim</button>
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Não</button>
          </div>
        </div>
      </div>
    </div>
    
        <!-- Modal -->
     <div class="modal fade" tabindex="-1" role="dialog" id="ModalExcluiCarregamentoNucleo" aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title center_title">EXCLUIR NÚCLEO</h5>
              <span type="button" class="close" id="close_modal_excluir" onclick="$( this ).tooltip('hide');" onmouseover="$( this ).tooltip('show')" onclick="$( this ).tooltip('hide');" data-bs-dismiss="modal" data-bs-toggle="tooltip" data-placement="top" data-bs-original-title="Fechar">
                  <img src="./images/close.png" width="35px" />
              </span>
          </div>
          <div class="modal-body">
            <p>Deseja EXCLUIR o CARREGAMENTO nº <span id="id_exclui_carregamento_nucleo"></span> ?</p>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-warning" id="excluirCarregamentoNucleo">Sim</button>
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Não</button>
          </div>
        </div>
      </div>
    </div>
    
    
    
    <!-- Modal -->
     <div class="modal fade" tabindex="-1" role="dialog" id="ModalExcluiRacao" aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title center_title">EXCLUIR RAÇÃO CRIADA</h5>
              <span type="button" class="close" id="close_modal_excluir" onclick="$( this ).tooltip('hide');" onmouseover="$( this ).tooltip('show')" onclick="$( this ).tooltip('hide');" data-bs-dismiss="modal" data-bs-toggle="tooltip" data-placement="top" data-bs-original-title="Fechar">
                  <img src="./images/close.png" width="35px" />
              </span>
          </div>
          <div class="modal-body">
            <p>Deseja EXCLUIR a RAÇÃO CRIADA nº <span id="id_racao"></span> ?</p>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-warning" id="excluirRacaoCriada">Sim</button>
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Não</button>
          </div>
        </div>
      </div>
    </div>
    
    
    
    
    <!-- Modal -->
     <div class="modal fade" tabindex="-1" role="dialog" id="ModalExcluiCompraFiado" aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title center_title">EXCLUIR COMPRA FIADO</h5>
              <span type="button" class="close" id="close_modal_fiado" onclick="$( this ).tooltip('hide');" onmouseover="$( this ).tooltip('show')" onclick="$( this ).tooltip('hide');" data-bs-dismiss="modal" data-bs-toggle="tooltip" data-placement="top" data-bs-original-title="Fechar">
                  <img src="./images/close.png" width="35px" />
              </span>
          </div>
          <div class="modal-body">
            <p>Deseja EXCLUIR a Venda FIADO nº <span id="id_exclui_fiado"></span> ?</p>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-warning" id="excluirCompraFiado">Sim</button>
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Não</button>
          </div>
        </div>
      </div>
    </div>
    
    
    <nav class="navbar navbar-expand-lg fixed-top topo" aria-label="Main navigation">
      <div class="container-fluid">
        <a class="navbar-brand" href="index.php"><img src="./images/logo_brabopv.png" class="img-fluid" alt="Marca BraboAçaí" width="210px"></a>
        <button class="navbar-toggler p-0 border-0" type="button" id="navbarSideCollapse" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
    
        <div class="navbar-collapse offcanvas-collapse" id="navbarsBacuri">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                      <svg class="bi flex-shrink-0" width="1.5em" height="1.5em"><use xlink:href="#people-circle"></use></svg>
                      <?= $_SESSION['usuario_brabopv']; ?>
                    </a>
                  
                  <ul class="dropdown-menu">
                    <li><a class="dropdown-item" id="meus_dados">Meus Dados</a></li>
                    <li><a class="dropdown-item" id="usuarios">Usuários</a></li>
                  </ul>
                  
                </li>
    
                <li class="nav-item">
                  <a class="nav-link" id="inicio">Início</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" id="clientes">Clientes</a>
                </li>
                
                <li class="nav-item dropdown" id="navbarsEstoque">
                    <a class="nav-link dropdown-toggle" id="#" data-bs-toggle="dropdown" aria-expanded="false">Estoque</a>
                  
                  <ul class="dropdown-menu">
                    <li><a class="dropdown-item" id="produtos">Produtos/Serviços</a></li>
                    <li><a class="dropdown-item" id="deposito">Depósito</a></li>
                    <!-- <li><a class="dropdown-item" id="armazem">Armazém</a></li> -->
                  </ul>
                  
                </li>
                
                <li class="nav-item">
                  <a class="nav-link" id="relatorios">Relatórios</a>
                </li>
                
                <li>
                    <a class="nav-link" id="sair_mobile" data-bs-toggle="modal" data-bs-target="#ModalSair" href="#">Sair</a>
                </li>
                
                <li class="nav-item" id="print" onclick="$( this ).tooltip('hide');" onmouseover="$( this ).tooltip('show')" onclick="$( this ).tooltip('hide');" data-bs-toggle="tooltip" data-placement="right" data-bs-original-title="Imprimir">
                    <button onclick="print();" class="print">
                        <img src="./images/print.png" height="27px">
                    </button>
                </li>
            </ul>
        
            
            <li class="nav-item">
                <form class="d-flex" id="form_pesquisar" name="pesquisar" role="search" id="form_search">
                    <input class="ui-autocomplete-input form-control me-2 encontre" type="search" placeholder="Pesquisar..." aria-label="Pesquisar" id="pesquisar" name="pesquisar" autocomplete="off">
                </form>
            </li>
    
    
            <li class="nav-item close_app" id="close_canto" onclick="$( this ).tooltip('hide');" onmouseover="$( this ).tooltip('show')" onclick="$( this ).tooltip('hide');" data-bs-toggle="tooltip" data-placement="bottom" data-bs-original-title="Sair">
                <a data-bs-toggle="modal" data-bs-target="#ModalSair"><img class="nav-item" class="close_canto" src="./images/close.png" width="35px" /></a>
            </li>
    
        </div>
      </div>
    </nav>
    
    <span class="alert alert-danger alert-dismissible center" id="error_cliente_top"></span>
    <span class="alert alert-success alert-dismissible center" id="success_cliente_top"></span>
                    
  <div class="container_inicio">
    <input id="autocomplete" name="autocomplete" placeholder="Nome do Cliente" class="ui-autocomplete-input autocomplete" required="required" type="text" autocomplete="off">
    
	<button type="button" id="add" onclick="$( this ).tooltip('hide');" onmouseover="$( this ).tooltip('show')" onclick="$( this ).tooltip('hide');" data-bs-toggle="tooltip" data-placement="bottom" data-bs-original-title="Novo Cliente" name="add" value="add">
	    <img class="add" width="40px" src="images/plus.png">
	</button>
	
	<div class="container_dados_cliente dados">
	    <p class="title_block"> DADOS DO CLIENTE </p>
        <div class="divTable">
            <div class="divTableBody">
                <div class="divTableRow">
                    <div class="divTableCell bg_tabela_top bg_tabela_top_id gray">#ID</div>
                    <div class="divTableCell bg_tabela_top">NOME</div>
                    <div class="divTableCell bg_tabela_top">TELEFONE</div>
                    <div class="divTableCell bg_tabela_top_edit">EDIT</div>
                </div>
                
                <div class="divTableRow">
                    <div class="divTableCell id_bd_cell"><span class="gray" id="id_bd"></span></div>
                    <div class="divTableCell nome_bd_cell"><span id="nome_bd"></span></div>
                    <div class="divTableCell telefone_bd_cell"><span id="telefone_bd"></span></div>
                    <div class="divTableCell edit_bd_cell">	    
                        <svg height="20px" width="20px" version="1.1" id="edit_btn" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 348.882 348.882" xml:space="preserve"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <g> <path d="M333.988,11.758l-0.42-0.383C325.538,4.04,315.129,0,304.258,0c-12.187,0-23.888,5.159-32.104,14.153L116.803,184.231 c-1.416,1.55-2.49,3.379-3.154,5.37l-18.267,54.762c-2.112,6.331-1.052,13.333,2.835,18.729c3.918,5.438,10.23,8.685,16.886,8.685 c0,0,0.001,0,0.001,0c2.879,0,5.693-0.592,8.362-1.76l52.89-23.138c1.923-0.841,3.648-2.076,5.063-3.626L336.771,73.176 C352.937,55.479,351.69,27.929,333.988,11.758z M130.381,234.247l10.719-32.134l0.904-0.99l20.316,18.556l-0.904,0.99 L130.381,234.247z M314.621,52.943L182.553,197.53l-20.316-18.556L294.305,34.386c2.583-2.828,6.118-4.386,9.954-4.386 c3.365,0,6.588,1.252,9.082,3.53l0.419,0.383C319.244,38.922,319.63,47.459,314.621,52.943z"></path> <path d="M303.85,138.388c-8.284,0-15,6.716-15,15v127.347c0,21.034-17.113,38.147-38.147,38.147H68.904 c-21.035,0-38.147-17.113-38.147-38.147V100.413c0-21.034,17.113-38.147,38.147-38.147h131.587c8.284,0,15-6.716,15-15 s-6.716-15-15-15H68.904c-37.577,0-68.147,30.571-68.147,68.147v180.321c0,37.576,30.571,68.147,68.147,68.147h181.798 c37.576,0,68.147-30.571,68.147-68.147V153.388C318.85,145.104,312.134,138.388,303.85,138.388z"></path> </g> </g></svg>
                        <img class="ok" id="ok" src="./images/ok.png" width="25px" />
                    </div>
                </div>
            </div>
        </div>
	</div>
	
  </div>
  
  
  
  	<div class="container_pesquisa dados">
  	    
  	    <p> DADOS DA PESQUISA </p>
        <div class="divTable">
            <div class="divTableBody">
                <div class="divTableRow">
                    <div class="divTableCell bg_tabela_top">Pesquisa</div>
                    <div class="divTableCell bg_tabela_top">Descrição</div>
                    <div class="divTableCell bg_tabela_top">Link</div>
                </div>
                
                <div class="divTableRow">
                    <div class="divTableCell"><span id="termo_pesquisa"></span></div>
                    <div class="divTableCell"><span id="descricao_pesquisa"></span></div>
                    <div class="divTableCell"><span id="link_pesquisa"></span></div>
                </div>
            </div>
        </div>
    </div>
  
  
    
    <div class="container_clientes">
        <p class="title_block"> CLIENTES CADASTRADOS - <span id="total_clientes"></span></p>
        <div class="button_grafico_pdf_rel"><button type="button" onclick="gerarGrafico('chart_clientes')" class="btn btn-warning btn-sm">Gráfico</button><button type="button" onclick="window.open('pdf_rel_clientes.php')" class="btn btn-danger btn-sm margin-left">PDF</button></div>
        <div class="alert alert-danger alert-dismissible center" id="error_clientes"></div>
        <div class="alert alert-success alert-dismissible center" id="success_clientes"></div>
        
        <div class="divTable clientes_inserted">
        </div>
    </div>
    
    <div class="container_produtos">
        <p class="title_block"> PRODUTOS/SERVIÇOS </p>
        <div class="plus_add_produto center">
            <svg id="add_produto" onclick="$( this ).tooltip('hide');" onmouseover="$( this ).tooltip('show')" onclick="$( this ).tooltip('hide');" data-bs-original-title="Adicionar Produto/Serviço" width="2.2em" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 30" x="0px" y="0px"><path d="M12,22A10,10,0,1,0,2,12,10,10,0,0,0,12,22ZM8,11h3V8a1,1,0,0,1,2,0v3h3a1,1,0,0,1,0,2H13v3a1,1,0,0,1-2,0V13H8a1,1,0,0,1,0-2Z"></path></svg>
        </div>
        
        <div class="pop_produtos">
            <svg id="img_produtos" class="img_produtos" onclick="$( this ).tooltip('hide');" onmouseover="$( this ).tooltip('show')" onclick="$( this ).tooltip('hide');" data-bs-toggle="tooltip" data-placement="top" data-bs-original-title="Ver Produtos/Serviços" version="1.0" xmlns="http://www.w3.org/2000/svg" width="50px" viewBox="0 0 400 400" preserveAspectRatio="xMidYMid meet"><g stroke="none">
            	<path d="M368.712,219.925c-5.042-8.951-14.563-14.511-24.848-14.511c-4.858,0-9.682,1.27-13.948,3.672l-83.024,46.756
            		c-1.084,0.61-1.866,1.642-2.163,2.85c-1.448,5.911-4.857,14.164-12.865,19.911c-8.864,6.361-20.855,7.686-35.466,3.939
            		c-0.088-0.022-0.175-0.047-0.252-0.071L148.252,267.6c-2.896-0.899-4.52-3.987-3.621-6.882c0.72-2.316,2.83-3.872,5.251-3.872
            		c0.55,0,1.101,0.084,1.634,0.249l47.645,14.794c0.076,0.023,0.154,0.045,0.232,0.065c11.236,2.836,20.011,2.047,26.056-2.288
            		c7.637-5.48,8.982-15.113,9.141-16.528c0.006-0.045,0.011-0.09,0.014-0.136c0.003-0.023,0.004-0.036,0.005-0.039
            		c0.001-0.015,0.002-0.03,0.003-0.044c0.001-0.01,0.001-0.019,0.002-0.029c0.909-11.878-6.756-22.846-18.24-26.089l-0.211-0.064
            		c-0.35-0.114-35.596-11.626-58.053-18.034c-2.495-0.711-9.37-2.366-19.313-2.366c-13.906,0-34.651,3.295-54.549,19.025
            		L1.67,292.159c-1.889,1.527-2.224,4.278-0.758,6.215l44.712,59.06c0.725,0.956,1.801,1.584,2.99,1.744
            		c0.199,0.027,0.398,0.04,0.598,0.04c0.987,0,1.954-0.325,2.745-0.935l57.592-44.345c1.294-0.995,3.029-1.37,4.619-0.995
            		l93.02,21.982c6.898,1.63,14.353,0.578,20.523-2.9l130.16-73.304C371.555,251.012,376.418,233.61,368.712,219.925z"/>
            	<path d="M316.981,13.155h-170c-5.522,0-10,4.477-10,10v45.504c0,5.523,4.478,10,10,10h3.735v96.623c0,5.523,4.477,10,10,10h142.526
            		c5.523,0,10-4.477,10-10V78.658h3.738c5.522,0,10-4.477,10-10V23.155C326.981,17.632,322.503,13.155,316.981,13.155z
            		 M253.016,102.417h-42.072c-4.411,0-8-3.589-8-8c0-4.411,3.589-8,8-8h42.072c4.411,0,8,3.589,8,8
            		C261.016,98.828,257.427,102.417,253.016,102.417z M306.981,58.658h-3.738H160.716h-3.735V33.155h150V58.658z"/>
            </g>
        </div>
        
    </div>
    
    <div class="container_deposito">
        <p class="title_block"> DEPÓSITO </p>
        <div class="center">
            <img width="120px" id="caminhao" src="./images/caminhao.png" onclick="$( this ).tooltip('hide');" onmouseover="$( this ).tooltip('show')" onclick="$( this ).tooltip('hide');" data-bs-original-title="Carregar Depósito">
        </div>
        
            <div class="pop_deposito">
                <svg id="img_deposito" class="img_deposito" onclick="$( img_deposito ).tooltip('hide');" onmouseover="$( img_deposito ).tooltip('show')" onclick="$( img_deposito ).tooltip('hide');" data-bs-toggle="tooltip" data-placement="top" data-bs-original-title="Ver Depósito" version="1.0" xmlns="http://www.w3.org/2000/svg" width="40pt" viewBox="0 0 165.000000 148.000000"
                 preserveAspectRatio="xMidYMid meet"><g transform="translate(0.000000,148.000000) scale(0.100000,-0.100000)" stroke="none">
                <path d="M765 1390 c-22 -10 -168 -70 -325 -135 -157 -64 -309 -128 -338 -141 l-53 -23 3 -53 c3 -46 6 -53 26 -56 l22 -3 0 -270 0 -269 25 0 25 0 0 230 0
                230 675 0 675 0 0 -375 0 -375 -30 0 -30 0 -2 178 -3 177 -324 3 c-253 2 -326 -1 -333 -10 -13 -22 -10 -372 4 -386 9 -9 108 -12 384 -12 330 0 373 2 378 16
                3 9 6 206 6 439 l0 424 23 3 c19 3 22 10 25 56 l3 53 -53 23 c-29 13 -181 77 -338 141 -157 64 -305 126 -329 136 -52 23 -64 23 -116 -1z m422 -178 c350
                -145 396 -170 349 -188 -9 -4 -164 56 -363 141 l-347 146 -348 -146 c-198 -84 -355 -145 -364 -141 -47 18 -1 43 346 187 195 81 358 148 362 148 3 1 167 -66
                365 -147z m-362 -212 l25 0 0 125 0 125 25 -12 c24 -11 24 -15 27 -122 3 -107 4 -111 26 -114 22 -3 22 -1 22 97 0 56 2 101 4 101 3 0 16 -4 30 -10 25 -9 26
                -12 26 -100 0 -88 1 -91 22 -88 20 3 21 8 19 70 -3 81 1 91 34 76 23 -10 25 -17 25 -80 0 -66 1 -68 25 -68 24 0 25 3 25 55 0 55 4 61 34 49 12 -4 16 -20
                16 -55 0 -46 2 -49 25 -49 22 0 25 4 25 35 0 39 -1 39 34 25 19 -7 26 -17 26 -35 0 -28 25 -34 44 -11 9 12 21 9 74 -15 34 -15 62 -33 62 -39 0 -7 -212 -10
                -675 -10 -463 0 -675 3 -675 10 0 6 28 24 63 39 52 24 64 27 73 15 19 -23 44 -17 44 11 0 18 7 28 26 35 35 14 34 14 34 -25 0 -31 3 -35 25 -35 23 0 25 3
                25 49 0 35 4 51 16 55 30 12 34 6 34 -49 0 -52 1 -55 25 -55 24 0 25 2 25 68 0 63 2 70 25 80 33 15 37 5 34 -76 -2 -62 -1 -67 19 -70 21 -3 22 0 22 88 0
                88 1 91 26 100 14 6 27 10 30 10 2 0 4 -45 4 -101 0 -98 0 -100 23 -97 21 3 22 7 25 114 2 104 4 112 25 121 22 10 22 10 25 -113 l3 -124 24 0z m55 -565
                c0 -20 5 -25 25 -25 20 0 25 5 25 25 0 20 5 25 25 25 24 0 25 -2 25 -65 l0 -65 -80 0 -80 0 0 65 0 65 30 0 c25 0 30 -4 30 -25z m208 0 c-4 -21 -1 -25 18
                -25 19 0 24 5 24 25 0 21 5 25 30 25 l30 0 0 -65 0 -65 -80 0 -80 0 0 65 0 65 31 0 c28 0 31 -3 27 -25z m202 0 c0 -20 5 -25 25 -25 20 0 25 5 25 25 0 20 5
                25 25 25 24 0 25 -2 25 -65 l0 -65 -75 0 -75 0 0 65 c0 63 1 65 25 65 20 0 25 -5 25 -25z m-410 -180 c0 -20 5 -25 25 -25 20 0 25 5 25 25 0 20 5 25 25 25
                24 0 25 -2 25 -65 l0 -65 -80 0 -80 0 0 65 0 65 30 0 c25 0 30 -4 30 -25z m208 -2 c5 -33 42 -31 42 2 0 21 5 25 30 25 l30 0 0 -65 0 -65 -80 0 -80 0 0
                66 0 65 28 -3 c19 -2 28 -9 30 -25z m202 2 c0 -20 5 -25 25 -25 20 0 25 5 25 25 0 20 5 25 25 25 24 0 25 -2 25 -65 l0 -65 -75 0 -75 0 0 65 c0 63 1 65 25
                65 20 0 25 -5 25 -25z"/><path d="M242 838 c-8 -8 -12 -57 -12 -155 l0 -143 25 0 24 0 3 128 3 127 233 3 232 2 0 -105 0 -105 25 0 25 0 0 118 c0 78 -4 122 -12 130 -17 17 -529 17
                -546 0z"/><path d="M862 838 c-8 -8 -12 -54 -12 -140 l0 -128 25 0 c20 0 25 5 25 25 l0 25 233 -2 232 -3 3 -22 c3 -17 10 -23 28 -23 l24 0 0 128 c0 86 -4 132 -12
                140 -17 17 -529 17 -546 0z m506 -105 l3 -63 -236 0 -235 0 0 65 0 65 233 -2 232 -3 3 -62z"/><path d="M952 718 c2 -15 11 -24 26 -26 18 -3 22 1 22 22 0 21 -5 26 -26 26
                -21 0 -25 -4 -22 -22z"/><path d="M1060 715 l0 -25 125 0 125 0 0 25 0 25 -125 0 -125 0 0 -25z"/><path d="M340 714 c0 -21 4 -25 23 -22 14 2 23 11 25 26 3 18 -1 22 -22 22
                -21 0 -26 -5 -26 -26z"/><path d="M440 715 l0 -26 128 3 c123 3 127 4 130 26 3 22 3 22 -127 22 l-131 0 0 -25z"/><path d="M395 578 c-2 -7 -6 -31 -7 -53 l-3 -40 -73 -3 -72 -3 -25 -49 c-20
                -39 -31 -50 -50 -50 -17 0 -36 -16 -70 -60 l-46 -60 3 -77 3 -78 47 -3 c26 -2 60 -9 75 -17 23 -12 31 -12 61 1 45 18 101 18 140 -2 28 -14 35 -14 64 0 23
                11 71 16 153 18 l120 3 0 240 0 240 -158 3 c-121 2 -158 0 -162 -10z m73 -196 c2 -131 0 -152 -13 -152 -13 0 -15 23 -15 156 0 120 3 155 13 152 9 -4 13 -46
                15 -156z m102 133 c0 -20 5 -25 25 -25 20 0 25 5 25 25 0 20 5 25 25 25 24 0 25 -2 25 -65 l0 -65 -80 0 -80 0 0 58 c0 65 3 72 37 72 18 0 23 -5 23 -25z
                m-185 -145 l0 -65 -41 -3 c-33 -2 -48 2 -73 23 -36 31 -38 39 -11 83 19 31 23 33 73 30 l52 -3 0 -65z m185 -35 c0 -20 5 -25 25 -25 20 0 25 5 25 25 0 20 5
                25 25 25 24 0 25 -2 25 -65 l0 -65 -80 0 -80 0 0 65 0 65 30 0 c25 0 30 -4 30 -25z m-340 -40 c32 -33 38 -35 97 -35 71 0 83 -16 38 -52 -14 -11 -25 -28 -25
                -39 0 -14 -7 -19 -30 -19 -22 0 -30 5 -30 18 0 22 -25 47 -56 56 -33 10 -75 -11 -87 -44 -18 -46 -37 -38 -37 16 0 35 7 56 32 90 17 24 39 44 48 44 9 0 31
                -16 50 -35z m-2 -141 c2 -12 -4 -24 -12 -27 -19 -7 -40 18 -32 39 8 22 40 13 44 -12z m196 20 c9 -3 16 -12 16 -18 0 -18 -21 -35 -36 -29 -15 5 -19 35 -7
                46 8 8 8 8 27 1z m246 -9 c0 -12 -17 -15 -90 -15 -73 0 -90 3 -90 15 0 12 17 15 90 15 73 0 90 -3 90 -15z"/></g>
                </svg>
        </div>
    </div>
    
    <div class="container_armazem">
        <p class="title_block"> ARMAZÉM </p>
        <div class="img_armazem">
            <div>
                <img id="img_milho" class="sacos" src="./images/saca_milho.png" onmouseover="$( this ).tooltip('show')" onclick="$( this ).tooltip('hide');" data-bs-original-title="Carregar">
                <p id="milho_value"></p>
            </div>
            <div>
                <img id="img_soja" class="sacos" src="./images/soja.png" onmouseover="$( this ).tooltip('show')" onclick="$( this ).tooltip('hide');" data-bs-original-title="Carregar">
                <p id="soja_value"></p>
            </div>
            <div>
                <img id="img_trigo" class="sacos" src="./images/trigo.png" onmouseover="$( this ).tooltip('show')" onclick="$( this ).tooltip('hide');" data-bs-original-title="Carregar">
                <p id="trigo_value"></p>
            </div>
            <div>
                <img id="img_calcario" class="sacos" src="./images/calcario.png" onmouseover="$( this ).tooltip('show')" onclick="$( this ).tooltip('hide');" data-bs-original-title="Carregar">
                <p id="calcario_value"></p>
            </div>
            <div>
                <img id="img_oleo" class="sacos" src="./images/oleo.png" onmouseover="$( this ).tooltip('show')" onclick="$( this ).tooltip('hide');" data-bs-original-title="Carregar">
                <p id="oleo_value"></p>
            </div>
            <div>
                <img id="img_acucar" class="sacos" src="./images/acucar.png" onmouseover="$( this ).tooltip('show')" onclick="$( this ).tooltip('hide');" data-bs-original-title="Carregar">
                <p id="acucar_value"></p>
            </div>
            <div>
                <img id="img_nucleo" class="sacos" class="sacos" src="./images/nucleo.png" onmouseover="$( this ).tooltip('show')" onclick="$( this ).tooltip('hide');" data-bs-original-title="Carregar">
                <p id="nucleo_value"></p>
            </div>
        </div>
        
        <p class="center_btn title_block">PRODUZIR RAÇÃO</p>        
        <div class="center_btn">
            <div class="divTabela container_racao center_btn">
                
                <div class="divTabela_produzir_racao center">
                    <div class="divTableHeading_acesso">
                        <div class="divTableRow">
                            <div class="divTableHead center">TIPO</div>
                            <div class="divTableHead center">QTE</div>
                        </div>
                    </div>
                    
                    <div class="divTableRow center">
                        <div class="divTableCell">   
                            <div class="select_add_produto_deposito_tipo center">
                                <select class="form-select form-select-lg select_racao" onChange="populaRacao(this.value)" id="select_racao">
                                    <option selected hidden value="">Selecione</option>
                                    <option value="racao_inicial">Ração INICIAL</option>
                                    <option value="racao_recria">Ração RECRIA</option>
                                    <option value="racao_postura">Ração POSTURA</option>
                                    <option value="racao_porco">Ração PORCO</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="divTableCell">
                            <input type="number" inputmode="numeric" id="add_qte_racao" name="add_qte_racao" data-mask="##0.000" data-mask-reverse="true" class="simple-field-data-mask-reverse add_form_qte_deposito center">
                        </div>
                
                    </div>
                </div>
                
                <div class="alert alert-danger alert-dismissible center" id="error_racao"></div>
                <div class="alert alert-success alert-dismissible center" id="success_racao"></div>
    
                
                <div class="center_btn_produz_racao">
                    <button type="button" id="btn_add_racao" onclick="produz_Racao()" class="btn btn-primary">Enviar</button>
                </div>
                
                <div class="composicao_racao center_btn"></div>
                <div class="div_racao_criada"></div>
                
                <svg id="lista_armazem" class="img_deposito" onclick="$( this ).tooltip('hide');" onmouseover="$( this ).tooltip('show')" onclick="$( this ).tooltip('hide');" data-bs-toggle="tooltip" data-placement="top" data-bs-original-title="Ver Armazém" version="1.0" xmlns="http://www.w3.org/2000/svg" width="40pt" viewBox="0 0 196.000000 197.000000" preserveAspectRatio="xMidYMid meet">
                <g
                inkscape:label="Camada 1"
                inkscape:groupmode="layer"
                id="layer1"
                transform="translate(-22.55453,-68.550581)">
                <path
                d="m 32.923714,232.33538 c -0.263304,-0.0401 -0.670744,-0.30106 -0.905423,-0.57996 -0.426642,-0.50703 -0.4267,-0.5077 -0.53439,-6.2066 -0.05924,-3.13473 -0.267219,-26.15395 -0.462184,-51.15383 -0.208777,-26.77095 -0.422165,-45.63233 -0.519146,-45.8874 -0.339135,-0.892 -0.738348,-0.99787 -3.762714,-0.99787 -3.05119,0 -3.594988,-0.13206 -3.974598,-0.96521 -0.15529,-0.34082 -0.210729,-3.03724 -0.210729,-10.24945 0,-10.52944 -0.0046,-10.4723 0.921214,-11.32516 0.240631,-0.22166 18.92383,-8.507136 41.51822,-18.412173 40.738596,-17.859182 41.090256,-18.009142 42.227236,-18.007129 1.13382,0.002 1.60183,0.201662 42.23723,18.018554 22.59989,9.909088 41.28309,18.193648 41.51822,18.410148 0.91441,0.84191 0.91122,0.80224 0.91122,11.31576 0,7.21221 -0.0554,9.90863 -0.21073,10.24945 -0.39423,0.86524 -0.87531,0.96521 -4.64478,0.96521 h -3.46191 l -0.5156,0.5156 -0.51559,0.5156 v 51.1751 c 0,46.10839 -0.0274,51.22801 -0.2763,51.70941 -0.57952,1.12067 5.56223,1.03821 -75.16839,1.00925 -40.530666,-0.0145 -73.907553,-0.0592 -74.170856,-0.0993 z m 16.08915,-46.97577 c 0,-43.33945 -0.08908,-40.14707 1.134515,-40.65832 0.93537,-0.39082 113.212271,-0.39082 114.147641,0 1.2236,0.51125 1.13451,-2.68206 1.13451,40.66723 v 39.17291 l 4.22877,-0.053 c 4.13116,-0.0518 4.23803,-0.0623 4.63021,-0.45477 l 0.40144,-0.40177 0.0882,-51.67216 0.0882,-51.67216 0.40119,-0.40176 c 0.38499,-0.38555 0.54884,-0.40549 4.05695,-0.49371 3.88825,-0.0978 4.23232,-0.17306 4.61334,-1.00929 0.11419,-0.25062 0.18894,-1.80927 0.18894,-3.93982 0,-3.77214 -0.0968,-4.31212 -0.90331,-5.03801 -0.31124,-0.28014 -71.36564,-31.529673 -74.72302,-32.862988 -1.49566,-0.59397 0.0853,-1.245771 -39.728744,16.379419 -20.419627,9.039519 -37.314201,16.610659 -37.543496,16.824749 -0.85659,0.79981 -0.912548,1.10508 -0.912548,4.97821 0,3.67737 0.06991,4.14547 0.69027,4.62177 0.189047,0.14514 1.138483,0.21992 2.925702,0.23044 3.129409,0.0184 3.759516,0.1777 4.169157,1.05399 0.262274,0.56104 0.323147,5.2436 0.667276,51.32916 0.239877,32.12428 0.443538,50.95342 0.555642,51.37098 0.301065,1.12142 0.558546,1.17784 5.411745,1.18585 l 4.27743,0.007 z m 0.664241,-50.6033 -0.576046,-0.51452 -0.05064,-6.31231 c -0.0364,-4.53714 0.0076,-6.45301 0.156601,-6.81264 0.439379,-1.06075 -0.119875,-1.01545 12.53526,-1.01545 h 11.592583 l 0.494906,0.42553 0.494905,0.42554 0.05057,6.40149 c 0.03644,4.61297 -0.0075,6.54158 -0.157137,6.90292 -0.429422,1.03672 -0.147105,1.01396 -12.581886,1.01396 h -11.38306 z m 30.630712,0.31264 c -0.201769,-0.0979 -0.499426,-0.40244 -0.661458,-0.67674 -0.260165,-0.44042 -0.294605,-1.22342 -0.294605,-6.69798 0,-6.59675 0.04367,-6.96782 0.872174,-7.41122 0.222787,-0.11924 4.285654,-0.18162 11.827826,-0.18162 7.542173,0 11.605036,0.0624 11.827826,0.18162 0.8299,0.44415 0.87217,0.80767 0.87217,7.50017 v 6.28821 l -0.59972,0.59972 -0.59972,0.59972 -11.43882,-0.0119 c -7.310412,-0.008 -11.571221,-0.0762 -11.805673,-0.18995 z m 30.245023,-0.0626 c -0.84432,-0.45888 -0.87886,-0.77935 -0.82457,-7.65236 l 0.0506,-6.40149 0.4949,-0.42554 0.49491,-0.42553 h 11.63985 11.63985 l 0.42126,0.42126 c 0.2317,0.2317 0.47029,0.68811 0.5302,1.01424 0.0599,0.32613 0.085,3.31816 0.0558,6.64895 l -0.0531,6.05597 -0.57605,0.51451 -0.57604,0.51451 -11.4184,-0.007 c -9.51838,-0.006 -11.49506,-0.0487 -11.87912,-0.25746 z m 30.30641,-0.017 c -0.27125,-0.14708 -0.56891,-0.46657 -0.66145,-0.70998 -0.0954,-0.25105 -0.16827,-3.19133 -0.16827,-6.79465 v -6.35208 l 0.5156,-0.5156 0.5156,-0.5156 h 11.66325 11.66326 l 0.42126,0.42126 c 0.2317,0.2317 0.47077,0.68811 0.53127,1.01424 0.0605,0.32613 0.0856,3.31817 0.0558,6.64897 l -0.0542,6.05599 -0.57605,0.51449 -0.57604,0.51449 -11.4184,-0.007 c -9.85968,-0.006 -11.48573,-0.0436 -11.9116,-0.27447 z m -57.62694,83.00226 c 0,-6.94533 -0.059,-7.49141 -0.855416,-7.91764 -0.245586,-0.13143 -4.276795,-0.19059 -12.988276,-0.19059 -13.378412,0 -13.433403,0.003 -13.739795,0.80166 -0.06026,0.15704 -0.10957,3.33498 -0.10957,7.06208 v 6.77654 H 69.385781 83.23231 Z m 32.77017,-0.36253 -0.05,-6.89459 -0.49491,-0.42555 -0.4949,-0.42556 H 102.17071 89.378784 l -0.515598,0.5156 -0.515598,0.5156 v 6.80454 6.80454 h 13.852462 13.85245 z m 32.8465,0.09 v -6.80454 l -0.5156,-0.5156 -0.5156,-0.5156 h -12.81533 -12.81533 l -0.5156,0.5156 -0.5156,0.5156 v 6.80454 6.80454 h 13.84653 13.84653 z M 82.04735,204.5308 c 1.126012,-0.47068 1.092895,-0.26221 1.136418,-7.15394 0.04315,-6.83251 0.004,-7.14804 -0.940572,-7.57841 -0.313621,-0.1429 -4.026048,-0.19984 -13.02857,-0.19984 H 56.624654 l -0.542701,0.45665 -0.5427,0.45666 v 6.5223 c 0,4.32826 0.06401,6.6419 0.190278,6.87784 0.448113,0.83731 0.518732,0.84174 13.529624,0.84909 9.850485,0.006 12.330679,-0.0391 12.788195,-0.23035 z m 32.914,0.0417 c 1.05312,-0.36712 1.07929,-0.54633 1.07929,-7.38921 0,-6.98252 -0.0137,-7.06793 -1.19165,-7.41043 -0.45646,-0.13272 -4.51935,-0.17567 -13.15527,-0.13906 l -12.494842,0.053 -0.425645,0.4949 -0.425645,0.49491 v 6.43995 c 0,4.26936 0.06413,6.55979 0.190277,6.79549 0.448262,0.83759 0.514702,0.84174 13.585835,0.84909 8.54694,0.005 12.44719,-0.0525 12.83765,-0.18861 z m -32.306252,-20.66655 0.489017,-0.48915 v -6.51836 -6.51836 l -0.489078,-0.48902 -0.489078,-0.48902 H 69.278306 56.390653 l -0.4257,0.49491 -0.4257,0.4949 v 6.47731 c 0,6.98735 0.0091,7.05893 0.944915,7.44103 0.207901,0.0849 6.071382,0.13871 13.029957,0.11962 l 12.651955,-0.0347 z"
                id="path1" /></g></svg>
    
            </div>
        </div>
        
        
        
        
        
        

    </div>
    

    
    <div class="container_relatorios">
        <p class="title_block"> RELATÓRIO<span id="tipo_relatorio">S</span></p>
        <img src="./images/lucro.png" class="img_relatorios" id="rel_lucro" onmouseover="$( this ).tooltip('show')" onclick="$( this ).tooltip('hide');" data-bs-toggle="tooltip" data-bs-original-title="Lucro">
        <img src="./images/vendas.png" class="img_relatorios" id="rel_vendas" onmouseover="$( this ).tooltip('show')" onclick="$( this ).tooltip('hide');" data-bs-toggle="tooltip" data-bs-original-title="Vendas">
        <img src="./images/fiado.png" class="img_relatorios" id="rel_fiado" onmouseover="$( this ).tooltip('show')" onclick="$( this ).tooltip('hide');" data-bs-toggle="tooltip" data-bs-original-title="Fiado">
        <img src="./images/clientes_alterados.png" class="img_relatorios" id="rel_clientes_alterados" onmouseover="$( this ).tooltip('show')" onclick="$( this ).tooltip('hide');" data-bs-toggle="tooltip" data-bs-original-title="Clientes Alterados">

        <svg id="rel_img_deposito" class="rel_img_deposito img_relatorios" onmouseenter="$( this ).tooltip('show')" onclick="$( this ).tooltip('hide');" onmouseout="$( this ).tooltip('hide')" data-bs-toggle="tooltip" data-placement="top" data-bs-original-title="Depósito" version="1.0" xmlns="http://www.w3.org/2000/svg" width="50pt" viewBox="0 0 165.000000 148.000000"
         preserveAspectRatio="xMidYMid meet"><g transform="translate(0.000000,148.000000) scale(0.100000,-0.100000)" stroke="none">
        <path d="M765 1390 c-22 -10 -168 -70 -325 -135 -157 -64 -309 -128 -338 -141 l-53 -23 3 -53 c3 -46 6 -53 26 -56 l22 -3 0 -270 0 -269 25 0 25 0 0 230 0
        230 675 0 675 0 0 -375 0 -375 -30 0 -30 0 -2 178 -3 177 -324 3 c-253 2 -326 -1 -333 -10 -13 -22 -10 -372 4 -386 9 -9 108 -12 384 -12 330 0 373 2 378 16
        3 9 6 206 6 439 l0 424 23 3 c19 3 22 10 25 56 l3 53 -53 23 c-29 13 -181 77 -338 141 -157 64 -305 126 -329 136 -52 23 -64 23 -116 -1z m422 -178 c350
        -145 396 -170 349 -188 -9 -4 -164 56 -363 141 l-347 146 -348 -146 c-198 -84 -355 -145 -364 -141 -47 18 -1 43 346 187 195 81 358 148 362 148 3 1 167 -66
        365 -147z m-362 -212 l25 0 0 125 0 125 25 -12 c24 -11 24 -15 27 -122 3 -107 4 -111 26 -114 22 -3 22 -1 22 97 0 56 2 101 4 101 3 0 16 -4 30 -10 25 -9 26
        -12 26 -100 0 -88 1 -91 22 -88 20 3 21 8 19 70 -3 81 1 91 34 76 23 -10 25 -17 25 -80 0 -66 1 -68 25 -68 24 0 25 3 25 55 0 55 4 61 34 49 12 -4 16 -20
        16 -55 0 -46 2 -49 25 -49 22 0 25 4 25 35 0 39 -1 39 34 25 19 -7 26 -17 26 -35 0 -28 25 -34 44 -11 9 12 21 9 74 -15 34 -15 62 -33 62 -39 0 -7 -212 -10
        -675 -10 -463 0 -675 3 -675 10 0 6 28 24 63 39 52 24 64 27 73 15 19 -23 44 -17 44 11 0 18 7 28 26 35 35 14 34 14 34 -25 0 -31 3 -35 25 -35 23 0 25 3
        25 49 0 35 4 51 16 55 30 12 34 6 34 -49 0 -52 1 -55 25 -55 24 0 25 2 25 68 0 63 2 70 25 80 33 15 37 5 34 -76 -2 -62 -1 -67 19 -70 21 -3 22 0 22 88 0
        88 1 91 26 100 14 6 27 10 30 10 2 0 4 -45 4 -101 0 -98 0 -100 23 -97 21 3 22 7 25 114 2 104 4 112 25 121 22 10 22 10 25 -113 l3 -124 24 0z m55 -565
        c0 -20 5 -25 25 -25 20 0 25 5 25 25 0 20 5 25 25 25 24 0 25 -2 25 -65 l0 -65 -80 0 -80 0 0 65 0 65 30 0 c25 0 30 -4 30 -25z m208 0 c-4 -21 -1 -25 18
        -25 19 0 24 5 24 25 0 21 5 25 30 25 l30 0 0 -65 0 -65 -80 0 -80 0 0 65 0 65 31 0 c28 0 31 -3 27 -25z m202 0 c0 -20 5 -25 25 -25 20 0 25 5 25 25 0 20 5
        25 25 25 24 0 25 -2 25 -65 l0 -65 -75 0 -75 0 0 65 c0 63 1 65 25 65 20 0 25 -5 25 -25z m-410 -180 c0 -20 5 -25 25 -25 20 0 25 5 25 25 0 20 5 25 25 25
        24 0 25 -2 25 -65 l0 -65 -80 0 -80 0 0 65 0 65 30 0 c25 0 30 -4 30 -25z m208 -2 c5 -33 42 -31 42 2 0 21 5 25 30 25 l30 0 0 -65 0 -65 -80 0 -80 0 0
        66 0 65 28 -3 c19 -2 28 -9 30 -25z m202 2 c0 -20 5 -25 25 -25 20 0 25 5 25 25 0 20 5 25 25 25 24 0 25 -2 25 -65 l0 -65 -75 0 -75 0 0 65 c0 63 1 65 25
        65 20 0 25 -5 25 -25z"/><path d="M242 838 c-8 -8 -12 -57 -12 -155 l0 -143 25 0 24 0 3 128 3 127 233 3 232 2 0 -105 0 -105 25 0 25 0 0 118 c0 78 -4 122 -12 130 -17 17 -529 17
        -546 0z"/><path d="M862 838 c-8 -8 -12 -54 -12 -140 l0 -128 25 0 c20 0 25 5 25 25 l0 25 233 -2 232 -3 3 -22 c3 -17 10 -23 28 -23 l24 0 0 128 c0 86 -4 132 -12
        140 -17 17 -529 17 -546 0z m506 -105 l3 -63 -236 0 -235 0 0 65 0 65 233 -2 232 -3 3 -62z"/><path d="M952 718 c2 -15 11 -24 26 -26 18 -3 22 1 22 22 0 21 -5 26 -26 26
        -21 0 -25 -4 -22 -22z"/><path d="M1060 715 l0 -25 125 0 125 0 0 25 0 25 -125 0 -125 0 0 -25z"/><path d="M340 714 c0 -21 4 -25 23 -22 14 2 23 11 25 26 3 18 -1 22 -22 22
        -21 0 -26 -5 -26 -26z"/><path d="M440 715 l0 -26 128 3 c123 3 127 4 130 26 3 22 3 22 -127 22 l-131 0 0 -25z"/><path d="M395 578 c-2 -7 -6 -31 -7 -53 l-3 -40 -73 -3 -72 -3 -25 -49 c-20
        -39 -31 -50 -50 -50 -17 0 -36 -16 -70 -60 l-46 -60 3 -77 3 -78 47 -3 c26 -2 60 -9 75 -17 23 -12 31 -12 61 1 45 18 101 18 140 -2 28 -14 35 -14 64 0 23
        11 71 16 153 18 l120 3 0 240 0 240 -158 3 c-121 2 -158 0 -162 -10z m73 -196 c2 -131 0 -152 -13 -152 -13 0 -15 23 -15 156 0 120 3 155 13 152 9 -4 13 -46
        15 -156z m102 133 c0 -20 5 -25 25 -25 20 0 25 5 25 25 0 20 5 25 25 25 24 0 25 -2 25 -65 l0 -65 -80 0 -80 0 0 58 c0 65 3 72 37 72 18 0 23 -5 23 -25z
        m-185 -145 l0 -65 -41 -3 c-33 -2 -48 2 -73 23 -36 31 -38 39 -11 83 19 31 23 33 73 30 l52 -3 0 -65z m185 -35 c0 -20 5 -25 25 -25 20 0 25 5 25 25 0 20 5
        25 25 25 24 0 25 -2 25 -65 l0 -65 -80 0 -80 0 0 65 0 65 30 0 c25 0 30 -4 30 -25z m-340 -40 c32 -33 38 -35 97 -35 71 0 83 -16 38 -52 -14 -11 -25 -28 -25
        -39 0 -14 -7 -19 -30 -19 -22 0 -30 5 -30 18 0 22 -25 47 -56 56 -33 10 -75 -11 -87 -44 -18 -46 -37 -38 -37 16 0 35 7 56 32 90 17 24 39 44 48 44 9 0 31
        -16 50 -35z m-2 -141 c2 -12 -4 -24 -12 -27 -19 -7 -40 18 -32 39 8 22 40 13 44 -12z m196 20 c9 -3 16 -12 16 -18 0 -18 -21 -35 -36 -29 -15 5 -19 35 -7
        46 8 8 8 8 27 1z m246 -9 c0 -12 -17 -15 -90 -15 -73 0 -90 3 -90 15 0 12 17 15 90 15 73 0 90 -3 90 -15z"/></g>
        <rect x="0" y="0" width="2000" fill="transparent" height="2000"/>
        </svg>
        
        <!--
        <img src="./images/rel_armazem.png" class="img_relatorios" id="rel_armazem" onmouseover="$( this ).tooltip('show')" onclick="$( this ).tooltip('hide');" data-bs-toggle="tooltip" data-bs-original-title="Armazém">
        <img src="./images/rel_racao_criada.png" class="img_relatorios" id="rel_racao_criada" onmouseover="$( this ).tooltip('show')" onclick="$( this ).tooltip('hide');" data-bs-toggle="tooltip" data-bs-original-title="Ração Criada">        
        -->
        
         <img src="./images/produtos.png" class="img_relatorios" id="rel_produtos" onmouseover="$( this ).tooltip('show')" onclick="$( this ).tooltip('hide');" data-bs-toggle="tooltip" data-bs-original-title="Produtos">
        <img src="./images/produtos_excluidos.png" class="img_relatorios" id="rel_produtos_excluidos" onmouseover="$( this ).tooltip('show')" onclick="$( this ).tooltip('hide');" data-bs-toggle="tooltip" data-bs-original-title="Produtos Excluídos">
        <img src="./images/vendas_excluidas.png" class="img_relatorios" id="rel_vendas_excluidas" onmouseover="$( this ).tooltip('show')" onclick="$( this ).tooltip('hide');" data-bs-toggle="tooltip" data-bs-original-title="Vendas Excluídas">
        <img src="./images/fiado_excluidas.png" class="img_relatorios" id="rel_fiado_excluidas" onmouseover="$( this ).tooltip('show')" onclick="$( this ).tooltip('hide');" data-bs-toggle="tooltip" data-bs-original-title="Fiado Excluídas">
        
        <svg id="rel_img_deposito_excluido" class="rel_img_deposito_excluido img_relatorios" onmouseenter="$( this ).tooltip('show')" onclick="$( this ).tooltip('hide');" onmouseout="$( this ).tooltip('hide')" data-bs-toggle="tooltip" data-placement="top" data-bs-original-title="Depósito Excluído" version="1.0" xmlns="http://www.w3.org/2000/svg" width="50pt" viewBox="0 0 165.000000 148.000000"
         preserveAspectRatio="xMidYMid meet"><g transform="translate(0.000000,148.000000) scale(0.100000,-0.100000)" stroke="none">
        <path d="M765 1390 c-22 -10 -168 -70 -325 -135 -157 -64 -309 -128 -338 -141 l-53 -23 3 -53 c3 -46 6 -53 26 -56 l22 -3 0 -270 0 -269 25 0 25 0 0 230 0
        230 675 0 675 0 0 -375 0 -375 -30 0 -30 0 -2 178 -3 177 -324 3 c-253 2 -326 -1 -333 -10 -13 -22 -10 -372 4 -386 9 -9 108 -12 384 -12 330 0 373 2 378 16
        3 9 6 206 6 439 l0 424 23 3 c19 3 22 10 25 56 l3 53 -53 23 c-29 13 -181 77 -338 141 -157 64 -305 126 -329 136 -52 23 -64 23 -116 -1z m422 -178 c350
        -145 396 -170 349 -188 -9 -4 -164 56 -363 141 l-347 146 -348 -146 c-198 -84 -355 -145 -364 -141 -47 18 -1 43 346 187 195 81 358 148 362 148 3 1 167 -66
        365 -147z m-362 -212 l25 0 0 125 0 125 25 -12 c24 -11 24 -15 27 -122 3 -107 4 -111 26 -114 22 -3 22 -1 22 97 0 56 2 101 4 101 3 0 16 -4 30 -10 25 -9 26
        -12 26 -100 0 -88 1 -91 22 -88 20 3 21 8 19 70 -3 81 1 91 34 76 23 -10 25 -17 25 -80 0 -66 1 -68 25 -68 24 0 25 3 25 55 0 55 4 61 34 49 12 -4 16 -20
        16 -55 0 -46 2 -49 25 -49 22 0 25 4 25 35 0 39 -1 39 34 25 19 -7 26 -17 26 -35 0 -28 25 -34 44 -11 9 12 21 9 74 -15 34 -15 62 -33 62 -39 0 -7 -212 -10
        -675 -10 -463 0 -675 3 -675 10 0 6 28 24 63 39 52 24 64 27 73 15 19 -23 44 -17 44 11 0 18 7 28 26 35 35 14 34 14 34 -25 0 -31 3 -35 25 -35 23 0 25 3
        25 49 0 35 4 51 16 55 30 12 34 6 34 -49 0 -52 1 -55 25 -55 24 0 25 2 25 68 0 63 2 70 25 80 33 15 37 5 34 -76 -2 -62 -1 -67 19 -70 21 -3 22 0 22 88 0
        88 1 91 26 100 14 6 27 10 30 10 2 0 4 -45 4 -101 0 -98 0 -100 23 -97 21 3 22 7 25 114 2 104 4 112 25 121 22 10 22 10 25 -113 l3 -124 24 0z m55 -565
        c0 -20 5 -25 25 -25 20 0 25 5 25 25 0 20 5 25 25 25 24 0 25 -2 25 -65 l0 -65 -80 0 -80 0 0 65 0 65 30 0 c25 0 30 -4 30 -25z m208 0 c-4 -21 -1 -25 18
        -25 19 0 24 5 24 25 0 21 5 25 30 25 l30 0 0 -65 0 -65 -80 0 -80 0 0 65 0 65 31 0 c28 0 31 -3 27 -25z m202 0 c0 -20 5 -25 25 -25 20 0 25 5 25 25 0 20 5
        25 25 25 24 0 25 -2 25 -65 l0 -65 -75 0 -75 0 0 65 c0 63 1 65 25 65 20 0 25 -5 25 -25z m-410 -180 c0 -20 5 -25 25 -25 20 0 25 5 25 25 0 20 5 25 25 25
        24 0 25 -2 25 -65 l0 -65 -80 0 -80 0 0 65 0 65 30 0 c25 0 30 -4 30 -25z m208 -2 c5 -33 42 -31 42 2 0 21 5 25 30 25 l30 0 0 -65 0 -65 -80 0 -80 0 0
        66 0 65 28 -3 c19 -2 28 -9 30 -25z m202 2 c0 -20 5 -25 25 -25 20 0 25 5 25 25 0 20 5 25 25 25 24 0 25 -2 25 -65 l0 -65 -75 0 -75 0 0 65 c0 63 1 65 25
        65 20 0 25 -5 25 -25z"/><path d="M242 838 c-8 -8 -12 -57 -12 -155 l0 -143 25 0 24 0 3 128 3 127 233 3 232 2 0 -105 0 -105 25 0 25 0 0 118 c0 78 -4 122 -12 130 -17 17 -529 17
        -546 0z"/><path d="M862 838 c-8 -8 -12 -54 -12 -140 l0 -128 25 0 c20 0 25 5 25 25 l0 25 233 -2 232 -3 3 -22 c3 -17 10 -23 28 -23 l24 0 0 128 c0 86 -4 132 -12
        140 -17 17 -529 17 -546 0z m506 -105 l3 -63 -236 0 -235 0 0 65 0 65 233 -2 232 -3 3 -62z"/><path d="M952 718 c2 -15 11 -24 26 -26 18 -3 22 1 22 22 0 21 -5 26 -26 26
        -21 0 -25 -4 -22 -22z"/><path d="M1060 715 l0 -25 125 0 125 0 0 25 0 25 -125 0 -125 0 0 -25z"/><path d="M340 714 c0 -21 4 -25 23 -22 14 2 23 11 25 26 3 18 -1 22 -22 22
        -21 0 -26 -5 -26 -26z"/><path d="M440 715 l0 -26 128 3 c123 3 127 4 130 26 3 22 3 22 -127 22 l-131 0 0 -25z"/><path d="M395 578 c-2 -7 -6 -31 -7 -53 l-3 -40 -73 -3 -72 -3 -25 -49 c-20
        -39 -31 -50 -50 -50 -17 0 -36 -16 -70 -60 l-46 -60 3 -77 3 -78 47 -3 c26 -2 60 -9 75 -17 23 -12 31 -12 61 1 45 18 101 18 140 -2 28 -14 35 -14 64 0 23
        11 71 16 153 18 l120 3 0 240 0 240 -158 3 c-121 2 -158 0 -162 -10z m73 -196 c2 -131 0 -152 -13 -152 -13 0 -15 23 -15 156 0 120 3 155 13 152 9 -4 13 -46
        15 -156z m102 133 c0 -20 5 -25 25 -25 20 0 25 5 25 25 0 20 5 25 25 25 24 0 25 -2 25 -65 l0 -65 -80 0 -80 0 0 58 c0 65 3 72 37 72 18 0 23 -5 23 -25z
        m-185 -145 l0 -65 -41 -3 c-33 -2 -48 2 -73 23 -36 31 -38 39 -11 83 19 31 23 33 73 30 l52 -3 0 -65z m185 -35 c0 -20 5 -25 25 -25 20 0 25 5 25 25 0 20 5
        25 25 25 24 0 25 -2 25 -65 l0 -65 -80 0 -80 0 0 65 0 65 30 0 c25 0 30 -4 30 -25z m-340 -40 c32 -33 38 -35 97 -35 71 0 83 -16 38 -52 -14 -11 -25 -28 -25
        -39 0 -14 -7 -19 -30 -19 -22 0 -30 5 -30 18 0 22 -25 47 -56 56 -33 10 -75 -11 -87 -44 -18 -46 -37 -38 -37 16 0 35 7 56 32 90 17 24 39 44 48 44 9 0 31
        -16 50 -35z m-2 -141 c2 -12 -4 -24 -12 -27 -19 -7 -40 18 -32 39 8 22 40 13 44 -12z m196 20 c9 -3 16 -12 16 -18 0 -18 -21 -35 -36 -29 -15 5 -19 35 -7
        46 8 8 8 8 27 1z m246 -9 c0 -12 -17 -15 -90 -15 -73 0 -90 3 -90 15 0 12 17 15 90 15 73 0 90 -3 90 -15z"/></g>
        <rect x="0" y="0" width="2000" fill="transparent" height="2000"/>
        </svg>
        
        <!--
        <img src="./images/rel_armazem_excluido.png" class="img_relatorios" id="rel_armazem_excluido" onmouseover="$( this ).tooltip('show')" onclick="$( this ).tooltip('hide');" data-bs-toggle="tooltip" data-bs-original-title="Armazém Excluido">
        <img src="./images/rel_racao_excluida.png" class="img_relatorios" id="rel_racao_excluida" onmouseover="$( this ).tooltip('show')" onclick="$( this ).tooltip('hide');" data-bs-toggle="tooltip" data-bs-original-title="Ração Excluida">
        -->
        
        
        <div class="center rel_dados_bd">
            <div class="alert alert-success alert-dismissible" id="rel_dados_bd"></div>
        </div>
    </div>
    
    <div class="container_meus_dados">

        <p class="title_block"> MEUS DADOS </p>
        <div class="center">
          	<div class="alert alert-danger alert-dismissible" id="error_dados"></div>
          	<div class="alert alert-warning alert-dismissible" id="warning_dados"></div>
            <div class="alert alert-success alert-dismissible" id="success_dados"></div>
        </div>
        
        <div class="divTable dados_inserted">
        </div>

    </div>
    
    <div class="container_usuarios">
        <p class="title_block"> USUÁRIOS CADASTRADOS - <span id="total_usuarios"></span></p></p>
        <div class="button_grafico_pdf_rel"><button type="button" onclick="gerarGrafico('chart_usuarios')" class="btn btn-warning btn-sm">Gráfico</button><button type="button" onclick="window.open('pdf_rel_usuarios.php')" class="btn btn-danger btn-sm margin-left">PDF</button></div>
        
        <div class="center">
          	<div class="alert alert-danger alert-dismissible" id="error_usuario"></div>
          	<div class="alert alert-warning alert-dismissible" id="warning_usuario"></div>
            <div class="alert alert-success alert-dismissible" id="success_usuario"></div>
        </div>
        
        <div class="divTable user_inserted">
        </div>
        
        <?
        if ($_SESSION['status_brabopv'] > 2) {
            echo '
            <div class="plus_add_user center" data-bs-toggle="modal" data-bs-target="#ModalAddUser" id="add_plus" onclick="$( this ).tooltip(\'hide\');" onmouseover="$( this ).tooltip(\'show\')" data-bs-original-title="Adicionar Usuário">
                <svg width="2em" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 30" x="0px" y="0px"><path d="M12,22A10,10,0,1,0,2,12,10,10,0,0,0,12,22ZM8,11h3V8a1,1,0,0,1,2,0v3h3a1,1,0,0,1,0,2H13v3a1,1,0,0,1-2,0V13H8a1,1,0,0,1,0-2Z"/><text x="0" y="39" font-size="5px" font-weight="bold" font-family="Helvetica, Arial-Unicode, Arial, Sans-serif"></text><text x="0" y="44" font-size="5px" font-weight="bold" font-family="Helvetica, Arial-Unicode, Arial, Sans-serif"></text></svg>
            </div>';
        }
        ?>
        
    </div>
    
    <div class="container_compra">
        <div class="center alert-message">
          	<div class="alert alert-danger alert-dismissible" id="error_cliente"></div>
          	<div class="alert alert-warning alert-dismissible" id="warning_cliente"></div>
            <div class="alert alert-success alert-dismissible" id="success_cliente"></div>
        </div>
        
        
        <div class="select_products">
            <div class="div_select_produtos"></div>
            
            <select class="form-select form-select-lg" onChange="populaTotal()" id="select_qte">
                <option selected hidden value="">Qte</option>
                <?php
                for ($n=1; $n <= 12; $n++) {
                    echo '
                    <option value="' . $n . '">' . $n . '</option>
                    ';
                }
                ?>
            </select>
                                                    
            <input type="number" id="total" readonly class="form-control-total" placeholder="TOTAL">
            
            <select disabled id="form_desconto" name="form_desconto" class="form-select form-select-lg form-select-desconto mb-3">
                <option selected hidden value="0">Desconto</option>
            </select>
            
            <button type="submit" class="btn_ok" name="ok_venda" value="ok_venda" id="ok_venda" class="ok_venda" onclick="$( ok_venda ).tooltip('hide');" onmouseover="$( ok_venda ).tooltip('show')" data-bs-toggle="tooltip" data-placement="top" data-bs-original-title="À Vista">
                <img width="35px" src="./images/ok.png">
            </button>
            
            <button type="submit" class="btn_fiado" name="ok_fiado" value="ok_fiado" id="ok_fiado" class="ok_fiado" onclick="$( ok_fiado ).tooltip('hide');" onmouseover="$( ok_fiado ).tooltip('show')" data-bs-toggle="tooltip" data-placement="top" data-bs-original-title="Fiado">
                <img width="35px" src="./images/btn_fiado.png">
            </button>
            
        </div>
        
        <div class="center compras_recentes">
          	<div class="alert alert-warning alert-dismissible" id="compras_recentes_fiado"></div>
            <div class="alert alert-success alert-dismissible" id="compras_recentes_avista"></div>
        </div>
        
        <div class="pop_deposito">
            <svg id="img_deposito_cliente" class="img_deposito" onmouseover="$( this ).tooltip('show')" onclick="$( this ).tooltip('hide');" data-bs-toggle="tooltip" data-placement="top" data-bs-original-title="Ver Depósito" version="1.0" xmlns="http://www.w3.org/2000/svg" width="40pt" viewBox="0 0 165.000000 148.000000"
             preserveAspectRatio="xMidYMid meet"><g transform="translate(0.000000,148.000000) scale(0.100000,-0.100000)" stroke="none">
            <path d="M765 1390 c-22 -10 -168 -70 -325 -135 -157 -64 -309 -128 -338 -141 l-53 -23 3 -53 c3 -46 6 -53 26 -56 l22 -3 0 -270 0 -269 25 0 25 0 0 230 0
            230 675 0 675 0 0 -375 0 -375 -30 0 -30 0 -2 178 -3 177 -324 3 c-253 2 -326 -1 -333 -10 -13 -22 -10 -372 4 -386 9 -9 108 -12 384 -12 330 0 373 2 378 16
            3 9 6 206 6 439 l0 424 23 3 c19 3 22 10 25 56 l3 53 -53 23 c-29 13 -181 77 -338 141 -157 64 -305 126 -329 136 -52 23 -64 23 -116 -1z m422 -178 c350
            -145 396 -170 349 -188 -9 -4 -164 56 -363 141 l-347 146 -348 -146 c-198 -84 -355 -145 -364 -141 -47 18 -1 43 346 187 195 81 358 148 362 148 3 1 167 -66
            365 -147z m-362 -212 l25 0 0 125 0 125 25 -12 c24 -11 24 -15 27 -122 3 -107 4 -111 26 -114 22 -3 22 -1 22 97 0 56 2 101 4 101 3 0 16 -4 30 -10 25 -9 26
            -12 26 -100 0 -88 1 -91 22 -88 20 3 21 8 19 70 -3 81 1 91 34 76 23 -10 25 -17 25 -80 0 -66 1 -68 25 -68 24 0 25 3 25 55 0 55 4 61 34 49 12 -4 16 -20
            16 -55 0 -46 2 -49 25 -49 22 0 25 4 25 35 0 39 -1 39 34 25 19 -7 26 -17 26 -35 0 -28 25 -34 44 -11 9 12 21 9 74 -15 34 -15 62 -33 62 -39 0 -7 -212 -10
            -675 -10 -463 0 -675 3 -675 10 0 6 28 24 63 39 52 24 64 27 73 15 19 -23 44 -17 44 11 0 18 7 28 26 35 35 14 34 14 34 -25 0 -31 3 -35 25 -35 23 0 25 3
            25 49 0 35 4 51 16 55 30 12 34 6 34 -49 0 -52 1 -55 25 -55 24 0 25 2 25 68 0 63 2 70 25 80 33 15 37 5 34 -76 -2 -62 -1 -67 19 -70 21 -3 22 0 22 88 0
            88 1 91 26 100 14 6 27 10 30 10 2 0 4 -45 4 -101 0 -98 0 -100 23 -97 21 3 22 7 25 114 2 104 4 112 25 121 22 10 22 10 25 -113 l3 -124 24 0z m55 -565
            c0 -20 5 -25 25 -25 20 0 25 5 25 25 0 20 5 25 25 25 24 0 25 -2 25 -65 l0 -65 -80 0 -80 0 0 65 0 65 30 0 c25 0 30 -4 30 -25z m208 0 c-4 -21 -1 -25 18
            -25 19 0 24 5 24 25 0 21 5 25 30 25 l30 0 0 -65 0 -65 -80 0 -80 0 0 65 0 65 31 0 c28 0 31 -3 27 -25z m202 0 c0 -20 5 -25 25 -25 20 0 25 5 25 25 0 20 5
            25 25 25 24 0 25 -2 25 -65 l0 -65 -75 0 -75 0 0 65 c0 63 1 65 25 65 20 0 25 -5 25 -25z m-410 -180 c0 -20 5 -25 25 -25 20 0 25 5 25 25 0 20 5 25 25 25
            24 0 25 -2 25 -65 l0 -65 -80 0 -80 0 0 65 0 65 30 0 c25 0 30 -4 30 -25z m208 -2 c5 -33 42 -31 42 2 0 21 5 25 30 25 l30 0 0 -65 0 -65 -80 0 -80 0 0
            66 0 65 28 -3 c19 -2 28 -9 30 -25z m202 2 c0 -20 5 -25 25 -25 20 0 25 5 25 25 0 20 5 25 25 25 24 0 25 -2 25 -65 l0 -65 -75 0 -75 0 0 65 c0 63 1 65 25
            65 20 0 25 -5 25 -25z"/><path d="M242 838 c-8 -8 -12 -57 -12 -155 l0 -143 25 0 24 0 3 128 3 127 233 3 232 2 0 -105 0 -105 25 0 25 0 0 118 c0 78 -4 122 -12 130 -17 17 -529 17
            -546 0z"/><path d="M862 838 c-8 -8 -12 -54 -12 -140 l0 -128 25 0 c20 0 25 5 25 25 l0 25 233 -2 232 -3 3 -22 c3 -17 10 -23 28 -23 l24 0 0 128 c0 86 -4 132 -12
            140 -17 17 -529 17 -546 0z m506 -105 l3 -63 -236 0 -235 0 0 65 0 65 233 -2 232 -3 3 -62z"/><path d="M952 718 c2 -15 11 -24 26 -26 18 -3 22 1 22 22 0 21 -5 26 -26 26
            -21 0 -25 -4 -22 -22z"/><path d="M1060 715 l0 -25 125 0 125 0 0 25 0 25 -125 0 -125 0 0 -25z"/><path d="M340 714 c0 -21 4 -25 23 -22 14 2 23 11 25 26 3 18 -1 22 -22 22
            -21 0 -26 -5 -26 -26z"/><path d="M440 715 l0 -26 128 3 c123 3 127 4 130 26 3 22 3 22 -127 22 l-131 0 0 -25z"/><path d="M395 578 c-2 -7 -6 -31 -7 -53 l-3 -40 -73 -3 -72 -3 -25 -49 c-20
            -39 -31 -50 -50 -50 -17 0 -36 -16 -70 -60 l-46 -60 3 -77 3 -78 47 -3 c26 -2 60 -9 75 -17 23 -12 31 -12 61 1 45 18 101 18 140 -2 28 -14 35 -14 64 0 23
            11 71 16 153 18 l120 3 0 240 0 240 -158 3 c-121 2 -158 0 -162 -10z m73 -196 c2 -131 0 -152 -13 -152 -13 0 -15 23 -15 156 0 120 3 155 13 152 9 -4 13 -46
            15 -156z m102 133 c0 -20 5 -25 25 -25 20 0 25 5 25 25 0 20 5 25 25 25 24 0 25 -2 25 -65 l0 -65 -80 0 -80 0 0 58 c0 65 3 72 37 72 18 0 23 -5 23 -25z
            m-185 -145 l0 -65 -41 -3 c-33 -2 -48 2 -73 23 -36 31 -38 39 -11 83 19 31 23 33 73 30 l52 -3 0 -65z m185 -35 c0 -20 5 -25 25 -25 20 0 25 5 25 25 0 20 5
            25 25 25 24 0 25 -2 25 -65 l0 -65 -80 0 -80 0 0 65 0 65 30 0 c25 0 30 -4 30 -25z m-340 -40 c32 -33 38 -35 97 -35 71 0 83 -16 38 -52 -14 -11 -25 -28 -25
            -39 0 -14 -7 -19 -30 -19 -22 0 -30 5 -30 18 0 22 -25 47 -56 56 -33 10 -75 -11 -87 -44 -18 -46 -37 -38 -37 16 0 35 7 56 32 90 17 24 39 44 48 44 9 0 31
            -16 50 -35z m-2 -141 c2 -12 -4 -24 -12 -27 -19 -7 -40 18 -32 39 8 22 40 13 44 -12z m196 20 c9 -3 16 -12 16 -18 0 -18 -21 -35 -36 -29 -15 5 -19 35 -7
            46 8 8 8 8 27 1z m246 -9 c0 -12 -17 -15 -90 -15 -73 0 -90 3 -90 15 0 12 17 15 90 15 73 0 90 -3 90 -15z"/></g>
            </svg>
        </div>
    </div>
  
    <div class="dropdown position-fixed bottom-0 end-0 mb-3 me-3 bd-mode-toggle">
      <button class="btn btn-bd-warning py-2 dropdown-toggle d-flex align-items-center"
              id="bd-theme"
              type="button"
              aria-expanded="false"
              data-bs-toggle="dropdown"
              aria-label="Toggle theme (dark)">
        <svg class="bi my-1 theme-icon-active" width="1em" height="1em"><use href="#circle-half"></use></svg>
        <span class="visually-hidden" id="bd-theme-text">Toggle theme</span>
      </button>
      <ul class="dropdown-menu dropdown-menu-end shadow">
        <li>
          <button type="button" class="dropdown-item d-flex align-items-center" data-bs-theme-value="light" aria-pressed="false">
            <svg class="bi me-2 opacity-50 theme-icon" width="1em" height="1em"><use href="#sun-fill"></use></svg>
            Light
            <svg class="bi ms-auto d-none" width="1em" height="1em"><use href="#check2"></use></svg>
          </button>
        </li>
        <li>
          <button type="button" class="dropdown-item d-flex align-items-center" id="dark" data-bs-theme-value="dark" aria-pressed="true">
            <svg class="bi me-2 opacity-50 theme-icon" width="1em" height="1em"><use href="#moon-stars-fill"></use></svg>
            Dark
            <svg class="bi ms-auto d-none" width="1em" height="1em"><use href="#check2"></use></svg>
          </button>
        </li>
        <li>
          <button type="button" class="dropdown-item d-flex align-items-center active" data-bs-theme-value="auto" aria-pressed="false">
            <svg class="bi me-2 opacity-50 theme-icon" width="1em" height="1em"><use href="#circle-half"></use></svg>
            Auto
            <svg class="bi ms-auto d-none" width="1em" height="1em"><use href="#check2"></use></svg>
          </button>
        </li>
      </ul>
    </div>
    
    <script src="./js/input_char.js"></script>
    
	<script src="./js/offcanvas.js"></script>
    <script type='text/javascript' language='javascript'>
        $( document ).ready(function() {
            
        document.querySelectorAll('.modal.show').forEach((modalEl) => {
          const instance = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
          instance.hide();
        });
            
        $(".container_inicio").fadeIn( "fast" );
        $('#autocomplete').focus();
        inputChar();
            
        });
        
        $('#sair').on('click', function() {
            $("body").fadeOut( "fast" );
            document.location.href = "logout.php";
        });
        
        $('#sair_relogin').on('click', function() {
            $("body").fadeOut( "fast" );
            document.location.href = "logout.php";
        });
        
        $('#inicio').on('click', function() {
            if ($( "#navbarsBacuri" ).hasClass( "open" )) {
                $(".navbar-toggler").click(); 
            }
            
            $(".container_inicio").hide();
            $(".container_clientes").hide();
            $(".container_estoque").hide();
            $(".container_produtos").hide();
            $(".container_deposito").hide();
            $(".container_armazem").hide();
            $(".container_relatorios").hide();
            $(".container_usuarios").hide();
            $(".container_meus_dados").hide();
            $(".container_pesquisa").hide();
            $(".container_compra").hide();
            $(".container_inicio").fadeIn( "fast" );
            

            $(".container_dados_cliente").hide();
            $("#autocomplete").val('');
            $("#autocomplete").focus();
            
            
            $(".container_compra").hide();
            $("#total").val('');
        });
        
        
        
        
        $('#clientes').on('click', function() {
            if ($( "#navbarsBacuri" ).hasClass( "open" )) {
                $(".navbar-toggler").click(); 
            }
            
            $('#navbarsBacuri').click();
            $('#navbarsEstoque').click();
            
            $(".container_inicio").hide();
            $(".container_clientes").hide();
            $(".container_estoque").hide();
            $(".container_produtos").hide();
            $(".container_deposito").hide();
            $(".container_armazem").hide();
            $(".container_relatorios").hide();
            $(".container_usuarios").hide();
            $(".container_meus_dados").hide();
            $(".container_pesquisa").hide();
            $(".container_compra").hide();
            

            $.ajax({
        		url: "save.php",
        		type: "POST",
        		data: {
        			type:13
        		},
        		cache: false,
        		success: function(dataResult){
                    const obj = JSON.parse(dataResult);
                    $(".tooltip").tooltip("hide");
                    $('.clientes_inserted').html('');

                    <? if ($_SESSION['status_brabopv'] > 2) {
                            $title_editar = '<div class="divTableCell bg_tabela_top_edit">EDIT</div>';
                    } ?>
                    
                    var img_compras = '<img id="compras" data-bs-original-title="Compras" data-bs-toggle="tooltip" data-placement="top" src="./images/compras.png" width="26px">';
                    var img_fiado = '<img id="fiado" data-bs-original-title="Fiado" data-bs-toggle="tooltip" data-placement="top" src="./images/fiado.png" width="26px">';
                    
                    $('.clientes_inserted').append('<div class="divTableRow"><div class="divTableCell gray"><b>#ID</b></div><div class="divTableCell bg_tabela_top">NOME</div><div class="divTableCell bg_tabela_top">CPF</div><div class="divTableCell bg_tabela_top">TELEFONE</div><div class="divTableCell bg_tabela_top_compras">VENDA</div><div class="divTableCell bg_tabela_top_fiado">FIADO</div>' + <?= "'" . $title_editar . "'"; ?>);
                    
                    var qtd = 0;
                    var key;
                    for(key in obj) {
                        if(obj.hasOwnProperty(key)) {
                            qtd++;
                      }
                    }

                    for(z=0; z<qtd-1; z++) {
                        var id_variavel_clientes = obj[z]["id"];
                        var classe = '"' + 'divTableCell edit_user_cell' + id_variavel_clientes + '"';
                        var btn_editar = "";
                        
                        if (qtd-1 == 0) {
                            $("#total_clientes").html('nenhum registro');
                        } else if (qtd-1 == 1) {
                            $("#total_clientes").html(qtd-1+' registro');
                        } else {
                            $("#total_clientes").html(qtd-1+' registros');
                        }
                        
                        

                        <? if ($_SESSION['status_brabopv'] > 2) { ?>
                            var btn_editar = '<div class=' + classe + '><svg height="22px" width="22px" version="1.1" id="edit_btn' + id_variavel_clientes + '" class="edit_btn_user" onclick="editaClientes('+id_variavel_clientes+')" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 348.882 348.882" xml:space="preserve"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <g> <path d="M333.988,11.758l-0.42-0.383C325.538,4.04,315.129,0,304.258,0c-12.187,0-23.888,5.159-32.104,14.153L116.803,184.231 c-1.416,1.55-2.49,3.379-3.154,5.37l-18.267,54.762c-2.112,6.331-1.052,13.333,2.835,18.729c3.918,5.438,10.23,8.685,16.886,8.685 c0,0,0.001,0,0.001,0c2.879,0,5.693-0.592,8.362-1.76l52.89-23.138c1.923-0.841,3.648-2.076,5.063-3.626L336.771,73.176 C352.937,55.479,351.69,27.929,333.988,11.758z M130.381,234.247l10.719-32.134l0.904-0.99l20.316,18.556l-0.904,0.99 L130.381,234.247z M314.621,52.943L182.553,197.53l-20.316-18.556L294.305,34.386c2.583-2.828,6.118-4.386,9.954-4.386 c3.365,0,6.588,1.252,9.082,3.53l0.419,0.383C319.244,38.922,319.63,47.459,314.621,52.943z"></path> <path d="M303.85,138.388c-8.284,0-15,6.716-15,15v127.347c0,21.034-17.113,38.147-38.147,38.147H68.904 c-21.035,0-38.147-17.113-38.147-38.147V100.413c0-21.034,17.113-38.147,38.147-38.147h131.587c8.284,0,15-6.716,15-15 s-6.716-15-15-15H68.904c-37.577,0-68.147,30.571-68.147,68.147v180.321c0,37.576,30.571,68.147,68.147,68.147h181.798 c37.576,0,68.147-30.571,68.147-68.147V153.388C318.85,145.104,312.134,138.388,303.85,138.388z"></path> </g> </g></svg><img class="ok_user" id="ok_clientes'+id_variavel_clientes+'" onclick="okClientes('+id_variavel_clientes+')" src="./images/ok.png" width="25px" /></div>';
                        <? } ?>
                        
                        if (obj[z]["cpf"] == null) { obj[z]["cpf"] = '' }
                        if (obj[z]["telefone"] == null) { obj[z]["telefone"] = '' }
                        
                        
                        if (obj[z]["compras"]) { var tag_compras = "compras_clientes_bd"; var tag_imagem_compras = ' <img id="compras'+ id_variavel_clientes +'" data-bs-original-title="Ver" src="./images/olho.png" width="18px">'; var mouseover_venda = ' onclick="$( compras'+ id_variavel_clientes +' ).tooltip(\'hide\'); verVenda(' + id_variavel_clientes + ')" onMouseOver="$( compras'+ id_variavel_clientes +' ).tooltip(\'show\')" onMouseOut="$( compras'+ id_variavel_clientes +' ).tooltip(\'hide\')"'; } else { var tag_compras = ""; var tag_imagem_compras = ""; var mouseover_venda = ""; }
                        if (obj[z]["compras_fiado"]) { var tag_fiado = "fiado_clientes_bd"; var tag_imagem_compras_fiado = ' <img id="fiado'+ id_variavel_clientes +'" data-bs-original-title="Ver" src="./images/olho.png" width="18px">'; var mouseover_fiado = ' onclick="$( fiado'+ id_variavel_clientes +' ).tooltip(\'hide\'); verFiado(' + id_variavel_clientes + ')" onMouseOver="$( fiado'+ id_variavel_clientes +' ).tooltip(\'show\')" onMouseOut="$( fiado'+ id_variavel_clientes +' ).tooltip(\'hide\')"'; } else { var tag_fiado = ""; var tag_imagem_compras_fiado = ""; var mouseover_fiado = ""; }
                        
                        $('.clientes_inserted').append('<div class="divTableRow"><div class="divTableCell gray">'+obj[z]["id"]+'</div><div class="divTableCell nome_clientes_bd' + id_variavel_clientes +'"><span id="nome_clientes_bd' + id_variavel_clientes +'">'+obj[z]["nome"]+'</span></div><div class="divTableCell cpf_clientes_bd' + id_variavel_clientes +'"><span id="cpf_clientes_bd' + id_variavel_clientes +'">'+obj[z]["cpf"]+'</span></div><div class="divTableCell telefone_clientes_bd' + id_variavel_clientes +'"><span id="telefone_clientes_bd' + id_variavel_clientes +'">'+obj[z]["telefone"]+'</span></div><div ' + mouseover_venda + ' class="divTableCell '+ tag_compras +'"><span id="compras_clientes_bd' + id_variavel_clientes +'">'+obj[z]["compras"]+'</span>' + tag_imagem_compras + '</div><div ' + mouseover_fiado + ' class="divTableCell '+ tag_fiado +'"><span id="fiado_clientes_bd' + id_variavel_clientes +'">'+obj[z]["compras_fiado"]+'</span>' + tag_imagem_compras_fiado + '</div>' + btn_editar);
                        
                        $('#compras').hover(function() {
                          $( this ).tooltip('show');
                          $( this ).tooltip('enable')
                        });
                        
                        $('#fiado').hover(function() {
                          $( this ).tooltip('show');
                          $( this ).tooltip('enable')
                        });
                    }

        		},

                beforeSend: function(){
                    $('.loader').css({display:"block"});
                }

            }).done(function() {
                $('#add').hover(function() { $( this ).tooltip('disable') });
                $('.loader').css({display:"none"});
                $(".container_clientes").fadeIn( "fast" );
            });
                
            return false;
        });
        
        
        
        
        $('#estoque').on('click', function() {
            if ($( "#navbarsBacuri" ).hasClass( "open" )) {
                $(".navbar-toggler").click(); 
            }
            
            $(".container_inicio").hide();
            $(".container_clientes").hide();
            $(".container_estoque").hide();
            $(".container_produtos").hide();
            $(".container_deposito").hide();
            $(".container_armazem").hide();
            $(".container_relatorios").hide();
            $(".container_usuarios").hide();
            $(".container_meus_dados").hide();
            $(".container_pesquisa").hide();
            $(".container_compra").hide();
            

            $(".container_estoque").fadeIn( "fast" );
        });
        
        
        $('#produtos').on('click', function() {
            if ($( "#navbarsBacuri" ).hasClass( "open" )) {
                $(".navbar-toggler").click(); 
            }
            
            $(".container_inicio").hide();
            $(".container_clientes").hide();
            $(".container_estoque").hide();
            $(".container_produtos").hide();
            $(".container_deposito").hide();
            $(".container_armazem").hide();
            $(".container_relatorios").hide();
            $(".container_usuarios").hide();
            $(".container_meus_dados").hide();
            $(".container_pesquisa").hide();
            $(".container_compra").hide();
            

            $(".container_produtos").fadeIn( "fast" );

        });
        
        
        $('#deposito').on('click', function() {
            if ($( "#navbarsBacuri" ).hasClass( "open" )) {
                $(".navbar-toggler").click(); 
            }
            
            $(".container_inicio").hide();
            $(".container_clientes").hide();
            $(".container_estoque").hide();
            $(".container_produtos").hide();
            $(".container_deposito").hide();
            $(".container_armazem").hide();
            $(".container_relatorios").hide();
            $(".container_usuarios").hide();
            $(".container_meus_dados").hide();
            $(".container_pesquisa").hide();
            $(".container_compra").hide();
            
            $(".container_deposito").fadeIn( "fast" );
        });
        
        
        $("#armazem").on('click', function() {
            if ($( "#navbarsBacuri" ).hasClass( "open" )) {
                $(".navbar-toggler").click(); 
            }
            
            $('#navbarsEstoque').click();
            
            $(".container_inicio").hide();
            $(".container_clientes").hide();
            $(".container_estoque").hide();
            $(".container_produtos").hide();
            $(".container_deposito").hide();
            $(".container_armazem").hide();
            $(".container_relatorios").hide();
            $(".container_usuarios").hide();
            $(".container_meus_dados").hide();
            $(".container_pesquisa").hide();
            $(".container_compra").hide();
            
            $(".container_armazem").fadeIn('fast');
            
            $('#select_racao').val('');
            $('#add_qte_racao').val('');
            
            setTimeout(() => {
                $("#select_racao").focus();
            }, "200");
            
            $.ajax({
        		url: "save.php",
        		type: "POST",
        		data: {
        			type:35
        		},
        		cache: false,
        		success: function(dataResult){
                    const obj = JSON.parse(dataResult);
                    $(".tooltip").tooltip("hide");
                    if (obj[0]["milho_value"]) { var milho_value = parseFloat(obj[0]["milho_value"]).toFixed(3).replace(".", ","); }
                    else { milho_value = '0,000'}
                    if (obj[0]["soja_value"]) { var soja_value = parseFloat(obj[0]["soja_value"]).toFixed(3).replace(".", ","); }
                    else { soja_value = '0,000'}
                    if (obj[0]["trigo_value"]) { var trigo_value = parseFloat(obj[0]["trigo_value"]).toFixed(3).replace(".", ","); }
                    else { trigo_value = '0,000'}
                    if (obj[0]["calcario_value"]) { var calcario_value = parseFloat(obj[0]["calcario_value"]).toFixed(3).replace(".", ","); }
                    else { calcario_value = '0,000'}
                    if (obj[0]["oleo_value"]) { var oleo_value = parseFloat(obj[0]["oleo_value"]).toFixed(3).replace(".", ","); }
                    else { oleo_value = '0,000'}
                    if (obj[0]["acucar_value"]) { var acucar_value = parseFloat(obj[0]["acucar_value"]).toFixed(3).replace(".", ","); }
                    else { acucar_value = '0,000'}
                    if (obj[0]["nucleo_value"]) { var nucleo_value = parseFloat(obj[0]["nucleo_value"]).toFixed(3).replace(".", ","); }
                    else { nucleo_value = '0,000'}
                    
                    $('#milho_value').html(milho_value);
                    $('#soja_value').html(soja_value);
                    $('#trigo_value').html(trigo_value);
                    $('#calcario_value').html(calcario_value);
                    $('#oleo_value').html(oleo_value);
                    $('#acucar_value').html(acucar_value);
                    $('#nucleo_value').html(nucleo_value);
        		},

                beforeSend: function(){
                    $('.loader').css({display:"block"});
                }

            }).done(function() {
                $('#add').hover(function() { $( this ).tooltip('disable') });
                $('.loader').css({display:"none"});
                
                //busca rações_criadas
                racoes_criadas();
                
            });
            
            $(".container_armazem").fadeIn( "fast" );
            $(".pop_armazem").fadeIn( "fast" );
            
            return false;
        });
        
        
        
        $('#relatorios').on('click', function() {
            if ($( "#navbarsBacuri" ).hasClass( "open" )) {
                $(".navbar-toggler").click(); 
            }
            
            $(".container_inicio").hide();
            $(".container_clientes").hide();
            $(".container_estoque").hide();
            $(".container_produtos").hide();
            $(".container_deposito").hide();
            $(".container_armazem").hide();
            $(".container_relatorios").hide();
            $(".container_usuarios").hide();
            $(".container_meus_dados").hide();
            $(".container_pesquisa").hide();
            $(".container_compra").hide();
            
            $("#tipo_relatorio").html('S');
            $(".rel_dados_bd").html('');
            

            $(".container_relatorios").fadeIn( "fast" );
        });
        
        
        
        
        $('#meus_dados').on('click', function() {
            if ($( "#navbarsBacuri" ).hasClass( "open" )) {
                $(".navbar-toggler").click(); 
            }
            
            $('#navbarsBacuri').click();
            
            $(".container_inicio").hide();
            $(".container_clientes").hide();
            $(".container_estoque").hide();
            $(".container_produtos").hide();
            $(".container_deposito").hide();
            $(".container_armazem").hide();
            $(".container_relatorios").hide();
            $(".container_usuarios").hide();
            $(".container_meus_dados").hide();
            $(".container_pesquisa").hide();
            $(".container_compra").hide();
            

            var usuario = <?= "'".$_SESSION['usuario_brabopv']."'" ?>;
            
            $.ajax({
        		url: "save.php",
        		type: "POST",
        		data: {
        			type:11,
        			usuario: usuario
        		},
        		cache: false,
        		success: function(dataResult){
                    const obj = JSON.parse(dataResult);
                    $(".tooltip").tooltip("hide");
                    $('.dados_inserted').html('');
                    $('.dados_inserted').append('<div class="divTableRow"><div class="divTableCell bg_tabela_top">USUÁRIO</div><div class="divTableCell bg_tabela_top">E-MAIL</div><div class="divTableCell bg_tabela_top">SENHA</div><div class="divTableCell bg_tabela_top">NÍVEL</div><div class="divTableCell bg_tabela_top_edit">EDIT</div>');
                    
                    var user_session = <?= "'".$_SESSION['usuario_brabopv']."'" ?>;
                    var classe = "divTableCell edit_user_cell";

                    var btn_editar = '<div class=' + classe + '><svg height="22px" width="22px" version="1.1" id="edit_btn_user" class="edit_btn_user" onclick="editaDados()" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 348.882 348.882" xml:space="preserve"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <g> <path d="M333.988,11.758l-0.42-0.383C325.538,4.04,315.129,0,304.258,0c-12.187,0-23.888,5.159-32.104,14.153L116.803,184.231 c-1.416,1.55-2.49,3.379-3.154,5.37l-18.267,54.762c-2.112,6.331-1.052,13.333,2.835,18.729c3.918,5.438,10.23,8.685,16.886,8.685 c0,0,0.001,0,0.001,0c2.879,0,5.693-0.592,8.362-1.76l52.89-23.138c1.923-0.841,3.648-2.076,5.063-3.626L336.771,73.176 C352.937,55.479,351.69,27.929,333.988,11.758z M130.381,234.247l10.719-32.134l0.904-0.99l20.316,18.556l-0.904,0.99 L130.381,234.247z M314.621,52.943L182.553,197.53l-20.316-18.556L294.305,34.386c2.583-2.828,6.118-4.386,9.954-4.386 c3.365,0,6.588,1.252,9.082,3.53l0.419,0.383C319.244,38.922,319.63,47.459,314.621,52.943z"></path> <path d="M303.85,138.388c-8.284,0-15,6.716-15,15v127.347c0,21.034-17.113,38.147-38.147,38.147H68.904 c-21.035,0-38.147-17.113-38.147-38.147V100.413c0-21.034,17.113-38.147,38.147-38.147h131.587c8.284,0,15-6.716,15-15 s-6.716-15-15-15H68.904c-37.577,0-68.147,30.571-68.147,68.147v180.321c0,37.576,30.571,68.147,68.147,68.147h181.798 c37.576,0,68.147-30.571,68.147-68.147V153.388C318.85,145.104,312.134,138.388,303.85,138.388z"></path> </g> </g></svg><img class="ok_user" id="ok_user" onclick="okDados()"  src="./images/ok.png" width="25px" /></div>';
                    
                    $('.dados_inserted').append('<div class="divTableRow"><div class="divTableCell usuario_bd"><span id="usuario_bd">'+obj[0]["usuario"].toLowerCase() +'</span></div><div class="divTableCell email_bd"><span id="email_bd">'+obj[0]["email"]+'</span></div><div class="divTableCell senha_bd"><span id="senha_bd" class="hiddenText">'+obj[0]["senha"]+'</span></div><div class="divTableCell status_bd"><span id="status_bd">'+obj[0]["status"]+'</span></div>' + btn_editar);

        		},

                beforeSend: function(){
                    $('.loader').css({display:"block"});
                }

            }).done(function() {
                $('#add').hover(function() { $( this ).tooltip('disable') });
                $('.loader').css({display:"none"});
                $(".container_meus_dados").fadeIn( "fast" );
            });
            
            return false;
        });
        
        
        
        
        $('#usuarios').on('click', function() {
            if ($( "#navbarsBacuri" ).hasClass( "open" )) {
                $(".navbar-toggler").click(); 
            }
            
            $('#navbarsBacuri').click();
            
            $(".container_inicio").hide();
            $(".container_clientes").hide();
            $(".container_estoque").hide();
            $(".container_produtos").hide();
            $(".container_deposito").hide();
            $(".container_armazem").hide();
            $(".container_relatorios").hide();
            $(".container_usuarios").hide();
            $(".container_meus_dados").hide();
            $(".container_pesquisa").hide();
            $(".container_compra").hide();
            

            $.ajax({
        		url: "save.php",
        		type: "POST",
        		data: {
        			type:10
        		},
        		cache: false,
        		success: function(dataResult){
                    const obj = JSON.parse(dataResult);
                    $(".tooltip").tooltip("hide");
                    $('.user_inserted').html('');

                    <? if ($_SESSION['status_brabopv'] > 2) {
                            $title_editar = '<div class="divTableCell bg_tabela_top_edit">EDIT</div>';
                    } ?>
                    
                    $('.user_inserted').append('<div class="divTableRow"><div class="divTableCell gray"><b>#ID</b></div><div class="divTableCell bg_tabela_top">USUÁRIO</div><div class="divTableCell bg_tabela_top">E-MAIL</div><div class="divTableCell bg_tabela_top">SENHA</div><div class="divTableCell bg_tabela_top">NÍVEL</div>' + <?= "'" . $title_editar . "'"; ?>);
                    
                    var qtd = 0;
                    var key;
                    for(key in obj) {
                        if(obj.hasOwnProperty(key)) {
                            qtd++;
                      }
                    }
                    
                    if (qtd-1 == 0) {
                            $("#total_usuarios").html('nenhum registro');
                        } else if (qtd-1 == 1) {
                            $("#total_usuarios").html(qtd-1+' registro');
                        } else {
                            $("#total_usuarios").html(qtd-1+' registros');
                        }

                    for(i=0; i<qtd-1; i++) {
                        var id_variavel = obj[i]["id"];
                        var user_session = <?= "'".$_SESSION['usuario_brabopv']."'" ?>;
                        var classe = '"' + 'divTableCell edit_user_cell' + id_variavel + '"';
                        var btn_editar = "";

                        <? if ($_SESSION['status_brabopv'] > 2) { ?>
                            var btn_editar = '<div class=' + classe + '><svg height="22px" width="22px" version="1.1" id="edit_btn_user' + id_variavel + '" class="edit_btn_user" onclick="editaUser('+id_variavel+')" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 348.882 348.882" xml:space="preserve"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <g> <path d="M333.988,11.758l-0.42-0.383C325.538,4.04,315.129,0,304.258,0c-12.187,0-23.888,5.159-32.104,14.153L116.803,184.231 c-1.416,1.55-2.49,3.379-3.154,5.37l-18.267,54.762c-2.112,6.331-1.052,13.333,2.835,18.729c3.918,5.438,10.23,8.685,16.886,8.685 c0,0,0.001,0,0.001,0c2.879,0,5.693-0.592,8.362-1.76l52.89-23.138c1.923-0.841,3.648-2.076,5.063-3.626L336.771,73.176 C352.937,55.479,351.69,27.929,333.988,11.758z M130.381,234.247l10.719-32.134l0.904-0.99l20.316,18.556l-0.904,0.99 L130.381,234.247z M314.621,52.943L182.553,197.53l-20.316-18.556L294.305,34.386c2.583-2.828,6.118-4.386,9.954-4.386 c3.365,0,6.588,1.252,9.082,3.53l0.419,0.383C319.244,38.922,319.63,47.459,314.621,52.943z"></path> <path d="M303.85,138.388c-8.284,0-15,6.716-15,15v127.347c0,21.034-17.113,38.147-38.147,38.147H68.904 c-21.035,0-38.147-17.113-38.147-38.147V100.413c0-21.034,17.113-38.147,38.147-38.147h131.587c8.284,0,15-6.716,15-15 s-6.716-15-15-15H68.904c-37.577,0-68.147,30.571-68.147,68.147v180.321c0,37.576,30.571,68.147,68.147,68.147h181.798 c37.576,0,68.147-30.571,68.147-68.147V153.388C318.85,145.104,312.134,138.388,303.85,138.388z"></path> </g> </g></svg><img class="ok_user" id="ok_user'+id_variavel+'" onclick="okUser('+id_variavel+')"  src="./images/ok.png" width="25px" /></div>';
                        <? } ?>
                        
                        if ( user_session.toLowerCase() == obj[i]["usuario"].toLowerCase() ) {
                            $('.user_inserted').append('<div class="divTableRow"><div class="divTableCell gray"><b>'+ id_variavel +'</b></div><div class="divTableCell user_session usuario_bd'+ id_variavel +'"><span class="hiddenText" id="usuario_bd'+ id_variavel +'">'+obj[i]["usuario"].toLowerCase()+'</span></div><div class="divTableCell user_session email_bd' + id_variavel +'"><span id="email_bd' + id_variavel +'">'+obj[i]["email"]+'</span></div><div class="divTableCell user_session senha_bd' + id_variavel +'"><span class="hiddenText" id="senha_bd' + id_variavel +'">'+obj[i]["senha"]+'</span></div><div class="divTableCell user_session status_bd' + id_variavel +'"><span id="status_bd' + id_variavel +'">'+obj[i]["status"]+'</span></div>' + btn_editar + '</div>');
                            
                            $(".edit_user_cell" + id_variavel).addClass( "user_session" );
                            $("#edit_btn_user" + id_variavel).addClass( "user_session" );
                            
                        } else {
                            
                            <? if ($_SESSION['status_brabopv'] > 2) { ?>
                                $('.user_inserted').append('<div class="divTableRow"><div class="divTableCell gray"><b>'+ id_variavel +'</b></div><div class="divTableCell usuario_bd'+ id_variavel +'"><span id="usuario_bd'+ id_variavel +'">'+obj[i]["usuario"].toLowerCase() +'</span></div><div class="divTableCell email_bd' + id_variavel +'"><span id="email_bd' + id_variavel +'">'+obj[i]["email"]+'</span></div><div class="divTableCell senha_bd' + id_variavel +'"><span id="senha_bd' + id_variavel +'">'+obj[i]["senha"]+'</span></div><div class="divTableCell status_bd' + id_variavel +'"><span id="status_bd' + id_variavel +'">'+obj[i]["status"]+'</span></div>' + btn_editar);
                            <? } else { ?>
                                    $('.user_inserted').append('<div class="divTableRow"><div class="divTableCell gray"><b>'+ id_variavel +'</b></div><div class="divTableCell usuario_bd'+ id_variavel +'"><span id="usuario_bd'+ id_variavel +'">'+obj[i]["usuario"].toLowerCase() +'</span></div><div class="divTableCell email_bd' + id_variavel +'"><span id="email_bd' + id_variavel +'">'+obj[i]["email"]+'</span></div><div class="divTableCell senha_bd' + id_variavel +'"><span id="senha_bd' + id_variavel +'"><img width="25px" src="images/no_access.png"></span></div><div class="divTableCell status_bd' + id_variavel +'"><span id="status_bd' + id_variavel +'">'+obj[i]["status"]+'</span></div>' + btn_editar);                            
                            <? } ?>
                            
                            
                        }
                    }

        		},

                beforeSend: function(){
                    $('.loader').css({display:"block"});
                }

            }).done(function() {
                $('#add').hover(function() { $( this ).tooltip('disable') });
                $('.loader').css({display:"none"});
                $(".container_usuarios").fadeIn( "fast" );
            });
            
            return false;
        });


        var availableClientes = [
        <?php echo $clientes; ?>
        ];
        
        var availableTags = [
        <?php echo $tags; ?>
        ];
    
    
        $("#autocomplete").autocomplete({
          	source: availableClientes,  
            open: function() {
                var div_width = $("#autocomplete").width();
                $('#ui-id-1').width(div_width-40) 
            }
        });
        
        

        $("#pesquisar").autocomplete({
        	source: availableTags
        });
    
        $('#autocomplete').keyup(function (e, i) {
            $(".container_pesquisa").fadeOut('fast');
            $(".container_compra").fadeOut('fast');
            $(".container_dados_cliente").fadeOut('fast');
            
            $("#compras_recentes_avista").html('');
            $("#compras_recentes_fiado").html('');
            $("#compras_recentes_avista").hide();
            $("#compras_recentes_fiado").hide();
            
            var autocomplete_exist = $('#autocomplete').val();
            var index_exist = availableClientes.indexOf(autocomplete_exist);
            
            let res = availableClientes.findIndex(item => item.toLowerCase() === autocomplete_exist.toLowerCase());

            if (res >= 0) {
                $('#add').attr("disabled", true);
                $(".add").fadeTo( 350, 0.2, function() {
                  $(".add")
                    .css( "cursor", "not-allowed" )
                });
            } else if (e.keyCode == 13) {
                //$('#ui-id-1').click();
                e.preventDefault();
                return false;
            } else {
                $(".add").fadeTo( 350, 1, function() {
                    $(".add").css( "cursor", "pointer" )
                });
                $('#add').attr("disabled", false)
                $("#error_cliente").fadeOut("fast");
                $("#success_cliente").fadeOut("fast");
                $(".container_dados_cliente").fadeOut("fast");
                $(".container_compra").fadeOut("fast");
                
                $("#nome_bd").show();
                $("#telefone_bd").show();
                $("#fieldname").hide();
                $("#fieldtel").hide();
                
                $("#edit_btn").show("fast");
                $(".ok").hide();
            }
        });
    
    
    

        $('#ui-id-1').on('click', function(e) {
            $('#autocomplete').val(e.target.firstChild.textContent);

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
                    $(".tooltip").tooltip("hide");
                    
                    $('#id_bd').html(obj["id"]);
                    //$('#cpf_bd').html(obj["cpf"]);
                    //$('#cliente_desde_bd').html(obj["cliente_desde"]);
                    $('#nome_bd').html(obj["nome"]);
                    $('#telefone_bd').html(obj["telefone"]);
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
            
            return false;
        });
        
        
        
        $('#caminhao').on('click', function() {
            bs5ShowModal("ModalCarregamento");
            
            $(".select_produtos_deposito").val('');
            $("#add_qte_deposito").val('');
            
            setTimeout(() => {
                $(".select_produtos_deposito").focus();
            }, "750");
            
            $.ajax({
        		url: "save.php",
        		type: "POST",
        		data: {
        			type:38
        		},
        		cache: false,
        		success: function(dataResult){
                    const obj = JSON.parse(dataResult);
                    $(".tooltip").tooltip("hide");
                    var qtd = 0;
                    var key;
                    for(key in obj) {
                        if(obj.hasOwnProperty(key)) {
                            qtd++;
                      }
                    }

                    $('.select_add_produto_deposito').html('');
                    options = '<option value="" selected hidden>Produtos</option>';
                    
                    if (qtd == 0) {
                        disabled = ' disabled '; qte_produto = ' (0)'; 
                        $(".select_add_produto_deposito").append('<div class="center"><button type="button" onclick="close_add_deposito.click(); adicionaProduto()" class="btn btn-primary btn-sm">Adicionar Produto/Serviço</button></center>');
                        
                    } else {
                        for(z=0; z<qtd; z++) {
                            var id_produto = obj[z]["id_produto"];
                            var descricao_produto = obj[z]["descricao_produto"];
    
                            options += '<option id="' + id_produto + '">' + descricao_produto + '</option>';
                        }
                        
                        $('.select_add_produto_deposito').append('<select class="select_produtos_deposito" name="select_add_produtos_deposito">'+options+'</select>');
                    }
                    
        		},
        		
                beforeSend: function(){
                    //$('.loader').css({display:"block"});
                }
                  
            }).done(function() {
                //$('.loader').css({display:"none"});
                carrega_deposito();
                
            });
        });
        
        
        
        
        $('#pesquisar').keydown(function (e) {
            if (e.keyCode == 13) {
                e.preventDefault();
                return false;
            }
        });
    
        $('#ui-id-2').on('click', function() {
            var pesquisar = $("#pesquisar").val();
    
        	$.ajax({
        		url: "save.php",
        		type: "POST",
        		data: {
        			type:6,
        			pesquisar: pesquisar					
        		},
        		cache: false,
        		success: function(dataResult){
                    const obj = JSON.parse(dataResult);
                    $(".tooltip").tooltip("hide");
                    $('#termo_pesquisa').html(pesquisar);
                    $('#descricao_pesquisa').html(obj["descricao"]);
                    $('#link_pesquisa').html('<a href='+obj["link"]+'>'+obj["link"]+'</a>');
        		},
        		
        		
                beforeSend: function(){
                    $('.loader').css({display:"block"});
                }
                      
                      
            }).done(function() {
                $(".container_dados_cliente").hide();
                $(".container_compra").hide();

                $(".container_inicio").hide();
                $(".container_clientes").hide();
                $(".container_estoque").hide();
                $(".container_produtos").hide();
                $(".container_deposito").hide();
                $(".container_armazem").hide();
                $(".container_relatorios").hide();
                $(".container_usuarios").hide();
                $(".container_meus_dados").hide();
                $(".container_pesquisa").hide();
                
                $(".container_pesquisa").fadeIn( "fast" );
                
                $('.loader').css({display:"none"});
            });
            
            return false;
        });
        
        
        $('#add').on('click', function() {
            var autocomplete = $("#autocomplete").val();
            $('#add').hover(function() { $( this ).tooltip('disable') });
    
        	if(autocomplete){
        		$.ajax({
        			url: "save.php",
        			type: "POST",
        			data: {
        				type:4,
        				autocomplete: autocomplete					
        			},
        			cache: false,
        			success: function(dataResult){
        				var obj = JSON.parse(dataResult);
        				$(".tooltip").tooltip("hide");
        				if(obj.statusCode==200){
        				    $("#error_cliente").hide();
        				    $("#success_cliente").hide();
        				    $("#success_cliente").slideDown("fast");
        					$('#success_cliente').html('CLIENTE CADASTRADO!');
        					
        					setTimeout(() => {
                                $( "#success_cliente" ).slideUp( "fast" );
                            }, "4000");
        					
        					$('#add').attr("disabled", true)
                            $(".add").fadeTo( 350, 0.2, function() {
                              $(".add")
                                .css( "cursor", "not-allowed" )
                            });
                          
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
                                    $(".tooltip").tooltip("hide");
                                    $('#id_bd').html(obj["id"]);
                                    //$('#cpf_bd').html(obj["cpf"]);
                                    //$('#cliente_desde_bd').html(obj["cliente_desde"]);
                                    $('#nome_bd').html(obj["nome"]);
                                    $('#telefone_bd').html(obj["telefone"]);
                                    
                                    popula_produtos();
                                    $("#compras_recentes_avista").html('');
                                    $("#compras_recentes_avista").hide();
                                    $("#compras_recentes_fiado").hide();
                                    
                        		},
        			
                                  beforeSend: function(){
                                    //$('.loader').css({display:"block"});
                                  }
                      
                            }).done(function() {
                                //$('.loader').css({display:"none"});
                            });
                            
        					$(".container_dados_cliente").fadeIn( "fast" );
        					$(".container_compra").fadeIn( "fast" );
        					
        					$('#add').attr("disabled", true)
                            $(".add").fadeTo( 350, 0.2, function() {
                                $(".add").css( "cursor", "not-allowed" )
                            });
        				}
        				else if(obj.statusCode==400){
        					$("#success_cliente_top").hide();
        					$("#error_cliente_top").hide();
        					$("#error_cliente_top").slideDown("fast");
        					$('#error_cliente_top').html('CLIENTE JÁ EXISTENTE! Selecione o nome na caixa flutuante, ou insira um nome diferente.');
    
    	                    $('#autocomplete').focus();
    	                    
        					setTimeout(() => {
                                $( "#error_cliente_top" ).slideUp( "fast" );
                            }, "4000");





                			} else if(obj.statusCode==500){
        						$("#success_cliente_top").hide("slow");
        						$("#error_cliente_top").hide("slow");
        						$("#error_cliente_top").slideDown("slow");
        						$('#error_cliente_top').html('ERRO DE CONEXÃO!');
        						
                				setTimeout(() => {
                                    $( "#error_cliente_top" ).slideUp( "slow" );
                                }, "4000");         						
        						
        						
        						$("#email").focus();
        					}
        				
        				
        				
        				
        			},
        			
        			
                    beforeSend: function(){
                        $('.loader').css({display:"block"});
                    }
                      
                      
              
                }).done(function() {
                    availableClientes.push(autocomplete);
                    $('.loader').css({display:"none"});
                });
                

        	} else {
        	    $("#success_cliente_top").hide();
        	    $("#error_cliente_top").hide();
        		$("#error_cliente_top").slideDown("fast");
        		$('#error_cliente_top').html('PREENCHA O NOME DO CLIENTE!');
        		
    			setTimeout(() => {
                    $( "#error_cliente_top" ).slideUp( "fast" );
                }, "4000");
    
        		$('#autocomplete').focus();
        	}
        });
        
        
    
        $('#edit_btn').on('click', function() {
            var fName = $("<input type='text' id='fieldname' class='fieldname' />");
            $("#fieldname").remove();
            $(".nome_bd_cell").append(fName);
            $("#fieldname").val($('#nome_bd').html());
            $("#nome_bd").hide();
            
            var fTel = $("<input type='number' id='fieldtel' class='fieldtel' />");
            $("#fieldtel").remove();
            $(".telefone_bd_cell").append(fTel);
            $("#fieldtel").val($('#telefone_bd').html());
            $("#telefone_bd").hide();
            $('#fieldtel').focus();
            
            $("#edit_btn").hide();
            $(".ok").show("fast");
            
            inputChar();
            
        });
        
        
        
        $("#ok").on("click", function() {
            var id_bd = $("#id_bd").html();
            var fieldname = $("#fieldname").val();
            var fieldname_old = $("#autocomplete").val();
            var fieldtel = $("#fieldtel").val();
            
        	if(fieldname) {
                $.ajax({
            		url: "save.php",
            		type: "POST",
            		data: {
            			type:7,
            			id_bd: id_bd,
            			fieldname: fieldname,
            			fieldname_old: fieldname_old,
            			fieldtel: fieldtel
            		},
            		cache: false,
            		success: function(dataResult){
            		    var obj = JSON.parse(dataResult);
            		    $(".tooltip").tooltip("hide");
        				if(obj.statusCode==200){
        				    $("#error_cliente").hide();
        				    $("#success_cliente").hide();
        				    $("#success_cliente").slideDown("fast");
        					$("#success_cliente").html("CLIENTE EDITADO!");
        					
                            setTimeout(() => {
                                $( "#success_cliente" ).slideUp( "fast" );
                            }, "4000");

        					
        					var index = availableClientes.indexOf(fieldname_old);
        					availableClientes.splice(index, 1);
        					availableClientes.push(fieldname);
        					
        					$("#autocomplete").val(fieldname);
        					$(".container_dados_cliente").fadeIn( "fast" );
        					$(".container_compra").fadeIn( "fast" );
        					
        					$(".ok").hide();
        					$("#edit_btn").show("fast");
        					
                            $("#nome_bd").html($("#fieldname").val());
                            $("#fieldname").remove();
                            $("#nome_bd").show();
                            
                            $("#telefone_bd").html($("#fieldtel").val());
                            $("#fieldtel").remove();
                            $("#telefone_bd").show();
        					
        				}
        				else if(obj.statusCode==400){
        					$("#success_cliente_top").hide();
        					$("#error_cliente_top").hide();
        					$("#error_cliente_top").slideDown("fast");
        					$("#error_cliente_top").html("CLIENTE JÁ EXISTENTE! Escreva um nome diferente.");

                            setTimeout(() => {
                                $( "#error_cliente_top" ).slideUp( "fast" );
                            }, "4000");

        					$("#fieldname").focus();
        				}
        				else if(obj.statusCode==304){
        					$("#success_cliente").hide();
        					$("#error_cliente").hide();
        					$("#error_cliente").slideDown("fast");
        					$("#error_cliente").html("NADA MUDOU!");
        					
        					setTimeout(() => {
                                $( "#error_cliente" ).slideUp( "fast" );
                            }, "4000");
                            
        					$(".ok").hide();
        					$("#edit_btn").show("fast");
        					
                            $("#nome_bd").html($("#fieldname").val());
                            $("#fieldname").remove();
                            $("#nome_bd").show();
                            
                            $("#telefone_bd").html($("#fieldtel").val());
                            $("#fieldtel").remove();
                            $("#telefone_bd").show();
        				
        				
        				
            		    } else if(obj.statusCode==500){
    						$("#success_cliente").hide("slow");
    						$("#error_cliente").hide("slow");
    						$("#error_cliente").slideDown("slow");
    						$('#error_cliente').html('ERRO DE CONEXÃO!');
    						
            				setTimeout(() => {
                                $( "#error_cliente" ).slideUp( "slow" );
                            }, "4000");         						

        				}
        				
        				
        				
            		},
        	    
                    beforeSend: function(){
                        $(".loader").css({display:"block"});
                    }
              
                }).done(function() {
                    $(".loader").css({display:"none"});
                });
                

        	    
        	} else {
        	    $("#success_cliente").hide();
        	    $("#error_cliente").hide();
        		$("#error_cliente").slideDown("fast");
        		$("#error_cliente").html("PREENCHA O NOME DO CLIENTE!");
        		
                setTimeout(() => {
                    $( "#error_cliente" ).slideUp( "fast" );
                }, "4000");

        		$("#fieldname").focus();
        	}
        	
        })
        
        
        $("#btn_add_user").on("click", function() {
            var fielduser = $("#add_user").val();
            var fieldemail = $("#add_email").val();
            var fieldsenha = $("#add_senha").val();
            var fieldstatus = $("#add_status").val();
            
            function validateEmail(email) {
                const regex = /^[\w-]+(\.[\w-]+)*@([\w-]+\.)+[a-zA-Z]{2,7}$/;
                return regex.test(email);
            }
            
        	if(fielduser && fieldsenha && fieldstatus) {
        	    
        	    if (validateEmail(fieldemail)) {
                    $.ajax({
                		url: "save.php",
                		type: "POST",
                		data: {
                			type:9,
                			fielduser: fielduser,
                			fieldemail: fieldemail,
                			fieldsenha: fieldsenha,
                			fieldstatus: fieldstatus
                		},
                		cache: false,
                		success: function(dataResult){
                		    var obj = JSON.parse(dataResult);
                            $(".tooltip").tooltip("hide");
            				if(obj.statusCode==200){
            				    $("#error_user_modal").hide();
            				    
            				    //$("#success_user_modal").hide();
            				    $("#success_user_modal").slideDown("fast");
            					$("#success_user_modal").html("USUÁRIO INSERIDO!");
            					
                                setTimeout(() => {
                                    $( "#success_user_modal" ).slideUp( "fast" );
                                    $("#close_add").click();
                                    
                                }, "1000");
            					
            					$(".container_usuarios").fadeIn( "fast" );
            					
            				}
            				else if(obj.statusCode==400){
            					$("#success_user_modal").hide();
            					$("#error_user_modal").hide();
            					$("#error_user_modal").slideDown("fast");
            					$("#error_user_modal").html("USUÁRIO JÁ EXISTENTE! Escreva um nome diferente.");
    
                                setTimeout(() => {
                                    $( "#error_user_modal" ).slideUp( "fast" );
                                }, "4000");
    
            				
            				
            				
                    		} else if(obj.statusCode==500){
        						$("#success_user_modal").hide("slow");
        						$("#error_user_modal").hide("slow");
        						$("#error_user_modal").slideDown("slow");
        						$('#error_user_modal').html('ERRO DE CONEXÃO!');
        						
                				setTimeout(() => {
                                    $( "#error_user_modal" ).slideUp( "slow" );
                                }, "4000");         						
    
            				}
            				
            				
            				
            				
            				
            				
    
                		},
            	    
                        beforeSend: function(){
                            $(".loader").css({display:"block"});
                        }
                  
                    }).done(function() {
                        $(".loader").css({display:"none"});
                        $("#usuarios").click();
                    });
                    
            	} else {
                	    $("#success_user_modal").hide();
            		    $("#error_user_modal").hide();
            			$("#error_user_modal").slideDown("fast");
            			$("#error_user_modal").html("FORMATO DE E-MAIL INVÁLIDO!");
                		
                        setTimeout(() => {
                            $( "#error_user_modal" ).slideUp( "fast" );
                        }, "4000");
        
                		$("#add_email").focus();
                	}
                	
                } else {
                    
            	    $("#success_user_modal").hide();
            	    $("#error_user_modal").hide();
            		$("#error_user_modal").slideDown("fast");
            		$("#error_user_modal").html("PREENCHA TODOS OS CAMPOS!");
            		
                    setTimeout(() => {
                        $( "#error_user_modal" ).slideUp( "fast" );
                    }, "4000");
        	}
        	
        })
        
        
        //ADICIONAR PRODUTO
        $("#btn_add_produto").on("click", function() {
            var field_descricao = $("#add_descricao").val();
            var field_valor_compra = $("#add_valor_compra").val();
            var field_valor_venda = $("#add_valor_venda").val();
            
        	if(field_descricao && field_valor_compra && field_valor_venda) {
                    $.ajax({
                		url: "save.php",
                		type: "POST",
                		data: {
                			type:36,
                			fielddescricao: field_descricao,
                			fieldvalorcompra: field_valor_compra,
                			fieldvalorvenda: field_valor_venda
                		},
                		cache: false,
                		success: function(dataResult){
                		    var obj = JSON.parse(dataResult);
                		    
                		    //alert(obj.statusCode);
                		    
                            $(".tooltip").tooltip("hide");
            				if(obj.statusCode==200){
            				    $("#error_produto_modal").hide();
            				    $("#success_produto_modal").slideDown("fast");
            					$("#success_produto_modal").html("PRODUTO INSERIDO!");
            					
                                setTimeout(() => {
                                    $( "#add_descricao" ).val('');
                                    $( "#add_valor_compra" ).val('');
                                    $( "#add_valor_venda" ).val('');
                                    $( "#success_produto_modal" ).slideUp( "fast" );
                                    //$("#close_modal").click();
                                    
                                }, "1000");
            					
            				}
            				else if(obj.statusCode==400){
            					$("#success_produto_modal").hide();
            					$("#error_produto_modal").hide();
            					$("#error_produto_modal").slideDown("fast");
            					$("#error_produto_modal").html("PRODUTO JÁ EXISTENTE!");
    
                                setTimeout(() => {
                                    $( "#error_produto_modal" ).slideUp( "fast" );
                                }, "4000");
    
            		
            				
            				
                    		} else if(obj.statusCode==500){
        						$("#success_produto_modal").hide("slow");
        						$("#error_produto_modal").hide("slow");
        						$("#error_produto_modal").slideDown("slow");
        						$('#error_produto_modal').html('ERRO DE CONEXÃO!');
        						
                				setTimeout(() => {
                                    $( "#error_produto_modal" ).slideUp( "slow" );
                                }, "4000");         						
    
            				}
            				
                		},
            	    
                        beforeSend: function(){
                            $(".loader").css({display:"block"});
                        }
                  
                    }).done(function() {
                        $(".loader").css({display:"none"});
                        
                        carrega_produtos();
                        
                    });
                    

                } else {
            	    $("#success_produto_modal").hide();
            	    $("#error_produto_modal").hide();
            		$("#error_produto_modal").slideDown("fast");
            		$("#error_produto_modal").html("PREENCHA TODOS OS CAMPOS!");
            		
                    setTimeout(() => {
                        $( "#error_produto_modal" ).slideUp( "fast" );
                    }, "4000");
        	}
        	
        });
        
        
        
        $(".plus_add_produto").on("click", function() {
            setTimeout(() => {
                $("#add_descricao").focus();
            }, "750");
            
            bs5ShowModal("ModalAddProduto");
            
            $("#carregamentos_produtos").html("Carregando...");
            $('#add_descricao').val('');
            $('#add_valor_compra').val('');
            $('#add_valor_venda').val('');
            
            carrega_produtos();
            
        });
        
        
        function adicionaArmazem() {
            bs5HideModal("ModalArmazem");
            
            $("#img_milho").click();
        }

        function adicionaDeposito() {
            bs5HideModal("ModalDeposito");
            
            $("#caminhao").click();
        }
        
        function adicionaProduto() {
            bs5HideModal("ModalProdutos");
            
            $(".plus_add_produto").click();
        };
        
        
    
        $(".plus_add_user").on("click", function() {
            $("#add_user").val("");
            $("#add_email").val("");
            $("#add_senha").val("");
            
            setTimeout(() => {
                $("#add_user").focus();
            }, "750");

        });
        
        
        
        $("#img_deposito_cliente").on("click", function() {
            $.ajax({
        	    url: "save.php",
        		type: "POST",
        		data: {
        			type:17
        		},
        		cache: false,
        		success: function(dataResult){
        		    const obj = JSON.parse(dataResult);
        		    $(".tooltip").tooltip("hide");
        		    bs5ShowModal("ModalDeposito");
        		    
        		    $(".dados_bd_deposito").html('<div class="divTabela_bd"><div class="divTableHeading_acesso divDados_bd_deposito"><div class="divTableRow"><div class="divTableHead center">QTE</div><div class="divTableHead cell_desc_produto center">PRODUTO</div><div class="divTableHead center">VLR VENDA</div></div></div>');
                    
                    var qtd_produtos = 0;
                    var key_produtos;
                    for(key_produtos in obj) {
                        if(obj.hasOwnProperty(key_produtos)) {
                            qtd_produtos++;
                      }
                    }
                    
                    if (qtd_produtos == 1 ) {
        			    $(".dados_bd_deposito").html('<div class="center"><button type="button" onclick="adicionaDeposito()" class="btn btn-primary">Adicionar Depósito</button></center>');

        			} else {
                        for(p=0; p<qtd_produtos-1; p++) {
                            let valor_venda = parseFloat(obj[p]["valor_venda"]).toFixed(2);
    
                            $(".divDados_bd_deposito").append('<div class="divTableRow"><div class="divTableCell center">'+obj[p]["qte"]+'</div><div class="divTableCell center">'+obj[p]["descricao_produto"]+'</div><div class="divTableCell center">'+valor_venda+'</div></div>');
                        }
                        
                        $(".divDados_bd_deposito").append('</div>');
        			}
                    
        		},
    	    
                beforeSend: function(){
                    $(".loader").css({display:'block'});
                }
          
            }).done(function() {
                $(".loader").css({display:'none'});
            });
            
            return false;
        });
        
        
        
        $("#img_deposito").on("click", function() {
            $("#img_deposito_cliente").click();
        });
        
        
        
        $("#ok_venda").on("click", function() {
            var nome_cliente = $("#autocomplete").val();
            var select_qte = $("#select_qte").val();
            var select = document.getElementById("select_produtos");
            var select_produtos = select.options[select.selectedIndex].id;
            
            var select_desconto = $(".form-select-desconto").val();
            
            if (select_desconto == "Desconto") { select_desconto = "0"; }

            if (!select_qte) {
                $("#success_cliente").hide();
			    $("#error_cliente").hide();
			    $("#warning_cliente").hide();
			    $("#error_cliente").slideDown("fast");
				$("#error_cliente").html('SELECIONE A QUANTIDADE!');
				
				$("#select_qte").focus();
				
				setTimeout(() => {
                    $( "#error_cliente" ).slideUp( "fast" );
                }, "4000");
				
				
			} else if (!select_produtos) {
                $("#success_cliente").hide();
			    $("#error_cliente").hide();
			    $("#warning_cliente").hide();
			    $("#error_cliente").slideDown("fast");
				$("#error_cliente").html('SELECIONE O PRODUTO!');
				
				$("#select_produtos").focus();
				
	            setTimeout(() => {
                    $( "#error_cliente" ).slideUp( "fast" );
                }, "4000");
                            
            } else {

                $.ajax({
            	    url: "save.php",
            		type: "POST",
            		data: {
            			type:19,
            			nome_cliente: nome_cliente,
            			select_qte: select_qte,
                		select_produtos: select_produtos,
                		select_desconto : select_desconto
            		},
            		cache: false,
            		success: function(dataResult){
            		    const obj = JSON.parse(dataResult);
                        $(".tooltip").tooltip("hide");
    		            if(obj.statusCode==200) {
        			        $("#error_cliente").hide();
        				    $("#success_cliente").hide();
        				    $("#warning_cliente").hide();
        				    $("#success_cliente").slideDown("fast");

        					let texto_max_id = 'VENDA Nº ';
        				    texto_max_id += obj.max_id;
        				    texto_max_id += ' REALIZADA!';
        				    
        					$("#success_cliente").html(texto_max_id);
        					
                            setTimeout(() => {
                                $( "#success_cliente" ).slideUp( "fast" );
                            }, "4000");
        					
                            vendas_recentes_avista(nome_cliente);
                            //vendas_recentes_fiado(nome_cliente);
                            //popula_produtos();
        					
    
        				} else if(obj.statusCode==400) {
        			        $("#success_cliente").hide();
        				    $("#error_cliente").hide();
        				    $("#warning_cliente").hide();
        				    $("#error_cliente").slideDown("fast");
        				    
        				    let texto_qte_menor = 'VENDA NÃO REALIZADA! Só tem ';
        				    texto_qte_menor += obj.sql_checa_deposito_qte;
        				    
        				    if (obj.sql_checa_deposito_qte == 1) {
        				        texto_qte_menor += ' unidade.';
        				    } else { 
        				        texto_qte_menor += ' unidades.'; 
        				    }
        				    
        					$("#error_cliente").html(texto_qte_menor);
        					
                            setTimeout(() => {
                                $( "#error_cliente" ).slideUp( "fast" );
                            }, "4000");
        					
    
        				} else if(obj.statusCode==203) {
        			        $("#success_cliente").hide();
        				    $("#error_cliente").hide();
        				    $("#warning_cliente").hide();
        				    $("#error_cliente").slideDown("fast");
        					$("#error_cliente").html('Depósito ZERADO! VENDA NÃO REALIZADA!');
        					
                            setTimeout(() => {
                                $( "#error_cliente" ).slideUp( "fast" );
                            }, "4000");
                            
                            
        					
        				} else if(obj.statusCode==500){
    						$("#success_cliente").hide("slow");
    						$("#error_cliente").hide("slow");
    						$("#error_cliente").slideDown("slow");
    						$('#error_cliente').html('ERRO DE CONEXÃO!');
    						
            				setTimeout(() => {
                                $( "#error_cliente" ).slideUp( "slow" );
                            }, "4000");    				
    
            			}
            			
    		    
            		},
        	    
                    beforeSend: function(){
                        $(".loader").css({display:'block'});
                    }
              
                }).done(function() {
                    $(".loader").css({display:'none'});
                });
                    
                return false;
            }
        });
        
        
        
        $("#ok_fiado").on("click", function() {
            var nome_cliente = $("#autocomplete").val();
            var select_qte = $("#select_qte").val();
            var select = document.getElementById("select_produtos");
            var select_produtos = select.options[select.selectedIndex].id;
            
            var select_desconto = $(".form-select-desconto").val();
            
            if (select_desconto == "Desconto") { select_desconto = "0"; }

            if (!select_qte) {
                $("#success_cliente").hide();
			    $("#error_cliente").hide();
			    $("#warning_cliente").hide();
			    $("#error_cliente").slideDown("fast");
				$("#error_cliente").html('SELECIONE A QUANTIDADE!');
				
				$("#select_qte").focus();
				
				setTimeout(() => {
                    $( "#error_cliente" ).slideUp( "fast" );
                }, "4000");
				
				
			} else if (!select_produtos) {
                $("#success_cliente").hide();
			    $("#error_cliente").hide();
			    $("#warning_cliente").hide();
			    $("#error_cliente").slideDown("fast");
				$("#error_cliente").html('SELECIONE O PRODUTO!');
				
				$("#select_produtos").focus();
				
	            setTimeout(() => {
                    $( "#error_cliente" ).slideUp( "fast" );
                }, "4000");
                            
            } else {

                $.ajax({
            	    url: "save.php",
            		type: "POST",
            		data: {
            			type:20,
            			nome_cliente: nome_cliente,
            			select_qte: select_qte,
                		select_produtos: select_produtos,
                		select_desconto : select_desconto
            		},
            		cache: false,
            		success: function(dataResult){
            		    const obj = JSON.parse(dataResult);
                        $(".tooltip").tooltip("hide");
    		            if(obj.statusCode==200) {
        			        $("#error_cliente").hide();
        				    $("#warning_cliente").hide();
        				    $("#success_cliente").hide();
        				    $("#warning_cliente").slideDown("fast");

        					let texto_max_id = 'VENDA FIADO Nº ';
        				    texto_max_id += obj.max_id;
        				    texto_max_id += ' REALIZADA!';
        				    
        					$("#warning_cliente").html(texto_max_id);
        					
                            setTimeout(() => {
                                $( "#warning_cliente" ).slideUp( "fast" );
                            }, "4000");
        					
                            //vendas_recentes_avista(nome_cliente);
                            vendas_recentes_fiado(nome_cliente);
                            //popula_produtos();
        					
    
        				} else if(obj.statusCode==400) {
        			        $("#success_cliente").hide();
        			        $("#warning_cliente").hide();
        				    $("#error_cliente").hide();
        				    $("#error_cliente").slideDown("fast");
        				    
        				    let texto_qte_menor = 'VENDA FIADO NÃO REALIZADA! Só tem ';
        				    texto_qte_menor += obj.sql_checa_deposito_qte;
        				    
        				    if (obj.sql_checa_deposito_qte == 1) {
        				        texto_qte_menor += ' unidade.';
        				    } else { 
        				        texto_qte_menor += ' unidades.'; 
        				    }
        				    
        				    
        					$("#error_cliente").html(texto_qte_menor);
        					
                            setTimeout(() => {
                                $( "#error_cliente" ).slideUp( "fast" );
                            }, "4000");
        					
    
        				} else if(obj.statusCode==203) {
        			        $("#success_cliente").hide();
        			        $("#warning_cliente").hide();
        				    $("#error_cliente").hide();
        				    $("#error_cliente").slideDown("fast");
        					$("#error_cliente").html('Depósito ZERADO! VENDA FIADO NÃO REALIZADA!');
        					
                            setTimeout(() => {
                                $( "#error_cliente" ).slideUp( "fast" );
                            }, "4000");
        					
        					
        					
    
        				} else if(obj.statusCode==500){
    						$("#success_cliente").hide("slow");
    						$("#error_cliente").hide("slow");
    						$("#error_cliente").slideDown("slow");
    						$('#error_cliente').html('ERRO DE CONEXÃO!');
    						
            				setTimeout(() => {
                                $( "#error_cliente" ).slideUp( "slow" );
                            }, "4000");    				
    
            			}
            			
            			
    		    
            		    
            		},
        	    
                    beforeSend: function(){
                        $(".loader").css({display:'block'});
                    }
              
                }).done(function() {
                    $(".loader").css({display:'none'});
                });
                
                return false;
            }
        });
        
        
        
        function editaUser(id) {
            var fUser = $("<input type='text' id='fielduser" + id + "' onKeyUp='this.value = this.value.toLowerCase()' class='fielduser center' />");
            $("#fielduser" + id).remove();
            $(".usuario_bd" + id).append(fUser);
            $("#fielduser" + id).val($('#usuario_bd' + id).text());
            $("#usuario_bd" + id).text('');
            
            var fEmail = $("<input type='text' id='fieldemail" + id + "' onKeyUp='this.value = this.value.toLowerCase()' class='fieldemail center' />");
            $("#fieldemail" + id).remove();
            $(".email_bd" + id).append(fEmail);
            $("#fieldemail" + id).val($('#email_bd' + id).text());
            $("#email_bd" + id).text('');
            
            var fSenha = $("<input type='text' id='fieldsenha" + id + "' onKeyUp='this.value = this.value.toLowerCase()' class='fieldsenha center' />");
            $("#fieldsenha" + id).remove();
            $(".senha_bd" + id).append(fSenha);
            $("#fieldsenha" + id).val($('#senha_bd' + id).text());
            $("#senha_bd" + id).text('');
            
            var fStatus = $("<select id='fieldstatus" + id + "' class='select_add_status center'><option value='1'>1</option><option value='2'>2</option><option value='3'>3</option></select />");
            $("#fieldstatus" + id).remove();
            $(".status_bd" + id).append(fStatus);
            $("#fieldstatus" + id).val($('#status_bd' + id).text());
            $("#status_bd" + id).text('');
    
            $("#edit_btn_user" + id).hide();
            $("#ok_user" + id).show('fast');
            
            $("#fielduser"+id).focus();
            
            inputChar();
        };


        function okUser(id) {
            var fielduser = $("#fielduser"+id).val();
            var fieldemail = $("#fieldemail"+id).val();
            var fieldsenha = $("#fieldsenha"+id).val();
            var fieldstatus = $("#fieldstatus"+id).val();
            
            function validateEmail(email) {
                const regex = /^[\w-]+(\.[\w-]+)*@([\w-]+\.)+[a-zA-Z]{2,7}$/;
                return regex.test(email);
            }
                
        	if(fielduser && fieldemail && fieldsenha) {
            	    
            	if(validateEmail(fieldemail)){
            	    
                    $.ajax({
                		url: "save.php",
                		type: "POST",
                		data: {
                			type:8,
                			id_bd: id,
                			fielduser: fielduser,
                			fieldemail: fieldemail,
                			fieldsenha: fieldsenha,
                			fieldstatus: fieldstatus
                		},
                		cache: false,
                		success: function(dataResult){
                		    var obj = JSON.parse(dataResult);
                            $(".tooltip").tooltip("hide");
            				if((obj.statusCode==200)||(obj.statusCode==203)){
            				    $("#error_usuario").hide();
            				    $("#success_usuario").hide();
            				    $("#success_usuario").slideDown("fast");
            					$("#success_usuario").html('USUÁRIO EDITADO!');
            					
                                setTimeout(() => {
                                    $( "#success_usuario" ).slideUp( "fast" );
                                }, "4000");
            					
            					$(".container_usuarios").fadeIn( "fast" );
            					
            					$("#ok_user"+id).hide();
            					$("#edit_btn_user"+id).show("fast");
            					
                                $("#usuario_bd"+id).html($("#fielduser"+id).val());
                                $("#fielduser"+id).remove();
                                $("#usuario_bd"+id).show();
                                
                                $("#email_bd"+id).html($("#fieldemail"+id).val());
                                $("#fieldemail"+id).remove();
                                $("#email_bd"+id).show();
                                
                                $("#senha_bd"+id).html($("#fieldsenha"+id).val());
                                $("#fieldsenha"+id).remove();
                                $("#senha_bd"+id).show();
                                
                                $("#status_bd"+id).html($("#fieldstatus"+id).val());
                                $("#fieldstatus"+id).remove();
                                $("#status_bd"+id).show();
                                
            	                if(obj.statusCode==203) {
            	                    bs5ShowModal("ModalRelogin");
            	                    
            	                    setTimeout(() => {
                                        $("#sair_relogin").click();
                                    }, "2000");
                                }
    
            				}
            				else if(obj.statusCode==400){
            					$("#success_usuario").hide();
            					$("#error_usuario").hide();
            					$("#error_usuario").slideDown("fast");
            					$("#error_usuario").html('USUÁRIO JÁ EXISTENTE! Escreva um nome diferente.');
    
                                setTimeout(() => {
                                    $( "#error_usuario" ).slideUp( "fast" );
                                }, "4000");
    
            					$("#fielduser"+id).focus();
            				}
            				else if(obj.statusCode==304){
            					$("#success_usuario").hide();
            					$("#error_usuario").hide();
            					$("#error_usuario").slideDown("fast");
            					$("#error_usuario").html('NADA MUDOU!');
            					
            					setTimeout(() => {
                                    $( "#error_usuario" ).slideUp( "fast" );
                                }, "4000");

            					$("#ok_user"+id).hide();
            					$("#edit_btn_user"+id).show("fast");
            					
                                $("#usuario_bd"+id).html($("#fielduser"+id).val());
                                $("#fielduser"+id).remove();
                                $("#usuario_bd"+id).show();
                                
                                $("#email_bd"+id).html($("#fieldemail"+id).val());
                                $("#fieldemail"+id).remove();
                                $("#email_bd"+id).show();
                                
                                $("#senha_bd"+id).html($("#fieldsenha"+id).val());
                                $("#fieldsenha"+id).remove();
                                $("#senha_bd"+id).show();
                                
                                $("#status_bd"+id).html($("#fieldstatus"+id).val());
                                $("#fieldstatus"+id).remove();
                                $("#status_bd"+id).show();
                                
            				
            				    
            				} else if(obj.statusCode==500){
        						$("#success_usuario").hide("slow");
        						$("#error_usuario").hide("slow");
        						$("#error_usuario").slideDown("slow");
        						$('#error_usuario').html('ERRO DE CONEXÃO!');
        						
                				setTimeout(() => {
                                    $( "#error_usuario" ).slideUp( "slow" );
                                }, "4000");    				
    
            			    }
            				
            				
            				
            				
            				
            				
            				
            				
            				
            				
                		},
            	    
                        beforeSend: function(){
                            $(".loader").css({display:"block"});
                        }

                    }).done(function() {
                        $(".loader").css({display:"none"});
                    });
                    

            	} else {
            	    $("#success_usuario").hide();
        		    $("#error_usuario").hide();
        			$("#error_usuario").slideDown("fast");
        			$("#error_usuario").html('FORMATO DE E-MAIL INVÁLIDO!');
            		
                    setTimeout(() => {
                        $( "#error_usuario" ).slideUp( "fast" );
                    }, "4000");
    
            		$("#fieldemail"+id).focus();
            	}
            	    
            } else {
        	    $("#success_usuario").hide();
        	    $("#error_usuario").hide();
        		$("#error_usuario").slideDown("fast");
        		$("#error_usuario").html('PREENCHA TODOS OS CAMPOS!');
        		
                setTimeout(() => {
                    $( "#error_usuario" ).slideUp( "fast" );
                }, "4000");
                
        	}

        }
        
        
        
        function editaDados() {
            var fUser = $("<input type='text' id='fielduser' onKeyUp='this.value = this.value.toLowerCase()' class='fielduser center' />");
            $("#fielduser").remove();
            $(".usuario_bd").append(fUser);
            $("#fielduser").val($('#usuario_bd').text());
            $("#usuario_bd").text('');
            
            var fEmail = $("<input type='text' id='fieldemail' onKeyUp='this.value = this.value.toLowerCase()' class='fieldemail center' />");
            $("#fieldemail").remove();
            $(".email_bd").append(fEmail);
            $("#fieldemail").val($('#email_bd').text());
            $("#email_bd").text('');
            
            var fSenha = $("<input type='text' id='fieldsenha' onKeyUp='this.value = this.value.toLowerCase()' class='fieldsenha center' />");
            $("#fieldsenha").remove();
            $(".senha_bd").append(fSenha);
            $("#fieldsenha").val($('#senha_bd').text());
            $("#senha_bd").text('');
            
            <? if ($_SESSION["status_brabopv"] > 2) { ?> var disabled = ""; <? } else { ?> var disabled = ' disabled '; <? } ?>
            
            var fStatus = $("<select id='fieldstatus'"+ disabled + "class='select_add_status center'><option value='1'>1</option><option value='2'>2</option><option value='3'>3</option></select />");
            $("#fieldstatus").remove();
            $(".status_bd").append(fStatus);
            $("#fieldstatus").val($('#status_bd').text());
            $("#status_bd").text('');
    
            $("#edit_btn_user").hide();
            $("#ok_user").show('fast');
            $("#fielduser").focus();
            

            $('.hiddenText').hide();
            inputChar();
        };
        

        
        function okDados() {
            var fielduser = $("#fielduser").val();
            var fieldemail = $("#fieldemail").val();
            var fieldsenha = $("#fieldsenha").val();
            var fieldstatus = $("#fieldstatus").val();

            function validateEmail(email) {
                const regex = /^[\w-]+(\.[\w-]+)*@([\w-]+\.)+[a-zA-Z]{2,7}$/;
                return regex.test(email);
            }
                
        	if(fielduser && fieldemail && fieldsenha) {
            	    
            	if(validateEmail(fieldemail)){
            	    
                    $.ajax({
                		url: "save.php",
                		type: "POST",
                		data: {
                			type:12,
                			fielduser: fielduser,
                			fieldemail: fieldemail,
                			fieldsenha: fieldsenha,
                			fieldstatus: fieldstatus
                		},
                		cache: false,
                		success: function(dataResult){
                		    var obj = JSON.parse(dataResult);
                            $(".tooltip").tooltip("hide");
            				if((obj.statusCode==200)||(obj.statusCode==203)){
            				    $("#error_dados").hide();
            				    $("#success_dados").hide();
            				    $("#success_dados").slideDown("fast");
            					$("#success_dados").html('USUÁRIO EDITADO!');
            					
                                setTimeout(() => {
                                    $( "#success_dados" ).slideUp( "fast" );
                                }, "4000");
            					
            					$(".container_meus_dados").fadeIn( "fast" );
            					
            					$("#ok_user").hide();
            					$("#edit_btn_user").show("fast");
            					
                                $("#usuario_bd").html($("#fielduser").val());
                                $("#fielduser").remove();
                                $("#usuario_bd").show();
                                
                                $("#email_bd").html($("#fieldemail").val());
                                $("#fieldemail").remove();
                                $("#email_bd").show();
                                
                                $("#senha_bd").html($("#fieldsenha").val());
                                $("#fieldsenha").remove();
                                $("#senha_bd").show();
                                
                                $("#status_bd").html($("#fieldstatus").val());
                                $("#fieldstatus").remove();
                                $("#status_bd").show();
                                
            	                if(obj.statusCode==203) {
                                    bs5ShowModal("ModalRelogin");
                                    
                                    setTimeout(() => {
                                        $("#sair_relogin").click();
                                    }, "2000");
                                }
    
            				}
            				else if(obj.statusCode==400){
            					$("#success_dados").hide();
            					$("#error_dados").hide();
            					$("#error_dados").slideDown("fast");
            					$("#error_dados").html('USUÁRIO JÁ EXISTENTE! Escreva um nome diferente.');
    
                                setTimeout(() => {
                                    $( "#error_dados" ).slideUp( "fast" );
                                }, "4000");
    
            					$("#fielduser").focus();
            				}
            				else if(obj.statusCode==304){
            					$("#success_dados").hide();
            					$("#error_dados").hide();
            					$("#error_dados").slideDown("fast");
            					$("#error_dados").html('NADA MUDOU!');
            					
            					setTimeout(() => {
                                    $( "#error_dados" ).slideUp( "fast" );
                                }, "4000");

            					$("#ok_user").hide();
            					$("#edit_btn_user").show("fast");
            					
                                $("#usuario_bd").html($("#fielduser").val());
                                $("#fielduser").remove();
                                $("#usuario_bd").show();
                                
                                $("#email_bd").html($("#fieldemail").val());
                                $("#fieldemail").remove();
                                $("#email_bd").show();
                                
                                $("#senha_bd").html($("#fieldsenha").val());
                                $("#fieldsenha").remove();
                                $("#senha_bd").show();
                                
                                $("#status_bd").html($("#fieldstatus").val());
                                $("#fieldstatus").remove();
                                $("#status_bd").show();
            				
            				    
            				    
            				} else if(obj.statusCode==500){
        						$("#success_dados").hide("slow");
        						$("#error_dados").hide("slow");
        						$("#error_dados").slideDown("slow");
        						$('#error_dados').html('ERRO DE CONEXÃO!');
        						
                				setTimeout(() => {
                                    $( "#error_dados" ).slideUp( "slow" );
                                }, "4000");    				
    
            			    }
            				
            				
            				
            				
            				
            				
            				
            				
            				
                		},
            	    
                        beforeSend: function(){
                            $(".loader").css({display:"block"});
                        }
                          
                    }).done(function() {
                        $(".loader").css({display:"none"});
                    });
                    

            	} else {
            	    $("#success_dados").hide();
        		    $("#error_dados").hide();
        			$("#error_dados").slideDown("fast");
        			$("#error_dados").html('FORMATO DE E-MAIL INVÁLIDO!');
            		
                    setTimeout(() => {
                        $( "#error_dados" ).slideUp( "fast" );
                    }, "4000");
    
            		$("#fieldemail").focus();
            	}
            	    
            } else {
        	    $("#success_dados").hide();
        	    $("#error_dados").hide();
        		$("#error_dados").slideDown("fast");
        		$("#error_dados").html('PREENCHA TODOS OS CAMPOS!');
        		
                setTimeout(() => {
                    $( "#error_dados" ).slideUp( "fast" );
                }, "4000");
                
        	}

        }
        
        
        
        function editaClientes(id) {
            var fNome = $("<input type='text' id='fieldnome" + id + "' class='fieldnome center' />");
            $("#fieldnome" + id).remove();
            $(".nome_clientes_bd" + id).append(fNome);
            $("#fieldnome" + id).val($('#nome_clientes_bd' + id).text());
            $("#nome_clientes_bd" + id).text('');
            
            var fCpf = $("<input type='text' id='fieldcpf" + id + "' class='fieldcpf center' />");
            $("#fieldcpf" + id).remove();
            $(".cpf_clientes_bd" + id).append(fCpf);
            $("#fieldcpf" + id).val($('#cpf_clientes_bd' + id).text());
            $("#cpf_clientes_bd" + id).text('');
            
            var fTelefone = $("<input type='text' id='fieldtelefone" + id + "' class='fieldtelefone center' />");
            $("#fieldtelefone" + id).remove();
            $(".telefone_clientes_bd" + id).append(fTelefone);
            $("#fieldtelefone" + id).val($('#telefone_clientes_bd' + id).text());
            $("#telefone_clientes_bd" + id).text('');
    
            $("#edit_btn" + id).hide();
            $("#ok_clientes" + id).show('fast');
            
            $("#fieldnome"+id).focus();
            
            inputChar();
        };


        function okClientes(id) {
            var fieldnome = $("#fieldnome"+id).val();
            var fieldcpf = $("#fieldcpf"+id).val();
            var fieldtelefone = $("#fieldtelefone"+id).val();
                
        	if(fieldnome) {
                $.ajax({
            		url: "save.php",
            		type: "POST",
            		data: {
            			type:14,
            			id_bd: id,
            			fieldnome: fieldnome,
            			fieldcpf: fieldcpf,
            			fieldtelefone: fieldtelefone
            		},
            		cache: false,
            		success: function(dataResult){
            		    var obj = JSON.parse(dataResult);
                        $(".tooltip").tooltip("hide");
        				if(obj.statusCode==200){
            				var index = availableClientes.indexOf(obj.fieldname_old);
        					availableClientes.splice(index, 1);
        					availableClientes.push(fieldnome);
        				    
        				    $("#error_cliente_top").hide();
        				    $("#success_cliente_top").hide();
        				    $("#success_cliente_top").slideDown("fast");
        					$("#success_cliente_top").html('CLIENTE EDITADO!');
        					
                            setTimeout(() => {
                                $( "#success_cliente_top" ).slideUp( "fast" );
                            }, "4000");
        					
        					$(".container_clientes").fadeIn( "fast" );
        					
        					$("#ok_clientes"+id).hide();
        					$("#edit_btn"+id).show("fast");
        					
                            $("#nome_clientes_bd"+id).html($("#fieldnome"+id).val());
                            $("#fieldnome"+id).remove();
                            $("#nome_clientes_bd"+id).show();
                            
                            $("#cpf_clientes_bd"+id).html($("#fieldcpf"+id).val());
                            $("#fieldcpf"+id).remove();
                            $("#cpf_clientes_bd"+id).show();
                            
                            $("#telefone_clientes_bd"+id).html($("#fieldtelefone"+id).val());
                            $("#fieldtelefone"+id).remove();
                            $("#telefone_clientes_bd"+id).show();

        				} else if(obj.statusCode==400){
        					$("#success_cliente_top").hide();
        					$("#error_cliente_top").hide();
        					$("#error_cliente_top").slideDown("fast");
        					$("#error_cliente_top").html('CLIENTE JÁ EXISTENTE! Escreva um nome diferente.');

                            setTimeout(() => {
                                $( "#error_cliente_top" ).slideUp( "fast" );
                            }, "4000");

        					$("#fieldnome"+id).focus();
        				}
        				else if(obj.statusCode==304){
        					$("#success_cliente_top").hide();
        					$("#error_cliente_top").hide();
        					$("#error_cliente_top").slideDown("fast");
        					$("#error_cliente_top").html('NADA MUDOU!');
        					
        					setTimeout(() => {
                                $( "#error_cliente_top" ).slideUp( "fast" );
                            }, "4000");

        					$("#ok_clientes"+id).hide();
        					$("#edit_btn"+id).show("fast");

                            $("#nome_clientes_bd"+id).html($("#fieldnome"+id).val());
                            $("#fieldnome"+id).remove();
                            $("#nome_clientes_bd"+id).show();
                            
                            $("#cpf_clientes_bd"+id).html($("#fieldcpf"+id).val());
                            $("#fieldcpf"+id).remove();
                            $("#cpf_clientes_bd"+id).show();
                            
                            $("#telefone_clientes_bd"+id).html($("#fieldtelefone"+id).val());
                            $("#fieldtelefone"+id).remove();
                            $("#telefone_clientes_bd"+id).show();
                            
                            

        				} else if(obj.statusCode==500){
    						$("#success_cliente_top").hide("slow");
    						$("#error_cliente_top").hide("slow");
    						$("#error_cliente_top").slideDown("slow");
    						$('#error_cliente_top').html('ERRO DE CONEXÃO!');
    						
            				setTimeout(() => {
                                $( "#error_cliente_top" ).slideUp( "slow" );
                            }, "4000");    				

        			    }
        				
        				
        				
        				
        				
        				
        				
        				
        				
        				
            		},
        	    
                    beforeSend: function(){
                        $(".loader").css({display:"block"});
                    }
              
                }).done(function() {
                    $(".loader").css({display:"none"});
                });
                

            } else {
        	    $("#success_cliente_top").hide();
        	    $("#error_cliente_top").hide();
        		$("#error_cliente_top").slideDown("fast");
        		$("#error_cliente_top").html('PREENCHA O NOME!');
        		
                setTimeout(() => {
                    $( "#error_cliente_top" ).slideUp( "fast" );
                }, "4000");
                
                $("#fieldnome"+id).focus();
                
        	}

        }
        


        function verVenda(id) {
            var fieldid = id;

            $.ajax({
        	    url: "save.php",
        		type: "POST",
        		data: {
        			type:15,
        			fieldid: fieldid
        		},
        		cache: false,
        		success: function(dataResult){
        		    const obj = JSON.parse(dataResult);
        		    $(".tooltip").tooltip("hide");
        		    bs5ShowModal("ModalVendas");
        		    
        		    $(".vendas_inserted").html('<div class="divTabela_vendas_inserted"><div class="divTableHeading_acesso divVendas_inserted"><div class="divTableRow"><div class="divTableHead center gray">ID</div><div class="divTableHead center">QTE</div><div class="divTableHead cell_desc_produto center">PRODUTO</div><div class="divTableHead center">VLR COMP</div><div class="divTableHead center">VLR VENDA</div><div class="divTableHead center">DESC</div><div class="divTableHead center">TOTAL</div><div class="divTableHead cell_data_venda center">DATA</div></div>');
                    
                    var qtd_produtos = 0;
                    var key_produtos;
                    for(key_produtos in obj) {
                        if(obj.hasOwnProperty(key_produtos)) {
                            qtd_produtos++;
                      }
                    }
                    
                    $("#nome_cliente").html('VENDAS - ' + obj['nome']);
                    
                    for(p=0; p<qtd_produtos-1; p++) {
                        let id_venda = obj[p]["id_venda"];
                        let valor_compra = parseFloat(obj[p]["valor_compra"]).toFixed(2);
                        let valor_venda = parseFloat(obj[p]["valor_venda"]).toFixed(2);
                        let desconto = parseFloat(obj[p]["desconto"]).toFixed(2);
                        if (desconto == 0) { desconto = '-'; }
                        let data_venda = obj[p]["data_venda"];
                        let fiado_em = obj[p]["fiado_em"];
                        if (fiado_em) { fiado_em = " <span class='gray'>"+fiado_em+"</span>"; } else { fiado_em = ''; }
                        
                        let total = parseFloat(obj[p]["qte"]*obj[p]["valor_venda"]-obj[p]["desconto"]).toFixed(2);
                            
                        $(".divVendas_inserted").append('<div class="divTableRow"><div class="divTableCell center gray">'+id_venda+'</div><div class="divTableCell center">'+obj[p]["qte"]+'</div><div class="divTableCell center">'+obj[p]["descricao_produto"]+'</div><div class="divTableCell center">'+valor_compra+'</div><div class="divTableCell center">'+valor_venda+'</div><div class="divTableCell center">'+desconto+'</div><div class="divTableCell center">'+total+'</div><div class="divTableCell center">'+data_venda+' '+fiado_em+'</div>');
                    
                    }
                    
                    $(".divTabela_vendas_inserted").append('</div>');
                    
        		},
    	    
                beforeSend: function(){
                    $(".loader").css({display:'block'});
                }
          
            }).done(function() {
                $(".loader").css({display:'none'});
            });
            
            return false;
        }
        
        
        
        function verFiado(id) {
            var fieldid = id;

            $.ajax({
        	    url: "save.php",
        		type: "POST",
        		data: {
        			type:16,
        			fieldid: fieldid
        		},
        		cache: false,
        		success: function(dataResult){
        		    const obj = JSON.parse(dataResult);
        		    $(".tooltip").tooltip("hide");
        		    bs5ShowModal("ModalVendas");
        		    
        		    $(".vendas_inserted").html('<div class="divTabela_vendas_fiado_inserted"><div class="divTableHeading_acesso divVendas_inserted"><div class="divTableRow"><div class="divTableHead center gray">ID</div><div class="divTableHead center">QTE</div><div class="divTableHead cell_desc_produto center">PRODUTO</div><div class="divTableHead center">VLR VENDA</div><div class="divTableHead center">DESC</div><div class="divTableHead center">TOTAL</div><div class="divTableHead center">FIADO</div><div class="divTableHead center">PAGAR</div></div></div>');

                    var qtd_produtos = 0;
                    var key_produtos;
                    for(key_produtos in obj) {
                        if(obj.hasOwnProperty(key_produtos)) {
                            qtd_produtos++;
                      }
                    }
                    
                    $("#nome_cliente").html('FIADO - ' + obj['nome']);
                    
                    for(p=0; p<qtd_produtos-1; p++) {
                        let id_venda_fiado = obj[p]["id_venda_fiado"];
                        let valor_venda = parseFloat(obj[p]["valor_venda"]).toFixed(2);
                        let desconto = parseFloat(obj[p]["desconto"]).toFixed(2);
                        let total = parseFloat(obj[p]["qte"]*obj[p]["valor_venda"]-obj[p]["desconto"]).toFixed(2);
                            
                        $(".divVendas_inserted").append('<div class="divTableRow"><div class="divTableCell center gray">'+id_venda_fiado+'</div><div class="divTableCell center">'+obj[p]["qte"]+'</div><div class="divTableCell center">'+obj[p]["descricao_produto"]+'</div><div class="divTableCell center">'+valor_venda+'</div><div class="divTableCell center">'+desconto+'</div><div class="divTableCell center">'+total+'</div><div class="divTableCell center">'+obj[p]["data_venda"]+'</div><div class="divTableCell center"><img onclick="efetivaFiado('+obj[p]["id_venda_fiado"]+')" class="pagar" width="30px" src="images/pagar.gif" data-bs-original-title="Efetivar"></div></div>');
                    }
                    
                    $(".divTabela_vendas_fiado_inserted").append('</div>');
                    
        		},
    	    
                beforeSend: function(){
                    $(".loader").css({display:'block'});
                }
          
            }).done(function() {
                $(".loader").css({display:'none'});
            });
            
            return false;
        }
        
        
        function populaDesconto(valor) {
            $(".form-select-desconto").attr("disabled", false);
            $(".form-select-desconto").html('');
            var options = "<option selected hidden>Desconto</option>";
        
            // Trabalhar com centavos como inteiros
            var max = Math.floor(parseFloat(valor) * 100); // valor em centavos
            for (let i = 10; i <= max; i += 10) { // de 0.10 em 0.10
                var d_format = (i / 100).toFixed(2);
                options += '<option value="' + d_format + '">' + d_format.replace(".", ",") + '</option>';
            }
        
            $(".form-select-desconto").append(options);
        }



        function efetivaFiado(id_venda_fiado) {
            bs5ShowModal("ModalEfetivar");
            
            $('#id_venda_fiado').html(id_venda_fiado);
        }
        
        
        $("#efetivar_fiado").on("click", function() {
            var id_venda_fiado = $('#id_venda_fiado').html();
            
            $.ajax({
        	    url: "save.php",
        		type: "POST",
        		data: {
        			type:23,
        			id_venda_fiado: id_venda_fiado
        		},
        		cache: false,
        		success: function(dataResult){
        		    const obj = JSON.parse(dataResult);
        		    $(".tooltip").tooltip("hide");
                    if(obj.statusCode==200) {
                        bs5HideModal("ModalEfetivar");
                        
                        $('#clientes').click();
                        bs5HideModal("ModalVendas");
                        
                        $("#error_clientes").hide("slow");
						$("#success_clientes").hide("slow");
						$("#success_clientes").slideDown("slow");
						$('#success_clientes').html('FIADO Nº'+id_venda_fiado+' EFETIVADO!');
						
        				setTimeout(() => {
                            $( "#success_clientes" ).slideUp( "slow" );
                        }, "4000"); 
                    
                        
                    } else if(obj.statusCode==500){
						$("#success_clientes").hide("slow");
						$("#error_clientes").hide("slow");
						$("#error_clientes").slideDown("slow");
						$('#error_clientes').html('ERRO DE CONEXÃO!');
						
        				setTimeout(() => {
                            $( "#error_clientes" ).slideUp( "slow" );
                        }, "4000");    				

    			    }
                    
        		},
    	    
                beforeSend: function(){
                    $(".loader").css({display:'block'});
                }
          
            }).done(function() {
                $(".loader").css({display:'none'});
            });
            
            return false;
        });
        
        
        function excluiRacao(id_racao) {
            bs5ShowModal("ModalExcluiRacao");
            
            $('#id_racao').html(id_racao);
        }
        
        $("#excluirRacaoCriada").on("click", function() {
            var id_racao = $('#id_racao').html();
            $.ajax({
        	    url: "save.php",
        		type: "POST",
        		data: {
        			type:58,
        			id_racao: id_racao
        		},
        		cache: false,
        		success: function(dataResult){
        		    const obj = JSON.parse(dataResult);
                    $(".tooltip").tooltip("hide");
                    if(obj.statusCode==200) {
                        bs5HideModal("ModalExcluiRacao");

                        //busca rações_criadas
                		racoes_criadas();
                        
                        
                        $( "#success_racao" ).html("RAÇÃO Nº "+id_racao+ " EXCLUÍDA");
                        $( "#success_racao" ).hide();
                        $( "#success_racao" ).slideDown( "fast" );
                        
                        setTimeout(() => {
                            $( "#success_racao" ).slideUp( "fast" );
                        }, "8000");
                        
                        
                        
                    } else if(obj.statusCode==500){
						$("#success_racao").hide("slow");
						$("#error_racao").hide("slow");
						$("#error_racao").slideDown("slow");
						$('#error_racao').html('ERRO DE CONEXÃO!');
						
        				setTimeout(() => {
                            $( "#error_racao" ).slideUp( "slow" );
                        }, "4000");    				

    			    }
    			    
        		},
    	    
                beforeSend: function(){
                    $(".loader").css({display:'block'});
                }
      
            }).done(function() {
                $(".loader").css({display:'none'});
            });
            
            return false;
        });
        
        
        function excluiCarregamentoMilho(id_carregamento) {
            bs5ShowModal("ModalExcluiCarregamentoMilho");
            
            $('#id_exclui_carregamento_milho').html(id_carregamento);
        }
        
        function excluiCarregamentoSoja(id_carregamento) {
            bs5ShowModal("ModalExcluiCarregamentoSoja");
            
            $('#id_exclui_carregamento_soja').html(id_carregamento);
        }
        
        function excluiCarregamentoTrigo(id_carregamento) {
            bs5ShowModal("ModalExcluiCarregamentoTrigo");
            
            $('#id_exclui_carregamento_trigo').html(id_carregamento);
        }
        
        function excluiCarregamentoCalcario(id_carregamento) {
            bs5ShowModal("ModalExcluiCarregamentoCalcario");
            
            $('#id_exclui_carregamento_calcario').html(id_carregamento);
        }
        
        function excluiCarregamentoOleo(id_carregamento) {
            bs5ShowModal("ModalExcluiCarregamentoOleo");
            
            $('#id_exclui_carregamento_oleo').html(id_carregamento);
        }
        
        function excluiCarregamentoAcucar(id_carregamento) {
            bs5ShowModal("ModalExcluiCarregamentoAcucar");
            
            $('#id_exclui_carregamento_acucar').html(id_carregamento);
        }
        
        function excluiCarregamentoNucleo(id_carregamento) {
            bs5ShowModal("ModalExcluiCarregamentoNucleo");
            
            $('#id_exclui_carregamento_nucleo').html(id_carregamento);
        }
        
        function excluiProduto(id_carregamento) {
            bs5ShowModal("ModalExcluiProduto");
            
            $('#id_exclui_produto').html(id_carregamento);
        }
        
        
        function excluiDeposito(id_exclui_deposito) {
            bs5ShowModal("ModalExcluiDeposito");
            
            $('#id_exclui_deposito').html(id_exclui_deposito);
        }
        
        
        $("#excluirDeposito").on("click", function() {
            var id_exclui_deposito = $('#id_exclui_deposito').html();
            
            $.ajax({
        	    url: "save.php",
        		type: "POST",
        		data: {
        			type:70,
        			id_exclui_deposito: id_exclui_deposito
        		},
        		cache: false,
        		success: function(dataResult){
        		    const obj = JSON.parse(dataResult);
                    $(".tooltip").tooltip("hide");
                    if(obj.statusCode==200) {
                        $( "#success_deposito_modal" ).html("DEPÓSITO Nº "+id_exclui_deposito+ " EXCLUÍDO");
                        $( "#success_deposito_modal" ).hide();
                        $( "#success_deposito_modal" ).slideDown( "fast" );
                        
                        setTimeout(() => {
                            $( "#success_deposito_modal" ).slideUp( "fast" );
                        }, "8000");
                        
                        bs5HideModal("ModalExcluiDeposito");
                        
                        carrega_deposito();
                
                    } else if(obj.statusCode==500){
						$("#success_deposito_modal").hide("slow");
						$("#error_deposito_modal").hide("slow");
						$("#error_deposito_modal").slideDown("slow");
						$('#error_deposito_modal').html('ERRO DE CONEXÃO!');
						
        				setTimeout(() => {
                            $( "#error_deposito_modal" ).slideUp( "slow" );
                        }, "4000");    				

    			    }
                    
        		},
    	    
                beforeSend: function(){
                    $(".loader").css({display:'block'});
                }
          
            }).done(function() {
                $(".loader").css({display:'none'});
            });
            
            return false;
        });
        
        
        
        $("#excluirProduto").on("click", function() {
            var id_exclui_produto = $('#id_exclui_produto').html();
            
            $.ajax({
        	    url: "save.php",
        		type: "POST",
        		data: {
        			type:67,
        			id_exclui_produto: id_exclui_produto
        		},
        		cache: false,
        		success: function(dataResult){
        		    const obj = JSON.parse(dataResult);
        		    $(".tooltip").tooltip("hide");
                    if(obj.statusCode==200) {
                        $("#success_produto_modal").html("PRODUTO Nº "+id_exclui_produto+ " EXCLUÍDO");
                        $( "#success_produto_modal" ).hide();
                        $( "#success_produto_modal" ).slideDown( "fast" );
                        
                        setTimeout(() => {
                            $( "#success_produto_modal" ).slideUp( "fast" );
                        }, "8000");
                        
                        bs5HideModal("ModalExcluiProduto");
                        
                        carrega_produtos();
                        
                        
                    } else if(obj.statusCode==500){
						$("#success_produto_modal").hide("slow");
						$("#error_produto_modal").hide("slow");
						$("#error_produto_modal").slideDown("slow");
						$('#error_produto_modal').html('ERRO DE CONEXÃO!');
						
        				setTimeout(() => {
                            $( "#error_produto_modal" ).slideUp( "slow" );
                        }, "4000");    				

    			    }
                    
                    
        		},
    	    
                beforeSend: function(){
                    $(".loader").css({display:'block'});
                }
          
            }).done(function() {
                $(".loader").css({display:'none'});
            });
            
            return false;
        });
        
        
        $("#excluirCarregamentoMilho").on("click", function() {
            var id_exclui_carregamento_milho = $('#id_exclui_carregamento_milho').html();
            //exclui_milho
            $.ajax({
        	    url: "save.php",
        		type: "POST",
        		data: {
        			type:60,
        			id_exclui_carregamento: id_exclui_carregamento_milho
        		},
        		cache: false,
        		success: function(dataResult){
        		    const obj = JSON.parse(dataResult);
                    $(".tooltip").tooltip("hide");
                    if(obj.statusCode==200) {
                        $("#success_milho_modal").html("CARREGAMENTO Nº "+id_carregamento+ " EXCLUÍDO");
                        $( "#success_milho_modal" ).hide();
                        $( "#success_milho_modal" ).slideDown( "fast" );
                        
                        setTimeout(() => {
                            $( "#success_milho_modal" ).slideUp( "fast" );
                        }, "8000");
                        
                        bs5HideModal("ModalExcluiCarregamentoMilho");
                    
                        modal_carregamentos_milho();
                        atualiza_saco_milho();
                        
                        
                        
                        
                    } else if(obj.statusCode==500){
						$("#success_milho_modal").hide("slow");
						$("#error_milho_modal").hide("slow");
						$("#error_milho_modal").slideDown("slow");
						$('#error_milho_modal').html('ERRO DE CONEXÃO!');
						
        				setTimeout(() => {
                            $( "#error_milho_modal" ).slideUp( "slow" );
                        }, "4000");    				

    			    }
                    
        		},
    	    
                beforeSend: function(){
                    $(".loader").css({display:'block'});
                }
          
            }).done(function() {
                $(".loader").css({display:'none'});
            });
            
        });
        
        
        
        $("#excluirCarregamentoSoja").on("click", function() {
            var id_exclui_carregamento_soja = $('#id_exclui_carregamento_soja').html();
            //exclui_soja
            $.ajax({
        	    url: "save.php",
        		type: "POST",
        		data: {
        			type:60,
        			id_exclui_carregamento: id_exclui_carregamento_soja
        		},
        		cache: false,
        		success: function(dataResult){
        		    const obj = JSON.parse(dataResult);
                    $(".tooltip").tooltip("hide");
                    if(obj.statusCode==200) {
                        $("#success_soja_modal").html("CARREGAMENTO Nº "+id_carregamento+ " EXCLUÍDO");
                        $( "#success_soja_modal" ).hide();
                        $( "#success_soja_modal" ).slideDown( "fast" );
                        
                        setTimeout(() => {
                            $( "#success_soja_modal" ).slideUp( "fast" );
                        }, "8000");
                        
                        bs5HideModal("ModalExcluiCarregamentoSoja");
                    
                        modal_carregamentos_soja();
                        atualiza_saco_soja();
                        
                        
                        
                    } else if(obj.statusCode==500){
						$("#success_soja_modal").hide("slow");
						$("#error_soja_modal").hide("slow");
						$("#error_soja_modal").slideDown("slow");
						$('#error_soja_modal').html('ERRO DE CONEXÃO!');
						
        				setTimeout(() => {
                            $( "#error_soja_modal" ).slideUp( "slow" );
                        }, "4000");    				

    			    }
                    
        		},
    	    
                beforeSend: function(){
                    $(".loader").css({display:'block'});
                }
          
            }).done(function() {
                $(".loader").css({display:'none'});
            });
            
        });
        
        
        $("#excluirCarregamentoTrigo").on("click", function() {
            var id_exclui_carregamento_trigo = $('#id_exclui_carregamento_trigo').html();
            //exclui_trigo
            $.ajax({
        	    url: "save.php",
        		type: "POST",
        		data: {
        			type:60,
        			id_exclui_carregamento: id_exclui_carregamento_trigo
        		},
        		cache: false,
        		success: function(dataResult){
        		    const obj = JSON.parse(dataResult);
                    $(".tooltip").tooltip("hide");
                    if(obj.statusCode==200) {
                        $("#success_trigo_modal").html("CARREGAMENTO Nº "+id_carregamento+ " EXCLUÍDO");
                        $( "#success_trigo_modal" ).hide();
                        $( "#success_trigo_modal" ).slideDown( "fast" );
                        
                        setTimeout(() => {
                            $( "#success_trigo_modal" ).slideUp( "fast" );
                        }, "8000");
                        
                        bs5HideModal("ModalExcluiCarregamentoTrigo");
                    
                        modal_carregamentos_trigo();
                        atualiza_saco_trigo();
                        
                        
                        
                    } else if(obj.statusCode==500){
						$("#success_trigo_modal").hide("slow");
						$("#error_trigo_modal").hide("slow");
						$("#error_trigo_modal").slideDown("slow");
						$('#error_trigo_modal').html('ERRO DE CONEXÃO!');
						
        				setTimeout(() => {
                            $( "#error_trigo_modal" ).slideUp( "slow" );
                        }, "4000");    				

    			    }
                    
        		},
    	    
                beforeSend: function(){
                    $(".loader").css({display:'block'});
                }
          
            }).done(function() {
                $(".loader").css({display:'none'});
            });
            
        });
        
        
        $("#excluirCarregamentoCalcario").on("click", function() {
            var id_exclui_carregamento_calcario = $('#id_exclui_carregamento_calcario').html();
            //exclui_calcario
            $.ajax({
        	    url: "save.php",
        		type: "POST",
        		data: {
        			type:60,
        			id_exclui_carregamento: id_exclui_carregamento_calcario
        		},
        		cache: false,
        		success: function(dataResult){
        		    const obj = JSON.parse(dataResult);
                    $(".tooltip").tooltip("hide");
                    if(obj.statusCode==200) {
                        $("#success_calcario_modal").html("CARREGAMENTO Nº "+id_carregamento+ " EXCLUÍDO");
                        $( "#success_calcario_modal" ).hide();
                        $( "#success_calcario_modal" ).slideDown( "fast" );
                        
                        setTimeout(() => {
                            $( "#success_calcario_modal" ).slideUp( "fast" );
                        }, "8000");
                        
                        bs5HideModal("ModalExcluiCarregamentoCalcario");
                    
                        modal_carregamentos_calcario();
                        atualiza_saco_calcario();
                        
                        
                        
                    } else if(obj.statusCode==500){
						$("#success_calcario_modal").hide("slow");
						$("#error_calcario_modal").hide("slow");
						$("#error_calcario_modal").slideDown("slow");
						$('#error_calcario_modal').html('ERRO DE CONEXÃO!');
						
        				setTimeout(() => {
                            $( "#error_calcario_modal" ).slideUp( "slow" );
                        }, "4000");    				

    			    }
    			    
    			    
        		},
    	    
                beforeSend: function(){
                    $(".loader").css({display:'block'});
                }
          
            }).done(function() {
                $(".loader").css({display:'none'});
            });
            
        });
        
        $("#excluirCarregamentoOleo").on("click", function() {
            var id_exclui_carregamento_oleo = $('#id_exclui_carregamento_oleo').html();
            //exclui_oleo
            $.ajax({
        	    url: "save.php",
        		type: "POST",
        		data: {
        			type:60,
        			id_exclui_carregamento: id_exclui_carregamento_oleo
        		},
        		cache: false,
        		success: function(dataResult){
        		    const obj = JSON.parse(dataResult);
                    $(".tooltip").tooltip("hide");
                    if(obj.statusCode==200) {
                        $("#success_oleo_modal").html("CARREGAMENTO Nº "+id_carregamento+ " EXCLUÍDO");
                        $( "#success_oleo_modal" ).hide();
                        $( "#success_oleo_modal" ).slideDown( "fast" );
                        
                        setTimeout(() => {
                            $( "#success_oleo_modal" ).slideUp( "fast" );
                        }, "8000");
                        
                        bs5HideModal("ModalExcluiCarregamentoOleo");
                    
                        modal_carregamentos_oleo();
                        atualiza_saco_oleo();
                        
                    
                    
                    } else if(obj.statusCode==500){
						$("#success_oleo_modal").hide("slow");
						$("#error_oleo_modal").hide("slow");
						$("#error_oleo_modal").slideDown("slow");
						$('#error_oleo_modal').html('ERRO DE CONEXÃO!');
						
        				setTimeout(() => {
                            $( "#error_oleo_modal" ).slideUp( "slow" );
                        }, "4000");    				

    			    }
                    
        		},
    	    
                beforeSend: function(){
                    $(".loader").css({display:'block'});
                }
          
            }).done(function() {
                $(".loader").css({display:'none'});
            });
            
        });
        
        $("#excluirCarregamentoAcucar").on("click", function() {
            var id_exclui_carregamento_acucar = $('#id_exclui_carregamento_acucar').html();
            //exclui_acucar
            $.ajax({
        	    url: "save.php",
        		type: "POST",
        		data: {
        			type:60,
        			id_exclui_carregamento: id_exclui_carregamento_acucar
        		},
        		cache: false,
        		success: function(dataResult){
        		    const obj = JSON.parse(dataResult);
                    $(".tooltip").tooltip("hide");
                    if(obj.statusCode==200) {
                        $("#success_acucar_modal").html("CARREGAMENTO Nº "+id_carregamento+ " EXCLUÍDO");
                        $( "#success_acucar_modal" ).hide();
                        $( "#success_acucar_modal" ).slideDown( "fast" );
                        
                        setTimeout(() => {
                            $( "#success_acucar_modal" ).slideUp( "fast" );
                        }, "8000");
                        
                        bs5HideModal("ModalExcluiCarregamentoAcucar");
                    
                        modal_carregamentos_acucar();
                        atualiza_saco_acucar();
                       
                    } else if(obj.statusCode==500){
						$("#success_acucar_modal").hide("slow");
						$("#error_acucar_modal").hide("slow");
						$("#error_acucar_modal").slideDown("slow");
						$('#error_acucar_modal').html('ERRO DE CONEXÃO!');
						
        				setTimeout(() => {
                            $( "#error_acucar_modal" ).slideUp( "slow" );
                        }, "4000");    				

    			    }
                    
        		},
    	    
                beforeSend: function(){
                    $(".loader").css({display:'block'});
                }
          
            }).done(function() {
                $(".loader").css({display:'none'});
            });
            
        });
        
        $("#excluirCarregamentoNucleo").on("click", function() {
            var id_exclui_carregamento_nucleo = $('#id_exclui_carregamento_nucleo').html();
            //exclui_nucleo
            $.ajax({
        	    url: "save.php",
        		type: "POST",
        		data: {
        			type:60,
        			id_exclui_carregamento: id_exclui_carregamento_nucleo
        		},
        		cache: false,
        		success: function(dataResult){
        		    const obj = JSON.parse(dataResult);
                    $(".tooltip").tooltip("hide");
                    if(obj.statusCode==200) {
                        $("#success_nucleo_modal").html("CARREGAMENTO Nº "+id_carregamento+ " EXCLUÍDO");
                        $( "#success_nucleo_modal" ).hide();
                        $( "#success_nucleo_modal" ).slideDown( "fast" );
                        
                        setTimeout(() => {
                            $( "#success_nucleo_modal" ).slideUp( "fast" );
                        }, "8000");
                        
                        bs5HideModal("ModalExcluiCarregamentoNucleo");
                    
                        modal_carregamentos_nucleo();
                        atualiza_saco_nucleo();
                        
                    
                        
                        
                        
                    } else if(obj.statusCode==500){
						$("#success_nucleo_modal").hide("slow");
						$("#error_nucleo_modal").hide("slow");
						$("#error_nucleo_modal").slideDown("slow");
						$('#error_nucleo_modal').html('ERRO DE CONEXÃO!');
						
        				setTimeout(() => {
                            $( "#error_nucleo_modal" ).slideUp( "slow" );
                        }, "4000");    				

    			    }
                    
                    
        		},
    	    
                beforeSend: function(){
                    $(".loader").css({display:'block'});
                }
          
            }).done(function() {
                $(".loader").css({display:'none'});
            });
            
        });
        
        
        
        function excluiCompraAvista(id_venda_avista) {
            bs5ShowModal("ModalExcluiCompraAvista");
            
            $('#id_exclui_avista').html(id_venda_avista);
        }
                
        $("#excluirCompraAvista").on("click", function() {
            var id_venda_avista = $('#id_exclui_avista').html();
            $.ajax({
        	    url: "save.php",
        		type: "POST",
        		data: {
        			type:24,
        			id_venda_avista: id_venda_avista
        		},
        		cache: false,
        		success: function(dataResult){
        		    const obj = JSON.parse(dataResult);
        		    $(".tooltip").tooltip("hide");
                    if(obj.statusCode==200) {
                        bs5HideModal("ModalExcluiCompraAvista");

                        //busca vendas_recentes_avista
                        var nome_cliente = $("#autocomplete").val();
                                    
                        vendas_recentes_avista(nome_cliente);
                        //vendas_recentes_fiado(nome_cliente);
                        //popula_produtos();
                        
                        
                        $("#success_cliente").html("COMPRA Nº "+id_venda_avista+ " EXCLUÍDA");
                        $( "#success_cliente" ).hide();
                        $( "#success_cliente" ).slideDown( "fast" );
                        
                        setTimeout(() => {
                            $( "#success_cliente" ).slideUp( "fast" );
                        }, "8000");
                        
                    
                    
                    } else if(obj.statusCode==500){
						$("#success_cliente").hide("slow");
						$("#error_cliente").hide("slow");
						$("#error_cliente").slideDown("slow");
						$('#error_cliente').html('ERRO DE CONEXÃO!');
						
        				setTimeout(() => {
                            $( "#error_cliente" ).slideUp( "slow" );
                        }, "4000");    				

    			    }
                    
                   
        		},
    	    
                beforeSend: function(){
                    $(".loader").css({display:'block'});
                }
          
            }).done(function() {
                $(".loader").css({display:'none'});
            });
        
            return false;
        });
        

        
        function excluiCompraFiado(id_venda_fiado) {
            bs5ShowModal("ModalExcluiCompraFiado");
            
            $('#id_exclui_fiado').html(id_venda_fiado);
        }
        
        $("#excluirCompraFiado").on("click", function() {
            var id_venda_fiado = $('#id_exclui_fiado').html();
            
            $.ajax({
        	    url: "save.php",
        		type: "POST",
        		data: {
        			type:25,
        			id_venda_fiado: id_venda_fiado
        		},
        		cache: false,
        		success: function(dataResult){
        		    const obj = JSON.parse(dataResult);
        		    $(".tooltip").tooltip("hide");
                    if(obj.statusCode==200) {
                        bs5HideModal("ModalExcluiCompraFiado");
                        
    				    //busca vendas_recentes_fiado
    				    var nome_cliente = $("#autocomplete").val();
    				    
                        //vendas_recentes_avista(nome_cliente);
                        vendas_recentes_fiado(nome_cliente);
                        //popula_produtos();
                        
                        $("#warning_cliente").html("FIADO Nº "+id_venda_fiado+ " EXCLUÍDA");
                        $( "#warning_cliente" ).hide();
                        $( "#warning_cliente" ).slideDown( "fast" );
                        
                        setTimeout(() => {
                            $( "#warning_cliente" ).slideUp( "fast" );
                        }, "8000");
                        
                    
                    } else if(obj.statusCode==500){
						$("#success_cliente").hide("slow");
						$("#error_cliente").hide("slow");
						$("#error_cliente").slideDown("slow");
						$('#error_cliente').html('ERRO DE CONEXÃO!');
						
        				setTimeout(() => {
                            $( "#error_cliente" ).slideUp( "slow" );
                        }, "4000");    				

    			    }
                    
        		},
    	    
                beforeSend: function(){
                    $(".loader").css({display:'block'});
                }
          
            }).done(function() {
                $(".loader").css({display:'none'});
            });
        
            return false;
        });
        
        
        
        $("#rel_armazem").on("click", function() {
            $.ajax({
        	    url: "save.php",
        		type: "POST",
        		data: {
        			type:71
        		},
        		cache: false,
        		success: function(dataResult){
        		    const obj = JSON.parse(dataResult);
        		    $(".tooltip").tooltip("hide");
                    $(".rel_dados_bd").html('');
                    
        		    if (obj[0]["id"]) {
                        $(".rel_dados_bd").html('<div class="button_grafico_pdf_rel"><button type="button" onclick="gerarGrafico(\'chart_rel_armazem\')" class="btn btn-warning btn-sm">Gráfico</button><button type="button" onclick="window.open(\'pdf_rel_armazem.php\')" class="btn btn-danger btn-sm margin-left">PDF</button></div>');
                        $(".rel_dados_bd").append('<div class="divTabela_bd"><div class="divTableHeading_acesso divDados_bd_armazem"><div class="divTableRow"><div class="divTableHead gray center">#ID</div><div class="divTableHead center">FORNEC</div><div class="divTableHead center">MILHO</div><div class="divTableHead center">SOJA</div><div class="divTableHead center">TRIGO</div><div class="divTableHead center">CALCÁRIO</div><div class="divTableHead center">OLÉO</div><div class="divTableHead center">AÇÚCAR</div><div class="divTableHead center">NÚCLEO</div><div class="divTableHead cell_data center">DTA CARREG</div><div class="divTableHead center">RESP</div></div></div>');
        		    } else {
        		        $(".rel_dados_bd").html('<h7> SEM DADOS </h7>');
        		    }

                    var qtd_produtos = 0;
                    var key_produtos;
                    for(key_produtos in obj) {
                        if(obj.hasOwnProperty(key_produtos)) {
                            qtd_produtos++;
                      }
                    }
                    
                    if (qtd_produtos == 1 ) {
        			    $(".divDados_bd_armazem").html('');

        			} else {
            			let qtd_produtos_show = qtd_produtos-1;
                        if (qtd_produtos_show == 0) { qtd_produtos_show = 'nenhum'; }
                        if (qtd_produtos-1 <= 1) { itens = ' registro'; } else { itens = ' registros'; }
                        $("#tipo_relatorio").html(' DE ARMAZÉM: ' + qtd_produtos_show + itens);
                        
                        var milho_total = 0;
                        var soja_total = 0;
                        var trigo_total = 0;
                        var calcario_total = 0;
                        var oleo_total = 0;
                        var acucar_total = 0;
                        var nucleo_total = 0;
                        
                        for(p=0; p<qtd_produtos-1; p++) {
                            let id = obj[p]["id"];
                            let fornecedor = obj[p]["fornecedor"];

                            var milho = parseFloat(obj[p]["milho"]).toFixed(3);;
                            milho_total = parseFloat(milho_total) + parseFloat(obj[p]["milho"]);
                            
                            var soja = parseFloat(obj[p]["soja"]).toFixed(3);
                            soja_total = parseFloat(soja_total) + parseFloat(soja);

                            var trigo = parseFloat(obj[p]["trigo"]).toFixed(3);
                            trigo_total = parseFloat(trigo_total) + parseFloat(trigo);

                            var calcario = parseFloat(obj[p]["calcario"]).toFixed(3);
                            calcario_total = parseFloat(calcario_total) + parseFloat(calcario);

                            var oleo = parseFloat(obj[p]["oleo"]).toFixed(3);
                            oleo_total = parseFloat(oleo_total) + parseFloat(oleo);

                            var acucar = parseFloat(obj[p]["acucar"]).toFixed(3);
                            acucar_total = parseFloat(acucar_total) + parseFloat(acucar);

                            var nucleo = parseFloat(obj[p]["nucleo"]).toFixed(3);
                            nucleo_total = parseFloat(nucleo_total) + parseFloat(nucleo);

                            let resp = obj[p]["resp"];
    
                            if (milho == "0.000") { milho = "-"; }
                            if (soja == "0.000") { soja = "-"; }
                            if (trigo == "0.000") { trigo = "-"; }
                            if (calcario == "0.000") { calcario = "-"; }
                            if (oleo == "0.000") { oleo = "-"; }
                            if (acucar == "0.000") { acucar = "-"; }
                            if (nucleo == "0.000") { nucleo = "-"; }
                            
                            var carga_milho = parseFloat(obj[p]["carga_milho"]);
                            var carga_soja = parseFloat(obj[p]["carga_soja"]);
                            var carga_trigo = parseFloat(obj[p]["carga_trigo"]);
                            var carga_calcario = parseFloat(obj[p]["carga_calcario"]);
                            var carga_oleo = parseFloat(obj[p]["carga_oleo"]);
                            var carga_acucar = parseFloat(obj[p]["carga_acucar"]);
                            var carga_nucleo = parseFloat(obj[p]["carga_nucleo"]);
                            
                            var carga_milho_total = parseFloat(obj[p]["carga_milho_total"]);
                            var carga_soja_total = parseFloat(obj[p]["carga_soja_total"]);
                            var carga_trigo_total = parseFloat(obj[p]["carga_trigo_total"]);
                            var carga_calcario_total = parseFloat(obj[p]["carga_calcario_total"]);
                            var carga_oleo_total = parseFloat(obj[p]["carga_oleo_total"]);
                            var carga_acucar_total = parseFloat(obj[p]["carga_acucar_total"]);
                            var carga_nucleo_total = parseFloat(obj[p]["carga_nucleo_total"]);
                            
                            var data_carregamento = obj[p]["data_carregamento"].substr(8,2)+'/'+obj[p]["data_carregamento"].substr(5,2)+'/'+obj[p]["data_carregamento"].substr(2,2)+obj[p]["data_carregamento"].substr(10);
                            
                            var dados = '<div class="divTableRow"><div class="divTableCell gray center">'+id+'</div><div class="divTableCell center">'+fornecedor+'</div><div class="divTableCell center">'; 
                            
                            if(milho){dados=dados+milho.replace(".", ",")} else { dados=dados+'-'} if(carga_milho){dados=dados+'<br>('+carga_milho.toFixed(3).replace('.',',')+')'}
                            dados=dados+'</div><div class="divTableCell center">'
                            
                            if(soja){dados=dados+soja.replace(".", ",")} else { dados=dados+'-'} if(carga_soja){dados=dados+'<br>('+carga_soja.toFixed(3).replace('.',',')+')'}
                            dados=dados+'</div><div class="divTableCell center">'
                            
                            if(trigo){dados=dados+trigo.replace(".", ",")} else { dados=dados+'-'} if(carga_trigo){dados=dados+'<br>('+carga_trigo.toFixed(3).replace('.',',')+')'}
                            dados=dados+'</div><div class="divTableCell center">'
                            
                            if(calcario){dados=dados+calcario.replace(".", ",")} else { dados=dados+'-'} if(carga_calcario){dados=dados+'<br>('+carga_calcario.toFixed(3).replace('.',',')+')'}
                            dados=dados+'</div><div class="divTableCell center">'
                            
                            if(oleo){dados=dados+oleo.replace(".", ",")} else { dados=dados+'-'} if(carga_oleo){dados=dados+'<br>('+carga_oleo.toFixed(3).replace('.',',')+')'}
                            dados=dados+'</div><div class="divTableCell center">'
                            
                            if(acucar){dados=dados+acucar.replace(".", ",")} else { dados=dados+'-'} if(carga_acucar){dados=dados+'<br>('+carga_acucar.toFixed(3).replace('.',',')+')'}
                            dados=dados+'</div><div class="divTableCell center">'
                            
                            if(nucleo){dados=dados+nucleo.replace(".", ",")} else { dados=dados+'-'} if(carga_nucleo){dados=dados+'<br>('+carga_nucleo.toFixed(3).replace('.',',')+')'}
                            dados=dados+'</div>'
                            
                            dados=dados+'<div class="divTableCell center">'+data_carregamento+'</div>'
                            dados=dados+'<div class="divTableCell center">'+obj[p]["resp"]+'</div></div>'
                            
                            $(".divDados_bd_armazem").append(dados)
                        }
                        
                        
                        
                        if(milho_total) {
                            var dados_milho = parseFloat(milho_total).toFixed(3).replace(".", ",")+'<br>('+carga_milho_total.toFixed(3).replace(".", ",")+')';
                        } else { dados_milho ='-'; }
                        
                        if(soja_total) {
                            var dados_soja = parseFloat(soja_total).toFixed(3).replace(".", ",")+'<br>('+carga_soja_total.toFixed(3).replace(".", ",")+')';
                        } else { dados_soja ='-'; }
                        
                        if(trigo_total) {
                            var dados_trigo = parseFloat(trigo_total).toFixed(3).replace(".", ",")+'<br>('+carga_trigo_total.toFixed(3).replace(".", ",")+')';
                        } else { dados_trigo ='-'; }
                        
                        if(calcario_total) {
                            var dados_calcario = parseFloat(calcario_total).toFixed(3).replace(".", ",")+'<br>('+carga_calcario_total.toFixed(3).replace(".", ",")+')';
                        } else { dados_calcario ='-'; }
                        
                        if(oleo_total) {
                            var dados_oleo = parseFloat(oleo_total).toFixed(3).replace(".", ",")+'<br>('+carga_oleo_total.toFixed(3).replace(".", ",")+')';
                        } else { dados_oleo ='-'; }
                        
                        if(acucar_total) {
                            var dados_acucar = parseFloat(acucar_total).toFixed(3).replace(".", ",")+'<br>('+carga_acucar_total.toFixed(3).replace(".", ",")+')';
                        } else { dados_acucar ='-'; }
                        
                        if(nucleo_total) {
                            var dados_nucleo = parseFloat(nucleo_total).toFixed(3).replace(".", ",")+'<br>('+carga_nucleo_total.toFixed(3).replace(".", ",")+')';
                        } else { dados_nucleo ='-'; }
                        
                        
                        $(".divDados_bd_armazem").append('<div class="divTableRow"><div class="divTableCell center"><b>TOTAL</b></div><div class="divTableCell center">-</div><div class="divTableCell center"><b>'+dados_milho+'</b></div><div class="divTableCell center"><b>'+dados_soja+'</b></div><div class="divTableCell center"><b>'+dados_trigo+'</b></div><div class="divTableCell center"><b>'+dados_calcario+'</b></div><div class="divTableCell center"><b>'+dados_oleo+'</b></div><div class="divTableCell center"><b>'+dados_acucar+'</b></div><div class="divTableCell center"><b>'+dados_nucleo+'</b></div><div class="divTableCell center">-</div><div class="divTableCell center">-</div></div>');
                        
                        $(".divTabela_bd").append('</div>');
                        $(".rel_dados_bd").slideDown("fast");
        		    }
        		},
    	    
                beforeSend: function(){
                    $(".loader").css({display:'block'});
                }
          
            }).done(function() {
                $(".loader").css({display:'none'});
            });
            
            return false;
        });
        
        
        
        $("#rel_racao_criada").on("click", function() {
            $.ajax({
        	    url: "save.php",
        		type: "POST",
        		data: {
        			type:73
        		},
        		cache: false,
        		success: function(dataResult){
        		    const obj = JSON.parse(dataResult);
        		    $(".tooltip").tooltip("hide");
                    $(".rel_dados_bd").html('');
                    
        		    if (obj[0]["id"]) {
                        $(".rel_dados_bd").html('<div class="button_grafico_pdf_rel"><button type="button" onclick="gerarGrafico(\'chart_rel_racao_criada\')" class="btn btn-warning btn-sm">Gráfico</button><button type="button" onclick="window.open(\'pdf_rel_racao_criada.php\')" class="btn btn-danger btn-sm margin-left">PDF</button></div>');
                        $(".rel_dados_bd").append('<div class="divTabela_bd"><div class="divTableHeading_acesso divDados_bd_racao"><div class="divTableRow"><div class="divTableHead gray center">#ID</div><div class="divTableHead center">QTE</div><div class="divTableHead center">TIPO</div><div class="divTableHead center">MILHO</div><div class="divTableHead center">SOJA</div><div class="divTableHead center">TRIGO</div><div class="divTableHead center">CALCÁRIO</div><div class="divTableHead center">OLÉO</div><div class="divTableHead center">AÇÚCAR</div><div class="divTableHead center">NÚCLEO</div><div class="divTableHead center">CRIADA EM</div><div class="divTableHead center">RESP</div></div></div>');
        		    } else {
        		        $(".rel_dados_bd").html('<h7> SEM DADOS </h7>');
        		    }

                    var qtd_produtos = 0;
                    var key_produtos;
                    for(key_produtos in obj) {
                        if(obj.hasOwnProperty(key_produtos)) {
                            qtd_produtos++;
                      }
                    }
                    
                    if (qtd_produtos == 1 ) {
        			    $(".divDados_bd_racao").html('');

        			} else {
            			let qtd_produtos_show = qtd_produtos-1;
                        if (qtd_produtos_show == 0) { qtd_produtos_show = 'nenhum'; }
                        if (qtd_produtos-1 <= 1) { itens = ' registro'; } else { itens = ' registros'; }
                        $("#tipo_relatorio").html(' DE RAÇÕES CRIADAS: ' + qtd_produtos_show + itens);
                        
                        var qte_total = 0;
                        var milho_total = 0;
                        var soja_total = 0;
                        var trigo_total = 0;
                        var calcario_total = 0;
                        var oleo_total = 0;
                        var acucar_total = 0;
                        var nucleo_total = 0;
                        
                        for(p=0; p<qtd_produtos-1; p++) {
                            let id = obj[p]["id"];
                            let qte = obj[p]["qte"];
                            
                            qte_total = Number(qte_total) + Number(qte);
                            let tipo = obj[p]["tipo"];
                            
                            let milho = parseFloat(obj[p]["milho"]);
                            milho_total = milho_total + milho;
                            
                            let soja = parseFloat(obj[p]["soja"]);
                            soja_total = soja_total + soja;
                            
                            let trigo = parseFloat(obj[p]["trigo"]);
                            trigo_total = trigo_total + trigo;
                            
                            let calcario = parseFloat(obj[p]["calcario"]);
                            calcario_total = calcario_total + calcario;
                            
                            let oleo = parseFloat(obj[p]["oleo"]);
                            oleo_total = oleo_total + oleo;
                            
                            let acucar = parseFloat(obj[p]["acucar"]);
                            acucar_total = acucar_total + acucar;
                            
                            let nucleo = parseFloat(obj[p]["nucleo"]);
                            nucleo_total = nucleo_total + nucleo;
                            
                            //let granel_milho = parseFloat(obj[p]["granel_milho"]);
                            //let granel_soja = parseFloat(obj[p]["granel_soja"]);
                            
                            
                            if (milho == '0.00') { milho = '-'; } else { milho = milho.toFixed(3).replace(".",",") }
                            if (soja == '0.00') { soja = '-'; } else { soja = soja.toFixed(3).replace(".",",") }
                            if (trigo == '0.00') { trigo = '-'; } else { trigo = trigo.toFixed(3).replace(".",",") }
                            if (calcario == '0.00') { calcario = '-'; } else { calcario = calcario.toFixed(3).replace(".",",") }
                            if (oleo == '0.00') { oleo = '-'; } else { oleo = oleo.toFixed(3).replace(".",",") }
                            if (acucar == '0.00') { acucar = '-'; } else { acucar = acucar.toFixed(3).replace(".",",") }
                            if (nucleo == '0.00') { nucleo = '-'; } else { nucleo = nucleo.toFixed(3).replace(".",",") }
                            

                            var data_criada = obj[p]["data_criada"].substr(8,2)+'/'+obj[p]["data_criada"].substr(5,2)+'/'+obj[p]["data_criada"].substr(2,2)+obj[p]["data_criada"].substr(10);
                            $(".divDados_bd_racao").append('<div class="divTableRow"><div class="divTableCell gray center">'+id+'</div><div class="divTableCell center">'+qte+'</div><div class="divTableCell center">'+tipo+'</div><div class="divTableCell center">'+milho+'</div><div class="divTableCell center">'+soja+'</div><div class="divTableCell center">'+trigo+'</div><div class="divTableCell center">'+calcario+'</div><div class="divTableCell center">'+oleo+'</div><div class="divTableCell center">'+acucar+'</div><div class="divTableCell center">'+nucleo+'</div><div class="divTableCell center">'+data_criada+'</div><div class="divTableCell center">'+obj[p]["resp"]+'</div></div>');
                        }
                        
                        if (milho_total == '0.00') { milho_total = '-'; } else { milho_total = milho_total.toFixed(3).replace(".",",") }
                        if (soja_total == '0.00') { soja_total = '-'; } else { soja_total = soja_total.toFixed(3).replace(".",",") }
                        if (trigo_total == '0.00') { trigo_total = '-'; } else { trigo_total = trigo_total.toFixed(3).replace(".",",") }
                        if (calcario_total == '0.00') { calcario_total = '-'; } else { calcario_total = calcario_total.toFixed(3).replace(".",",") }
                        if (oleo_total == '0.00') { oleo_total = '-'; } else { oleo_total = oleo_total.toFixed(3).replace(".",",") }
                        if (acucar_total == '0.00') { acucar_total = '-'; } else { acucar_total = acucar_total.toFixed(3).replace(".",",") }
                        if (nucleo_total == '0.00') { nucleo_total = '-'; } else { nucleo_total = nucleo_total.toFixed(3).replace(".",",") }
                        
                        
                        $(".divTabela_bd").append('<div class="divTableRow"><div class="divTableCell center"><b>TOTAL</b></div><div class="divTableCell center"><b>'+qte_total+'</b></div><div class="divTableCell center">-</div><div class="divTableCell center"><b>'+milho_total+'</b></div><div class="divTableCell center"><b>'+soja_total+'</b></div><div class="divTableCell center"><b>'+trigo_total+'</b></div><div class="divTableCell center"><b>'+calcario_total+'</b></div><div class="divTableCell center"><b>'+oleo_total+'</b></div><div class="divTableCell center"><b>'+acucar_total+'</b></div><div class="divTableCell center"><b>'+nucleo_total+'</b></div><div class="divTableCell data_racao_criada center">-</div><div class="divTableCell">-</div>');
                        
                        $(".divTabela_bd").append('</div>');
                        $(".rel_dados_bd").slideDown("fast");
        		    }
        		},
    	    
                beforeSend: function(){
                    $(".loader").css({display:'block'});
                }
          
            }).done(function() {
                $(".loader").css({display:'none'});
            });
            
            return false;
        });
        
        
        
        
        
        $("#rel_armazem_excluido").on("click", function() {
            $.ajax({
        	    url: "save.php",
        		type: "POST",
        		data: {
        			type:72
        		},
        		cache: false,
        		success: function(dataResult){
        		    const obj = JSON.parse(dataResult);
        		    $(".tooltip").tooltip("hide");
                    $(".rel_dados_bd").html('');
                    
        		    if (obj[0]["id"]) {
                        $(".rel_dados_bd").html('<div class="button_grafico_pdf_rel"><button type="button" onclick="gerarGrafico(\'chart_rel_armazem_excluido\')" class="btn btn-warning btn-sm">Gráfico</button><button type="button" onclick="window.open(\'pdf_rel_armazem_excluido.php\')" class="btn btn-danger btn-sm margin-left">PDF</button></div>');
                        $(".rel_dados_bd").append('<div class="divTabela_bd"><div class="divTableHeading_acesso divDados_bd_armazem_excluido"><div class="divTableRow"><div class="divTableHead gray center">#ID</div><div class="divTableHead center">#ID ARMAZÉM</div><div class="divTableHead center">FORNEC</div><div class="divTableHead center">MILHO</div><div class="divTableHead center">SOJA</div><div class="divTableHead center">TRIGO</div><div class="divTableHead center">CALCÁRIO</div><div class="divTableHead center">OLÉO</div><div class="divTableHead center">AÇÚCAR</div><div class="divTableHead center">NÚCLEO</div><div class="divTableHead cell_data center">DTA CARREG</div><div class="divTableHead center">RESP</div><div class="divTableHead center">EXCLUSÃO</div><div class="divTableHead cell_data center">EXCLUÍDO POR</div></div>');
        		    } else {
        		        $(".rel_dados_bd").html('<h7> SEM DADOS </h7>');
        		    }

                    var qtd_produtos = 0;
                    var key_produtos;
                    for(key_produtos in obj) {
                        if(obj.hasOwnProperty(key_produtos)) {
                            qtd_produtos++;
                      }
                    }
                    
                    if (qtd_produtos == 1 ) {
        			    $(".divDados_bd_armazem_excluido").html('');

        			} else {
            			let qtd_produtos_show = qtd_produtos-1;
                        if (qtd_produtos_show == 0) { qtd_produtos_show = 'nenhum'; }
                        if (qtd_produtos-1 <= 1) { itens = ' registro'; } else { itens = ' registros'; }
                        $("#tipo_relatorio").html(' DE ARMAZÉM EXCLUÍDO: ' + qtd_produtos_show + itens);
                        
                        var milho_total = 0;
                        var soja_total = 0;
                        var trigo_total = 0;
                        var calcario_total = 0;
                        var oleo_total = 0;
                        var acucar_total = 0;
                        var nucleo_total = 0;
                        
                        var carga_milho_total = 0;
                        var carga_soja_total = 0;
                        var carga_trigo_total = 0;
                        var carga_calcario_total = 0;
                        var carga_oleo_total = 0;
                        var carga_acucar_total = 0;
                        var carga_nucleo_total = 0;
                        
                        for(p=0; p<qtd_produtos-1; p++) {
                            let id = obj[p]["id"];
                            let id_armazem = obj[p]["id_armazem"];
                            let fornecedor = obj[p]["fornecedor"];
                            
                            milho_total += parseFloat(obj[p]["milho"]);
                            soja_total += parseFloat(obj[p]["soja"]);
                            trigo_total += parseFloat(obj[p]["trigo"]);
                            calcario_total += parseFloat(obj[p]["calcario"]);
                            oleo_total += parseFloat(obj[p]["oleo"]);
                            acucar_total += parseFloat(obj[p]["acucar"]);
                            nucleo_total += parseFloat(obj[p]["nucleo"]);
                            
                            let milho = parseFloat(obj[p]["milho"]).toFixed(3);
                            let soja = parseFloat(obj[p]["soja"]).toFixed(3);
                            let trigo = parseFloat(obj[p]["trigo"]).toFixed(3);
                            let calcario = parseFloat(obj[p]["calcario"]).toFixed(3);
                            let oleo = parseFloat(obj[p]["oleo"]).toFixed(3);
                            let acucar = parseFloat(obj[p]["acucar"]).toFixed(3);
                            let nucleo = parseFloat(obj[p]["nucleo"]).toFixed(3);
                            
                            if (milho == '0.000') { milho = '-';}
                            if (soja == '0.000') { soja = '-';}
                            if (trigo == '0.000') { trigo = '-';}
                            if (calcario == '0.000') { calcario = '-';}
                            if (oleo == '0.000') { oleo = '-';}
                            if (acucar == '0.000') { acucar = '-';}
                            if (nucleo == '0.000') { nucleo = '-';}
                            
                            var carga_milho = parseFloat(obj[p]["carga_milho"]);
                            var carga_soja = parseFloat(obj[p]["carga_soja"]);
                            var carga_trigo = parseFloat(obj[p]["carga_trigo"]);
                            var carga_calcario = parseFloat(obj[p]["carga_calcario"]);
                            var carga_oleo = parseFloat(obj[p]["carga_oleo"]);
                            var carga_acucar = parseFloat(obj[p]["carga_acucar"]);
                            var carga_nucleo = parseFloat(obj[p]["carga_nucleo"]);
                            
                            var carga_milho_total = parseFloat(carga_milho_total) + carga_milho;
                            var carga_soja_total = parseFloat(carga_soja_total) + carga_soja;
                            var carga_trigo_total = parseFloat(carga_trigo_total) + carga_trigo;
                            var carga_calcario_total = parseFloat(carga_calcario_total) + carga_calcario;
                            var carga_oleo_total = parseFloat(carga_oleo_total) + carga_oleo;
                            var carga_acucar_total = parseFloat(carga_acucar_total) + carga_acucar;
                            var carga_nucleo_total = parseFloat(carga_nucleo_total) + carga_nucleo;
                            
                            
                            var data_excluido = obj[p]["data_excluido"].substr(8,2)+'/'+obj[p]["data_excluido"].substr(5,2)+'/'+obj[p]["data_excluido"].substr(2,2)+obj[p]["data_excluido"].substr(10);
                            let excluido_por = obj[p]["excluido_por"];

                            var data_carregamento = obj[p]["data_carregamento"].substr(8,2)+'/'+obj[p]["data_carregamento"].substr(5,2)+'/'+obj[p]["data_carregamento"].substr(2,2)+obj[p]["data_carregamento"].substr(10);
                            
                            var dados = '<div class="divTableRow"><div class="divTableCell gray center">'+id+'</div><div class="divTableCell center">'+id_armazem+'</div><div class="divTableCell center">'+fornecedor+'</div><div class="divTableCell center">'; 
                            
                            if(milho){dados=dados+milho.replace(".", ",")} else { dados=dados+'-'} if(carga_milho){dados=dados+'<br>('+carga_milho.toFixed(3).replace('.',',')+')'}
                            dados=dados+'</div><div class="divTableCell center">'
                            
                            if(soja){dados=dados+soja.replace(".", ",")} else { dados=dados+'-'} if(carga_soja){dados=dados+'<br>('+carga_soja.toFixed(3).replace('.',',')+')'}
                            dados=dados+'</div><div class="divTableCell center">'
                            
                            if(trigo){dados=dados+trigo.replace(".", ",")} else { dados=dados+'-'} if(carga_trigo){dados=dados+'<br>('+carga_trigo.toFixed(3).replace('.',',')+')'}
                            dados=dados+'</div><div class="divTableCell center">'
                            
                            if(calcario){dados=dados+calcario.replace(".", ",")} else { dados=dados+'-'} if(carga_calcario){dados=dados+'<br>('+carga_calcario.toFixed(3).replace('.',',')+')'}
                            dados=dados+'</div><div class="divTableCell center">'
                            
                            if(oleo){dados=dados+oleo.replace(".", ",")} else { dados=dados+'-'} if(carga_oleo){dados=dados+'<br>('+carga_oleo.toFixed(3).replace('.',',')+')'}
                            dados=dados+'</div><div class="divTableCell center">'
                            
                            if(acucar){dados=dados+acucar.replace(".", ",")} else { dados=dados+'-'} if(carga_acucar){dados=dados+'<br>('+carga_acucar.toFixed(3).replace('.',',')+')'}
                            dados=dados+'</div><div class="divTableCell center">'
                            
                            if(nucleo){dados=dados+nucleo.replace(".", ",")} else { dados=dados+'-'} if(carga_nucleo){dados=dados+'<br>('+carga_nucleo.toFixed(3).replace('.',',')+')'}
                            dados=dados+'</div>'
                            
                            dados=dados+'<div class="divTableCell center">'+data_carregamento+'</div>'
                            dados=dados+'<div class="divTableCell center">'+obj[p]["resp"]+'</div>'
                            dados=dados+'<div class="divTableCell center">'+data_excluido+'</div>'
                            dados=dados+'<div class="divTableCell center">'+excluido_por+'</div></div>';
                            
                            $(".divDados_bd_armazem_excluido").append(dados)
                            
                        }
                        

                        if (milho_total == 0) { milho_total = '-'; } else { milho_total = parseFloat(milho_total).toFixed(3).replace(".", ","); }
                        if (soja_total == 0) { soja_total = '-'; } else { soja_total = parseFloat(soja_total).toFixed(3).replace(".", ","); }
                        if (trigo_total == 0) { trigo_total = '-'; } else { trigo_total = parseFloat(trigo_total).toFixed(3).replace(".", ","); }
                        if (calcario_total == 0) { calcario_total = '-'; } else { calcario_total = parseFloat(calcario_total).toFixed(3).replace(".", ","); }
                        if (oleo_total == 0) { oleo_total = '-'; } else { oleo_total = parseFloat(oleo_total).toFixed(3).replace(".", ","); }
                        if (acucar_total == 0) { acucar_total = '-'; } else { acucar_total = parseFloat(acucar_total).toFixed(3).replace(".", ","); }
                        if (nucleo_total == 0) { nucleo_total = '-'; } else { nucleo_total = parseFloat(nucleo_total).toFixed(3).replace(".", ","); }
                        
                        if (carga_milho_total == 0) { carga_milho_total = ''; } else { carga_milho_total = '<br>(' + parseFloat(carga_milho_total).toFixed(3).replace(".", ",") + ')'; }
                        if (carga_soja_total == 0) { carga_soja_total = ''; } else { carga_soja_total = '<br>(' + parseFloat(carga_soja_total).toFixed(3).replace(".", ",") + ')'; }
                        if (carga_trigo_total == 0) { carga_trigo_total = ''; } else { carga_trigo_total = '<br>(' + parseFloat(carga_trigo_total).toFixed(3).replace(".", ",") + ')'; }
                        if (carga_calcario_total == 0) { carga_calcario_total = ''; } else { carga_calcario_total = '<br>(' + parseFloat(carga_calcario_total).toFixed(3).replace(".", ",") + ')'; }
                        if (carga_oleo_total == 0) { carga_oleo_total = ''; } else { carga_oleo_total = '<br>(' + parseFloat(carga_oleo_total).toFixed(3).replace(".", ",") + ')'; }
                        if (carga_acucar_total == 0) { carga_acucar_total = ''; } else { carga_acucar_total = '<br>(' + parseFloat(carga_acucar_total).toFixed(3).replace(".", ",") + ')'; }
                        if (carga_nucleo_total == 0) { carga_nucleo_total = ''; } else { carga_nucleo_total = '<br>(' + parseFloat(carga_nucleo_total).toFixed(3).replace(".", ",") + ')'; }
                        
                        
                        $(".divDados_bd_armazem_excluido").append('<div class="divTableRow"><div class="divTableCell center"><b>TOTAL</b></div><div class="divTableCell center">-</div><div class="divTableCell center">-</div><div class="divTableCell center"><b>'+milho_total+carga_milho_total+'</b></div><div class="divTableCell center"><b>'+soja_total+carga_soja_total+'</b></div><div class="divTableCell center"><b>'+trigo_total+carga_trigo_total+'</b></div><div class="divTableCell center"><b>'+calcario_total+carga_calcario_total+'</b></div><div class="divTableCell center"><b>'+oleo_total+carga_oleo_total+'</b></div><div class="divTableCell center"><b>'+acucar_total+carga_acucar_total+'</b></div><div class="divTableCell center"><b>'+nucleo_total+carga_nucleo_total+'</b></div><div class="divTableCell center">-</div><div class="divTableCell center">-</div><div class="divTableCell center">-</div><div class="divTableCell center">-</div></div>');
                        
                        
                        $(".divTabela_bd").append('</div>');
                        $(".rel_dados_bd").slideDown("fast");
        		    }
        		},
    	    
                beforeSend: function(){
                    $(".loader").css({display:'block'});
                }
          
            }).done(function() {
                $(".loader").css({display:'none'});
            });
            
            return false;
        });
        
        
        
        $("#rel_racao_excluida").on("click", function() {
            $.ajax({
        	    url: "save.php",
        		type: "POST",
        		data: {
        			type:74
        		},
        		cache: false,
        		success: function(dataResult){
        		    const obj = JSON.parse(dataResult);
        		    $(".tooltip").tooltip("hide");
                    $(".rel_dados_bd").html('');
                    
        		    if (obj[0]["id"]) {
                        $(".rel_dados_bd").html('<div class="button_grafico_pdf_rel"><button type="button" onclick="gerarGrafico(\'chart_rel_racao_excluida\')" class="btn btn-warning btn-sm">Gráfico</button><button type="button" onclick="window.open(\'pdf_rel_racao_excluida.php\')" class="btn btn-danger btn-sm margin-left">PDF</button></div>');
                        $(".rel_dados_bd").append('<div class="divTabela_bd"><div class="divTableHeading_acesso divDados_bd_racao_excluida"><div class="divTableRow"><div class="divTableHead gray center">#ID</div><div class="divTableHead center">#ID RAÇÃO</div><div class="divTableHead center">QTE</div><div class="divTableHead center">TIPO</div><div class="divTableHead center">MILHO</div><div class="divTableHead center">SOJA</div><div class="divTableHead center">TRIGO</div><div class="divTableHead center">CALCÁRIO</div><div class="divTableHead center">OLÉO</div><div class="divTableHead center">AÇÚCAR</div><div class="divTableHead center">NÚCLEO</div><div class="divTableHead cell_data center">DTA CARREG</div><div class="divTableHead center">RESP</div><div class="divTableHead center">EXCLUSÃO</div><div class="divTableHead cell_data center">EXCLUÍDO POR</div></div>');
        		    } else {
        		        $(".rel_dados_bd").html('<h7> SEM DADOS </h7>');
        		    }

                    var qtd_produtos = 0;
                    var key_produtos;
                    for(key_produtos in obj) {
                        if(obj.hasOwnProperty(key_produtos)) {
                            qtd_produtos++;
                      }
                    }
                    
                    if (qtd_produtos == 1 ) {
        			    $(".divDados_bd_racao_excluida").html('');

        			} else {
            			let qtd_produtos_show = qtd_produtos-1;
                        if (qtd_produtos_show == 0) { qtd_produtos_show = 'nenhum'; }
                        if (qtd_produtos-1 <= 1) { itens = ' registro'; } else { itens = ' registros'; }
                        $("#tipo_relatorio").html(' DE RAÇÃO EXCLUÍDA: ' + qtd_produtos_show + itens);
                        
                        var qte_total = 0;
                        var milho_total = 0;
                        var soja_total = 0;
                        var trigo_total = 0;
                        var calcario_total = 0;
                        var oleo_total = 0;
                        var acucar_total = 0;
                        var nucleo_total = 0;
                        
                        for(p=0; p<qtd_produtos-1; p++) {
                            let id = obj[p]["id"];
                            let id_racao = obj[p]["id_racao"];
                            let tipo = obj[p]["tipo"];
                            
                            let qte = obj[p]["qte"];
                            
                            qte_total = Number(qte_total) + Number(qte);

                            let milho = parseFloat(obj[p]["milho"]);
                            milho_total = milho_total + milho;
                            
                            let soja = parseFloat(obj[p]["soja"]);
                            soja_total = soja_total + soja;
                            
                            let trigo = parseFloat(obj[p]["trigo"]);
                            trigo_total = trigo_total + trigo;
                            
                            let calcario = parseFloat(obj[p]["calcario"]);
                            calcario_total = calcario_total + calcario;
                            
                            let oleo = parseFloat(obj[p]["oleo"]);
                            oleo_total = oleo_total + oleo;
                            
                            let acucar = parseFloat(obj[p]["acucar"]);
                            acucar_total = acucar_total + acucar;
                            
                            let nucleo = parseFloat(obj[p]["nucleo"]);
                            nucleo_total = nucleo_total + nucleo;
                            
                            var data_excluido = obj[p]["data_excluido"].substr(8,2)+'/'+obj[p]["data_excluido"].substr(5,2)+'/'+obj[p]["data_excluido"].substr(2,2)+obj[p]["data_excluido"].substr(10);
                            let excluido_por = obj[p]["excluido_por"];
                            let resp = obj[p]["resp"];
    
                            if (milho == '0.00') { milho = '-'; } else { milho = milho.toFixed(3).replace(".",",") }
                            if (soja == '0.00') { soja = '-'; } else { soja = soja.toFixed(3).replace(".",",") }
                            if (trigo == '0.00') { trigo = '-'; } else { trigo = trigo.toFixed(3).replace(".",",") }
                            if (calcario == '0.00') { calcario = '-'; } else { calcario = calcario.toFixed(3).replace(".",",") }
                            if (oleo == '0.00') { oleo = '-'; } else { oleo = oleo.toFixed(3).replace(".",",") }
                            if (acucar == '0.00') { acucar = '-'; } else { acucar = acucar.toFixed(3).replace(".",",") }
                            if (nucleo == '0.00') { nucleo = '-'; } else { nucleo = nucleo.toFixed(3).replace(".",",") }
                        
                            
                            var data_criada = obj[p]["data_criada"].substr(8,2)+'/'+obj[p]["data_criada"].substr(5,2)+'/'+obj[p]["data_criada"].substr(2,2)+obj[p]["data_criada"].substr(10);
                            $(".divDados_bd_racao_excluida").append('<div class="divTableRow"><div class="divTableCell gray center">'+id+'</div><div class="divTableCell center">'+id_racao+'</div><div class="divTableCell center">'+obj[p]["qte"]+'</div><div class="divTableCell center">'+obj[p]["tipo"]+'</div><div class="divTableCell center">'+milho+'</div><div class="divTableCell center">'+soja+'</div><div class="divTableCell center">'+trigo+'</div><div class="divTableCell center">'+calcario+'</div><div class="divTableCell center">'+oleo+'</div><div class="divTableCell center">'+acucar+'</div><div class="divTableCell center">'+nucleo+'</div><div class="divTableCell center">'+data_criada+'</div><div class="divTableCell center">'+resp+'</div><div class="divTableCell center">'+data_excluido+'</div><div class="divTableCell center">'+excluido_por+'</div></div>');
                        }
                        
                        if (milho_total == '0.00') { milho_total = '-'; } else { milho_total = milho_total.toFixed(3).replace(".",",") }
                        if (soja_total == '0.00') { soja_total = '-'; } else { soja_total = soja_total.toFixed(3).replace(".",",") }
                        if (trigo_total == '0.00') { trigo_total = '-'; } else { trigo_total = trigo_total.toFixed(3).replace(".",",") }
                        if (calcario_total == '0.00') { calcario_total = '-'; } else { calcario_total = calcario_total.toFixed(3).replace(".",",") }
                        if (oleo_total == '0.00') { oleo_total = '-'; } else { oleo_total = oleo_total.toFixed(3).replace(".",",") }
                        if (acucar_total == '0.00') { acucar_total = '-'; } else { acucar_total = acucar_total.toFixed(3).replace(".",",") }
                        if (nucleo_total == '0.00') { nucleo_total = '-'; } else { nucleo_total = nucleo_total.toFixed(3).replace(".",",") }
                        
                        
                        $(".divTabela_bd").append('<div class="divTableRow"><div class="divTableCell center"><b>TOTAL</b></div><div class="divTableCell center">-</div><div class="divTableCell center"><b>'+qte_total+'</b></div><div class="divTableCell center">-</div><div class="divTableCell center"><b>'+milho_total+'</b></div><div class="divTableCell center"><b>'+soja_total+'</b></div><div class="divTableCell center"><b>'+trigo_total+'</b></div><div class="divTableCell center"><b>'+calcario_total+'</b></div><div class="divTableCell center"><b>'+oleo_total+'</b></div><div class="divTableCell center"><b>'+acucar_total+'</b></div><div class="divTableCell center"><b>'+nucleo_total+'</b></div><div class="divTableCell data_racao_criada center">-</div><div class="divTableCell">-</div><div class="divTableCell center">-</div><div class="divTableCell center">-</div>');
                        
                        
                        $(".divTabela_bd").append('</div>');
                        $(".rel_dados_bd").slideDown("fast");
        		    }
        		},
    	    
                beforeSend: function(){
                    $(".loader").css({display:'block'});
                }
          
            }).done(function() {
                $(".loader").css({display:'none'});
            });
            
            return false;
        });
        
        
        
        $("#rel_img_deposito").on("click", function() {
            $.ajax({
        	    url: "save.php",
        		type: "POST",
        		data: {
        			type:26
        		},
        		cache: false,
        		success: function(dataResult){
        		    const obj = JSON.parse(dataResult);
                    $(".tooltip").tooltip("hide");
        		    $(".rel_dados_bd").html('');
                    
        		    if (obj[0]["id"]) {
                        $(".rel_dados_bd").html('<div class="button_grafico_pdf_rel"><button type="button" onclick="gerarGrafico(\'chart_rel_deposito\')" class="btn btn-warning btn-sm">Gráfico</button><button type="button" onclick="window.open(\'pdf_rel_deposito.php\')" class="btn btn-danger btn-sm margin-left">PDF</button></div>');
                        $(".rel_dados_bd").append('<div class="divTabela_bd"><div class="divTableHeading_acesso divDados_bd_deposito"><div class="divTableRow"><div class="divTableHead center gray">#ID</div><div class="divTableHead cell_desc_produto center">PRODUTO</div><div class="divTableHead center">QTE</div><div class="divTableHead center">VLR COMP</div><div class="divTableHead center">VLR VEND</div><div class="divTableHead center">DTA CARREG</div><div class="divTableHead center">RESP</div></div>');
        		    } else {
        		        $(".rel_dados_bd").html('<h7> SEM DADOS </h7>');
        		    }

                    var qtd_produtos = 0;
                    var key_produtos;
                    for(key_produtos in obj) {
                        if(obj.hasOwnProperty(key_produtos)) {
                            qtd_produtos++;
                      }
                    }
                    
                    let qtd_produtos_show = qtd_produtos-1;
                    if (qtd_produtos_show == 0) { qtd_produtos_show = 'nenhum'; }
                    if (qtd_produtos-1 <= 1) { itens = ' registro'; } else { itens = ' registros'; }
                    $("#tipo_relatorio").html(' DE DEPÓSITO: ' + qtd_produtos_show + itens);
                    
                    var qte_total = 0;
                    var carga_total = 0;
                    
                    for(p=0; p<qtd_produtos-1; p++) {
                        let valor_compra = parseFloat(obj[p]["valor_compra"]).toFixed(2).replace('.', ',');
                        let valor_venda = parseFloat(obj[p]["valor_venda"]).toFixed(2).replace('.', ',');
                        qte_total = Number(qte_total) + Number(obj[p]["qte"]);
                        carga_total = Number(carga_total) + Number(obj[p]["carga"]);
                        
                        var ultimo_carregamento = obj[p]["ultimo_carregamento"].substr(8,2)+'/'+obj[p]["ultimo_carregamento"].substr(5,2)+'/'+obj[p]["ultimo_carregamento"].substr(2,2)+obj[p]["ultimo_carregamento"].substr(10);
                        $(".divDados_bd_deposito").append('<div class="divTableRow"><div class="divTableCell gray center">'+obj[p]["id"]+'</div><div class="divTableCell center">'+obj[p]["descricao_produto"]+'</div><div class="divTableCell center">'+obj[p]["qte"]+'<br>('+obj[p]["carga"]+')</div><div class="divTableCell center">'+valor_compra+'</div><div class="divTableCell center">'+valor_venda+'</div><div class="divTableCell center">'+ultimo_carregamento+'</div><div class="divTableCell center">'+obj[p]["resp"]+'</div></div>');
                    }
                    
                    $(".divTabela_bd").append('<div class="divTableRow"><div class="divTableCell center"><b>TOTAL</b></div><div class="divTableCell center">-</div><div class="divTableCell center"><b>'+qte_total+'<br>('+carga_total+')</b></div><div class="divTableCell center"><b>-</b></div><div class="divTableCell center"><b>-</b></div><div class="divTableCell center"><b>-</b></div><div class="divTableCell center"><b>-</b></div></div></div>');
                    
                    $(".divTabela_bd").append('</div>');
                    $(".rel_dados_bd").slideDown("fast");
                    
        		},
    	    
                beforeSend: function(){
                    $(".loader").css({display:'block'});
                }
          
            }).done(function() {
                $(".loader").css({display:'none'});
            });
            
            return false;
        });
        
        
        
        $("#rel_img_deposito_excluido").on("click", function() {
            $.ajax({
        	    url: "save.php",
        		type: "POST",
        		data: {
        			type:27
        		},
        		cache: false,
        		success: function(dataResult){
        		    const obj = JSON.parse(dataResult);
        		    $(".tooltip").tooltip("hide");
        		    $(".rel_dados_bd").html('');
                    
        		    if (obj[0]["id"]) {
                        $(".rel_dados_bd").html('<div class="button_grafico_pdf_rel"><button type="button" onclick="gerarGrafico(\'chart_rel_deposito_excluido\')" class="btn btn-warning btn-sm">Gráfico</button><button type="button" onclick="window.open(\'pdf_rel_deposito_excluido.php\')" class="btn btn-danger btn-sm margin-left">PDF</button></div>');
                        $(".rel_dados_bd").append('<div class="divTabela_bd"><div class="divTableHeading_acesso divDados_bd_deposito_excluido"><div class="divTableRow"><div class="divTableHead center gray">#ID</div><div class="divTableHead center">#ID DEPÓSITO</div><div class="divTableHead cell_desc_produto center">PRODUTO</div><div class="divTableHead center">QTE</div><div class="divTableHead center">VLR COMP</div><div class="divTableHead center">VLR VEND</div><div class="divTableHead center">DTA CARREG</div><div class="divTableHead center">RESP</div><div class="divTableHead center">EXCLUSÃO</div><div class="divTableHead center">EXCLUÍDO POR</div></div></div>');
        		    } else {
        		        $(".rel_dados_bd").html('<h7> SEM DADOS </h7>');
        		    }

                    var qtd_produtos = 0;
                    var key_produtos;
                    for(key_produtos in obj) {
                        if(obj.hasOwnProperty(key_produtos)) {
                            qtd_produtos++;
                      }
                    }
                    
                    let qtd_produtos_show = qtd_produtos-1;
                    if (qtd_produtos_show == 0) { qtd_produtos_show = 'nenhum'; }
                    if (qtd_produtos-1 <= 1) { itens = ' registro'; } else { itens = ' registros'; }
                    $("#tipo_relatorio").html(' DE DEPÓSITO EXCLUÍDO: ' + qtd_produtos_show + itens);
                    
                    var qte_total = 0;
                    var carga_total = 0;
                    
                    for(p=0; p<qtd_produtos-1; p++) {
                        let id = obj[p]["id"];
                        let id_deposito = obj[p]["id_deposito"];
                        let valor_compra = parseFloat(obj[p]["valor_compra"]).toFixed(2).replace(".",",");
                        let valor_venda = parseFloat(obj[p]["valor_venda"]).toFixed(2).replace(".",",");
                        
                        carga_total = Number(carga_total) + Number(obj[p]["carga"]);
                        
                        qte_total = Number(qte_total) + Number(obj[p]["qte"]);

                        var ultimo_carregamento = obj[p]["ultimo_carregamento"].substr(8,2)+'/'+obj[p]["ultimo_carregamento"].substr(5,2)+'/'+obj[p]["ultimo_carregamento"].substr(2,2)+obj[p]["ultimo_carregamento"].substr(10);
                        $(".divDados_bd_deposito_excluido").append('<div class="divTableRow"><div class="divTableCell gray center">'+id+'</div><div class="divTableCell center">'+id_deposito+'</div><div class="divTableCell center">'+obj[p]["descricao_produto"]+'</div><div class="divTableCell center">'+obj[p]["qte"]+'<br>('+obj[p]["carga"]+')'+'</div><div class="divTableCell center">'+valor_compra+'</div><div class="divTableCell center">'+valor_venda+'</div><div class="divTableCell center">'+ultimo_carregamento+'</div><div class="divTableCell center">'+obj[p]["resp"]+'</div><div class="divTableCell center">'+obj[p]["data_excluido"]+'</div><div class="divTableCell center">'+obj[p]["excluido_por"]+'</div></div>');
                    }
                    
                    $(".divTabela_bd").append('<div class="divTableRow"><div class="divTableCell center"><b>TOTAL</b></div><div class="divTableCell center"><b>-</b></div><div class="divTableCell center">-</div><div class="divTableCell center"><b>'+qte_total+'<br>('+carga_total+')'+'</b></div><div class="divTableCell center"><b>-</b></div><div class="divTableCell center"><b>-</b></div><div class="divTableCell center"><b>-</b></div><div class="divTableCell center"><b>-</b></div><div class="divTableCell center"><b>-</b></div><div class="divTableCell center"><b>-</b></div></div>');
                    
                    $(".divTabela_bd").append('</div>');
                    $(".rel_dados_bd").slideDown("fast");
                    
        		},
    	    
                beforeSend: function(){
                    $(".loader").css({display:'block'});
                }
          
            }).done(function() {
                $(".loader").css({display:'none'});
            });
            
            return false;
        });



        $("#rel_fiado_excluidas").on("click", function() {
            $.ajax({
        	    url: "save.php",
        		type: "POST",
        		data: {
        			type:28,
        		},
        		cache: false,
        		success: function(dataResult){
        		    const obj = JSON.parse(dataResult);
        		    $(".tooltip").tooltip("hide");
                    var qtd_produtos = 0;
                    var key_produtos;
                    for(key_produtos in obj) {
                        if(obj.hasOwnProperty(key_produtos)) {
                            qtd_produtos++;
                      }
                    }
                    
                    let qtd_produtos_show = qtd_produtos-1;
                    if (qtd_produtos_show == 0) { qtd_produtos_show = 'nenhum'; }
                    if (qtd_produtos-1 <= 1) { itens = ' registro'; } else { itens = ' registros'; }
                    $("#tipo_relatorio").html(' DE FIADO EXCLUÍDAS: ' + qtd_produtos_show + itens);
                    
                    $(".rel_dados_bd").html('');
                    
        		    if (qtd_produtos-1) {
                        $(".rel_dados_bd").html('<div class="button_grafico_pdf_rel"><button type="button" onclick="gerarGrafico(\'chart_rel_fiado_excluidas\')" class="btn btn-warning btn-sm">Gráfico</button><button type="button" onclick="window.open(\'pdf_rel_fiado_excluidas.php\')" class="btn btn-danger btn-sm margin-left">PDF</button></div>');
                        $(".rel_dados_bd").append('<div class="divTabela_bd"><div class="divTableHeading_acesso divDados_bd_fiado_excluido"><div class="divTableRow"><div class="divTableHead center gray">#ID</div><div class="divTableHead center">#ID FIADO</div><div class="divTableHead cell_data center">DATA FIADO</div><div class="divTableHead center">CLIENTE</div><div class="divTableHead center">QTE</div><div class="divTableHead cell_desc_produto center">PRODUTO</div><div class="divTableHead center">VLR COMPRA</div><div class="divTableHead center">VLR VENDA</div><div class="divTableHead center">DESC</div><div class="divTableHead center">TOTAL</div><div class="divTableHead center">RESP</div><div class="divTableHead center">EXCLUSÃO</div><div class="divTableHead center">EXCLUÍDO POR</div></div></div>');
        		    } else {
        		        $(".rel_dados_bd").html('<h7> SEM DADOS </h7>');
        		    }
        		    
        		    
        		    let qte_total = 0;
        		    let valor_venda_total = 0;
        		    let desconto_total = 0;

                    for(p=0; p<qtd_produtos-1; p++) {
                        let valor_compra = parseFloat(obj[p]["valor_compra"]).toFixed(2).replace(".",",");
                        let valor_venda = parseFloat(obj[p]["valor_venda"]).toFixed(2).replace(".",",");
                        let desconto = parseFloat(obj[p]["desconto"]).toFixed(2).replace(".",",");
                        let total = parseFloat(obj[p]["qte"]*obj[p]["valor_venda"]-obj[p]["desconto"]).toFixed(2);
                        let data_venda = obj[p]["data_venda"];
                        let data_excluido  = obj[p]["data_excluido"];
                        let excluido_por  = obj[p]["excluido_por"];
                        
                        qte_total = Number(qte_total) + Number(obj[p]["qte"]);
                        valor_venda_total = parseFloat(valor_venda_total) + parseFloat(total);
                        desconto_total = parseFloat(desconto_total) + parseFloat(obj[p]["desconto"]);

                        $(".divDados_bd_fiado_excluido").append('<div class="divTableRow"><div class="divTableCell center gray">'+obj[p]["id"]+'</div><div class="divTableCell center">'+obj[p]["id_venda"]+'</div><div class="divTableCell center">'+data_venda+'</div><div class="divTableCell center">'+obj[p]["nome_cliente"]+'</div><div class="divTableCell center">'+obj[p]["qte"]+'</div><div class="divTableCell center">'+obj[p]["descricao_produto"]+'</div><div class="divTableCell center">'+valor_compra+'</div><div class="divTableCell center">'+valor_venda+'</div><div class="divTableCell center">'+desconto+'</div><div class="divTableCell center">'+total.replace(".",",")+'</div><div class="divTableCell center">'+obj[p]["resp"]+'</div><div class="divTableCell center">'+data_excluido+'</div><div class="divTableCell center">'+excluido_por+'</div></div>');
                    
                    }
                    
                    $(".divDados_bd_fiado_excluido").append('<div class="divTableRow"><div class="divTableCell center"><b>TOTAL</b></div><div class="divTableCell center">-</div><div class="divTableCell center">-</div><div class="divTableCell center">-</div><div class="divTableCell center"><b>'+qte_total+'</b></div><div class="divTableCell center">-</div><div class="divTableCell center">-</div><div class="divTableCell center"><b>-</b></div><div class="divTableCell center"><b>'+desconto_total.toFixed(2).replace(".",",")+'</b></div><div class="divTableCell center"><b>'+valor_venda_total.toFixed(2).replace('.',',')+'</b></div><div class="divTableCell center">-</div><div class="divTableCell center">-</div><div class="divTableCell center">-</div></div>');
                    
                    $(".divTabela_bd").append('</div>');
                    $(".rel_dados_bd").slideDown("fast");
                    
        		},
    	    
                beforeSend: function(){
                    $(".loader").css({display:'block'});
                }
          
            }).done(function() {
                $(".loader").css({display:'none'});
            });
        
            return false;
        });
        
        
        
        $("#rel_vendas_excluidas").on("click", function() {
            $.ajax({
        	    url: "save.php",
        		type: "POST",
        		data: {
        			type:29,
        		},
        		cache: false,
        		success: function(dataResult){
        		    const obj = JSON.parse(dataResult);
        		    $(".tooltip").tooltip("hide");
                    var qtd_produtos = 0;
                    var key_produtos;
                    for(key_produtos in obj) {
                        if(obj.hasOwnProperty(key_produtos)) {
                            qtd_produtos++;
                      }
                    }
                    
                    let qtd_produtos_show = qtd_produtos-1;
                    if (qtd_produtos_show == 0) { qtd_produtos_show = 'nenhum'; }
                    if (qtd_produtos-1 <= 1) { itens = ' registro'; } else { itens = ' registros'; }
                    $("#tipo_relatorio").html(' DE VENDAS EXCLUÍDAS: ' + qtd_produtos_show + itens);
                    
                    $(".rel_dados_bd").html('');
                    
        		    if (qtd_produtos-1) {
                        $(".rel_dados_bd").html('<div class="button_grafico_pdf_rel"><button type="button" onclick="gerarGrafico(\'chart_rel_vendas_excluidas\')" class="btn btn-warning btn-sm">Gráfico</button><button type="button" onclick="window.open(\'pdf_rel_vendas_excluidas.php\')" class="btn btn-danger btn-sm margin-left">PDF</button></div>');
                        $(".rel_dados_bd").append('<div class="divTabela_bd"><div class="divTableHeading_acesso divDados_bd_vendas_excluidas"><div class="divTableRow"><div class="divTableHead center gray">#ID</div><div class="divTableHead center">#ID VENDA</div><div class="divTableHead cell_data center">DATA</div><div class="divTableHead center">CLIENTE</div><div class="divTableHead center">QTE</div><div class="divTableHead cell_desc_produto center">PRODUTO</div><div class="divTableHead center">VLR COMP</div><div class="divTableHead center">VLR VEND</div><div class="divTableHead center">DESC</div><div class="divTableHead center">TOTAL</div><div class="divTableHead center">RESP</div><div class="divTableHead center">EXCLUSÃO</div><div class="divTableHead center">EXCLUÍDO POR</div></div></div>');
        		    } else {
        		        $(".rel_dados_bd").html('<h7> SEM DADOS </h7>');
        		    }
        		    
        		    var qte_total = 0;
        		    var lucro_total = 0;
        		    var desconto_total = 0;
        		    var valor_total = 0;

                    for(p=0; p<qtd_produtos-1; p++) {
                        let descricao  = obj[p]["descricao_produto"];
                        let valor_compra = parseFloat(obj[p]["valor_compra"]).toFixed(2);
                        let valor_venda = parseFloat(obj[p]["valor_venda"]).toFixed(2);
                        let lucro = parseFloat(obj[p]["lucro"]).toFixed(2);
                        let desconto = parseFloat(obj[p]["desconto"]).toFixed(2);
                        let total = parseFloat(obj[p]["qte"]*obj[p]["valor_venda"]-parseFloat(obj[p]["desconto"]));
                        let data_venda_bd = obj[p]["data_venda"];
                        let fiado_em_bd  = obj[p]["fiado_em"];
                        let resp  = obj[p]["resp"];
                        
                        let data_excluido_bd  = obj[p]["data_excluido"];
                        let excluido_por  = obj[p]["excluido_por"];
                        
                        let data_fiado_em = "";
                        
                        lucro_total = parseFloat(lucro_total) + parseFloat(obj[p]["lucro"]);
                        desconto_total = parseFloat(desconto_total) + parseFloat(obj[p]["desconto"]);
                        valor_total = parseFloat(valor_total) + parseFloat(total);
                        
                        qte_total = Number(qte_total) + Number(obj[p]["qte"]);

                        var data_venda = data_venda_bd
                        var data_excluido = data_excluido_bd.substr(8,2)+'/'+data_excluido_bd.substr(5,2)+'/'+data_excluido_bd.substr(2,2)+data_excluido_bd.substr(10);
                        

                        if (obj[p]["fiado_em"] != null) { 
                            var fiado_em = fiado_em_bd.substr(8,2)+'/'+fiado_em_bd.substr(5,2)+'/'+fiado_em_bd.substr(2,2)+fiado_em_bd.substr(10);
                            data_fiado_em = " <br><span class='gray'>"+fiado_em+"</span>"; 
                        }

                        $(".divDados_bd_vendas_excluidas").append('<div class="divTableRow"><div class="divTableCell center gray">'+obj[p]["id"]+'</div><div class="divTableCell center">'+obj[p]["id_venda"]+'</div><div class="divTableCell center">'+data_venda+' '+data_fiado_em+'</div><div class="divTableCell center">'+obj[p]["nome_cliente"]+'</div><div class="divTableCell center">'+obj[p]["qte"].replace(".", ",")+'</div><div class="divTableCell center">'+descricao+'</div><div class="divTableCell center">'+valor_compra.replace(".", ",")+'</div><div class="divTableCell center">'+valor_venda.replace(".", ",")+'</div><div class="divTableCell center">'+desconto.replace(".", ",")+'</div><div class="divTableCell center">'+total.toFixed(2).replace(".", ",")+'</div><div class="divTableCell center">'+resp+'</div><div class="divTableCell center">'+data_excluido+'</div><div class="divTableCell center">'+excluido_por+'</div></div>');
                    
                    }
                    
                    $(".divDados_bd_vendas_excluidas").append('<div class="divTableRow"><div class="divTableCell center"><b>TOTAL</b></div><div class="divTableCell center">-</div><div class="divTableCell center">-</div><div class="divTableCell center">-</div><div class="divTableCell center"><b>'+qte_total+'</b></div><div class="divTableCell center">-</div><div class="divTableCell center">-</div><div class="divTableCell center">-</div><div class="divTableCell center"><b>'+desconto_total.toFixed(2).replace(".", ",")+'</b></div><div class="divTableCell center"><b>'+valor_total.toFixed(2).replace(".", ",")+'</b></div><div class="divTableCell center">-</div><div class="divTableCell center">-</div><div class="divTableCell center">-</div></div>');
                    
                    $(".divTabela_bd").append('</div>');
                    $(".rel_dados_bd").slideDown("fast");
                    
        		},
    	    
                beforeSend: function(){
                    $(".loader").css({display:'block'});
                }
          
            }).done(function() {
                $(".loader").css({display:'none'});
            });
            
            return false;
        });
        
        
        
        $("#rel_vendas").on("click", function() {
            $.ajax({
        	    url: "save.php",
        		type: "POST",
        		data: {
        			type:30,
        		},
        		cache: false,
        		success: function(dataResult){
        		    const obj = JSON.parse(dataResult);
        		    $(".tooltip").tooltip("hide");
                    var qtd_produtos = 0;
                    var key_produtos;
                    for(key_produtos in obj) {
                        if(obj.hasOwnProperty(key_produtos)) {
                            qtd_produtos++;
                      }
                    }
                    
                    let qtd_produtos_show = qtd_produtos-1;
                    if (qtd_produtos_show == 0) { qtd_produtos_show = 'nenhum'; }
                    if (qtd_produtos-1 <= 1) { itens = ' registro'; } else { itens = ' registros'; }
                    $("#tipo_relatorio").html(' DE VENDAS: ' + qtd_produtos_show + itens);
                    
                    $(".rel_dados_bd").html('');
                    
        		    if (qtd_produtos-1) {
                        $(".rel_dados_bd").html('<div class="button_grafico_pdf_rel"><button type="button" onclick="gerarGrafico(\'chart_rel_vendas\')" class="btn btn-warning btn-sm">Gráfico</button><button type="button" onclick="window.open(\'pdf_rel_vendas.php\')" class="btn btn-danger btn-sm margin-left">PDF</button></div>');
                        $(".rel_dados_bd").append('<div class="divTabela_bd"><div class="divTableHeading_acesso divDados_bd_vendas"><div class="divTableRow"><div class="divTableHead center gray">#ID</div><div class="divTableHead cell_data center">DATA</div><div class="divTableHead center">CLIENTE</div><div class="divTableHead center">QTE</div><div class="divTableHead cell_desc_produto center">PRODUTO</div><div class="divTableHead center">VLR COMP</div><div class="divTableHead center">VLR VEND</div><div class="divTableHead center">DESC</div><div class="divTableHead center">TOTAL</div><div class="divTableHead center">RESP</div></div></div>');
        		    } else {
        		        $(".rel_dados_bd").html('<h7> SEM DADOS </h7>');
        		    }
        		    
        		    var qte_total = 0;
        		    var lucro_total = 0;
        		    var desconto_total = 0;
        		    var valor_total = 0;

                    for(p=0; p<qtd_produtos-1; p++) {
                        let descricao  = obj[p]["descricao_produto"];
                        let valor_compra = parseFloat(obj[p]["valor_compra"]).toFixed(2);
                        let valor_venda = parseFloat(obj[p]["valor_venda"]).toFixed(2);
                        let lucro = parseFloat(obj[p]["lucro"]).toFixed(2);
                        let desconto = parseFloat(obj[p]["desconto"]).toFixed(2);
                        let total = parseFloat(obj[p]["qte"]*obj[p]["valor_venda"]-parseFloat(obj[p]["desconto"]));
                        let data_venda_bd = obj[p]["data_venda"];
                        let fiado_em_bd  = obj[p]["fiado_em"];
                        let resp  = obj[p]["resp"];
                        let data_fiado_em = "";
                        
                        lucro_total = parseFloat(lucro_total) + parseFloat(obj[p]["lucro"]);
                        desconto_total = parseFloat(desconto_total) + parseFloat(obj[p]["desconto"]);
                        valor_total = parseFloat(valor_total) + parseFloat(total);
                        
                        qte_total = Number(qte_total) + Number(obj[p]["qte"]);

                        var data_venda = data_venda_bd;
                        
                        //var fiado_em = obj[p]["fiado_em"].substr(0,6);
                        //var ano_fiado_em = obj[p]["fiado_em"].substr(10,2);

                        if (obj[p]["fiado_em"] != null) { 
                            var fiado_em = fiado_em_bd.substr(8,2)+'/'+fiado_em_bd.substr(5,2)+'/'+fiado_em_bd.substr(2,2)+fiado_em_bd.substr(10);;
                            data_fiado_em = " <br><span class='gray'>"+fiado_em+"</span>"; 
                        }

                        $(".divDados_bd_vendas").append('<div class="divTableRow"><div class="divTableCell center gray">'+obj[p]["id_venda"]+'</div><div class="divTableCell center">'+data_venda.toString()+' '+data_fiado_em.toString()+'</div><div class="divTableCell center">'+obj[p]["nome_cliente"]+'</div><div class="divTableCell center">'+obj[p]["qte"].replace(".", ",")+'</div><div class="divTableCell center">'+descricao+'</div><div class="divTableCell center">'+valor_compra.replace(".", ",")+'</div><div class="divTableCell center">'+valor_venda.replace(".", ",")+'</div><div class="divTableCell center">'+desconto.replace(".", ",")+'</div><div class="divTableCell center">'+total.toFixed(2).replace(".", ",")+'</div><div class="divTableCell center">'+resp+'</div></div>');
                    }
                    
                    $(".divDados_bd_vendas").append('<div class="divTableRow"><div class="divTableCell center"><b>TOTAL</b></div><div class="divTableCell center">-</div><div class="divTableCell center">-</div><div class="divTableCell center"><b>'+qte_total+'</b></div><div class="divTableCell center">-</div><div class="divTableCell center">-</div><div class="divTableCell center">-</div><div class="divTableCell center"><b>'+desconto_total.toFixed(2).replace(".", ",")+'</b></div><div class="divTableCell center"><b>'+valor_total.toFixed(2).replace(".", ",")+'</b></div><div class="divTableCell center">-</div></div>');
                    
                    $(".divTabela_bd").append('</div>');
                    $(".rel_dados_bd").slideDown("fast");
                    
        		},
    	    
                beforeSend: function(){
                    $(".loader").css({display:'block'});
                }
          
            }).done(function() {
                $(".loader").css({display:'none'});
            });
            
            return false;
        });
        
        
        
        $("#rel_fiado").on("click", function() {
            $.ajax({
        	    url: "save.php",
        		type: "POST",
        		data: {
        			type:31,
        		},
        		cache: false,
        		success: function(dataResult){
        		    const obj = JSON.parse(dataResult);
        		    $(".tooltip").tooltip("hide");
                    var qtd_produtos = 0;
                    var key_produtos;
                    for(key_produtos in obj) {
                        if(obj.hasOwnProperty(key_produtos)) {
                            qtd_produtos++;
                      }
                    }
                    
                    let qtd_produtos_show = qtd_produtos-1;
                    if (qtd_produtos_show == 0) { qtd_produtos_show = 'nenhum'; }
                    if (qtd_produtos-1 <= 1) { itens = ' registro'; } else { itens = ' registros'; }
                    $("#tipo_relatorio").html(' DE FIADO: ' + qtd_produtos_show + itens);
                    
                    $(".rel_dados_bd").html('');
                    
        		    if (qtd_produtos-1) {
                        $(".rel_dados_bd").html('<div class="button_grafico_pdf_rel"><button type="button" onclick="gerarGrafico(\'chart_rel_fiado\')" class="btn btn-warning btn-sm">Gráfico</button><button type="button" onclick="window.open(\'pdf_rel_fiado.php\')" class="btn btn-danger btn-sm margin-left">PDF</button></div>');
                        $(".rel_dados_bd").append('<div class="divTabela_bd"><div class="divTableHeading_acesso divDados_bd_fiado"><div class="divTableRow"><div class="divTableHead center gray">#ID</div><div class="divTableHead cell_data center">DATA</div><div class="divTableHead center">CLIENTE</div><div class="divTableHead center">QTE</div><div class="divTableHead cell_desc_produto center">PRODUTO</div><div class="divTableHead center">VLR COMPRA</div><div class="divTableHead center">VLR VENDA</div><div class="divTableHead center">DESC</div><div class="divTableHead center">TOTAL</div><div class="divTableHead center">RESP</div></div></div>');
        		    } else {
        		        $(".rel_dados_bd").html('<h7> SEM DADOS </h7>');
        		    }
        		    
        		    let qte_total = 0;
        		    let valor_venda_total = 0;
        		    let desconto_total = 0;

                    for(p=0; p<qtd_produtos-1; p++) {
                        let valor_compra = parseFloat(obj[p]["valor_compra"]).toFixed(2);
                        let valor_venda = parseFloat(obj[p]["valor_venda"]).toFixed(2);
                        let desconto = parseFloat(obj[p]["desconto"]).toFixed(2);
                        let total = parseFloat(obj[p]["qte"]*obj[p]["valor_venda"]-obj[p]["desconto"]).toFixed(2);
                        let data_venda = obj[p]["data_venda"];
                        let fiado_em  = obj[p]["fiado_em"];
                        let data_fiado_em = "";
                        let resp  = obj[p]["resp"];
                        
                        qte_total = Number(qte_total) + Number(obj[p]["qte"]);
                        valor_venda_total = parseFloat(valor_venda_total) + parseFloat(total);
                        desconto_total = parseFloat(desconto_total) + parseFloat(obj[p]["desconto"]);
                        
                        if (fiado_em != null) { data_fiado_em = " <br><span class='gray'>"+fiado_em.substr(8,2)+'/'+fiado_em.substr(5,2)+'/'+fiado_em.substr(2,2)+fiado_em.substr(10)+"</span>"; }

                        $(".divDados_bd_fiado").append('<div class="divTableRow"><div class="divTableCell center gray">'+obj[p]["id_venda"]+'</div><div class="divTableCell center">'+data_venda+data_fiado_em+'</div><div class="divTableCell center">'+obj[p]["nome_cliente"]+'</div><div class="divTableCell center">'+obj[p]["qte"]+'</div><div class="divTableCell center">'+obj[p]["descricao_produto"]+'</div><div class="divTableCell center">'+valor_compra.replace('.',',')+'</div><div class="divTableCell center">'+valor_venda.replace('.',',')+'</div><div class="divTableCell center">'+desconto.replace('.',',')+'</div><div class="divTableCell center">'+total.replace('.',',')+'</div><div class="divTableCell center">'+resp+'</div></div>');
                    }
                    
                    $(".divDados_bd_fiado").append('<div class="divTableRow"><div class="divTableCell center"><b>TOTAL</b></div><div class="divTableCell center">-</div><div class="divTableCell center">-</div><div class="divTableCell center"><b>'+qte_total+'</b></div><div class="divTableCell center">-</div><div class="divTableCell center">-</div><div class="divTableCell center">-</div><div class="divTableCell center"><b>'+desconto_total.toFixed(2).replace('.',',')+'</b></div><div class="divTableCell center"><b>'+valor_venda_total.toFixed(2).replace('.',',')+'</b></div><div class="divTableCell center">-</div></div>');
                    
                    $(".divTabela_bd").append('</div>');
                    $(".rel_dados_bd").slideDown("fast");
                    
        		},
    	    
                beforeSend: function(){
                    $(".loader").css({display:'block'});
                }
          
            }).done(function() {
                $(".loader").css({display:'none'});
            });
            
            return false;
        });
        
        
        
        $("#rel_lucro").on("click", function() {
            $.ajax({
        	    url: "save.php",
        		type: "POST",
        		data: {
        			type:32,
        		},
        		cache: false,
        		success: function(dataResult){
        		    const obj = JSON.parse(dataResult);
        		    $(".tooltip").tooltip("hide");
                    var qtd_produtos = 0;
                    var key_produtos;
                    for(key_produtos in obj) {
                        if(obj.hasOwnProperty(key_produtos)) {
                            qtd_produtos++;
                      }
                    }
                    
                    let qtd_produtos_show = qtd_produtos-1;
                    if (qtd_produtos_show == 0) { qtd_produtos_show = 'nenhum'; }
                    if (qtd_produtos-1 <= 1) { itens = ' registro'; } else { itens = ' registros'; }
                    $("#tipo_relatorio").html(' DE LUCRO: ' + qtd_produtos_show + itens);
                    
                    $(".rel_dados_bd").html('');
                    
        		    if (qtd_produtos-1) {
                        $(".rel_dados_bd").html('<div class="button_grafico_pdf_rel"><button type="button" onclick="gerarGrafico(\'chart_rel_lucro\')" class="btn btn-warning btn-sm">Gráfico</button><button type="button" onclick="window.open(\'pdf_rel_lucro.php\')" class="btn btn-danger btn-sm margin-left">PDF</button></div>');
                        $(".rel_dados_bd").append('<div class="divTabela_bd"><div class="divTableHeading_acesso divDados_bd_lucro"><div class="divTableRow"><div class="divTableHead center gray">#ID</div><div class="divTableHead cell_data center">DATA</div><div class="divTableHead center">CLIENTE</div><div class="divTableHead center">QTE</div><div class="divTableHead cell_desc_produto center">PRODUTO</div><div class="divTableHead center">VLR COMP</div><div class="divTableHead center">VLR VEND</div><div class="divTableHead center">DESC</div><div class="divTableHead center">TOTAL</div><div class="divTableHead center">LUCRO</div><div class="divTableHead center">RESP</div></div></div>');
        		    } else {
        		        $(".rel_dados_bd").html('<h7> SEM DADOS </h7>');
        		    }
        		    
        		    var qte_total = 0;
        		    var lucro_total = 0;
        		    var desconto_total = 0;
        		    var valor_total = 0;

                    for(p=0; p<qtd_produtos-1; p++) {
                        let descricao  = obj[p]["descricao_produto"];
                        let valor_compra = parseFloat(obj[p]["valor_compra"]).toFixed(2);
                        let valor_venda = parseFloat(obj[p]["valor_venda"]).toFixed(2);
                        let lucro = parseFloat(obj[p]["lucro"]).toFixed(2);
                        let desconto = parseFloat(obj[p]["desconto"]).toFixed(2);
                        let total = parseFloat(obj[p]["qte"]*obj[p]["valor_venda"]-parseFloat(obj[p]["desconto"]));
                        let data_venda_bd = obj[p]["data_venda"];
                        let fiado_em_bd  = obj[p]["fiado_em"];
                        let resp  = obj[p]["resp"];
                        let data_fiado_em = "";
                        
                        lucro_total = parseFloat(lucro_total) + parseFloat(obj[p]["lucro"]);
                        desconto_total = parseFloat(desconto_total) + parseFloat(obj[p]["desconto"]);
                        valor_total = parseFloat(valor_total) + parseFloat(total);
                        
                        qte_total = Number(qte_total) + Number(obj[p]["qte"]);

                        var data_venda = data_venda_bd;
                        
                        //var fiado_em = obj[p]["fiado_em"].substr(0,6);
                        //var ano_fiado_em = obj[p]["fiado_em"].substr(10,2);

                        if (obj[p]["fiado_em"] != null) { 
                            var fiado_em = fiado_em_bd.substr(8,2)+'/'+fiado_em_bd.substr(5,2)+'/'+fiado_em_bd.substr(2,2)+fiado_em_bd.substr(10);
                            data_fiado_em = " <br><span class='gray'>"+fiado_em+"</span>"; 
                        }

                        $(".divDados_bd_lucro").append('<div class="divTableRow"><div class="divTableCell center gray">'+obj[p]["id_venda"]+'</div><div class="divTableCell center">'+data_venda.toString()+' '+data_fiado_em.toString()+'</div><div class="divTableCell center">'+obj[p]["nome_cliente"]+'</div><div class="divTableCell center">'+obj[p]["qte"].replace(".", ",")+'</div><div class="divTableCell center">'+descricao+'</div><div class="divTableCell center">'+valor_compra.replace(".", ",")+'</div><div class="divTableCell center">'+valor_venda.replace(".", ",")+'</div><div class="divTableCell center">'+desconto.replace(".", ",")+'</div><div class="divTableCell center">'+total.toFixed(2).replace(".", ",")+'</div><div class="divTableCell center">'+lucro.replace(".", ",")+'</div><div class="divTableCell center">'+resp+'</div></div>');
                    
                    }
                    
                    $(".divDados_bd_lucro").append('<div class="divTableRow"><div class="divTableCell center"><b>TOTAL</b></div><div class="divTableCell center">-</div><div class="divTableCell center">-</div><div class="divTableCell center"><b>'+qte_total+'</b></div><div class="divTableCell center">-</div><div class="divTableCell center">-</div><div class="divTableCell center">-</div><div class="divTableCell center"><b>'+desconto_total.toFixed(2).replace(".", ",")+'</b></div><div class="divTableCell center"><b>'+valor_total.toFixed(2).replace(".", ",")+'</b></div><div class="divTableCell center"><b>'+lucro_total.toFixed(2).replace(".", ",")+'</b></div><div class="divTableCell center">-</div></div>');
                    
                    $(".divTabela_bd").append('</div>');
                    $(".rel_dados_bd").slideDown("fast");
                    
        		},
    	    
                beforeSend: function(){
                    $(".loader").css({display:'block'});
                }
          
            }).done(function() {
                $(".loader").css({display:'none'});
            });
            
            return false;    
        });
        
        
        
        $("#rel_clientes_alterados").on("click", function() {
            $.ajax({
        	    url: "save.php",
        		type: "POST",
        		data: {
        			type:33
        		},
        		cache: false,
        		success: function(dataResult){
        		    const obj = JSON.parse(dataResult);
                    $(".tooltip").tooltip("hide");
        		    $(".rel_dados_bd").html('');
                    
        		    if (obj[0]["id_cliente"]) {
                        $(".rel_dados_bd").html('<div class="button_grafico_pdf_rel"><button type="button" onclick="gerarGrafico(\'chart_rel_clientes_alterados\')" class="btn btn-warning btn-sm">Gráfico</button><button type="button" onclick="window.open(\'pdf_rel_clientes_alterados.php\')" class="btn btn-danger btn-sm margin-left">PDF</button></div>');
                        $(".rel_dados_bd").append('<div class="divTabela_bd"><div class="divTableHeading_acesso divDados_bd_clientes_alterados"><div class="divTableRow"><div class="divTableHead center gray">#ID</div><div class="divTableHead center">NOME</div><div class="divTableHead center">NOME ANTIGO</div><div class="divTableHead center">TELEFONE</div><div class="divTableHead center">TELEFONE ANTIGO</div><div class="divTableHead center">CPF</div><div class="divTableHead center">CPF ANTIGO</div><div class="divTableHead center">RESP</div><div class="divTableHead cell_data center">DATA ALTERAÇÃO</div><div class="divTableHead center">ALTERADO POR</div></div></div>');
        		    } else {
        		        $(".rel_dados_bd").html('<h7> SEM DADOS </h7>');
        		    }

                    var qtd_clientes = 0;
                    var key_clientes;
                    for(key_clientes in obj) {
                        if(obj.hasOwnProperty(key_clientes)) {
                            qtd_clientes++;
                      }
                    }
                    
                    let qtd_clientes_show = qtd_clientes-1;
                    if (qtd_clientes_show == 0) { qtd_clientes_show = 'nenhum'; }
                    if (qtd_clientes-1 <= 1) { itens = ' registro'; } else { itens = ' registros'; }
                    $("#tipo_relatorio").html(' DE CLIENTES ALTERADOS: ' + qtd_clientes_show + itens);

                    for(c=0; c<qtd_clientes-1; c++) {
                        data_alteracao = obj[c]["data_alteracao"].substr(8,2)+'/'+obj[c]["data_alteracao"].substr(5,2)+'/'+obj[c]["data_alteracao"].substr(2,2)+obj[c]["data_alteracao"].substr(10);
                        $(".divDados_bd_clientes_alterados").append('<div class="divTableRow"><div class="divTableCell center gray">'+obj[c]["id_cliente"]+'</div><div class="divTableCell center">'+obj[c]["nome"]+'</div><div class="divTableCell center">'+obj[c]["nome_antigo"]+'</div><div class="divTableCell center">'+obj[c]["telefone"]+'</div><div class="divTableCell center">'+obj[c]["telefone_antigo"]+'</div><div class="divTableCell center">'+obj[c]["cpf"]+'</div><div class="divTableCell center">'+obj[c]["cpf_antigo"]+'</div><div class="divTableCell center">'+obj[c]["resp"]+'</div><div class="divTableCell center">'+data_alteracao+'</div><div class="divTableCell center">'+obj[c]["alterado_por"]+'</div></div>');
                    }
                    
                    $(".divTabela_bd").append('</div>');
                    $(".rel_dados_bd").slideDown("fast");
                    
        		},
    	    
                beforeSend: function(){
                    $(".loader").css({display:'block'});
                }
      
            }).done(function() {
                $(".loader").css({display:'none'});
            });
            
            return false;
        });
        
        
        
        
        $("#rel_produtos").on("click", function() {
            $.ajax({
        	    url: "save.php",
        		type: "POST",
        		data: {
        			type:75
        		},
        		cache: false,
        		success: function(dataResult){
        		    const obj = JSON.parse(dataResult);
        		    $(".tooltip").tooltip("hide");
                    $(".rel_dados_bd").html('');
                    
        		    if (obj[0]["id"]) {
                        $(".rel_dados_bd").html('<div class="button_grafico_pdf_rel"><button type="button" onclick="gerarGrafico(\'chart_rel_produtos\')" class="btn btn-warning btn-sm">Gráfico</button><button type="button" onclick="window.open(\'pdf_rel_produtos.php\')" class="btn btn-danger btn-sm margin-left">PDF</button></div>');
                        $(".rel_dados_bd").append('<div class="divTabela_bd"><div class="divTableHeading_acesso divDados_bd_produto"><div class="divTableRow"><div class="divTableHead gray center">#ID</div><div class="divTableHead cell_desc_produto center">DESCRIÇÃO</div><div class="divTableHead center">VLR COMP</div><div class="divTableHead center">VLR VEND</div><div class="divTableHead center">CADASTRADO EM</div><div class="divTableHead center">RESP</div></div></div>');
        		    } else {
        		        $(".rel_dados_bd").html('<h7> SEM DADOS </h7>');
        		    }

                    var qtd_produtos = 0;
                    var key_produtos;
                    for(key_produtos in obj) {
                        if(obj.hasOwnProperty(key_produtos)) {
                            qtd_produtos++;
                      }
                    }
                    
                    let qtd_produtos_show = qtd_produtos-1;
                    if (qtd_produtos_show == 0) { qtd_produtos_show = 'nenhum'; }
                    if (qtd_produtos-1 <= 1) { itens = ' registro'; } else { itens = ' registros'; }
                    $("#tipo_relatorio").html(' DE PRODUTOS: ' + qtd_produtos_show + itens);
                    
                    for(p=0; p<qtd_produtos-1; p++) {
                        let id = obj[p]["id"];
                        let descricao = obj[p]["descricao"];
                        let valor_compra = parseFloat(obj[p]["valor_compra"]).toFixed(2);
                        let valor_venda = parseFloat(obj[p]["valor_venda"]).toFixed(2);
                        //let data_criado = obj[p]["data"];
                        let resp = obj[p]["resp"];

                        data_criado = obj[p]["data"].substr(8,2)+'/'+obj[p]["data"].substr(5,2)+'/'+obj[p]["data"].substr(2,2)+obj[p]["data"].substr(10);
                        $(".divDados_bd_produto").append('<div class="divTableRow"><div class="divTableCell gray center">'+obj[p]["id"]+'</div><div class="divTableCell center">'+obj[p]["descricao"]+'</div><div class="divTableCell center">'+valor_compra.replace(".",",")+'</div><div class="divTableCell center">'+valor_venda.replace(".",",")+'</div><div class="divTableCell center">'+data_criado+'</div><div class="divTableCell center">'+obj[p]["resp"]+'</div></div>');
                    }
                    
                    $(".divTabela_bd").append('</div>');
                    $(".rel_dados_bd").slideDown("fast");
                    
        		},
    	    
                beforeSend: function(){
                    $(".loader").css({display:'block'});
                }
          
            }).done(function() {
                $(".loader").css({display:'none'});
            });
        
            return false;
        });
        
        
        
        $("#rel_produtos_excluidos").on("click", function() {
            $.ajax({
        	    url: "save.php",
        		type: "POST",
        		data: {
        			type:34
        		},
        		cache: false,
        		success: function(dataResult){
        		    const obj = JSON.parse(dataResult);
        		    $(".tooltip").tooltip("hide");
                    $(".rel_dados_bd").html('');
                    
        		    if (obj[0]["id_produto_excluido"]) {
                        $(".rel_dados_bd").html('<div class="button_grafico_pdf_rel"><button type="button" onclick="gerarGrafico(\'chart_rel_produtos_excluidos\')" class="btn btn-warning btn-sm">Gráfico</button><button type="button" onclick="window.open(\'pdf_rel_produtos_excluidos.php\')" class="btn btn-danger btn-sm margin-left">PDF</button></div>');
                        $(".rel_dados_bd").append('<div class="divTabela_bd"><div class="divTableHeading_acesso divDados_bd_produto_excluido"><div class="divTableRow"><div class="divTableHead gray center">#ID</div><div class="divTableHead center">#ID PROD</div><div class="divTableHead cell_desc_produto center">DESCRIÇÃO</div><div class="divTableHead center">VLR COMP</div><div class="divTableHead center">VLR VEND</div><div class="divTableHead center">DTA INSERIDO</div><div class="divTableHead center">RESP</div><div class="divTableHead center">EXCLUSÃO</div><div class="divTableHead center">EXCLUÍDO POR</div></div></div>');
        		    } else {
        		        $(".rel_dados_bd").html('<h7> SEM DADOS </h7>');
        		    }

                    var qtd_produtos = 0;
                    var key_produtos;
                    for(key_produtos in obj) {
                        if(obj.hasOwnProperty(key_produtos)) {
                            qtd_produtos++;
                      }
                    }
                    
                    let qtd_produtos_show = qtd_produtos-1;
                    if (qtd_produtos_show == 0) { qtd_produtos_show = 'nenhum'; }
                    if (qtd_produtos-1 <= 1) { itens = ' registro'; } else { itens = ' registros'; }
                    $("#tipo_relatorio").html(' DE PRODUTOS EXCLUÍDOS: ' + qtd_produtos_show + itens);
                    
                    for(p=0; p<qtd_produtos-1; p++) {
                        let id_produto_excluido = parseFloat(obj[p]["id_produto_excluido"]).toFixed(2);
                        let descricao = obj[p]["descricao"];
                        let valor_compra = parseFloat(obj[p]["valor_compra"]).toFixed(2);
                        let valor_venda = parseFloat(obj[p]["valor_venda"]).toFixed(2);
                        let data_inserido = obj[p]["data_inserido"];
                        let data_excluido = obj[p]["data_excluido"];
                        let excluido_por = obj[p]["excluido_por"];
                        
                        data_inserido = obj[p]["data_inserido"].substr(8,2)+'/'+obj[p]["data_inserido"].substr(5,2)+'/'+obj[p]["data_inserido"].substr(2,2)+obj[p]["data_inserido"].substr(10);
                        data_excluido = obj[p]["data_excluido"].substr(8,2)+'/'+obj[p]["data_excluido"].substr(5,2)+'/'+obj[p]["data_excluido"].substr(2,2)+obj[p]["data_excluido"].substr(10);
                        $(".divDados_bd_produto_excluido").append('<div class="divTableRow"><div class="divTableCell gray center">'+obj[p]["id_produto_excluido"]+'</div><div class="divTableCell center">'+obj[p]["id_produto"]+'</div><div class="divTableCell center">'+obj[p]["descricao"]+'</div><div class="divTableCell center">'+valor_compra.replace(".",",")+'</div><div class="divTableCell center">'+valor_venda.replace(".",",")+'</div><div class="divTableCell center">'+data_inserido+'</div><div class="divTableCell center">'+obj[p]["resp"]+'</div><div class="divTableCell center">'+data_excluido+'</div><div class="divTableCell center">'+excluido_por+'</div></div>');
                    }
                    
                    $(".divTabela_bd").append('</div>');
                    $(".rel_dados_bd").slideDown("fast");
                    
        		},
    	    
                beforeSend: function(){
                    $(".loader").css({display:'block'});
                }
          
            }).done(function() {
                $(".loader").css({display:'none'});
            });
        
            return false;
        });
        
        
        
        //ADICIONAR DEPÓSITO
        $("#btn_add_deposito").on("click", function() {
            var select_add_produtos_deposito = $(".select_produtos_deposito").val();
            var add_qte_deposito = $("#add_qte_deposito").val();

        	if(select_add_produtos_deposito && add_qte_deposito) {
                    $.ajax({
                		url: "save.php",
                		type: "POST",
                		data: {
                			type:39,
                			select_add_produtos_deposito: select_add_produtos_deposito,
                			add_qte_deposito: add_qte_deposito
                		},
                		cache: false,
                		success: function(dataResult){
                		    var obj = JSON.parse(dataResult);
                            $(".tooltip").tooltip("hide");
            				if(obj.statusCode==200){
            				    $("#error_deposito_modal").hide();
            				    $("#success_deposito_modal").slideDown("fast");
            					$("#success_deposito_modal").html("DEPÓSITO INSERIDO!");
            					
                                setTimeout(() => {
                                    $( "#success_deposito_modal" ).slideUp( "fast" );
                                }, "1000");
                                
                                setTimeout(() => {
                                    $( ".select_produtos_deposito" ).val('');
                                    $( "#add_qte_deposito" ).val('');
                                }, "1000");
            					
            				
            				    
            				    
            				    
            				    
            				    
                    		} else if(obj.statusCode==500){
        						$("#success_deposito_modal").hide("slow");
        						$("#error_deposito_modal").hide("slow");
        						$("#error_deposito_modal").slideDown("slow");
        						$('#error_deposito_modal').html('ERRO DE CONEXÃO!');
        						
                				setTimeout(() => {
                                    $( "#error_deposito_modal" ).slideUp( "slow" );
                                }, "4000");    				
        
            			    }
            				
            				
            				
            				
            				
            				
            				
            				
            				
            				
            				
            				
            				
            				
            				
                		},
            	    
                        beforeSend: function(){
                            $(".loader").css({display:"block"});
                        }
                  
                    }).done(function() {
                        $(".loader").css({display:"none"});
                        
                        carrega_deposito();
                        
                    });
                        
                } else {
            	    $("#success_deposito_modal").hide();
            	    $("#error_deposito_modal").hide();
            		$("#error_deposito_modal").slideDown("fast");
            		$("#error_deposito_modal").html("PREENCHA TODOS OS CAMPOS!");
            		
                    setTimeout(() => {
                        $( "#error_deposito_modal" ).slideUp( "fast" );
                    }, "4000");
                    
                    return false;
        	    }
        	
        });
        
        
        
        //ADICIONAR MILHO
        $("#btn_add_milho").on("click", function() {
            var add_qte_armazem_milho = $("#add_qte_armazem_milho").val().replace(",", ".");
            var add_fornecedor_armazem_milho = $("#add_fornecedor_armazem_milho").val();

        	if(add_qte_armazem_milho && add_fornecedor_armazem_milho) {
                $.ajax({
            		url: "save.php",
            		type: "POST",
            		data: {
            			type:40,
            			add_qte_armazem_milho: add_qte_armazem_milho,
            			add_fornecedor_armazem_milho: add_fornecedor_armazem_milho
            		},
            		cache: false,
            		success: function(dataResult){
            		    var obj = JSON.parse(dataResult);
                        $(".tooltip").tooltip("hide");
        				if(obj.statusCode==200){
        				    $("#error_milho_modal").hide();
        				    $("#success_milho_modal").slideDown("fast");
        					$("#success_milho_modal").html("CARREGAMENTO MILHO INSERIDO!");

                            setTimeout(() => {
                                $( "#success_milho_modal" ).slideUp( "fast" );
                            }, "1000");
                            
                            setTimeout(() => {
                                $( "#add_qte_armazem_milho" ).val('');
                                $( "#add_fornecedor_armazem_milho" ).val('');
                                
                                modal_carregamentos_milho();
                                atualiza_saco_milho();
                                            
                            }, "750");
                            
        				
        				    
        				    
        				    
        				} else if(obj.statusCode==500){
    						$("#success_milho_modal").hide("slow");
    						$("#error_milho_modal").hide("slow");
    						$("#error_milho_modal").slideDown("slow");
    						$('#error_milho_modal').html('ERRO DE CONEXÃO!');
    						
            				setTimeout(() => {
                                $( "#error_milho_modal" ).slideUp( "slow" );
                            }, "4000");    				
    
        			    }
        				
        				
        				
        				
        				
        				
        				
        				
        				
            		},
        	    
                    beforeSend: function(){
                        $(".loader").css({display:"block"});
                    }
              
                }).done(function() {
                    $(".loader").css({display:"none"});
                    return false;
                });
    
            } else {
        	    $("#success_milho_modal").hide();
        	    $("#error_milho_modal").hide();
        		$("#error_milho_modal").slideDown("fast");
        		$("#error_milho_modal").html("PREENCHA TODOS OS CAMPOS!");
        		
                setTimeout(() => {
                    $( "#error_milho_modal" ).slideUp( "fast" );
                }, "4000");
                
                return false;
    	    }
        	
        });
        
        //ADICIONAR SOJA
        $("#btn_add_soja").on("click", function() {
            var add_qte_armazem_soja = $("#add_qte_armazem_soja").val().replace(",", ".");
            var add_fornecedor_armazem_soja = $("#add_fornecedor_armazem_soja").val();

        	if(add_qte_armazem_soja && add_fornecedor_armazem_soja) {
                $.ajax({
            		url: "save.php",
            		type: "POST",
            		data: {
            			type:42,
            			add_qte_armazem_soja: add_qte_armazem_soja,
            			add_fornecedor_armazem_soja: add_fornecedor_armazem_soja
            		},
            		cache: false,
            		success: function(dataResult){
            		    var obj = JSON.parse(dataResult);
                        $(".tooltip").tooltip("hide");
        				if(obj.statusCode==200){
        				    $("#error_soja_modal").hide();
        				    $("#success_soja_modal").slideDown("fast");
        					$("#success_soja_modal").html("CARREGAMENTO SOJA INSERIDO!");

                            setTimeout(() => {
                                $( "#success_soja_modal" ).slideUp( "fast" );
                            }, "1000");
                            
                            setTimeout(() => {
                                $( "#add_qte_armazem_soja" ).val('');
                                $( "#add_fornecedor_armazem_soja" ).val('');
                                
                                modal_carregamentos_soja();
                                atualiza_saco_soja();
                                            
                            }, "750");
                            
                            
                            
                            
                            
        				} else if(obj.statusCode==500){
    						$("#success_soja_modal").hide("slow");
    						$("#error_soja_modal").hide("slow");
    						$("#error_soja_modal").slideDown("slow");
    						$('#error_soja_modal').html('ERRO DE CONEXÃO!');
    						
            				setTimeout(() => {
                                $( "#error_soja_modal" ).slideUp( "slow" );
                            }, "4000");    				
    
        			    }
        			    
        			    
        			    
            		},
        	    
                    beforeSend: function(){
                        $(".loader").css({display:"block"});
                    }
              
                }).done(function() {
                    $(".loader").css({display:"none"});
                    return false;
                });
    
            } else {
        	    $("#success_soja_modal").hide();
        	    $("#error_soja_modal").hide();
        		$("#error_soja_modal").slideDown("fast");
        		$("#error_soja_modal").html("PREENCHA TODOS OS CAMPOS!");
        		
                setTimeout(() => {
                    $( "#error_soja_modal" ).slideUp( "fast" );
                }, "4000");
                
                return false;
    	    }
        	
        });
        
        //ADICIONAR TRIGO
        $("#btn_add_trigo").on("click", function() {
            var add_qte_armazem_trigo = $("#add_qte_armazem_trigo").val().replace(",", ".");
            var add_fornecedor_armazem_trigo = $("#add_fornecedor_armazem_trigo").val();

        	if(add_qte_armazem_trigo && add_fornecedor_armazem_trigo) {
                $.ajax({
            		url: "save.php",
            		type: "POST",
            		data: {
            			type:41,
            			add_qte_armazem_trigo: add_qte_armazem_trigo,
            			add_fornecedor_armazem_trigo: add_fornecedor_armazem_trigo
            		},
            		cache: false,
            		success: function(dataResult){
            		    var obj = JSON.parse(dataResult);
                        $(".tooltip").tooltip("hide");
        				if(obj.statusCode==200){
        				    $("#error_trigo_modal").hide();
        				    $("#success_trigo_modal").slideDown("fast");
        					$("#success_trigo_modal").html("CARREGAMENTO TRIGO INSERIDO!");

                            setTimeout(() => {
                                $( "#success_trigo_modal" ).slideUp( "fast" );
                            }, "1000");
                            
                            setTimeout(() => {
                                $( "#add_qte_armazem_trigo" ).val('');
                                $( "#add_fornecedor_armazem_trigo" ).val('');
                                
                                modal_carregamentos_trigo();
                                atualiza_saco_trigo();
                                            
                            }, "750");
                            
                            
                            
                            
                            
                            
        				} else if(obj.statusCode==500){
    						$("#success_trigo_modal").hide("slow");
    						$("#error_trigo_modal").hide("slow");
    						$("#error_trigo_modal").slideDown("slow");
    						$('#error_trigo_modal').html('ERRO DE CONEXÃO!');
    						
            				setTimeout(() => {
                                $( "#error_trigo_modal" ).slideUp( "slow" );
                            }, "4000");    				
    
        			    }
        				
        				
        				
        				
        				
        				
        				
        				
            		},
        	    
                    beforeSend: function(){
                        $(".loader").css({display:"block"});
                    }
              
                }).done(function() {
                    $(".loader").css({display:"none"});
                    return false;
                });
    
            } else {
        	    $("#success_trigo_modal").hide();
        	    $("#error_trigo_modal").hide();
        		$("#error_trigo_modal").slideDown("fast");
        		$("#error_trigo_modal").html("PREENCHA TODOS OS CAMPOS!");
        		
                setTimeout(() => {
                    $( "#error_trigo_modal" ).slideUp( "fast" );
                }, "4000");
                
                return false;
    	    }
        	
        });
        
        //ADICIONAR CALCÁRIO
        $("#btn_add_calcario").on("click", function() {
            var add_qte_armazem_calcario = $("#add_qte_armazem_calcario").val().replace(",", ".");
            var add_fornecedor_armazem_calcario = $("#add_fornecedor_armazem_calcario").val();

        	if(add_qte_armazem_calcario && add_fornecedor_armazem_calcario) {
                $.ajax({
            		url: "save.php",
            		type: "POST",
            		data: {
            			type:46,
            			add_qte_armazem_calcario: add_qte_armazem_calcario,
            			add_fornecedor_armazem_calcario: add_fornecedor_armazem_calcario
            		},
            		cache: false,
            		success: function(dataResult){
            		    var obj = JSON.parse(dataResult);
                        $(".tooltip").tooltip("hide");
        				if(obj.statusCode==200){
        				    $("#error_calcario_modal").hide();
        				    $("#success_calcario_modal").slideDown("fast");
        					$("#success_calcario_modal").html("CARREGAMENTO calcario INSERIDO!");

                            setTimeout(() => {
                                $( "#success_calcario_modal" ).slideUp( "fast" );
                            }, "1000");
                            
                            setTimeout(() => {
                                $( "#add_qte_armazem_calcario" ).val('');
                                $( "#add_fornecedor_armazem_calcario" ).val('');
                                
                                modal_carregamentos_calcario();
                                atualiza_saco_calcario();
                                            
                            }, "750");
                            
                            
                            
        				} else if(obj.statusCode==500){
    						$("#success_calcario_modal").hide("slow");
    						$("#error_calcario_modal").hide("slow");
    						$("#error_calcario_modal").slideDown("slow");
    						$('#error_calcario_modal').html('ERRO DE CONEXÃO!');
    						
            				setTimeout(() => {
                                $( "#error_calcario_modal" ).slideUp( "slow" );
                            }, "4000");    				
    
        			    }
        			    
        			    
            		},
        	    
                    beforeSend: function(){
                        $(".loader").css({display:"block"});
                    }
              
                }).done(function() {
                    $(".loader").css({display:"none"});
                    return false;
                });
    
            } else {
        	    $("#success_calcario_modal").hide();
        	    $("#error_calcario_modal").hide();
        		$("#error_calcario_modal").slideDown("fast");
        		$("#error_calcario_modal").html("PREENCHA TODOS OS CAMPOS!");
        		
                setTimeout(() => {
                    $( "#error_calcario_modal" ).slideUp( "fast" );
                }, "4000");
                
                return false;
    	    }
        	
        });
        
        //ADICIONAR OLEO
        $("#btn_add_oleo").on("click", function() {
            var add_qte_armazem_oleo = $("#add_qte_armazem_oleo").val().replace(",", ".");
            var add_fornecedor_armazem_oleo = $("#add_fornecedor_armazem_oleo").val();

        	if(add_qte_armazem_oleo && add_fornecedor_armazem_oleo) {
                $.ajax({
            		url: "save.php",
            		type: "POST",
            		data: {
            			type:47,
            			add_qte_armazem_oleo: add_qte_armazem_oleo,
            			add_fornecedor_armazem_oleo: add_fornecedor_armazem_oleo
            		},
            		cache: false,
            		success: function(dataResult){
            		    var obj = JSON.parse(dataResult);
                        $(".tooltip").tooltip("hide");
        				if(obj.statusCode==200){
        				    $("#error_oleo_modal").hide();
        				    $("#success_oleo_modal").slideDown("fast");
        					$("#success_oleo_modal").html("CARREGAMENTO ÓLEO INSERIDO!");

                            setTimeout(() => {
                                $( "#success_oleo_modal" ).slideUp( "fast" );
                            }, "1000");
                            
                            setTimeout(() => {
                                $( "#add_qte_armazem_oleo" ).val('');
                                $( "#add_fornecedor_armazem_oleo" ).val('');
                                
                                modal_carregamentos_oleo();
                                atualiza_saco_oleo();
                                            
                            }, "750");
                            
                            
                            
        				} else if(obj.statusCode==500){
    						$("#success_oleo_modal").hide("slow");
    						$("#error_oleo_modal").hide("slow");
    						$("#error_oleo_modal").slideDown("slow");
    						$('#error_oleo_modal').html('ERRO DE CONEXÃO!');
    						
            				setTimeout(() => {
                                $( "#error_oleo_modal" ).slideUp( "slow" );
                            }, "4000");    				
    
        			    }
        			    
        			    
            		},
        	    
                    beforeSend: function(){
                        $(".loader").css({display:"block"});
                    }
              
                }).done(function() {
                    $(".loader").css({display:"none"});
                    return false;
                });
    
            } else {
        	    $("#success_oleo_modal").hide();
        	    $("#error_oleo_modal").hide();
        		$("#error_oleo_modal").slideDown("fast");
        		$("#error_oleo_modal").html("PREENCHA TODOS OS CAMPOS!");
        		
                setTimeout(() => {
                    $( "#error_oleo_modal" ).slideUp( "fast" );
                }, "4000");
                
                return false;
    	    }
        	
        });
        
        //ADICIONAR ACUCAR
        $("#btn_add_acucar").on("click", function() {
            var add_qte_armazem_acucar = $("#add_qte_armazem_acucar").val().replace(",", ".");
            var add_fornecedor_armazem_acucar = $("#add_fornecedor_armazem_acucar").val();

        	if(add_qte_armazem_acucar && add_fornecedor_armazem_acucar) {
                $.ajax({
            		url: "save.php",
            		type: "POST",
            		data: {
            			type:48,
            			add_qte_armazem_acucar: add_qte_armazem_acucar,
            			add_fornecedor_armazem_acucar: add_fornecedor_armazem_acucar
            		},
            		cache: false,
            		success: function(dataResult){
            		    var obj = JSON.parse(dataResult);
                        $(".tooltip").tooltip("hide");
        				if(obj.statusCode==200){
        				    $("#error_acucar_modal").hide();
        				    $("#success_acucar_modal").slideDown("fast");
        					$("#success_acucar_modal").html("CARREGAMENTO AÇÚCAR INSERIDO!");

                            setTimeout(() => {
                                $( "#success_acucar_modal" ).slideUp( "fast" );
                            }, "1000");
                            
                            setTimeout(() => {
                                $( "#add_qte_armazem_acucar" ).val('');
                                $( "#add_fornecedor_armazem_acucar" ).val('');
                                
                                modal_carregamentos_acucar();
                                atualiza_saco_acucar();
                                            
                            }, "750");
                            
                            
                            
                            
                            
                            
                            
        				} else if(obj.statusCode==500){
    						$("#success_acucar_modal").hide("slow");
    						$("#error_acucar_modal").hide("slow");
    						$("#error_acucar_modal").slideDown("slow");
    						$('#error_acucar_modal').html('ERRO DE CONEXÃO!');
    						
            				setTimeout(() => {
                                $( "#error_acucar_modal" ).slideUp( "slow" );
                            }, "4000");    				
    
        			    }
        				
        				
        				
        				
        				
        				
        				
        				
        				
        				
            		},
        	    
                    beforeSend: function(){
                        $(".loader").css({display:"block"});
                    }
              
                }).done(function() {
                    $(".loader").css({display:"none"});
                    return false;
                });
    
            } else {
        	    $("#success_acucar_modal").hide();
        	    $("#error_acucar_modal").hide();
        		$("#error_acucar_modal").slideDown("fast");
        		$("#error_acucar_modal").html("PREENCHA TODOS OS CAMPOS!");
        		
                setTimeout(() => {
                    $( "#error_acucar_modal" ).slideUp( "fast" );
                }, "4000");
                
                return false;
    	    }
        	
        });
        
        //ADICIONAR NÚCLEO
        $("#btn_add_nucleo").on("click", function() {
            var add_qte_armazem_nucleo = $("#add_qte_armazem_nucleo").val().replace(",", ".");
            var add_fornecedor_armazem_nucleo = $("#add_fornecedor_armazem_nucleo").val();

        	if(add_qte_armazem_nucleo && add_fornecedor_armazem_nucleo) {
                $.ajax({
            		url: "save.php",
            		type: "POST",
            		data: {
            			type:43,
            			add_qte_armazem_nucleo: add_qte_armazem_nucleo,
            			add_fornecedor_armazem_nucleo: add_fornecedor_armazem_nucleo
            		},
            		cache: false,
            		success: function(dataResult){
            		    var obj = JSON.parse(dataResult);
                        $(".tooltip").tooltip("hide");
        				if(obj.statusCode==200){
        				    $("#error_nucleo_modal").hide();
        				    $("#success_nucleo_modal").slideDown("fast");
        					$("#success_nucleo_modal").html("CARREGAMENTO NÚCLEO INSERIDO!");

                            setTimeout(() => {
                                $( "#success_nucleo_modal" ).slideUp( "fast" );
                            }, "1000");
                            
                            setTimeout(() => {
                                $( "#add_qte_armazem_nucleo" ).val('');
                                $( "#add_fornecedor_armazem_nucleo" ).val('');
                                
                                modal_carregamentos_nucleo();
                                atualiza_saco_nucleo();
                                            
                            }, "750");
                            
                            
                            
                            
        				} else if(obj.statusCode==500){
    						$("#success_nucleo_modal").hide("slow");
    						$("#error_nucleo_modal").hide("slow");
    						$("#error_nucleo_modal").slideDown("slow");
    						$('#error_nucleo_modal').html('ERRO DE CONEXÃO!');
    						
            				setTimeout(() => {
                                $( "#error_nucleo_modal" ).slideUp( "slow" );
                            }, "4000");    				
    
        			    }
        				
        				
        				
        				
        				
        				
        				
            		},
        	    
                    beforeSend: function(){
                        $(".loader").css({display:"block"});
                    }
              
                }).done(function() {
                    $(".loader").css({display:"none"});
                    return false;
                });
    
            } else {
        	    $("#success_nucleo_modal").hide();
        	    $("#error_nucleo_modal").hide();
        		$("#error_nucleo_modal").slideDown("fast");
        		$("#error_nucleo_modal").html("PREENCHA TODOS OS CAMPOS!");
        		
                setTimeout(() => {
                    $( "#error_nucleo_modal" ).slideUp( "fast" );
                }, "4000");
                
                return false;
    	    }
        	
        });
        
        
        
        
        
        //ModalArmazemMilho
        $("#img_milho").on("click", function() {
            bs5ShowModal("ModalArmazemMilho");
            
            $("#add_qte_armazem_milho").val('');
            $("#add_fornecedor_armazem_milho").val('');
            
            $("#carregamentos_milho").html("Carregando...");

            modal_carregamentos_milho();
            
            setTimeout(() => {
                $("#add_fornecedor_armazem_milho").focus();
            }, "750");
        });
        
        
        //ModalArmazemSoja
        $("#img_soja").on("click", function() {
            bs5ShowModal("ModalArmazemSoja");
            
            $("#add_qte_armazem_soja").val('');
            $("#add_fornecedor_armazem_soja").val('');
            $("#carregamentos_soja").html("Carregando...");

            modal_carregamentos_soja();
            
            setTimeout(() => {
                $("#add_fornecedor_armazem_soja").focus();
            }, "750");
        });
        
        
        //ModalArmazemTrigo
        $("#img_trigo").on("click", function() {
            bs5ShowModal("ModalArmazemSoja");
            
            $("#add_qte_armazem_trigo").val('');
            $("#add_fornecedor_armazem_trigo").val('');
            $("#carregamentos_trigo").html("Carregando...");

            modal_carregamentos_trigo();
            
            setTimeout(() => {
                $("#add_fornecedor_armazem_trigo").focus();
            }, "750");
        });
        
        
        //ModalArmazemCalcario
        $("#img_calcario").on("click", function() {
            bs5ShowModal("ModalArmazemCalcario");
            
            $("#add_qte_armazem_calcario").val('');
            $("#add_fornecedor_armazem_calcario").val('');
            $("#carregamentos_calcario").html("Carregando...");

            modal_carregamentos_calcario();
            
            setTimeout(() => {
                $("#add_fornecedor_armazem_calcario").focus();
            }, "750");
        });
        
        
        //ModalArmazemOleo
        $("#img_oleo").on("click", function() {
            bs5ShowModal("ModalArmazemOleo");
            
            $("#add_qte_armazem_oleo").val('');
            $("#add_fornecedor_armazem_oleo").val('');
            $("#carregamentos_oleo").html("Carregando...");

            modal_carregamentos_oleo();
            
            setTimeout(() => {
                $("#add_fornecedor_armazem_oleo").focus();
            }, "750");
        });
        
        
        //ModalArmazemAcucar
        $("#img_acucar").on("click", function() {
            bs5ShowModal("ModalArmazemAcucar");
            
            $("#add_qte_armazem_acucar").val('');
            $("#add_fornecedor_armazem_acucar").val('');
            $("#carregamentos_acucar").html("Carregando...");

            modal_carregamentos_acucar();
            
            setTimeout(() => {
                $("#add_fornecedor_armazem_acucar").focus();
            }, "750");
        });
        
        
        //ModalArmazemNucleo
        $("#img_nucleo").on("click", function() {
            bs5ShowModal("ModalArmazemNucleo");
            
            $("#add_qte_armazem_nucleo").val('');
            $("#add_fornecedor_armazem_nucleo").val('');
            $("#carregamentos_nucleo").html("Carregando...");

            modal_carregamentos_nucleo();
            
            setTimeout(() => {
                $("#add_fornecedor_armazem_nucleo").focus();
            }, "750");
        });
        

        
        $("#img_produtos").on("click", function() {
            $.ajax({
        	    url: "save.php",
        		type: "POST",
        		data: {
        			type:37
        		},
        		cache: false,
        		success: function(dataResult){
        		    const obj = JSON.parse(dataResult);
        		    $(".tooltip").tooltip("hide");
        		    bs5ShowModal("ModalProdutos");
        		    
        		    $(".dados_bd_produtos").html('<div class="divTabela_bd"><div class="divTableHeading_acesso divDados_bd_produto"><div class="divTableRow"><div class="divTableHead cell_desc_produto center">PRODUTO</div><div class="divTableHead center">VLR COMP.</div><div class="divTableHead center">VLR VND.</div></div></div>');
                    
                    var qtd_produtos = 0;
                    var key_produtos;
                    for(key_produtos in obj) {
                        if(obj.hasOwnProperty(key_produtos)) {
                            qtd_produtos++;
                      }
                    }
                    
                    if (qtd_produtos == 1 ) {
        			    $(".dados_bd_produtos").html('<div class="center"><button type="button" onclick="adicionaProduto()" class="btn btn-primary">Adicionar Produto/Serviço</button></center>');

        			} else {
                        for(p=0; p<qtd_produtos-1; p++) {
                            let valor_compra = parseFloat(obj[p]["valor_compra"]).toFixed(2).replace(".",",");
                            let valor_venda = parseFloat(obj[p]["valor_venda"]).toFixed(2).replace(".",",");
    
                            $(".divDados_bd_produto").append('<div class="divTableRow"><div class="divTableCell center">'+obj[p]["descricao_produto"]+'</div><div class="divTableCell center">'+valor_compra+'</div><div class="divTableCell center">'+valor_venda+'</div></div>');
                        }
                        
                        $(".divTabela_bd").append('</div>');
        			}
                    
        		},
    	    
                beforeSend: function(){
                    $(".loader").css({display:'block'});
                }
          
            }).done(function() {
                $(".loader").css({display:'none'});
            });
            
            return false;
        });
        
        
        
        $("#lista_armazem").on("click", function() {
            $.ajax({
        	    url: "save.php",
        		type: "POST",
        		data: {
        			type:44
        		},
        		cache: false,
        		success: function(dataResult){
        		    const obj = JSON.parse(dataResult);
        		    $(".tooltip").tooltip("hide");
        		    bs5ShowModal("ModalArmazem");
        		    
        		    $(".dados_bd_armazem").html('<div class="divTabela_bd_armazem"><div class="divTableHeading_acesso divDados_bd_lista_armazem"><div class="divTableRow"><div class="divTableHead cell_desc_produto center">FORN</div><div class="divTableHead center">MIL</div><div class="divTableHead center">SOJ</div><div class="divTableHead center">TRIG</div><div class="divTableHead center">CAL</div><div class="divTableHead center">OLÉO</div><div class="divTableHead center">AÇÚC</div><div class="divTableHead center">NÚC</div><div class="divTableHead cell_data center">DATA</div></div></div>');
                    
                    var qtd_produtos = 0;
                    var key_produtos;
                    for(key_produtos in obj) {
                        if(obj.hasOwnProperty(key_produtos)) {
                            qtd_produtos++;
                      }
                    }
                    
                    if (qtd_produtos == 1 ) {
        			    $(".dados_bd_armazem").html('<div class="center"><button type="button" onclick="adicionaArmazem()" class="btn btn-primary">Adicionar Armazém</button></center>');

        			} else {
                    
                        for(p=0; p<qtd_produtos-1; p++) {
                            let fornecedor = obj[p]["fornecedor"];
                            let milho = parseFloat(obj[p]["milho"]).toFixed(3).replace(".", ",");
                            let soja = parseFloat(obj[p]["soja"]).toFixed(3).replace(".", ",");
                            let trigo = parseFloat(obj[p]["trigo"]).toFixed(3).replace(".", ",");
                            let calcario = parseFloat(obj[p]["calcario"]).toFixed(3).replace(".", ",");
                            let oleo = parseFloat(obj[p]["oleo"]).toFixed(3).replace(".", ",");
                            let acucar = parseFloat(obj[p]["acucar"]).toFixed(3).replace(".", ",");
                            let nucleo = parseFloat(obj[p]["nucleo"]).toFixed(3).replace(".", ",");
                            
                            let carga_milho = parseFloat(obj[p]["carga_milho"]).toFixed(3).replace(".", ",");
                            let carga_soja = parseFloat(obj[p]["carga_soja"]).toFixed(3).replace(".", ",");
                            let carga_trigo = parseFloat(obj[p]["carga_trigo"]).toFixed(3).replace(".", ",");
                            let carga_calcario = parseFloat(obj[p]["carga_calcario"]).toFixed(3).replace(".", ",");
                            let carga_oleo = parseFloat(obj[p]["carga_oleo"]).toFixed(3).replace(".", ",");
                            let carga_acucar = parseFloat(obj[p]["carga_acucar"]).toFixed(3).replace(".", ",");
                            let carga_nucleo = parseFloat(obj[p]["carga_nucleo"]).toFixed(3).replace(".", ",");
                            
                            var data = new Date(obj[p]["data_carregamento"]).toLocaleDateString('en-DE').replace(/-/g,'/');
    
                            if (milho == "0,000") { milho = "-"; }
                            if (soja == "0,000") { soja = "-"; }
                            if (trigo == "0,000") { trigo = "-"; }
                            if (calcario == "0,000") { calcario = "-"; }
                            if (oleo == "0,000") { oleo = "-"; }
                            if (acucar == "0,000") { acucar = "-"; }
                            if (nucleo == "0,000") { nucleo = "-"; }
                            
                            if (carga_milho == "0,000") { carga_milho = ""; } else { carga_milho = "<br>("+carga_milho+")"; }
                            if (carga_soja == "0,000") { carga_soja = ""; } else { carga_soja = "<br>("+carga_soja+")"; }
                            if (carga_trigo == "0,000") { carga_trigo = ""; } else { carga_trigo = "<br>("+carga_trigo+")"; }
                            if (carga_calcario == "0,000") { carga_calcario = ""; } else { carga_calcario = "<br>("+carga_calcario+")"; }
                            if (carga_oleo == "0,000") { carga_oleo = ""; } else { carga_oleo = "<br>("+carga_oleo+")"; }
                            if (carga_acucar == "0,000") { carga_acucar = ""; } else { carga_acucar = "<br>("+carga_acucar+")"; }
                            if (carga_nucleo == "0,000") { carga_nucleo = ""; } else { carga_nucleo = "<br>("+carga_nucleo+")"; }
                            
                            $(".divDados_bd_lista_armazem").append('<div class="divTableRow"><div class="divTableCell x-small center">'+fornecedor+'</div><div class="divTableCell x-small center">'+milho+carga_milho+'</div><div class="divTableCell x-small center">'+soja+carga_soja+'</div><div class="divTableCell x-small center">'+trigo+carga_trigo+'</div><div class="divTableCell x-small center">'+calcario+carga_calcario+'</div><div class="divTableCell x-small center">'+oleo+carga_oleo+'</div><div class="divTableCell x-small center">'+acucar+carga_acucar+'</div><div class="divTableCell x-small center">'+nucleo+carga_nucleo+'</div><div class="divTableCell x-small center">'+data+'</div></div>');
                        }
                        
        			}
                    
                    $(".divTabela_bd").append('</div>');
                    
        		},
    	    
                beforeSend: function(){
                    $(".loader").css({display:'block'});
                }
          
            }).done(function() {
                $(".loader").css({display:'none'});
            });
            
            return false;
        });
        
        
        
        function populaRacao(tipo) {
            $(".composicao_racao").html('');
            
            if (tipo == "racao_inicial") {
                $(".composicao_racao").append('<table class="range"><tbody><tr class="range_tr"><td class="label"> Milho: </td><td class="right"> <input type="range" disabled="" name="milho_prop" value="63" min="0" max="100" oninput="display_m.value=value" onchange="display.value=value"> </td><td class="porcento"> 63</td></tr><tr class="range_tr"><td class="label"> Soja: </td><td class="right"> <input type="range" disabled="" name="soja_prop" value="33" min="0" max="100" oninput="display_s.value=value" onchange="display.value=value"></td><td class="porcento">33</td></tr><tr class="range_tr"><td class="label"> Núcleo: </td><td class="right"><input type="range" disabled="" name="nucleo_prop" value="4" min="0" max="100" oninput="display_n.value=value" onchange="display.value=value"></td><td class="porcento">4</td></tr></tbody></table></div>');
            } else if (tipo == "racao_recria") {
                $(".composicao_racao").append('<table class="range"><tbody><tr class="range_tr"><td class="label"> Milho: </td><td class="right"> <input type="range" disabled="" name="milho_prop" value="62" min="0" max="100" oninput="display_m.value=value" onchange="display.value=value"> </td><td class="porcento">62</td></tr><tr class="range_tr"><td class="label"> Soja: </td><td class="right"> <input type="range" disabled="" name="soja_prop" value="20" min="0" max="100" oninput="display_s.value=value" onchange="display.value=value"> </td><td class="porcento">20</td></tr><tr class="range_tr"><td class="label"> Trigo: </td><td class="right"> <input type="range" disabled="" name="trigo_prop" value="14" min="0" max="100" oninput="display_t.value=value" onchange="display.value=value"> </td><td class="porcento">14</td></tr><tr class="range_tr"><td class="label"> Núcleo R: </td><td class="right"> <input type="range" disabled="" name="nucleo_prop" value="4" min="0" max="100" oninput="display_n.value=value" onchange="display.value=value"> </td><td class="porcento">4</td></tr></tbody></table>');
            } else if (tipo == "racao_postura") {
                $(".composicao_racao").append('<table class="range"><tbody><tr class="range_tr"><td class="label"> Milho: </td><td class="right"> <input type="range" disabled="" name="milho_prop" value="60" min="0" max="100" oninput="display_m.value=value" onchange="display.value=value"> </td><td class="porcento">60</td></tr><tr class="range_tr"><td class="label"> Soja: </td><td class="right"> <input type="range" disabled="" name="soja_prop" value="23" min="0" max="100" oninput="display_s.value=value" onchange="display.value=value"> </td><td class="porcento">23</td></tr><tr class="range_tr"><td class="label"> Trigo: </td><td class="right"> <input type="range" disabled="" name="trigo_prop" value="5" min="0" max="100" oninput="display_t.value=value" onchange="display.value=value"> </td><td class="porcento">5</td></tr><tr class="range_tr"><td class="label"> Calcário: </td><td class="right"> <input type="range" disabled="" name="calcario_prop" value="8" min="0" max="100" oninput="display_c.value=value" onchange="display.value=value"> </td><td class="porcento">8<td></tr><tr class="range_tr"><td class="label"> Núcleo P: </td><td class="right"> <input type="range" disabled="" name="nucleo_prop" value="4" min="0" max="100" oninput="display_n.value=value" onchange="display.value=value"> </td><td class="porcento">4</td></tr></tbody></table>');
            } else if (tipo == "racao_porco") {
                $(".composicao_racao").append('<table class="range"><tbody><tr class="range_tr"><td class="label"> Milho: </td><td class="right"> <input type="range" disabled="" name="milho_prop" value="54" min="0" max="100" oninput="display_m.value=value" onchange="display.value=value"> </td><td class="porcento">54</td></tr><tr class="range_tr"><td class="label"> Soja: </td><td class="right"> <input type="range" disabled="" name="soja_prop" value="35" min="0" max="100" oninput="display_s.value=value" onchange="display.value=value"> </td><td class="porcento">35</td></tr><tr class="range_tr"><td class="label"> Óleo: </td><td class="right"> <input type="range" disabled="" name="oleo_prop" value="4" min="0" max="100" oninput="display_o.value=value" onchange="display.value=value"> </td><td class="porcento">4</td></tr><tr class="range_tr"><td class="label"> Açúcar: </td><td class="right"> <input type="range" disabled="" name="acucar_prop" value="2" min="0" max="100" oninput="display_a.value=value" onchange="display.value=value"> </td><td class="porcento">2</td></tr><tr class="range_tr"><td class="label"> Núcleo: </td><td class="right"> <input type="range" disabled="" name="nucleo_prop" value="5" min="0" max="100" oninput="display_n.value=value" onchange="display.value=value"> </td><td class="porcento">5</td></tr></tbody></table>');
            }
        }
        
        
        function produz_Racao() {
            let select_racao = $("#select_racao").val();
            let add_qte_racao = $("#add_qte_racao").val();

            $.ajax({
        	    url: "save.php",
        		type: "POST",
        		data: {
        			type:45,
        			select_racao: select_racao,
        			add_qte_racao: add_qte_racao
        		},
        		cache: false,
        		success: function(dataResult){
        		    const obj = JSON.parse(dataResult);
                    $(".tooltip").tooltip("hide");
        		    if(obj.statusCode==200) {
    				    $("#error_racao").hide();
    				    $("#success_racao").hide();
    				    $("#success_racao").slideDown("fast");
    					$("#success_racao").html('RAÇÃO CRIADA!');
    					
                        setTimeout(() => {
                            $( "#success_racao" ).slideUp( "fast" );
                        }, "1000");
                            
                        $.ajax({
                    		url: "save.php",
                    		type: "POST",
                    		data: {
                    			type:56
                    		},
                    		cache: false,
                    		success: function(dataResult){
                                const obj = JSON.parse(dataResult);
                                $(".tooltip").tooltip("hide");
                                var milho_value = parseFloat(obj[0]["milho_value"]).toFixed(3).replace(".", ",");
                                var soja_value = parseFloat(obj[0]["soja_value"]).toFixed(3).replace(".", ",");
                                var trigo_value = parseFloat(obj[0]["trigo_value"]).toFixed(3).replace(".", ",");
                                var calcario_value = parseFloat(obj[0]["calcario_value"]).toFixed(3).replace(".", ",");
                                var oleo_value = parseFloat(obj[0]["oleo_value"]).toFixed(3).replace(".", ",");
                                var acucar_value = parseFloat(obj[0]["acucar_value"]).toFixed(3).replace(".", ",");
                                var nucleo_value = parseFloat(obj[0]["nucleo_value"]).toFixed(3).replace(".", ",");
                                
                                $('#milho_value').html(milho_value);
                                $('#soja_value').html(soja_value);
                                $('#trigo_value').html(trigo_value);
                                $('#calcario_value').html(calcario_value);
                                $('#oleo_value').html(oleo_value);
                                $('#acucar_value').html(acucar_value);
                                $('#nucleo_value').html(nucleo_value);
                    		},
            
                            beforeSend: function(){
                                $('.loader').css({display:"block"});
                            }
            
                        }).done(function() {
                            $('.loader').css({display:"none"});
                            $(".container_armazem").fadeIn( "fast" );
                            $(".pop_armazem").fadeIn( "fast" );
                            
                            //busca rações_criadas
                    		racoes_criadas();
                            
                        });


                        
    				} else if(obj.statusCode==400) {
    					$("#success_racao").hide();
    					$("#error_racao").hide();
    					$("#error_racao").slideDown("fast");
    					$("#error_racao").html('PREENCHA TODOS OS CAMPOS!');

                        setTimeout(() => {
                            $( "#error_racao" ).slideUp( "fast" );
                        }, "1000");

    					$("#select_racao").focus();

        		    } else if(obj.statusCode==304) {
    					$("#success_racao").hide();
    					$("#error_racao").hide();
    					$("#error_racao").slideDown("fast");
    					
    					let falta_milho = '';
    					let falta_soja = '';
    					let falta_trigo = '';
    					let falta_calcario = '';
    					let falta_oleo = '';
    					let falta_acucar = '';
    					let falta_nucleo = '';
    					
    					if (obj.racao_milho_precisa) { falta_milho = ' Milho:'+obj.racao_milho_precisa.replace(".", ","); }
    					if (obj.racao_soja_precisa) { falta_soja = ' Soja:'+obj.racao_soja_precisa.replace(".", ","); }
    					if (obj.racao_trigo_precisa) { falta_trigo = ' Trigo:'+obj.racao_trigo_precisa.replace(".", ","); }
    					if (obj.racao_calcario_precisa) { falta_calcario = ' Calcário:'+obj.racao_calcario_precisa.replace(".", ","); }
    					if (obj.racao_oleo_precisa) { falta_oleo = ' Óleo: '+obj.racao_oleo_precisa.replace(".", ","); }
    					if (obj.racao_acucar_precisa) { falta_acucar = ' Açúcar:'+obj.racao_acucar_precisa.replace(".", ","); }
    					if (obj.racao_nucleo_precisa) { falta_nucleo = ' Núcleo:'+obj.racao_nucleo_precisa.replace(".", ","); }
    					
    					let insumos = falta_milho+falta_soja+falta_trigo+falta_calcario+falta_oleo+falta_acucar+falta_nucleo;
    					
    					$("#error_racao").html('ESTÁ FALTANDO INSUMOS!<br>'+insumos);

                        setTimeout(() => {
                            $( "#error_racao" ).slideUp( "fast" );
                        }, "10000");

    					$("#select_racao").focus();
    			    
    			    
    			    
        		    } else if(obj.statusCode==500){
						$("#success_raca").hide("slow");
						$("#error_racao").hide("slow");
						$("#error_racao").slideDown("slow");
						$('#error_racao').html('ERRO DE CONEXÃO!');
						
        				setTimeout(() => {
                            $( "#error_racao" ).slideUp( "slow" );
                        }, "4000");    				

    			    }
    			    
    			    
    			    
    			    
    			    
    			    
    			    
            				
        		},
    	    
                beforeSend: function(){
                    $(".loader").css({display:'block'});
                }
          
            }).done(function() {
                $(".loader").css({display:'none'});
            });
            
            return false;
        }
        
        
        function vendas_recentes_avista(nome_cliente) {
            var nome_cliente = nome_cliente;
            //busca vendas_recentes_avista
    		$.ajax({
        	    url: "save.php",
        		type: "POST",
        		data: {
        			type:21,
        			nome_cliente: nome_cliente
        		},
        		cache: false,
        		success: function(dataResult){
        		    const obj = JSON.parse(dataResult);
        		    $(".tooltip").tooltip("hide");
                	var qtd = 0;
                    var key;
                    for(key in obj) {
                        if(obj.hasOwnProperty(key)) {
                            ++qtd;
                      }
                    }
                    
                    // Obtém a data atual completa
                    const agora = new Date();
                    // Formata a data para DD/MM/AAAA
                    const dia = String(agora.getDate()).padStart(2, '0');
                    const mes = String(agora.getMonth() + 1).padStart(2, '0'); // Mês começa em 0
                    const ano = agora.getFullYear();
                    const dataAtual = `${dia}/${mes}/${ano}`;
                    
                    $("#compras_recentes_avista").hide();
                    $("#compras_recentes_avista").html('<div class="title_vendas">COMPRAS À VISTA (' + dataAtual + ') DE: <b>' + nome_cliente + '</b></div><div class="divTabela_compras_recentes_avista"><div class="divTableHeading_acesso divCompras_recentes_avista center"><div class="divTableRow"><div class="divTableHead center gray">#ID</div><div class="divTableHead center">QTE</div><div class="divTableHead cell_desc_produto center">PRODUTO</div><div class="divTableHead center">VLR VENDA</div><div class="divTableHead center">DESC</div><div class="divTableHead center">TOTAL</div><div class="divTableHead cell_data_venda center">DATA</div><div class="divTableHead center">DEL</div></div>');
            		
            		if (qtd == 1) {
        			    $("#compras_recentes_avista").html('<h7> SEM COMPRAS RECENTES À VISTA </h7>');
        			    setTimeout(() => {
                            $( "#compras_recentes_avista" ).slideUp( "fast" );
                        }, "2000");
                        
        			} else {
                		for(z=0; z<qtd-1; z++) {
                		    var id_venda = obj[z]["id_venda"];
                            var descricao_produto = obj[z]["descricao_produto"];
                            var id_cliente = obj[z]["id_cliente"];
                            var qte = obj[z]["qte"];
                            var data_venda = obj[z]["data_venda"];
                            var valor_compra = parseFloat(obj[z]["valor_compra"]).toFixed(2);
                            var valor_venda = parseFloat(obj[z]["valor_venda"]).toFixed(2);
                            var desconto = parseFloat(obj[z]["desconto"]).toFixed(2);
                            if (desconto == "0.00") { desconto ="-"; }
                            var lucro = parseFloat(obj[z]["lucro"]).toFixed(2);
                            var fiado_em  = obj[z]["fiado_em"];
                            var data_fiado_em = "";
                            
                            if (fiado_em != null) { data_fiado_em = " <br><span class='gray'>"+fiado_em.substr(8,2)+'/'+fiado_em.substr(5,2)+'/'+fiado_em.substr(2,2)+fiado_em.substr(10)+"</span>"; }
    
                            let total = parseFloat(obj[z]["qte"]*obj[z]["valor_venda"]-obj[z]["desconto"]).toFixed(2);
                            
                            if (descricao_produto.toLowerCase() === 'quilo') {
                                $(".divCompras_recentes_avista").append('<div class="divTableRow"><div class="divTableCell center gray">'+id_venda+'</div><div class="divTableCell center">'+qte+'</div><div class="divTableCell center">'+descricao_produto+'</div><div class="divTableCell center">'+valor_venda+'</div><div class="divTableCell center">'+desconto+'</div><div class="divTableCell center">'+total+'</div><div class="divTableCell center">'+data_venda+' '+data_fiado_em+'</div><div class="divTableCell"><img class="img_close" onclick="excluiCompraAvista('+id_venda+')" src="./images/close_red.png" /></div></div>');    
                            } else {
                                $(".divCompras_recentes_avista").append('<div class="divTableRow"><div class="divTableCell center gray">'+id_venda+'</div><div class="divTableCell center">'+parseInt(qte)+'</div><div class="divTableCell center">'+descricao_produto+'</div><div class="divTableCell center">'+valor_venda+'</div><div class="divTableCell center">'+desconto+'</div><div class="divTableCell center">'+total+'</div><div class="divTableCell center">'+data_venda+' '+data_fiado_em+'</div><div class="divTableCell"><img class="img_close" onclick="excluiCompraAvista('+id_venda+')" src="./images/close_red.png" /></div></div>');
                            }
                            
                            
            			
                		}
    
        			}
    
        			$(".divTabela_compras_recentes_avista").append('</div>');
                    $("#compras_recentes_avista").slideDown("fast");
    				
        		}
            });
        }
        
        
        
        function vendas_recentes_fiado(nome_cliente) {
            var nome_cliente = nome_cliente;
    	    //busca vendas_recentes_fiado
    	    $.ajax({
        	    url: "save.php",
        		type: "POST",
        		data: {
        			type:22,
        			nome_cliente: nome_cliente
        		},
        		cache: false,
        		success: function(dataResult){
        		    const obj = JSON.parse(dataResult);
        		    $(".tooltip").tooltip("hide");
                	var qtd = 0;
                    var key;
                    for(key in obj) {
                        if(obj.hasOwnProperty(key)) {
                            qtd++;
                      }
                    }
                    
                    // Obtém a data atual completa
                    const agora = new Date();
                    // Formata a data para DD/MM/AAAA
                    const dia = String(agora.getDate()).padStart(2, '0');
                    const mes = String(agora.getMonth() + 1).padStart(2, '0'); // Mês começa em 0
                    const ano = agora.getFullYear();
                    const dataAtual = `${dia}/${mes}/${ano}`;
                    
                    $("#compras_recentes_fiado").hide();
                    $("#compras_recentes_fiado").html('<div class="title_vendas">FIADO (' + dataAtual + ') DE: <b>' + nome_cliente + '</b></div><div class="divTabela_compras_recentes_fiado"><div class="divTableHeading_acesso divcompras_recentes_fiado center"><div class="divTableRow"><div class="divTableHead center gray">#ID</div><div class="divTableHead center">QTE</div><div class="divTableHead cell_desc_produto center">PRODUTO</div><div class="divTableHead center">VLR VENDA</div><div class="divTableHead center">DESC</div><div class="divTableHead center">TOTAL</div><div class="divTableHead cell_data_venda center">DATA</div><div class="divTableHead center">DEL</div></div>');
    
    
                    if (qtd == 1) {
        			    $("#compras_recentes_fiado").html('<h7> SEM COMPRAS RECENTES FIADO </h7>');
        			    setTimeout(() => {
                            $( "#compras_recentes_fiado" ).slideUp( "fast" );
                        }, "2000");
                        
        			} else {
                		for(z=0; z<qtd-1; z++) {
                		    var id_venda = obj[z]["id_venda"];
                            var descricao_produto = obj[z]["descricao_produto"];
                            var id_cliente = obj[z]["id_cliente"];
                            var qte = obj[z]["qte"];
                            var data_venda = obj[z]["data_venda"];
                            var valor_compra = parseFloat(obj[z]["valor_compra"]).toFixed(2);
                            var valor_venda = parseFloat(obj[z]["valor_venda"]).toFixed(2);
                            var desconto = parseFloat(obj[z]["desconto"]).toFixed(2);
                            if (desconto == "0.00") { desconto ="-"; }
                            var lucro = parseFloat(obj[z]["lucro"]).toFixed(2);
                            var fiado_em  = obj[z]["fiado_em"];
                            
                            let total = parseFloat(obj[z]["qte"]*obj[z]["valor_venda"]-obj[z]["desconto"]).toFixed(2);
                            
                            if (descricao_produto.toLowerCase() === 'quilo') {
                                $(".divcompras_recentes_fiado").append('<div class="divTableRow"><div class="divTableCell center gray">'+id_venda+'</div><div class="divTableCell center">'+qte+'</div><div class="divTableCell center">'+descricao_produto+'</div><div class="divTableCell center">'+valor_venda+'</div><div class="divTableCell center">'+desconto+'</div><div class="divTableCell center">'+total+'</div><div class="divTableCell center">'+data_venda+'</div><div class="divTableCell"><img class="img_close" onclick="excluiCompraFiado('+id_venda+')" src="./images/close_red.png" /></div></div>');
                            } else {
                                $(".divcompras_recentes_fiado").append('<div class="divTableRow"><div class="divTableCell center gray">'+id_venda+'</div><div class="divTableCell center">'+parseInt(qte)+'</div><div class="divTableCell center">'+descricao_produto+'</div><div class="divTableCell center">'+valor_venda+'</div><div class="divTableCell center">'+desconto+'</div><div class="divTableCell center">'+total+'</div><div class="divTableCell center">'+data_venda+'</div><div class="divTableCell"><img class="img_close" onclick="excluiCompraFiado('+id_venda+')" src="./images/close_red.png" /></div></div>');
                            }
                		}
        			}
        			
        			$(".divTabela_compras_recentes_fiado").append('</div>');
                    $("#compras_recentes_fiado").slideDown("fast");
    				
        		}
            });
        }
        
        
        
        function carrega_deposito() {
            $.ajax({
        	    url: "save.php",
        		type: "POST",
        		data: {
        			type:69
        		},
        		cache: false,
        		success: function(dataResult){
        		    const obj = JSON.parse(dataResult);
        		    $(".tooltip").tooltip("hide");
        		    $("#carregamentos_deposito").hide();
        		    $("#carregamentos_deposito").html('<div class="title_block"><p>DEPÓSITO CADASTRADO - <span id="total_deposito"></span></p></div><div class="divTabela_bd"><div class="divTableHeading_acesso divDados_bd_carrega_deposito"><div class="divTableRow"><div class="divTableHead center gray">#ID</div><div class="divTableHead center">#ID PROD</div><div class="divTableHead center">DESCRIÇÃO</div><div class="divTableHead center">QTE</div><div class="divTableHead center">VALOR VENDA</div><div class="divTableHead center">DEL</div></div></div>');
                    
                    var qtd_deposito = 0;
                    var key_deposito;
                    for(key_deposito in obj) {
                        if(obj.hasOwnProperty(key_deposito)) {
                            qtd_deposito++;
                      }
                    }
                    
                    if (qtd_deposito-1 == 0) {
                        $("#total_deposito").html('nenhum registro');
                    } else if (qtd_deposito-1 == 1) {
                        $("#total_deposito").html(qtd_deposito-1+' registro');
                    } else {
                        $("#total_deposito").html(qtd_deposito-1+' registros');
                    }
                        
                    for(p=0; p<qtd_deposito-1; p++) {
                        let id_exclui_deposito = obj[p]["id_deposito"];
                        let id_produto = obj[p]["id_produto"];
                        let descricao = obj[p]["descricao_produto"];
                        let qte = obj[p]["qte"];
                        let valor_compra = parseFloat(obj[p]["valor_compra"]).toFixed(2).replace(".",",");
                        let valor_venda = parseFloat(obj[p]["valor_venda"]).toFixed(2).replace(".",",");

                        $(".divDados_bd_carrega_deposito").append('<div class="divTableRow"><div class="divTableCell center gray">'+id_exclui_deposito+'</div><div class="divTableCell center">'+id_produto+'</div><div class="divTableCell center">'+descricao+'</div><div class="divTableCell center">'+qte+'</div><div class="divTableCell center">'+valor_venda+'</div><div class="divTableCell"><img class="img_close_racao" onclick="excluiDeposito('+id_exclui_deposito+')" src="./images/close_red.png" /></div></div></div>');
                        
                    }

                    $(".divTabela_bd").append('</div>');
                    
                    if (qtd_deposito-1 > 0) { $("#carregamentos_deposito").show(); }
                    
        		},
    	    
                beforeSend: function(){
                    $(".loader").css({display:'block'});
                }
              
            }).done(function() {
                $(".loader").css({display:'none'});
            }); 
            
        }
        
        
        function carrega_produtos() {
            $.ajax({
        	    url: "save.php",
        		type: "POST",
        		data: {
        			type:68
        		},
        		cache: false,
        		success: function(dataResult){
        		    const obj = JSON.parse(dataResult);
        		    $(".tooltip").tooltip("hide");
        		    $("#carregamentos_produtos").html('<div class="title_block"><p>PRODUTOS CADASTRADOS - <span id="total_produto"></span></p></div><div class="divTabela_bd"><div class="divTableHeading_acesso divDados_bd_carrega_produtos"><div class="divTableRow"><div class="divTableHead center gray">#ID</div><div class="divTableHead center">DESCRIÇÃO</div><div class="divTableHead center">VALOR COMPRA</div><div class="divTableHead center">VALOR VENDA</div><div class="divTableHead center">DEL</div></div></div>');
                    
                    var qtd_produtos = 0;
                    var key_produtos;
                    for(key_produtos in obj) {
                        if(obj.hasOwnProperty(key_produtos)) {
                            qtd_produtos++;
                      }
                    }
                    
                    if (qtd_produtos-1 == 0) {
                        $("#carregamentos_produtos").html('');
                        $("#total_produto").html('nenhum registro');
                    } else if (qtd_produtos-1 == 1) {
                        $("#total_produto").html(qtd_produtos-1+' registro');
                    } else {
                        $("#total_produto").html(qtd_produtos-1+' registros');
                    }
                        
                    for(p=0; p<qtd_produtos-1; p++) {
                        let id_produto = obj[p]["id_produto"];
                        let descricao = obj[p]["descricao_produto"];
                        let valor_compra = parseFloat(obj[p]["valor_compra"]).toFixed(2).replace(".",",");
                        let valor_venda = parseFloat(obj[p]["valor_venda"]).toFixed(2).replace(".",",");

                        $(".divDados_bd_carrega_produtos").append('<div class="divTableRow"><div class="divTableCell center gray">'+id_produto+'</div><div class="divTableCell center">'+descricao+'</div><div class="divTableCell center">'+valor_compra+'</div><div class="divTableCell center">'+valor_venda+'</div><div class="divTableCell"><img class="img_close_racao" onclick="excluiProduto('+id_produto+')" src="./images/close_red.png" /></div></div></div>');
                        
                    }

                    $(".divTabela_bd").append('</div>');
                    
                    if (qtd_produtos-1 > 0) { $("#carregamentos_produto").show(); }
                    
        		},
    	    
                beforeSend: function(){
                    $(".loader").css({display:'block'});
                }
              
            }).done(function() {
                $(".loader").css({display:'none'});
            });
        }
        
        
        
        
        
        
        
                
        function popula_produtos() {
          $.ajax({
            url: "save.php",
            type: "POST",
            data: { type: 18 },
            cache: false,
            dataType: "json", // <-- faz o jQuery já parsear o JSON
            beforeSend: function () {
              $('.loader').css({ display: "block" });
              $(".tooltip").tooltip("hide");
            },
            success: function (obj) {
              const valor_quilo = obj?.valor_quilo ?? null;
              const lista = Array.isArray(obj?.produtos) ? obj.produtos : [];
              
              const id_produto = lista.length > 0 ? lista[0].id_produto : '';
              
              // container
              const $wrap = $('.div_select_produtos');
              $wrap.html('');
        
              // Sem produtos
              if (lista.length === 0) {
                $wrap.append(
                  '<select disabled class="form-select form-select-lg mb-3" id="select_produtos" onChange="populaTotal()">' +
                    '<option selected>Sem Produtos/Depósito</option>' +
                  '</select>'
                );
                return;
              }
        
              // Monta select
              let html =
                '<select class="form-select form-select-lg mb-3" id="select_produtos" onChange="populaTotal()">' +
                  '<option selected hidden value="">Produtos</option>';
        
              // Option "À quilo" (se existir valor_quilo)
              if (valor_quilo !== null && valor_quilo !== "" && !Number.isNaN(Number(valor_quilo))) {
                html += '<option id="' + Number(id_produto) + '" data-tipo="quilo" value="' + Number(valor_quilo) + '">À quilo</option>';
              }
        
              // Options de produtos
              for (let z = 0; z < lista.length; z++) {
                const p = lista[z];
        
                const id_produto = p.id_produto ?? '';
                const descricao = p.descricao_produto ?? '';
                const valor_venda = (p.valor_venda ?? '');
                const qte = Number(p.qte ?? 0);
        
                const disabled = (qte <= 0) ? ' disabled' : '';
                const qte_txt = ' (' + qte + ')';
        
                html +=
                  '<option id="' + id_produto + '" value="' + valor_venda + '"' + disabled + '>' +
                    descricao + qte_txt +
                  '</option>';
              }
        
              html += '</select>';
              $wrap.append(html);
            }
          }).done(function () {
            $('.loader').css({ display: "none" });
        
            $('#select_qte').val('');
            $('#option_produtos').val('');
            $('#total').val('');
            $('#form_desconto').val('');
          }).fail(function () {
            $('.loader').css({ display: "none" });
            // opcional: exibir erro
            // console.error("Falha ao carregar produtos");
          });
        }
        
        
        
        function atualiza_saco_nucleo() {
            $.ajax({
        		url: "save.php",
        		type: "POST",
        		data: {
        			type:52
        		},
        		cache: false,
        		success: function(dataResult){
                    const obj = JSON.parse(dataResult);
                    $(".tooltip").tooltip("hide");
                    var nucleo_value = parseFloat(obj[0]["nucleo_value"]).toFixed(3).replace(".", ",");
                    if (nucleo_value == 'NaN') { nucleo_value = "0,000"; }
                    $('#nucleo_value').html(nucleo_value);
        		},

                beforeSend: function(){
                    $('.loader').css({display:"block"});
                }

            }).done(function() {
                $('.loader').css({display:"none"});
                $(".container_armazem").fadeIn( "fast" );
                $(".pop_armazem").fadeIn( "fast" );
            });
        }
        
        
        function atualiza_saco_calcario() {
            $.ajax({
        		url: "save.php",
        		type: "POST",
        		data: {
        			type:53
        		},
        		cache: false,
        		success: function(dataResult){
                    const obj = JSON.parse(dataResult);
                    $(".tooltip").tooltip("hide");
                    var calcario_value = parseFloat(obj[0]["calcario_value"]).toFixed(3).replace(".", ",");
                    if (calcario_value == 'NaN') { calcario_value = "0,000"; }
                    $('#calcario_value').html(calcario_value);
        		},

                beforeSend: function(){
                    $('.loader').css({display:"block"});
                }

            }).done(function() {
                $('.loader').css({display:"none"});
                $(".container_armazem").fadeIn( "fast" );
                $(".pop_armazem").fadeIn( "fast" );
            });
        }
        
        
        function atualiza_saco_oleo() {
            $.ajax({
        		url: "save.php",
        		type: "POST",
        		data: {
        			type:54
        		},
        		cache: false,
        		success: function(dataResult){
                    const obj = JSON.parse(dataResult);
                    $(".tooltip").tooltip("hide");
                    var oleo_value = parseFloat(obj[0]["oleo_value"]).toFixed(3).replace(".", ",");
                    if (oleo_value == 'NaN') { oleo_value = "0,000"; }
                    $('#oleo_value').html(oleo_value);
        		},
    
                beforeSend: function(){
                    $('.loader').css({display:"block"});
                }
    
            }).done(function() {
                $('.loader').css({display:"none"});
                $(".container_armazem").fadeIn( "fast" );
                $(".pop_armazem").fadeIn( "fast" );
            });
        }
        
        
        
        function atualiza_saco_trigo() {
            $.ajax({
        		url: "save.php",
        		type: "POST",
        		data: {
        			type:50
        		},
        		cache: false,
        		success: function(dataResult){
                    const obj = JSON.parse(dataResult);
                    $(".tooltip").tooltip("hide");
                    var trigo_value = parseFloat(obj[0]["trigo_value"]).toFixed(3).replace(".", ",");
                    if (trigo_value == 'NaN') { trigo_value = "0,000"; }
                    $('#trigo_value').html(trigo_value);
        		},

                beforeSend: function(){
                    $('.loader').css({display:"block"});
                }

            }).done(function() {
                $('.loader').css({display:"none"});
                $(".container_armazem").fadeIn( "fast" );
                $(".pop_armazem").fadeIn( "fast" );
            });
        }
        
        
        function atualiza_saco_soja() {
            $.ajax({
        		url: "save.php",
        		type: "POST",
        		data: {
        			type:51
        		},
        		cache: false,
        		success: function(dataResult){
                    const obj = JSON.parse(dataResult);
                    $(".tooltip").tooltip("hide");
                    var soja_value = parseFloat(obj[0]["soja_value"]).toFixed(3).replace(".", ",");
                    if (soja_value == 'NaN') { soja_value = "0,000"; }
                    $('#soja_value').html(soja_value);
        		},
    
                beforeSend: function(){
                    $('.loader').css({display:"block"});
                }
    
            }).done(function() {
                $('.loader').css({display:"none"});
                $(".container_armazem").fadeIn( "fast" );
                $(".pop_armazem").fadeIn( "fast" );
            });
        }
        
        
        
        function atualiza_saco_milho() {
            $.ajax({
        		url: "save.php",
        		type: "POST",
        		data: {
        			type:49
        		},
        		cache: false,
        		success: function(dataResult){
                    const obj = JSON.parse(dataResult);
                    $(".tooltip").tooltip("hide");
                    var milho_value = parseFloat(obj[0]["milho_value"]).toFixed(3).replace(".", ",");
                    if (milho_value == 'NaN') { milho_value = "0,000"; }
                    $('#milho_value').html(milho_value);
        		},
    
                beforeSend: function(){
                    $('.loader').css({display:"block"});
                }
    
            }).done(function() {
                $('.loader').css({display:"none"});
                $(".container_armazem").fadeIn( "fast" );
                $(".pop_armazem").fadeIn( "fast" );
            });
        }
        
        function atualiza_saco_acucar() {
            $.ajax({
        		url: "save.php",
        		type: "POST",
        		data: {
        			type:55
        		},
        		cache: false,
        		success: function(dataResult){
                    const obj = JSON.parse(dataResult);
                    $(".tooltip").tooltip("hide");
                    var acucar_value = parseFloat(obj[0]["acucar_value"]).toFixed(3).replace(".", ",");
                    if (acucar_value == 'NaN') { acucar_value = "0,000"; }
                    $('#acucar_value').html(acucar_value);
        		},

                beforeSend: function(){
                    $('.loader').css({display:"block"});
                }

            }).done(function() {
                $('.loader').css({display:"none"});
                $(".container_armazem").fadeIn( "fast" );
                $(".pop_armazem").fadeIn( "fast" );
            });
        }
        
        
        
        
        function racoes_criadas() {
            $.ajax({
        	    url: "save.php",
        		type: "POST",
        		data: {
        			type:57
        		},
        		cache: false,
        		success: function(dataResult){
        		    const obj = JSON.parse(dataResult);
                    $(".tooltip").tooltip("hide");
                	var qtd = 0;
                    var key;
                    for(key in obj) {
                        if(obj.hasOwnProperty(key)) {
                            qtd++;
                      }
                    }
                    
                    if (qtd == 1 ) {
        			    $(".div_racao_criada").html('<h7> SEM DADOS </h7>');
        			    setTimeout(() => {
                            $( ".div_racao_criada" ).slideUp( "fast" );
                        }, "2000");
                        
        			} else {
                        
                        $(".div_racao_criada").hide();
                        $(".range").fadeOut('fast');
                        
                        $(".div_racao_criada").html('<div class="button_grafico_pdf"><button type="button" onclick="gerarGrafico(\'chart_rel_racao_criada\')" class="btn btn-warning btn-sm" data-bs-dismiss="modal">Gráfico</button><button type="button" onclick="window.open(\'pdf_rel_racao_criada.php\')" class="btn btn-danger btn-sm margin-left" data-bs-dismiss="modal">PDF</button></div><div class="title_block"><p>RAÇÕES CRIADAS - <span id="total_racoes"></span></p></div><div class="divTabela_compras_recentes_avista racoes_criadas"><div class="divTableHeading_acesso divCompras_recentes_avista center"><div class="divTableRow"><div class="divTableHead centern gray">ID</div><div class="divTableHead center">QTE</div><div class="divTableHead center">TIPO</div><div class="divTableHead center">MILHO</div><div class="divTableHead center">SOJA</div><div class="divTableHead center">TRIGO</div><div class="divTableHead center">CALCÁRIO</div><div class="divTableHead center">ÓLEO</div><div class="divTableHead center">AÇÚCAR</div><div class="divTableHead center">NÚCLEO</div><div class="divTableHead cell_data_venda center">DATA</div><div class="divTableHead center">DEL</div></div>');

                        if (qtd-1 == 0) {
                            $("#total_racoes").html('nenhum registro');
                        } else if (qtd-1 == 1) {
                            $("#total_racoes").html(qtd-1+' registro');
                        } else {
                            $("#total_racoes").html(qtd-1+' registros');
                        }

                        var qte_total = 0;
                        var milho_total = 0;
                        var soja_total = 0;
                        var trigo_total = 0;
                        var calcario_total = 0;
                        var oleo_total = 0;
                        var acucar_total = 0;
                        var nucleo_total = 0;
                        
                		for(z=0; z<qtd-1; z++) {
                		    var id_racao = obj[z]["id"];
                		    var qte = Number(obj[z]["qte"]);
                            var tipo = obj[z]["tipo"];
                            
                            qte_total = qte_total+qte;
                            
                            var milho = parseFloat(obj[z]["milho"]).toFixed(3);
                            var milho_total = parseFloat(milho_total) + parseFloat(milho);

                            var soja = parseFloat(obj[z]["soja"]).toFixed(3);
                            var soja_total = parseFloat(soja_total) + parseFloat(soja);

                            var trigo = parseFloat(obj[z]["trigo"]).toFixed(3);
                            var trigo_total = parseFloat(trigo_total) + parseFloat(trigo);

                            var calcario = parseFloat(obj[z]["calcario"]).toFixed(3);
                            var calcario_total = parseFloat(calcario_total) + parseFloat(calcario);

                            var oleo = parseFloat(obj[z]["oleo"]).toFixed(3);
                            var oleo_total = parseFloat(oleo_total) + parseFloat(oleo);

                            var acucar = parseFloat(obj[z]["acucar"]).toFixed(3);
                            var acucar_total = parseFloat(acucar_total) + parseFloat(acucar);

                            var nucleo = parseFloat(obj[z]["nucleo"]).toFixed(3);
                            var nucleo_total = parseFloat(nucleo_total) + parseFloat(nucleo);

                            //var data_criada = obj[z]["data_criada"];
                            var data_criada_format = data_excluido = obj[z]["data_criada"].substr(8,2)+'/'+obj[z]["data_criada"].substr(5,2)+'/'+obj[z]["data_criada"].substr(2,2)+obj[z]["data_criada"].substr(10);
                            
                            if (milho == '0.000') { milho = '-'; }
                            if (soja == '0.000') { soja = '-'; }
                            if (trigo == '0.000') { trigo = '-'; }
                            if (calcario == '0.000') { calcario = '-'; }
                            if (oleo == '0.000') { oleo = '-'; }
                            if (acucar == '0.000') { acucar = '-'; }
                            if (nucleo == '0.000') { nucleo = '-'; }

                            $(".divTabela_compras_recentes_avista").append('<div class="divTableRow"><div class="divTableCell center gray">'+id_racao+'</div><div class="divTableCell center">'+qte+'</div><div class="divTableCell center">'+tipo+'</div><div class="divTableCell center">'+milho.replace(".",",")+'</div><div class="divTableCell center">'+soja.replace(".",",")+'</div><div class="divTableCell center">'+trigo.replace(".",",")+'</div><div class="divTableCell center">'+calcario.replace(".",",")+'</div><div class="divTableCell center">'+oleo.replace(".",",")+'</div><div class="divTableCell center">'+acucar.replace(".",",")+'</div><div class="divTableCell center">'+nucleo.replace(".",",")+'</div><div class="divTableCell data_racao_criada small center">'+data_criada_format+'</div><div class="divTableCell"><img class="img_close_racao" onclick="excluiRacao('+id_racao+')" src="./images/close_red.png" /></div></div>');
                		}
            			
            			$(".divTabela_compras_recentes_avista").append('<div class="divTableRow"><div class="divTableCell center"><b>TOTAL</b></div><div class="divTableCell center"><b>'+qte_total+'</b></div><div class="divTableCell center">-</div><div class="divTableCell center"><b>'+milho_total.toFixed(3).replace(".",",")+'</b></div><div class="divTableCell center"><b>'+soja_total.toFixed(3).replace(".",",")+'</b></div><div class="divTableCell center"><b>'+trigo_total.toFixed(3).replace(".",",")+'</b></div><div class="divTableCell center"><b>'+calcario_total.toFixed(3).replace(".",",")+'</b></div><div class="divTableCell center"><b>'+oleo_total.toFixed(3).replace(".",",")+'</b></div><div class="divTableCell center"><b>'+acucar_total.toFixed(3).replace(".",",")+'</b></div><div class="divTableCell center"><b>'+nucleo_total.toFixed(3).replace(".",",")+'</b></div><div class="divTableCell data_racao_criada center">-</div><div class="divTableCell">-</div>');
            			$(".divTabela_compras_recentes_avista").append('</div>');
                        
                        $(".div_racao_criada").fadeIn('fast');

                        $("#add_qte_racao").val('');
                        $("#select_racao").val('');
        			}
            	}
            });
        }
        
            
            
        function modal_carregamentos_milho() {
            $.ajax({
        	    url: "save.php",
        		type: "POST",
        		data: {
        			type:59
        		},
        		cache: false,
        		success: function(dataResult){
        		    const obj = JSON.parse(dataResult);
        		    $(".tooltip").tooltip("hide");
                    $("#carregamentos_milho").html('<div><p>CARREGAMENTOS MILHO - <span id="total_milho"></span></p></div><div class="divTabela_bd"><div class="divTableHeading_acesso divDados_bd_modal_milho"><div class="divTableRow"><div class="divTableHead center gray">#ID</div><div class="divTableHead center">FORNEC</div><div class="divTableHead center">CARGA</div><div class="divTableHead center">QUILOS</div><div class="divTableHead cell_data center">DATA</div><div class="divTableHead center">DEL</div></div></div>');

                    var qtd_clientes = 0;
                    var key_clientes;
                    for(key_clientes in obj) {
                        if(obj.hasOwnProperty(key_clientes)) {
                            qtd_clientes++;
                      }
                    }
                    
                    if (qtd_clientes-1 == 0) {
                        $("#carregamentos_milho").html('');
                        $("#total_milho").html('nenhum registro');
                    } else if (qtd_clientes-1 == 1) {
                        $("#total_milho").html(qtd_clientes-1+' registro');
                    } else {
                        $("#total_milho").html(qtd_clientes-1+' registros');
                    }
                    
                    for(c=0; c<qtd_clientes-1; c++) {
                        id_carregamento = obj[c]["id_carregamento"];
                        var data = new Date(obj[c]["data_carregamento"]).toLocaleDateString('en-DE').replace(/-/g,'/');
                        $(".divDados_bd_modal_milho").append('<div class="divTableRow"><div class="divTableCell center gray">'+id_carregamento+'</div><div class="divTableCell center">'+obj[c]["fornecedor"]+'</div><div class="divTableCell center">'+parseFloat(obj[c]["carga_milho"]).toFixed(3).replace(".", ",")+'</div><div class="divTableCell center">'+parseFloat(obj[c]["milho"]).toFixed(3).replace(".", ",")+'</div><div class="divTableCell center">'+data+'</div><div class="divTableCell"><img class="img_close_racao" onclick="excluiCarregamentoMilho('+id_carregamento+')" src="./images/close_red.png" /></div></div></div>');
                    }
                    
                    $(".divTabela_bd").append('</div>');
                    
                    if (qtd_clientes-1 > 0) { $("#carregamentos_milho").show(); }
                    
        		},
    	    
                beforeSend: function(){
                    $(".loader").css({display:'block'});
                }
          
            }).done(function() {
                $(".loader").css({display:'none'});
            });
        }
        
        
        function modal_carregamentos_soja() {
            $.ajax({
        	    url: "save.php",
        		type: "POST",
        		data: {
        			type:61
        		},
        		cache: false,
        		success: function(dataResult){
        		    const obj = JSON.parse(dataResult);
        		    $(".tooltip").tooltip("hide");
                    $("#carregamentos_soja").html('<div><p>CARREGAMENTOS SOJA - <span id="total_soja"></span></p></div><div class="divTabela_bd"><div class="divTableHeading_acesso divDados_bd_modal_soja"><div class="divTableRow"><div class="divTableHead center gray">#ID</div><div class="divTableHead center">FORNEC</div><div class="divTableHead center">CARGA</div><div class="divTableHead center">QUILOS</div><div class="divTableHead cell_data center">DATA</div><div class="divTableHead center">DEL</div></div></div>');

                    var qtd_clientes = 0;
                    var key_clientes;
                    for(key_clientes in obj) {
                        if(obj.hasOwnProperty(key_clientes)) {
                            qtd_clientes++;
                      }
                    }
                    
                    if (qtd_clientes-1 == 0) {
                        $("#carregamentos_soja").html('');
                        $("#total_soja").html('nenhum registro');
                    } else if (qtd_clientes-1 == 1) {
                        $("#total_soja").html(qtd_clientes-1+' registro');
                    } else {
                        $("#total_soja").html(qtd_clientes-1+' registros');
                    }
                    
                    for(c=0; c<qtd_clientes-1; c++) {
                        id_carregamento = obj[c]["id_carregamento"];
                        var data = new Date(obj[c]["data_carregamento"]).toLocaleDateString('en-DE').replace(/-/g,'/');
                        $(".divDados_bd_modal_soja").append('<div class="divTableRow"><div class="divTableCell center gray">'+id_carregamento+'</div><div class="divTableCell center">'+obj[c]["fornecedor"]+'</div><div class="divTableCell center">'+parseFloat(obj[c]["carga_soja"]).toFixed(3).replace(".", ",")+'</div><div class="divTableCell center">'+parseFloat(obj[c]["soja"]).toFixed(3).replace(".", ",")+'</div><div class="divTableCell center">'+data+'</div><div class="divTableCell"><img class="img_close_racao" onclick="excluiCarregamentoSoja('+id_carregamento+')" src="./images/close_red.png" /></div></div></div>');
                    }
                    
                    $(".divTabela_bd").append('</div>');
                    
                    if (qtd_clientes-1 > 0) { $("#carregamentos_soja").show(); }
                    
        		},
    	    
                beforeSend: function(){
                    $(".loader").css({display:'block'});
                }
          
            }).done(function() {
                $(".loader").css({display:'none'});
            });
        }
        
        function modal_carregamentos_trigo() {
            $.ajax({
        	    url: "save.php",
        		type: "POST",
        		data: {
        			type:62
        		},
        		cache: false,
        		success: function(dataResult){
        		    const obj = JSON.parse(dataResult);
        		    $(".tooltip").tooltip("hide");
                    $("#carregamentos_trigo").html('<div><p>CARREGAMENTOS TRIGO - <span id="total_trigo"></span></p></div><div class="divTabela_bd"><div class="divTableHeading_acesso divDados_bd_modal_trigo"><div class="divTableRow"><div class="divTableHead center gray">#ID</div><div class="divTableHead center">FORNEC</div><div class="divTableHead center">CARGA</div><div class="divTableHead center">QUILOS</div><div class="divTableHead cell_data center">DATA</div><div class="divTableHead center">DEL</div></div></div>');

                    var qtd_clientes = 0;
                    var key_clientes;
                    for(key_clientes in obj) {
                        if(obj.hasOwnProperty(key_clientes)) {
                            qtd_clientes++;
                      }
                    }
                    
                    if (qtd_clientes-1 == 0) {
                        $("#carregamentos_trigo").html('');
                        $("#total_trigo").html('nenhum registro');
                    } else if (qtd_clientes-1 == 1) {
                        $("#total_trigo").html(qtd_clientes-1+' registro');
                    } else {
                        $("#total_trigo").html(qtd_clientes-1+' registros');
                    }
                    
                    for(c=0; c<qtd_clientes-1; c++) {
                        id_carregamento = obj[c]["id_carregamento"];
                        var data = new Date(obj[c]["data_carregamento"]).toLocaleDateString('en-DE').replace(/-/g,'/');
                        $(".divDados_bd_modal_trigo").append('<div class="divTableRow"><div class="divTableCell center gray">'+id_carregamento+'</div><div class="divTableCell center">'+obj[c]["fornecedor"]+'</div><div class="divTableCell center">'+parseFloat(obj[c]["carga_trigo"]).toFixed(3).replace(".", ",")+'</div><div class="divTableCell center">'+parseFloat(obj[c]["trigo"]).toFixed(3).replace(".", ",")+'</div><div class="divTableCell center">'+data+'</div><div class="divTableCell"><img class="img_close_racao" onclick="excluiCarregamentoTrigo('+id_carregamento+')" src="./images/close_red.png" /></div></div></div>');
                    }
                    
                    $(".divTabela_bd").append('</div>');
                    
                    if (qtd_clientes-1 > 0) { $("#carregamentos_trigo").show(); }
                    
        		},
    	    
                beforeSend: function(){
                    $(".loader").css({display:'block'});
                }
          
            }).done(function() {
                $(".loader").css({display:'none'});
            });
        }
        
        function modal_carregamentos_calcario() {
            $.ajax({
        	    url: "save.php",
        		type: "POST",
        		data: {
        			type:63
        		},
        		cache: false,
        		success: function(dataResult){
        		    const obj = JSON.parse(dataResult);
        		    $(".tooltip").tooltip("hide");
                    $("#carregamentos_calcario").html('<div><p>CARREGAMENTOS CALCÁRIO - <span id="total_calcario"></span></p></div><div class="divTabela_bd"><div class="divTableHeading_acesso divDados_bd_modal_calcario"><div class="divTableRow"><div class="divTableHead center gray">#ID</div><div class="divTableHead center">FORNEC</div><div class="divTableHead center">CARGA</div><div class="divTableHead center">QUILOS</div><div class="divTableHead cell_data center">DATA</div><div class="divTableHead center">DEL</div></div></div>');

                    var qtd_clientes = 0;
                    var key_clientes;
                    for(key_clientes in obj) {
                        if(obj.hasOwnProperty(key_clientes)) {
                            qtd_clientes++;
                      }
                    }
                    
                    if (qtd_clientes-1 == 0) {
                        $("#carregamentos_calcario").html('');
                        $("#total_calcario").html('nenhum registro');
                    } else if (qtd_clientes-1 == 1) {
                        $("#total_calcario").html(qtd_clientes-1+' registro');
                    } else {
                        $("#total_calcario").html(qtd_clientes-1+' registros');
                    }
                    
                    for(c=0; c<qtd_clientes-1; c++) {
                        id_carregamento = obj[c]["id_carregamento"];
                        var data = new Date(obj[c]["data_carregamento"]).toLocaleDateString('en-DE').replace(/-/g,'/');
                        $(".divDados_bd_modal_calcario").append('<div class="divTableRow"><div class="divTableCell center gray">'+id_carregamento+'</div><div class="divTableCell center">'+obj[c]["fornecedor"]+'</div><div class="divTableCell center">'+parseFloat(obj[c]["carga_calcario"]).toFixed(3).replace(".", ",")+'</div><div class="divTableCell center">'+parseFloat(obj[c]["calcario"]).toFixed(3).replace(".", ",")+'</div><div class="divTableCell center">'+data+'</div><div class="divTableCell"><img class="img_close_racao" onclick="excluiCarregamentoCalcario('+id_carregamento+')" src="./images/close_red.png" /></div></div></div>');
                    }
                    
                    $(".divTabela_bd").append('</div>');
                    
                    if (qtd_clientes-1 > 0) { $("#carregamentos_calcario").show(); }
                    
        		},
    	    
                beforeSend: function(){
                    $(".loader").css({display:'block'});
                }
          
            }).done(function() {
                $(".loader").css({display:'none'});
            });
        }
        
        function modal_carregamentos_oleo() {
            $.ajax({
        	    url: "save.php",
        		type: "POST",
        		data: {
        			type:64
        		},
        		cache: false,
        		success: function(dataResult){
        		    const obj = JSON.parse(dataResult);
        		    $(".tooltip").tooltip("hide");
                    $("#carregamentos_oleo").html('<div><p>CARREGAMENTOS ÓLEO - <span id="total_oleo"></span></p></div><div class="divTabela_bd"><div class="divTableHeading_acesso divDados_bd_modal_oleo"><div class="divTableRow"><div class="divTableHead center gray">#ID</div><div class="divTableHead center">FORNEC</div><div class="divTableHead center">CARGA</div><div class="divTableHead center">QUILOS</div><div class="divTableHead cell_data center">DATA</div><div class="divTableHead center">DEL</div></div></div>');

                    var qtd_clientes = 0;
                    var key_clientes;
                    for(key_clientes in obj) {
                        if(obj.hasOwnProperty(key_clientes)) {
                            qtd_clientes++;
                      }
                    }
                    
                    if (qtd_clientes-1 == 0) {
                        $("#carregamentos_oleo").html('');
                        $("#total_oleo").html('nenhum registro');
                    } else if (qtd_clientes-1 == 1) {
                        $("#total_oleo").html(qtd_clientes-1+' registro');
                    } else {
                        $("#total_oleo").html(qtd_clientes-1+' registros');
                    }
                    
                    for(c=0; c<qtd_clientes-1; c++) {
                        id_carregamento = obj[c]["id_carregamento"];
                        var data = new Date(obj[c]["data_carregamento"]).toLocaleDateString('en-DE').replace(/-/g,'/');
                        $(".divDados_bd_modal_oleo").append('<div class="divTableRow"><div class="divTableCell center gray">'+id_carregamento+'</div><div class="divTableCell center">'+obj[c]["fornecedor"]+'</div><div class="divTableCell center">'+parseFloat(obj[c]["carga_oleo"]).toFixed(3).replace(".", ",")+'</div><div class="divTableCell center">'+parseFloat(obj[c]["oleo"]).toFixed(3).replace(".", ",")+'</div><div class="divTableCell center">'+data+'</div><div class="divTableCell"><img class="img_close_racao" onclick="excluiCarregamentoOleo('+id_carregamento+')" src="./images/close_red.png" /></div></div></div>');
                    }
                    
                    $(".divTabela_bd").append('</div>');
                    
                    if (qtd_clientes-1 > 0) { $("#carregamentos_oleo").show(); }
                    
        		},
    	    
                beforeSend: function(){
                    $(".loader").css({display:'block'});
                }
          
            }).done(function() {
                $(".loader").css({display:'none'});
            });
        }
        
        function modal_carregamentos_acucar() {
            $.ajax({
        	    url: "save.php",
        		type: "POST",
        		data: {
        			type:65
        		},
        		cache: false,
        		success: function(dataResult){
        		    const obj = JSON.parse(dataResult);
        		    $(".tooltip").tooltip("hide");
                    $("#carregamentos_acucar").html('<div><p>CARREGAMENTOS AÇÚCAR - <span id="total_acucar"></span></p></div><div class="divTabela_bd"><div class="divTableHeading_acesso divDados_bd_modal_acucar"><div class="divTableRow"><div class="divTableHead center gray">#ID</div><div class="divTableHead center">FORNEC</div><div class="divTableHead center">CARGA</div><div class="divTableHead center">QUILOS</div><div class="divTableHead cell_data center">DATA</div><div class="divTableHead center">DEL</div></div></div>');

                    var qtd_clientes = 0;
                    var key_clientes;
                    for(key_clientes in obj) {
                        if(obj.hasOwnProperty(key_clientes)) {
                            qtd_clientes++;
                      }
                    }
                    
                    if (qtd_clientes-1 == 0) {
                        $("#carregamentos_acucar").html('');
                        $("#total_acucar").html('nenhum registro');
                    } else if (qtd_clientes-1 == 1) {
                        $("#total_acucar").html(qtd_clientes-1+' registro');
                    } else {
                        $("#total_acucar").html(qtd_clientes-1+' registros');
                    }
                    
                    for(c=0; c<qtd_clientes-1; c++) {
                        id_carregamento = obj[c]["id_carregamento"];
                        var data = new Date(obj[c]["data_carregamento"]).toLocaleDateString('en-DE').replace(/-/g,'/');
                        $(".divDados_bd_modal_acucar").append('<div class="divTableRow"><div class="divTableCell center gray">'+id_carregamento+'</div><div class="divTableCell center">'+obj[c]["fornecedor"]+'</div><div class="divTableCell center">'+parseFloat(obj[c]["carga_acucar"]).toFixed(3).replace(".", ",")+'</div><div class="divTableCell center">'+parseFloat(obj[c]["acucar"]).toFixed(3).replace(".", ",")+'</div><div class="divTableCell center">'+data+'</div><div class="divTableCell"><img class="img_close_racao" onclick="excluiCarregamentoAcucar('+id_carregamento+')" src="./images/close_red.png" /></div></div></div>');
                    }
                    
                    $(".divTabela_bd").append('</div>');
                    
                    if (qtd_clientes-1 > 0) { $("#carregamentos_acucar").show(); }
                    
        		},
    	    
                beforeSend: function(){
                    $(".loader").css({display:'block'});
                }
          
            }).done(function() {
                $(".loader").css({display:'none'});
            });
        }
        
        function modal_carregamentos_nucleo() {
            $.ajax({
        	    url: "save.php",
        		type: "POST",
        		data: {
        			type:66
        		},
        		cache: false,
        		success: function(dataResult){
        		    const obj = JSON.parse(dataResult);
        		    $(".tooltip").tooltip("hide");
                    $("#carregamentos_nucleo").html('<div><p>CARREGAMENTOS NÚCLEO - <span id="total_nucleo"></span></p></div><div class="divTabela_bd"><div class="divTableHeading_acesso divDados_bd_modal_nucleo"><div class="divTableRow"><div class="divTableHead center gray">#ID</div><div class="divTableHead center">FORNEC</div><div class="divTableHead center">CARGA</div><div class="divTableHead center">QUILOS</div><div class="divTableHead cell_data center">DATA</div><div class="divTableHead center">DEL</div></div></div>');

                    var qtd_clientes = 0;
                    var key_clientes;
                    for(key_clientes in obj) {
                        if(obj.hasOwnProperty(key_clientes)) {
                            qtd_clientes++;
                      }
                    }
                    
                    if (qtd_clientes-1 == 0) {
                        $("#carregamentos_nucleo").html('');
                        $("#total_nucleo").html('nenhum registro');
                    } else if (qtd_clientes-1 == 1) {
                        $("#total_nucleo").html(qtd_clientes-1+' registro');
                    } else {
                        $("#total_nucleo").html(qtd_clientes-1+' registros');
                    }
                    
                    for(c=0; c<qtd_clientes-1; c++) {
                        id_carregamento = obj[c]["id_carregamento"];
                        var data = new Date(obj[c]["data_carregamento"]).toLocaleDateString('en-DE').replace(/-/g,'/');
                        $(".divDados_bd_modal_nucleo").append('<div class="divTableRow"><div class="divTableCell center gray">'+id_carregamento+'</div><div class="divTableCell center">'+obj[c]["fornecedor"]+'</div><div class="divTableCell center">'+parseFloat(obj[c]["carga_nucleo"]).toFixed(3).replace(".", ",")+'</div><div class="divTableCell center">'+parseFloat(obj[c]["nucleo"]).toFixed(3).replace(".", ",")+'</div><div class="divTableCell center">'+data+'</div><div class="divTableCell"><img class="img_close_racao" onclick="excluiCarregamentoNucleo('+id_carregamento+')" src="./images/close_red.png" /></div></div></div>');
                    }
                    
                    $(".divTabela_bd").append('</div>');
                    
                    if (qtd_clientes-1 > 0) { $("#carregamentos_nucleo").show(); }
                    
        		},
    	    
                beforeSend: function(){
                    $(".loader").css({display:'block'});
                }
          
            }).done(function() {
                $(".loader").css({display:'none'});
            });
        }


        function gerarPdf(tipo) {
            //alert(tipo);
            window.print();
           //var conteudo = document.getElementById(tipo).innerHTML;
           //tela_impressao = window.open('about:blank');
           //tela_impressao.document.write(conteudo);
           //tela_impressao.window.print();
           //tela_impressao.window.close();
        }
        
        
        function gerarGrafico(tipo) {
            bs5ShowModal("Grafico");
            
            $(".dados_rel_tipo").html('');
            //$(".dados_rel_tipo").append(tipo);
            $(".nome_grafico").html('');
            
            switch (tipo) {
                case 'chart_rel_armazem':
                    $(".nome_grafico").html('Gráfico: Carga de Armazém');
                    break;
                
                case 'chart_rel_armazem_excluido':
                    $(".nome_grafico").html('Gráfico: Armazém Excluído');
                    break;
                    
                case 'chart_rel_racao_criada':
                    $(".nome_grafico").html('Gráfico: Rações Criadas');
                    break;
                    
                case 'chart_rel_racao_excluida':
                    $(".nome_grafico").html('Gráfico: Rações Excluídas');
                    break;
                    
                case 'chart_rel_lucro':
                    $(".nome_grafico").html('Gráfico: Lucro');
                    break;
                    
                case 'chart_rel_vendas':
                    $(".nome_grafico").html('Gráfico: Vendas');
                    break;
                    
                case 'chart_rel_vendas_excluidas':
                    $(".nome_grafico").html('Gráfico: Vendas Excluídas');
                    break;
                    
                case 'chart_rel_fiado':
                    $(".nome_grafico").html('Gráfico: Fiado');
                    break;
                    
                case 'chart_rel_fiado_excluidas':
                    $(".nome_grafico").html('Gráfico: Fiado Excluídas');
                    break;
                    
                case 'chart_rel_clientes_alterados':
                    $(".nome_grafico").html('Gráfico: Clientes Alterados');
                    break;
                    
                case 'chart_rel_deposito':
                    $(".nome_grafico").html('Gráfico: Depósito');
                    break;
                    
                case 'chart_rel_deposito_excluido':
                    $(".nome_grafico").html('Gráfico: Depósito Excluído');
                    break;
                    
                case 'chart_rel_produtos':
                    $(".nome_grafico").html('Gráfico: Produtos');
                    break;
                    
                case 'chart_rel_produtos_excluidos':
                    $(".nome_grafico").html('Gráfico: Produtos Excluídos');
                    break;
                    
                case 'chart_usuarios':
                    $(".nome_grafico").html('Gráfico: Usuários');
                    break;
                    
                case 'chart_clientes':
                    $(".nome_grafico").html('Gráfico: Clientes');
                    break;
            }
            
            
            var height = "";
            if (tipo == "chart_rel_armazem" || tipo == "chart_rel_armazem_excluido") {
                height = "800px";
            } else {
                height = "270px";
            }
            

            $(".dados_rel_tipo").html('<iframe width="470px" height="'+height+'" src="'+tipo+'.php"></div>');
        }
        
        
        

        

        
        function onProdutoChange() {
          const tipo = $("#select_produtos").val();

          // opcional: limpa total/desconto ao trocar produto
          $("#total").val("");
          if (typeof populaDesconto === "function") {
            $(".form-select-desconto").html('<option selected hidden>Desconto</option>');
          }
        }
        
        
        function parseDecimalBR(v) {
          // Aceita: "1", "1,5", "1.5", " 1.500,25 " etc.
          if (v === null || v === undefined) return NaN;
        
          let s = String(v).trim();
          if (!s) return NaN;
        
          // remove espaços e símbolos comuns
          s = s.replace(/\s+/g, "");
        
          // se tiver vírgula, assume formato BR (milhar '.' e decimal ',')
          if (s.includes(",")) {
            s = s.replace(/\./g, "");  // remove separador de milhar
            s = s.replace(",", ".");   // decimal
          }
        
          // mantém apenas dígitos, ponto e sinal
          s = s.replace(/[^0-9.-]/g, "");
        
          const n = Number(s);
          return Number.isFinite(n) ? n : NaN;
        }
        
        function getPrecoSelecionado() {
          const v = $("#select_produtos").val();     // <- vem como string
          const preco = parseDecimalBR(v);
          return preco;
        }
        
        function isQuiloSelecionado() {
          const $opt = $("#select_produtos option:selected");
          return $opt.data("tipo") === "quilo"; // <- depende do option ter data-tipo="quilo"
        }


    
        function populaTotal() {
          const preco = getPrecoSelecionado(); // preço unitário ou preço/kg
          const $qte = $("#select_qte");
          const $total = $("#total");
        
          // se não tem seleção válida ou preço inválido
          if (!$("#select_produtos").val() || !Number.isFinite(preco)) {
            $total.val("");
            return;
          }
        
          const quilo = isQuiloSelecionado();
        
          let totalCalc = NaN;
        
          if (quilo) {
            // usuário digita kg (ex.: 0,250 = 250g)
            const qteKg = parseDecimalBR($qte.val());
            if (Number.isFinite(qteKg) && qteKg > 0) {
              totalCalc = qteKg * preco;
            }
          } else {
            // unidade (normalmente inteiro, mas deixei aceitar decimal)
            const qte = parseDecimalBR($qte.val());
            if (Number.isFinite(qte) && qte > 0) {
              totalCalc = qte * preco;
            }
          }
        
          if (!Number.isFinite(totalCalc)) {
            $total.val("");
            return;
          }
        
          $total.val(totalCalc.toFixed(2));
        
          // desconto a partir do total
          if (typeof populaDesconto === "function") {
            populaDesconto(Number($total.val())); // manda número
          }
        }
        

        
        // Formata o campo de quilo para 3 casas ao sair do input
        $(document).on("blur", "#select_qte", function () {
          const tipo = $("#select_produtos").val();
          if (tipo === "quilo") {
            const v = parseDecimalBR($(this).val());
            if (!isNaN(v)) $(this).val(v.toFixed(3).replace(".", ","));
          }
        });
        
        
        

        /**
         * Máscara: digita "250" -> vira "0,250" (250g)
         *          digita "1250" -> "1,250" (1250g)
         */
        function maskGramas3(inputEl) {
          let digits = String(inputEl.value || "").replace(/\D/g, "");
        
          // limite opcional para não ficar infinito (ajuste se quiser)
          digits = digits.slice(0, 7);
        
          if (!digits) {
            inputEl.value = "";
            return;
          }
        
          // garante 3 casas decimais
          while (digits.length < 4) digits = "0" + digits;
        
          const intPartRaw = digits.slice(0, -3);
          const decPart = digits.slice(-3);
        
          const intPart = intPartRaw.replace(/^0+(?=\d)/, "") || "0";
          inputEl.value = `${intPart},${decPart}`;
        
          // cursor no fim (bom pra Android)
          try {
            inputEl.setSelectionRange(inputEl.value.length, inputEl.value.length);
          } catch (e) {}
        }


        /**
         * Chame isso no change do select_produtos
         * (ou deixe no handler abaixo)
         */
        function onProdutoChange() {
          const tipo = $("#select_produtos").val();

          $("#total").val("");
          if (typeof populaDesconto === "function") {
            $(".form-select-desconto").html('<option selected hidden>Desconto</option>');
          }
        }

        // Máscara e cálculo em tempo real no input/select de qte
        $(document).on("input", "#select_qte", function () {
          if ($("#select_produtos").val() === "quilo") {
            maskGramas3(this);
          }
          if (typeof populaTotal === "function") populaTotal();
        });
        



$(document).on("change", "#select_produtos", function () {
    $("#total").val("");
    if (typeof populaTotal === "function") populaTotal();
    
    // Pega o 'data-tipo' da opção selecionada
    const tipo = $(this).find('option:selected').data('tipo');
    const container = $("#select_qte").parent(); 

    if (tipo === "quilo") {
        // Se for quilo, transforma em INPUT com sua função maskGramas3
        $("#select_qte").replaceWith(`
            <input type="text" id="select_qte" class="form-control form-control-lg" 
                   placeholder="0,000" oninput="maskGramas3(this); populaTotal();">
        `);
        
        $("#select_qte").focus();
        
    } else {
        // Se não for, volta para o SELECT de unidades (1 a 12)
        let options = '<select class="form-select form-select-lg" id="select_qte" onchange="populaTotal()">';
        options += '<option selected hidden value="">Qte</option>';
        for (let n = 1; n <= 12; n++) {
            options += `<option value="${n}">${n}</option>`;
        }
        options += '</select>';
        
        $("#select_qte").replaceWith(options);
    }
    
    // Limpa o total anterior e recalcula
    $("#total").val("");
        populaTotal();
    });
    </script>
    
    <script src="./js/jquery.mask.js" data-autoinit="true"></script>
    </body>
</html>