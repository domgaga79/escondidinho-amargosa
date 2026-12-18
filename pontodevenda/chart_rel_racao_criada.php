<?php
date_default_timezone_set('America/Bahia');
header('Content-Type: text/html; charset=utf-8');
require('conexao.php');

$ano_atual = date("Y");

// 1. Definimos os tipos e inicializamos a estrutura de dados (12 meses para cada tipo)
$tipos_racao = [
    'racao_inicial' => array_fill(1, 12, 0),
    'racao_recria'  => array_fill(1, 12, 0),
    'racao_postura' => array_fill(1, 12, 0),
    'racao_porco'   => array_fill(1, 12, 0)
];

// 2. Query otimizada filtrando o ano
$query = "SELECT tipo, COUNT(*) AS qte, MONTH(data_criada) AS mes 
          FROM racao_criada 
          WHERE YEAR(data_criada) = '$ano_atual'
          GROUP BY tipo, mes";

$res = mysqli_query($con, $query);

// 3. Populamos o array multidimensional
while ($row = mysqli_fetch_assoc($res)) {
    $t = $row['tipo'];
    $m = (int)$row['mes'];
    if (isset($tipos_racao[$t])) {
        $tipos_racao[$t][$m] = (int)$row['qte'];
    }
}

// 4. Preparamos os dados para o Chart.js usando implode
$labels = "['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez']";
$data_inicial = implode(',', $tipos_racao['racao_inicial']);
$data_recria  = implode(',', $tipos_racao['racao_recria']);
$data_postura = implode(',', $tipos_racao['racao_postura']);
$data_porco   = implode(',', $tipos_racao['racao_porco']);
?>

<style>
    .right { text-align: right; padding: 10px; }
    .canvas { width: 100%; max-width: 1000px; margin: 0 auto; }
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
            datasets: [
                {
                    label: 'Inicial',
                    backgroundColor: 'Orange',
                    data: [<?=$data_inicial?>]
                },
                {
                    label: 'Recria',
                    backgroundColor: 'DodgerBlue',
                    data: [<?=$data_recria?>]
                },
                {
                    label: 'Postura',
                    backgroundColor: 'LightGreen',
                    data: [<?=$data_postura?>]
                },
                {
                    label: 'Porco',
                    backgroundColor: 'Pink',
                    data: [<?=$data_porco?>]
                }
            ]
        },
        options: {
            responsive: true,
            scales: {
                x: { stacked: false },
                y: { beginAtZero: true }
            }
        }
    });
</script>