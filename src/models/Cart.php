<?php
/**
 * Modelo: Carrinho
 * Gerencia operações com o carrinho de compras
 */

require_once __DIR__ . '/../config/Database.php';

class Cart {
    private $table = 'carrinhos';
    private $items_table = 'carrinho_produtos';
    private $conn;

    public $id;
    public $usuario_id;
    public $valor_total;

    /**
     * Construtor
     */
    public function __construct() {
        $this->conn = Database::getInstance();
    }

    /**
     * Criar/obter carrinho do usuário
     */
    public function getOrCreate($usuario_id) {
        // Verificar se já existe carrinho
        $query = "SELECT id, valor_total FROM " . $this->table . "
                  WHERE usuario_id = :usuario_id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':usuario_id', $usuario_id);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            $this->id = $row['id'];
            $this->usuario_id = $usuario_id;
            $this->valor_total = $row['valor_total'];
            return $this->id;
        }

        // Criar novo carrinho
        $query = "INSERT INTO " . $this->table . "
                  SET usuario_id = :usuario_id,
                      valor_total = 0";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':usuario_id', $usuario_id);
        $stmt->execute();

        $this->id = $this->conn->lastInsertId();
        $this->usuario_id = $usuario_id;
        $this->valor_total = 0;

        return $this->id;
    }

    /**
     * Adicionar produto ao carrinho
     */
    public function addItem($carrinho_id, $produto_id, $preco_unitario, $quantidade = 1) {
        // Verificar se produto já está no carrinho
        $query = "SELECT id FROM " . $this->items_table . "
                  WHERE carrinho_id = :carrinho_id 
                  AND produto_id = :produto_id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':carrinho_id', $carrinho_id);
        $stmt->bindParam(':produto_id', $produto_id);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            // Atualizar quantidade somando
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            $itemId = $row['id'];
            $query = "UPDATE " . $this->items_table . " SET quantidade = quantidade + :quantidade WHERE id = :id";
            $upd = $this->conn->prepare($query);
            $upd->bindParam(':quantidade', $quantidade);
            $upd->bindParam(':id', $itemId);
            if ($upd->execute()) {
                $this->updateTotal($carrinho_id);
                return true;
            }
            return false;
        }

        // Adicionar novo item com a quantidade fornecida
        $query = "INSERT INTO " . $this->items_table . "
                  SET carrinho_id = :carrinho_id,
                      produto_id = :produto_id,
                      quantidade = :quantidade,
                      preco_unitario = :preco_unitario";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':carrinho_id', $carrinho_id);
        $stmt->bindParam(':produto_id', $produto_id);
        $stmt->bindParam(':quantidade', $quantidade);
        $stmt->bindParam(':preco_unitario', $preco_unitario);

        if ($stmt->execute()) {
            $this->updateTotal($carrinho_id);
            return true;
        }

        return false;
    }

    /**
     * Obter itens do carrinho
     */
    public function getItems($carrinho_id) {
        $query = "SELECT cp.id, cp.produto_id, cp.quantidade, cp.preco_unitario,
                         p.nome, p.descricao
                  FROM " . $this->items_table . " cp
                  JOIN produtos p ON cp.produto_id = p.id
                  WHERE cp.carrinho_id = :carrinho_id
                  ORDER BY p.nome ASC";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':carrinho_id', $carrinho_id);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Remover item do carrinho
     */
    public function removeItem($item_id, $carrinho_id) {
        $query = "DELETE FROM " . $this->items_table . "
                  WHERE id = :id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $item_id);

        if ($stmt->execute()) {
            $this->updateTotal($carrinho_id);
            return true;
        }

        return false;
    }

    /**
     * Atualizar valor total do carrinho
     */
    public function updateTotal($carrinho_id) {
        $query = "SELECT SUM(quantidade * preco_unitario) as total
                  FROM " . $this->items_table . "
                  WHERE carrinho_id = :carrinho_id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':carrinho_id', $carrinho_id);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        $total = $row['total'] ?? 0;

        // Atualizar no banco
        $query = "UPDATE " . $this->table . "
                  SET valor_total = :valor_total
                  WHERE id = :id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':valor_total', $total);
        $stmt->bindParam(':id', $carrinho_id);

        return $stmt->execute();
    }

    /**
     * Limpar carrinho
     */
    public function clear($carrinho_id) {
        $query = "DELETE FROM " . $this->items_table . "
                  WHERE carrinho_id = :carrinho_id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':carrinho_id', $carrinho_id);

        if ($stmt->execute()) {
            $this->updateTotal($carrinho_id);
            return true;
        }

        return false;
    }

    /**
     * Contar itens no carrinho
     */
    public function countItems($carrinho_id) {
        $query = "SELECT COUNT(*) as total FROM " . $this->items_table . "
                  WHERE carrinho_id = :carrinho_id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':carrinho_id', $carrinho_id);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'];
    }
}
?>
