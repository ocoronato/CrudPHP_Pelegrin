# 🗄️ Diagrama Entidade-Relacionamento (DER)

## Instruções para Criar o DER

1. Abra o **MySQL Workbench**
2. Crie um novo projeto EER Diagram
3. Use as especificações abaixo para criar o diagrama
4. Exporte como imagem e insira o link/caminho abaixo
5. Faça um commit com o arquivo do DER

---

## Entidades e Relacionamentos

### 📊 Estrutura de Tabelas

#### 1. **Tabela: usuarios**
| Campo | Tipo | Restrições |
|-------|------|-----------|
| id | INT | AUTO_INCREMENT, PRIMARY KEY |
| nome | VARCHAR(100) | NOT NULL |
| email | VARCHAR(100) | UNIQUE, NOT NULL |
| senha | VARCHAR(64) | NOT NULL (SHA256) |
| data_criacao | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP |
| data_atualizacao | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP, ON UPDATE CURRENT_TIMESTAMP |

#### 2. **Tabela: fornecedores**
| Campo | Tipo | Restrições |
|-------|------|-----------|
| id | INT | AUTO_INCREMENT, PRIMARY KEY |
| usuario_id | INT | FOREIGN KEY → usuarios(id), NOT NULL |
| nome | VARCHAR(100) | NOT NULL |
| email | VARCHAR(100) | - |
| telefone | VARCHAR(20) | - |
| endereco | VARCHAR(255) | - |
| data_criacao | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP |
| data_atualizacao | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP, ON UPDATE CURRENT_TIMESTAMP |

#### 3. **Tabela: produtos**
| Campo | Tipo | Restrições |
|-------|------|-----------|
| id | INT | AUTO_INCREMENT, PRIMARY KEY |
| usuario_id | INT | FOREIGN KEY → usuarios(id), NOT NULL |
| fornecedor_id | INT | FOREIGN KEY → fornecedores(id), NOT NULL |
| nome | VARCHAR(150) | NOT NULL |
| descricao | TEXT | - |
| preco | DECIMAL(10, 2) | NOT NULL |
| estoque | INT | DEFAULT 0 |
| data_criacao | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP |
| data_atualizacao | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP, ON UPDATE CURRENT_TIMESTAMP |

#### 4. **Tabela: carrinhos**
| Campo | Tipo | Restrições |
|-------|------|-----------|
| id | INT | AUTO_INCREMENT, PRIMARY KEY |
| usuario_id | INT | FOREIGN KEY → usuarios(id), UNIQUE, NOT NULL |
| valor_total | DECIMAL(10, 2) | DEFAULT 0 |
| data_criacao | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP |
| data_atualizacao | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP, ON UPDATE CURRENT_TIMESTAMP |

#### 5. **Tabela: carrinho_produtos** (Relacionamento M:N)
| Campo | Tipo | Restrições |
|-------|------|-----------|
| id | INT | AUTO_INCREMENT, PRIMARY KEY |
| carrinho_id | INT | FOREIGN KEY → carrinhos(id), NOT NULL |
| produto_id | INT | FOREIGN KEY → produtos(id), NOT NULL |
| quantidade | INT | DEFAULT 1 |
| preco_unitario | DECIMAL(10, 2) | NOT NULL |
| data_adicao | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP |

---

## 🔗 Relacionamentos

### Relacionamento 1-N
- **usuarios** (1) → (N) **fornecedores**
  - Um usuário pode ter vários fornecedores

- **usuarios** (1) → (N) **produtos**
  - Um usuário pode criar vários produtos

- **fornecedores** (1) → (N) **produtos**
  - Um fornecedor pode ter vários produtos

- **usuarios** (1) → (1) **carrinhos**
  - Um usuário tem um único carrinho

### Relacionamento M:N
- **carrinhos** (M) ↔ (N) **produtos** (via **carrinho_produtos**)
  - Um carrinho pode ter vários produtos
  - Um produto pode estar em vários carrinhos

---

## 📈 Modelo Conceitual (Texto)

```
┌─────────────┐
│  USUÁRIOS   │
│   (PK: id)  │
├─────────────┤
│ • nome      │
│ • email     │
│ • senha     │
└──────┬──────┘
       │
       ├──(1)───→ (N) ┌──────────────┐
       │              │ FORNECEDORES │
       │              └──────┬───────┘
       │                     │
       ├──(1)───→ (N) ┌──────▼─────┐
       │              │  PRODUTOS   │
       │              └─────────────┘
       │
       └──(1)───→ (1) ┌──────────────┐
                       │  CARRINHOS   │
                       └──────┬───────┘
                              │
                         (M:N)│ via
                              │ CARRINHO_PRODUTOS
                              │
                              └──(N)──→ (M) PRODUTOS
```

---

## 📁 Arquivo DER

**Local do arquivo MySQL Workbench:**
- [ ] Insira o caminho/link do arquivo .mwb aqui

**Imagem do DER (exportada):**
- [ ] Insira o link/caminho da imagem PNG aqui

---

## ✅ Checklist de Validação

- [ ] Todas as tabelas foram criadas no DER
- [ ] Todos os campos estão especificados
- [ ] Todas as constraints estão definidas
- [ ] As Foreign Keys estão corretas
- [ ] Os relacionamentos 1:N estão bem definidos
- [ ] O relacionamento M:N está implementado com tabela de junção
- [ ] Os tipos de dados são apropriados
- [ ] Há um PRIMARY KEY em cada tabela
- [ ] As datas de criação/atualização estão em todas as tabelas

---

**Última atualização:** [Data]
