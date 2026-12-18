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

$sql_pdf0 = mysqli_query($con, "SELECT * FROM `produto_excluido` p ORDER BY p.id DESC");
$sql_pdf_num_rows = mysqli_num_rows($sql_pdf0);

$html = '
 <fieldset>
    <img src="./images/logo_brabopv.png" class="img-fluid" alt="Marca Casa da Ração" width="210px">
    <h4>RELATÓRIO DE PRODUTOS EXCLUÍDOS - '.$sql_pdf_num_rows.' registro'; if($sql_pdf_num_rows > 1) { $html .= 's'; } $html .= '</h4>
	<table border="1" width="100%">
		<tr>
    		<th>#ID</th>
    		<th>#ID PRODUTO</th>
    		<th>DESCRIÇÃO</th>
    		<th>VLR COMP</th>
    		<th>VLR VEND</th>
    		<th>DTA INSERIDO</th>
    		<th>RESP</th>
    		<th>EXCLUSÃO</th>
    		<th>EXCLUÍDO POR</th>
		</tr>';

    for($i=0; $i < $sql_pdf_num_rows; $i++) {
        $sql_pdf = mysqli_fetch_array($sql_pdf0);

        $id = $sql_pdf["id"];
        $id_produto = $sql_pdf["id_produto"];
        $qte = $sql_pdf["descricao"];

        $valor_compra = $sql_pdf["valor_compra"];
        $valor_venda = $sql_pdf["valor_venda"];
        
        $data_inserido_bd = $sql_pdf["data_criado"];
        $data_inserido = substr($data_inserido_bd,8,2) . '/' . substr($data_inserido_bd,5,2) . '/' . substr($data_inserido_bd,2,2) . substr($data_inserido_bd,10);
        $resp = $sql_pdf["resp"];
        
        $data_excluido_bd = $sql_pdf["data_excluido"];
        $data_excluido = substr($data_excluido_bd,8,2) . '/' . substr($data_excluido_bd,5,2) . '/' . substr($data_excluido_bd,2,2) . substr($data_excluido_bd,10);
        $excluido_por = $sql_pdf["excluido_por"];
		        
        $html .= '		
    		<tr>
    			<td>'.$id.'</td>
    			<td>'.$id_produto.'</td>
    			<td>'.$qte.'</td>
			    <td>'.number_format($valor_compra,2,",","").'</td>
    			<td>'.number_format($valor_venda,2,",","").'</td>
    			<td>'.$data_inserido.'</td>
    			<td>'.$resp.'</td>
    			<td>'.$data_excluido.'</td>
    			<td>'.$excluido_por.'</td>
    		</tr>';
    }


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
 
 $mpdf->Output("Rel_Produtos_Excluidos" . "_" . date('d-m-Y') . '.pdf', 'D');
 
 unlink("error_log");
 
 ob_end_clean();
 ob_end_flush();

 exit;
 ?>