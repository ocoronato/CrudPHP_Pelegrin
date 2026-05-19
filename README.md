# Sistema de Gestão de Produtos

## 📋 Descrição
Um mini sistema de gestão de produtos com funcionalidades de cadastro de usuários, produtos, fornecedores e carrinho de compras. O projeto implementa conceitos de Orientação a Objetos, relacionamento entre objetos e autenticação com hash de senha.

## 👥 Equipe

| Nome | RA |
|------|-----|
| [Nome do Aluno] | [RA] |
| [Nome do Aluno] | [RA] |

## 🎯 Objetivos

- ✅ Implementar sistema de autenticação com hash SHA256
- ✅ CRUD completo de Produtos, Fornecedores e Carrinho
- ✅ Banco de dados relacional com MySQL
- ✅ Interface interativa com AJAX
- ✅ Carrinho de compras funcional
- ✅ Boas práticas de UX/UI design

## 🛠️ Tecnologias

### Backend
- PHP 7.4+
- MySQL 5.7+
- PDO (PHP Data Objects)

### Frontend
- HTML5
- CSS3
- JavaScript (Vanilla)
- Bootstrap 5 / Tailwind CSS

### Ferramentas
- Git (Controle de Versão)
- MySQL Workbench (Modelagem)
- Figma (Design/Mockups)

## 📁 Estrutura do Projeto

```
TrabPelegrin/
├── public/
│   ├── index.php          # Página principal
│   ├── css/
│   │   └── style.css
│   ├── js/
│   │   └── main.js
│   └── images/
├── src/
│   ├── config/
│   │   ├── Database.php
│   │   └── init_db.php
│   ├── controllers/
│   │   ├── AuthController.php
│   │   ├── ProductController.php
│   │   ├── SupplierController.php
│   │   └── CartController.php
│   ├── models/
│   │   ├── User.php
│   │   ├── Product.php
│   │   ├── Supplier.php
│   │   └── Cart.php
│   └── views/
│       ├── login.php
│       ├── register.php
│       ├── products.php
│       ├── suppliers.php
│       ├── cart.php
│       └── dashboard.php
├── docs/
│   ├── mockups.md        # Links para Figma
│   └── der.md            # Diagrama ER
├── README.md
└── .gitignore
```

## ⚙️ Instalação e Configuração

### 1. Clonar o Repositório
```bash
git clone https://seu-repositorio.git
cd TrabPelegrin
```

### 2. Configurar Banco de Dados
```bash
# A base de dados será criada automaticamente
# Verifique a configuração em src/config/Database.php
```

### 3. Iniciar o Servidor PHP
```bash
php -S localhost:8000 -t public
```

### 4. Acessar a Aplicação
```
http://localhost:8000
```

## 📊 Documentação

### Etapa 1 - Análise (Mockups)
Os mockups das telas estão disponíveis em:
- [Figma Mockups](link_do_figma)

**Telas Identificadas:**
- Login / Registro
- Dashboard
- Cadastro de Produtos
- Cadastro de Fornecedores
- Listagem de Produtos (com seleção)
- Carrinho de Compras

### Etapa 2 - Modelagem (DER)
O Diagrama Entidade-Relacionamento está disponível em:
- [MySQL Workbench DER](docs/der.md)

**Tabelas Principais:**
- `usuarios` - Dados de usuários
- `produtos` - Cadastro de produtos
- `fornecedores` - Dados de fornecedores
- `carrinho` - Itens do carrinho
- `carrinho_produtos` - Relacionamento muitos-para-muitos

## 🔐 Segurança

- Senhas armazenadas com hash SHA256
- Proteção contra SQL Injection (PDO)
- Validação de entrada no cliente e servidor
- Sessions seguras

## 📝 Convenções de Commit

Seguimos as convenções de commit semântico:

```
feat: nova funcionalidade
fix: correção de bug
docs: alterações na documentação
style: formatação, sem mudança de código
refactor: refatoração de código
perf: melhorias de performance
test: adição de testes
```

Exemplo:
```
feat: adicionar funcionalidade de carrinho de compras
fix: corrigir erro de validação de email
docs: atualizar README com instruções de instalação
```

## 🚀 Como Contribuir

1. Criar branch para sua feature: `git checkout -b feature/minha-feature`
2. Fazer commits descritivos: `git commit -m "feat: descrição clara"`
3. Push para o branch: `git push origin feature/minha-feature`
4. Abrir Pull Request

## 📄 Licença

Este projeto é acadêmico e não possui licença específica.

## 📧 Suporte

Para dúvidas ou problemas, consulte a documentação ou abra uma issue no repositório.

---

**Última atualização:** [Data]
**Status do Projeto:** Em desenvolvimento
