<?php
$host = "localhost";
$dbname = "u134758228_vishwakrealty";
$username = "u134758228_vishwakrealty"; 
$password = "Vishwak00100@"; 

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>