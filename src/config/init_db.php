<?php
/**
 * Script de Inicialização e Criação do Banco de Dados
 * Cria automaticamente as tabelas necessárias
 */

$host = 'localhost';
$username = 'root';
$password = '';
$db_name = 'trab_pelegrin';

try {
    // Conectar sem especificar banco de dados
    $conn = new PDO("mysql:host=$host", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Criar banco de dados
    $conn->exec("CREATE DATABASE IF NOT EXISTS $db_name CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "✓ Banco de dados criado/verificado.\n";

    // Conectar ao banco de dados
    $conn = new PDO("mysql:host=$host;dbname=$db_name", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // ========================================
    // Tabela: Usuários
    // ========================================
    $sql_usuarios = "CREATE TABLE IF NOT EXISTS usuarios (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nome VARCHAR(100) NOT NULL,
        email VARCHAR(100) UNIQUE NOT NULL,
        senha VARCHAR(64) NOT NULL,
        data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        data_atualizacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE utf8mb4_unicode_ci";

    $conn->exec($sql_usuarios);
    echo "✓ Tabela 'usuarios' criada/verificada.\n";

    // ========================================
    // Tabela: Fornecedores
    // ========================================
    $sql_fornecedores = "CREATE TABLE IF NOT EXISTS fornecedores (
        id INT AUTO_INCREMENT PRIMARY KEY,
        usuario_id INT NOT NULL,
        nome VARCHAR(100) NOT NULL,
        email VARCHAR(100),
        telefone VARCHAR(20),
        endereco VARCHAR(255),
        data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        data_atualizacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE utf8mb4_unicode_ci";

    $conn->exec($sql_fornecedores);
    echo "✓ Tabela 'fornecedores' criada/verificada.\n";

    // ========================================
    // Tabela: Produtos
    // ========================================
    $sql_produtos = "CREATE TABLE IF NOT EXISTS produtos (
        id INT AUTO_INCREMENT PRIMARY KEY,
        usuario_id INT NOT NULL,
        fornecedor_id INT NOT NULL,
        nome VARCHAR(150) NOT NULL,
        descricao TEXT,
        preco DECIMAL(10, 2) NOT NULL,
        estoque INT DEFAULT 0,
        data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        data_atualizacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
        FOREIGN KEY (fornecedor_id) REFERENCES fornecedores(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE utf8mb4_unicode_ci";

    $conn->exec($sql_produtos);
    echo "✓ Tabela 'produtos' criada/verificada.\n";

    // ========================================
    // Tabela: Carrinhos
    // ========================================
    $sql_carrinhos = "CREATE TABLE IF NOT EXISTS carrinhos (
        id INT AUTO_INCREMENT PRIMARY KEY,
        usuario_id INT NOT NULL,
        valor_total DECIMAL(10, 2) DEFAULT 0,
        data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        data_atualizacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
        UNIQUE KEY usuario_id (usuario_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE utf8mb4_unicode_ci";

    $conn->exec($sql_carrinhos);
    echo "✓ Tabela 'carrinhos' criada/verificada.\n";

    // ========================================
    // Tabela: Itens do Carrinho
    // ========================================
    $sql_carrinho_produtos = "CREATE TABLE IF NOT EXISTS carrinho_produtos (
        id INT AUTO_INCREMENT PRIMARY KEY,
        carrinho_id INT NOT NULL,
        produto_id INT NOT NULL,
        quantidade INT DEFAULT 1,
        preco_unitario DECIMAL(10, 2) NOT NULL,
        data_adicao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (carrinho_id) REFERENCES carrinhos(id) ON DELETE CASCADE,
        FOREIGN KEY (produto_id) REFERENCES produtos(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE utf8mb4_unicode_ci";

    $conn->exec($sql_carrinho_produtos);
    echo "✓ Tabela 'carrinho_produtos' criada/verificada.\n";

    echo "\n✓ Banco de dados inicializado com sucesso!\n";

} catch (PDOException $e) {
    echo "✗ Erro: " . $e->getMessage() . "\n";
    exit(1);
}
?>
