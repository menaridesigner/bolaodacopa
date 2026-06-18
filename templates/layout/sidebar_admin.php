<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$isLoggedIn = isset($_SESSION['user_id']);
$user = $isLoggedIn ? \App\Models\User::findById($_SESSION['user_id']) : null;
$currentPath = $_SERVER['REQUEST_URI'];
?>
<aside id="sidebar" class="w-64 bg-[#162636] p-6 flex flex-col border-r border-white/5 h-screen sticky top-0 flex-shrink-0 transition-all duration-300 relative">
    <!-- Botão de Seta na Borda Direita -->
    <button id="toggle-sidebar" class="absolute -right-3 top-10 bg-primary text-white rounded-md p-1 shadow-lg hover:bg-primary-dark transition z-50">
        <span id="toggle-icon" class="material-symbols-outlined text-sm">chevron_left</span>
    </button>

    <div class="mb-8 pb-6 border-b border-white/10 flex items-center justify-between">
        <a href="/" class="text-xl font-bold text-primary flex items-center gap-2 font-heading">
            <span class="material-symbols-outlined text-2xl">sports_soccer</span> 
            <span class="sidebar-text">BOLÃO DA COPA</span>
        </a>
    </div>
    
    <nav class="flex flex-col gap-1 flex-grow">
        <a href="/admin" class="flex items-center gap-3 p-3 rounded-sm hover:bg-primary/10 hover:text-primary transition <?= $currentPath === '/admin' ? 'bg-primary/10 text-primary' : 'text-text-muted' ?>">
            <span class="material-symbols-outlined">dashboard</span> <span class="sidebar-text">Dashboard Admin</span>
        </a>
        <a href="/admin/jogos" class="flex items-center gap-3 p-3 rounded-sm hover:bg-primary/10 hover:text-primary transition <?= strpos($currentPath, '/admin/jogos') === 0 ? 'bg-primary/10 text-primary' : 'text-text-muted' ?>">
            <span class="material-symbols-outlined">sports_soccer</span> <span class="sidebar-text">Jogos</span>
        </a>
        <a href="/admin/selecoes" class="flex items-center gap-3 p-3 rounded-sm hover:bg-primary/10 hover:text-primary transition <?= strpos($currentPath, '/admin/selecoes') === 0 ? 'bg-primary/10 text-primary' : 'text-text-muted' ?>">
            <span class="material-symbols-outlined">flag</span> <span class="sidebar-text">Seleções</span>
        </a>
        <a href="/admin/usuarios" class="flex items-center gap-3 p-3 rounded-sm hover:bg-primary/10 hover:text-primary transition <?= strpos($currentPath, '/admin/usuarios') === 0 ? 'bg-primary/10 text-primary' : 'text-text-muted' ?>">
            <span class="material-symbols-outlined">group</span> <span class="sidebar-text">Usuários</span>
        </a>
        <a href="/admin/classificacao" class="flex items-center gap-3 p-3 rounded-sm hover:bg-primary/10 hover:text-primary transition <?= $currentPath === '/admin/classificacao' ? 'bg-primary/10 text-primary' : 'text-text-muted' ?>">
            <span class="material-symbols-outlined">table_chart</span> <span class="sidebar-text">Classificação</span>
        </a>
        <a href="/admin/ranking" class="flex items-center gap-3 p-3 rounded-sm hover:bg-primary/10 hover:text-primary transition <?= strpos($currentPath, '/admin/ranking') === 0 ? 'bg-primary/10 text-primary' : 'text-text-muted' ?>">
            <span class="material-symbols-outlined">leaderboard</span> <span class="sidebar-text">Ranking</span>
        </a>
        <a href="/admin/configuracoes" class="flex items-center gap-3 p-3 rounded-sm hover:bg-primary/10 hover:text-primary transition <?= strpos($currentPath, '/admin/configuracoes') === 0 ? 'bg-primary/10 text-primary' : 'text-text-muted' ?>">
            <span class="material-symbols-outlined">settings</span> <span class="sidebar-text">Configurações</span>
        </a>
        <a href="/logout" class="flex items-center gap-3 p-3 rounded-sm hover:bg-slate-700 text-gray-400 transition">
            <span class="material-symbols-outlined">logout</span> <span class="sidebar-text">Sair</span>
        </a>
    </nav>

    <div class="border-t border-white/10 pt-5 mt-5">
        <?php if ($user): ?>
            <div class="sidebar-text">
                <p class="font-bold text-white"><?= htmlspecialchars($user['nome']) ?></p>
                <p class="text-xs text-text-muted mb-4"><?= htmlspecialchars($user['email']) ?></p>
            </div>
        <?php endif; ?>
    </div>
</aside>

<script>
    const sidebar = document.getElementById('sidebar');
    const toggleBtn = document.getElementById('toggle-sidebar');
    const toggleIcon = document.getElementById('toggle-icon');
    const sidebarTexts = document.querySelectorAll('.sidebar-text');

    toggleBtn.addEventListener('click', () => {
        sidebar.classList.toggle('w-64');
        sidebar.classList.toggle('w-20');
        
        // Alterna o ícone da seta
        toggleIcon.innerText = sidebar.classList.contains('w-20') ? 'chevron_right' : 'chevron_left';
        
        sidebarTexts.forEach(el => el.classList.toggle('hidden'));
    });
</script>
