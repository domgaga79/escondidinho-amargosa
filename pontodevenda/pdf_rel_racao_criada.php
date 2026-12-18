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

$sql_pdf0 = mysqli_query($con, "SELECT * FROM `racao_criada` r ORDER BY r.id DESC");
$sql_pdf_num_rows = mysqli_num_rows($sql_pdf0);

$html = '
 <fieldset>
    <img src="./images/logo_brabopv.png" class="img-fluid" alt="Marca Casa da Ração" width="210px">
    <h4>RELATÓRIO DE RAÇÕES CRIADAS - '.$sql_pdf_num_rows.' registro'; if($sql_pdf_num_rows > 1) { $html .= 's'; } $html .= '</h4>
	<table border="1" width="100%">
		<tr>
    		<th>#ID</th>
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
		</tr>';

    for($i=0; $i < $sql_pdf_num_rows; $i++) {
        $sql_pdf = mysqli_fetch_array($sql_pdf0);

        $id = $sql_pdf["id"];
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
    		</tr>';
    }
    
    $html .= '		
    		<tr>
    		    <th>TOTAL</th>
    			<th>'.$qte_total.'</th>
    			<th>-</th>
    			
    			<th>'.number_format($milho_total,3,",","").'</th>
    			<th>'.number_format($soja_total,3,",","").'</th>
    			<th>'.number_format($trigo_total,3,",","").'</th>
    			<th>'.number_format($calcario_total,3,",","").'</th>
    			<th>'.number_format($oleo_total,3,",","").'</th>
    			<th>'.number_format($acucar_total,3,",","").'</th>
    			<th>'.number_format($nucleo_total,3,",","").'</th>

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
 
 $mpdf->Output("Rel_Racoes_Criadas" . "_" . date('d-m-Y') . '.pdf', 'D');
 
 unlink("error_log");
 
 ob_end_clean();
 ob_end_flush();

 exit;
 ?>