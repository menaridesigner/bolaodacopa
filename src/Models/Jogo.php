<?php

namespace App\Models;

use App\Config\Database;
use PDO;

class Jogo {
    public static function proximos(int $limit = 5): array {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            SELECT j.*, 
                   s1.nome as selecao_a_nome, s1.codigo_iso as selecao_a_iso,
                   s2.nome as selecao_b_nome, s2.codigo_iso as selecao_b_iso,
                   f.nome as fase_nome
            FROM jogos j
            JOIN selecoes s1 ON j.selecao_a_id = s1.id
            JOIN selecoes s2 ON j.selecao_b_id = s2.id
            JOIN fases f ON j.fase_id = f.id
            WHERE j.data_hora > NOW() - interval '2 hours'
            ORDER BY j.data_hora ASC
            LIMIT ?
        ");
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    }

    public static function findById(int $id): array|false {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            SELECT j.*, 
                   s1.nome as selecao_a_nome, s1.codigo_iso as selecao_a_iso,
                   s2.nome as selecao_b_nome, s2.codigo_iso as selecao_b_iso,
                   f.nome as fase_nome
            FROM jogos j
            JOIN selecoes s1 ON j.selecao_a_id = s1.id
            JOIN selecoes s2 ON j.selecao_b_id = s2.id
            JOIN fases f ON j.fase_id = f.id
            WHERE j.id = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
}
