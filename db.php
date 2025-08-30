<?php
$host = "localhost";
$user = "root";   // default in XAMPP
$pass = "";
$db   = "saving_system";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}
?>
