<?php
/**
 * API de Carrinho
 * Endpoints para gerenciar carrinho de compras via AJAX
 */

session_start();

// Verificar autenticação
if (!isset($_SESSION['usuario_id'])) {
    http_response_code(401);
    echo json_encode(['erro' => 'Não autenticado']);
    exit;
}

header('Content-Type: application/json');

require_once __DIR__ . '/../../src/models/Cart.php';
require_once __DIR__ . '/../../src/models/Product.php';

$usuario_id = $_SESSION['usuario_id'];
$action = $_GET['action'] ?? $_POST['action'] ?? '';
$cart = new Cart();
$product = new Product();

try {
    $carrinho_id = $cart->getOrCreate($usuario_id);

    switch ($action) {
        case 'add':
            $produto_id = $_POST['produto_id'] ?? 0;
            $produtoInfo = $product->getById($produto_id);

            if (!$produtoInfo) {
                throw new Exception('Produto não encontrado');
            }

            if ($cart->addItem($carrinho_id, $produto_id, $produtoInfo['preco'])) {
                echo json_encode(['sucesso' => true, 'mensagem' => 'Produto adicionado ao carrinho']);
            } else {
                throw new Exception('Produto já está no carrinho');
            }
            break;

        case 'remove':
            $item_id = $_POST['item_id'] ?? 0;
            if ($cart->removeItem($item_id, $carrinho_id)) {
                echo json_encode(['sucesso' => true, 'mensagem' => 'Produto removido do carrinho']);
            } else {
                throw new Exception('Erro ao remover produto');
            }
            break;

        case 'clear':
            if ($cart->clear($carrinho_id)) {
                echo json_encode(['sucesso' => true, 'mensagem' => 'Carrinho limpo com sucesso']);
            } else {
                throw new Exception('Erro ao limpar carrinho');
            }
            break;

        case 'get':
            $items = $cart->getItems($carrinho_id);
            $total = 0;
            foreach ($items as $item) {
                $total += $item['quantidade'] * $item['preco_unitario'];
            }
            echo json_encode([
                'sucesso' => true,
                'items' => $items,
                'total' => $total,
                'quantidade' => count($items)
            ]);
            break;

        default:
            throw new Exception('Ação inválida');
    }
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode(['sucesso' => false, 'erro' => $e->getMessage()]);
}
?>
