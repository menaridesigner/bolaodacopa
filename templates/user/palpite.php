<div style="max-width: 700px; margin: 40px auto;">
    <div class="card p-8 bg-[#162636] border border-white/10 rounded-3xl shadow-2xl">
        <div class="text-center mb-8">
            <h3 class="text-primary font-heading text-lg uppercase tracking-widest"><?= $jogo['fase_nome'] ?></h3>
            <p class="text-slate-400"><?= date('d/m/Y H:i', strtotime($jogo['data_hora'])) ?> • <?= $jogo['estadio'] ?></p>
            
            <?php if ($palpite): ?>
                <div class="mt-4 inline-block bg-primary/10 text-primary px-4 py-2 rounded-full text-sm font-bold">
                    ✅ Você já tem um palpite salvo!
                </div>
            <?php endif; ?>
        </div>

        <form method="POST" action="/palpitar/<?= $jogo['id'] ?>">
            <div class="flex items-center justify-around my-10">
                <!-- Seleção A -->
                <div class="text-center flex-1">
                    <img src="https://flagcdn.com/w160/<?= strtolower($jogo['selecao_a_iso']) ?>.png" 
                         class="w-24 h-16 object-cover rounded-lg shadow-lg mx-auto mb-4">
                    <h2 class="text-2xl font-bold"><?= $jogo['selecao_a_nome'] ?></h2>
                    <input type="number" name="gols_a" value="<?= $palpite['gols_a'] ?? 0 ?>" 
                           class="w-20 text-4xl text-center font-heading bg-slate-900 border-none rounded-xl mt-4 p-4 text-white" 
                           min="0" max="99" <?= !$podePalpitar ? 'disabled' : '' ?>>
                </div>

                <div class="font-heading text-4xl text-slate-600 px-4">X</div>

                <!-- Seleção B -->
                <div class="text-center flex-1">
                    <img src="https://flagcdn.com/w160/<?= strtolower($jogo['selecao_b_iso']) ?>.png" 
                         class="w-24 h-16 object-cover rounded-lg shadow-lg mx-auto mb-4">
                    <h2 class="text-2xl font-bold"><?= $jogo['selecao_b_nome'] ?></h2>
                    <input type="number" name="gols_b" value="<?= $palpite['gols_b'] ?? 0 ?>" 
                           class="w-20 text-4xl text-center font-heading bg-slate-900 border-none rounded-xl mt-4 p-4 text-white" 
                           min="0" max="99" <?= !$podePalpitar ? 'disabled' : '' ?>>
                </div>
            </div>

            <?php if ($podePalpitar): ?>
                <button type="submit" class="w-full py-4 bg-gradient-to-r from-primary to-green-600 hover:from-primary-dark hover:to-primary text-white font-heading text-2xl rounded-2xl shadow-lg transition-all">
                    <?= $palpite ? 'Atualizar Palpite 🔄' : 'Confirmar Palpite ⚽' ?>
                </button>
            <?php else: ?>
                <div class="bg-red-500/10 text-red-400 p-4 rounded-xl text-center font-bold">
                    🔒 Prazo encerrado para palpites deste jogo.
                </div>
            <?php endif; ?>
        </form>

        <div class="text-center mt-6">
            <a href="<?= $returnTo ?>" class="text-slate-500 hover:text-white transition">← Voltar para os jogos</a>
        </div>
    </div>
</div>
