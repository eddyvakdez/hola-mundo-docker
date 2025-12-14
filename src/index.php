<?php
$host = "db";
$db   = "testdb";
$user = "root";
$pass = "root";
$charset = "utf8mb4";

try {
    $dsn = "mysql:host=$host;dbname=$db;charset=$charset";
    $pdo = new PDO($dsn, $user, $pass);
    echo "<h1>Hola Mundo desde PHP 🐘</h1>";
    echo "<p>Conexión a MySQL exitosa ✅</p>";
} catch (PDOException $e) {
    echo "<h1>Error de conexión ❌</h1>";
    echo $e->getMessage();
}
