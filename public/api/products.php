<?php
/**
 * API de Produtos
 * Endpoints para CRUD de produtos via AJAX
 */

session_start();

// Verificar autenticação
if (!isset($_SESSION['usuario_id'])) {
    http_response_code(401);
    echo json_encode(['erro' => 'Não autenticado']);
    exit;
}

header('Content-Type: application/json');

require_once __DIR__ . '/../../src/models/Product.php';

$usuario_id = $_SESSION['usuario_id'];
$action = $_GET['action'] ?? $_POST['action'] ?? '';
$product = new Product();

try {
    switch ($action) {
        case 'create':
            $product->usuario_id = $usuario_id;
            $product->fornecedor_id = $_POST['fornecedor_id'] ?? 0;
            $product->nome = $_POST['nome'] ?? '';
            $product->descricao = $_POST['descricao'] ?? '';
            $product->preco = $_POST['preco'] ?? 0;
            $product->estoque = $_POST['estoque'] ?? 0;

            if (empty($product->nome) || empty($product->fornecedor_id) || $product->preco <= 0) {
                throw new Exception('Dados inválidos');
            }

            if ($product->create()) {
                echo json_encode(['sucesso' => true, 'mensagem' => 'Produto criado com sucesso']);
            } else {
                throw new Exception('Erro ao criar produto');
            }
            break;

        case 'read':
            $produtos = $product->getByUser($usuario_id);
            echo json_encode(['sucesso' => true, 'dados' => $produtos]);
            break;

        case 'available':
            // Produtos disponíveis para compra (exclui os do próprio usuário)
            $produtos = $product->getAvailable($usuario_id);
            echo json_encode(['sucesso' => true, 'dados' => $produtos]);
            break;

        case 'getById':
            $id = $_GET['id'] ?? 0;
            $p = $product->getById($id);
            if ($p) {
                echo json_encode(['sucesso' => true, 'dados' => $p]);
            } else {
                throw new Exception('Produto não encontrado');
            }
            break;

        case 'update':
            $product->id = $_POST['id'] ?? 0;
            $product->nome = $_POST['nome'] ?? '';
            $product->descricao = $_POST['descricao'] ?? '';
            $product->preco = $_POST['preco'] ?? 0;
            $product->estoque = $_POST['estoque'] ?? 0;
            $product->fornecedor_id = $_POST['fornecedor_id'] ?? 0;

            if ($product->update()) {
                echo json_encode(['sucesso' => true, 'mensagem' => 'Produto atualizado com sucesso']);
            } else {
                throw new Exception('Erro ao atualizar produto');
            }
            break;

        case 'delete':
            $id = $_POST['id'] ?? 0;
            if ($product->delete($id)) {
                echo json_encode(['sucesso' => true, 'mensagem' => 'Produto deletado com sucesso']);
            } else {
                throw new Exception('Erro ao deletar produto');
            }
            break;

        default:
            throw new Exception('Ação inválida');
    }
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode(['sucesso' => false, 'erro' => $e->getMessage()]);
}
?>
