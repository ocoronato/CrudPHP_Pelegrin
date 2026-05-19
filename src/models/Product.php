<?php
/**
 * Modelo: Produto
 * Gerencia cadastro e operações com produtos
 */

require_once __DIR__ . '/../config/Database.php';

class Product {
    private $table = 'produtos';
    private $conn;

    public $id;
    public $usuario_id;
    public $fornecedor_id;
    public $nome;
    public $descricao;
    public $preco;
    public $estoque;

    /**
     * Construtor
     */
    public function __construct() {
        $this->conn = Database::getInstance();
    }

    /**
     * Criar novo produto
     */
    public function create() {
        $query = "INSERT INTO " . $this->table . "
                  SET usuario_id = :usuario_id,
                      fornecedor_id = :fornecedor_id,
                      nome = :nome,
                      descricao = :descricao,
                      preco = :preco,
                      estoque = :estoque";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':usuario_id', $this->usuario_id);
        $stmt->bindParam(':fornecedor_id', $this->fornecedor_id);
        $stmt->bindParam(':nome', $this->nome);
        $stmt->bindParam(':descricao', $this->descricao);
        $stmt->bindParam(':preco', $this->preco);
        $stmt->bindParam(':estoque', $this->estoque);

        return $stmt->execute();
    }

    /**
     * Obter todos os produtos do usuário
     */
    public function getByUser($usuario_id) {
        $query = "SELECT p.*, f.nome as fornecedor_nome 
                  FROM " . $this->table . " p
                  LEFT JOIN fornecedores f ON p.fornecedor_id = f.id
                  WHERE p.usuario_id = :usuario_id
                  ORDER BY p.nome ASC";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':usuario_id', $usuario_id);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Obter produtos disponíveis para carinho (todos exceto do próprio usuário)
     */
    public function getAvailable($usuario_id) {
        $query = "SELECT p.*, f.nome as fornecedor_nome, u.nome as usuario_nome
                  FROM " . $this->table . " p
                  LEFT JOIN fornecedores f ON p.fornecedor_id = f.id
                  LEFT JOIN usuarios u ON p.usuario_id = u.id
                  WHERE p.usuario_id != :usuario_id AND p.estoque > 0
                  ORDER BY p.nome ASC";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':usuario_id', $usuario_id);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Obter produto por ID
     */
    public function getById($id) {
        $query = "SELECT * FROM " . $this->table . "
                  WHERE id = :id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Atualizar produto
     */
    public function update() {
        $query = "UPDATE " . $this->table . "
                  SET nome = :nome,
                      descricao = :descricao,
                      preco = :preco,
                      estoque = :estoque,
                      fornecedor_id = :fornecedor_id
                  WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':id', $this->id);
        $stmt->bindParam(':nome', $this->nome);
        $stmt->bindParam(':descricao', $this->descricao);
        $stmt->bindParam(':preco', $this->preco);
        $stmt->bindParam(':estoque', $this->estoque);
        $stmt->bindParam(':fornecedor_id', $this->fornecedor_id);

        return $stmt->execute();
    }

    /**
     * Deletar produto
     */
    public function delete($id) {
        $query = "DELETE FROM " . $this->table . "
                  WHERE id = :id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);

        return $stmt->execute();
    }
}
?>
