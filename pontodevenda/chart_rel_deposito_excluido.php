<?php
date_default_timezone_set('America/Bahia');
header('Content-Type: text/html; charset=utf-8');
require('conexao.php');

$ano_atual = date("Y");
// Inicializa um array com 12 posições (jan a dez) zeradas
$dados_meses = array_fill(1, 12, 0);

// Query otimizada (filtrando o ano direto no SQL)
$query = "SELECT MONTH(data_carregamento) AS mes, COUNT(d.id) AS qte 
          FROM `deposito_excluido` d, produto p 
          WHERE d.id_produto = p.id AND YEAR(data_carregamento) = '$ano_atual'
          GROUP BY mes ORDER BY mes ASC";

$sql_armazem0 = mysqli_query($con, $query);

// Tenta a segunda query caso a primeira não retorne nada
if (mysqli_num_rows($sql_armazem0) == 0) {
    $query_alt = "SELECT MONTH(data_carregamento) AS mes, COUNT(d.id) AS qte 
                  FROM `deposito_excluido` d, `produto_excluido` p 
                  WHERE d.id_produto = p.id_produto AND YEAR(data_carregamento) = '$ano_atual'
                  GROUP BY mes ORDER BY mes ASC";
    $sql_armazem0 = mysqli_query($con, $query_alt);
}

// Preenche o array com os resultados encontrados
while ($row = mysqli_fetch_assoc($sql_armazem0)) {
    $dados_meses[(int)$row['mes']] = $row['qte'];
}

// Prepara as variáveis para o JavaScript
$labels = "['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez']";
$qte_mes = implode(',', $dados_meses);
?>

<style>
    .right { text-align: right; margin-bottom: 10px; }
    .canvas { width: 100%; max-width: 900px; margin: 0 auto; }
</style>

<div class="right">
    <button onclick="window.print();" class="print">
        <img src="./images/print.png" height="27px">
    </button>
</div>

<div class="canvas">
    <canvas id="InicialChart"></canvas>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const ctx = document.getElementById('InicialChart');
    
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: <?=$labels?>,
            datasets: [{
                label: 'Exclusão/Mês (<?=$ano_atual?>)',
                backgroundColor: 'Orange',
                data: [<?=$qte_mes?>],
                borderWidth: 1
            }]
        },
        options: {
            scales: {
                y: { beginAtZero: true }
            }
        }
    });
</script>