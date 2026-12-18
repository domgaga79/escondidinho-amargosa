<?php
date_default_timezone_set('America/Bahia');
header('Content-Type: text/html; charset=utf-8');
require('conexao.php');

$ano_atual = date("Y");

// 1. Inicializamos os arrays de 1 a 12 para cada métrica
$vendas_id   = array_fill(1, 12, 0);
$vendas_val  = array_fill(1, 12, 0);
$vendas_qte  = array_fill(1, 12, 0);
$vendas_desc = array_fill(1, 12, 0);

// 2. Query única e direta
$sql = "SELECT 
            COUNT(id_venda_fiado) AS total_id, 
            SUM(valor_venda * qte - desconto) AS total_valor, 
            SUM(qte) AS total_qte, 
            SUM(desconto) AS total_desc, 
            MONTH(data_venda_fiado) AS mes 
        FROM venda_fiado_excluida 
        WHERE YEAR(data_venda_fiado) = '$ano_atual'
        GROUP BY mes 
        ORDER BY mes ASC";

$res = mysqli_query($con, $sql);

// 3. Populamos os arrays com os dados do banco
while ($row = mysqli_fetch_assoc($res)) {
    $m = (int)$row['mes'];
    $vendas_id[$m]   = (float)$row['total_id'];
    $vendas_val[$m]  = (float)$row['total_valor'];
    $vendas_qte[$m]  = (int)$row['total_qte'];
    $vendas_desc[$m] = (float)$row['total_desc'];
}

// 4. Transformamos os arrays em strings para o Chart.js
$labels       = "['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez']";
$data_id      = implode(',', $vendas_id);
$data_valor   = implode(',', $vendas_val);
$data_qte     = implode(',', $vendas_qte);
$data_desconto = implode(',', $vendas_desc);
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
                    label: 'Valor Total (R$)',
                    backgroundColor: 'DodgerBlue',
                    data: [<?=$data_valor?>]
                },
                {
                    label: 'Descontos (R$)',
                    backgroundColor: 'LightSeaGreen',
                    data: [<?=$data_desconto?>]
                },
                {
                    label: 'Qte Vendas',
                    backgroundColor: 'orange',
                    data: [<?=$data_id?>]
                },
                {
                    label: 'Qte Produtos',
                    backgroundColor: 'LightBlue',
                    data: [<?=$data_qte?>]
                }
            ]
        },
        options: {
            responsive: true,
            scales: {
                y: { beginAtZero: true }
            }
        }
    });
</script>