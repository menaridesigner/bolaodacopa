<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'BolãoDaCopa' ?></title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    
    <!-- Styles -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#00C853',
                        'primary-dark': '#00a844',
                        secondary: '#FFD600',
                        'bg-dark': '#0D1B2A',
                        'bg-card': '#162636',
                        'text-main': '#F0F4F8',
                        danger: '#FF3D3D'
                    }
                }
            }
        }
    </script>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
</head>
<body class="bg-bg-dark text-text-main font-sans min-h-screen">
    <div class="flex min-h-screen">
        <?php 
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (isset($_SESSION['user_id'])): 
            // Esconde a sidebar nas telas menores
            echo '<div class="hidden lg:block">';
            if (strpos($_SERVER['REQUEST_URI'], '/admin') === 0) {
                require_once __DIR__ . '/sidebar_admin.php';
            } else {
                require_once __DIR__ . '/sidebar.php';
            }
            echo '</div>';
        endif; 
        ?>
        <div class="flex-1 w-full overflow-x-hidden">
            <main class="container mx-auto p-4 md:p-8">
