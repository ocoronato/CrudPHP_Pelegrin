<?php
/**
 * Página Principal - Index.php
 * Ponto de entrada da aplicação
 */

session_start();

// Se já autenticado, redirecionar para dashboard
if (isset($_SESSION['usuario_id'])) {
    header('Location: /dashboard.php');
    exit;
}

// Se houver POST, é tentativa de login ou registro
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once __DIR__ . '/../src/models/User.php';
    
    $action = $_POST['action'] ?? '';
    
    if ($action === 'register') {
        $user = new User();
        $user->nome = $_POST['nome'] ?? '';
        $user->email = $_POST['email'] ?? '';
        $user->senha = $_POST['senha'] ?? '';
        
        if ($user->emailExists()) {
            $error = 'Email já registrado!';
        } elseif (empty($user->nome) || empty($user->email) || empty($user->senha)) {
            $error = 'Todos os campos são obrigatórios!';
        } elseif (strlen($user->senha) < 6) {
            $error = 'A senha deve ter pelo menos 6 caracteres!';
        } elseif (!filter_var($user->email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Email inválido!';
        } else {
            if ($user->register()) {
                $success = 'Usuário registrado com sucesso! Faça login.';
            } else {
                $error = 'Erro ao registrar usuário!';
            }
        }
    } 
    elseif ($action === 'login') {
        $user = new User();
        $user->email = $_POST['email'] ?? '';
        $user->senha = $_POST['senha'] ?? '';
        
        if (empty($user->email) || empty($user->senha)) {
            $error = 'Email e senha são obrigatórios!';
        } elseif ($user->login()) {
            $_SESSION['usuario_id'] = $user->id;
            $_SESSION['usuario_nome'] = $user->nome;
            $_SESSION['usuario_email'] = $user->email;
            
            header('Location: /dashboard.php');
            exit;
        } else {
            $error = 'Email ou senha incorretos!';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Gestão de Produtos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/css/style.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .auth-container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            padding: 40px;
            max-width: 450px;
            width: 100%;
        }
        .auth-container h1 {
            color: #667eea;
            margin-bottom: 10px;
            font-weight: bold;
        }
        .auth-container p {
            color: #666;
            margin-bottom: 30px;
        }
        .btn-primary {
            background: #667eea;
            border: none;
            padding: 12px;
            font-weight: 600;
        }
        .btn-primary:hover {
            background: #764ba2;
        }
        .form-control {
            border: 1px solid #ddd;
            padding: 12px;
            border-radius: 5px;
        }
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        .alert {
            margin-bottom: 20px;
        }
        .toggle-auth {
            text-align: center;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #eee;
        }
        .toggle-auth a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
        }
        .toggle-auth a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <h1>🛍️ Gestão de Produtos</h1>
        <p>Sistema de Gerenciamento de Produtos, Fornecedores e Carrinho</p>

        <?php if (isset($error)): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?php echo htmlspecialchars($error); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (isset($success)): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?php echo htmlspecialchars($success); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Formulário de Login -->
        <form id="loginForm" method="POST" action="">
            <input type="hidden" name="action" value="login">
            
            <div class="mb-3">
                <label for="loginEmail" class="form-label">Email</label>
                <input type="email" class="form-control" id="loginEmail" name="email" required>
            </div>

            <div class="mb-3">
                <label for="loginPassword" class="form-label">Senha</label>
                <input type="password" class="form-control" id="loginPassword" name="senha" required>
            </div>

            <button type="submit" class="btn btn-primary w-100">Fazer Login</button>
        </form>

        <!-- Formulário de Registro (inicialmente oculto) -->
        <form id="registerForm" method="POST" action="" style="display: none;">
            <input type="hidden" name="action" value="register">
            
            <div class="mb-3">
                <label for="registerName" class="form-label">Nome Completo</label>
                <input type="text" class="form-control" id="registerName" name="nome" required>
            </div>

            <div class="mb-3">
                <label for="registerEmail" class="form-label">Email</label>
                <input type="email" class="form-control" id="registerEmail" name="email" required>
            </div>

            <div class="mb-3">
                <label for="registerPassword" class="form-label">Senha</label>
                <input type="password" class="form-control" id="registerPassword" name="senha" required>
                <small class="form-text text-muted">Mínimo de 6 caracteres</small>
            </div>

            <button type="submit" class="btn btn-primary w-100">Registrar</button>
        </form>

        <!-- Link para alternar entre login e registro -->
        <div class="toggle-auth">
            <span id="toggleText">Não tem conta? <a href="#" onclick="toggleForms(event)">Registre-se aqui</a></span>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleForms(e) {
            e.preventDefault();
            
            const loginForm = document.getElementById('loginForm');
            const registerForm = document.getElementById('registerForm');
            const toggleText = document.getElementById('toggleText');

            if (loginForm.style.display !== 'none') {
                loginForm.style.display = 'none';
                registerForm.style.display = 'block';
                toggleText.innerHTML = 'Já tem conta? <a href="#" onclick="toggleForms(event)">Faça login</a>';
            } else {
                loginForm.style.display = 'block';
                registerForm.style.display = 'none';
                toggleText.innerHTML = 'Não tem conta? <a href="#" onclick="toggleForms(event)">Registre-se aqui</a>';
            }
        }
    </script>
</body>
</html>
