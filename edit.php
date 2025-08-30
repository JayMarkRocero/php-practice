<?php
include "db.php";

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = intval($_GET['id']);

// Fetch record
$stmt = $conn->prepare("SELECT * FROM savings WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$record = $result->fetch_assoc();
$stmt->close();

if (!$record) {
    header("Location: index.php");
    exit;
}

// Handle update
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $amount = floatval($_POST['amount']);

    if (!empty($name) && $amount >= 0) {
        $update = $conn->prepare("UPDATE savings SET name = ?, total_amount = ? WHERE id = ?");
        $update->bind_param("sdi", $name, $amount, $id);
        $update->execute();
        $update->close();
    }
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Savings</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <h3>Edit Savings Record</h3>
    <form method="POST" class="card p-3 shadow-sm">
        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($record['name']); ?>" required>
        </div>
        <div class="mb-3">
            <label>Total Amount</label>
            <input type="number" step="0.01" name="amount" class="form-control" value="<?= $record['total_amount']; ?>" required>
        </div>
        <button type="submit" class="btn btn-success">Update</button>
        <a href="index.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>
</body>
</html>
