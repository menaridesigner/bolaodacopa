<div class="animate-in max-w-7xl mx-auto px-4 lg:px-0">
    <div class="flex items-center justify-between mb-8 h-16 overflow-hidden">
        <h2 class="text-3xl md:text-6xl font-heading text-white font-black uppercase leading-none">PAINEL ADMIN</h2>
        <div class="lg:hidden flex items-center">
            <?php require __DIR__ . '/../layout/mobile_menu.php'; ?>
        </div>
    </div>

    <!-- KPIs -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
        <div class="bg-[#162636] p-6 rounded-xl border border-white/5 shadow-lg">
            <h3 class="text-text-muted text-xs uppercase tracking-widest mb-2">Total de Usuários</h3>
            <div class="text-4xl font-heading font-bold text-primary"><?= $stats['total_usuarios'] ?></div>
        </div>
        <div class="bg-[#162636] p-6 rounded-xl border border-white/5 shadow-lg">
            <h3 class="text-text-muted text-xs uppercase tracking-widest mb-2">Palpites Realizados</h3>
            <div class="text-4xl font-heading font-bold text-secondary"><?= $stats['total_palpites'] ?></div>
        </div>
        <div class="bg-[#162636] p-6 rounded-xl border border-white/5 shadow-lg">
            <h3 class="text-text-muted text-xs uppercase tracking-widest mb-2">Jogos Pendentes</h3>
            <div class="text-4xl font-heading font-bold text-white"><?= $stats['jogos_pendentes'] ?></div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Jogos de Hoje -->
        <div class="bg-[#162636] rounded-xl border border-white/5 shadow-lg overflow-hidden">
            <div class="p-6 border-b border-white/10 flex justify-between items-center">
                <h3 class="font-heading text-xl text-white uppercase tracking-wider">Jogos de Hoje</h3>
                <a href="/admin/jogos" class="text-xs text-primary hover:underline">Ver Todos</a>
            </div>
            <div class="p-0 overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-slate-900/50 text-[10px] uppercase text-text-muted">
                        <tr>
                            <th class="p-4">Hora</th>
                            <th class="p-4">Confronto</th>
                            <th class="p-4 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        <?php foreach ($jogosHoje as $j): ?>
                            <tr class="border-t border-white/5 hover:bg-white/5 transition">
                                <td class="p-4 text-white font-bold"><?= date('H:i', strtotime($j['data_hora'])) ?></td>
                                <td class="p-4 text-white">
                                    <?= $j['selecao_a_nome'] ?> x <?= $j['selecao_b_nome'] ?>
                                    <?php if ($j['status'] === 'encerrado'): ?>
                                        <div class="text-primary font-bold text-xs mt-1">Resultado: <?= $j['gols_a'] ?> x <?= $j['gols_b'] ?></div>
                                    <?php endif; ?>
                                </td>
                                <td class="p-4 text-center">
                                    <span class="px-2 py-1 rounded text-[10px] font-bold <?= $j['status'] === 'encerrado' ? 'bg-green-500/20 text-green-500' : 'bg-yellow-500/20 text-yellow-500' ?>">
                                        <?= strtoupper($j['status']) ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($jogosHoje)): ?>
                            <tr><td colspan="3" class="p-8 text-center text-text-muted italic">Nenhum jogo para hoje.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Top Ranking Geral -->
        <div class="bg-[#162636] rounded-xl border border-white/5 shadow-lg overflow-hidden">
            <div class="p-6 border-b border-white/10">
                <h3 class="font-heading text-xl text-white uppercase tracking-wider">Top Ranking Geral</h3>
            </div>
            <div class="p-6 space-y-4">
                <?php foreach ($topRanking as $idx => $r): ?>
                    <div class="flex items-center justify-between py-2 border-b border-white/5 last:border-0 cursor-pointer hover:bg-white/5 transition px-2 rounded-sm" onclick="openUserModal(<?= $r['usuario_id'] ?>, '<?= htmlspecialchars($r['nome']) ?>')">
                        <div class="flex items-center gap-3">
                            <span class="text-xs opacity-50"><?= $idx + 1 ?>º</span>
                            <span class="font-bold text-white"><?= htmlspecialchars($r['nome']) ?></span>
                        </div>
                        <div class="font-heading text-primary"><?= $r['total'] ?> pts</div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Últimos Cadastros -->
        <div class="bg-[#162636] rounded-xl border border-white/5 shadow-lg overflow-hidden">
            <div class="p-6 border-b border-white/10">
                <h3 class="font-heading text-xl text-white uppercase tracking-wider">Últimos Cadastros</h3>
            </div>
            <div class="p-0 overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-slate-900/50 text-[10px] uppercase text-text-muted">
                        <tr>
                            <th class="p-4">Data/Hora</th>
                            <th class="p-4">Usuário</th>
                            <th class="p-4">E-mail</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        <?php foreach ($ultimosCadastros as $u): ?>
                            <tr class="border-t border-white/5 hover:bg-white/5 transition">
                                <td class="p-4 text-text-muted"><?= date('d/m H:i', strtotime($u['created_at'])) ?></td>
                                <td class="p-4 text-white font-bold"><?= htmlspecialchars($u['nome']) ?></td>
                                <td class="p-4 text-text-muted"><?= htmlspecialchars($u['email']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Últimos Palpites -->
        <div class="bg-[#162636] rounded-xl border border-white/5 shadow-lg overflow-hidden">
            <div class="p-6 border-b border-white/10">
                <h3 class="font-heading text-xl text-white uppercase tracking-wider">Últimos Palpites</h3>
            </div>
            <div class="p-0 overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-slate-900/50 text-[10px] uppercase text-text-muted">
                        <tr>
                            <th class="p-4">Data/Hora</th>
                            <th class="p-4">Palpite</th>
                            <th class="p-4">Usuário</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        <?php foreach ($ultimosPalpites as $p): ?>
                            <tr class="border-t border-white/5 hover:bg-white/5 transition">
                                <td class="p-4 text-text-muted"><?= date('d/m H:i', strtotime($p['created_at'])) ?></td>
                                <td class="p-4 text-primary font-bold"><?= $p['selecao_a_nome'] ?> <?= $p['gols_a'] ?> x <?= $p['gols_b'] ?> <?= $p['selecao_b_nome'] ?></td>
                                <td class="p-4 text-white"><?= htmlspecialchars($p['usuario_nome']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
