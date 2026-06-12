<?php

namespace App\Controllers;

use App\Middleware\AdminMiddleware;
use App\Helpers\View;
use App\Config\Database;

class AdminTeamController {
    public function index() {
        AdminMiddleware::handle();
        $pdo = Database::getConnection();
        $stmt = $pdo->query("SELECT * FROM selecoes ORDER BY nome ASC");
        
        View::render('admin/selecoes/lista', [
            'selecoes' => $stmt->fetchAll(),
            'title' => 'Gerenciar Seleções - Admin'
        ]);
    }

    public function create() {
        AdminMiddleware::handle();
        View::render('admin/selecoes/form', ['title' => 'Nova Seleção - Admin']);
    }

    public function store() {
        AdminMiddleware::handle();
        $nome = $_POST['nome'] ?? '';
        $codigo = $_POST['codigo_iso'] ?? '';
        $grupo = substr($_POST['grupo'] ?? '', 0, 1);
        
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("INSERT INTO selecoes (nome, codigo_iso, grupo) VALUES (?, ?, ?)");
        $stmt->execute([$nome, strtoupper($codigo), strtoupper($grupo)]);
        
        header('Location: /admin/selecoes');
        exit;
    }

    public function edit($id) {
        AdminMiddleware::handle();
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM selecoes WHERE id = ?");
        $stmt->execute([(int)$id]);
        
        View::render('admin/selecoes/form', [
            'selecao' => $stmt->fetch(),
            'title' => 'Editar Seleção - Admin'
        ]);
    }

    public function update($id) {
        AdminMiddleware::handle();
        $nome = $_POST['nome'] ?? '';
        $codigo = $_POST['codigo_iso'] ?? '';
        $grupo = substr($_POST['grupo'] ?? '', 0, 1);
        $ativo = isset($_POST['ativo']) ? true : false;
        
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("UPDATE selecoes SET nome = ?, codigo_iso = ?, grupo = ?, ativo = ? WHERE id = ?");
        $stmt->execute([$nome, strtoupper($codigo), strtoupper($grupo), $ativo, (int)$id]);
        
        header('Location: /admin/selecoes');
        exit;
    }

    public function delete($id) {
        AdminMiddleware::handle();
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("DELETE FROM selecoes WHERE id = ?");
        $stmt->execute([(int)$id]);
        
        header('Location: /admin/selecoes');
        exit;
    }
}
