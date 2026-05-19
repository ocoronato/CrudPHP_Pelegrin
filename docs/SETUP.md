# 🚀 Guia de Setup e Execução

## Pré-requisitos

Certifique-se de ter instalados:

- **PHP 7.4+** - [Download PHP](https://www.php.net/downloads)
- **MySQL 5.7+** - [Download MySQL](https://www.mysql.com/downloads/)
- **Git** - [Download Git](https://git-scm.com/downloads)
- **Navegador Moderno** - Chrome, Firefox, Safari, Edge

## 📋 Etapas de Instalação

### 1. Clonar o Repositório

```bash
git clone https://seu-repositorio.git
cd TrabPelegrin
```

### 2. Inicializar o Banco de Dados

```bash
# Abra um terminal na raiz do projeto
php src/config/init_db.php
```

Você deve ver:
```
✓ Banco de dados criado/verificado.
✓ Tabela 'usuarios' criada/verificada.
✓ Tabela 'fornecedores' criada/verificada.
✓ Tabela 'produtos' criada/verificada.
✓ Tabela 'carrinhos' criada/verificada.
✓ Tabela 'carrinho_produtos' criada/verificada.
✓ Banco de dados inicializado com sucesso!
```

### 3. Iniciar o Servidor PHP

```bash
# Na raiz do projeto
php -S localhost:8000 -t public
```

### 4. Acessar a Aplicação

Abra seu navegador e acesse:
```
http://localhost:8000
```

---

## 🔧 Configuração do Banco de Dados

Edite o arquivo `src/config/Database.php` se precisar alterar as credenciais:

```php
private $host = 'localhost';      // Host do MySQL
private $db_name = 'trab_pelegrin'; // Nome do banco
private $username = 'root';        // Usuário MySQL
private $password = '';            // Senha MySQL
```

---

## 📁 Estrutura de Pastas Explicada

```
TrabPelegrin/
│
├── public/                    # Arquivos públicos (raiz web)
│   ├── index.php             # Página de login/registro
│   ├── dashboard.php         # Dashboard principal
│   ├── api/                  # Endpoints AJAX
│   │   ├── products.php      # API de Produtos
│   │   ├── suppliers.php     # API de Fornecedores
│   │   ├── cart.php          # API de Carrinho
│   │   └── logout.php        # Logout
│   ├── css/
│   │   └── style.css         # Estilos personalizados
│   ├── js/
│   │   └── main.js           # JavaScript do cliente
│   └── images/               # Imagens do projeto
│
├── src/                       # Código-fonte da aplicação
│   ├── config/
│   │   ├── Database.php      # Configuração do BD
│   │   └── init_db.php       # Script de inicialização
│   ├── models/               # Modelos (OOP)
│   │   ├── User.php          # Modelo de Usuário
│   │   ├── Product.php       # Modelo de Produto
│   │   ├── Supplier.php      # Modelo de Fornecedor
│   │   └── Cart.php          # Modelo de Carrinho
│   ├── controllers/          # Controllers (em breve)
│   └── views/                # Views (em breve)
│
├── docs/                      # Documentação
│   ├── DER.md                # Diagrama ER
│   ├── MOCKUPS.md            # Mockups Figma
│   └── SETUP.md              # Este arquivo
│
├── README.md                  # Documentação principal
├── .gitignore               # Arquivos ignorados pelo Git
└── .git/                    # Repositório Git
```

---

## 🧪 Testando a Aplicação

### 1. Registrar um Novo Usuário

1. Vá para http://localhost:8000
2. Clique em "Registre-se aqui"
3. Preencha os dados:
   - Nome: "João Silva"
   - Email: "joao@example.com"
   - Senha: "senha123"
4. Clique em "Registrar"

### 2. Fazer Login

1. Preencha com o email e senha registrados
2. Clique em "Fazer Login"

### 3. Criar Fornecedores

1. Navegue até a aba "Fornecedores"
2. Preencha o formulário com dados do fornecedor
3. Clique em "Salvar Fornecedor"

### 4. Criar Produtos

1. Navegue até a aba "Meus Produtos"
2. Selecione um fornecedor
3. Preencha os dados do produto
4. Clique em "Salvar Produto"

### 5. Fazer Compras

1. Navegue até a aba "Comprar"
2. Selecione os produtos desejados (checkbox)
3. Clique em "Adicionar ao Carrinho"
4. Vá para a aba "Carrinho" para ver os itens

---

## 🐛 Troubleshooting

### Erro: "Erro de Conexão: SQLSTATE"

**Solução:**
- Verifique se o MySQL está rodando
- Confirme as credenciais em `src/config/Database.php`
- Verifique a porta do MySQL (padrão: 3306)

### Erro: "Tabela não encontrada"

**Solução:**
- Execute novamente: `php src/config/init_db.php`
- Verifique se as tabelas foram criadas no phpMyAdmin

### Página em branco

**Solução:**
- Verifique os logs do PHP: `php -S localhost:8000 -t public`
- Procure por erros de sintaxe no terminal

### Erro 404 em AJAX

**Solução:**
- Verifique os caminhos dos endpoints em `public/api/`
- Confirme que o servidor PHP está rodando
- Verifique o console do navegador (F12) para mais detalhes

---

## 📝 Workflow Git Recomendado

```bash
# 1. Criar branch para uma feature
git checkout -b feature/nome-da-feature

# 2. Fazer alterações e testes

# 3. Fazer commits descritivos
git commit -m "feat: descrição clara da alteração"

# 4. Push para o repositório
git push origin feature/nome-da-feature

# 5. Abrir Pull Request (se usando GitHub)

# 6. Após revisão, fazer merge para main
git checkout main
git merge feature/nome-da-feature
```

---

## ✅ Checklist de Desenvolvimento

- [ ] Banco de dados inicializado
- [ ] Servidor PHP rodando
- [ ] Login/Registro funcionando
- [ ] CRUD de Fornecedores ok
- [ ] CRUD de Produtos ok
- [ ] AJAX funcionando
- [ ] Carrinho de compras ok
- [ ] Testes concluídos
- [ ] README.md atualizado
- [ ] Mockups e DER documentados

---

## 📚 Recursos Úteis

- [PHP Documentation](https://www.php.net/manual/)
- [MySQL Documentation](https://dev.mysql.com/doc/)
- [Bootstrap 5 Docs](https://getbootstrap.com/docs/5.0/)
- [MDN Web Docs](https://developer.mozilla.org/)
- [Git Documentation](https://git-scm.com/doc)

---

**Última atualização:** [Data]
**Status:** Pronto para desenvolvimento
