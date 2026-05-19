<?php
/**
 * Modelo: Usuário
 * Gerencia registro, login e autenticação de usuários
 */

require_once __DIR__ . '/../config/Database.php';

class User {
    private $table = 'usuarios';
    private $conn;

    public $id;
    public $nome;
    public $email;
    public $senha;

    /**
     * Construtor
     */
    public function __construct() {
        $this->conn = Database::getInstance();
    }

    /**
     * Registrar novo usuário
     */
    public function register() {
        // Hash da senha com SHA256
        $senha_hash = hash('sha256', $this->senha);

        $query = "INSERT INTO " . $this->table . "
                  SET nome = :nome,
                      email = :email,
                      senha = :senha";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':nome', $this->nome);
        $stmt->bindParam(':email', $this->email);
        $stmt->bindParam(':senha', $senha_hash);

        return $stmt->execute();
    }

    /**
     * Autenticar usuário
     */
    public function login() {
        $query = "SELECT id, nome, email, senha 
                  FROM " . $this->table . "
                  WHERE email = :email";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':email', $this->email);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // Verificar senha com hash SHA256
            if (hash('sha256', $this->senha) === $row['senha']) {
                $this->id = $row['id'];
                $this->nome = $row['nome'];
                $this->email = $row['email'];
                return true;
            }
        }

        return false;
    }

    /**
     * Verificar se email já existe
     */
    public function emailExists() {
        $query = "SELECT id FROM " . $this->table . "
                  WHERE email = :email";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':email', $this->email);
        $stmt->execute();

        return $stmt->rowCount() > 0;
    }

    /**
     * Obter usuário por ID
     */
    public function getById($id) {
        $query = "SELECT id, nome, email, data_criacao 
                  FROM " . $this->table . "
                  WHERE id = :id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>
