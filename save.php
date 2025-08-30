<?php
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $amount = floatval($_POST['amount']);

    if (!empty($name) && $amount > 0) {
        // Check if name exists
        $stmt = $conn->prepare("SELECT total_amount FROM savings WHERE name = ?");
        $stmt->bind_param("s", $name);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            // Update total
            $stmt->bind_result($currentTotal);
            $stmt->fetch();
            $newTotal = $currentTotal + $amount;

            $update = $conn->prepare("UPDATE savings SET total_amount = ? WHERE name = ?");
            $update->bind_param("ds", $newTotal, $name);
            $update->execute();
            $update->close();
        } else {
            // Insert new
            $insert = $conn->prepare("INSERT INTO savings (name, total_amount) VALUES (?, ?)");
            $insert->bind_param("sd", $name, $amount);
            $insert->execute();
            $insert->close();
        }

        $stmt->close();
    }
}

header("Location: index.php");
exit;
?>
