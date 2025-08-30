<?php
include 'db.php';

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="savings.csv"');

$output = fopen("php://output", "w");
fputcsv($output, array('ID', 'Name', 'Contribution', 'Date'));

$result = $conn->query("SELECT * FROM savings");
while ($row = $result->fetch_assoc()) {
    fputcsv($output, $row);
}

fclose($output);
?>
