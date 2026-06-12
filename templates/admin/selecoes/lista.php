<div class="animate-in max-w-7xl mx-auto px-4 md:px-0">
    <!-- Header Alinhado Mobile/Tablet -->
    <div class="flex items-center justify-between mb-8 h-16 overflow-hidden">
        <h2 class="text-3xl md:text-6xl font-heading text-white font-black uppercase tracking-tight leading-none">GERENCIAR SELEÇÕES</h2>
        <div class="flex items-center gap-4">
            <a href="/admin/selecoes/nova" class="bg-primary hover:bg-primary-dark text-white font-bold py-2 px-6 rounded-lg text-sm transition hidden md:block uppercase">NOVA SELEÇÃO</a>
            <div class="lg:hidden flex items-center">
                <?php require __DIR__ . '/../../layout/mobile_menu.php'; ?>
            </div>
        </div>
    </div>


    <!-- Botão Mobile -->
    <div class="md:hidden mb-6">
        <a href="/admin/selecoes/nova" class="block w-full bg-primary hover:bg-primary-dark text-white text-center font-bold py-4 rounded-lg transition uppercase tracking-widest text-sm">NOVA SELEÇÃO</a>
    </div>

    <div class="bg-[#162636] rounded-xl border border-white/5 shadow-2xl overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-900/50 text-text-muted uppercase text-[10px] md:text-xs tracking-widest">
                    <th class="p-3 md:p-6">Seleção</th>
                    <th class="p-3 md:p-6 text-center">Grupo</th>
                    <th class="p-3 md:p-6 text-right">Ações</th>
                </tr>
            </thead>
            <tbody class="text-sm">
                <?php foreach ($selecoes as $s): ?>
                    <tr class="border-t border-white/5 hover:bg-white/5 transition">
                        <td class="p-3 md:p-6">
                            <div class="flex items-center gap-3">
                                <img src="https://flagcdn.com/w40/<?= strtolower($s['codigo_iso']) ?>.png" class="w-8 h-6 md:w-10 md:h-7 rounded shadow-sm object-cover flex-shrink-0">
                                <div class="min-w-0">
                                    <div class="text-white font-bold text-xs md:text-base truncate"><?= htmlspecialchars($s['nome']) ?></div>
                                    <div class="text-[9px] text-text-muted font-mono uppercase"><?= $s['codigo_iso'] ?></div>
                                </div>
                            </div>
                        </td>
                        <td class="p-3 md:p-6 text-center">
                            <span class="px-2 py-1 rounded bg-slate-800 text-primary font-bold text-xs md:text-sm"><?= $s['grupo'] ?></span>
                        </td>
                        <td class="p-3 md:p-6 text-right">
                            <a href="/admin/selecoes/editar/<?= $s['id'] ?>" class="inline-flex p-2 bg-slate-800 hover:bg-primary/20 text-white hover:text-primary rounded transition">
                                <span class="material-symbols-outlined text-sm">edit</span>
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
