<!DOCTYPE html>
<html class="dark" lang="pt-br">
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Bolão da Copa - Cadastro</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;500;600;700;800&amp;display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet">
    <script id="tailwind-config">
      tailwind.config = {
        darkMode: "class",
        theme: {
          extend: {
            "colors": {
                    "primary": "#65df76",
                    "primary-dark": "#23a646",
                    "secondary": "#fffbff",
                    "secondary-fixed": "#ffe243",
                    "on-secondary-container": "#716200"
            }
          },
        },
      }
    </script>
    <style>
        body { font-family: 'Sora', sans-serif; background: radial-gradient(circle at right top, rgb(35, 166, 70) 0%, rgb(0, 57, 17) 100%); min-height: 100dvh; }
        .bg-pattern { background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M30 0l25.98 15v30L30 60 4.02 45V15z' fill-opacity='0.03' fill='%2365df76'/%3E%3C/svg%3E"); background-size: 80px 80px; }
        .animate-float { animation: subtle-float 8s ease-in-out infinite; }
        @keyframes subtle-float { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-10px); } }
    </style>
</head>
<body class="text-white relative flex flex-col items-center justify-center min-h-screen">

<div class="fixed inset-0 overflow-hidden pointer-events-none z-0">
    <div class="absolute inset-0 bg-pattern opacity-60"></div>
</div>

<main class="relative z-10 w-full max-w-sm px-6 flex flex-col items-center">
    <header class="text-center mb-10">
        <h1 class="relative">
            <img src="/assets/logo.svg" alt="Bolão da Copa" class="h-48 w-auto mx-auto">
        </h1>
    </header>

    <div class="w-full">
        <div class="mb-8 text-center">
            <h2 class="text-xl font-bold">Crie sua conta, Craque!</h2>
            <p class="text-gray-300">Preencha os dados abaixo para começar.</p>
            <?php if (isset($error) && $error !== 'Nome de usuário indisponível.' && $error !== 'E-mail já cadastrado.'): ?><p class="text-red-400 mt-2"><?= htmlspecialchars($error) ?></p><?php endif; ?>
        </div>
        
        <form method="POST" action="/register" class="space-y-6">
            <div class="space-y-2">
                <label class="text-xs font-bold text-gray-300 ml-1 uppercase tracking-wider" for="nome">Nome de Craque</label>
                <div class="relative">
                    <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">person</span>
                    <input class="w-full bg-[#1A2C38]/50 border border-white/10 rounded-xl py-4 pl-12 pr-4 text-white placeholder:text-gray-500 focus:outline-none focus:ring-2 focus:ring-primary/50 transition-all" id="nome" name="nome" placeholder="Seu usuário" type="text" required>
                </div>
                <p id="username-feedback" class="text-red-400 text-xs mt-1 hidden"></p>
            </div>
            
            <div class="space-y-2">
                <label class="text-xs font-bold text-gray-300 ml-1 uppercase tracking-wider" for="email">E-mail</label>
                <div class="relative">
                    <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">mail</span>
                    <input class="w-full bg-[#1A2C38]/50 border border-white/10 rounded-xl py-4 pl-12 pr-4 text-white placeholder:text-gray-500 focus:outline-none focus:ring-2 focus:ring-primary/50 transition-all" id="email" name="email" placeholder="seu@email.com" type="email" required>
                </div>
                <p id="email-feedback" class="text-red-400 text-xs mt-1 hidden"></p>
            </div>
            
            <div class="space-y-2">
                <label class="text-xs font-bold text-gray-300 ml-1 uppercase tracking-wider" for="senha">Senha</label>
                <div class="relative">
                    <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">lock</span>
                    <input class="w-full bg-[#1A2C38]/50 border border-white/10 rounded-xl py-4 pl-12 pr-4 text-white placeholder:text-gray-500 focus:outline-none focus:ring-2 focus:ring-primary/50 transition-all" id="senha" name="senha" placeholder="••••••••" type="password" required>
                </div>
            </div>

            <div class="pt-4">
                <button class="w-full bg-yellow-400 hover:bg-yellow-500 text-[#0D1B2A] font-bold text-lg py-4 rounded-xl uppercase tracking-widest transition-all" type="submit">CADASTRAR</button>
            </div>
        </form>
        
        <div class="mt-8 text-center">
            <p class="text-gray-300">Já tem uma conta? <a class="text-primary font-bold hover:underline ml-1" href="/login">Entre aqui</a></p>
        </div>
    </div>
</main>

<script>
    const nomeInput = document.getElementById('nome');
    const nomeFeedback = document.getElementById('username-feedback');
    const emailInput = document.getElementById('email');
    const emailFeedback = document.getElementById('email-feedback');

    // Bloqueia espaço no teclado e remove espaços ao digitar/colar
    nomeInput.addEventListener('keydown', (e) => {
        if (e.key === ' ') e.preventDefault();
    });

    nomeInput.addEventListener('input', () => {
        nomeInput.value = nomeInput.value.replace(/\s+/g, '');
    });

    nomeInput.addEventListener('blur', async () => {
        const nome = nomeInput.value.trim().replace(/\s+/g, '');
        if(!nome) return;
        
        const res = await fetch('/api/check-username/' + encodeURIComponent(nome));
        const data = await res.json();
        
        if(!data.available) {
            nomeFeedback.innerText = 'Nome de usuário indisponível.';
            nomeFeedback.classList.remove('hidden');
        } else {
            nomeFeedback.classList.add('hidden');
        }
    });

    emailInput.addEventListener('blur', async () => {
        const email = emailInput.value.trim();
        if(!email) return;
        
        const res = await fetch('/api/check-email/' + encodeURIComponent(email));
        const data = await res.json();
        
        if(!data.available) {
            emailFeedback.innerText = 'E-mail já cadastrado.';
            emailFeedback.classList.remove('hidden');
        } else {
            emailFeedback.classList.add('hidden');
        }
    });
</script>

</body>
</html>
