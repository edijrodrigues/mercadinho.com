<?php
$host = 'localhost';
$dbname = 'mercadinho_v2';
$username = 'root';
$password = '';

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Conexão ao banco de dados $dbname realizada com sucesso";
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}