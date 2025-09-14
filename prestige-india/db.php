<?php
$host = "localhost";
$dbname = "u475321761_vishwakrealty	";
$username = "u475321761_vishwakrealty";
$password = "Vishwakrealty@2025"; // Set your DB password here

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>
