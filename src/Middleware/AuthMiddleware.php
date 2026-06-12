<?php

namespace App\Middleware;

use App\Models\User;

class AuthMiddleware {
    public static function handle() {
        if (session_status() === PHP_SESSION_NONE) session_start();

        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }

        $user = User::findById($_SESSION['user_id']);
        
        if (!$user) {
            session_destroy();
            header('Location: /login');
            exit;
        }

        return $user;
    }
}
