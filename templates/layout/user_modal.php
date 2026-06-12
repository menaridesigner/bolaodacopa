<!-- Modal de Palpites -->
<style>
    .scrollbar-hide::-webkit-scrollbar { display: none; }
    .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
</style>
<div id="user-modal" class="hidden fixed inset-0 bg-black/80 z-50 flex items-center justify-center p-4">
    <div class="bg-[#162636] w-full max-w-lg rounded-xl p-6 border border-white/10 max-h-[80vh] overflow-y-auto scrollbar-hide">
        <div class="flex justify-between items-center mb-6">
            <h3 id="modal-title" class="text-2xl font-heading font-bold text-white"></h3>
            <button onclick="document.getElementById('user-modal').classList.add('hidden')" class="text-gray-400 hover:text-white text-3xl">&times;</button>
        </div>
        <div id="modal-content" class="space-y-4"></div>
    </div>
</div>

<script>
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
</script>
