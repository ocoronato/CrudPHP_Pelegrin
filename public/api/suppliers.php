<?php
/**
 * API de Fornecedores
 * Endpoints para CRUD de fornecedores via AJAX
 */

session_start();

// Verificar autenticação
if (!isset($_SESSION['usuario_id'])) {
    http_response_code(401);
    echo json_encode(['erro' => 'Não autenticado']);
    exit;
}

header('Content-Type: application/json');

require_once __DIR__ . '/../../src/models/Supplier.php';

$usuario_id = $_SESSION['usuario_id'];
$action = $_GET['action'] ?? $_POST['action'] ?? '';
$supplier = new Supplier();

try {
    switch ($action) {
        case 'create':
            $supplier->usuario_id = $usuario_id;
            $supplier->nome = $_POST['nome'] ?? '';
            $supplier->email = $_POST['email'] ?? '';
            $supplier->telefone = $_POST['telefone'] ?? '';
            $supplier->endereco = $_POST['endereco'] ?? '';

            if (empty($supplier->nome)) {
                throw new Exception('Nome do fornecedor é obrigatório');
            }

            if ($supplier->create()) {
                echo json_encode(['sucesso' => true, 'mensagem' => 'Fornecedor criado com sucesso']);
            } else {
                throw new Exception('Erro ao criar fornecedor');
            }
            break;

        case 'read':
            $fornecedores = $supplier->getByUser($usuario_id);
            echo json_encode(['sucesso' => true, 'dados' => $fornecedores]);
            break;

        case 'getById':
            $id = $_GET['id'] ?? 0;
            $f = $supplier->getById($id);
            if ($f) {
                echo json_encode(['sucesso' => true, 'dados' => $f]);
            } else {
                throw new Exception('Fornecedor não encontrado');
            }
            break;

        case 'update':
            $supplier->id = $_POST['id'] ?? 0;
            $supplier->nome = $_POST['nome'] ?? '';
            $supplier->email = $_POST['email'] ?? '';
            $supplier->telefone = $_POST['telefone'] ?? '';
            $supplier->endereco = $_POST['endereco'] ?? '';

            if ($supplier->update()) {
                echo json_encode(['sucesso' => true, 'mensagem' => 'Fornecedor atualizado com sucesso']);
            } else {
                throw new Exception('Erro ao atualizar fornecedor');
            }
            break;

        case 'delete':
            $id = $_POST['id'] ?? 0;
            if ($supplier->delete($id)) {
                echo json_encode(['sucesso' => true, 'mensagem' => 'Fornecedor deletado com sucesso']);
            } else {
                throw new Exception('Erro ao deletar fornecedor');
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
