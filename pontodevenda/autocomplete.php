<?php
$availableClientes='';

$sql_clientes0 = mysqli_query($con, "SELECT * FROM `cliente`");
$nrows_clientes = mysqli_num_rows($sql_clientes0);
for ($i=0; $i < $nrows_clientes; $i++) {
$sql_clientes = mysqli_fetch_array($sql_clientes0);
$availableClientes .= '"' . $sql_clientes["nome"] . '", ';
$len = strlen($availableClientes);
$clientes = SUBSTR($availableClientes, 0, $len-2);
}




$availableTags='';

$sql_tags0 = mysqli_query($con, "SELECT * FROM `tags`");
$nrows_tags = mysqli_num_rows($sql_tags0);
for ($j=0; $j < $nrows_tags; $j++) {
$sql_tags = mysqli_fetch_array($sql_tags0);
$availableTags .= '"' . $sql_tags["tag"] . '", ';
$leng = strlen($availableTags);
$tags = SUBSTR($availableTags, 0, $leng-2);
}
?>