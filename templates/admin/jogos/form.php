<div class="animate-in max-w-5xl mx-auto">
    <div class="flex items-center justify-between mb-8">
        <h2 class="text-3xl md:text-6xl font-heading text-white font-black uppercase"><?= isset($jogo) ? 'EDITAR' : 'NOVO' ?> JOGO</h2>
        <?php require __DIR__ . '/../../layout/mobile_menu.php'; ?>
    </div>
    
    <div class="bg-[#162636] p-6 md:p-8 rounded-xl border border-white/5 shadow-md">
        <form method="POST" action="<?= isset($jogo) ? '/admin/jogos/editar/' . $jogo['id'] : '/admin/jogos/novo' ?>" class="space-y-6">
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-text-muted text-xs uppercase tracking-wider mb-2">Seleção A</label>
                    <select name="selecao_a_id" class="w-full bg-[#1A2C38] border border-white/10 rounded-lg p-3 text-white focus:border-primary transition outline-none">
                        <?php foreach ($selecoes as $s): ?>
                            <option value="<?= $s['id'] ?>" <?= (isset($jogo) && $jogo['selecao_a_id'] == $s['id']) ? 'selected' : '' ?>><?= $s['nome'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-text-muted text-xs uppercase tracking-wider mb-2">Seleção B</label>
                    <select name="selecao_b_id" class="w-full bg-[#1A2C38] border border-white/10 rounded-lg p-3 text-white focus:border-primary transition outline-none">
                        <?php foreach ($selecoes as $s): ?>
                            <option value="<?= $s['id'] ?>" <?= (isset($jogo) && $jogo['selecao_b_id'] == $s['id']) ? 'selected' : '' ?>><?= $s['nome'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-text-muted text-xs uppercase tracking-wider mb-2">Fase</label>
                <select name="fase_id" class="w-full bg-[#1A2C38] border border-white/10 rounded-lg p-3 text-white focus:border-primary transition outline-none">
                    <?php foreach ($fases as $f): ?>
                        <option value="<?= $f['id'] ?>" <?= (isset($jogo) && $jogo['fase_id'] == $f['id']) ? 'selected' : '' ?>><?= $f['nome'] ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label class="block text-text-muted text-xs uppercase tracking-wider mb-2">Rodada</label>
                <select name="rodada" class="w-full bg-[#1A2C38] border border-white/10 rounded-lg p-3 text-white focus:border-primary transition outline-none" required>
                    <?php for($i=1; $i<=3; $i++): ?>
                        <option value="<?= $i ?>" <?= (isset($jogo) && $jogo['rodada'] == $i) ? 'selected' : '' ?>><?= $i ?>ª Rodada</option>
                    <?php endfor; ?>
                </select>
            </div>

            <div>
                <label class="block text-text-muted text-xs uppercase tracking-wider mb-2">Data/Hora</label>
                <input type="datetime-local" name="data_hora" value="<?= isset($jogo) ? date('Y-m-d\TH:i', strtotime($jogo['data_hora'])) : '' ?>" 
                       class="w-full bg-[#1A2C38] border border-white/10 rounded-lg p-3 text-white focus:border-primary transition outline-none" required>
            </div>

            <?php if (isset($jogo)): ?>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label class="block text-text-muted text-xs uppercase tracking-wider mb-2">Gols A</label>
                    <input type="number" name="gols_a" value="<?= $jogo['gols_a'] ?>"
                           class="w-full bg-[#1A2C38] border border-white/10 rounded-lg p-3 text-white focus:border-primary transition outline-none">
                </div>
                <div>
                    <label class="block text-text-muted text-xs uppercase tracking-wider mb-2">Gols B</label>
                    <input type="number" name="gols_b" value="<?= $jogo['gols_b'] ?>"
                           class="w-full bg-[#1A2C38] border border-white/10 rounded-lg p-3 text-white focus:border-primary transition outline-none">
                </div>
                <div>
                    <label class="block text-text-muted text-xs uppercase tracking-wider mb-2">Status</label>
                    <select name="status" class="w-full bg-[#1A2C38] border border-white/10 rounded-lg p-3 text-white focus:border-primary transition outline-none">
                        <?php foreach (['agendado', 'ao_vivo', 'encerrado', 'cancelado'] as $s): ?>
                            <option value="<?= $s ?>" <?= $jogo['status'] == $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <?php endif; ?>

            <div class="pt-4 flex flex-col md:flex-row gap-4">
                <button type="submit" class="flex-1 bg-primary hover:bg-primary-dark text-white font-bold py-4 px-6 rounded-lg transition uppercase tracking-wider shadow-md">
                    Salvar Jogo
                </button>
                <a href="/admin/jogos" class="flex-1 bg-slate-700 hover:bg-slate-600 text-white font-bold py-4 px-6 rounded-lg text-center transition uppercase tracking-wider">
                    Cancelar
                </a>
            </div>
        </form>
    </div>
</div>
