<?php
$host = 'localhost';
$dbname = 'product_inventory';
$username = 'root';
$password = '';

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conn->exec("SET NAMES 'utf8'");
} catch(PDOException $e) {
    die("Oops! We couldn't connect to the database. Please make sure your database server is running. Error: " . $e->getMessage());
}
?>
