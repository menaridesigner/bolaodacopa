<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$isLoggedIn = isset($_SESSION['user_id']);
$user = $isLoggedIn ? \App\Models\User::findById($_SESSION['user_id']) : null;
$currentPath = $_SERVER['REQUEST_URI'];
$isAdminPath = strpos($currentPath, '/admin') === 0;
?>
<!-- Botão Hamburguer -->
<button id="mobile-menu-toggle" class="lg:hidden text-white transition relative z-[100] flex items-center justify-center w-12 h-12">
    <span class="material-symbols-outlined text-4xl">menu</span>
</button>

<!-- Overlay do Menu Mobile -->
<div id="mobile-menu" class="hidden fixed inset-0 bg-[#162636] z-[90] flex flex-col">
    <!-- Header Interno -->
    <div class="flex items-center justify-between px-6 h-16 border-b border-white/10 shrink-0 mt-4">
        <a href="/" class="text-xl font-bold text-primary flex items-center gap-2 font-heading">
            <span class="material-symbols-outlined text-2xl">sports_soccer</span> 
            <span>BOLÃO DA COPA</span>
        </a>
        <div class="w-12"></div>
    </div>

    <nav class="flex flex-col gap-1 p-6 flex-grow overflow-y-auto">
        <?php if ($isAdminPath): ?>
            <a href="/admin" class="flex items-center gap-3 p-3 rounded-sm hover:bg-primary/10 hover:text-primary transition <?= $currentPath === '/admin' ? 'bg-primary/10 text-primary' : 'text-text-muted' ?>">
                <span class="material-symbols-outlined">dashboard</span> <span>Dashboard Admin</span>
            </a>
            <a href="/admin/jogos" class="flex items-center gap-3 p-3 rounded-sm hover:bg-primary/10 hover:text-primary transition <?= strpos($currentPath, '/admin/jogos') === 0 ? 'bg-primary/10 text-primary' : 'text-text-muted' ?>">
                <span class="material-symbols-outlined">sports_soccer</span> <span>Jogos</span>
            </a>
            <a href="/admin/selecoes" class="flex items-center gap-3 p-3 rounded-sm hover:bg-primary/10 hover:text-primary transition <?= strpos($currentPath, '/admin/selecoes') === 0 ? 'bg-primary/10 text-primary' : 'text-text-muted' ?>">
                <span class="material-symbols-outlined">flag</span> <span>Seleções</span>
            </a>
            <a href="/admin/usuarios" class="flex items-center gap-3 p-3 rounded-sm hover:bg-primary/10 hover:text-primary transition <?= strpos($currentPath, '/admin/usuarios') === 0 ? 'bg-primary/10 text-primary' : 'text-text-muted' ?>">
                <span class="material-symbols-outlined">group</span> <span>Usuários</span>
            </a>
            <a href="/admin/classificacao" class="flex items-center gap-3 p-3 rounded-sm hover:bg-primary/10 hover:text-primary transition <?= $currentPath === '/admin/classificacao' ? 'bg-primary/10 text-primary' : 'text-text-muted' ?>">
                <span class="material-symbols-outlined">table_chart</span> <span>Classificação</span>
            </a>
            <a href="/admin/ranking" class="flex items-center gap-3 p-3 rounded-sm hover:bg-primary/10 hover:text-primary transition <?= strpos($currentPath, '/admin/ranking') === 0 ? 'bg-primary/10 text-primary' : 'text-text-muted' ?>">
                <span class="material-symbols-outlined">leaderboard</span> <span>Ranking</span>
            </a>
            <a href="/admin/configuracoes" class="flex items-center gap-3 p-3 rounded-sm hover:bg-primary/10 hover:text-primary transition <?= strpos($currentPath, '/admin/configuracoes') === 0 ? 'bg-primary/10 text-primary' : 'text-text-muted' ?>">
                <span class="material-symbols-outlined">settings</span> <span>Configurações</span>
            </a>
        <?php else: ?>
            <a href="/" class="flex items-center gap-3 p-3 rounded-sm hover:bg-primary/10 hover:text-primary transition <?= $currentPath === '/' ? 'bg-primary/10 text-primary' : 'text-text-muted' ?>">
                <span class="material-symbols-outlined">dashboard</span> <span>Dashboard</span>
            </a>
            <a href="/jogos" class="flex items-center gap-3 p-3 rounded-sm hover:bg-primary/10 hover:text-primary transition <?= $currentPath === '/jogos' ? 'bg-primary/10 text-primary' : 'text-text-muted' ?>">
                <span class="material-symbols-outlined">sports_soccer</span> <span>Jogos</span>
            </a>
            <a href="/classificacao" class="flex items-center gap-3 p-3 rounded-sm hover:bg-primary/10 hover:text-primary transition <?= $currentPath === '/classificacao' ? 'bg-primary/10 text-primary' : 'text-text-muted' ?>">
                <span class="material-symbols-outlined">table_chart</span> <span>Classificação</span>
            </a>
            <a href="/ranking" class="flex items-center gap-3 p-3 rounded-sm hover:bg-primary/10 hover:text-primary transition <?= $currentPath === '/ranking' ? 'bg-primary/10 text-primary' : 'text-text-muted' ?>">
                <span class="material-symbols-outlined">leaderboard</span> <span>Ranking</span>
            </a>
            <?php if ($user && $user['role'] === 'admin'): ?>
                <hr class="border-white/10 my-2">
                <a href="/admin" class="flex items-center gap-3 p-3 rounded-sm hover:bg-primary/10 text-secondary transition">
                    <span class="material-symbols-outlined">admin_panel_settings</span> <span>Painel Admin</span>
                </a>
            <?php endif; ?>
        <?php endif; ?>
        
        <a href="/logout" class="flex items-center gap-3 p-3 rounded-sm hover:bg-slate-700 text-gray-400 transition">
            <span class="material-symbols-outlined">logout</span> <span>Sair</span>
        </a>
    </nav>

    <div class="border-t border-white/10 p-6 mt-auto">
        <?php if ($user): ?>
            <div>
                <p class="font-bold text-white"><?= htmlspecialchars($user['nome']) ?></p>
                <p class="text-xs text-text-muted"><?= htmlspecialchars($user['email']) ?></p>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
    (function() {
        const toggle = document.getElementById('mobile-menu-toggle');
        const menu = document.getElementById('mobile-menu');
        
        if (toggle && menu) {
            toggle.addEventListener('click', () => {
                const isHidden = menu.classList.contains('hidden');
                if (isHidden) {
                    menu.classList.remove('hidden');
                    toggle.querySelector('.material-symbols-outlined').innerText = 'close';
                    toggle.classList.add('fixed', 'top-6', 'right-4');
                    toggle.classList.remove('relative');
                    document.body.style.overflow = 'hidden';
                } else {
                    menu.classList.add('hidden');
                    toggle.querySelector('.material-symbols-outlined').innerText = 'menu';
                    toggle.classList.remove('fixed', 'top-6', 'right-4');
                    toggle.classList.add('relative');
                    document.body.style.overflow = '';
                }
            });
        }
    })();
</script>
