<?php

namespace App\Controllers;

use App\Middleware\AdminMiddleware;
use App\Helpers\View;
use App\Config\Database;
use App\Services\CalculoPontuacaoService;

class AdminGameController {
    public function index() {
        AdminMiddleware::handle();
        $pdo = Database::getConnection();
        $stmt = $pdo->query("
            SELECT j.*, f.nome as fase_nome,
                   s1.nome as selecao_a_nome, s1.codigo_iso as selecao_a_iso,
                   s2.nome as selecao_b_nome, s2.codigo_iso as selecao_b_iso
            FROM jogos j 
            JOIN selecoes s1 ON j.selecao_a_id = s1.id 
            JOIN selecoes s2 ON j.selecao_b_id = s2.id 
            JOIN fases f ON j.fase_id = f.id
            ORDER BY f.ordem ASC, j.rodada ASC, j.data_hora ASC
        ");
        $jogos = $stmt->fetchAll();

        $jogosAgrupados = [];
        foreach ($jogos as $j) {
            $chave = $j['fase_nome'] . " - " . $j['rodada'] . "ª Rodada";
            $jogosAgrupados[$chave][] = $j;
        }
        
        View::render('admin/jogos/lista', [
            'jogosAgrupados' => $jogosAgrupados,
            'title' => 'Gerenciar Jogos - Admin'
        ]);
    }

    public function create() {
        AdminMiddleware::handle();
        $pdo = Database::getConnection();
        View::render('admin/jogos/form', [
            'selecoes' => $pdo->query("SELECT id, nome FROM selecoes WHERE ativo = TRUE")->fetchAll(),
            'fases' => $pdo->query("SELECT * FROM fases ORDER BY ordem")->fetchAll(),
            'title' => 'Novo Jogo - Admin'
        ]);
    }

    public function store() {
        AdminMiddleware::handle();
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("INSERT INTO jogos (fase_id, selecao_a_id, selecao_b_id, data_hora, estadio, cidade, rodada) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$_POST['fase_id'], $_POST['selecao_a_id'], $_POST['selecao_b_id'], $_POST['data_hora'], $_POST['estadio'], $_POST['cidade'], (int)$_POST['rodada']]);
        header('Location: /admin/jogos');
    }

    public function edit($id) {
        AdminMiddleware::handle();
        $pdo = Database::getConnection();
        $jogo = $pdo->prepare("SELECT * FROM jogos WHERE id = ?");
        $jogo->execute([(int)$id]);
        
        View::render('admin/jogos/form', [
            'jogo' => $jogo->fetch(),
            'selecoes' => $pdo->query("SELECT id, nome FROM selecoes WHERE ativo = TRUE")->fetchAll(),
            'fases' => $pdo->query("SELECT * FROM fases ORDER BY ordem")->fetchAll(),
            'title' => 'Editar Jogo - Admin'
        ]);
    }

    public function update($id) {
        AdminMiddleware::handle();
        $pdo = Database::getConnection();
        
        $golsA = $_POST['gols_a'] !== '' ? (int)$_POST['gols_a'] : null;
        $golsB = $_POST['gols_b'] !== '' ? (int)$_POST['gols_b'] : null;
        $status = $_POST['status'];
        $rodada = (int)$_POST['rodada'];

        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare("UPDATE jogos SET gols_a = ?, gols_b = ?, status = ?, rodada = ? WHERE id = ?");
            $stmt->execute([$golsA, $golsB, $status, $rodada, (int)$id]);

            // Se o jogo está encerrado, recalcular TODOS os palpites para este jogo
            if ($status === 'encerrado' && $golsA !== null && $golsB !== null) {
                $palpites = $pdo->prepare("SELECT id, usuario_id, gols_a, gols_b FROM palpites WHERE jogo_id = ?");
                $palpites->execute([(int)$id]);

                foreach ($palpites->fetchAll() as $p) {
                    $pontos = CalculoPontuacaoService::calcular($golsA, $golsB, $p['gols_a'], $p['gols_b']);
                    
                    // Atualiza pontos do palpite
                    $pdo->prepare("UPDATE palpites SET pontos_ganhos = ?, processado = TRUE WHERE id = ?")
                        ->execute([$pontos, $p['id']]);

                    // Recalcula o total do usuário baseado na soma de todos os seus palpites processados
                    $pdo->prepare("
                        UPDATE pontuacoes 
                        SET pts_resultados = (SELECT COALESCE(SUM(pontos_ganhos), 0) FROM palpites WHERE usuario_id = ? AND processado = TRUE)
                        WHERE usuario_id = ?
                    ")->execute([$p['usuario_id'], $p['usuario_id']]);
                }
            }
            
            $pdo->commit();
        } catch (\Exception $e) {
            $pdo->rollBack();
        }

        header('Location: /admin/jogos');
    }

    public function delete($id) {
        AdminMiddleware::handle();
        $pdo = Database::getConnection();
        
        $pdo->beginTransaction();
        try {
            // Remover gols registrados para este jogo
            $pdo->prepare("DELETE FROM gols_jogo WHERE jogo_id = ?")->execute([(int)$id]);
            // Remover palpites para este jogo
            $pdo->prepare("DELETE FROM palpites WHERE jogo_id = ?")->execute([(int)$id]);
            // Remover o jogo
            $pdo->prepare("DELETE FROM jogos WHERE id = ?")->execute([(int)$id]);
            
            $pdo->commit();
        } catch (\Exception $e) {
            $pdo->rollBack();
        }

        header('Location: /admin/jogos');
    }
}
