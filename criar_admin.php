<?php
// criar_admin.php
require_once __DIR__ . '/config/conexao.php'; // ajuste o caminho se necessário

try {
    $nome  = 'Administrador';
    $email = 'admin@local.test';
    $senha_plain = '1234'; // troque para a senha que quiser
    $nivel = 'admin';
    $status = 'ativo';

    // gerar hash seguro
    $senha_hash = password_hash($senha_plain, PASSWORD_DEFAULT);

    $sql = "INSERT INTO usuarios (nome, email, senha, nivel, status) 
            VALUES (:nome, :email, :senha, :nivel, :status)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':nome' => $nome,
        ':email' => $email,
        ':senha' => $senha_hash,
        ':nivel' => $nivel,
        ':status' => $status
    ]);

    echo "Usuário criado com sucesso. ID: " . $pdo->lastInsertId() . PHP_EOL;

} catch (PDOException $e) {
    // mensagem amigável e a real para debug se necessário
    echo "Erro: " . $e->getMessage() . PHP_EOL;
}
