<?php

namespace App\Controllers;

use App\Middleware\AdminMiddleware;
use App\Helpers\View;
use App\Config\Database;

class AdminConfigController {
    public function index() {
        AdminMiddleware::handle();
        $pdo = Database::getConnection();
        
        View::render('admin/configuracoes/lista', [
            'configuracoes' => $pdo->query("SELECT * FROM configuracoes ORDER BY chave ASC")->fetchAll(),
            'title' => 'Configurações - Admin'
        ]);
    }

    public function update() {
        AdminMiddleware::handle();
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("UPDATE configuracoes SET valor = ? WHERE chave = ?");
        
        foreach ($_POST['config'] as $chave => $valor) {
            $stmt->execute([$valor, $chave]);
        }
        
        header('Location: /admin/configuracoes');
        exit;
    }
}
