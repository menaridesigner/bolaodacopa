<div class="mt-4 animate-in max-w-7xl mx-auto px-4 md:px-0">
    <!-- Header Alinhado Mobile/Tablet -->
    <div class="flex items-center justify-between mb-8 h-16 overflow-hidden">
        <h2 class="text-3xl md:text-6xl font-heading text-white font-black uppercase leading-none">CLASSIFICAÇÃO ADMIN</h2>
        <div class="lg:hidden flex items-center">
            <?php require __DIR__ . '/../layout/mobile_menu.php'; ?>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-8">
        <?php foreach ($classificacao as $grupo => $times): ?>
            <div class="bg-[#162636] rounded-xl border border-white/5 shadow-2xl overflow-hidden flex flex-col">
                <header class="bg-slate-800 p-4 border-b border-white/10">
                    <h3 class="font-heading text-xl text-primary uppercase tracking-widest">Grupo <?= $grupo ?></h3>
                </header>
                
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse min-w-[400px]">
                        <thead>
                            <tr class="bg-slate-900/50 text-[10px] text-text-muted uppercase tracking-tighter">
                                <th class="p-3">Equipe</th>
                                <th class="p-3 text-center">Pts</th>
                                <th class="p-3 text-center">PJ</th>
                                <th class="p-3 text-center">V</th>
                                <th class="p-3 text-center">E</th>
                                <th class="p-3 text-center">D</th>
                                <th class="p-3 text-center">GM</th>
                                <th class="p-3 text-center">GC</th>
                                <th class="p-3 text-center font-bold text-white">SG</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm">
                            <?php foreach ($times as $index => $t): ?>
                                <tr class="border-t border-white/5 hover:bg-white/5 transition <?= $index < 2 ? 'bg-primary/5' : '' ?>">
                                    <td class="p-3 flex items-center gap-2">
                                        <span class="text-[10px] opacity-50 w-3"><?= $index + 1 ?></span>
                                        <img src="https://flagcdn.com/w20/<?= strtolower($t['codigo_iso']) ?>.png" class="w-5 h-3.5 rounded-sm object-cover shadow-sm">
                                        <span class="font-bold text-white truncate max-w-[80px]"><?= htmlspecialchars($t['nome']) ?></span>
                                    </td>
                                    <td class="p-3 text-center font-bold text-primary"><?= $t['pts'] ?></td>
                                    <td class="p-3 text-center text-text-muted"><?= $t['pj'] ?></td>
                                    <td class="p-3 text-center"><?= $t['vit'] ?></td>
                                    <td class="p-3 text-center"><?= $t['e'] ?></td>
                                    <td class="p-3 text-center"><?= $t['der'] ?></td>
                                    <td class="p-3 text-center"><?= $t['gm'] ?></td>
                                    <td class="p-3 text-center"><?= $t['gc'] ?></td>
                                    <td class="p-3 text-center font-bold <?= $t['sg'] >= 0 ? 'text-green-400' : 'text-red-400' ?>">
                                        <?= $t['sg'] > 0 ? '+'.$t['sg'] : $t['sg'] ?>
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
