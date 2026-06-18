<!-- Modal de Palpites -->
<style>
    .scrollbar-hide::-webkit-scrollbar { display: none; }
    .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
</style>
<div id="user-modal" class="hidden fixed inset-0 bg-black/80 z-50 flex items-center justify-center p-4">
    <div class="bg-[#162636] w-full max-w-lg rounded-xl border border-white/10 max-h-[85vh] flex flex-col overflow-hidden">
        <!-- Header Fixo (Título e X) -->
        <div class="p-6 border-b border-white/10 shrink-0">
            <div class="flex justify-between items-center mb-6">
                <h3 id="modal-title" class="text-2xl font-heading font-bold text-white"></h3>
                <button onclick="document.getElementById('user-modal').classList.add('hidden')" class="text-gray-400 hover:text-white text-3xl leading-none">&times;</button>
            </div>
            <!-- Cabeçalhos das Colunas Fixos -->
            <div class="grid grid-cols-[1fr_80px_60px] gap-4 text-[10px] uppercase text-text-muted font-bold tracking-widest">
                <div>Jogo (Resultado Real)</div>
                <div class="text-center">Palpite</div>
                <div class="text-right">Pts</div>
            </div>
        </div>

        <!-- Conteúdo Rolável (Lista de Jogos) -->
        <div id="modal-content" class="p-6 overflow-y-auto scrollbar-hide space-y-3 flex-grow">
            <!-- Injetado via JS -->
        </div>
    </div>
</div>

<script>
    async function openUserModal(userId, userName) {
        const modal = document.getElementById('user-modal');
        const title = document.getElementById('modal-title');
        const content = document.getElementById('modal-content');

        title.innerText = 'Palpites de ' + userName;
        content.innerHTML = '<div class="text-center py-10"><span class="animate-spin material-symbols-outlined text-primary text-4xl">progress_activity</span></div>';
        modal.classList.remove('hidden');

        try {
            const res = await fetch('/api/user-palpites/' + userId);
            const data = await res.json();
            
            content.innerHTML = data.map(j => `
                <div class="grid grid-cols-[1fr_80px_60px] items-center gap-4 border-b border-white/5 pb-3 last:border-0 text-sm">
                    <div class="text-white min-w-0">
                        <div class="font-bold truncate">${j.sel_a} x ${j.sel_b}</div>
                        <div class="text-[10px] text-text-muted uppercase">
                            ${j.status === 'encerrado' ? `Placar Real: ${j.real_a} x ${j.real_b}` : 'Jogo não encerrado'}
                        </div>
                    </div>
                    <div class="text-center">
                        <div class="inline-block font-bold text-primary bg-slate-800/80 px-2 py-1 rounded text-xs min-w-[50px]">
                            ${j.palpite_a !== null ? j.palpite_a + ' - ' + j.palpite_b : '-'}
                        </div>
                    </div>
                    <div class="text-right font-heading font-bold ${j.pontos_ganhos > 0 ? 'text-green-400' : (j.pontos_ganhos < 0 ? 'text-red-400' : 'text-white')}">
                        ${j.pontos_ganhos !== null ? j.pontos_ganhos : '0'}
                    </div>
                </div>
            `).join('');
        } catch (e) {
            content.innerHTML = '<p class="text-red-400 text-center py-4">Erro ao carregar palpites.</p>';
        }
    }

    // Fechar modal ao clicar fora
    document.getElementById('user-modal').addEventListener('click', (e) => {
        if (e.target.id === 'user-modal') {
            e.target.classList.add('hidden');
        }
    });
</script>
