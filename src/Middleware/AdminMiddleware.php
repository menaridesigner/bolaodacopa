<?php

namespace App\Middleware;

use App\Models\User;

class AdminMiddleware {
    public static function handle() {
        // Primeiro valida se está autenticado
        $user = \App\Middleware\AuthMiddleware::handle();

        if ($user['role'] !== 'admin') {
            header('Location: /');
            exit;
        }

        return $user;
    }
}
