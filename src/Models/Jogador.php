<?php

namespace App\Models;

use App\Config\Database;
use PDO;

class Jogador {
    public static function all(): array {
        $pdo = Database::getConnection();
        $stmt = $pdo->query("SELECT j.*, s.nome as selecao_nome, s.codigo_iso as selecao_iso 
                             FROM jogadores j 
                             JOIN selecoes s ON j.selecao_id = s.id 
                             WHERE j.ativo = TRUE 
                             ORDER BY j.nome ASC");
        return $stmt->fetchAll();
    }
}
