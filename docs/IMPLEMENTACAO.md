# 🔌 Guia de Implementação - AJAX e Funcionalidades

Este documento descreve como implementar todas as funcionalidades de AJAX necessárias para o sistema.

---

## 📋 Funcionalidades a Implementar

### 1. Autenticação e Sessão

#### ✅ Já Implementado
- Login com hash SHA256
- Registro de usuários
- Proteção de sessão
- Logout

#### 📝 A Fazer
- Validação de email no frontend
- Confirmação de senha no registro
- Recuperação de senha (opcional)

---

### 2. Produtos (CRUD via AJAX)

#### Endpoints disponíveis: `/api/products.php`

**Ações possíveis:**

##### CREATE - Adicionar novo produto

```javascript
fetch('/api/products.php', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/x-www-form-urlencoded',
    },
    body: 'action=create&nome=Produto&fornecedor_id=1&preco=29.90&estoque=10&descricao=Descrição'
})
.then(response => response.json())
.then(data => {
    if (data.sucesso) {
        alert(data.mensagem);
        // Atualizar lista de produtos
    } else {
        alert('Erro: ' + data.erro);
    }
});
```

##### READ - Listar produtos

```javascript
fetch('/api/products.php?action=read')
.then(response => response.json())
.then(data => {
    if (data.sucesso) {
        console.log(data.dados); // Array de produtos
    }
});
```

##### UPDATE - Atualizar produto

```javascript
fetch('/api/products.php', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/x-www-form-urlencoded',
    },
    body: 'action=update&id=1&nome=Novo Nome&preco=39.90&estoque=5'
})
```

##### DELETE - Deletar produto

```javascript
fetch('/api/products.php', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/x-www-form-urlencoded',
    },
    body: 'action=delete&id=1'
})
```

---

### 3. Fornecedores (CRUD via AJAX)

#### Endpoints disponíveis: `/api/suppliers.php`

Mesma estrutura de Produtos, mas com ações:
- `action=create`
- `action=read`
- `action=update`
- `action=delete`

**Exemplo de CREATE:**

```javascript
fetch('/api/suppliers.php', {
    method: 'POST',
    body: 'action=create&nome=Fornecedor X&email=fornecedor@example.com&telefone=11999999999&endereco=Rua Y, 123'
})
```

---

### 4. Carrinho de Compras (via AJAX)

#### Endpoints disponíveis: `/api/cart.php`

##### ADD - Adicionar produto ao carrinho

```javascript
fetch('/api/cart.php', {
    method: 'POST',
    body: 'action=add&produto_id=5'
})
.then(response => response.json())
.then(data => {
    if (data.sucesso) {
        console.log('Produto adicionado');
        atualizarCarrinho();
    }
});
```

##### GET - Obter itens do carrinho

```javascript
fetch('/api/cart.php?action=get')
.then(response => response.json())
.then(data => {
    if (data.sucesso) {
        console.log('Itens:', data.items);
        console.log('Total:', data.total);
        console.log('Quantidade:', data.quantidade);
    }
});
```

##### REMOVE - Remover item

```javascript
fetch('/api/cart.php', {
    method: 'POST',
    body: 'action=remove&item_id=3'
})
```

##### CLEAR - Limpar carrinho

```javascript
fetch('/api/cart.php', {
    method: 'POST',
    body: 'action=clear'
})
```

---

## 💻 Implementação no Frontend (JavaScript)

### Estrutura Recomendada para `public/js/main.js`

```javascript
// ============================================
// FUNÇÕES AUXILIARES
// ============================================

/**
 * Fazer requisição AJAX genérica
 */
async function fazerRequisicao(url, dados = {}) {
    const options = {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        }
    };

    if (Object.keys(dados).length > 0) {
        options.body = new URLSearchParams(dados).toString();
    }

    try {
        const response = await fetch(url, options);
        const data = await response.json();
        return data;
    } catch (error) {
        console.error('Erro na requisição:', error);
        return { sucesso: false, erro: error.message };
    }
}

/**
 * Mostrar notificação
 */
function mostrarNotificacao(mensagem, tipo = 'info') {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${tipo} alert-dismissible fade show`;
    alertDiv.role = 'alert';
    alertDiv.innerHTML = `
        ${mensagem}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    const container = document.querySelector('main') || document.body;
    container.insertBefore(alertDiv, container.firstChild);

    // Auto-fechar após 5 segundos
    setTimeout(() => {
        alertDiv.remove();
    }, 5000);
}

// ============================================
// PRODUTOS
// ============================================

async function salvarProduto(event) {
    event.preventDefault();
    
    const form = event.target;
    const dados = new FormData(form);
    const dataObj = { action: 'create' };
    
    for (let [key, value] of dados.entries()) {
        dataObj[key] = value;
    }

    const resultado = await fazerRequisicao('/api/products.php', dataObj);
    
    if (resultado.sucesso) {
        mostrarNotificacao(resultado.mensagem, 'success');
        form.reset();
        atualizarListaProdutos();
    } else {
        mostrarNotificacao('Erro: ' + resultado.erro, 'danger');
    }
}

async function atualizarListaProdutos() {
    const resultado = await fazerRequisicao('/api/products.php?action=read');
    
    if (resultado.sucesso) {
        const listaProdutos = document.getElementById('listaProdutos');
        // Atualizar a lista com os dados retornados
        console.log(resultado.dados);
    }
}

async function editarProduto(produtoId) {
    // TODO: Implementar edição de produto
}

async function deletarProduto(produtoId) {
    if (!confirm('Tem certeza que deseja deletar este produto?')) return;

    const resultado = await fazerRequisicao('/api/products.php', {
        action: 'delete',
        id: produtoId
    });

    if (resultado.sucesso) {
        mostrarNotificacao(resultado.mensagem, 'success');
        atualizarListaProdutos();
    } else {
        mostrarNotificacao('Erro: ' + resultado.erro, 'danger');
    }
}

// ============================================
// FORNECEDORES
// ============================================

async function salvarFornecedor(event) {
    event.preventDefault();
    
    const form = event.target;
    const dados = new FormData(form);
    const dataObj = { action: 'create' };
    
    for (let [key, value] of dados.entries()) {
        dataObj[key] = value;
    }

    const resultado = await fazerRequisicao('/api/suppliers.php', dataObj);
    
    if (resultado.sucesso) {
        mostrarNotificacao(resultado.mensagem, 'success');
        form.reset();
        atualizarListaFornecedores();
    } else {
        mostrarNotificacao('Erro: ' + resultado.erro, 'danger');
    }
}

async function atualizarListaFornecedores() {
    const resultado = await fazerRequisicao('/api/suppliers.php?action=read');
    
    if (resultado.sucesso) {
        const listaFornecedores = document.getElementById('listaFornecedores');
        // Atualizar a lista
        console.log(resultado.dados);
    }
}

async function deletarFornecedor(fornecedorId) {
    if (!confirm('Tem certeza que deseja deletar este fornecedor?')) return;

    const resultado = await fazerRequisicao('/api/suppliers.php', {
        action: 'delete',
        id: fornecedorId
    });

    if (resultado.sucesso) {
        mostrarNotificacao(resultado.mensagem, 'success');
        atualizarListaFornecedores();
    } else {
        mostrarNotificacao('Erro: ' + resultado.erro, 'danger');
    }
}

// ============================================
// CARRINHO
// ============================================

async function adicionarAoCarrinho(event) {
    event.preventDefault();
    
    const checkboxes = document.querySelectorAll('input[name="produtos"]:checked');
    
    if (checkboxes.length === 0) {
        mostrarNotificacao('Selecione pelo menos um produto', 'warning');
        return;
    }

    let adicionados = 0;
    for (let checkbox of checkboxes) {
        const produtoId = checkbox.value;
        
        const resultado = await fazerRequisicao('/api/cart.php', {
            action: 'add',
            produto_id: produtoId
        });

        if (resultado.sucesso) {
            adicionados++;
        }
    }

    if (adicionados > 0) {
        mostrarNotificacao(`${adicionados} produto(s) adicionado(s) ao carrinho`, 'success');
        atualizarCarrinho();
    }
}

async function removerDoCarrinho(itemId) {
    if (!confirm('Remover este item do carrinho?')) return;

    const resultado = await fazerRequisicao('/api/cart.php', {
        action: 'remove',
        item_id: itemId
    });

    if (resultado.sucesso) {
        mostrarNotificacao('Item removido', 'success');
        atualizarCarrinho();
    } else {
        mostrarNotificacao('Erro: ' + resultado.erro, 'danger');
    }
}

async function limparCarrinho() {
    if (!confirm('Tem certeza que deseja limpar o carrinho?')) return;

    const resultado = await fazerRequisicao('/api/cart.php', {
        action: 'clear'
    });

    if (resultado.sucesso) {
        mostrarNotificacao('Carrinho limpo', 'success');
        atualizarCarrinho();
    } else {
        mostrarNotificacao('Erro: ' + resultado.erro, 'danger');
    }
}

async function atualizarCarrinho() {
    const resultado = await fazerRequisicao('/api/cart.php?action=get');
    
    if (resultado.sucesso) {
        console.log('Carrinho atualizado:', resultado);
        // TODO: Atualizar visualização do carrinho
        // - Atualizar tabela com itens
        // - Atualizar total
        // - Atualizar badge de quantidade
    }
}

// ============================================
// INICIALIZAÇÃO
// ============================================

document.addEventListener('DOMContentLoaded', function() {
    console.log('Página carregada - AJAX pronto');
    // Inicializar tooltips, popovers, etc.
});
```

---

## 🎯 Tarefas Pendentes por Prioridade

### 🔴 Essencial (P1)

- [ ] Implementar atualização de lista de Produtos via AJAX
- [ ] Implementar atualização de lista de Fornecedores via AJAX
- [ ] Implementar atualização visual do Carrinho
- [ ] Validar seleção de produtos antes de adicionar ao carrinho
- [ ] Atualizar badge de quantidade no carrinho em tempo real

### 🟡 Importante (P2)

- [ ] Implementar edição de Produtos via AJAX
- [ ] Implementar edição de Fornecedores via AJAX
- [ ] Adicionar confirmação de deleção com modal Bootstrap
- [ ] Validar formulários no cliente

### 🟢 Desejável (P3)

- [ ] Adicionar busca/filtro de produtos
- [ ] Adicionar paginação na listagem
- [ ] Adicionar indicador de carregamento (spinner)
- [ ] Adicionar animações de entrada/saída

---

## 📚 Referências

- [MDN - Fetch API](https://developer.mozilla.org/pt-BR/docs/Web/API/Fetch_API)
- [Bootstrap - Alerts](https://getbootstrap.com/docs/5.0/components/alerts/)
- [JavaScript Async/Await](https://developer.mozilla.org/pt-BR/docs/Learn/JavaScript/Asynchronous/Promises)

---

**Última atualização:** [Data]
