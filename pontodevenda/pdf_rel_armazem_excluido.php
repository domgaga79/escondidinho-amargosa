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

$sql_pdf0 = mysqli_query($con, "SELECT * FROM `armazem_excluido` a ORDER BY a.id DESC");
$sql_pdf_num_rows = mysqli_num_rows($sql_pdf0);

$html = '
 <fieldset>
    <img src="./images/logo_brabopv.png" class="img-fluid" alt="Marca Casa da Ração" width="210px">
    <h4>RELATÓRIO DE ARMAZÉM EXCLUÍDO - '.$sql_pdf_num_rows.' registro'; if($sql_pdf_num_rows > 1) { $html .= 's'; } $html .= '</h4>
	<table border="1" width="100%">
		<tr>
			<th>#ID</th>
			<th>#ID ARMAZÉM</th>
			<th>FORNEC</th>
			<th>MILHO</th>
			<th>SOJA</th>
			<th>TRIGO</th>
			<th>CALCÁRIO</th>
			<th>OLÉO</th>
			<th>AÇÚCAR</th>
			<th>NÚCLEO</th>
			<th>DATA CARREG.</th>
			<th>RESP</th>
			<th>EXCLUSÃO</th>
			<th>EXCLUÍDO POR</th>
		</tr>';

    for($i=0; $i < $sql_pdf_num_rows; $i++) {
        $sql_pdf = mysqli_fetch_array($sql_pdf0);

        $id = $sql_pdf["id"];
        $id_armazem = $sql_pdf["id_armazem"];
        $fornecedor = $sql_pdf["fornecedor"];
        $milho = $sql_pdf["milho"];
        $soja = $sql_pdf["soja"];
        $trigo = $sql_pdf["trigo"];
        $calcario = $sql_pdf["calcario"];
        $oleo = $sql_pdf["oleo"];
        $acucar = $sql_pdf["acucar"];
        $nucleo = $sql_pdf["nucleo"];
        
        $carga_milho = $sql_pdf["carga_milho"];
        $carga_soja = $sql_pdf["carga_soja"];
        $carga_trigo = $sql_pdf["carga_trigo"];
        $carga_calcario = $sql_pdf["carga_calcario"];
        $carga_oleo = $sql_pdf["carga_oleo"];
        $carga_acucar = $sql_pdf["carga_acucar"];
        $carga_nucleo = $sql_pdf["carga_nucleo"];
        
        $data_carregamento_bd = $sql_pdf["data_carregamento"];
        $data_carregamento = substr($data_carregamento_bd,8,2) . '/' . substr($data_carregamento_bd,5,2) . '/' . substr($data_carregamento_bd,2,2) . substr($data_carregamento_bd,10);
        
        $data_excluido_bd = $sql_pdf["data_excluido"];
        $data_excluido = substr($data_excluido_bd,8,2) . '/' . substr($data_excluido_bd,5,2) . '/' . substr($data_excluido_bd,2,2) . substr($data_excluido_bd,10);
        
        $resp = $sql_pdf["resp"];
        $excluido_por = $sql_pdf["excluido_por"];
        
        $milho_total += $milho;
		$soja_total += $soja;
		$trigo_total += $trigo;
		$calcario_total += $calcario;
		$oleo_total += $oleo;
		$acucar_total += $acucar;
		$nucleo_total += $nucleo;
		
		$carga_milho_total += $carga_milho;
		$carga_soja_total += $carga_soja;
		$carga_trigo_total += $carga_trigo;
		$carga_calcario_total += $carga_calcario;
		$carga_oleo_total += $carga_oleo;
		$carga_acucar_total += $carga_acucar;
		$carga_nucleo_total += $carga_nucleo;
        
        $html .= '		
    		<tr>
    			<td>'.$id.'</td>
    			<td>'.$id_armazem.'</td>
    			<td>'.$fornecedor.'</td>
    			<td>'; if (!$milho) { $html .= "-"; } else { $html .= number_format($milho, 3, ',', ''); }  if($carga_milho) {$html .='<br>(' . number_format($carga_milho, 3, ',', '') . ')';} $html .= '</td>
    			<td>'; if (!$soja) { $html .= "-"; } else { $html .= number_format($soja, 3, ',', ''); } if($carga_soja) {$html .='<br>(' . number_format($carga_soja, 3, ',', '') . ')';} $html .= '</td>
    			<td>'; if (!$trigo) { $html .= "-"; } else { $html .= number_format($trigo, 3, ',', ''); } if($carga_trigo) {$html .='<br>(' . number_format($carga_trigo, 3, ',', '') . ')';} $html .= '</td>
    			<td>'; if (!$calcario) { $html .= "-"; } else { $html .= number_format($calcario, 3, ',', ''); } if($carga_calcario) {$html .='<br>(' . number_format($carga_calcario, 3, ',', '') . ')';} $html .= '</td>
    			<td>'; if (!$oleo) { $html .= "-"; } else { $html .= number_format($oleo, 3, ',', ''); } if($carga_oleo) {$html .='<br>(' . number_format($carga_oleo, 3, ',', '') . ')';} $html .= '</td>
    			<td>'; if (!$acucar) { $html .= "-"; } else { $html .= number_format($acucar, 3, ',', ''); } if($carga_acucar) {$html .='<br>(' . number_format($carga_acucar, 3, ',', '') . ')';} $html .= '</td>
    			<td>'; if (!$nucleo) { $html .= "-"; } else { $html .= number_format($nucleo, 3, ',', ''); } if($carga_nucleo) {$html .='<br>(' . number_format($carga_nucleo, 3, ',', '') . ')';} $html .= '</td>
    			<td>'.$data_carregamento.'</td>
    			<td>'.$resp.'</td>
    			<td>'.$data_excluido.'</td>
    			<td>'.$excluido_por.'</td>
    		</tr>';
    }
    
    
$html .= '
    	<tr>
			<th>TOTAL</th>
			<th>-</th>
			<th>-</th>
			<th>'; if (!$milho_total) { $html .= "-"; } else { $html .= number_format($milho_total, 3, ',', ''); }  if($carga_milho_total) {$html .='<br>(' . number_format($carga_milho_total, 3, ',', '') . ')';} $html .= '</th>
			<th>'; if (!$soja_total) { $html .= "-"; } else { $html .= number_format($soja_total, 3, ',', ''); }  if($carga_soja_total) {$html .='<br>(' . number_format($carga_soja_total, 3, ',', '') . ')';} $html .= '</th>
			<th>'; if (!$trigo_total) { $html .= "-"; } else { $html .= number_format($trigo_total, 3, ',', ''); }  if($carga_trigo_total) {$html .='<br>(' . number_format($carga_trigo_total, 3, ',', '') . ')';} $html .= '</th>
			<th>'; if (!$calcario_total) { $html .= "-"; } else { $html .= number_format($calcario_total, 3, ',', ''); }  if($carga_calcario_total) {$html .='<br>(' . number_format($carga_calcario_total, 3, ',', '') . ')';} $html .= '</th>
			<th>'; if (!$oleo_total) { $html .= "-"; } else { $html .= number_format($oleo_total, 3, ',', ''); }  if($carga_oleo_total) {$html .='<br>(' . number_format($carga_oleo_total, 3, ',', '') . ')';} $html .= '</th>
			<th>'; if (!$acucar_total) { $html .= "-"; } else { $html .= number_format($acucar_total, 3, ',', ''); }  if($carga_acucar_total) {$html .='<br>(' . number_format($carga_acucar_total, 3, ',', '') . ')';} $html .= '</th>
			<th>'; if (!$nucleo_total) { $html .= "-"; } else { $html .= number_format($nucleo_total, 3, ',', ''); }  if($carga_nucleo_total) {$html .='<br>(' . number_format($carga_nucleo_total, 3, ',', '') . ')';} $html .= '</th>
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
 
 $mpdf->Output("Rel_Armazem Excluído" . "_" . date('d-m-Y') . '.pdf', 'D');
 
 unlink("error_log");
 
 ob_end_clean();
 ob_end_flush();

 exit;
 ?>