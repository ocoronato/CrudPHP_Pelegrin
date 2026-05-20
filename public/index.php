<?php
/**
 * Página Principal - Index.php
 * Ponto de entrada da aplicação
 */

session_start();

// Se já autenticado, mostrar dashboard
if (isset($_SESSION['usuario_id'])) {
    require_once __DIR__ . '/../src/views/dashboard.php';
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
            
            header('Location: ./index.php');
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
    <link rel="stylesheet" href="./css/style.css">
    <style>
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            background: radial-gradient(1200px 600px at 10% 10%, rgba(124,92,255,0.08), transparent 8%),
                        radial-gradient(1000px 400px at 90% 90%, rgba(0,208,255,0.04), transparent 10%),
                        linear-gradient(180deg, #0b0c10, #0f1115);
            color: #e6e6ee;
            font-family: Inter, system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial;
        }
        .auth-container {
            width: 100%;
            max-width: 500px;
            padding: 36px;
            border-radius: 20px;
            background: linear-gradient(180deg, rgba(255,255,255,0.04), rgba(255,255,255,0.02));
            border: 1px solid rgba(255,255,255,0.08);
            box-shadow: 0 18px 50px rgba(3,3,8,0.45);
            backdrop-filter: blur(14px) saturate(120%);
        }
        .auth-container h1 {
            color: #ffffff;
            margin-bottom: 12px;
            font-size: 28px;
            font-weight: 800;
            letter-spacing: 0.2px;
        }
        .auth-container p {
            color: rgba(230,230,238,0.78);
            margin-bottom: 30px;
            line-height: 1.5;
        }
        .form-label {
            color: rgba(166,166,178,0.95);
            font-size: 0.95rem;
            margin-bottom: 8px;
        }
        .form-control {
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.08);
            color: #e6e6ee;
            border-radius: 12px;
            padding: 14px 12px;
            box-shadow: none;
            outline: none;
        }
        .form-control::placeholder {
            color: rgba(166,166,178,0.65);
        }
        .form-control:focus {
            border-color: rgba(124,92,255,0.8);
            box-shadow: 0 0 0 0.2rem rgba(124,92,255,0.18);
            background: rgba(255,255,255,0.06);
        }
        .btn-primary {
            background: linear-gradient(90deg, #7c5cff, #00d0ff);
            border: none;
            padding: 14px 16px;
            font-weight: 700;
            border-radius: 14px;
            box-shadow: 0 10px 28px rgba(124,92,255,0.18);
        }
        .btn-primary:hover {
            transform: translateY(-1px);
        }
        .alert {
            margin-bottom: 20px;
            border-radius: 12px;
            border: 1px solid rgba(255,255,255,0.08);
            background: rgba(255,255,255,0.06);
            color: #f7f7ff;
        }
        .toggle-auth {
            text-align: center;
            margin-top: 22px;
            padding-top: 22px;
            border-top: 1px solid rgba(255,255,255,0.08);
        }
        .toggle-auth a {
            color: #7c5cff;
            text-decoration: none;
            font-weight: 700;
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
