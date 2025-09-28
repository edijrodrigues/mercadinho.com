<?php
session_start();
require_once __DIR__ . '/app/config/conexao.php';

$usuario = $_POST['usuario'] ?? '';
$senha = $_POST['senha'] ?? '';

if ($usuario && $senha) {
    $sql = "SELECT * FROM usuarios WHERE usuario = :usuario LIMIT 1";
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':usuario', $usuario);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($senha, $user['senha'])) {
        $_SESSION['logado'] = true;
        $_SESSION['usuario'] = $user['usuario'];
        header('LOCATION: home.php');
        exit();
    } else {
        $_SESSION['erro'] = "Preencha todos os campos.";
        header("LOCATION: index.php");
        exit();
    }
    }
    ?>