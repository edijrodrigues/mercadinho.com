id INT AUTO_INCREMENT PRIMARY KEY,
nome VARCHAR(100) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_0900_as_ci' NOT NULL COMMENT 'Nome do usuario',
email VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_0900_as_ci' NOT NULL UNIQUE COMMENT 'Email do usuario.',
senha VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_0900_as_ci' NOT NULL COMMENT 'Senha do usuario',
nivel ENUM('vendedor', 'fiscal', 'suporte', 'admin') DEFAULT 'vendedor',
status ENUM('ativo', 'inativo') DEFAULT 'ativo',
criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP