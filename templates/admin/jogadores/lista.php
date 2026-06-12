<div class="animate-in max-w-7xl mx-auto px-4 md:px-0">
    <!-- Header Alinhado Mobile/Tablet -->
    <div class="flex items-center justify-between mb-8 h-16">
        <h2 class="text-3xl md:text-6xl font-heading text-white font-black uppercase tracking-tight leading-none flex items-center">GERENCIAR JOGADORES</h2>
        <div class="flex items-center gap-4">
            <a href="/admin/jogadores/novo" class="bg-primary hover:bg-primary-dark text-white font-bold py-2 px-6 rounded-lg text-sm transition hidden md:block uppercase">NOVO JOGADOR</a>
            <div class="lg:hidden">
                <?php require __DIR__ . '/../../layout/mobile_menu.php'; ?>
            </div>
        </div>
    </div>


    <!-- Botão Mobile -->
    <div class="md:hidden mb-6">
        <a href="/admin/jogadores/novo" class="block w-full bg-primary hover:bg-primary-dark text-white text-center font-bold py-4 rounded-lg transition uppercase tracking-widest">NOVO JOGADOR</a>
    </div>

    <div class="bg-[#162636] rounded-xl border border-white/5 shadow-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-slate-900/50 text-xs uppercase text-text-muted">
                    <tr>
                        <th class="p-6">ID</th>
                        <th class="p-6">Nome</th>
                        <th class="p-6">Seleção</th>
                        <th class="p-6">Posição</th>
                        <th class="p-6 text-right">Ações</th>
                    </tr>
                </thead>
                <tbody class="text-sm">
                    <?php foreach ($jogadores as $j): ?>
                        <tr class="border-t border-white/5 hover:bg-white/5 transition">
                            <td class="p-6 text-text-muted">#<?= $j['id'] ?></td>
                            <td class="p-6 text-white font-bold"><?= htmlspecialchars($j['nome']) ?></td>
                            <td class="p-6 text-text-muted"><?= htmlspecialchars($j['selecao_nome']) ?></td>
                            <td class="p-6">
                                <span class="px-2 py-1 rounded bg-slate-800 text-white text-[10px] uppercase tracking-widest">
                                    <?= htmlspecialchars($j['posicao']) ?>
                                </span>
                            </td>
                            <td class="p-6 text-right">
                                <div class="flex justify-end gap-2">
                                    <a href="/admin/jogadores/editar/<?= $j['id'] ?>" class="p-2 bg-slate-800 hover:bg-primary/20 text-white hover:text-primary rounded transition">
                                        <span class="material-symbols-outlined text-sm">edit</span>
                                    </a>
                                    <form method="POST" action="/admin/jogadores/excluir/<?= $j['id'] ?>" class="inline" onsubmit="return confirm('Tem certeza que deseja excluir este jogador?');">
                                        <button type="submit" class="p-2 bg-slate-800 hover:bg-red-500/20 text-white hover:text-red-500 rounded transition">
                                            <span class="material-symbols-outlined text-sm">delete</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
