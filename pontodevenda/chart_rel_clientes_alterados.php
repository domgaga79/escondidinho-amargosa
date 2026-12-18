<?php
date_default_timezone_set('America/Bahia');
header('Content-Type: text/html; charset=utf-8');
require('conexao.php');

$ano_atual = date("Y");

// 1. Inicializa o array de 1 a 12 com zeros
$alteracoes_por_mes = array_fill(1, 12, 0);

// 2. Query otimizada buscando apenas o ano atual
$sql = "SELECT COUNT(id) AS qte, MONTH(data_alteracao) AS mes 
        FROM cliente_alterado 
        WHERE YEAR(data_alteracao) = '$ano_atual'
        GROUP BY mes 
        ORDER BY mes ASC";

$res = mysqli_query($con, $sql);

// 3. Alimenta o array conforme os resultados do banco
while ($row = mysqli_fetch_assoc($res)) {
    $alteracoes_por_mes[(int)$row['mes']] = (float)$row['qte'];
}

// 4. Prepara as strings para o Chart.js
$labels = "['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez']";
$qte_mes = implode(',', $alteracoes_por_mes);
?>

<style>
    .right { text-align: right; padding: 10px; }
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
                label: 'Alterações de Clientes / Mês (<?=$ano_atual?>)',
                backgroundColor: 'DodgerBlue',
                data: [<?=$qte_mes?>],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: { beginAtZero: true }
            }
        }
    });
</script>