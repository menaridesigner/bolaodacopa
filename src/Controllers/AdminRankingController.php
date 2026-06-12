<?php

namespace App\Controllers;

use App\Middleware\AdminMiddleware;
use App\Models\Pontuacao;
use App\Helpers\View;

class AdminRankingController {
    public function index() {
        AdminMiddleware::handle();
        $ranking = Pontuacao::getRanking(50);
        
        View::render('admin/ranking', [
            'ranking' => $ranking,
            'title' => 'Ranking - Admin'
        ]);
    }
}
