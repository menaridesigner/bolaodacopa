<?php

namespace App\Controllers;

use App\Middleware\AuthMiddleware;
use App\Models\Jogo;
use App\Models\Pontuacao;
use App\Config\Database;

class ApiController {
    public function status() {
        AuthMiddleware::handle();
        $pdo = Database::getConnection();
        
        // Dados dos Jogos
        $jogos = $pdo->query("
            SELECT j.id, j.gols_a, j.gols_b, j.status 
            FROM jogos j
        ")->fetchAll(\PDO::FETCH_ASSOC);
        
        // Dados do Ranking
        $ranking = Pontuacao::getRanking(10);
        
        // Dados do Usuário (pontuação total)
        $user = AuthMiddleware::handle();
        $stmt = $pdo->prepare("SELECT total FROM pontuacoes WHERE usuario_id = ?");
        $stmt->execute([$user['id']]);
        $pontos = $stmt->fetchColumn() ?: 0;

        header('Content-Type: application/json');
        echo json_encode([
            'jogos' => $jogos,
            'ranking' => $ranking,
            'pontos' => $pontos
        ]);
    }

    public function getUserPredictions($userId) {
        AuthMiddleware::handle();
        $pdo = Database::getConnection();
        
        $stmt = $pdo->prepare("
            SELECT s1.nome as sel_a, s2.nome as sel_b, j.gols_a as real_a, j.gols_b as real_b,
                   p.gols_a as palpite_a, p.gols_b as palpite_b, j.status, p.pontos_ganhos
            FROM jogos j
            JOIN selecoes s1 ON j.selecao_a_id = s1.id
            JOIN selecoes s2 ON j.selecao_b_id = s2.id
            LEFT JOIN palpites p ON j.id = p.jogo_id AND p.usuario_id = ?
            ORDER BY j.data_hora
        ");
        $stmt->execute([(int)$userId]);
        
        header('Content-Type: application/json');
        echo json_encode($stmt->fetchAll(\PDO::FETCH_ASSOC));
    }

    public function checkUsername($nome) {
        $pdo = \App\Config\Database::getConnection();
        $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE LOWER(nome) = LOWER(?)");
        $stmt->execute([$nome]);
        $user = $stmt->fetch();
        header('Content-Type: application/json');
        echo json_encode(['available' => !$user]);
    }

    public function checkEmail($email) {
        $pdo = \App\Config\Database::getConnection();
        $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE LOWER(email) = LOWER(?)");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        header('Content-Type: application/json');
        echo json_encode(['available' => !$user]);
    }
}
