-- 1. Inserir Fases (Essencial para o funcionamento dos jogos)
INSERT INTO fases (nome, ordem) VALUES 
('Fase de Grupos', 1), 
('Oitavas de Final', 2), 
('Quartas de Final', 3), 
('Semifinal', 4), 
('Final', 5)
ON CONFLICT (ordem) DO NOTHING;

-- 2. Inserir Usuário Admin
-- Nome: admin | E-mail: admin@teste.com | Senha: admin123
INSERT INTO usuarios (nome, email, senha_hash, role, otp_verificado) 
VALUES ('admin', 'admin@teste.com', '$2y$10$g6Q7CMvfE8g06CbXJJ1lyOoEefFUie6QG6zwGdIy1QiF1jXNShhWC', 'admin', true)
ON CONFLICT (email) DO NOTHING;

-- 3. Inicializar Tabela de Pontuação para o Admin
INSERT INTO pontuacoes (usuario_id) 
SELECT id FROM usuarios WHERE email = 'admin@teste.com'
ON CONFLICT (usuario_id) DO NOTHING;
