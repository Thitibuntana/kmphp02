<?php
$host = "localhost";
$username = "u231198616_dti268";
$password = "Dti028074500";
$dbname = "u231198616_dti268_db";

$dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";

try{
    $conn = new PDO($dsn, $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Connected successfully";
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}