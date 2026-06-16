<?php
// Helper para cidade, país
if (!function_exists('formatarLocal')) {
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
}
?>
<div class="mt-4 animate-in max-w-4xl mx-auto px-4 lg:px-0">
    <div class="flex items-center justify-between mb-8 h-16 overflow-hidden">
        <h2 class="text-3xl md:text-6xl font-heading text-white font-black uppercase leading-none">TODOS OS JOGOS</h2>
        <div class="lg:hidden flex items-center">
            <?php require __DIR__ . '/../layout/mobile_menu.php'; ?>
        </div>
    </div>

    <div class="space-y-8">
        <?php foreach ($jogosPorFase as $tituloGrupo => $jogos): ?>
            <div class="bg-transparent rounded-xl overflow-hidden">
                <button class="w-full flex justify-between items-center p-6 bg-slate-800 hover:bg-slate-700 transition rounded-xl mb-4 border border-white/5" onclick="toggleFase(this)">
                    <h3 class="font-heading text-2xl text-primary"><?= htmlspecialchars($tituloGrupo) ?></h3>
                    <span class="text-white">▼</span>
                </button>
                <div class="fase-content space-y-6">
                    <?php foreach ($jogos as $j): ?>
                        <?php 
                            $podePalpitar = \App\Services\PalpiteService::podePalpitar($j['id']);
                            $segundos = \App\Services\PalpiteService::segundosRestantes($j['data_hora']);
                        ?>
                        <!-- Match Card -->
                        <main class="w-full overflow-hidden rounded-xl shadow-lg border border-white/5 <?= $j['status'] === 'encerrado' ? 'opacity-50' : '' ?>" data-purpose="match-prediction-card">
                            <!-- HeaderBar -->
                            <header class="<?= $podePalpitar ? 'bg-red-600' : ($j['status'] === 'encerrado' ? 'bg-green-600' : 'bg-yellow-500') ?> py-2 w-full text-center">
                                <?php if ($podePalpitar): ?>
                                    <span class="text-white font-bold text-sm tracking-wide uppercase countdown" data-seconds="<?= $segundos ?>">ENCERRA EM: 00 : 00 : 00 : 00</span>
                                <?php elseif ($j['status'] === 'encerrado'): ?>
                                    <span class="text-white font-bold text-sm tracking-wide uppercase">ENCERRADO</span>
                                <?php else: ?>
                                    <span class="text-[#0D1B2A] font-bold text-sm tracking-wide uppercase">AGUARDANDO</span>
                                <?php endif; ?>
                            </header>

                            <!-- MatchDetails -->
                            <div class="bg-[#1A2C38] p-6 grid grid-cols-1 md:grid-cols-[240px_1fr_240px] items-center gap-6">
                                <!-- Data e Local -->
                                <section class="text-center md:text-left mb-4 md:mb-0">
                                    <div class="text-white text-lg font-bold"><?= date('d/m - H:i', strtotime($j['data_hora'])) ?></div>
                                    <div class="text-gray-400 text-[10px] font-semibold uppercase tracking-widest mt-1"><?= formatarLocal(htmlspecialchars($j['cidade'])) ?></div>
                                </section>

                                <!-- Times e Confronto (Grid 5 colunas centralizado) -->
                                <section class="grid grid-cols-[1fr_auto_auto_auto_1fr] items-center gap-2">
                                    <div class="flex items-center justify-end gap-2 min-w-0 text-right">
                                        <span class="font-bold text-xs md:text-sm text-white leading-tight"><?= htmlspecialchars($j['selecao_a_nome']) ?></span>
                                    </div>
                                    <img src="https://flagcdn.com/w40/<?= strtolower($j['selecao_a_iso']) ?>.png" class="w-10 h-7 rounded shadow-lg object-cover ml-2">
                                    
                                    <div class="font-heading text-lg text-primary text-center w-[80px]">
                                        <?php if ($j['status'] === 'encerrado'): ?>
                                            <div class="text-white bg-slate-800 px-3 py-1 rounded-lg text-xl"><?= $j['gols_a'] ?> x <?= $j['gols_b'] ?></div>
                                        <?php else: ?>
                                            <span class="text-gray-400 font-bold text-xl">- x -</span>
                                        <?php endif; ?>
                                    </div>

                                    <img src="https://flagcdn.com/w40/<?= strtolower($j['selecao_b_iso']) ?>.png" class="w-10 h-7 rounded shadow-lg object-cover mr-2">
                                    <div class="flex items-center justify-start gap-2 min-w-0 text-left">
                                        <span class="font-bold text-xs md:text-sm text-white leading-tight"><?= htmlspecialchars($j['selecao_b_nome']) ?></span>
                                    </div>
                                </section>

                                <!-- Ação -->
                                <section class="text-center md:text-right mt-4 md:mt-0">
                                    <?php if ($podePalpitar): ?>
                                        <?php if ($j['ja_palpitou']): ?>
                                            <a href="/palpitar/<?= $j['id'] ?>" class="inline-block bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2.5 px-6 rounded-lg text-sm transition-colors duration-200 uppercase tracking-wider shadow-md">
                                                EDITAR PALPITE
                                            </a>
                                        <?php else: ?>
                                            <a href="/palpitar/<?= $j['id'] ?>" class="inline-block bg-[#00C853] hover:bg-green-500 text-white font-bold py-2.5 px-6 rounded-lg text-sm transition-colors duration-200 uppercase tracking-wider shadow-md">
                                                PALPITAR
                                            </a>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span class="text-gray-600 text-sm font-bold uppercase opacity-60 tracking-wider">PALPITE ENCERRADO</span>
                                    <?php endif; ?>
                                </section>
                            </div>
                        </main>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<script>
    function toggleFase(btn) {
        const content = btn.nextElementSibling;
        content.classList.toggle('hidden');
        btn.querySelector('span').textContent = content.classList.contains('hidden') ? '▲' : '▼';
    }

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
</script>
