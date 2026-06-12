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
                                ${j.status === 'encerrado' ? `Placar Real: ${j.real_a} - ${j.real_b}` : 'Jogo não encerrado'}
                            </span>
                        </div>
                        <div class="text-center font-bold text-primary bg-slate-800 rounded p-1">
                            ${j.palpite_a !== null ? j.palpite_a + ' - ' + j.palpite_b : '-'}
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
        html += '<a href="/ranking" class="block mt-6 text-center text-secondary hover:text-white transition font-bold">Ver Ranking Completo →</a>';
        rankingCont.innerHTML = html;
    }, 5000);
</script>
