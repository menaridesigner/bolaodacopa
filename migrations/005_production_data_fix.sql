-- ============================================================
-- SCRIPT DE RECUPERAÇÃO DE DADOS (USANDO INSERT)
-- ============================================================

-- 1. Fases
INSERT INTO public.fases (id, nome, ordem) VALUES
(1, 'Fase de Grupos', 1),
(2, 'Oitavas de Final', 2),
(3, 'Quartas de Final', 3),
(4, 'Semifinal', 4),
(5, 'Final', 5)
ON CONFLICT (id) DO UPDATE SET nome = EXCLUDED.nome;

-- 2. Seleções Principais (Exemplo - Adicione as outras se necessário)
INSERT INTO public.selecoes (id, nome, codigo_iso, grupo) VALUES
(1, 'Brasil', 'BR', 'A'),
(2, 'Argentina', 'AR', 'A'),
(3, 'França', 'FR', 'B'),
(4, 'Espanha', 'ES', 'B'),
(5, 'Alemanha', 'DE', 'C'),
(6, 'Portugal', 'PT', 'C'),
(7, 'Uruguai', 'UY', 'D'),
(8, 'Inglaterra', 'GB', 'D'),
(63, 'México', 'MX', 'A'),
(40, 'Canadá', 'CA', 'A'),
(52, 'Estados Unidos', 'US', 'A')
ON CONFLICT (id) DO NOTHING;

-- 3. Usuários (Admin, Bebeto, Romário)
INSERT INTO public.usuarios (id, nome, email, senha_hash, role, otp_verificado) VALUES
(4, 'admin', 'admin@bolaodacopa.com', '$2y$10$1UjAGX8iaxwdxU5CsfBS3O7LRahHpNgpFqVBxcmAb7Lte7YsQuoru', 'admin', true),
(6, 'Bebeto', 'bebeto@teste.com', '$2y$10$FFy7.YVzQaVMddTMrMtbdevF4ZEAN/AJ.6JhXeuAO2O6AQJSotEdu', 'user', true),
(7, 'Romario', 'romario@teste.com', '$2y$10$d9AhFxgXgKIQ./jc7sOHkuE7OGBe.0QDSYRl7CnLF5pAhkJNMr3SG', 'user', true)
ON CONFLICT (email) DO NOTHING;

-- 4. Jogos da 1ª Rodada (Exemplos do Dump)
INSERT INTO public.jogos (id, fase_id, selecao_a_id, selecao_b_id, data_hora, cidade, gols_a, gols_b, status) VALUES
(6, 1, 63, 77, '2026-06-11 16:00:00-03', 'Cidade do México', 2, 0, 'encerrado'),
(7, 1, 43, 47, '2026-06-11 23:00:00-03', 'Guadalajara', 2, 1, 'encerrado'),
(8, 1, 40, 37, '2026-06-12 16:00:00-03', 'Toronto', 1, 1, 'encerrado')
ON CONFLICT (id) DO NOTHING;

-- 5. Palpites
INSERT INTO public.palpites (id, usuario_id, jogo_id, gols_a, gols_b, pontos_ganhos, processado) VALUES
(3, 6, 6, 2, 0, 20, true),
(4, 6, 7, 1, 0, 10, true),
(5, 7, 6, 1, 0, 10, true),
(6, 7, 7, 0, 1, -2, true),
(8, 6, 8, 2, 1, -2, true)
ON CONFLICT (id) DO NOTHING;

-- 6. Pontuações
INSERT INTO public.pontuacoes (usuario_id, pts_resultados) VALUES
(7, 8),
(6, 28)
ON CONFLICT (usuario_id) DO UPDATE SET pts_resultados = EXCLUDED.pts_resultados;

-- Sincronizar Sequências (Importante após inserir IDs manuais)
SELECT setval('usuarios_id_seq', (SELECT max(id) FROM usuarios));
SELECT setval('jogos_id_seq', (SELECT max(id) FROM jogos));
SELECT setval('palpites_id_seq', (SELECT max(id) FROM palpites));
SELECT setval('selecoes_id_seq', (SELECT max(id) FROM selecoes));
