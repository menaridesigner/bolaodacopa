<?php

namespace App\Models;

use App\Config\Database;
use PDO;

class Palpite {
    public static function find(int $userId, int $jogoId): array|false {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM palpites WHERE usuario_id = ? AND jogo_id = ?");
        $stmt->execute([$userId, $jogoId]);
        return $stmt->fetch();
    }

    public static function save(int $userId, int $jogoId, int $golsA, int $golsB): bool {
        $pdo = Database::getConnection();
        
        $existente = self::find($userId, $jogoId);
        
        if ($existente) {
            $stmt = $pdo->prepare("UPDATE palpites SET gols_a = ?, gols_b = ?, created_at = NOW() WHERE id = ?");
            return $stmt->execute([$golsA, $golsB, $existente['id']]);
        } else {
            $stmt = $pdo->prepare("INSERT INTO palpites (usuario_id, jogo_id, gols_a, gols_b) VALUES (?, ?, ?, ?)");
            return $stmt->execute([$userId, $jogoId, $golsA, $golsB]);
        }
    }

    public static function getByUser(int $userId): array {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            SELECT p.*, j.data_hora, 
                   s1.nome as selecao_a_nome, s1.codigo_iso as selecao_a_iso,
                   s2.nome as selecao_b_nome, s2.codigo_iso as selecao_b_iso
            FROM palpites p
            JOIN jogos j ON p.jogo_id = j.id
            JOIN selecoes s1 ON j.selecao_a_id = s1.id
            JOIN selecoes s2 ON j.selecao_b_id = s2.id
            WHERE p.usuario_id = ?
            ORDER BY j.data_hora DESC
        ");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }
}
