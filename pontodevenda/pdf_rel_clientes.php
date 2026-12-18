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

include("../../../public_html/gera_pdf/mpdf60/mpdf.php");

$sql_pdf0 = mysqli_query($con, "SELECT * FROM cliente ORDER BY nome ASC");
$sql_pdf_num_rows = mysqli_num_rows($sql_pdf0);


$html = '
 <fieldset>
    <img src="./images/logo_brabopv.png" class="img-fluid" alt="Marca Casa da Ração" width="210px">
    <h4>RELATÓRIO CLIENTES - '.$sql_pdf_num_rows.' registro'; if($sql_pdf_num_rows > 1) { $html .= 's'; } $html .= '</h4>
	<table border="1" width="100%">
		<tr>
			<th>#ID</th>
			<th>NOME</th>
			<th>CPF</th>
			<th>TELEFONE</th>
			<th>VENDA</th>
			<th>FIADO</th>
			<th>CLIENTE DESDE</th>
			<th>RESP</th>
		</tr>';

    for($i=0; $i < $sql_pdf_num_rows; $i++) {
        $sql_pdf = mysqli_fetch_array($sql_pdf0);

        $id = $sql_pdf["id"];
        $nome = $sql_pdf["nome"];
        $telefone = $sql_pdf["telefone"];
        $cpf = $sql_pdf["cpf"];
        
        
        $sql_vendas0 = mysqli_query($con, "SELECT COUNT(v.id_venda) as qte_venda FROM venda v WHERE v.id_cliente='$id'");
        $sql_vendas = mysqli_fetch_array($sql_vendas0);
        $qte_venda = $sql_vendas["qte_venda"];
        
        $sql_fiado0 = mysqli_query($con, "SELECT COUNT(f.id_venda_fiado) as qte_fiado FROM venda_fiado f WHERE f.id_cliente='$id'");
        $sql_fiado = mysqli_fetch_array($sql_fiado0);
        $qte_fiado = $sql_fiado["qte_fiado"];

        $data_cliente_bd = $sql_pdf["cliente_desde"];
        $data_cliente = substr($data_cliente_bd,8,2) . '/' . substr($data_cliente_bd,5,2) . '/' . substr($data_cliente_bd,2,2) . substr($data_cliente_bd,10);
        
        $resp = $sql_pdf["resp"];
        
        $html .= '		
    		<tr>
    			<td>'.$id.'</td>
    			<td>'.$nome.'</td>
    			<td>'.$cpf.'</td>
    			<td>'.$telefone.'</td>
    			<td>'; 
    			
    			if($qte_venda) { $html .= $qte_venda; }
    			
    			$html .= '</td>
    			<td>';
    			
    			if($qte_fiado) { $html .= $qte_fiado; }
    			
    			$html .= '</td>
    			<td>'.$data_cliente.'</td>
                <td>'.$resp.'</td>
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
 
 $mpdf->Output("Rel_Clientes" . "_" . date('d-m-Y') . '.pdf', 'D');
 
 unlink("error_log");
 
 ob_end_clean();
 ob_end_flush();

 exit;
 ?>