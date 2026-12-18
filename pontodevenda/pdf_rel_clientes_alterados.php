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

$sql_pdf0 = mysqli_query($con, "SELECT * FROM cliente_alterado ORDER BY id DESC");
$sql_pdf_num_rows = mysqli_num_rows($sql_pdf0);

$html = '
 <fieldset>
    <img src="./images/logo_brabopv.png" class="img-fluid" alt="Marca Casa da Ração" width="210px">
    <h4>RELATÓRIO CLIENTES ALTERADOS - '.$sql_pdf_num_rows.' registro'; if($sql_pdf_num_rows > 1) { $html .= 's'; } $html .= '</h4>
	<table border="1" width="100%">
		<tr>
			<th>#ID</th>
			<th>NOME</th>
			<th>NOME ANTIGO</th>
			<th>TELEFONE</th>
			<th>TELEFONE ANTIGO</th>
			<th>CPF</th>
			<th>CPF ANTIGO</th>
			<th>RESP</th>
			<th>DATA ALTERAÇÃO</th>
			<th>ALTERADO POR</th>
		</tr>';

    for($i=0; $i < $sql_pdf_num_rows; $i++) {
        $sql_pdf = mysqli_fetch_array($sql_pdf0);

        $id = $sql_pdf["id"];
        $nome = $sql_pdf["nome"];
        $nome_antigo = $sql_pdf["nome_antigo"];
        $telefone = $sql_pdf["telefone"];
        $telefone_antigo = $sql_pdf["telefone_antigo"];
        $cpf = $sql_pdf["cpf"];
        $cpf_antigo = $sql_pdf["cpf_antigo"];
        $resp = $sql_pdf["resp"];
        $data_alteracao_bd = $sql_pdf["data_alteracao"];
        $alterado_por = $sql_pdf["alterado_por"];

        $data_alteracao = substr($data_alteracao_bd,8,2) . '/' . substr($data_alteracao_bd,5,2) . '/' . substr($data_alteracao_bd,2,2) . substr($data_alteracao_bd,10);

        $html .= '		
    		<tr>
    			<td>'.$id.'</td>
    			<td>'.$nome.'</td>
    			<td>'.$nome_antigo.'</td>
    			<td>'.$telefone.'</td>
    			<td>'.$telefone_antigo.'</td>
    			<td>'.$cpf.'</td>
    			<td>'.$cpf_antigo.'</td>
    			<td>'.$resp.'</td>
    			<td>'.$data_alteracao.'</td>
    			<td>'.$alterado_por.'</td>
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
 
 $mpdf->Output("Rel_Clientes_Alterados" . "_" . date('d-m-Y') . '.pdf', 'D');
 
 unlink("error_log");
 
 ob_end_clean();
 ob_end_flush();

 exit;
 ?>