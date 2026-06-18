<?php
use App\Models\Pontuacao;
$ranking = Pontuacao::getRanking(100); 
?>
<div class="mt-4 animate-in max-w-5xl mx-auto px-4 lg:px-0">
    <!-- Header Alinhado Mobile/Tablet -->
    <div class="flex items-center justify-between mb-8 h-16 overflow-hidden">
        <h2 class="text-3xl md:text-6xl font-heading text-white font-black uppercase tracking-tight leading-none">RANKING ADMIN</h2>
        <div class="lg:hidden flex items-center">
            <?php require __DIR__ . '/../layout/mobile_menu.php'; ?>
        </div>
    </div>

    <div class="bg-[#162636] rounded-xl border border-white/5 shadow-2xl overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-900/50 text-text-muted uppercase text-[10px] md:text-xs tracking-widest">
                    <th class="p-3 md:p-6 w-16 md:w-20 text-center">Pos</th>
                    <th class="p-3 md:p-6">Participante</th>
                    <th class="p-3 md:p-6 text-right w-24 md:w-32">Pontos</th>
                </tr>
            </thead>
            <tbody class="text-white">
                <?php foreach ($ranking as $index => $u): ?>
                    <tr class="border-t border-white/5 hover:bg-white/5 transition cursor-pointer" onclick="openUserModal(<?= $u['usuario_id'] ?>, '<?= htmlspecialchars($u['nome']) ?>')">
                        <td class="p-3 md:p-6 text-center">
                            <span class="font-heading text-lg md:text-2xl font-bold <?= $index < 3 ? 'text-secondary' : 'text-text-muted' ?>">
                                #<?= $index + 1 ?>
                            </span>
                        </td>
                        <td class="p-3 md:p-6">
                            <div class="font-bold text-xs md:text-base text-white truncate max-w-[120px] md:max-w-none"><?= htmlspecialchars($u['nome']) ?></div>
                            <div class="text-[9px] md:text-[11px] text-text-muted truncate max-w-[120px] md:max-w-none"><?= htmlspecialchars($u['email']) ?></div>
                        </td>
                        <td class="p-3 md:p-6 text-right">
                            <div class="font-heading text-lg md:text-2xl text-primary font-bold whitespace-nowrap">
                                <?= $u['total'] ?> <span class="text-[9px] md:text-[10px] uppercase tracking-tighter opacity-70">pts</span>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
