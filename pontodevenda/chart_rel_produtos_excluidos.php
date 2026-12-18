<?php
date_default_timezone_set('America/Bahia');
header('Content-Type: text/html; charset=utf-8');
require('conexao.php');

$ano_atual = date("Y");

// 1. Criamos um array de 1 a 12 preenchido com zero
$dados_produtos = array_fill(1, 12, 0);

// 2. Query filtrando o ano direto no banco (muito mais rápido)
$sql = "SELECT COUNT(id) AS qte, MONTH(data_excluido) AS mes 
        FROM produto_excluido 
        WHERE YEAR(data_excluido) = '$ano_atual'
        GROUP BY mes 
        ORDER BY mes ASC";

$res = mysqli_query($con, $sql);

// 3. Alimentamos o array com os resultados do banco
while ($row = mysqli_fetch_assoc($res)) {
    $dados_produtos[(int)$row['mes']] = $row['qte'];
}

// 4. Preparamos as strings para o Chart.js
$labels = "['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez']";
$qte_produtos = implode(',', $dados_produtos);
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
            labels: <?php echo $labels; ?>,
            datasets: [{
                label: 'Produtos Excluídos (<?php echo $ano_atual; ?>)',
                backgroundColor: 'DodgerBlue',
                data: [<?php echo $qte_produtos; ?>],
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