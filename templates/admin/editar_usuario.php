<div class="animate-in max-w-5xl mx-auto">
    <div class="flex items-center justify-between mb-8 h-16">
        <h2 class="text-3xl md:text-6xl font-heading text-white font-black uppercase leading-none flex items-center">EDITAR USUÁRIO</h2>
        <div class="lg:hidden">
            <?php require __DIR__ . '/../layout/mobile_menu.php'; ?>
        </div>
    </div>
    
    <div class="bg-[#162636] p-6 md:p-8 rounded-xl border border-white/5 shadow-md">
        <form method="POST" action="/admin/usuarios/editar/<?= $usuario['id'] ?>" class="space-y-6">
            <div>
                <label class="block text-text-muted text-xs uppercase tracking-wider mb-2">Nome</label>
                <input type="text" name="nome" value="<?= htmlspecialchars($usuario['nome']) ?>" 
                       class="w-full bg-[#1A2C38] border border-white/10 rounded-lg p-3 text-white focus:border-primary transition outline-none" required>
            </div>

            <div>
                <label class="block text-text-muted text-xs uppercase tracking-wider mb-2">E-mail</label>
                <input type="email" name="email" value="<?= htmlspecialchars($usuario['email']) ?>" 
                       class="w-full bg-[#1A2C38] border border-white/10 rounded-lg p-3 text-white focus:border-primary transition outline-none" required>
            </div>
            
            <div>
                <label class="block text-text-muted text-xs uppercase tracking-wider mb-2">Role</label>
                <select name="role" class="w-full bg-[#1A2C38] border border-white/10 rounded-lg p-3 text-white focus:border-primary transition outline-none">
                    <option value="user" <?= $usuario['role'] === 'user' ? 'selected' : '' ?>>Usuário</option>
                    <option value="admin" <?= $usuario['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                </select>
            </div>

            <div class="flex items-center gap-3">
                <input type="checkbox" name="ativo" id="ativo" <?= $usuario['ativo'] ? 'checked' : '' ?> 
                       class="w-5 h-5 accent-primary cursor-pointer">
                <label for="ativo" class="text-white font-bold cursor-pointer">Usuário Ativo</label>
            </div>

            <div class="pt-4 flex flex-col md:flex-row gap-4">
                <button type="submit" class="flex-1 bg-primary hover:bg-primary-dark text-white font-bold py-4 px-6 rounded-lg transition uppercase tracking-wider shadow-md">
                    Salvar Alterações
                </button>
                <a href="/admin/usuarios" class="flex-1 bg-slate-700 hover:bg-slate-600 text-white font-bold py-4 px-6 rounded-lg text-center transition uppercase tracking-wider">
                    Cancelar
                </a>
            </div>
        </form>
    </div>
</div>
