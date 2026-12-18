<?php
date_default_timezone_set('America/Bahia');
header('Content-Type: text/html; charset=utf-8');
require('conexao.php');

$ano_atual = date("Y");

// 1. Inicializamos um array para cada tipo de ração com 12 zeros
$dados_grafico = [
    'racao_inicial' => array_fill(1, 12, 0),
    'racao_recria'  => array_fill(1, 12, 0),
    'racao_postura' => array_fill(1, 12, 0),
    'racao_porco'   => array_fill(1, 12, 0)
];

// 2. Query otimizada para o ano atual
$sql = "SELECT tipo, MONTH(data_excluido) AS mes, COUNT(*) AS qte 
        FROM racao_excluida 
        WHERE YEAR(data_excluido) = '$ano_atual'
        GROUP BY tipo, mes";

$res = mysqli_query($con, $sql);

while ($row = mysqli_fetch_assoc($res)) {
    $tipo = $row['tipo'];
    $mes = (int)$row['mes'];
    // Se o tipo existir no nosso array de controle, preenchemos
    if (isset($dados_grafico[$tipo])) {
        $dados_grafico[$tipo][$mes] = (int)$row['qte'];
    }
}

// 3. Convertendo arrays PHP para strings separadas por vírgula para o JS
$qte_inicial = implode(',', $dados_grafico['racao_inicial']);
$qte_recria  = implode(',', $dados_grafico['racao_recria']);
$qte_postura = implode(',', $dados_grafico['racao_postura']);
$qte_porco   = implode(',', $dados_grafico['racao_porco']);

$labels = "['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez']";
?>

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
                    data: [<?=$qte_inicial?>]
                },
                {
                    label: 'Recria',
                    backgroundColor: 'DodgerBlue',
                    data: [<?=$qte_recria?>]
                },
                {
                    label: 'Postura',
                    backgroundColor: 'LightGreen',
                    data: [<?=$qte_postura?>]
                },
                {
                    label: 'Porco',
                    backgroundColor: 'Pink',
                    data: [<?=$qte_porco?>]
                }
            ]
        },
        options: {
            responsive: true,
            scales: {
                y: { beginAtZero: true, ticks: { precision: 0 } }
            }
        }
    });
</script>