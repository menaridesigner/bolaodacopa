<?php

namespace App\Controllers;

use App\Middleware\AdminMiddleware;
use App\Config\Database;
use App\Helpers\View;
use App\Models\Pontuacao;

class AdminController {
    public function index() {
        AdminMiddleware::handle();
        $pdo = Database::getConnection();

        $stats = [
            'total_usuarios' => $pdo->query("SELECT COUNT(*) FROM usuarios WHERE role = 'user'")->fetchColumn(),
            'total_palpites' => $pdo->query("SELECT COUNT(*) FROM palpites")->fetchColumn(),
            'jogos_pendentes' => $pdo->query("SELECT COUNT(*) FROM jogos WHERE status != 'encerrado'")->fetchColumn()
        ];

        $ultimosCadastros = $pdo->query("SELECT nome, email, created_at FROM usuarios WHERE role = 'user' ORDER BY created_at DESC LIMIT 5")->fetchAll();
        
        $jogosHoje = $pdo->query("
            SELECT j.*, s1.nome as selecao_a_nome, s2.nome as selecao_b_nome 
            FROM jogos j 
            JOIN selecoes s1 ON j.selecao_a_id = s1.id 
            JOIN selecoes s2 ON j.selecao_b_id = s2.id 
            WHERE j.data_hora AT TIME ZONE 'UTC' AT TIME ZONE 'America/Sao_Paulo' >= CURRENT_DATE 
              AND j.data_hora AT TIME ZONE 'UTC' AT TIME ZONE 'America/Sao_Paulo' < CURRENT_DATE + INTERVAL '1 day'
            ORDER BY j.data_hora ASC
        ")->fetchAll();

        $ultimosPalpites = $pdo->query("
            SELECT p.gols_a, p.gols_b, u.nome as usuario_nome, s1.nome as selecao_a_nome, s2.nome as selecao_b_nome, p.created_at 
            FROM palpites p 
            JOIN jogos j ON p.jogo_id = j.id 
            JOIN usuarios u ON p.usuario_id = u.id 
            JOIN selecoes s1 ON j.selecao_a_id = s1.id 
            JOIN selecoes s2 ON j.selecao_b_id = s2.id 
            ORDER BY p.id DESC LIMIT 5
        ")->fetchAll();

        $topRanking = Pontuacao::getRanking(5);

        View::render('admin/dashboard', [
            'stats' => $stats,
            'ultimosCadastros' => $ultimosCadastros,
            'jogosHoje' => $jogosHoje,
            'ultimosPalpites' => $ultimosPalpites,
            'topRanking' => $topRanking,
            'title' => 'Dashboard Admin - BolãoDaCopa'
        ]);
    }
}
