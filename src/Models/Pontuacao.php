<?php

namespace App\Models;

use App\Config\Database;
use PDO;

class Pontuacao {
    public static function getRanking(int $limit = 50): array {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            SELECT u.id as usuario_id, u.nome, u.email, p.total 
            FROM pontuacoes p
            JOIN usuarios u ON p.usuario_id = u.id
            WHERE u.role = 'user'
            ORDER BY p.total DESC, u.nome ASC
            LIMIT ?
        ");
        $stmt->execute([$limit]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
