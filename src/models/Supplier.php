<?php
/**
 * Modelo: Fornecedor
 * Gerencia cadastro e operações com fornecedores
 */

require_once __DIR__ . '/../config/Database.php';

class Supplier {
    private $table = 'fornecedores';
    private $conn;

    public $id;
    public $usuario_id;
    public $nome;
    public $email;
    public $telefone;
    public $endereco;

    /**
     * Construtor
     */
    public function __construct() {
        $this->conn = Database::getInstance();
    }

    /**
     * Criar novo fornecedor
     */
    public function create() {
        $query = "INSERT INTO " . $this->table . "
                  SET usuario_id = :usuario_id,
                      nome = :nome,
                      email = :email,
                      telefone = :telefone,
                      endereco = :endereco";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':usuario_id', $this->usuario_id);
        $stmt->bindParam(':nome', $this->nome);
        $stmt->bindParam(':email', $this->email);
        $stmt->bindParam(':telefone', $this->telefone);
        $stmt->bindParam(':endereco', $this->endereco);

        return $stmt->execute();
    }

    /**
     * Obter todos os fornecedores do usuário
     */
    public function getByUser($usuario_id) {
        $query = "SELECT * FROM " . $this->table . "
                  WHERE usuario_id = :usuario_id
                  ORDER BY nome ASC";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':usuario_id', $usuario_id);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Obter fornecedor por ID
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
     * Atualizar fornecedor
     */
    public function update() {
        $query = "UPDATE " . $this->table . "
                  SET nome = :nome,
                      email = :email,
                      telefone = :telefone,
                      endereco = :endereco
                  WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':id', $this->id);
        $stmt->bindParam(':nome', $this->nome);
        $stmt->bindParam(':email', $this->email);
        $stmt->bindParam(':telefone', $this->telefone);
        $stmt->bindParam(':endereco', $this->endereco);

        return $stmt->execute();
    }

    /**
     * Deletar fornecedor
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
