<?php
date_default_timezone_set('America/Bahia');
header('Content-Type: text/html; charset=utf-8');
require('conexao.php');

$ano_atual = date("Y");

// 1. Inicializa arrays com 0 para todos os meses (1 a 12)
$lucros_mensais = array_fill(1, 12, 0);
$qte_mensal     = array_fill(1, 12, 0);

// 2. Query otimizada: filtra pelo ano atual e agrupa apenas por mês
// Removido o CONCAT e o id_venda do ORDER BY que eram desnecessários para o gráfico
$sql = "SELECT 
            SUM(lucro) AS total_lucro, 
            COUNT(qte) AS total_qte, 
            MONTH(data_venda) AS mes 
        FROM venda 
        WHERE YEAR(data_venda) = '$ano_atual'
        GROUP BY mes 
        ORDER BY mes ASC";

$res = mysqli_query($con, $sql);

// 3. Alimenta os arrays dinamicamente
while ($row = mysqli_fetch_assoc($res)) {
    $m = (int)$row['mes'];
    $lucros_mensais[$m] = (float)$row['total_lucro'];
    $qte_mensal[$m]     = (int)$row['total_qte'];
}

// 4. Prepara os dados para o JavaScript
$labels      = "['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez']";
$data_lucros = implode(',', $lucros_mensais);
$data_qte    = implode(',', $qte_mensal);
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
    
    // Pegamos os valores do PHP para calcular o máximo
    const dataLucros = [<?=$data_lucros?>];
    const maxLucro = Math.max(...dataLucros);

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: <?=$labels?>,
            datasets: [
                {
                    label: 'Lucro Total (R$)',
                    backgroundColor: '#5dade2',
                    data: dataLucros,
                    yAxisID: 'y',
                },
                {
                    label: 'Qte de Vendas',
                    backgroundColor: '#f39c12',
                    data: [<?=$data_qte?>],
                    yAxisID: 'y1',
                }
            ]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    type: 'linear',
                    display: true,
                    position: 'left',
                    beginAtZero: true,
                    title: { display: true, text: 'Lucro (R$)' },
                    // Ajusta o topo para dar um respiro
                    suggestedMax: maxLucro * 1.1 
                },
                y1: {
                    type: 'linear',
                    display: true,
                    position: 'right',
                    beginAtZero: true,
                    grid: { drawOnChartArea: false },
                    title: { display: true, text: 'Quantidade' },
                    /* TRUQUE DE ESCALA: 
                       Definimos o máximo da quantidade baseado no lucro.
                       Isso impede que as barras de QTE fiquem maiores que as de Lucro.
                    */
                    suggestedMax: maxLucro > 0 ? maxLucro / 5 : 10 
                }
            }
        }
    });
</script>