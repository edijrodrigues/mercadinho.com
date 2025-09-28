<?php
session_start();
if (!isset($_SESSION['logado'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - Mercadinho</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h1 class="text-2xl font-bold">Bem-vindo, <?= $_SESSION['usuario']; ?>!</h1>
        <p class="mt-2">Você esta logado no sistema mercadinho.</p>
        <a href="logout.php" class="inline-block mt-4 bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600 transition">Sair</a>"
    </div>
</body>
</html>