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

$sql_pdf0 = mysqli_query($con, "SELECT d.id, d.id_produto, d.qte AS qte, d.resp AS resp, d.data_carregamento AS data_carregamento, d.carga_qte AS carga_qte, p.descricao AS descricao, p.valor_compra AS valor_compra, p.valor_venda AS valor_venda, d.data_carregamento AS ultimo_carregamento FROM `deposito` d, produto p WHERE d.id_produto = p.id ORDER BY d.id DESC");
$sql_pdf_num_rows = mysqli_num_rows($sql_pdf0);

$html = '
 <fieldset>
    <img src="./images/logo_brabopv.png" class="img-fluid" alt="Marca Casa da Ração" width="210px">
    <h4>RELATÓRIO DE DEPÓSITO - '.$sql_pdf_num_rows.' registro'; if($sql_pdf_num_rows > 1) { $html .= 's'; } $html .= '</h4>
	<table border="1" width="100%">
		<tr>
			<th>#ID</th>
			<th>PRODUTO</th>
			<th>QTE</th>
			<th>VLR COMPRA</th>
			<th>VLR VENDA</th>
			<th>DATA CARREG.</th>
			<th>RESP</th>
		</tr>';

    for($i=0; $i < $sql_pdf_num_rows; $i++) {
        $sql_pdf = mysqli_fetch_array($sql_pdf0);

        $id = $sql_pdf["id"];
        $id_produto = $sql_pdf["id_produto"];
        
        $sql_produto0 = mysqli_query($con, "SELECT * FROM produto WHERE id = '$id_produto'");
        $sql_produto = mysqli_fetch_array($sql_produto0);
        $produto = $sql_produto["descricao"];
        $valor_compra = $sql_produto["valor_compra"];
        $valor_venda = $sql_produto["valor_venda"];

        $qte = $sql_pdf["qte"];
        $carga_qte = $sql_pdf["carga_qte"];

        $data_carregamento_bd = $sql_pdf["data_carregamento"];
        $data_carregamento = substr($data_carregamento_bd,8,2) . '/' . substr($data_carregamento_bd,5,2) . '/' . substr($data_carregamento_bd,2,2) . substr($data_carregamento_bd,10);
        $resp = $sql_pdf["resp"];
		
		$qte_total += $qte;
		$carga_qte_total += $carga_qte;
		        
        $html .= '		
    		<tr>
    			<td>'.$id.'</td>
    			<td>'.$produto.'</td>
    			<td>'.$qte.'<br>('.$carga_qte.')'.'</td>
    			<td>'.number_format($valor_compra, 2, ',' , '').'</td>
    			<td>'.number_format($valor_venda, 2, ',' , '').'</td>
    			<td>'.$data_carregamento.'</td>
    			<td>'.$resp.'</td>
    		</tr>';
    }
    
        $html .= '		
		<tr>
			<th>TOTAL</th>
			<th>-</th>
			<th>'.$qte_total.'<br>('.$carga_qte_total.')'.'</th>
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
 
 $mpdf->Output("Rel_Deposito" . "_" . date('d-m-Y') . '.pdf', 'D');
 
 unlink("error_log");
 
 ob_end_clean();
 ob_end_flush();

 exit;
 ?>