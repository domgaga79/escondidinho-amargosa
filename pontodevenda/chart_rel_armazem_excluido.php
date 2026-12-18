<?php
date_default_timezone_set('America/Bahia');
header('Content-Type: text/html; charset=utf-8');
require('conexao.php');

$ano_atual = date("Y");

// 1. Inicializamos arrays preenchidos com 0 para os 12 meses
$ingredientes = ['milho', 'soja', 'trigo', 'calcario', 'oleo', 'acucar', 'nucleo'];
$dados = [];
foreach ($ingredientes as $item) {
    $dados[$item] = array_fill(1, 12, 0);
}

// 2. Query simplificada focada no ano atual
$sql = "SELECT 
            MONTH(data_excluido) AS mes, 
            SUM(milho) AS s_milho, SUM(soja) AS s_soja, SUM(trigo) AS s_trigo, 
            SUM(calcario) AS s_calcario, SUM(oleo) AS s_oleo, 
            SUM(acucar) AS s_acucar, SUM(nucleo) AS s_nucleo 
        FROM armazem_excluido 
        WHERE YEAR(data_excluido) = '$ano_atual'
        GROUP BY MONTH(data_excluido)
        ORDER BY mes ASC";

$res = mysqli_query($con, $sql);

while ($row = mysqli_fetch_assoc($res)) {
    $m = (int)$row['mes'];
    foreach ($ingredientes as $item) {
        // Armazenamos o valor bruto para o JS (usando 3 casas decimais)
        $dados[$item][$m] = number_format($row['s_'.$item], 3, '.', '');
    }
}

// 3. Labels e conversão para strings JS
$labels = "['Jan','Fev','Mar','Abr','Mai','Jun','Jul','Ago','Set','Out','Nov','Dez']";
?>

<style>
    .canvas { margin: 30px; max-height: 300px; }
    .right { text-align: right; padding: 10px; }
</style>

<div class="right">
    <button onclick="window.print();" class="print">
        <img src="./images/print.png" height="27px">
    </button>
</div>

<?php foreach ($ingredientes as $item): ?>
    <div class="canvas">
        <canvas id="chart_<?= $item ?>"></canvas>
    </div>
<?php endforeach; ?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
// Configuração de cores para cada gráfico
const configs = {
    milho:    { label: 'Milho',    color: 'orange' },
    soja:     { label: 'Soja',     color: '#c57d56' },
    trigo:    { label: 'Trigo',    color: '#ffb48a' },
    calcario: { label: 'Calcário', color: '#ae9c8f' },
    oleo:     { label: 'Óleo',     color: '#ffd9ab' },
    acucar:   { label: 'Açúcar',   color: '#AAA' },
    nucleo:   { label: 'Núcleo',   color: '#9BD0F5' }
};

// Dados vindos do PHP
const dadosSocio = {
    <?php foreach ($ingredientes as $item): ?>
        "<?= $item ?>": [<?= implode(',', $dados[$item]) ?>],
    <?php endforeach; ?>
};

// Função única para criar todos os gráficos
Object.keys(configs).forEach(key => {
    const ctx = document.getElementById('chart_' + key);
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: <?= $labels ?>,
            datasets: [{
                label: configs[key].label,
                data: dadosSocio[key],
                backgroundColor: configs[key].color,
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: { y: { beginAtZero: true } }
        }
    });
});
</script>