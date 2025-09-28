<?php session_start(); ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Mercadinho</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">
    <div class="bg-white p-8 rounded-xl shadow-md w-96">
        <h2 class="text-2xl font-bold mb-6 text-center">Acesso ao Sistema</h2>"

        <?php if(isset($_SESSION['ERRO'])): ?>
            <div class="bg-red-100 text-red-700 p-2 mb-4 rounded">
                <?= $_SESSION['erro']; unset($_SESSION['erro']); ?>
            </div>
            <?php endif; ?>
            <form action="login.php" method="POST" class="space-y-4">
                <div>
                    <label class="block mb-1">Usuário</label>
                    <input rype="text" name="usuario" required class="w-full border rounded-lg px-3 py-2">
                </div>
                <div>
                    <label class="block mb-1">Senha</label>
                    <input type="password" name="senha" required class="w-full border rounded-lg px-3 py-2">
                </div>
                <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition">Entrar</button>
            </form>
    </div>
</body>
</html>