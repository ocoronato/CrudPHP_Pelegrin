<?php
/**
 * Dashboard - Página Principal após Login
 */

session_start();

// Verificar se usuário está autenticado
if (!isset($_SESSION['usuario_id'])) {
    header('Location: /');
    exit;
}

require_once __DIR__ . '/../src/models/User.php';
require_once __DIR__ . '/../src/models/Product.php';
require_once __DIR__ . '/../src/models/Supplier.php';
require_once __DIR__ . '/../src/models/Cart.php';

$usuario_id = $_SESSION['usuario_id'];
$usuario_nome = $_SESSION['usuario_nome'];

// Obter dados do usuário
$user = new User();
$userData = $user->getById($usuario_id);

// Obter dados para exibição
$productModel = new Product();
$supplierModel = new Supplier();
$cartModel = new Cart();

$meusProdutos = $productModel->getByUser($usuario_id);
$meusFornecedores = $supplierModel->getByUser($usuario_id);
$produtosDisponiveis = $productModel->getAvailable($usuario_id);

// Carrinho do usuário
$carrinhoId = $cartModel->getOrCreate($usuario_id);
$itensCarrinho = $cartModel->getItems($carrinhoId);
$totalItens = $cartModel->countItems($carrinhoId);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Gestão de Produtos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="/css/style.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .navbar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }
        .nav-link {
            color: white !important;
            font-weight: 500;
            transition: all 0.3s;
        }
        .nav-link:hover, .nav-link.active {
            color: #ffd700 !important;
        }
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.15);
        }
        .card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 10px 10px 0 0;
            padding: 15px;
            font-weight: 600;
        }
        .tab-content {
            display: none;
        }
        .tab-content.active {
            display: block;
        }
        .badge-primary {
            background: #667eea;
        }
        .btn-primary {
            background: #667eea;
            border: none;
        }
        .btn-primary:hover {
            background: #764ba2;
        }
        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: #999;
        }
        .empty-state i {
            font-size: 3em;
            margin-bottom: 15px;
            opacity: 0.5;
        }
        .product-item {
            padding: 15px;
            border: 1px solid #eee;
            border-radius: 5px;
            margin-bottom: 10px;
            transition: all 0.3s;
        }
        .product-item:hover {
            background-color: #f8f9fa;
            border-color: #667eea;
        }
        .product-price {
            font-size: 1.5em;
            color: #667eea;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">🛍️ Gestão de Produtos</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link tab-link" href="#" onclick="switchTab('dashboard', event)">
                            <i class="bi bi-house"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link tab-link" href="#" onclick="switchTab('produtos', event)">
                            <i class="bi bi-box"></i> Meus Produtos
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link tab-link" href="#" onclick="switchTab('fornecedores', event)">
                            <i class="bi bi-truck"></i> Fornecedores
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link tab-link" href="#" onclick="switchTab('compras', event)">
                            <i class="bi bi-shop"></i> Comprar
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link tab-link position-relative" href="#" onclick="switchTab('carrinho', event)">
                            <i class="bi bi-cart"></i> Carrinho
                            <?php if ($totalItens > 0): ?>
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                    <?php echo $totalItens; ?>
                                </span>
                            <?php endif; ?>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#" onclick="logout(event)">
                            <i class="bi bi-box-arrow-right"></i> Sair
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid p-4">
        <!-- Dashboard Tab -->
        <div id="dashboard-tab" class="tab-content active">
            <div class="row">
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body text-center">
                            <i class="bi bi-box" style="font-size: 2.5em; color: #667eea;"></i>
                            <h3 class="mt-3"><?php echo count($meusProdutos); ?></h3>
                            <p>Produtos Cadastrados</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body text-center">
                            <i class="bi bi-truck" style="font-size: 2.5em; color: #667eea;"></i>
                            <h3 class="mt-3"><?php echo count($meusFornecedores); ?></h3>
                            <p>Fornecedores</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body text-center">
                            <i class="bi bi-cart" style="font-size: 2.5em; color: #667eea;"></i>
                            <h3 class="mt-3"><?php echo $totalItens; ?></h3>
                            <p>Itens no Carrinho</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mt-4">
                <div class="card-header">
                    <i class="bi bi-person"></i> Informações do Usuário
                </div>
                <div class="card-body">
                    <p><strong>Nome:</strong> <?php echo htmlspecialchars($userData['nome']); ?></p>
                    <p><strong>Email:</strong> <?php echo htmlspecialchars($userData['email']); ?></p>
                    <p><strong>Membro desde:</strong> <?php echo date('d/m/Y H:i', strtotime($userData['data_criacao'])); ?></p>
                </div>
            </div>
        </div>

        <!-- Produtos Tab -->
        <div id="produtos-tab" class="tab-content">
            <div class="card">
                <div class="card-header">
                    <i class="bi bi-plus-circle"></i> Adicionar Novo Produto
                </div>
                <div class="card-body">
                    <form id="formProduto" onsubmit="salvarProduto(event)">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="produtoNome" class="form-label">Nome do Produto</label>
                                <input type="text" class="form-control" id="produtoNome" name="nome" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="produtoFornecedor" class="form-label">Fornecedor</label>
                                <select class="form-control" id="produtoFornecedor" name="fornecedor_id" required>
                                    <option value="">Selecione um fornecedor</option>
                                    <?php foreach ($meusFornecedores as $fornecedor): ?>
                                        <option value="<?php echo $fornecedor['id']; ?>">
                                            <?php echo htmlspecialchars($fornecedor['nome']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="produtoPreco" class="form-label">Preço (R$)</label>
                                <input type="number" class="form-control" id="produtoPreco" name="preco" min="0.01" step="0.01" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="produtoEstoque" class="form-label">Estoque</label>
                                <input type="number" class="form-control" id="produtoEstoque" name="estoque" min="0" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label>&nbsp;</label>
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="bi bi-check-circle"></i> Salvar Produto
                                </button>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="produtoDescricao" class="form-label">Descrição</label>
                            <textarea class="form-control" id="produtoDescricao" name="descricao" rows="3"></textarea>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card mt-4">
                <div class="card-header">
                    <i class="bi bi-list"></i> Meus Produtos
                </div>
                <div class="card-body">
                    <?php if (empty($meusProdutos)): ?>
                        <div class="empty-state">
                            <i class="bi bi-inbox"></i>
                            <p>Nenhum produto cadastrado ainda</p>
                        </div>
                    <?php else: ?>
                        <div id="listaProdutos">
                            <?php foreach ($meusProdutos as $produto): ?>
                                <div class="product-item">
                                    <div class="row align-items-center">
                                        <div class="col-md-8">
                                            <h5><?php echo htmlspecialchars($produto['nome']); ?></h5>
                                            <small class="text-muted">
                                                Fornecedor: <?php echo htmlspecialchars($produto['fornecedor_nome'] ?? 'N/A'); ?>
                                            </small>
                                            <p class="mt-2"><?php echo htmlspecialchars($produto['descricao'] ?? ''); ?></p>
                                        </div>
                                        <div class="col-md-4 text-end">
                                            <div class="product-price">R$ <?php echo number_format($produto['preco'], 2, ',', '.'); ?></div>
                                            <small class="text-muted">Estoque: <?php echo $produto['estoque']; ?> un.</small>
                                            <br>
                                            <button class="btn btn-sm btn-warning mt-2" onclick="editarProduto(<?php echo $produto['id']; ?>)">
                                                <i class="bi bi-pencil"></i> Editar
                                            </button>
                                            <button class="btn btn-sm btn-danger mt-2" onclick="deletarProduto(<?php echo $produto['id']; ?>)">
                                                <i class="bi bi-trash"></i> Deletar
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Fornecedores Tab -->
        <div id="fornecedores-tab" class="tab-content">
            <div class="card">
                <div class="card-header">
                    <i class="bi bi-plus-circle"></i> Adicionar Novo Fornecedor
                </div>
                <div class="card-body">
                    <form id="formFornecedor" onsubmit="salvarFornecedor(event)">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="fornecedorNome" class="form-label">Nome do Fornecedor</label>
                                <input type="text" class="form-control" id="fornecedorNome" name="nome" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="fornecedorEmail" class="form-label">Email</label>
                                <input type="email" class="form-control" id="fornecedorEmail" name="email">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="fornecedorTelefone" class="form-label">Telefone</label>
                                <input type="text" class="form-control" id="fornecedorTelefone" name="telefone">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>&nbsp;</label>
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="bi bi-check-circle"></i> Salvar Fornecedor
                                </button>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="fornecedorEndereco" class="form-label">Endereço</label>
                            <input type="text" class="form-control" id="fornecedorEndereco" name="endereco">
                        </div>
                    </form>
                </div>
            </div>

            <div class="card mt-4">
                <div class="card-header">
                    <i class="bi bi-list"></i> Meus Fornecedores
                </div>
                <div class="card-body">
                    <?php if (empty($meusFornecedores)): ?>
                        <div class="empty-state">
                            <i class="bi bi-inbox"></i>
                            <p>Nenhum fornecedor cadastrado ainda</p>
                        </div>
                    <?php else: ?>
                        <div id="listaFornecedores">
                            <?php foreach ($meusFornecedores as $fornecedor): ?>
                                <div class="product-item">
                                    <h5><?php echo htmlspecialchars($fornecedor['nome']); ?></h5>
                                    <p class="mb-2">
                                        <strong>Email:</strong> <?php echo htmlspecialchars($fornecedor['email'] ?? 'N/A'); ?><br>
                                        <strong>Telefone:</strong> <?php echo htmlspecialchars($fornecedor['telefone'] ?? 'N/A'); ?><br>
                                        <strong>Endereço:</strong> <?php echo htmlspecialchars($fornecedor['endereco'] ?? 'N/A'); ?>
                                    </p>
                                    <button class="btn btn-sm btn-warning" onclick="editarFornecedor(<?php echo $fornecedor['id']; ?>)">
                                        <i class="bi bi-pencil"></i> Editar
                                    </button>
                                    <button class="btn btn-sm btn-danger" onclick="deletarFornecedor(<?php echo $fornecedor['id']; ?>)">
                                        <i class="bi bi-trash"></i> Deletar
                                    </button>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Compras Tab -->
        <div id="compras-tab" class="tab-content">
            <div class="card">
                <div class="card-header">
                    <i class="bi bi-shop"></i> Produtos Disponíveis para Compra
                </div>
                <div class="card-body">
                    <?php if (empty($produtosDisponiveis)): ?>
                        <div class="empty-state">
                            <i class="bi bi-inbox"></i>
                            <p>Nenhum produto disponível para compra no momento</p>
                        </div>
                    <?php else: ?>
                        <form id="formCompra" onsubmit="adicionarAoCarrinho(event)">
                            <div id="listaProdutosDisponiveis">
                                <?php foreach ($produtosDisponiveis as $produto): ?>
                                    <div class="product-item">
                                        <div class="row align-items-center">
                                            <div class="col-md-1">
                                                <input type="checkbox" class="form-check-input" name="produtos" value="<?php echo $produto['id']; ?>" data-preco="<?php echo $produto['preco']; ?>">
                                            </div>
                                            <div class="col-md-7">
                                                <h5><?php echo htmlspecialchars($produto['nome']); ?></h5>
                                                <small class="text-muted">
                                                    Vendedor: <?php echo htmlspecialchars($produto['usuario_nome']); ?> | 
                                                    Fornecedor: <?php echo htmlspecialchars($produto['fornecedor_nome'] ?? 'N/A'); ?>
                                                </small>
                                                <p class="mt-2"><?php echo htmlspecialchars($produto['descricao'] ?? ''); ?></p>
                                            </div>
                                            <div class="col-md-4 text-end">
                                                <div class="product-price">R$ <?php echo number_format($produto['preco'], 2, ',', '.'); ?></div>
                                                <small class="text-muted">Disponível: <?php echo $produto['estoque']; ?> un.</small>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <div class="mt-4">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="bi bi-cart-plus"></i> Adicionar ao Carrinho
                                </button>
                                <p class="mt-3"><small class="text-muted">Selecione pelo menos um produto e clique em "Adicionar ao Carrinho"</small></p>
                            </div>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Carrinho Tab -->
        <div id="carrinho-tab" class="tab-content">
            <div class="card">
                <div class="card-header">
                    <i class="bi bi-cart"></i> Meu Carrinho de Compras
                </div>
                <div class="card-body">
                    <?php if (empty($itensCarrinho)): ?>
                        <div class="empty-state">
                            <i class="bi bi-cart-x"></i>
                            <p>Seu carrinho está vazio</p>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Produto</th>
                                        <th>Preço Unitário</th>
                                        <th>Quantidade</th>
                                        <th>Subtotal</th>
                                        <th>Ação</th>
                                    </tr>
                                </thead>
                                <tbody id="tabelaCarrinho">
                                    <?php foreach ($itensCarrinho as $item): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($item['nome']); ?></td>
                                            <td>R$ <?php echo number_format($item['preco_unitario'], 2, ',', '.'); ?></td>
                                            <td><?php echo $item['quantidade']; ?></td>
                                            <td>R$ <?php echo number_format($item['quantidade'] * $item['preco_unitario'], 2, ',', '.'); ?></td>
                                            <td>
                                                <button class="btn btn-sm btn-danger" onclick="removerDoCarrinho(<?php echo $item['id']; ?>)">
                                                    <i class="bi bi-trash"></i> Remover
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                        <div class="row mt-4">
                            <div class="col-md-8"></div>
                            <div class="col-md-4">
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <h5 class="card-title">Resumo</h5>
                                        <p class="mb-2">
                                            <strong>Total de Itens:</strong> <?php echo $totalItens; ?>
                                        </p>
                                        <p class="mb-2">
                                            <strong>Valor Total:</strong> 
                                            <span id="valorTotal" class="product-price">
                                                R$ <?php 
                                                    $total = 0;
                                                    foreach ($itensCarrinho as $item) {
                                                        $total += $item['quantidade'] * $item['preco_unitario'];
                                                    }
                                                    echo number_format($total, 2, ',', '.');
                                                ?>
                                            </span>
                                        </p>
                                        <button class="btn btn-success w-100 mt-3">
                                            <i class="bi bi-check-circle"></i> Finalizar Compra
                                        </button>
                                        <button class="btn btn-secondary w-100 mt-2" onclick="limparCarrinho()">
                                            <i class="bi bi-trash"></i> Limpar Carrinho
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/js/main.js"></script>
    <script>
        // Variáveis globais
        const CARRINHO_ID = <?php echo $carrinhoId; ?>;
        const USUARIO_ID = <?php echo $usuario_id; ?>;

        function switchTab(tabName, event) {
            event.preventDefault();
            
            // Ocultar todas as abas
            document.querySelectorAll('.tab-content').forEach(tab => {
                tab.classList.remove('active');
            });
            
            // Remover classe active de todos os links
            document.querySelectorAll('.tab-link').forEach(link => {
                link.classList.remove('active');
            });
            
            // Mostrar aba selecionada
            const tabId = tabName + '-tab';
            const tabElement = document.getElementById(tabId);
            if (tabElement) {
                tabElement.classList.add('active');
            }
            
            // Adicionar classe active ao link clicado
            event.target.closest('.tab-link').classList.add('active');
        }

        function logout(event) {
            event.preventDefault();
            if (confirm('Tem certeza que deseja sair?')) {
                window.location.href = '/api/logout.php';
            }
        }

        function salvarProduto(event) {
            event.preventDefault();
            alert('Funcionalidade de AJAX para salvar produto será implementada');
        }

        function salvarFornecedor(event) {
            event.preventDefault();
            alert('Funcionalidade de AJAX para salvar fornecedor será implementada');
        }

        function adicionarAoCarrinho(event) {
            event.preventDefault();
            alert('Funcionalidade de AJAX para adicionar ao carrinho será implementada');
        }

        function removerDoCarrinho(itemId) {
            alert('Funcionalidade de AJAX para remover do carrinho será implementada');
        }

        function limparCarrinho() {
            alert('Funcionalidade de AJAX para limpar carrinho será implementada');
        }
    </script>
</body>
</html>
