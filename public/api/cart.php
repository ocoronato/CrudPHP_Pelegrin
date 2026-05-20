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
require_once __DIR__ . '/../../src/config/Database.php';

$usuario_id = $_SESSION['usuario_id'];
$action = $_GET['action'] ?? $_POST['action'] ?? '';
$cart = new Cart();
$product = new Product();

try {
    $carrinho_id = $cart->getOrCreate($usuario_id);

    switch ($action) {
        case 'add':
            $produto_id = $_POST['produto_id'] ?? 0;
            $quantidade = isset($_POST['quantidade']) ? max(1, intval($_POST['quantidade'])) : 1;
            $produtoInfo = $product->getById($produto_id);

            if (!$produtoInfo) {
                throw new Exception('Produto não encontrado');
            }

            if ($cart->addItem($carrinho_id, $produto_id, $produtoInfo['preco'], $quantidade)) {
                echo json_encode(['sucesso' => true, 'mensagem' => 'Produto adicionado ao carrinho']);
            } else {
                throw new Exception('Produto já está no carrinho');
            }
            break;

        case 'purchase':
            // Finalizar compra: verificar estoque e decrementar
            $db = Database::getInstance();
            try {
                $db->beginTransaction();
                $items = $cart->getItems($carrinho_id);
                if (empty($items)) {
                    throw new Exception('Carrinho vazio');
                }

                // Verificar estoque
                foreach ($items as $item) {
                    $p = $product->getById($item['produto_id']);
                    if (!$p) throw new Exception('Produto não encontrado: ' . $item['produto_id']);
                    if ($p['estoque'] < $item['quantidade']) {
                        throw new Exception('Estoque insuficiente para ' . $p['nome'] . ' (disponível: ' . $p['estoque'] . ')');
                    }
                }

                // Descontar estoque e remover itens do carrinho
                foreach ($items as $item) {
                    $stmt = $db->prepare('UPDATE produtos SET estoque = estoque - :q WHERE id = :id');
                    $stmt->bindParam(':q', $item['quantidade']);
                    $stmt->bindParam(':id', $item['produto_id']);
                    $stmt->execute();

                    // Remover item do carrinho
                    $stmt2 = $db->prepare('DELETE FROM carrinho_produtos WHERE id = :id');
                    $stmt2->bindParam(':id', $item['id']);
                    $stmt2->execute();
                }

                // Atualizar total do carrinho
                $cart->updateTotal($carrinho_id);
                $db->commit();

                echo json_encode(['sucesso' => true, 'mensagem' => 'Compra finalizada com sucesso']);
            } catch (Exception $e) {
                $db->rollBack();
                throw $e;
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
