<?php

namespace App\Controllers;

use App\Middleware\AuthMiddleware;
use App\Helpers\View;
use App\Config\Database;

class GameController {
    public function index() {
        $user = AuthMiddleware::handle();
        $pdo = Database::getConnection();
        
        // Buscar pontuação do usuário
        $stmt = $pdo->prepare("SELECT total FROM pontuacoes WHERE usuario_id = ?");
        $stmt->execute([$user['id']]);
        $pontos = $stmt->fetchColumn() ?: 0;
        
        // Apenas os 5 próximos na Home
        $stmt = $pdo->prepare("
            SELECT j.*, s1.nome as selecao_a_nome, s1.codigo_iso as selecao_a_iso,
                   s2.nome as selecao_b_nome, s2.codigo_iso as selecao_b_iso, f.nome as fase_nome,
                   EXISTS(SELECT 1 FROM palpites p WHERE p.jogo_id = j.id AND p.usuario_id = ?) as ja_palpitou
            FROM jogos j
            JOIN selecoes s1 ON j.selecao_a_id = s1.id
            JOIN selecoes s2 ON j.selecao_b_id = s2.id
            JOIN fases f ON j.fase_id = f.id
            WHERE j.data_hora > NOW()
            ORDER BY j.data_hora ASC LIMIT 5
        ");
        $stmt->execute([$user['id']]);
        $jogos = $stmt->fetchAll();
        
        if (session_status() === PHP_SESSION_NONE) session_start();
        $_SESSION['return_to'] = '/';

        View::render('user/home', [
            'user' => $user,
            'pontos' => $pontos,
            'jogos' => $jogos,
            'title' => 'Dashboard'
        ]);
    }

    public function listAll() {
        $user = AuthMiddleware::handle();
        $pdo = Database::getConnection();
        
        $stmt = $pdo->prepare("
            SELECT j.*, s1.nome as selecao_a_nome, s1.codigo_iso as selecao_a_iso,
                   s2.nome as selecao_b_nome, s2.codigo_iso as selecao_b_iso, f.nome as fase_nome,
                   EXISTS(SELECT 1 FROM palpites p WHERE p.jogo_id = j.id AND p.usuario_id = ?) as ja_palpitou
            FROM jogos j
            JOIN selecoes s1 ON j.selecao_a_id = s1.id
            JOIN selecoes s2 ON j.selecao_b_id = s2.id
            JOIN fases f ON j.fase_id = f.id
            ORDER BY f.ordem ASC, j.rodada ASC, j.data_hora ASC
        ");
        $stmt->execute([$user['id']]);
        $jogos = $stmt->fetchAll();
        
        $jogosAgrupados = [];
        foreach ($jogos as $j) {
            $chave = $j['fase_nome'] . " - " . $j['rodada'] . "ª Rodada";
            $jogosAgrupados[$chave][] = $j;
        }
        
        if (session_status() === PHP_SESSION_NONE) session_start();
        $_SESSION['return_to'] = '/jogos';

        View::render('user/jogos', [
            'jogosPorFase' => $jogosAgrupados,
            'title' => 'Todos os Jogos'
        ]);
    }

    // ... (showPalpite, salvarPalpite mantidos)
    public function showPalpite($jogoId) {
        $user = AuthMiddleware::handle();
        $jogo = \App\Models\Jogo::findById((int)$jogoId);
        if (!$jogo) { header('Location: /'); exit; }
        $palpite = \App\Models\Palpite::find($user['id'], (int)$jogoId);
        $podePalpitar = \App\Services\PalpiteService::podePalpitar((int)$jogoId);
        
        if (session_status() === PHP_SESSION_NONE) session_start();
        $returnTo = $_SESSION['return_to'] ?? '/';

        View::render('user/palpite', [
            'jogo' => $jogo,
            'palpite' => $palpite,
            'podePalpitar' => $podePalpitar,
            'returnTo' => $returnTo,
            'title' => 'Palpitar'
        ]);
    }

    public function salvarPalpite($jogoId) {
        $user = AuthMiddleware::handle();
        if (!\App\Services\PalpiteService::podePalpitar((int)$jogoId)) die("Prazo encerrado.");
        \App\Models\Palpite::save($user['id'], (int)$jogoId, (int)$_POST['gols_a'], (int)$_POST['gols_b']);
        
        if (session_status() === PHP_SESSION_NONE) session_start();
        $returnTo = $_SESSION['return_to'] ?? '/';
        header('Location: ' . $returnTo);
        exit;
    }
}
