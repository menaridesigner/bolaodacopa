-- ============================================================
-- RESTAURAÇÃO DE DADOS DE TESTE (Bebeto, Romário e Jogos)
-- ============================================================

-- 1. Inserir Usuários de Teste (Senha: senha123)
INSERT INTO usuarios (nome, email, senha_hash, role, otp_verificado) VALUES 
('Bebeto', 'bebeto@teste.com', '$2y$10$wWAzIHjVQ87l1pu/QEKtpeMuMTnciR2IRv1kvnc4TBlCzpo7xCuVC', 'user', true),
('Romario', 'romario@teste.com', '$2y$10$wWAzIHjVQ87l1pu/QEKtpeMuMTnciR2IRv1kvnc4TBlCzpo7xCuVC', 'user', true)
ON CONFLICT (email) DO NOTHING;

-- 2. Inserir Jogos de Exemplo
-- (Certifique-se de que o 003_teams.sql foi rodado antes)
INSERT INTO jogos (fase_id, selecao_a_id, selecao_b_id, data_hora, cidade, status, gols_a, gols_b) VALUES 
(1, (SELECT id FROM selecoes WHERE codigo_iso = 'mx'), (SELECT id FROM selecoes WHERE codigo_iso = 'ca'), NOW() - INTERVAL '1 day', 'Cidade do México', 'encerrado', 2, 1),
(1, (SELECT id FROM selecoes WHERE codigo_iso = 'br'), (SELECT id FROM selecoes WHERE codigo_iso = 'es'), NOW() - INTERVAL '2 hours', 'Los Angeles', 'encerrado', 1, 1),
(1, (SELECT id FROM selecoes WHERE codigo_iso = 'ar'), (SELECT id FROM selecoes WHERE codigo_iso = 'fr'), NOW() + INTERVAL '1 day', 'Miami', 'agendado', NULL, NULL)
ON CONFLICT DO NOTHING;

-- 3. Inserir Palpites de Teste
-- Bebeto acertou o placar exato de México 2x1 Canadá
INSERT INTO palpites (usuario_id, jogo_id, gols_a, gols_b, pontos_ganhos, processado) 
SELECT u.id, j.id, 2, 1, 20, true 
FROM usuarios u, jogos j 
WHERE u.nome = 'Bebeto' AND j.cidade = 'Cidade do México';

-- Romário errou o placar de Brasil 1x1 Espanha (chutou 2x0)
INSERT INTO palpites (usuario_id, jogo_id, gols_a, gols_b, pontos_ganhos, processado) 
SELECT u.id, j.id, 2, 0, -2, true 
FROM usuarios u, jogos j 
WHERE u.nome = 'Romario' AND j.cidade = 'Los Angeles';

-- 4. Inicializar Pontuações
-- Removido a coluna 'total' pois ela é gerada automaticamente pelo banco
INSERT INTO pontuacoes (usuario_id, pts_resultados)
SELECT id, 20 FROM usuarios WHERE nome = 'Bebeto'
ON CONFLICT (usuario_id) DO UPDATE SET pts_resultados = 20;

INSERT INTO pontuacoes (usuario_id, pts_resultados)
SELECT id, -2 FROM usuarios WHERE nome = 'Romario'
ON CONFLICT (usuario_id) DO UPDATE SET pts_resultados = -2;
