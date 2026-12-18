<?php
date_default_timezone_set('America/Bahia');
header('Content-Type: text/html; charset=utf-8');
require('conexao.php');

$ano_atual = date("Y");

// Inicializamos os arrays para os 12 meses com valor 0
$cargas = [
    'milho'    => array_fill(1, 12, 0),
    'soja'     => array_fill(1, 12, 0),
    'trigo'    => array_fill(1, 12, 0),
    'calcario' => array_fill(1, 12, 0),
    'oleo'     => array_fill(1, 12, 0),
    'acucar'   => array_fill(1, 12, 0),
    'nucleo'   => array_fill(1, 12, 0)
];

// Query simplificada: Filtramos direto pelo ano atual no SQL
$sql = "SELECT 
            MONTH(data_carregamento) AS mes, 
            SUM(carga_milho) AS milho, 
            SUM(carga_soja) AS soja, 
            SUM(carga_trigo) AS trigo, 
            SUM(carga_calcario) AS calcario, 
            SUM(carga_oleo) AS oleo, 
            SUM(carga_acucar) AS acucar, 
            SUM(carga_nucleo) AS nucleo 
        FROM armazem 
        WHERE YEAR(data_carregamento) = '$ano_atual'
        GROUP BY mes ORDER BY mes";

$res = mysqli_query($con, $sql);

while ($row = mysqli_fetch_assoc($res)) {
    $m = (int)$row['mes'];
    foreach ($cargas as $produto => &$valores) {
        // Guardamos com 3 casas decimais conforme seu original
        $valores[$m] = number_format($row[$produto], 3, ".", "");
    }
}

// Labels e preparação dos dados para o JS
$labels = "['Jan','Fev','Mar','Abr','Mai','Jun','Jul','Ago','Set','Out','Nov','Dez']";
$data_js = [];
foreach ($cargas as $produto => $valores) {
    $data_js[$produto] = implode(',', $valores);
}
?>

<style>
    .canvas-container { width: 80%; margin: 30px auto; }
    .right { text-align: right; padding: 10px; }
</style>

<div class="right">
    <button onclick="window.print();">Imprimir Relatório</button>
</div>

<?php foreach ($cargas as $produto => $valores): ?>
    <div class="canvas-container">
        <canvas id="chart-<?= $produto ?>"></canvas>
    </div>
<?php endforeach; ?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
// Configurações de cores para cada produto
const config = {
    milho:    { color: 'orange', label: 'Milho' },
    soja:     { color: '#c57d56', label: 'Soja' },
    trigo:    { color: '#ffb48a', label: 'Trigo' },
    calcario: { color: '#ae9c8f', label: 'Calcário' },
    oleo:     { color: '#ffd9ab', label: 'Óleo' },
    acucar:   { color: '#AAA',    label: 'Açúcar' },
    nucleo:   { color: '#36A2EB', label: 'Núcleo' }
};

const labels = <?=$labels?>;
const rawData = <?= json_encode($data_js) ?>;

// Criar todos os gráficos automaticamente
Object.keys(config).forEach(prod => {
    const ctx = document.getElementById(`chart-${prod}`);
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: config[prod].label,
                data: rawData[prod].split(','),
                backgroundColor: config[prod].color,
                borderWidth: 1
            }]
        },
        options: { scales: { y: { beginAtZero: true } } }
    });
});
</script>