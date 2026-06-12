<?php
require_once __DIR__ . '/vendor/autoload.php';
use App\Config\Database;

$pdo = Database::getConnection();
$configs = $pdo->query("SELECT chave, descricao FROM configuracoes")->fetchAll();
foreach ($configs as $c) {
    echo $c['chave'] . ": " . $c['descricao'] . "\n";
}
