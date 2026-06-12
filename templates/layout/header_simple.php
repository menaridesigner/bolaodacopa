<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'BolãoDaCopa' ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
</head>
<body class="bg-[#050B1A] text-white font-sans min-h-screen">
    <div class="flex min-h-screen">
        <?php 
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (isset($_SESSION['user_id'])): 
            require_once __DIR__ . '/sidebar.php';
        endif; 
        ?>
        <div class="flex-1">
            <main class="container mx-auto p-8">
