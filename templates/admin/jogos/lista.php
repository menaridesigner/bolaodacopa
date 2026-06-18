<div class="animate-in max-w-7xl mx-auto px-4 md:px-0">
    <!-- Header Alinhado Mobile/Tablet -->
    <div class="flex items-center justify-between mb-8 h-16">
        <h2 class="text-3xl md:text-6xl font-heading text-white font-black uppercase tracking-tight leading-none flex items-center">GERENCIAR JOGOS</h2>
        <div class="flex items-center gap-4">
            <a href="/admin/jogos/novo" class="bg-primary hover:bg-primary-dark text-white font-bold py-2 px-6 rounded-lg text-sm transition hidden md:block uppercase">NOVO JOGO</a>
            <div class="lg:hidden">
                <?php require __DIR__ . '/../../layout/mobile_menu.php'; ?>
            </div>
        </div>
    </div>

    <!-- Botão Novo Jogo Mobile -->
    <div class="md:hidden mb-6">
        <a href="/admin/jogos/novo" class="block w-full bg-primary hover:bg-primary-dark text-white text-center font-bold py-4 rounded-lg transition uppercase tracking-widest text-sm">NOVO JOGO</a>
    </div>

    <div class="space-y-8">
        <?php 
        $count = 0;
        foreach ($jogosAgrupados as $tituloGrupo => $jogosRodada): 
            $count++;
            // Abre o primeiro bloco por padrão, fecha os outros
            $isHidden = ($count > 1) ? 'hidden' : '';
            $icon = ($count > 1) ? '▲' : '▼';
        ?>
            <div class="bg-transparent rounded-xl overflow-hidden border border-white/5 mb-4">
                <button class="w-full flex justify-between items-center p-6 bg-slate-800 hover:bg-slate-700 transition" onclick="toggleFase(this)">
                    <h3 class="font-heading text-2xl text-primary uppercase"><?= htmlspecialchars($tituloGrupo) ?></h3>
                    <span class="text-white text-2xl arrow-icon"><?= $icon ?></span>
                </button>
                
                <div class="fase-content <?= $isHidden ?> overflow-x-auto">
                    <table class="w-full text-left border-collapse min-w-[800px]">
                        <thead>
                            <tr class="bg-slate-900/50 text-text-muted uppercase text-[9px] md:text-xs tracking-widest">
                                <th class="p-3 md:p-6">Partida</th>
                                <th class="p-3 md:p-6 text-center">Confronto</th>
                                <th class="p-3 md:p-6 text-right">Status / Ações</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm">
                            <?php foreach ($jogosRodada as $j): ?>
                                <tr class="border-t border-white/5 hover:bg-white/5 transition">
                                    <td class="p-3 md:p-6">
                                        <div class="text-white font-bold text-xs md:text-base"><?= date('d/m H:i', strtotime($j['data_hora'])) ?></div>
                                        <div class="text-[9px] md:text-[10px] text-text-muted uppercase tracking-widest"><?= htmlspecialchars($j['cidade']) ?></div>
                                    </td>
                                    <td class="p-3 md:p-6 text-center">
                                        <div class="flex items-center justify-center gap-2 md:gap-4">
                                            <span class="hidden md:inline text-right w-24 truncate font-bold text-white"><?= $j['selecao_a_nome'] ?></span>
                                            <img src="https://flagcdn.com/w40/<?= strtolower($j['selecao_a_iso']) ?>.png" class="w-6 h-4 md:w-10 md:h-7 rounded shadow-sm object-cover">
                                            <div class="font-heading text-sm md:text-2xl text-primary px-2 md:px-4 bg-slate-900/50 rounded-lg whitespace-nowrap"><?= $j['gols_a'] ?? '-' ?> x <?= $j['gols_b'] ?? '-' ?></div>
                                            <img src="https://flagcdn.com/w40/<?= strtolower($j['selecao_b_iso']) ?>.png" class="w-6 h-4 md:w-10 md:h-7 rounded shadow-sm object-cover">
                                            <span class="hidden md:inline text-left w-24 truncate font-bold text-white"><?= $j['selecao_b_nome'] ?></span>
                                        </div>
                                        <!-- Nome das seleções em Mobile -->
                                        <div class="md:hidden mt-1 text-[9px] text-text-muted font-bold uppercase tracking-tighter">
                                            <?= $j['selecao_a_nome'] ?> x <?= $j['selecao_b_nome'] ?>
                                        </div>
                                    </td>
                                    <td class="p-3 md:p-6 text-right">
                                        <div class="flex flex-col md:flex-row items-end md:items-center justify-end gap-2">
                                            <span class="px-2 py-0.5 rounded text-[8px] md:text-[10px] font-bold tracking-widest <?= $j['status'] === 'encerrado' ? 'bg-green-500/20 text-green-500' : 'bg-yellow-500/20 text-yellow-500' ?>">
                                                <?= strtoupper($j['status']) ?>
                                            </span>
                                            <div class="flex gap-2">
                                                <a href="/admin/jogos/editar/<?= $j['id'] ?>" class="p-2 bg-slate-800 hover:bg-primary/20 text-white hover:text-primary rounded transition shadow-sm">
                                                    <span class="material-symbols-outlined text-xs md:text-sm">edit</span>
                                                </a>
                                                <form method="POST" action="/admin/jogos/excluir/<?= $j['id'] ?>" onsubmit="return confirm('Excluir jogo permanentemente?');">
                                                    <button type="submit" class="p-2 bg-slate-800 hover:bg-red-500/20 text-white hover:text-red-500 rounded transition shadow-sm">
                                                        <span class="material-symbols-outlined text-xs md:text-sm">delete</span>
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<script>
    function toggleFase(btn) {
        const content = btn.nextElementSibling;
        const icon = btn.querySelector('.arrow-icon');
        content.classList.toggle('hidden');
        icon.textContent = content.classList.contains('hidden') ? '▲' : '▼';
    }
</script>
