<?php
date_default_timezone_set('America/Bahia');
header('Content-Type: text/html; charset=utf-8');
require('conexao.php');

// 1. Inicializa o array de dados com zero para todos os meses (1 a 12)
$data_meses = array_fill(1, 12, 0);
$ano_atual = date("Y");

// 2. Query otimizada: Filtra o ano direto no banco para economizar memória
$sql = "SELECT MONTH(data) AS mes, COUNT(id) AS qte 
        FROM admin_user 
        WHERE YEAR(data) = '$ano_atual' 
        GROUP BY MONTH(data) 
        ORDER BY mes ASC";

$resultado = mysqli_query($con, $sql);

// 3. Preenche o array apenas com os meses que possuem dados
while ($row = mysqli_fetch_assoc($resultado)) {
    $mes_index = (int)$row['mes'];
    $data_meses[$mes_index] = (int)$row['qte'];
}

// 4. Prepara as strings para o JavaScript
$labels = "['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez']";
$data_user = implode(',', $data_meses);
?>

<style>
    .right { text-align: right; margin-bottom: 10px; }
    .canvas-container { width: 100%; max-width: 800px; margin: 0 auto; }
</style>

<div class="right">
    <button onclick="window.print();" class="print">
        <img src="./images/print.png" height="27px" alt="Imprimir">
    </button>
</div>

<div class="canvas-container">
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
                label: 'Usuários Criados em <?=$ano_atual?>',
                backgroundColor: 'DodgerBlue',
                data: [<?=$data_user?>],
                borderRadius: 5 // Deixa as barras levemente arredondadas (opcional)
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1 // Força números inteiros no eixo Y
                    }
                }
            }
        }
    });
</script>