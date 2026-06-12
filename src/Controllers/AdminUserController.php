<?php

namespace App\Controllers;

use App\Models\User;
use App\Middleware\AdminMiddleware;
use App\Helpers\View;
use App\Config\Database;

class AdminUserController {
    private const MASTER_EMAIL = 'master@bolaodacopa.com';

    public function index() {
        AdminMiddleware::handle();
        $pdo = Database::getConnection();
        $stmt = $pdo->query("SELECT * FROM usuarios ORDER BY id ASC");
        
        View::render('admin/usuarios', [
            'usuarios' => $stmt->fetchAll(),
            'masterEmail' => self::MASTER_EMAIL,
            'title' => 'Gerenciar Usuários - Admin'
        ]);
    }

    public function edit($id) {
        AdminMiddleware::handle();
        $user = User::findById((int)$id);
        
        if (!$user || $user['email'] === self::MASTER_EMAIL) {
            header('Location: /admin/usuarios');
            exit;
        }

        View::render('admin/editar_usuario', [
            'usuario' => $user,
            'title' => 'Editar Usuário - Admin'
        ]);
    }

    public function update($id) {
        AdminMiddleware::handle();
        $user = User::findById((int)$id);
        
        if (!$user || $user['email'] === self::MASTER_EMAIL) {
            header('Location: /admin/usuarios');
            exit;
        }

        $nome = $_POST['nome'] ?? '';
        $email = $_POST['email'] ?? '';
        $role = $_POST['role'] ?? 'user';
        $ativo = isset($_POST['ativo']) ? true : false;

        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("UPDATE usuarios SET nome = ?, email = ?, role = ?, ativo = ?, updated_at = NOW() WHERE id = ?");
        $stmt->execute([$nome, $email, $role, $ativo, (int)$id]);

        header('Location: /admin/usuarios');
        exit;
    }

    public function delete($id) {
        AdminMiddleware::handle();
        $user = User::findById((int)$id);
        
        if (!$user || $user['email'] === self::MASTER_EMAIL) {
            header('Location: /admin/usuarios');
            exit;
        }

        $pdo = Database::getConnection();
        
        // Iniciar transação para garantir integridade
        $pdo->beginTransaction();
        try {
            // Excluir dependências
            $pdo->prepare("DELETE FROM palpites WHERE usuario_id = ?")->execute([(int)$id]);
            $pdo->prepare("DELETE FROM pontuacoes WHERE usuario_id = ?")->execute([(int)$id]);
            // Excluir usuário
            $pdo->prepare("DELETE FROM usuarios WHERE id = ?")->execute([(int)$id]);
            
            $pdo->commit();
        } catch (\Exception $e) {
            $pdo->rollBack();
            // Lidar com erro (opcional: exibir mensagem)
        }

        header('Location: /admin/usuarios');
        exit;
    }
}
