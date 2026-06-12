<?php

namespace App\Controllers;

use App\Models\User;
use App\Helpers\View;

class AuthController {
    public function showRegister() {
        View::renderSimple('auth/register', ['title' => 'Cadastro - BolãoDaCopa']);
    }

    public function register() {
        $nome = str_replace(' ', '', $_POST['nome'] ?? '');
        $email = $_POST['email'] ?? '';
        $senha = $_POST['senha'] ?? '';
        
        if (empty($nome) || empty($email) || empty($senha)) {
            View::renderSimple('auth/register', ['error' => 'Preencha todos os campos.', 'title' => 'Cadastro']);
            return;
        }

        $pdo = \App\Config\Database::getConnection();
        $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE LOWER(nome) = LOWER(?)");
        $stmt->execute([$nome]);
        
        if ($stmt->fetch()) {
            View::renderSimple('auth/register', ['error' => 'Nome de usuário indisponível.', 'title' => 'Cadastro']);
            return;
        }

        $userId = User::create($nome, $senha);
        if ($userId) {
            $pdo = \App\Config\Database::getConnection();
            $pdo->prepare("UPDATE usuarios SET email = ? WHERE id = ?")->execute([$email, $userId]);
            
            if (session_status() === PHP_SESSION_NONE) session_start();
            $_SESSION['user_id'] = $userId;
            header('Location: /');
            exit;
        }

        View::renderSimple('auth/register', ['error' => 'Erro ao cadastrar.', 'title' => 'Cadastro']);
    }

    public function showLogin() {
        View::renderSimple('auth/login', ['title' => 'Entrar - BolãoDaCopa']);
    }

    public function login() {
        $nome = $_POST['nome'] ?? '';
        $senha = $_POST['senha'] ?? '';
        
        $user = User::findByNome($nome);

        if ($user && password_verify($senha, $user['senha_hash'])) {
            if (session_status() === PHP_SESSION_NONE) session_start();
            $_SESSION['user_id'] = $user['id'];
            
            if ($user['role'] === 'admin') {
                header('Location: /admin');
            } else {
                if ($user['nome'] === 'Novo Participante') {
                    header('Location: /onboarding');
                } else {
                    header('Location: /');
                }
            }
            exit;
        }

        View::renderSimple('auth/login', [
            'error' => 'Nome ou senha inválidos.',
            'title' => 'Entrar - BolãoDaCopa'
        ]);
    }

    public function showOnboarding() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }

        $user = User::findById($_SESSION['user_id']);
        
        if ($user['nome'] !== 'Novo Participante') {
            header('Location: /');
            exit;
        }

        View::renderSimple('auth/onboarding', ['title' => 'Onboarding - BolãoDaCopa']);
    }

    public function onboarding() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $userId = $_SESSION['user_id'] ?? null;
        $nome = $_POST['nome'] ?? '';

        if (!$userId || !$nome) {
            header('Location: /onboarding');
            exit;
        }

        if (User::updateOnboarding($userId, $nome)) {
            header('Location: /');
            exit;
        }

        die("Erro ao salvar suas escolhas.");
    }

    public function logout() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        session_destroy();
        header('Location: /login');
        exit;
    }
}
