<div class="animate-in max-w-5xl mx-auto">
    <div class="flex items-center justify-between mb-8">
        <h2 class="text-3xl md:text-6xl font-heading text-white font-black uppercase"><?= isset($selecao) ? 'EDITAR' : 'NOVA' ?> SELEÇÃO</h2>
        <?php require __DIR__ . '/../../layout/mobile_menu.php'; ?>
    </div>
    
    <div class="bg-[#162636] p-6 md:p-8 rounded-xl border border-white/5 shadow-md">
        <form method="POST" action="<?= isset($selecao) ? '/admin/selecoes/editar/' . $selecao['id'] : '/admin/selecoes/novo' ?>" class="space-y-6">
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-text-muted text-xs uppercase tracking-wider mb-2">Nome</label>
                    <input type="text" name="nome" value="<?= isset($selecao) ? htmlspecialchars($selecao['nome']) : '' ?>" 
                           class="w-full bg-[#1A2C38] border border-white/10 rounded-lg p-3 text-white focus:border-primary transition outline-none" required>
                </div>
                <div>
                    <label class="block text-text-muted text-xs uppercase tracking-wider mb-2">Código ISO (2 letras)</label>
                    <input type="text" name="codigo_iso" value="<?= isset($selecao) ? htmlspecialchars($selecao['codigo_iso']) : '' ?>" 
                           class="w-full bg-[#1A2C38] border border-white/10 rounded-lg p-3 text-white focus:border-primary transition outline-none" maxlength="2" required>
                </div>
            </div>

            <div>
                <label class="block text-text-muted text-xs uppercase tracking-wider mb-2">Grupo</label>
                <input type="text" name="grupo" value="<?= isset($selecao) ? htmlspecialchars($selecao['grupo']) : '' ?>" 
                       class="w-full bg-[#1A2C38] border border-white/10 rounded-lg p-3 text-white focus:border-primary transition outline-none" maxlength="1" required>
            </div>

            <?php if (isset($selecao)): ?>
            <div class="flex items-center gap-3">
                <input type="checkbox" name="ativo" id="ativo" <?= $selecao['ativo'] ? 'checked' : '' ?> 
                       class="w-5 h-5 accent-primary cursor-pointer">
                <label for="ativo" class="text-white font-bold cursor-pointer">Seleção Ativa</label>
            </div>
            <?php endif; ?>

            <div class="pt-4 flex flex-col md:flex-row gap-4">
                <button type="submit" class="flex-1 bg-primary hover:bg-primary-dark text-white font-bold py-4 px-6 rounded-lg transition uppercase tracking-wider shadow-md">
                    Salvar Seleção
                </button>
                <a href="/admin/selecoes" class="flex-1 bg-slate-700 hover:bg-slate-600 text-white font-bold py-4 px-6 rounded-lg text-center transition uppercase tracking-wider">
                    Cancelar
                </a>
            </div>
        </form>
    </div>
</div>
