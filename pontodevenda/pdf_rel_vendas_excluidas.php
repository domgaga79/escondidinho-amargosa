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

$sql_pdf0 = mysqli_query($con, "SELECT * FROM venda_excluida ORDER BY id DESC");
$sql_pdf_num_rows = mysqli_num_rows($sql_pdf0);

$html = '
 <fieldset>
    <img src="./images/logo_brabopv.png" class="img-fluid" alt="Marca Casa da Ração" width="210px">
    <h4>RELATÓRIO DE VENDAS EXCLUÍDAS - '.$sql_pdf_num_rows.' registro'; if($sql_pdf_num_rows > 1) { $html .= 's'; } $html .= '</h4>
	<table border="1" width="100%">
		<tr>
			<th>#ID</th>
			<th>#ID VENDA</th>
			<th>DATA</th>
			<th>FIADO EM</th>
			<th>CLIENTE</th>
			<th>QTE</th>
			<th>PROD</th>
			<th>VLR COMP</th>
			<th>VLR VEND</th>
			<th>DESC</th>
			<th>TOTAL</th>
			<th>RESP</th>
			<th>EXCLUSÃO</th>
			<th>EXCLUÍDO POR</th>
		</tr>';

    for($i=0; $i < $sql_pdf_num_rows; $i++) {
        $sql_pdf = mysqli_fetch_array($sql_pdf0);

        $id = $sql_pdf["id"];
        $id_venda = $sql_pdf["id_venda"];
        $id_cliente = $sql_pdf["id_cliente"];
        $qte = $sql_pdf["qte"];
        $data_venda_bd = $sql_pdf["data_venda"];
        $fiado_em_bd = $sql_pdf["fiado_em"];
        $id_produto = $sql_pdf["id_produto"];
        $valor_compra = $sql_pdf["valor_compra"];
        $valor_venda = $sql_pdf["valor_venda"];
        $desconto = $sql_pdf["desconto"];
        $total = $qte*$valor_venda-$desconto;
        $lucro = $sql_pdf["lucro"];
        
        $resp = $sql_pdf["resp"];
        $data_excluido_bd = $sql_pdf["data_excluido"];
        $excluido_por = $sql_pdf["excluido_por"];

        $desconto_total += $desconto;
        $valor_total += $total;
        $lucro_total += $lucro;
        $qte_total += $qte;
        
        $sql_nome_cliente0 = mysqli_query($con, "SELECT nome FROM `cliente` WHERE id = '$id_cliente'");
        $sql_nome_cliente = mysqli_fetch_array($sql_nome_cliente0);
        $nome_cliente = $sql_nome_cliente["nome"];
        
        $sql_desc_produto0 = mysqli_query($con, "SELECT descricao FROM `produto` WHERE id = '$id_produto'");
        $sql_desc_produto = mysqli_fetch_array($sql_desc_produto0);
        $desc_produto = $sql_desc_produto["descricao"];
        
        if (!$desc_produto) {
            $sql_desc_produto0 = mysqli_query($con, "SELECT descricao FROM `produto_excluido` WHERE id_produto = '$id_produto'");
            $sql_desc_produto = mysqli_fetch_array($sql_desc_produto0);
            $desc_produto = $sql_desc_produto["descricao"];
        }
        
        $data_excluido = substr($data_excluido_bd,8,2) . '/' . substr($data_excluido_bd,5,2) . '/' . substr($data_excluido_bd,2,2) . substr($data_excluido_bd,10);
        
        $data_venda = substr($data_venda_bd,8,2) . '/' . substr($data_venda_bd,5,2) . '/' . substr($data_venda_bd,2,2) . substr($data_venda_bd,10);
        
        if ($fiado_em_bd) {
            $fiado_em = substr($fiado_em_bd,8,2) . '/' . substr($fiado_em_bd,5,2) . '/' . substr($fiado_em_bd,2,2) . substr($fiado_em_bd,10);
        }
        
        $html .= '		
    		<tr>
    			<td>'.$id.'</td>
    			<td>'.$id_venda.'</td>
    			<td>'.$data_venda.'</td>
    			<td>'.$fiado_em.'</td>
    			<td>'.$nome_cliente.'</td>
    			<td>'.$qte.'</td>
    			<td>'.$desc_produto.'</td>
    			<td>'.number_format($valor_compra, 2, ',', '').'</td>
    			<td>'.number_format($valor_venda, 2, ',', '').'</td>
    			<td>'.number_format($desconto, 2, ',', '').'</td>
    			<td>'.number_format($total, 2, ',', '').'</td>
    			
    			<td>'.$resp.'</td>
    			<td>'.$data_excluido.'</td>
    			<td>'.$excluido_por.'</td>
    		</tr>';
    		
    		$fiado_em='';
    }
    
    
           $html .= '		
    		<tr>
    			<td><b>TOTAL</b></td>
    			<td><b>-</b></td>
    			<td><b>-</b></td>
    			<td><b>-</b></td>
    			<td><b>-</b></td>
    			<td><b>'.$qte_total.'</b></td>
    			<td><b>-</b></td>
    			<td><b>-</b></td>
    			<td><b>-</b></td>
    			<td><b>'.number_format($desconto_total, 2, ',', '').'</b></td>
    			<td><b>'.number_format($valor_total, 2, ',', '').'</b></td>
    			<td><b>-</b></td>
    			<td><b>-</b></td>
    			<td><b>-</b></td>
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
 
 $mpdf->Output("Rel_Vendas_Excluidas" . "_" . date('d-m-Y') . '.pdf', 'D');
 
 unlink("error_log");
 
 ob_end_clean();
 ob_end_flush();

 exit;
 ?>