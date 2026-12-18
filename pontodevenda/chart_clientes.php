<?php
date_default_timezone_set('America/Bahia');
header('Content-Type: text/html; charset=utf-8');
require('conexao.php');

// 1. Inicializa o array com zeros (Janeiro a Dezembro)
$counts = array_fill(1, 12, 0);
$current_year = date("Y");

// 2. Query otimizada: Conta os clientes cadastrados por mês no ano atual
$sql = "SELECT MONTH(cliente_desde) AS mes, COUNT(id) AS total 
        FROM cliente 
        WHERE YEAR(cliente_desde) = '$current_year' 
        GROUP BY mes 
        ORDER BY mes ASC";

$res = mysqli_query($con, $sql);

while ($row = mysqli_fetch_assoc($res)) {
    $m = (int)$row['mes'];
    $counts[$m] = (int)$row['total'];
}

// 3. Prepara os dados para o JS
$labels = "['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez']";
$data_clientes = implode(',', $counts);
?>

<style>
    .right { text-align: right; margin-bottom: 15px; }
    .canvas-container { width: 100%; max-width: 900px; margin: auto; }
</style>

<div class="right">
    <button onclick="window.print();" class="print" style="cursor: pointer; border: none; background: none;">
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
                label: 'Novos Clientes em <?=$current_year?>',
                backgroundColor: 'DodgerBlue',
                data: [<?=$data_clientes?>],
                borderColor: '#1E90FF',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'top' }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { precision: 0 } // Garante que não apareçam decimais (meio cliente)
                }
            }
        }
    });
</script>