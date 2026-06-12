<?php

namespace App\Controllers;

use App\Models\Pontuacao;
use App\Middleware\AuthMiddleware;
use App\Helpers\View;

class RankingController {
    public function index() {
        AuthMiddleware::handle();
        
        $ranking = Pontuacao::getRanking(50);
        
        View::render('user/ranking', [
            'ranking' => $ranking,
            'title' => 'Ranking Geral - BolãoDaCopa'
        ]);
    }
}
