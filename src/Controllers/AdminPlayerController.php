<?php

namespace App\Controllers;

use App\Middleware\AdminMiddleware;
use App\Helpers\View;
use App\Config\Database;

class AdminPlayerController {
    public function index() {
        AdminMiddleware::handle();
        $pdo = Database::getConnection();
        $stmt = $pdo->query("SELECT j.*, s.nome as selecao_nome FROM jogadores j JOIN selecoes s ON j.selecao_id = s.id ORDER BY j.nome ASC");
        
        View::render('admin/jogadores/lista', [
            'jogadores' => $stmt->fetchAll(),
            'title' => 'Gerenciar Jogadores - Admin'
        ]);
    }

    public function create() {
        AdminMiddleware::handle();
        $pdo = Database::getConnection();
        View::render('admin/jogadores/form', [
            'selecoes' => $pdo->query("SELECT id, nome FROM selecoes WHERE ativo = TRUE")->fetchAll(),
            'title' => 'Novo Jogador - Admin'
        ]);
    }

    public function store() {
        AdminMiddleware::handle();
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("INSERT INTO jogadores (nome, selecao_id, posicao) VALUES (?, ?, ?)");
        $stmt->execute([$_POST['nome'], $_POST['selecao_id'], $_POST['posicao']]);
        header('Location: /admin/jogadores');
    }

    public function edit($id) {
        AdminMiddleware::handle();
        $pdo = Database::getConnection();
        $jogador = $pdo->prepare("SELECT * FROM jogadores WHERE id = ?");
        $jogador->execute([(int)$id]);
        
        View::render('admin/jogadores/form', [
            'jogador' => $jogador->fetch(),
            'selecoes' => $pdo->query("SELECT id, nome FROM selecoes WHERE ativo = TRUE")->fetchAll(),
            'title' => 'Editar Jogador - Admin'
        ]);
    }

    public function update($id) {
        AdminMiddleware::handle();
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("UPDATE jogadores SET nome = ?, selecao_id = ?, posicao = ?, ativo = ? WHERE id = ?");
        $stmt->execute([$_POST['nome'], $_POST['selecao_id'], $_POST['posicao'], isset($_POST['ativo']), (int)$id]);
        header('Location: /admin/jogadores');
    }

    public function delete($id) {
        AdminMiddleware::handle();
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("DELETE FROM jogadores WHERE id = ?");
        $stmt->execute([(int)$id]);
        header('Location: /admin/jogadores');
    }
}
