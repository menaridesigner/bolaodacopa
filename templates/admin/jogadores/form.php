<div class="animate-in max-w-2xl mx-auto">
    <div class="flex items-center justify-between mb-8">
        <h2 class="text-3xl md:text-6xl font-heading text-white font-black uppercase"><?= isset($jogador) ? 'EDITAR' : 'NOVO' ?> JOGADOR</h2>
        <?php require __DIR__ . '/../../layout/mobile_menu.php'; ?>
    </div>
    
    <div class="bg-[#162636] p-6 md:p-8 rounded-xl border border-white/5 shadow-md">
        <form method="POST" action="<?= isset($jogador) ? '/admin/jogadores/editar/' . $jogador['id'] : '/admin/jogadores/novo' ?>" class="space-y-6">
            
            <div>
                <label class="block text-text-muted text-xs uppercase tracking-wider mb-2">Nome</label>
                <input type="text" name="nome" value="<?= htmlspecialchars($jogador['nome'] ?? '') ?>" 
                       class="w-full bg-[#1A2C38] border border-white/10 rounded-lg p-3 text-white focus:border-primary transition outline-none" required>
            </div>
            
            <div>
                <label class="block text-text-muted text-xs uppercase tracking-wider mb-2">Seleção</label>
                <select name="selecao_id" class="w-full bg-[#1A2C38] border border-white/10 rounded-lg p-3 text-white focus:border-primary transition outline-none">
                    <?php foreach ($selecoes as $s): ?>
                        <option value="<?= $s['id'] ?>" <?= (isset($jogador) && $jogador['selecao_id'] == $s['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($s['nome']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label class="block text-text-muted text-xs uppercase tracking-wider mb-2">Posição</label>
                <input type="text" name="posicao" value="<?= htmlspecialchars($jogador['posicao'] ?? '') ?>" 
                       class="w-full bg-[#1A2C38] border border-white/10 rounded-lg p-3 text-white focus:border-primary transition outline-none" required>
            </div>

            <?php if (isset($jogador)): ?>
            <div class="flex items-center gap-3">
                <input type="checkbox" name="ativo" id="ativo" <?= $jogador['ativo'] ? 'checked' : '' ?> 
                       class="w-5 h-5 accent-primary cursor-pointer">
                <label for="ativo" class="text-white font-bold cursor-pointer">Jogador Ativo</label>
            </div>
            <?php endif; ?>

            <div class="pt-4 flex flex-col md:flex-row gap-4">
                <button type="submit" class="flex-1 bg-primary hover:bg-primary-dark text-white font-bold py-4 px-6 rounded-lg transition uppercase tracking-wider shadow-md">
                    Salvar Jogador
                </button>
                <a href="/admin/jogadores" class="flex-1 bg-slate-700 hover:bg-slate-600 text-white font-bold py-4 px-6 rounded-lg text-center transition uppercase tracking-wider">
                    Cancelar
                </a>
            </div>
        </form>
    </div>
</div>
