/**
 * Sistema de Gestão de Produtos - AJAX
 * Funções para comunicação com as APIs via AJAX
 */

// ==================== CONFIGURAÇÕES ====================
const API_BASE = './api/';

// Mostrar notificação toast
function showToast(mensagem, tipo = 'success') {
    const toast = document.createElement('div');
    toast.className = `alert alert-${tipo} alert-dismissible fade show`;
    toast.innerHTML = `
        ${mensagem}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    const container = document.querySelector('.navbar') || document.body;
    container.insertAdjacentElement('afterend', toast);
    
    // Remove após 4 segundos
    setTimeout(() => toast.remove(), 4000);
}

// Fazer requisição AJAX genérica
async function makeRequest(endpoint, action, method = 'POST', data = {}) {
    try {
        // Construir URL relativa com base na URL atual para evitar erro "Invalid URL"
        const url = new URL(`${API_BASE}${endpoint}`, window.location.href);
        url.searchParams.append('action', action);
        // se for GET e há dados, adicionar como query params
        if (method === 'GET' && data && Object.keys(data).length > 0) {
            Object.keys(data).forEach(key => {
                url.searchParams.append(key, data[key]);
            });
        }
        
        const options = {
            method: method,
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            }
        };

        if (method === 'POST') {
            const formData = new URLSearchParams();
            formData.append('action', action);
            Object.keys(data).forEach(key => {
                formData.append(key, data[key]);
            });
            options.body = formData;
        }

        const response = await fetch(url, options);
        const resultado = await response.json();

        if (!response.ok && resultado.erro) {
            throw new Error(resultado.erro);
        }

        return resultado;
    } catch (erro) {
        console.error('Erro na requisição:', erro);
        showToast(`Erro: ${erro.message}`, 'danger');
        throw erro;
    }
}

// ==================== PRODUTOS ====================

// Criar novo produto
async function criarProduto(event) {
    event.preventDefault();
    
    const form = event.target;
    const dados = {
        fornecedor_id: form.fornecedor_id.value,
        nome: form.nome.value,
        descricao: form.descricao.value,
        preco: form.preco.value,
        estoque: form.estoque.value
    };

    try {
        const resultado = await makeRequest('products.php', 'create', 'POST', dados);
        
        if (resultado.sucesso) {
            showToast(resultado.mensagem, 'success');
            form.reset();
            // Recarregar lista de produtos
                await carregarProdutos();
                // Atualizar lista de compras e navegar para aba de compras
                if (typeof carregarCompras === 'function') await carregarCompras();
                if (typeof switchTab === 'function') switchTab('compras');
            // Fechar modal se existir
            const modal = bootstrap.Modal.getInstance(form.closest('.modal'));
            if (modal) modal.hide();
        }
    } catch (erro) {
        console.error('Erro ao criar produto:', erro);
    }
}

// Carregar lista de produtos
async function carregarProdutos() {
    try {
        const resultado = await makeRequest('products.php', 'read', 'GET');
        
        if (resultado.sucesso) {
            const container = document.getElementById('produtosContainer');
            if (!container) return;

            if (resultado.dados.length === 0) {
                container.innerHTML = '<p class="text-muted">Nenhum produto cadastrado.</p>';
                return;
            }

            container.innerHTML = resultado.dados.map(produto => `
                <div class="col-md-6 col-lg-4 mb-3">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">${produto.nome}</h5>
                            <p class="card-text">${produto.descricao || 'Sem descrição'}</p>
                            <p class="text-muted">
                                <strong>Preço:</strong> R$ ${parseFloat(produto.preco).toFixed(2)}<br>
                                <strong>Estoque:</strong> ${produto.estoque} unidades
                            </p>
                            <div class="btn-group w-100" role="group">
                                <button class="btn btn-sm btn-warning" onclick="editarProduto(${produto.id})">
                                    <i class="bi bi-pencil"></i> Editar
                                </button>
                                <button class="btn btn-sm btn-danger" onclick="deletarProduto(${produto.id})">
                                    <i class="bi bi-trash"></i> Deletar
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            `).join('');
        }
    } catch (erro) {
        console.error('Erro ao carregar produtos:', erro);
    }
}

// Atualizar produto
async function atualizarProduto(event) {
    event.preventDefault();
    
    const form = event.target;
    const dados = {
        id: form.produto_id.value,
        nome: form.nome.value,
        descricao: form.descricao.value,
        preco: form.preco.value,
        estoque: form.estoque.value
    };

    try {
        const resultado = await makeRequest('products.php', 'update', 'POST', dados);
        
        if (resultado.sucesso) {
            showToast('Produto atualizado com sucesso!', 'success');
            form.reset();
            await carregarProdutos();
            const modal = bootstrap.Modal.getInstance(form.closest('.modal'));
            if (modal) modal.hide();
        }
    } catch (erro) {
        console.error('Erro ao atualizar produto:', erro);
    }
}

// Deletar produto
async function deletarProduto(produtoId) {
    if (!confirm('Tem certeza que deseja deletar este produto?')) return;

    try {
        const resultado = await makeRequest('products.php', 'delete', 'POST', { id: produtoId });
        
        if (resultado.sucesso) {
            showToast('Produto deletado com sucesso!', 'success');
            await carregarProdutos();
        }
    } catch (erro) {
        console.error('Erro ao deletar produto:', erro);
    }
}

// ==================== FORNECEDORES ====================

// Criar novo fornecedor
async function criarFornecedor(event) {
    event.preventDefault();
    
    const form = event.target;
    const dados = {
        nome: form.nome.value,
        email: form.email.value,
        telefone: form.telefone.value,
        endereco: form.endereco.value
    };

    try {
        const resultado = await makeRequest('suppliers.php', 'create', 'POST', dados);
        
        if (resultado.sucesso) {
            showToast(resultado.mensagem, 'success');
            form.reset();
            await carregarFornecedores();
            const modal = bootstrap.Modal.getInstance(form.closest('.modal'));
            if (modal) modal.hide();
        }
    } catch (erro) {
        console.error('Erro ao criar fornecedor:', erro);
    }
}

// Carregar lista de fornecedores
async function carregarFornecedores() {
    try {
        const resultado = await makeRequest('suppliers.php', 'read', 'GET');
        
        if (resultado.sucesso) {
            const container = document.getElementById('fornecedoresContainer');
            if (!container) return;

            if (resultado.dados.length === 0) {
                container.innerHTML = '<p class="text-muted">Nenhum fornecedor cadastrado.</p>';
                return;
            }

            container.innerHTML = resultado.dados.map(fornecedor => `
                <div class="col-md-6 mb-3">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">${fornecedor.nome}</h5>
                            <p class="card-text">
                                <strong>Email:</strong> ${fornecedor.email || 'N/A'}<br>
                                <strong>Telefone:</strong> ${fornecedor.telefone || 'N/A'}<br>
                                <strong>Endereço:</strong> ${fornecedor.endereco || 'N/A'}
                            </p>
                            <div class="btn-group w-100" role="group">
                                <button class="btn btn-sm btn-warning" onclick="editarFornecedor(${fornecedor.id})">
                                    <i class="bi bi-pencil"></i> Editar
                                </button>
                                <button class="btn btn-sm btn-danger" onclick="deletarFornecedor(${fornecedor.id})">
                                    <i class="bi bi-trash"></i> Deletar
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            `).join('');
        }
    } catch (erro) {
        console.error('Erro ao carregar fornecedores:', erro);
    }
}

// Atualizar fornecedor
async function atualizarFornecedor(event) {
    event.preventDefault();
    
    const form = event.target;
    const dados = {
        id: form.fornecedor_id.value,
        nome: form.nome.value,
        email: form.email.value,
        telefone: form.telefone.value,
        endereco: form.endereco.value
    };

    try {
        const resultado = await makeRequest('suppliers.php', 'update', 'POST', dados);
        
        if (resultado.sucesso) {
            showToast('Fornecedor atualizado com sucesso!', 'success');
            form.reset();
            await carregarFornecedores();
            const modal = bootstrap.Modal.getInstance(form.closest('.modal'));
            if (modal) modal.hide();
        }
    } catch (erro) {
        console.error('Erro ao atualizar fornecedor:', erro);
    }
}

// Deletar fornecedor
async function deletarFornecedor(fornecedorId) {
    if (!confirm('Tem certeza que deseja deletar este fornecedor?')) return;

    try {
        const resultado = await makeRequest('suppliers.php', 'delete', 'POST', { id: fornecedorId });
        
        if (resultado.sucesso) {
            showToast('Fornecedor deletado com sucesso!', 'success');
            await carregarFornecedores();
        }
    } catch (erro) {
        console.error('Erro ao deletar fornecedor:', erro);
    }
}

// ==================== CARRINHO ====================

// Adicionar ao carrinho
// Aceita ou um `produtoId` ou um evento de submit com checkboxes name="produtos"
async function adicionarAoCarrinho(arg) {
    try {
        let produtoIds = [];

        // Se veio um event (form submit), coletar checkboxes selecionados
        if (arg && arg.preventDefault) {
            arg.preventDefault();
            const form = arg.target;
                const checks = form.querySelectorAll('input[name="produtos"]:checked');
                checks.forEach(ch => {
                    const id = ch.value;
                    const qtyInput = form.querySelector('input.produto-qty[data-produto-id="' + id + '"]');
                    const qty = qtyInput ? Math.max(1, parseInt(qtyInput.value) || 1) : 1;
                    produtoIds.push({ id: id, quantidade: qty });
                });
                if (produtoIds.length === 0) {
                    showToast('Selecione pelo menos um produto para adicionar ao carrinho.', 'warning');
                    return;
                }
        } else {
                // Assume que recebeu um id simples ou objeto {id, quantidade}
                if (typeof arg === 'object' && arg !== null && arg.id) produtoIds = [arg];
                else produtoIds = [{ id: arg, quantidade: 1 }];
        }

        // Enviar requisições para cada produto selecionado
        for (const item of produtoIds) {
            const resultado = await makeRequest('cart.php', 'add', 'POST', { produto_id: item.id, quantidade: item.quantidade });
            if (resultado.sucesso) {
                showToast(resultado.mensagem || 'Produto adicionado ao carrinho!', 'success');
            } else if (resultado.erro) {
                showToast(resultado.erro, 'danger');
            }
        }

        await carregarCarrinho();
        // Após adicionar ao carrinho, mostrar aba do carrinho
        if (typeof switchTab === 'function') switchTab('carrinho');
    } catch (erro) {
        console.error('Erro ao adicionar ao carrinho:', erro);
    }
}

// Carregar carrinho
async function carregarCarrinho() {
    try {
        const resultado = await makeRequest('cart.php', 'get', 'GET');

        if (resultado.sucesso) {
            const container = document.getElementById('carrinhoContainer');
            if (!container) return;

            const itens = resultado.items || [];

            if (itens.length === 0) {
                container.innerHTML = '<p class="text-muted">Carrinho vazio</p>';
                const totalElement = document.getElementById('carrinhoTotal');
                if (totalElement) totalElement.innerHTML = '';
                return;
            }

            container.innerHTML = itens.map(item => `
                <div class="d-flex align-items-center justify-content-between mb-3 p-3 border rounded">
                    <div>
                        <h6 class="mb-1">${item.nome}</h6>
                        <small class="text-muted">${item.descricao || ''}</small>
                    </div>
                    <div class="text-end">
                        <div>R$ ${parseFloat(item.preco_unitario).toFixed(2)}</div>
                        <div class="text-muted">Qtd: ${item.quantidade}</div>
                        <div class="mt-2">
                            <button class="btn btn-sm btn-danger" onclick="removerDoCarrinho(${item.id})">
                                <i class="bi bi-trash"></i> Remover
                            </button>
                        </div>
                    </div>
                </div>
            `).join('') + `<div id="carrinhoTotal" class="mt-3"></div>`;

            // Calcular total (server já retorna total, mas calculamos por segurança)
            const total = itens.reduce((acc, item) => acc + (parseFloat(item.preco_unitario) * item.quantidade), 0);
            const totalElement = document.getElementById('carrinhoTotal');
            if (totalElement) {
                totalElement.innerHTML = `<strong>Total: R$ ${total.toFixed(2)}</strong>`;
            }
            // Adicionar botão de comprar
            container.innerHTML += `
                <div class="mt-4 text-end">
                    <button class="btn btn-success btn-lg" onclick="purchaseCart()"><i class="bi bi-credit-card"></i> Comprar</button>
                </div>
            `;
        }
    } catch (erro) {
        console.error('Erro ao carregar carrinho:', erro);
    }
}

// Carregar produtos disponíveis para compra
async function carregarCompras() {
    try {
        const resultado = await makeRequest('products.php', 'available', 'GET');
        const container = document.getElementById('listaProdutosDisponiveis');
        if (!container) return;

        if (!resultado.sucesso || !resultado.dados || resultado.dados.length === 0) {
            container.innerHTML = '<p class="text-muted">Nenhum produto disponível para compra no momento</p>';
            return;
        }

        container.innerHTML = resultado.dados.map(produto => `
            <div class="product-item mb-3">
                <div class="row align-items-center">
                    <div class="col-1 d-flex align-items-center justify-content-center">
                        <input type="checkbox" class="form-check-input" name="produtos" value="${produto.id}" data-preco="${produto.preco}">
                    </div>
                    <div class="col-6">
                        <h5>${produto.nome}</h5>
                        <small class="text-muted">Vendedor: ${produto.usuario_nome} | Fornecedor: ${produto.fornecedor_nome || 'N/A'}</small>
                        <p class="mt-2">${produto.descricao || ''}</p>
                    </div>
                    <div class="col-3 text-end">
                        <div class="product-price">R$ ${parseFloat(produto.preco).toFixed(2)}</div>
                        <small class="text-muted">Disponível: ${produto.estoque}</small>
                    </div>
                    <div class="col-2 text-end">
                        <input type="number" min="1" max="${produto.estoque}" value="1" class="form-control form-control-sm produto-qty" data-produto-id="${produto.id}" style="width:70px;margin-left:auto">
                    </div>
                </div>
            </div>
        `).join('');
    } catch (erro) {
        console.error('Erro ao carregar produtos para compra:', erro);
    }
}

// Remover do carrinho
async function removerDoCarrinho(itemId) {
    try {
        const resultado = await makeRequest('cart.php', 'remove', 'POST', { item_id: itemId });
        
        if (resultado.sucesso) {
            showToast('Produto removido do carrinho!', 'success');
            await carregarCarrinho();
        }
    } catch (erro) {
        console.error('Erro ao remover do carrinho:', erro);
    }
}

// Finalizar compra: chama API para processar e descontar estoque
async function purchaseCart() {
    if (!confirm('Deseja confirmar a compra dos itens do carrinho?')) return;
    try {
        const resultado = await makeRequest('cart.php', 'purchase', 'POST', {});
        if (resultado.sucesso) {
            showToast(resultado.mensagem || 'Compra realizada com sucesso!', 'success');
            // Recarregar carrinho e listas
            await carregarCarrinho();
            if (typeof carregarCompras === 'function') carregarCompras();
            if (typeof carregarProdutos === 'function') carregarProdutos();
        } else {
            showToast(resultado.erro || 'Erro ao processar compra', 'danger');
        }
    } catch (erro) {
        console.error('Erro ao finalizar compra:', erro);
    }
}

// Funções de UI adicionais (tabs, editar, limpar)
function switchTab(tabName, event) {
    if (event && event.preventDefault) event.preventDefault();
    // esconder todas as abas
    document.querySelectorAll('.tab-content').forEach(tab => tab.classList.remove('active'));
    // remover active de nav
    document.querySelectorAll('.nav-item, .tab-link').forEach(el => el.classList.remove('active'));

    const tabId = tabName + '-tab';
    const tabElement = document.getElementById(tabId);
    if (tabElement) tabElement.classList.add('active');

    // ativar o item de navegação correspondente
    document.querySelectorAll('.nav-item, .tab-link').forEach(el => {
        if (el.textContent.toLowerCase().includes(tabName)) {
            el.classList.add('active');
        }
    });
}

function logout(event) {
    if (event && event.preventDefault) event.preventDefault();
    if (confirm('Tem certeza que deseja sair?')) {
        window.location.href = './api/logout.php';
    }
}

async function editarProduto(produtoId) {
    try {
        const resultado = await makeRequest('products.php', 'getById', 'GET', { id: produtoId });
        if (resultado.sucesso) {
            const produto = resultado.dados;
            document.getElementById('produto_id').value = produto.id;
            document.getElementById('produtoNome').value = produto.nome;
            document.getElementById('produtoFornecedor').value = produto.fornecedor_id;
            document.getElementById('produtoPreco').value = produto.preco;
            document.getElementById('produtoEstoque').value = produto.estoque;
            document.getElementById('produtoDescricao').value = produto.descricao || '';
            document.getElementById('btnSalvarProduto').innerText = 'Atualizar Produto';
            switchTab('produtos');
        }
    } catch (erro) {
        console.error('Erro ao obter produto:', erro);
    }
}

async function editarFornecedor(fornecedorId) {
    try {
        const resultado = await makeRequest('suppliers.php', 'getById', 'GET', { id: fornecedorId });
        if (resultado.sucesso) {
            const fornecedor = resultado.dados;
            document.getElementById('fornecedor_id').value = fornecedor.id;
            document.getElementById('fornecedorNome').value = fornecedor.nome;
            document.getElementById('fornecedorEmail').value = fornecedor.email || '';
            document.getElementById('fornecedorTelefone').value = fornecedor.telefone || '';
            document.getElementById('fornecedorEndereco').value = fornecedor.endereco || '';
            document.getElementById('btnSalvarFornecedor').innerText = 'Atualizar Fornecedor';
            switchTab('fornecedores');
        }
    } catch (erro) {
        console.error('Erro ao obter fornecedor:', erro);
    }
}

function limparFormularioProduto() {
    const form = document.getElementById('formProduto');
    if (!form) return;
    form.reset();
    document.getElementById('produto_id').value = '';
    const btn = document.getElementById('btnSalvarProduto');
    if (btn) btn.innerText = 'Salvar Produto';
}

function limparFormularioFornecedor() {
    const form = document.getElementById('formFornecedor');
    if (!form) return;
    form.reset();
    document.getElementById('fornecedor_id').value = '';
    const btn = document.getElementById('btnSalvarFornecedor');
    if (btn) btn.innerText = 'Salvar Fornecedor';
}

// ==================== INICIALIZAÇÃO ====================

// Carrega dados quando a página carrega
document.addEventListener('DOMContentLoaded', function() {
    console.log('Sistema de Gestão de Produtos - Carregado com AJAX');
    
    // Carregar dados iniciais
    carregarProdutos();
    carregarFornecedores();
    carregarCarrinho();
    // Carregar lista de compras (produtos disponíveis)
    if (typeof carregarCompras === 'function') carregarCompras();

    // Sidebar toggle
    const sidebarToggle = document.getElementById('sidebarToggle');
    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', () => {
            document.querySelectorAll('.sidebar').forEach(s => s.style.display = (s.style.display === 'none' ? 'block' : 'none'));
        });
    }
});
