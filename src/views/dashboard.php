<?php
/**
 * Dashboard - Página Principal após Login
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verificar se usuário está autenticado
if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../public/index.php');
    exit;
}

require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../models/Supplier.php';
require_once __DIR__ . '/../models/Cart.php';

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
    <link rel="stylesheet" href="./css/style.css">
    <meta name="theme-color" content="#0b0c10">
</head>
<body>

    <div class="app fade-in">
        <aside class="sidebar">
            <div class="brand">
                <div class="logo">SP</div>
                <div>
                    <h1>Gestão<span style="color:var(--neon-1)">Pro</span></h1>
                    <small style="color:var(--muted)">Painel</small>
                </div>
            </div>

            <div class="nav-section">
                <div class="nav-item tab-link" onclick="switchTab('dashboard', event)">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </div>
                <div class="nav-item tab-link" onclick="switchTab('produtos', event)">
                    <i class="bi bi-box"></i> Meus Produtos
                </div>
                <div class="nav-item tab-link" onclick="switchTab('fornecedores', event)">
                    <i class="bi bi-truck"></i> Fornecedores
                </div>
                <div class="nav-item tab-link" onclick="switchTab('compras', event)">
                    <i class="bi bi-cart-plus"></i> Selecionar Produtos
                </div>
                <div class="nav-item tab-link" onclick="switchTab('carrinho', event)">
                    <i class="bi bi-cart"></i> Carrinho <span style="margin-left:8px;color:var(--muted)">(<?php echo $totalItens; ?>)</span>
                </div>
            </div>

            <div style="margin-top:28px;">
                <button class="btn-ghost w-100" onclick="logout(event)"><i class="bi bi-box-arrow-right"></i> Sair</button>
            </div>
        </aside>

        <main class="main">
            <div class="topbar">
                <div style="display:flex;align-items:center;gap:12px">
                    <button class="btn-ghost" id="sidebarToggle"><i class="bi bi-list"></i></button>
                    <input class="search-input" placeholder="Pesquisar produtos, fornecedores..." />
                </div>
                <div class="top-actions">
                    <div style="text-align:right">
                        <div style="font-size:12px;color:var(--muted)">Olá,</div>
                        <div style="font-weight:700"><?php echo htmlspecialchars($usuario_nome); ?></div>
                    </div>
                    <div class="avatar"><?php echo strtoupper(substr($usuario_nome,0,1)); ?></div>
                </div>
            </div>

            <div id="dashboard-tab" class="tab-content">
                <div class="grid">
                    <div class="card">
                        <h3>Produtos Cadastrados</h3>
                        <div class="metric"><?php echo count($meusProdutos); ?></div>
                    </div>
                    <div class="card">
                        <h3>Fornecedores</h3>
                        <div class="metric"><?php echo count($meusFornecedores); ?></div>
                    </div>
                    <div class="card">
                        <h3>Itens no Carrinho</h3>
                        <div class="metric"><?php echo $totalItens; ?></div>
                    </div>
                </div>

                <div class="card mt-3">
                    <h3><i class="bi bi-person"></i> Informações do Usuário</h3>
                    <div style="margin-top:10px;color:var(--muted)">
                        <p><strong>Nome:</strong> <?php echo htmlspecialchars($userData['nome']); ?></p>
                        <p><strong>Email:</strong> <?php echo htmlspecialchars($userData['email']); ?></p>
                        <p><strong>Membro desde:</strong> <?php echo date('d/m/Y H:i', strtotime($userData['data_criacao'])); ?></p>
                    </div>
                </div>
            </div>

            <!-- Produtos Tab -->
            <div id="produtos-tab" class="tab-content">
                <div class="card">
                    <h3><i class="bi bi-plus-circle"></i> Adicionar / Editar Produto</h3>
                    <form id="formProduto" onsubmit="criarProduto(event)" style="margin-top:12px">
                        <input type="hidden" id="produto_id" name="produto_id" value="">
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
                            <div>
                                <label for="produtoNome">Nome do Produto</label>
                                <input type="text" id="produtoNome" name="nome" required />
                            </div>
                            <div>
                                <label for="produtoFornecedor">Fornecedor</label>
                                <select id="produtoFornecedor" name="fornecedor_id" required>
                                    <option value="">Selecione um fornecedor</option>
                                    <?php foreach ($meusFornecedores as $fornecedor): ?>
                                        <option value="<?php echo $fornecedor['id']; ?>"><?php echo htmlspecialchars($fornecedor['nome']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:12px;margin-top:12px">
                            <div>
                                <label for="produtoPreco">Preço (R$)</label>
                                <input type="number" id="produtoPreco" name="preco" min="0.01" step="0.01" required />
                            </div>
                            <div>
                                <label for="produtoEstoque">Estoque</label>
                                <input type="number" id="produtoEstoque" name="estoque" min="0" required />
                            </div>
                            <div style="display:flex;align-items:end">
                                <button type="submit" class="btn-primary w-100" id="btnSalvarProduto">Salvar Produto</button>
                            </div>
                        </div>
                        <div style="margin-top:12px">
                            <label for="produtoDescricao">Descrição</label>
                            <textarea id="produtoDescricao" name="descricao" rows="3"></textarea>
                        </div>
                    </form>
                </div>

                <div class="card mt-3">
                    <h3><i class="bi bi-list"></i> Meus Produtos</h3>
                    <div id="produtosContainer" style="margin-top:12px"></div>
                </div>
            </div>


        <div id="fornecedores-tab" class="tab-content">
            <div class="card">
                <div class="card-header">
                    <i class="bi bi-plus-circle"></i> Adicionar Novo Fornecedor
                </div>
                <div class="card-body">
                    <form id="formFornecedor" onsubmit="criarFornecedor(event)">
                        <input type="hidden" id="fornecedor_id" name="fornecedor_id" value="">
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
                                <button type="submit" class="btn btn-primary w-100" id="btnSalvarFornecedor">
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
                <div class="card-body" id="fornecedoresContainer">
                    <!-- Carregado dinamicamente via AJAX -->
                </div>
            </div>
        </div>

        <!-- Selecionar Produtos Tab -->
        <div id="compras-tab" class="tab-content">
            <div class="card">
                <div class="card-header">
                    <i class="bi bi-cart-plus"></i> Selecionar Produtos
                </div>
                <div class="card-body">
                    <form id="formCompra" onsubmit="adicionarAoCarrinho(event)">
                        <div id="listaProdutosDisponiveis"></div>
                        <div class="mt-4 d-flex align-items-center justify-content-between">
                            <div>
                                <small class="text-muted">Selecione pelo menos um produto e clique em "Adicionar ao Carrinho"</small>
                            </div>
                            <div>
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="bi bi-cart-plus"></i> Adicionar ao Carrinho
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Carrinho Tab -->
        <div id="carrinho-tab" class="tab-content">
            <div class="card">
                <div class="card-header">
                    <i class="bi bi-cart"></i> Meu Carrinho de Compras
                </div>
                <div class="card-body" id="carrinhoContainer">
                    <!-- Carregado dinamicamente via AJAX -->
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="./js/main.js"></script>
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
                window.location.href = './api/logout.php';
            }
        }

        // Editar produto
        function editarProduto(produtoId) {
            // Buscar dados do produto
            fetch('./api/products.php?action=getById&id=' + produtoId)
                .then(r => r.json())
                .then(data => {
                    if (data.sucesso) {
                        const produto = data.dados;
                        document.getElementById('produto_id').value = produto.id;
                        document.getElementById('produtoNome').value = produto.nome;
                        document.getElementById('produtoFornecedor').value = produto.fornecedor_id;
                        document.getElementById('produtoPreco').value = produto.preco;
                        document.getElementById('produtoEstoque').value = produto.estoque;
                        document.getElementById('produtoDescricao').value = produto.descricao || '';
                        document.getElementById('btnSalvarProduto').innerHTML = '<i class="bi bi-check-circle"></i> Atualizar Produto';
                    }
                });
        }

        // Editar fornecedor
        function editarFornecedor(fornecedorId) {
            fetch('./api/suppliers.php?action=getById&id=' + fornecedorId)
                .then(r => r.json())
                .then(data => {
                    if (data.sucesso) {
                        const fornecedor = data.dados;
                        document.getElementById('fornecedor_id').value = fornecedor.id;
                        document.getElementById('fornecedorNome').value = fornecedor.nome;
                        document.getElementById('fornecedorEmail').value = fornecedor.email || '';
                        document.getElementById('fornecedorTelefone').value = fornecedor.telefone || '';
                        document.getElementById('fornecedorEndereco').value = fornecedor.endereco || '';
                        document.getElementById('btnSalvarFornecedor').innerHTML = '<i class="bi bi-check-circle"></i> Atualizar Fornecedor';
                    }
                });
        }

        // Limpar formulários
        function limparFormularioProduto() {
            document.getElementById('formProduto').reset();
            document.getElementById('produto_id').value = '';
            document.getElementById('btnSalvarProduto').innerHTML = '<i class="bi bi-check-circle"></i> Salvar Produto';
        }

        function limparFormularioFornecedor() {
            document.getElementById('formFornecedor').reset();
            document.getElementById('fornecedor_id').value = '';
            document.getElementById('btnSalvarFornecedor').innerHTML = '<i class="bi bi-check-circle"></i> Salvar Fornecedor';
        }

        // Limpar carrinho
        function limparCarrinho() {
            if (confirm('Tem certeza que deseja limpar o carrinho?')) {
                fetch('./api/cart.php?action=clear', { method: 'POST' })
                    .then(r => r.json())
                    .then(data => {
                        if (data.sucesso) {
                            showToast('Carrinho limpo com sucesso!', 'success');
                            carregarCarrinho();
                        }
                    });
            }
        }
    </script>
</body>
</html>
