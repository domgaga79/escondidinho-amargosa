<?php
date_default_timezone_set('America/Bahia');
header('Content-Type: text/html; charset=utf-8');
require('conexao.php');

$ano_atual = date("Y");
$labels_meses = ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez'];

// 1. Definimos os tipos que esperamos e suas cores
$tipos_config = [
    'racao_inicial' => ['label' => 'Inicial', 'cor' => 'DodgerBlue'],
    'racao_recria'  => ['label' => 'Recria',  'cor' => 'LightSeaGreen'],
    'racao_postura' => ['label' => 'Postura', 'cor' => 'YellowGreen'],
    'racao_porco'   => ['label' => 'Porco',   'cor' => 'DarkMagenta']
];

// 2. Inicializamos a matriz de dados (todos os meses com zero para cada tipo)
$dados_finais = [];
foreach ($tipos_config as $chave => $cfg) {
    $dados_finais[$chave] = array_fill(1, 12, 0);
}

// 3. Query direta e eficiente
$sql = "SELECT MONTH(data_criada) AS mes, tipo, COUNT(tipo) as qte 
        FROM racao_criada 
        WHERE YEAR(data_criada) = '$ano_atual' 
        GROUP BY mes, tipo";

$res = mysqli_query($con, $sql);

while ($row = mysqli_fetch_assoc($res)) {
    $m = (int)$row['mes'];
    $t = $row['tipo'];
    if (isset($dados_finais[$t])) {
        $dados_finais[$t][$m] = (int)$row['qte'];
    }
}

// 4. Preparação para o JavaScript
$labels_js = json_encode($labels_meses);
?>

<div class="right" style="text-align: right;">
    <button onclick="window.print();"><img src="./images/print.png" height="27px"></button>
</div>

<div class="canvas-container" style="margin: 30px;">
    <canvas id="RacaoChart"></canvas>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const ctx = document.getElementById('RacaoChart');
    
    // Transformamos os dados do PHP para o formato que o Chart.js entende
    const datasets = [
        <?php foreach ($tipos_config as $chave => $cfg): ?>
        {
            label: '<?= $cfg['label'] ?>',
            backgroundColor: '<?= $cfg['cor'] ?>',
            data: <?= json_encode(array_values($dados_finais[$chave])) ?>,
            stack: '<?= $chave ?>' // Se quiser barras lado a lado, remova o stack ou use o mesmo nome para todos
        },
        <?php endforeach; ?>
    ];

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: <?= $labels_js ?>,
            datasets: datasets
        },
        options: {
            responsive: true,
            scales: { y: { beginAtZero: true } }
        }
    });
</script>