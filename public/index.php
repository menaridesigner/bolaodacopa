<?php

// Definir fuso horário para Brasília
date_default_timezone_set('America/Sao_Paulo');

// Tratamento para arquivos estáticos no PHP built-in server
if (php_sapi_name() === 'cli-server') {
    $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    if ($path !== '/' && file_exists(__DIR__ . $path)) {
        return false;
    }
}

require_once __DIR__ . '/../vendor/autoload.php';

use Dotenv\Dotenv;
use Bramus\Router\Router;
use App\Config\Database;

// Carregar variáveis de ambiente (safeLoad não quebra se o .env não existir)
$dotenv = Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->safeLoad();

// Inicializar Roteador
$router = new Router();

// Namespace padrão dos Controllers
$router->setNamespace('\App\Controllers');

// Home e Jogos
$router->get('/', 'GameController@index');
$router->get('/jogos', 'GameController@listAll');
$router->get('/ranking', 'RankingController@index');
$router->get('/classificacao', 'StandingController@index');
$router->get('/palpitar/(\d+)', 'GameController@showPalpite');
$router->post('/palpitar/(\d+)', 'GameController@salvarPalpite');

// Rotas de Autenticação
$router->get('/login', 'AuthController@showLogin');
$router->post('/login', 'AuthController@login');
$router->get('/register', 'AuthController@showRegister');
$router->post('/register', 'AuthController@register');
$router->get('/onboarding', 'AuthController@showOnboarding');
$router->post('/onboarding', 'AuthController@onboarding');
$router->get('/logout', 'AuthController@logout');

$router->get('/admin/jogadores', 'AdminPlayerController@index');
$router->get('/admin/jogadores/novo', 'AdminPlayerController@create');
$router->post('/admin/jogadores/novo', 'AdminPlayerController@store');
$router->get('/admin/jogadores/editar/(\d+)', 'AdminPlayerController@edit');
$router->post('/admin/jogadores/editar/(\d+)', 'AdminPlayerController@update');
$router->post('/admin/jogadores/excluir/(\d+)', 'AdminPlayerController@delete');

$router->get('/admin/usuarios', 'AdminUserController@index');
$router->get('/admin/usuarios/editar/(\d+)', 'AdminUserController@edit');
$router->post('/admin/usuarios/editar/(\d+)', 'AdminUserController@update');
$router->post('/admin/usuarios/excluir/(\d+)', 'AdminUserController@delete');

$router->get('/admin/selecoes', 'AdminTeamController@index');
$router->get('/admin/selecoes/novo', 'AdminTeamController@create');
$router->post('/admin/selecoes/novo', 'AdminTeamController@store');
$router->get('/admin/selecoes/editar/(\d+)', 'AdminTeamController@edit');
$router->post('/admin/selecoes/editar/(\d+)', 'AdminTeamController@update');
$router->post('/admin/selecoes/excluir/(\d+)', 'AdminTeamController@delete');

$router->get('/admin/jogos', 'AdminGameController@index');
$router->get('/admin/jogos/novo', 'AdminGameController@create');
$router->post('/admin/jogos/novo', 'AdminGameController@store');
$router->get('/admin/jogos/editar/(\d+)', 'AdminGameController@edit');
$router->post('/admin/jogos/editar/(\d+)', 'AdminGameController@update');
$router->post('/admin/jogos/excluir/(\d+)', 'AdminGameController@delete');
$router->get('/admin/classificacao', 'StandingController@adminIndex');
$router->get('/admin/configuracoes', 'AdminConfigController@index');

$router->post('/admin/configuracoes/atualizar', 'AdminConfigController@update');
$router->get('/admin/ranking', 'AdminRankingController@index');
$router->get('/admin', 'AdminController@index');
$router->get('/api/status', 'ApiController@status');
$router->get('/api/user-palpites/(\d+)', 'ApiController@getUserPredictions');
$router->get('/api/check-username/(.+)', 'ApiController@checkUsername');
$router->get('/api/check-email/(.+)', 'ApiController@checkEmail');
$router->run();
