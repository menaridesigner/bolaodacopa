<?php

namespace App\Models;

use App\Config\Database;
use PDO;

class User {
    public static function create(string $nome, string $senha): int|false {
        $pdo = Database::getConnection();
        $hash = password_hash($senha, PASSWORD_DEFAULT);
        
        $stmt = $pdo->prepare("INSERT INTO usuarios (nome, email, senha_hash) VALUES (?, ?, ?) RETURNING id");
        $stmt->execute([$nome, $nome . '@bolao.com', $hash]);
        $userId = $stmt->fetchColumn();

        if ($userId) {
            $pdo->prepare("INSERT INTO pontuacoes (usuario_id, pts_resultados) VALUES (?, 0)")->execute([$userId]);
            return $userId;
        }
        
        return false;
    }

    public static function findByNome(string $nome): array|false {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE nome = ? AND ativo = TRUE");
        $stmt->execute([$nome]);
        return $stmt->fetch();
    }

    public static function findById(int $id): array|false {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE id = ? AND ativo = TRUE");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public static function updateOnboarding(int $id, string $nome): bool {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("UPDATE usuarios SET nome = ?, updated_at = NOW() WHERE id = ?");
        return $stmt->execute([$nome, $id]);
    }
}
