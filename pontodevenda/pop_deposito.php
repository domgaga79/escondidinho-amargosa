<?

echo '
';

$sql_deposito0 = mysqli_query($con, "SELECT d.id_produto, SUM(d.qte) AS soma FROM `deposito` d, produto p WHERE d.id_produto = p.id GROUP BY id_produto ORDER BY p.descricao ASC");
$num_rows_deposito = mysqli_num_rows($sql_deposito0);

if ($num_rows_deposito) {
    echo "
    <table id='tabela_deposito' name='tabela_deposito'>";

        for ($d=0; $d<=$num_rows_deposito; $d++) {
            $sql_deposito = mysqli_fetch_array($sql_deposito0);
            
            $id_deposito_bd = $sql_deposito["id"];
            $id_produto_bd = $sql_deposito["id_produto"];
            $qte_bd = $sql_deposito["soma"];

            echo "
            <tr>";
                $sql_produto0 = mysqli_query($con, 
                "SELECT *
                FROM produto p
                WHERE p.id = '$id_produto_bd'
                ");
                
                $sql_produto = mysqli_fetch_array($sql_produto0);
                $descricao_produto = $sql_produto['descricao'];
            
                echo "<td style='text-align:left; padding-left:10%;'>" . $descricao_produto . "</td>";
                echo "<td style='text-align:right; padding-right:15px'>" . number_format($qte_bd, 0, ',','.') . "</td>";

            echo "
            </tr>";
        }
            
            echo "
            </table>";

} else {
    echo "<h3>sem registros</h3>";
}

?>