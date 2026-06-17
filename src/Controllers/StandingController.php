<?php

namespace App\Controllers;

use App\Middleware\AuthMiddleware;
use App\Middleware\AdminMiddleware;
use App\Helpers\View;
use App\Config\Database;

class StandingController {
    public function index() {
        AuthMiddleware::handle();
        $classificacao = $this->getStandings();
        
        View::render('user/classificacao', [
            'classificacao' => $classificacao,
            'title' => 'Classificação - BolãoDaCopa'
        ]);
    }

    public function adminIndex() {
        AdminMiddleware::handle();
        $classificacao = $this->getStandings();
        
        View::render('admin/classificacao', [
            'classificacao' => $classificacao,
            'title' => 'Classificação Admin - BolãoDaCopa'
        ]);
    }

    private function getStandings() {
        $pdo = Database::getConnection();
        
        $sql = "
            WITH resultados AS (
                SELECT 
                    selecao_a_id AS selecao_id,
                    gols_a AS gols_pro,
                    gols_b AS gols_contra,
                    CASE WHEN gols_a > gols_b THEN 3 WHEN gols_a = gols_b THEN 1 ELSE 0 END AS pontos,
                    CASE WHEN gols_a > gols_b THEN 1 ELSE 0 END AS vitoria,
                    CASE WHEN gols_a = gols_b THEN 1 ELSE 0 END AS empate,
                    CASE WHEN gols_a < gols_b THEN 1 ELSE 0 END AS derrota
                FROM jogos WHERE status = 'encerrado'
                UNION ALL
                SELECT 
                    selecao_b_id AS selecao_id,
                    gols_b AS gols_pro,
                    gols_a AS gols_contra,
                    CASE WHEN gols_b > gols_a THEN 3 WHEN gols_b = gols_a THEN 1 ELSE 0 END AS pontos,
                    CASE WHEN gols_b > gols_a THEN 1 ELSE 0 END AS vitoria,
                    CASE WHEN gols_b = gols_a THEN 1 ELSE 0 END AS empate,
                    CASE WHEN gols_b < gols_a THEN 1 ELSE 0 END AS derrota
                FROM jogos WHERE status = 'encerrado'
            ),
            stats AS (
                SELECT 
                    selecao_id,
                    COUNT(*) AS pj,
                    SUM(pontos) AS pts,
                    SUM(vitoria) AS vit,
                    SUM(empate) AS e,
                    SUM(derrota) AS der,
                    SUM(gols_pro) AS gm,
                    SUM(gols_contra) AS gc,
                    SUM(gols_pro - gols_contra) AS sg
                FROM resultados
                GROUP BY selecao_id
            )
            SELECT s.id, s.nome, s.grupo, s.codigo_iso,
                   COALESCE(st.pts, 0) as pts, COALESCE(st.pj, 0) as pj, 
                   COALESCE(st.vit, 0) as vit, COALESCE(st.e, 0) as e, COALESCE(st.der, 0) as der,
                   COALESCE(st.gm, 0) as gm, COALESCE(st.gc, 0) as gc, COALESCE(st.sg, 0) as sg
            FROM selecoes s
            LEFT JOIN stats st ON s.id = st.selecao_id
            WHERE s.ativo = TRUE
            ORDER BY s.grupo, pts DESC, sg DESC, gm DESC;
        ";

        $stmt = $pdo->query($sql);
        $dados = $stmt->fetchAll();
        
        $grupos = [];
        foreach ($dados as $row) {
            $grupos[$row['grupo']][] = $row;
        }
        
        return $grupos;
    }
}
