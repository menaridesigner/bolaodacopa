<div class="animate-in max-w-5xl mx-auto px-4 md:px-0">
    <!-- Header Alinhado Mobile/Tablet -->
    <div class="flex items-center justify-between mb-8 h-16">
        <h2 class="text-3xl md:text-6xl font-heading text-white font-black uppercase leading-none flex items-center">CONFIGURAÇÕES</h2>
        <div class="lg:hidden">
            <?php require __DIR__ . '/../../layout/mobile_menu.php'; ?>
        </div>
    </div>

    <div class="bg-[#162636] rounded-xl border border-white/5 shadow-lg overflow-hidden p-6 md:p-8">
        <form method="POST" action="/admin/configuracoes" class="space-y-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <?php foreach ($configuracoes as $c): ?>
                    <div class="space-y-2">
                        <label class="text-xs font-bold text-text-muted uppercase tracking-widest" for="<?= $c['chave'] ?>">
                            <?= htmlspecialchars($c['descricao']) ?>
                        </label>
                        <input type="text" name="config[<?= $c['chave'] ?>]" id="<?= $c['chave'] ?>" value="<?= htmlspecialchars($c['valor']) ?>" 
                               class="w-full bg-slate-900 border border-white/10 rounded-lg p-4 text-white focus:outline-none focus:border-primary transition-all">
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="pt-6 border-t border-white/10 flex justify-end">
                <button type="submit" class="w-full md:w-auto bg-primary hover:bg-primary-dark text-white font-bold py-4 px-12 rounded-xl transition shadow-lg uppercase tracking-widest">
                    Salvar Alterações
                </button>
            </div>
        </form>
    </div>
</div>
