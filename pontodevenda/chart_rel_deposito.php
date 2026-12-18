<?php
date_default_timezone_set('America/Bahia');
require('conexao.php');

// 1. Initialize arrays with zeros for all 12 months
$qte_data = array_fill(1, 12, 0);
$carga_data = array_fill(1, 12, 0);
$current_year = date("Y");

// 2. Optimized Query
$sql = "SELECT 
            MONTH(data_carregamento) AS mes, 
            COUNT(d.id) AS qte, 
            SUM(carga_qte) AS carga 
        FROM deposito d 
        INNER JOIN produto p ON d.id_produto = p.id 
        WHERE YEAR(data_carregamento) = '$current_year'
        GROUP BY mes";

$res = mysqli_query($con, $sql);

while ($row = mysqli_fetch_assoc($res)) {
    $m = (int)$row['mes'];
    $qte_data[$m] = (float)$row['qte'];
    $carga_data[$m] = (float)$row['carga'];
}

// 3. Prepare data for JavaScript
$labels = "['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez']";
$qte_mes = implode(',', $qte_data);
$carga_mes = implode(',', $carga_data);
?>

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
          label: 'Qte/Mês',
          backgroundColor: 'Orange',
          data: [<?=$qte_mes?>]
        },
        {
          label: 'Carga/Mês',
          backgroundColor: 'DodgerBlue',
          data: [<?=$carga_mes?>]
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