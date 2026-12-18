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

$sql_pdf0 = mysqli_query($con, "SELECT * FROM `racao_excluida` r ORDER BY r.data_excluido DESC");
$sql_pdf_num_rows = mysqli_num_rows($sql_pdf0);

$html = '
 <fieldset>
    <img src="./images/logo_brabopv.png" class="img-fluid" alt="Marca Casa da Ração" width="210px">
    <h4>RELATÓRIO DE RAÇÕES EXCLUÍDAS - '.$sql_pdf_num_rows.' registro'; if($sql_pdf_num_rows > 1) { $html .= 's'; } $html .= '</h4>
	<table border="1" width="100%">
		<tr>
		    <th>#ID</th>
		    <th>#ID RAÇÃO</th>
    		<th>QTE</th>
    		<th>TIPO</th>
    		<th>MILHO</th>
    		<th>SOJA</th>
    		<th>TRIGO</th>
    		<th>CALCÁRIO</th>
    		<th>ÓLEO</th>
    		<th>AÇÚCAR</th>
    		<th>NÚCLEO</th>
    		
    		<th>DATA CRIADA</th>
    		<th>RESP</th>
    		
    		<th>EXCLUSÃO</th>
    		<th>EXCLUIDO POR</th>
		</tr>';

    for($i=0; $i < $sql_pdf_num_rows; $i++) {
        $sql_pdf = mysqli_fetch_array($sql_pdf0);

        $id = $sql_pdf["id"];
        $id_racao = $sql_pdf["id_racao"];
        $qte = $sql_pdf["qte"];

        $tipo = $sql_pdf["tipo"];
        $milho = $sql_pdf["milho"];
        $soja = $sql_pdf["soja"];
        $trigo = $sql_pdf["trigo"];
        $calcario = $sql_pdf["calcario"];
        $oleo = $sql_pdf["oleo"];
        $acucar = $sql_pdf["acucar"];
        $nucleo = $sql_pdf["nucleo"];
        
        $data_criada_bd = $sql_pdf["data_criada"];
        $data_criada = substr($data_criada_bd,8,2) . '/' . substr($data_criada_bd,5,2) . '/' . substr($data_criada_bd,2,2) . substr($data_criada_bd,10);
        
        
        $resp = $sql_pdf["resp"];
        
        $data_excluido_bd = $sql_pdf["data_excluido"];
        $data_excluido = substr($data_excluido_bd,8,2) . '/' . substr($data_excluido_bd,5,2) . '/' . substr($data_excluido_bd,2,2) . substr($data_excluido_bd,10);
        
        
        $excluido_por = $sql_pdf["excluido_por"];
		
		$qte_total += $qte;
		
		$milho_total += $milho;
		$soja_total += $soja;
		$trigo_total += $trigo;
		$calcario_total += $calcario;
		$oleo_total += $oleo;
		$acucar_total += $acucar;
		$nucleo_total += $nucleo;
		        
        $html .= '		
    		<tr>
    			<td>'.$id.'</td>
    			<td>'.$id_racao.'</td>
    			<td>'.$qte.'</td>
    			<td>'.$tipo.'</td>
    			
    			<td>'; if ($milho == "0.000") { $html .= '-'; } else { $html .= number_format($milho,3,",",""); } $html .='</td>
    			<td>'; if ($soja == "0.000") { $html .= '-'; } else { $html .= number_format($soja,3,",",""); } $html .='</td>
    			<td>'; if ($trigo == "0.000") { $html .= '-'; } else { $html .= number_format($trigo,3,",",""); } $html .='</td>
    			<td>'; if ($calcario == "0.000") { $html .= '-'; } else { $html .= number_format($calcario,3,",",""); } $html .='</td>
    			<td>'; if ($oleo == "0.000") { $html .= '-'; } else { $html .= number_format($oleo,3,",",""); } $html .='</td>
    			<td>'; if ($acucar == "0.000") { $html .= '-'; } else { $html .= number_format($acucar,3,",",""); } $html .='</td>
    			<td>'; if ($nucleo == "0.000") { $html .= '-'; } else { $html .= number_format($nucleo,3,",",""); } $html .='</td>
    			
    			<td>'.$data_criada.'</td>
    			<td>'.$resp.'</td>
    			
    			<td>'.$data_excluido.'</td>
    			<td>'.$excluido_por.'</td>
    		</tr>';
    }
    
    $html .= '		
    		<tr>
    		    <th>TOTAL</th>
    		    <th>-</th>
    			<th>'.$qte_total.'</th>
    			<th>-</th>
    			
    			<th>'; if ($milho_total == "0.000") { $html .= '-'; } else { $html .= number_format($milho_total,3,",",""); } $html .='</th>
    			<th>'; if ($soja_total == "0.000") { $html .= '-'; } else { $html .= number_format($soja_total,3,",",""); } $html .='</th>
    			<th>'; if ($trigo_total == "0.000") { $html .= '-'; } else { $html .= number_format($trigo_total,3,",",""); } $html .='</th>
    			<th>'; if ($calcario_total == "0.000") { $html .= '-'; } else { $html .= number_format($calcario_total,3,",",""); } $html .='</th>
    			<th>'; if ($oleo_total == "0.000") { $html .= '-'; } else { $html .= number_format($oleo_total,3,",",""); } $html .='</th>
    			<th>'; if ($acucar_total == "0.000") { $html .= '-'; } else { $html .= number_format($acucar_total,3,",",""); } $html .='</th>
    			<th>'; if ($nucleo_total == "0.000") { $html .= '-'; } else { $html .= number_format($nucleo_total,3,",",""); } $html .='</th>
    			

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
 
 $mpdf->Output("Rel_Racoes_Excluídas" . "_" . date('d-m-Y') . '.pdf', 'D');
 
 unlink("error_log");
 
 ob_end_clean();
 ob_end_flush();

 exit;
 ?>