<!DOCTYPE html>
<html class="dark" lang="pt-br">
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Bolão da Copa - Login</title>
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
        body {
            font-family: 'Sora', sans-serif;
            background: radial-gradient(circle at right top, rgb(35, 166, 70) 0%, rgb(0, 57, 17) 100%);
            overflow-x: hidden;
            min-height: 100dvh;
        }
        .bg-pattern {
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M30 0l25.98 15v30L30 60 4.02 45V15z' fill-opacity='0.03' fill='%2365df76'/%3E%3C/svg%3E");
            background-size: 80px 80px;
        }
        .animate-float { animation: subtle-float 8s ease-in-out infinite; }
        @keyframes subtle-float { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-10px); } }
    </style>
</head>
<body class="text-white relative flex flex-col items-center justify-start pt-10 min-h-screen">

<div class="fixed inset-0 overflow-hidden pointer-events-none z-0">
    <div class="absolute inset-0 bg-pattern opacity-60"></div>
</div>

<main class="relative z-10 w-full max-w-sm px-6 flex flex-col items-center">
    <header class="text-center mb-6">
        <h1 class="relative">
            <img src="/assets/logo.svg" alt="Bolão da Copa" class="h-32 w-auto mx-auto">
        </h1>
    </header>

    <div class="w-full">
        <div class="mb-6 text-center">
            <h2 class="text-xl font-bold">Bem-vindo, Craque!</h2>
            <p class="text-gray-300">Acesse sua conta para começar os palpites.</p>
            <?php if (isset($error)): ?><p class="text-red-400 mt-2"><?= htmlspecialchars($error) ?></p><?php endif; ?>
        </div>
        
        <form method="POST" action="/login" class="space-y-4">
            <div class="space-y-1">
                <label class="text-xs font-bold text-gray-300 ml-1 uppercase tracking-wider" for="nome">Usuário</label>
                <div class="relative">
                    <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">person</span>
                    <input class="w-full bg-[#1A2C38]/50 border border-white/10 rounded-xl py-3 pl-12 pr-4 text-white placeholder:text-gray-500 focus:outline-none focus:ring-2 focus:ring-primary/50 transition-all" id="nome" name="nome" placeholder="Seu usuário" type="text" required>
                </div>
            </div>
            
            <div class="space-y-1">
                <label class="text-xs font-bold text-gray-300 ml-1 uppercase tracking-wider" for="senha">Senha</label>
                <div class="relative">
                    <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">lock</span>
                    <input class="w-full bg-[#1A2C38]/50 border border-white/10 rounded-xl py-3 pl-12 pr-4 text-white placeholder:text-gray-500 focus:outline-none focus:ring-2 focus:ring-primary/50 transition-all" id="senha" name="senha" placeholder="••••••••" type="password" required>
                </div>
            </div>

            <div class="pt-2">
                <button class="w-full bg-yellow-400 hover:bg-yellow-500 text-[#0D1B2A] font-bold text-lg py-3 rounded-xl uppercase tracking-widest transition-all" type="submit">ENTRAR</button>
            </div>
        </form>
        
        <div class="mt-6 text-center">
            <p class="text-gray-300">Ainda não tem conta? <a class="text-primary font-bold hover:underline ml-1" href="/register">Cadastre-se</a></p>
        </div>
    </div>
</main>
</body>
</html>
