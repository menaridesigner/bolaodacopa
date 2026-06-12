<div style="max-width: 450px; margin: 60px auto;">
    <div class="glass-panel p-8 md:p-10 rounded-xl relative overflow-hidden">
        <h2 class="text-3xl font-heading text-white text-center mb-6">Bem-vindo ao Bolão!</h2>
        <p class="text-slate-400 text-center mb-8">Como você quer ser chamado no ranking?</p>

        <form method="POST" action="/onboarding" class="space-y-6">
            <div class="space-y-2 group">
                <input type="text" name="nome" placeholder="Seu apelido" required autofocus
                       class="w-full bg-surface-container/30 border-0 border-b border-white/20 px-0 py-3 text-on-surface transition-all input-focus-glow">
            </div>
            
            <button type="submit" class="w-full bg-secondary-container text-black py-4 font-bold tracking-widest rounded-lg neon-glow-yellow hover:scale-[1.02] active:scale-95 transition-all duration-300 uppercase">
                Entrar 🚀
            </button>
        </form>
    </div>
</div>
