<?php

namespace App\Helpers;

class View {
    public static function render(string $view, array $data = [], string $title = 'BolãoDaCopa', bool $showHeader = true) {
        // Extrair variáveis para o escopo do template
        extract($data);

        // Header
        if ($showHeader) {
            require_once __DIR__ . '/../../templates/layout/header.php';
        } else {
            // Se não mostrar header, pelo menos carregar o container base para layout fullpage
            require_once __DIR__ . '/../../templates/layout/header_simple.php';
        }
        
        // Conteúdo da View
        $viewPath = __DIR__ . '/../../templates/' . $view . '.php';
        if (file_exists($viewPath)) {
            require_once $viewPath;
        } else {
            echo "<p>Erro: View '$view' não encontrada.</p>";
        }

        // Footer
        require_once __DIR__ . '/../../templates/layout/footer.php';
    }

    public static function renderSimple(string $view, array $data = []) {
        extract($data);
        $viewPath = __DIR__ . '/../../templates/' . $view . '.php';
        if (file_exists($viewPath)) {
            require_once $viewPath;
        } else {
            echo "<p>Erro: View '$view' não encontrada.</p>";
        }
    }
}
