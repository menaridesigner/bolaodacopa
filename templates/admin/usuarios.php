<div class="animate-in max-w-7xl mx-auto px-4 md:px-0">
    <div class="flex items-center justify-between mb-8 h-16 overflow-hidden">
        <h2 class="text-2xl md:text-6xl font-heading text-white font-black uppercase tracking-tight whitespace-nowrap leading-none">GERENCIAR USUÁRIOS</h2>
        <div class="lg:hidden flex items-center">
            <?php require __DIR__ . '/../layout/mobile_menu.php'; ?>
        </div>
    </div>

    <div class="bg-[#162636] rounded-xl border border-white/5 shadow-2xl overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-900/50 text-text-muted uppercase text-[10px] md:text-xs tracking-widest">
                    <th class="p-3 md:p-6">Usuário / E-mail</th>
                    <th class="p-3 md:p-6 text-center w-20 md:w-32">Status</th>
                    <th class="p-3 md:p-6 text-center w-16 md:w-24">Editar</th>
                    <th class="p-3 md:p-6 text-center w-16 md:w-24">Excluir</th>
                </tr>
            </thead>
            <tbody class="text-sm">
                <?php foreach ($usuarios as $u): ?>
                    <?php $isAdmin = ($u['role'] === 'admin'); ?>
                    <tr class="border-t border-white/5 hover:bg-white/5 transition">
                        <td class="p-3 md:p-6">
                            <div class="flex flex-col gap-0.5">
                                <div class="text-white font-bold text-xs md:text-base flex items-center gap-2">
                                    <?= htmlspecialchars($u['nome']) ?>
                                    <span class="text-[8px] md:text-[10px] uppercase tracking-tighter bg-slate-800 px-1 rounded text-text-muted"><?= $u['role'] ?></span>
                                </div>
                                <div class="text-[10px] md:text-xs text-text-muted truncate max-w-[150px] md:max-w-none"><?= htmlspecialchars($u['email']) ?></div>
                            </div>
                        </td>
                        <td class="p-3 md:p-6 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <?php if ($u['ativo']): ?>
                                    <span class="w-2 h-2 rounded-full bg-green-500 shadow-[0_0_8px_rgba(34,197,94,0.5)]"></span>
                                    <span class="hidden md:inline text-[10px] text-green-500 font-bold uppercase tracking-widest">Ativo</span>
                                <?php else: ?>
                                    <span class="w-2 h-2 rounded-full bg-red-500 shadow-[0_0_8px_rgba(239,68,68,0.5)]"></span>
                                    <span class="hidden md:inline text-[10px] text-red-500 font-bold uppercase tracking-widest">Inativo</span>
                                <?php endif; ?>
                            </div>
                        </td>
                        <td class="p-3 md:p-6 text-center">
                            <?php if ($isAdmin): ?>
                                <span class="inline-flex p-2 bg-slate-800/50 text-white/20 rounded cursor-not-allowed" title="Administradores não podem ser editados aqui">
                                    <span class="material-symbols-outlined text-sm md:text-base">edit_off</span>
                                </span>
                            <?php else: ?>
                                <a href="/admin/usuarios/editar/<?= $u['id'] ?>" class="inline-flex p-2 bg-slate-800 hover:bg-primary/20 text-white hover:text-primary rounded transition">
                                    <span class="material-symbols-outlined text-sm md:text-base">edit</span>
                                </a>
                            <?php endif; ?>
                        </td>
                        <td class="p-3 md:p-6 text-center">
                            <?php if ($isAdmin): ?>
                                <span class="inline-flex p-2 bg-slate-800/50 text-white/20 rounded cursor-not-allowed" title="Administradores não podem ser excluídos">
                                    <span class="material-symbols-outlined text-sm md:text-base">person_remove</span>
                                </span>
                            <?php else: ?>
                                <form method="POST" action="/admin/usuarios/excluir/<?= $u['id'] ?>" onsubmit="return confirm('Tem certeza que deseja excluir o usuário <?= htmlspecialchars($u['nome']) ?>?');">
                                    <button type="submit" class="inline-flex p-2 bg-slate-800 hover:bg-red-500/20 text-white hover:text-red-500 rounded transition">
                                        <span class="material-symbols-outlined text-sm md:text-base">delete</span>
                                    </button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
