<?php
date_default_timezone_set('America/Bahia');
header('Content-Type: text/html; charset=utf-8');

require('conexao.php');
//require('functions.inc.php');

if(isset($_SESSION['usuario_brabopv']) && $_SESSION['usuario_brabopv']!='' && $_SESSION['site_brabopv']=='brabopv') {

}else{
   header('location:login.php');
   die();
}

include("../gera_pdf/mpdf60/mpdf.php");

$tipo_relatorio = $_GET["tipo"];
echo $tipo_relatorio;

//return false;


switch($tipo_relatorio) {
    case "rel_racao_criada":
        $sql_pdf0 = mysqli_query($con, "SELECT * FROM `racao_criada` r ORDER BY r.data_criada DESC");
        break;
    case "rel_lucro":
        $sql_pdf0 = mysqli_query($con, "SELECT * FROM venda ORDER BY id_venda DESC");
        break;
    case "rel_venda":
        $sql_pdf0 = mysqli_query($con, "SELECT * FROM venda ORDER BY id_venda DESC");
        break;
    case "rel_fiado":
        $sql_pdf0 = mysqli_query($con, "SELECT * FROM venda_fiado ORDER BY id_venda_fiado DESC");
        break;
    case "rel_cliente_alterado":
        $sql_pdf0 = mysqli_query($con, "SELECT * FROM `cliente_alterado` ORDER BY `data_alteracao` DESC");
        break;
    case "rel_deposito":
        $sql_pdf0 = mysqli_query($con, "SELECT d.id, d.id_produto, d.qte AS qte, d.resp AS resp, p.descricao AS descricao, p.valor_compra AS valor_compra, p.valor_venda AS valor_venda, d.data_carregamento AS ultimo_carregamento FROM `deposito` d, produto p WHERE d.id_produto = p.id ORDER BY d.id DESC");
        break;
    case "rel_armazem":
        $sql_pdf0 = mysqli_query($con, "SELECT * FROM `armazem` a ORDER BY a.fornecedor ASC, a.data_carregamento DESC");
        break;
    case "rel_produtos":
        $sql_pdf0 = mysqli_query($con, "SELECT * FROM `produto` ORDER BY `descricao` ASC");
        break;
    case "rel_produtos_excluidos":
        $sql_pdf0 = mysqli_query($con, "SELECT * FROM `produto_excluido` ORDER BY `data_excluido` DESC");
        break;
    case "rel_venda_excluida":
        $sql_pdf0 = mysqli_query($con, "SELECT * FROM venda_excluida ORDER BY id_venda DESC");
        break;
    case "rel_venda_fiado_excluida":
        $sql_pdf0 = mysqli_query($con, "SELECT * FROM venda_fiado_excluida ORDER BY id_venda_fiado DESC");
        break;
    case "rel_deposito_excluido":
        $sql_pdf0 = mysqli_query($con, "SELECT d.id, d.id_deposito, d.id_produto, d.qte AS qte, d.resp AS resp, d.data_excluido AS data_excluido, d.excluido_por AS excluido_por, p.descricao AS descricao, p.valor_compra AS valor_compra, p.valor_venda AS valor_venda, d.data_carregamento AS ultimo_carregamento FROM `deposito_excluido` d, produto p WHERE d.id_produto = p.id ORDER BY d.id DESC");
        break;
    case "rel_armazem_excluido":
        $sql_pdf0 = mysqli_query($con, "SELECT * FROM `armazem_excluido` a ORDER BY a.fornecedor ASC, a.data_carregamento DESC");
        break;
    case "rel_racao_excluida":
        $sql_pdf0 = mysqli_query($con, "SELECT * FROM `racao_excluida` r ORDER BY r.data_excluido DESC");
        break;
}


$sql_pdf = mysqli_fetch_array($sql_pdf0);

$data_cadastro = $sql_predio["data_cadastro"];

//$id_predio = $sql_predio["id"];
$cliente = $sql_predio["cliente"];
$nome_predio = $sql_predio["nome_predio"];
$endereco = $sql_predio["endereco"];
$malha = $sql_predio["malha"];
$cor = $sql_predio["cor"];
$valor_metro = $sql_predio["valor_metro"];

$gancho = $sql_predio["gancho"];
$obs = $sql_predio["obs"];

$input_local1 = $sql_predio["input_local1"];
$input_local2 = $sql_predio["input_local2"];
$input_local3 = $sql_predio["input_local3"];
$input_local4 = $sql_predio["input_local4"];
$input_local5 = $sql_predio["input_local5"];
$input_local6 = $sql_predio["input_local6"];
$input_local7 = $sql_predio["input_local7"];
$input_local8 = $sql_predio["input_local8"];
$input_local9 = $sql_predio["input_local9"];
$input_local10 = $sql_predio["input_local10"];
$input_local11 = $sql_predio["input_local11"];
$input_local12 = $sql_predio["input_local12"];
$input_local13 = $sql_predio["input_local13"];
$input_local14 = $sql_predio["input_local14"];
$input_local15 = $sql_predio["input_local15"];
$input_local16 = $sql_predio["input_local16"];
$input_local17 = $sql_predio["input_local17"];
$input_local18 = $sql_predio["input_local18"];
$input_local19 = $sql_predio["input_local19"];
$input_local20 = $sql_predio["input_local20"];

$item1_comp = $sql_predio["item1_comp"];
$item1_alt = $sql_predio["item1_alt"];
$item1_area_parc = $sql_predio["item1_area_parc"];

$item2_comp = $sql_predio["item2_comp"];
$item2_alt = $sql_predio["item2_alt"];
$item2_area_parc = $sql_predio["item2_area_parc"];

$item3_comp = $sql_predio["item3_comp"];
$item3_alt = $sql_predio["item3_alt"];
$item3_area_parc = $sql_predio["item3_area_parc"];

$item4_comp = $sql_predio["item4_comp"];
$item4_alt = $sql_predio["item4_alt"];
$item4_area_parc = $sql_predio["item4_area_parc"];

$item5_comp = $sql_predio["item5_comp"];
$item5_alt = $sql_predio["item5_alt"];
$item5_area_parc = $sql_predio["item5_area_parc"];

$item6_comp = $sql_predio["item6_comp"];
$item6_alt = $sql_predio["item6_alt"];
$item6_area_parc = $sql_predio["item6_area_parc"];

$item7_comp = $sql_predio["item7_comp"];
$item7_alt = $sql_predio["item7_alt"];
$item7_area_parc = $sql_predio["item7_area_parc"];

$item8_comp = $sql_predio["item8_comp"];
$item8_alt = $sql_predio["item8_alt"];
$item8_area_parc = $sql_predio["item8_area_parc"];

$item9_comp = $sql_predio["item9_comp"];
$item9_alt = $sql_predio["item9_alt"];
$item9_area_parc = $sql_predio["item9_area_parc"];

$item10_comp = $sql_predio["item10_comp"];
$item10_alt = $sql_predio["item10_alt"];
$item10_area_parc = $sql_predio["item10_area_parc"];

$item11_comp = $sql_predio["item11_comp"];
$item11_alt = $sql_predio["item11_alt"];
$item11_area_parc = $sql_predio["item11_area_parc"];

$item12_comp = $sql_predio["item12_comp"];
$item12_alt = $sql_predio["item12_alt"];
$item12_area_parc = $sql_predio["item12_area_parc"];

$item13_comp = $sql_predio["item13_comp"];
$item13_alt = $sql_predio["item13_alt"];
$item13_area_parc = $sql_predio["item13_area_parc"];

$item14_comp = $sql_predio["item14_comp"];
$item14_alt = $sql_predio["item14_alt"];
$item14_area_parc = $sql_predio["item14_area_parc"];

$item15_comp = $sql_predio["item15_comp"];
$item15_alt = $sql_predio["item15_alt"];
$item15_area_parc = $sql_predio["item15_area_parc"];

$item16_comp = $sql_predio["item16_comp"];
$item16_alt = $sql_predio["item16_alt"];
$item16_area_parc = $sql_predio["item16_area_parc"];

$item17_comp = $sql_predio["item17_comp"];
$item17_alt = $sql_predio["item17_alt"];
$item17_area_parc = $sql_predio["item17_area_parc"];

$item18_comp = $sql_predio["item18_comp"];
$item18_alt = $sql_predio["item18_alt"];
$item18_area_parc = $sql_predio["item18_area_parc"];

$item19_comp = $sql_predio["item19_comp"];
$item19_alt = $sql_predio["item19_alt"];
$item19_area_parc = $sql_predio["item19_area_parc"];

$item20_comp = $sql_predio["item20_comp"];
$item20_alt = $sql_predio["item20_alt"];
$item20_area_parc = $sql_predio["item20_area_parc"];

$valor_area1 = $item1_area_parc*$valor_metro;
$valor_area2 = $item2_area_parc*$valor_metro;
$valor_area3 = $item3_area_parc*$valor_metro;
$valor_area4 = $item4_area_parc*$valor_metro;
$valor_area5 = $item5_area_parc*$valor_metro;
$valor_area6 = $item6_area_parc*$valor_metro;
$valor_area7 = $item7_area_parc*$valor_metro;
$valor_area8 = $item8_area_parc*$valor_metro;
$valor_area9 = $item9_area_parc*$valor_metro;
$valor_area10 = $item10_area_parc*$valor_metro;
$valor_area11 = $item11_area_parc*$valor_metro;
$valor_area12 = $item12_area_parc*$valor_metro;
$valor_area13 = $item13_area_parc*$valor_metro;
$valor_area14 = $item14_area_parc*$valor_metro;
$valor_area15 = $item15_area_parc*$valor_metro;
$valor_area16 = $item16_area_parc*$valor_metro;
$valor_area17 = $item17_area_parc*$valor_metro;
$valor_area18 = $item18_area_parc*$valor_metro;
$valor_area19 = $item19_area_parc*$valor_metro;
$valor_area20 = $item20_area_parc*$valor_metro;

$area_total = $sql_predio["area_total"];
$valor_metro = $sql_predio["valor_metro"];
$valor_total = $sql_predio["valor_total"];

$select_pagto_desc = $sql_predio["select_pagto_desc"];
$select_pagto_cartao = $sql_predio["select_pagto_cartao"];


$parcela_valor_padrao = $valor_total/3;

if ($select_pagto_desc > 0) { 
    $valor_total_desc = $valor_total - $valor_total*$select_pagto_desc/100;
}


if ($select_pagto_cartao > 0) { 
    $qte_parcelas = $select_pagto_cartao;
    
    if ($select_pagto_desc > 0) { 
        $parcela_valor_total = $valor_total/$select_pagto_cartao;
        //$parcela_valor_total = $valor_total_desc/$select_pagto_cartao;
    } else {
        $parcela_valor_total = $valor_total/$select_pagto_cartao;
    }
}




 $html = "
 <fieldset>
 <table width='100%'><tr><td>
    <img src='./images/rede_tel.png' height='100px'>
 </td>
 <td style='width:15px;'>
 </td>
 <td class='esquerda'>";
 
if ($select_pagto_desc > 0) {
    $html .= "<h2>ORÇAMENTO - <strong>R$ " . number_format($valor_total,2,',','.') . "</strong></h2>";
} else {
    $html .= "<h2>ORÇAMENTO - <strong>R$ " . number_format($valor_total,2,',','.') . "</strong></h2>";
}
 
 $html .= "
 <br>
 <p>
     Cliente: <b>" . $cliente . "</b>" .
     "<br>" .
     "Prédio: <b>" . $nome_predio . "</b>" .
     "<br>" .
     "Endereço: <b>" . $endereco . "</b>" .
  "</td>
  </tr>
  </table>
  <br><br>" .

     "<table width='90%' border='1' style='margin-left:auto; margin-right:auto'>
     <tr style='background-color:#CCC'>
         <th width='40%'>LOCAL</th>
         <th width='10%'>COMP.</th>
         <th width='10%'>ALT.</th>
         <th width='10%'>M²</th>";
         
     $html .= "<th width='10%'>R$/M²</th>
     <th width='20%'>Total</th>
     </tr>
     <tr><td style='text-align:left'>" .
     $input_local1  .
     "</td>" . "<td style='text-align:right'>" .
     number_format($item1_comp, 2, '.', ',')  .
     "</td>" . "<td style='text-align:right'>" .
     number_format($item1_alt, 2, '.', ',')  .
     "</td>" . "<td style='text-align:right'>" .
     number_format($item1_area_parc, 2, '.', '')  .
     "</td>
     <td style='text-align:right'>" .
     number_format($valor_metro, 2, ',', '.') . "</td>" .
     "<td style='text-align:right'>" .
     number_format($valor_area1, 2, ',', '.')  .
     "<br></td></tr>";
         
 if ($input_local2) {
     $html .= "<tr><td style='text-align:left'>" . $input_local2  .
    "</td>" . "<td style='text-align:right'>" .
     number_format($item2_comp, 2, '.', ',')  .
    "</td>" . "<td style='text-align:right'>" .
     number_format($item2_alt, 2, '.', ',')  .
    "</td>" . "<td style='text-align:right'>" .
     number_format($item2_area_parc, 2, '.', '')  .
     "</td>
     <td style='text-align:right'>" .
     number_format($valor_metro, 2, ',', '.') . "</td>" .
     "<td style='text-align:right'>" .
     number_format($valor_area2, 2, ',', '.')  .
     "<br></td></tr>";
 }
 
 if ($input_local3) {
     $html .= "<tr><td style='text-align:left'>" . $input_local3  .
    "</td>" . "<td style='text-align:right'>" .
     number_format($item3_comp, 2, '.', '.')  .
    "</td>" . "<td style='text-align:right'>" .
     number_format($item3_alt, 2, '.', '.')  .
    "</td>" . "<td style='text-align:right'>" .
     number_format($item3_area_parc, 2, '.', '')  .
     "</td>
     <td style='text-align:right'>" .
     number_format($valor_metro, 2, ',', '.') . "</td>" .
     "<td style='text-align:right'>" .
     number_format($valor_area3, 2, ',', '.')  .
     "<br></td></tr>";
 }
 
  if ($input_local4) {
     $html .= "<tr><td style='text-align:left'>" . $input_local4  .
    "</td>" . "<td style='text-align:right'>" .
     number_format($item4_comp, 2, '.', '.')  .
    "</td>" . "<td style='text-align:right'>" .
     number_format($item4_alt, 2, '.', '.')  .
    "</td>" . "<td style='text-align:right'>" .
     number_format($item4_area_parc, 2, '.', '')  .
     "</td>
     <td style='text-align:right'>" .
     number_format($valor_metro, 2, ',', '.') . "</td>" .
     "<td style='text-align:right'>" .
     number_format($valor_area4, 2, ',', '.')  .
     "<br></td></tr>";
  }
  
  if ($input_local5) {
     $html .= "<tr><td style='text-align:left'>" . $input_local5  .
    "</td>" . "<td style='text-align:right'>" .
     number_format($item5_comp, 2, '.', '.')  .
    "</td>" . "<td style='text-align:right'>" .
     number_format($item5_alt, 2, '.', '.')  .
    "</td>" . "<td style='text-align:right'>" .
     number_format($item5_area_parc, 2, '.', '')  .
     "</td>
     <td style='text-align:right'>" .
     number_format($valor_metro, 2, ',', '.') . "</td>" .
     "<td style='text-align:right'>" .
     number_format($valor_area5, 2, ',', '.')  .
     "<br></td></tr>";
  } 
  
  if ($input_local6) {
     $html .= "<tr><td style='text-align:left'>" . $input_local6  .
    "</td>" . "<td style='text-align:right'>" .
     number_format($item6_comp, 2, '.', '.')  .
    "</td>" . "<td style='text-align:right'>" .
     number_format($item6_alt, 2, '.', '.')  .
    "</td>" . "<td style='text-align:right'>" .
     number_format($item6_area_parc, 2, '.', '')  .
     "</td>
     <td style='text-align:right'>" .
     number_format($valor_metro, 2, ',', '.') . "</td>" .
     "<td style='text-align:right'>" .
     number_format($valor_area6, 2, ',', '.')  .
     "<br></td></tr>";
   }
  
  if ($input_local7) {
     $html .= "<tr><td style='text-align:left'>" . $input_local7  .
    "</td>" . "<td style='text-align:right'>" .
     number_format($item7_comp, 2, '.', '.')  .
    "</td>" . "<td style='text-align:right'>" .
     number_format($item7_alt, 2, '.', '.')  .
    "</td>" . "<td style='text-align:right'>" .
     number_format($item7_area_parc, 2, '.', '')  .
     "</td>
     <td style='text-align:right'>" .
     number_format($valor_metro, 2, ',', '.') . "</td>" .
     "<td style='text-align:right'>" .
     number_format($valor_area7, 2, ',', '.')  .
     "<br></td></tr>";
   }
   
  if ($input_local8) {
     $html .= "<tr><td style='text-align:left'>" . $input_local8  .
    "</td>" . "<td style='text-align:right'>" .
     number_format($item8_comp, 2, '.', '.')  .
    "</td>" . "<td style='text-align:right'>" .
     number_format($item8_alt, 2, '.', '.')  .
    "</td>" . "<td style='text-align:right'>" .
     number_format($item8_area_parc, 2, '.', '')  .
     "</td>
     <td style='text-align:right'>" .
     number_format($valor_metro, 2, ',', '.') . "</td>" .
     "<td style='text-align:right'>" .
     number_format($valor_area8, 2, ',', '.')  .
     "<br></td></tr>";
  }
  
  if ($input_local9) {
     $html .= "<tr><td style='text-align:left'>" . $input_local9  .
    "</td>" . "<td style='text-align:right'>" .
     number_format($item9_comp, 2, '.', '.')  .
    "</td>" . "<td style='text-align:right'>" .
     number_format($item9_alt, 2, '.', '.')  .
    "</td>" . "<td style='text-align:right'>" .
     number_format($item9_area_parc, 2, '.', '')  .
     "</td>
     <td style='text-align:right'>" .
     number_format($valor_metro, 2, ',', '.') . "</td>" .
     "<td style='text-align:right'>" .
     number_format($valor_area9, 2, ',', '.')  .
     "<br></td></tr>";
  }
  
  if ($input_local10) {
     $html .= "<tr><td style='text-align:left'>" . $input_local10  .
    "</td>" . "<td style='text-align:right'>" .
     number_format($item10_comp, 2, '.', '.')  .
    "</td>" . "<td style='text-align:right'>" .
     number_format($item10_alt, 2, '.', '.')  .
    "</td>" . "<td style='text-align:right'>" .
     number_format($item10_area_parc, 2, '.', '')  .
     "</td>
     <td style='text-align:right'>" .
     number_format($valor_metro, 2, ',', '.') . "</td>" .
     "<td style='text-align:right'>" .
     number_format($valor_area10, 2, ',', '.')  .
     "<br></td></tr>";
  }
     
  if ($input_local11) {
     $html .= "<tr><td style='text-align:left'>" . $input_local11  .
    "</td>" . "<td style='text-align:right'>" .
     number_format($item11_comp, 2, '.', '.')  .
    "</td>" . "<td style='text-align:right'>" .
     number_format($item11_alt, 2, '.', '.')  .
    "</td>" . "<td style='text-align:right'>" .
     number_format($item11_area_parc, 2, '.', '')  .
    "</td>
     <td style='text-align:right'>" .
     number_format($valor_metro, 2, ',', '.') . "</td>" .
     "<td style='text-align:right'>" .
     number_format($valor_area11, 2, ',', '.')  .
     "<br></td></tr>";
  }
  
  if ($input_local12) {
     $html .= "<tr><td style='text-align:left'>" . $input_local12  .
    "</td>" . "<td style='text-align:right'>" .
     number_format($item12_comp, 2, '.', '.')  .
    "</td>" . "<td style='text-align:right'>" .
     number_format($item12_alt, 2, '.', '.')  .
    "</td>" . "<td style='text-align:right'>" .
     number_format($item12_area_parc, 2, '.', '')  .
    "</td>
     <td style='text-align:right'>" .
     number_format($valor_metro, 2, ',', '.') . "</td>" .
     "<td style='text-align:right'>" .
     number_format($valor_area12, 2, ',', '.')  .
     "<br></td></tr>";
  }
  
  if ($input_local13) {
     $html .= "<tr><td style='text-align:left'>" . $input_local13  .
    "</td>" . "<td style='text-align:right'>" .
     number_format($item13_comp, 2, '.', '.')  .
    "</td>" . "<td style='text-align:right'>" .
     number_format($item13_alt, 2, '.', '.')  .
    "</td>" . "<td style='text-align:right'>" .
     number_format($item13_area_parc, 2, '.', '')  .
     "</td>
     <td style='text-align:right'>" .
     number_format($valor_metro, 2, ',', '.') . "</td>" .
     "<td style='text-align:right'>" .
     number_format($valor_area13, 2, ',', '.')  .
     "<br></td></tr>";
  }
  
  if ($input_local14) {
     $html .= "<tr><td style='text-align:left'>" . $input_local14  .
    "</td>" . "<td style='text-align:right'>" .
     number_format($item14_comp, 2, '.', '.')  .
    "</td>" . "<td style='text-align:right'>" .
     number_format($item14_alt, 2, '.', '.')  .
    "</td>" . "<td style='text-align:right'>" .
     number_format($item14_area_parc, 2, '.', '')  .
     "</td>
     <td style='text-align:right'>" .
     number_format($valor_metro, 2, ',', '.') . "</td>" .
     "<td style='text-align:right'>" .
     number_format($valor_area14, 2, ',', '.')  .
     "<br></td></tr>";
  }
  
 if ($input_local15) {
     $html .= "<tr><td style='text-align:left'>" . $input_local15  .
    "</td>" . "<td style='text-align:right'>" .
     number_format($item15_comp, 2, '.', '.')  .
    "</td>" . "<td style='text-align:right'>" .
     number_format($item15_alt, 2, '.', '.')  .
    "</td>" . "<td style='text-align:right'>" .
     number_format($item15_area_parc, 2, '.', '')  .
     "</td>
     <td style='text-align:right'>" .
     number_format($valor_metro, 2, ',', '.') . "</td>" .
     "<td style='text-align:right'>" .
     number_format($valor_area15, 2, ',', '.')  .
     "<br></td></tr>";
 }
 
 if ($input_local16) {
     $html .= "<tr><td style='text-align:left'>" . $input_local16  .
    "</td>" . "<td style='text-align:right'>" .
     number_format($item16_comp, 2, '.', '.')  .
    "</td>" . "<td style='text-align:right'>" .
     number_format($item16_alt, 2, '.', '.')  .
    "</td>" . "<td style='text-align:right'>" .
     number_format($item16_area_parc, 2, '.', '')  .
     "</td>
     <td style='text-align:right'>" .
     number_format($valor_metro, 2, ',', '.') . "</td>" .
     "<td style='text-align:right'>" .
     number_format($valor_area16, 2, ',', '.')  .
     "<br></td></tr>";
 }
 
 if ($input_local17) {
     $html .= "<tr><td style='text-align:left'>" . $input_local17  .
    "</td>" . "<td style='text-align:right'>" .
     number_format($item17_comp, 2, '.', '.')  .
    "</td>" . "<td style='text-align:right'>" .
     number_format($item17_alt, 2, '.', '.')  .
    "</td>" . "<td style='text-align:right'>" .
     number_format($item17_area_parc, 2, '.', '')  .
     "</td>
     <td style='text-align:right'>" .
     number_format($valor_metro, 2, ',', '.') . "</td>" .
     "<td style='text-align:right'>" .
     number_format($valor_area17, 2, ',', '.')  .
     "<br></td></tr>";
 }
 
 if ($input_local18) {
     $html .= "<tr><td style='text-align:left'>" . $input_local18  .
    "</td>" . "<td style='text-align:right'>" .
     number_format($item18_comp, 2, '.', '.')  .
    "</td>" . "<td style='text-align:right'>" .
     number_format($item18_alt, 2, '.', '.')  .
    "</td>" . "<td style='text-align:right'>" .
     number_format($item18_area_parc, 2, '.', '')  .
     "</td>
     <td style='text-align:right'>" .
     number_format($valor_metro, 2, ',', '.') . "</td>" .
     "<td style='text-align:right'>" .
     number_format($valor_area18, 2, ',', '.')  .
     "<br></td></tr>";
 }
 
 if ($input_local19) {
     $html .= "<tr><td style='text-align:left'>" . $input_local19  .
    "</td>" . "<td style='text-align:right'>" .
     number_format($item19_comp, 2, '.', '.')  .
    "</td>" . "<td style='text-align:right'>" .
     number_format($item19_alt, 2, '.', '.')  .
    "</td>" . "<td style='text-align:right'>" .
     number_format($item19_area_parc, 2, '.', '')  .
     "</td>
     <td style='text-align:right'>" .
     number_format($valor_metro, 2, ',', '.') . "</td>" .
     "<td style='text-align:right'>" .
     number_format($valor_area19, 2, ',', '.')  .
     "<br></td></tr>";
 }
 
 if ($input_local20) {
     $html .= "<tr><td style='text-align:left'>" . $input_local20  .
    "</td>" . "<td style='text-align:right'>" .
     number_format($item20_comp, 2, '.', '.')  .
    "</td>" . "<td style='text-align:right'>" .
     number_format($item20_alt, 2, '.', '.')  .
    "</td>" . "<td style='text-align:right'>" .
     number_format($item20_area_parc, 2, '.', '')  .
     "</td>
     <td style='text-align:right'>" .
     number_format($valor_metro, 2, ',', '.') . "</td>" .
     "<td style='text-align:right'>" .
     number_format($valor_area20, 2, ',', '.')  .
     "<br></td></tr>";
 }

$html .= "
Área Total: <strong>" . number_format($area_total, 2, '.', '.') . " m² </strong>" .

"<p class='direita'>Salvador, " . date("d/m/Y") . "</p>";


$html .= "<tr style='background-color:#ccc'>
    <td style='text-align:right' colspan='4'><b>" . number_format($area_total, 2, '.', '') . "</b></td>
    <td style='text-align:center'>-</td>
    <td style='text-align:right'><b>" . number_format($valor_total,2,',','.') . "</b></td>
    </tr></table>
    <br>Malha: <b>" . $malha . "</b>" .
    "<br>" .
    "Cor: <b>" . $cor . "</b>" .
    "<br>Gancho: <b>" . $gancho . "</b>" .
    "<br>Obs: <b>" . $obs . "</b>" .
    "<br><br>
     Forma de Pagamento: <br>";
    
    if ($select_pagto_desc > 0) { 
        $html .= "Desconto: <b>" . $select_pagto_desc . "%</b> de <s>R$ " . number_format($valor_total,2,',','.') . "</s> por" . " R$ " . number_format($valor_total_desc,2,',','.') .  "<br>";
    }
    
    if ($select_pagto_cartao > 0) { 
        $html .= "Parcela(s): <b>" . $qte_parcelas . "x</b> de <b>R$ " . number_format($parcela_valor_total,2,',','.') . "</b><br>";
    } else {
        $qte_parcelas = 3;
        
        $html .= "<b>À Vista</b> <br>
        
        ou " . $qte_parcelas . "x</b> de <b>R$ " . number_format($parcela_valor_padrao,2,',','.') . "</b><br>";
        
    }


 $mpdf=new mPDF(); 
 $mpdf->SetDisplayMode('fullpage');
 $css = file_get_contents("gera_pdf/css/estilo.css");
 $mpdf->WriteHTML($css,1);
 $mpdf->WriteHTML($html);
 
 $nome_predio_pdf = str_replace(" ", "_", $nome_predio);
 $mpdf->Output($nome_predio_pdf . "_" . date('d-m-Y') . '.pdf', 'D');
 
 unlink("error_log");

 exit;