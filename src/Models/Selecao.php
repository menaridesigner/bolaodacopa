<?php

namespace App\Models;

use App\Config\Database;
use PDO;

class Selecao {
    public static function all(): array {
        $pdo = Database::getConnection();
        $stmt = $pdo->query("SELECT * FROM selecoes WHERE ativo = TRUE ORDER BY nome ASC");
        return $stmt->fetchAll();
    }
}
