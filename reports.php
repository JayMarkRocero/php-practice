<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Reports</title>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-4">

  <h2>📊 Savings Report</h2>

  <?php
  $totalQuery = "SELECT SUM(contribution) as total_savings FROM savings";
  $totalResult = $conn->query($totalQuery);
  $totalRow = $totalResult->fetch_assoc();
  $totalSavings = $totalRow['total_savings'] ?? 0;

  $personQuery = "SELECT name, SUM(contribution) as total FROM savings GROUP BY name";
  $personResult = $conn->query($personQuery);

  $names = [];
  $totals = [];
  while($row = $personResult->fetch_assoc()) {
      $names[] = $row['name'];
      $totals[] = $row['total'];
  }
  ?>

  <p><strong>Total Savings: ₱<?= number_format($totalSavings, 2); ?></strong></p>

  <canvas id="savingsChart" width="400" height="200"></canvas>

  <script>
    const ctx = document.getElementById('savingsChart').getContext('2d');
    new Chart(ctx, {
      type: 'bar',
      data: {
        labels: <?= json_encode($names); ?>,
        datasets: [{
          label: 'Total Contribution',
          data: <?= json_encode($totals); ?>,
          backgroundColor: 'rgba(54, 162, 235, 0.7)',
        }]
      }
    });
  </script>

  <a href="index.php" class="btn btn-secondary mt-3">⬅ Back</a>

</body>
</html>
