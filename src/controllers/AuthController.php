<?php
/**
 * AuthController - Controlador mínimo para autenticação (stub)
 */
require_once __DIR__ . '/../models/User.php';

class AuthController {
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    public function login($email, $senha)
    {
        $this->userModel->email = $email;
        $this->userModel->senha = $senha;
        return $this->userModel->login();
    }

    public function register($data)
    {
        $this->userModel->nome = $data['nome'] ?? '';
        $this->userModel->email = $data['email'] ?? '';
        $this->userModel->senha = $data['senha'] ?? '';
        return $this->userModel->register();
    }
}
