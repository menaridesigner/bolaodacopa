<?php
use App\Models\Pontuacao;
$topRanking = Pontuacao::getRanking(10); 

function formatarLocal($cidade) {
    $mapa = [
        'Cidade do México' => 'Cidade do México, México',
        'Guadalajara' => 'Guadalajara, México',
        'Toronto' => 'Toronto, Canadá',
        'Los Angeles' => 'Los Angeles, EUA',
        'Santa Clara' => 'Santa Clara, EUA',
        'Nova York' => 'Nova York, EUA',
        'Boston' => 'Boston, EUA',
        'Vancouver' => 'Vancouver, Canadá',
        'Houston' => 'Houston, EUA',
        'Filadélfia' => 'Filadélfia, EUA',
        'Dallas' => 'Dallas, EUA',
        'Monterrey' => 'Monterrey, México',
        'Atlanta' => 'Atlanta, EUA',
        'Miami' => 'Miami, EUA',
        'Seattle' => 'Seattle, EUA',
        'Kansas City' => 'Kansas City, EUA'
    ];
    return $mapa[$cidade] ?? $cidade;
}
?>
<div class="mt-4 animate-in max-w-7xl mx-auto px-4 lg:px-0">
    <!-- Header Alinhado Mobile/Tablet -->
    <div class="flex items-center justify-between mb-8 h-16">
        <h2 class="text-3xl md:text-6xl font-heading text-white font-black uppercase leading-none flex items-center">BOLÃO DA COPA</h2>
        <div class="lg:hidden">
            <?php require __DIR__ . '/../layout/mobile_menu.php'; ?>
        </div>
    </div>
    
    <!-- Subtítulo Centralizado Mobile/Tablet -->
    <div class="flex justify-center lg:justify-start items-baseline gap-4 mb-8">
        <span class="text-text-muted text-xl md:text-2xl lg:text-lg uppercase tracking-wider font-heading">Próximos Jogos</span>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-[1fr_350px] gap-8">
        <div class="space-y-6">
            <div class="space-y-2">
                <?php foreach ($jogos as $jogo): ?>
                    <?php 
                        $podePalpitar = \App\Services\PalpiteService::podePalpitar($jogo['id']);
                        $segundos = \App\Services\PalpiteService::segundosRestantes($jogo['data_hora']);
                        $dataJogo = strtotime($jogo['data_hora']);
                    ?>
                    <!-- Match Card -->
                    <main class="w-full overflow-hidden rounded-xl shadow-lg border border-white/5" data-purpose="match-prediction-card">
                        <!-- HeaderBar -->
                        <header id="match-header-<?= $jogo['id'] ?>" class="<?= $podePalpitar ? 'bg-red-600' : ($jogo['status'] === 'encerrado' ? 'bg-green-600' : 'bg-yellow-500') ?> py-2 w-full text-center">
                            <?php if ($podePalpitar): ?>
                                <span class="text-white font-bold text-sm tracking-wide uppercase countdown" data-seconds="<?= $segundos ?>">ENCERRA EM: 00 : 00 : 00 : 00</span>
                            <?php elseif ($jogo['status'] === 'encerrado'): ?>
                                <span class="text-white font-bold text-sm tracking-wide uppercase">ENCERRADO</span>
                            <?php else: ?>
                                <span class="text-[#0D1B2A] font-bold text-sm tracking-wide uppercase">AGUARDANDO</span>
                            <?php endif; ?>
                        </header>

                        <!-- MatchDetails -->
                        <div class="bg-[#1A2C38] p-6 relative">
                            <div class="grid grid-cols-1 md:grid-cols-[240px_1fr_240px] items-center gap-6">
                                <!-- Data e Local -->
                                <section class="text-center md:text-left mb-4 md:mb-0">
                                    <div class="text-white text-lg font-bold"><?= date('d/m - H:i', $dataJogo) ?></div>
                                    <div class="text-gray-400 text-[10px] font-semibold uppercase tracking-widest"><?= formatarLocal(htmlspecialchars($jogo['cidade'])) ?></div>
                                </section>

                                <!-- Times e Confronto (Grid 5 colunas centralizado) -->
                                <section class="grid grid-cols-[1fr_auto_auto_auto_1fr] items-center gap-2">
                                    <div class="flex items-center justify-end gap-2 min-w-0 text-right">
                                        <span class="font-bold text-xs md:text-sm text-white leading-tight"><?= htmlspecialchars($jogo['selecao_a_nome']) ?></span>
                                    </div>
                                    <img src="https://flagcdn.com/w40/<?= strtolower($jogo['selecao_a_iso']) ?>.png" class="w-10 h-7 rounded shadow-lg object-cover ml-2">
                                    
                                    <div id="match-score-<?= $jogo['id'] ?>" class="font-heading text-lg text-primary text-center w-[80px]">
                                        <?php if ($jogo['status'] === 'encerrado'): ?>
                                            <div class="text-white bg-slate-800 px-3 py-1 rounded-lg text-xl"><?= $jogo['gols_a'] ?> x <?= $jogo['gols_b'] ?></div>
                                        <?php else: ?>
                                            <span class="text-gray-400 font-bold text-xl">- x -</span>
                                        <?php endif; ?>
                                    </div>

                                    <img src="https://flagcdn.com/w40/<?= strtolower($jogo['selecao_b_iso']) ?>.png" class="w-10 h-7 rounded shadow-lg object-cover mr-2">
                                    <div class="flex items-center justify-start gap-2 min-w-0 text-left">
                                        <span class="font-bold text-xs md:text-sm text-white leading-tight"><?= htmlspecialchars($jogo['selecao_b_nome']) ?></span>
                                    </div>
                                </section>

                                <!-- Ação -->
                                <section id="match-action-<?= $jogo['id'] ?>" class="text-center md:text-right acao-container mt-4 md:mt-0">
                                    <?php if ($podePalpitar): ?>
                                        <?php if ($jogo['ja_palpitou']): ?>
                                            <a href="/palpitar/<?= $jogo['id'] ?>" class="inline-block bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-6 rounded-lg text-sm transition">EDITAR PALPITE</a>
                                        <?php else: ?>
                                            <a href="/palpitar/<?= $jogo['id'] ?>" class="inline-block bg-[#00C853] hover:bg-green-500 text-white font-bold py-2 px-6 rounded-lg text-sm transition">PALPITAR</a>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span class="text-gray-600 text-sm font-bold uppercase opacity-60 tracking-wider">PALPITE ENCERRADO</span>
                                    <?php endif; ?>
                                </section>
                            </div>
                        </div>
                    </main>
                <?php endforeach; ?>
                
                <div class="mt-6">
                    <a href="/jogos" class="block w-full text-center py-4 bg-slate-800 hover:bg-slate-700 text-white font-bold rounded-lg transition">Ver todos os jogos →</a>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <div class="bg-[#162636] p-6 rounded-xl border border-white/5">
                <div class="flex justify-between items-center mb-6 pb-6 border-b border-white/10">
                    <h3 class="text-text-muted text-sm uppercase tracking-wider font-heading">Sua Pontuação</h3>
                    <div id="user-pontos" class="text-3xl font-heading font-bold text-primary"><?= $pontos ?> pts</div>
                </div>
                <h3 class="mb-4 text-text-muted text-lg uppercase tracking-wider font-heading">Top Ranking</h3>
                <div id="ranking-container">
                    <?php foreach ($topRanking as $index => $u): ?>
                        <div class="flex items-center justify-between py-3 border-b border-white/5 last:border-0 cursor-pointer hover:bg-white/5 transition" onclick="openUserModal(<?= $u['usuario_id'] ?>, '<?= htmlspecialchars($u['nome']) ?>')">
                            <div class="font-heading text-xl flex items-center gap-3">
                                <span class="text-sm opacity-50"><?= $index + 1 ?>º</span>
                                <?= htmlspecialchars($u['nome']) ?>
                            </div>
                            <div class="text-primary font-bold"><?= $u['total'] ?> pts</div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <a href="/ranking" class="block mt-6 text-center text-secondary hover:text-white transition font-bold">Ver Ranking Completo →</a>
            </div>
            <div class="bg-gradient-to-br from-emerald-600 to-emerald-800 rounded-xl p-6 text-white shadow-lg">
                <h3 class="font-bold text-lg mb-3">Como pontuar?</h3>
                <div class="space-y-2 text-xs opacity-90">
                    <p>✔ Acertou vencedor: +10 pts</p>
                    <p>✔ Acertou placar exato vencedor: +10 pts extra</p>
                    <p>✔ Acertou empate: +10 pts</p>
                    <p>✔ Acertou empate exato: +10 pts extra</p>
                    <p class="text-red-300">✖ Errou vencedor: -2 pts</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function updateCountdowns() {
        document.querySelectorAll('.countdown').forEach(el => {
            let s = parseInt(el.getAttribute('data-seconds'));
            if (s <= 0) { el.innerText = 'ENCERRADO'; return; }
            s--; el.setAttribute('data-seconds', s);
            const d = Math.floor(s / 86400), h = Math.floor((s % 86400) / 3600), m = Math.floor((s % 3600) / 60), sec = s % 60;
            el.innerText = `ENCERRA EM: ${String(d).padStart(2,'0')} : ${String(h).padStart(2,'0')} : ${String(m).padStart(2,'0')} : ${String(sec).padStart(2,'0')}`;
        });
    }
    setInterval(updateCountdowns, 1000);
    updateCountdowns();

    async function openUserModal(userId, userName) {
        const modal = document.getElementById('user-modal');
        document.getElementById('modal-title').innerText = 'Palpites de ' + userName;
        const res = await fetch('/api/user-palpites/' + userId);
        const data = await res.json();
        const content = document.getElementById('modal-content');
        
        content.innerHTML = `
            <div class="grid grid-cols-[1fr_80px_60px] gap-4 text-xs uppercase text-text-muted border-b border-white/10 pb-2 mb-2 font-bold">
                <div>Jogo (Resultado)</div>
                <div class="text-center">Palpite</div>
                <div class="text-right">Pts</div>
            </div>
            <div class="space-y-3">
                ${data.map(j => `
                    <div class="grid grid-cols-[1fr_80px_60px] items-center gap-4 border-b border-white/5 pb-2 text-sm">
                        <div class="text-white truncate">
                            ${j.sel_a} x ${j.sel_b}
                            <span class="block text-xs text-gray-400">
                                ${j.status === 'encerrado' ? `Placar Real: ${j.real_a} x ${j.real_b}` : 'Jogo não encerrado'}
                            </span>
                        </div>
                        <div class="text-center font-bold text-primary bg-slate-800 rounded p-1">
                            ${j.palpite_a !== null ? j.palpite_a + ' x ' + j.palpite_b : '-'}
                        </div>
                        <div class="text-right font-bold text-white">
                            ${j.pontos_ganhos !== null ? j.pontos_ganhos : '0'}
                        </div>
                    </div>
                `).join('')}
            </div>
        `;
        modal.classList.remove('hidden');
    }

    // Polling API
    setInterval(async () => {
        const response = await fetch('/api/status');
        const data = await response.json();
        
        document.getElementById('user-pontos').innerText = data.pontos + ' pts';
        
        const rankingCont = document.getElementById('ranking-container');
        let html = '';
        data.ranking.forEach((u, i) => {
            html += `<div class="flex items-center justify-between py-3 border-b border-white/5 last:border-0 cursor-pointer hover:bg-white/5 transition" onclick="openUserModal(${u.usuario_id}, '${u.nome}')">
                        <div class="font-heading text-xl flex items-center gap-3"><span class="text-sm opacity-50">${i + 1}º</span> ${u.nome}</div>
                        <div class="text-primary font-bold">${u.total} pts</div>
                    </div>`;
        });
        rankingCont.innerHTML = html;

        // Atualizar Resultados dos Jogos em Tempo Real
        data.jogos.forEach(jogo => {
            const scoreEl = document.getElementById(`match-score-${jogo.id}`);
            const headerEl = document.getElementById(`match-header-${jogo.id}`);
            const actionEl = document.getElementById(`match-action-${jogo.id}`);

            if (scoreEl && jogo.status === 'encerrado') {
                scoreEl.innerHTML = `<div class="text-white bg-slate-800 px-3 py-1 rounded-lg text-xl">${jogo.gols_a} x ${jogo.gols_b}</div>`;
            }

            if (headerEl && jogo.status === 'encerrado') {
                headerEl.className = 'bg-green-600 py-2 w-full text-center';
                headerEl.innerHTML = '<span class="text-white font-bold text-sm tracking-wide uppercase">ENCERRADO</span>';
            }

            if (actionEl && jogo.status === 'encerrado' && !actionEl.innerHTML.includes('PALPITE ENCERRADO')) {
                actionEl.innerHTML = '<span class="text-gray-600 text-sm font-bold uppercase opacity-60 tracking-wider">PALPITE ENCERRADO</span>';
            }
        });
    }, 5000);
</script>
