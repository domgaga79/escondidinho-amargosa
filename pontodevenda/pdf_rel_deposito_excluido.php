<?php

ob_start();
date_default_timezone_set('America/Bahia');
header('Content-Type: text/html; charset=utf-8');

require('conexao.php');

session_cache_expire(30);
require_once __DIR__ . '/inc/session.php';

if(isset($_SESSION['usuario_brabopv']) && $_SESSION['usuario_brabopv']!='' && $_SESSION['site_brabopv']=='brabopv') {

}else{
   header('location:login.php');
   die();
}

include("../../public_html/gera_pdf/mpdf60/mpdf.php");

$sql_pdf0 = mysqli_query($con, "SELECT d.data_carregamento, d.id, d.id_deposito, d.id_produto, d.qte AS qte, d.resp AS resp, d.excluido_por AS excluido_por, d.data_excluido AS data_excluido, d.carga_qte AS carga_qte, p.descricao AS descricao, p.valor_compra AS valor_compra, p.valor_venda AS valor_venda, d.data_excluido AS ultimo_carregamento FROM `deposito_excluido` d, produto p WHERE d.id_produto = p.id ORDER BY d.id DESC");
$sql_pdf_num_rows = mysqli_num_rows($sql_pdf0);

if (!$sql_pdf_num_rows) {
    $sql_pdf0 = mysqli_query($con, "SELECT d.data_carregamento, d.id, d.id_deposito, d.id_produto, d.qte AS qte, d.resp AS resp, d.data_excluido AS data_excluido, d.carga_qte AS carga_qte, d.excluido_por AS excluido_por, p.descricao AS descricao, p.valor_compra AS valor_compra, p.valor_venda AS valor_venda, d.data_carregamento AS ultimo_carregamento FROM `deposito_excluido` d, `produto_excluido` p WHERE d.id_produto = p.id_produto ORDER BY d.id DESC");
    $sql_pdf_num_rows = mysqli_num_rows($sql_pdf0);
}
        

$html = '
 <fieldset>
    <img src="./images/logo_brabopv.png" class="img-fluid" alt="Marca Casa da Ração" width="210px">
    <h4>RELATÓRIO DE DEPÓSITO EXCLUÍDO - '.$sql_pdf_num_rows.' registro'; if($sql_pdf_num_rows > 1) { $html .= 's'; } $html .= '</h4>
	<table border="1" width="100%">
		<tr>
			<th>#ID</th>
			<th>#ID PRODUTO</th>
			<th>PRODUTO</th>
			<th>QTE</th>
			<th>VLR COMPRA</th>
			<th>VLR VENDA</th>
			<th>DATA CARREG.</th>
			<th>RESP</th>
			<th>EXCLUSÃO</th>
			<th>EXCLUÍDO POR</th>
		</tr>';

    for($i=0; $i < $sql_pdf_num_rows; $i++) {
        $sql_pdf = mysqli_fetch_array($sql_pdf0);

        $id = $sql_pdf["id"];
        $id_deposito = $sql_pdf["id_deposito"];
        
        $sql_produto0 = mysqli_query($con, "SELECT * FROM produto WHERE id = '$id_produto'");
        $sql_produto = mysqli_fetch_array($sql_produto0);
        $produto = $sql_pdf["descricao"];
        $valor_compra = $sql_pdf["valor_compra"];
        $valor_venda = $sql_pdf["valor_venda"];

        $qte = $sql_pdf["qte"];
        $carga_qte = $sql_pdf["carga_qte"];
        
        $resp = $sql_pdf["resp"];
        
        $data_carregamento_bd = $sql_pdf["data_carregamento"];
        $data_carregamento = substr($data_carregamento_bd,8,2) . '/' . substr($data_carregamento_bd,5,2) . '/' . substr($data_carregamento_bd,2,2) . substr($data_carregamento_bd,10);
        
        $data_excluido_bd = $sql_pdf["data_excluido"];
        $data_excluido = substr($data_excluido_bd,8,2) . '/' . substr($data_excluido_bd,5,2) . '/' . substr($data_excluido_bd,2,2) . substr($data_excluido_bd,10);
        $excluido_por = $sql_pdf["excluido_por"];
		
		$qte_total += $qte;
		$carga_qte_total += $carga_qte;
		        
        $html .= '		
    		<tr>
    			<td>'.$id.'</td>
    			<td>'.$id_deposito.'</td>
    			<td>'.$produto.'</td>
    			<td>'.$qte.'<br>('.$carga_qte.')'.'</td>
    			<td>'.number_format($valor_compra, 2, ',' , '').'</td>
    			<td>'.number_format($valor_venda, 2, ',' , '').'</td>
    			<td>'.$data_carregamento.'</td>
    			<td>'.$resp.'</td>
    			<td>'.$data_excluido.'</td>
    			<td>'.$excluido_por.'</td>
    		</tr>';
    		
    		$resp ='';
    }
    
    
    $html .= '		
    		<tr>
    			<th>TOTAL</th>
    			<th>-</th>
    			<th>-</th>
    			<th>'.$qte_total.'<br>('.$carga_qte_total.')'.'</th>
    			<th>-</th>
    			<th>-</th>
    			<th>-</th>
    			<th>-</th>
    			<th>-</th>
    			<th>-</th>
    		</tr>';
    

$html .= '
    </table><div class="right">'.
    date("d/m/Y H:i:s")
    .'</div></fieldset>';
 
 $mpdf=new mPDF(); 
 $mpdf->SetDisplayMode('fullpage');
     
 $css = file_get_contents("pdf.css");
 $mpdf->WriteHTML($css,1);
 $mpdf->WriteHTML($html);
 
 ob_end_clean();
 ob_end_flush();
 
 $mpdf->Output("Rel_Deposito_Excluido" . "_" . date('d-m-Y') . '.pdf', 'D');
 
 unlink("error_log");
 
 ob_end_clean();
 ob_end_flush();

 exit;
 ?>