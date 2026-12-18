<?php
// -----------------------------------------------------------------------------
// Bootstrap: declare timezone and load dependencies BEFORE any templates that may
// call functions/constants from them.
// -----------------------------------------------------------------------------
date_default_timezone_set('America/Bahia');

require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/class/Produto.php';
require_once __DIR__ . '/class/Categoria.php';
require_once __DIR__ . '/autocomplete.php'; // declare helpers/vars used by templates

$database  = new Database();
$db        = $database->getConexao();
$food      = new Produto($db);
$categoria = new Categoria($db);

// Templates (can safely call any functions/vars loaded above)
require_once __DIR__ . '/inc/header.php';
?>
<html lang="pt-br">
<link rel="stylesheet" type="text/css" href="css/foods.css?v=<?php echo filemtime(__DIR__ . '/css/foods.css'); ?>">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
<script src="//code.jquery.com/ui/1.12.1/jquery-ui.js"></script>

<?php include __DIR__ . '/inc/container.php'; ?>

<div class="p-3">
<div class="div-flex" style="text-align: center;"><a href="index.php"><img src="./images/escondidinho.png" class="logo_brabo" id="logo_brabo" alt="Escondidinho & Cia"/></a></div>
	<div class="nav topo justify-content-center">
    <!--
        <div class="justify-content-center">
	        <a href="index.php"><button type="submit" class="btn btn-dark btn-lg"><h2 class="titulo">BRABO ACAÍ - Lanchonete</h2></button></a>
        </div> 
    -->
		<ul style="display: flex; " class="list-unstyled">
			<?php
			$result = $categoria->categoriasList(); ?>
			<li><span class="btn btn-dark lg btn todas">Todas</span></li>
			<?php
			while ($item = $result->fetch_assoc()) : ?>
				<li><span class="btn btn-dark lg categorias btn" style="margin-left: 5px; width: max-content;" id='<?php echo $item['id'] ?>'><?php echo $item['nome']; ?></span></li>
			<?php endwhile; ?>
		</ul>
	</div>
</div>
	    
<form action="#" class="box-search" id="form_pesquisar" name="pesquisar" role="search">
    <input class="form-control" type="search" placeholder="Pesquise por Camarão, Feijoada, Fitness..." aria-label="Pesquisar" id="pesquisar" name="q" autocomplete="off" z-index="100">
    <button type="submit" id="search" name="pesquisar" value="Pesquisar" class="btn btn-dark btn-sm" >
		<svg xmlns="http://www.w3.org/2000/svg" width="20" height="16" fill="currentColor" class="bi bi-search" viewBox="0 0 16 16">
			<path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z" />
		</svg>
	</button>
</form>

<!-- Modal -->
 <div class="modal" tabindex="-1" role="dialog" id="ModalAddProduto">
   <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
        <div class="modal-header">
        <h5 class="modal-title center_title"><b><span id="nome_produto"></span></b></h5>
          <span type="button" class="close" id="close_modal_produto" onclick="$( this ).tooltip('hide');" onmouseover="$( this ).tooltip('show')" onclick="$( this ).tooltip('hide');" data-bs-dismiss="modal" data-toggle="tooltip" data-placement="top" data-bs-original-title="Fechar">
              <img src="./images/close.png" width="35px" />
          </span>
        </div>
        
        <div class="foto"></div>
        <div class="descricao"></div>
        
        <div class="adicionais_valor"></div>
        <div class="buttons_add"></div>
        
        <div class="adicionais_burger"></div>
        <div class="molho_burger"></div>
        <div class="adicionais_burger_pagos"></div>
        
        <div class="alert alert-danger alert-dismissible center" style="display: none" id="error_produto_modal_copo"></div>
        <div class="alert alert-success alert-dismissible center" style="display: none" id="success_produto_modal_copo"></div>
          
        <div class="modal-footer center_btn_produto">
            <input type="button" id="btn_add_produto" class="btn btn-danger" value="Enviar">
        </div>
    </div>
  </div>
 </div>
 
<!-- Modal -->
  <main inert>
  </main>
 <div class="modal" tabindex="-1" role="dialog" id="ModalAddAdicionais">
   <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
        <div class="modal-header">
        <h5 class="modal-title center_title"><b><span id="nome_produto_acai"></span></b></h5>
          <span type="button" class="close" id="close_modal_produto" onclick="$( this ).tooltip('hide');" onmouseover="$( this ).tooltip('show')" onclick="$( this ).tooltip('hide');" data-bs-dismiss="modal" data-toggle="tooltip" data-placement="top" data-bs-original-title="Fechar">
              <img src="./images/close.png" width="35px" />
          </span>
        </div>
        
        <div class="tipos"></div>
        <div class="tipos_shake"></div>
        <div class="tipos_cobertura"></div>
        <div class="monte_shake"></div>
        <div class="monte_seu_copo"></div>
        <div class="monte_batido"></div>
        <div class="monte_barca"></div>
        
        <div class="foto"></div>
        <div class="descricao"></div>
        
        <div class="adicionais_valor"></div>
        <div class="buttons_add"></div>
        
        <div class="adicionais"></div>
        <div class="adicionais_copo"></div>
        <div class="adicionais_batido"></div>
        <div class="adicionais_barca"></div>
        <div class="adicionais_pagos"></div>
        
        <div class="alert alert-danger alert-dismissible center" style="display: none" id="error_produto_modal_copo"></div>
        <div class="alert alert-success alert-dismissible center" style="display: none" id="success_produto_modal_copo"></div>
          
        <div class="modal-footer center_btn_produto">
            <input type="button" id="btn_add_produto" class="btn btn-danger" value="Enviar">
        </div>
    </div>
  </div>
 </div>

    

<!-- conteúdo -->
<div class="content">
	<div class="container-fluid">
	    
		<div class='row'>
			<?php include __DIR__ . '/top_menu.php'; ?>
		</div>

        <div class="div-flex"><center><img src="./images/loader.gif" class="loader" alt="loader" width="50px" /></center></div>
        
        <div class="html_lanches div-flex"></div>
        
	</div>
	
</div>
	
<script>
    var availableClientes = [
        <?php echo $availableClientes; ?>
    ];
    
    window.onload = function() {
        //atualiza carrinho
        $.ajax({
    		url: "save.php",
    		type: "POST",
    		data: {
    		    type: 9
    		},
    		cache: false,
    		success: function(dataResult){
                const obj = JSON.parse(dataResult)
                obj.count = obj.count++
                $(".cart-nav .item-count").text(obj.count)
    		}
    	})
    	
    	$('.todas').click()

      };
</script>
    
<?php include __DIR__ . '/inc/footer.php'; ?>
<script src="/js/script.js"></script>
</html>

