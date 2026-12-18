<?php
date_default_timezone_set('America/Bahia');
header('Content-Type: text/html; charset=utf-8');
require('conexao.php');

$ano_atual = date("Y");

// Inicializamos o array com 12 meses zerados
$dados_cadastro = array_fill(1, 12, 0);

// Query otimizada buscando apenas o ano corrente
$sql = "SELECT COUNT(id) AS qte, MONTH(data) AS mes 
        FROM produto 
        WHERE YEAR(data) = '$ano_atual'
        GROUP BY mes 
        ORDER BY mes ASC";

$res = mysqli_query($con, $sql);

// Preenchemos o array conforme os resultados do banco
while ($row = mysqli_fetch_assoc($res)) {
    $dados_cadastro[(int)$row['mes']] = (int)$row['qte'];
}

// Preparamos as variáveis para o JavaScript
$labels = "['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez']";
$qte_produtos = implode(',', $dados_cadastro);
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
                label: 'Cadastro de Produtos (<?=$ano_atual?>)',
                backgroundColor: 'DodgerBlue',
                data: [<?=$qte_produtos?>],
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