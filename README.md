# Sistema de Gestão de Produtos

## 📋 Descrição
Mini sistema web de gestão de produtos com cadastro de usuários, fornecedores, produtos e carrinho de compras. O projeto utiliza PHP para backend, MySQL como banco de dados e uma interface responsiva com Bootstrap e JavaScript.

## 👥 Equipe

| Nome | RA |
|------|-----|
| Felipe Coronato | 60300641 |
| Paulo Ricardo de Almeida | 60003496 |

## 🛠️ Tecnologias

### Backend
- PHP 7.4+
- MySQL
- PDO (PHP Data Objects)

### Frontend
- HTML5
- CSS3
- JavaScript (Vanilla)
- Bootstrap 5
- Bootstrap Icons

### Ferramentas
- Git
- XAMPP / Apache
- MySQL Workbench
- Figma

## 📁 Estrutura do Projeto

```
TrabPelegrin/
├── public/
│   ├── api/
│   │   ├── cart.php
│   │   ├── logout.php
│   │   ├── products.php
│   │   └── suppliers.php
│   ├── css/
│   │   └── style.css
│   ├── js/
│   │   └── main.js
│   ├── index.php
│   └── images/
├── src/
│   ├── config/
│   │   ├── Database.php
│   │   └── init_db.php
│   ├── controllers/
│   │   ├── AuthController.php
│   │   ├── CartController.php
│   │   ├── ProductController.php
│   │   └── SupplierController.php
│   ├── models/
│   │   ├── Cart.php
│   │   ├── Product.php
│   │   ├── Supplier.php
│   │   └── User.php
│   └── views/
│       ├── cart.php
│       ├── dashboard.php
│       ├── login.php
│       ├── products.php
│       ├── register.php
│       └── suppliers.php
├── docs/
│   ├── MOCKUPS.md
│   └── der.md
├── README.md
└── .gitignore
```

## 🚀 Funcionalidades

- Registro de usuários com verificação de email
- Login com sessão obrigatória para acesso ao dashboard
- Dashboard com métricas de produtos, fornecedores e itens no carrinho
- Cadastro e edição de produtos
- Cadastro e edição de fornecedores
- Lista de produtos disponíveis para compra
- Carrinho de compras com:
  - adição de itens
  - remoção de itens
  - limpeza do carrinho
  - finalização de compra com verificação de estoque
- API RESTful via AJAX para operações assíncronas

## ⚙️ Instalação e Configuração

### 1. Clonar o repositório
```bash
git clone https://seu-repositorio.git
cd TrabPelegrin
```

### 2. Configurar o banco de dados
Ajuste as credenciais de acesso em `src/config/Database.php` se necessário.

### 3. Criar o banco de dados e as tabelas
```bash
php src/config/init_db.php
```

### 4. Executar a aplicação
```bash
php -S localhost:8000 -t public
```

Ou use XAMPP definindo o diretório `public/` como raiz do servidor.

### 5. Acessar no navegador
```
http://localhost:8000
```

## 🔌 Endpoints da API

- `public/api/products.php?action=create|read|available|getById|update|delete`
- `public/api/suppliers.php?action=create|read|getById|update|delete`
- `public/api/cart.php?action=add|purchase|remove|clear|get`
- `public/api/logout.php`

## 🗄️ Estrutura do Banco de Dados

### Tabelas
- `usuarios`
- `fornecedores`
- `produtos`
- `carrinhos`
- `carrinho_produtos`

### Relacionamentos principais
- `usuarios.id` → `fornecedores.usuario_id`
- `usuarios.id` → `produtos.usuario_id`
- `fornecedores.id` → `produtos.fornecedor_id`
- `usuarios.id` → `carrinhos.usuario_id`
- `carrinhos.id` → `carrinho_produtos.carrinho_id`
- `produtos.id` → `carrinho_produtos.produto_id`

## 🔐 Segurança

- Senhas armazenadas usando hash SHA256
- Uso de PDO com prepared statements para evitar SQL injection
- Controle de acesso por sessão PHP
- Validação de dados no frontend e backend
