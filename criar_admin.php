<?php
// Ajuste o caminho do require conforme a localização do conexao.php
require_once __DIR__ . '/app/config/conexao.php';

try {
    $nome  = 'Administrador';
    $email = 'admin@local.test';
    $senha_plain = '1234'; // troque para a senha desejada
    $nivel = 'admin';
    $status = 'ativo';

    // gerar hash seguro da senha
    $senha_hash = password_hash($senha_plain, PASSWORD_DEFAULT);

    $sql = "INSERT INTO usuarios (nome, email, senha, nivel, status) 
            VALUES (:nome, :email, :senha, :nivel, :status)";
    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ':nome' => $nome,
        ':email' => $email,
        ':senha' => $senha_hash,
        ':nivel' => $nivel,
        ':status' => $status
    ]);

    echo "Usuário criado com sucesso. ID: " . $conn->lastInsertId() . PHP_EOL;

} catch (PDOException $e) {
    echo "Erro: " . $e->getMessage() . PHP_EOL;
}
