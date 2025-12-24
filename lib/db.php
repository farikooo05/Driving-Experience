<?php
session_start();
$host = "mysql-farid.alwaysdata.net";
$dbname = "farid_a";
$username = "farid";
$password = "Farikooo05";

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("DB connection failed: " . $e->getMessage());
}
?>
