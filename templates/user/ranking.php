<?php
use App\Models\Pontuacao;
$ranking = Pontuacao::getRanking(50); 
?>
<div class="mt-4 animate-in max-w-4xl mx-auto px-4 lg:px-0">
    <!-- Header Alinhado Mobile/Tablet -->
    <div class="flex items-center justify-between mb-8 h-16">
        <h2 class="text-3xl md:text-6xl font-heading text-white font-black uppercase leading-none flex items-center">RANKING GERAL</h2>
        <div class="lg:hidden">
            <?php require __DIR__ . '/../layout/mobile_menu.php'; ?>
        </div>
    </div>
    
    <div class="bg-[#162636] rounded-xl border border-white/5 shadow-md overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-900/50 text-text-muted uppercase text-xs tracking-widest">
                        <th class="p-4 md:p-6">Posição</th>
                        <th class="p-4 md:p-6">Participante</th>
                        <th class="p-4 md:p-6 text-right">Pontos</th>
                    </tr>
                </thead>
                <tbody class="text-white">
                    <?php foreach ($ranking as $index => $u): ?>
                        <tr class="border-t border-white/5 hover:bg-white/5 transition cursor-pointer" onclick="openUserModal(<?= $u['usuario_id'] ?>, '<?= htmlspecialchars($u['nome']) ?>')">
                            <td class="p-4 md:p-6 font-heading text-xl md:text-2xl font-bold">
                                <?php if ($index === 0) echo '🥇'; elseif ($index === 1) echo '🥈'; elseif ($index === 2) echo '🥉'; else echo "#" . ($index + 1); ?>
                            </td>
                            <td class="p-4 md:p-6 font-bold text-sm md:text-base"><?= htmlspecialchars($u['nome']) ?></td>
                            <td class="p-4 md:p-6 text-right font-heading text-xl md:text-2xl text-primary"><?= $u['total'] ?> pts</td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
