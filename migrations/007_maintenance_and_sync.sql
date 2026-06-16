-- ============================================================
-- SCRIPT DE MANUTENÇÃO E SINCRONIZAÇÃO DE IDS (VPS)
-- ============================================================

-- 1. Sincronizar Sequências (Evita erro de "Duplicate ID" em novos cadastros)
SELECT setval('usuarios_id_seq', COALESCE((SELECT max(id) FROM usuarios), 1));
SELECT setval('jogos_id_seq', COALESCE((SELECT max(id) FROM jogos), 1));
SELECT setval('palpites_id_seq', COALESCE((SELECT max(id) FROM palpites), 1));
SELECT setval('selecoes_id_seq', COALESCE((SELECT max(id) FROM selecoes), 1));
SELECT setval('jogadores_id_seq', COALESCE((SELECT max(id) FROM jogadores), 1));
SELECT setval('fases_id_seq', COALESCE((SELECT max(id) FROM fases), 1));
SELECT setval('pontuacoes_id_seq', COALESCE((SELECT max(id) FROM pontuacoes), 1));

-- 2. Garantir Configurações de Pontuação
INSERT INTO public.configuracoes (chave, valor, descricao) VALUES 
('copa_nome', 'Copa do Mundo 2026', 'Nome da edição da Copa'),
('copa_ano', '2026', 'Ano da Copa'),
('pts_placar_exato', '10', 'Pontos por placar exato'),
('pts_resultado_certo', '5', 'Pontos por acertar só o vencedor/empate'),
('pts_gol_marcador', '3', 'Pontos por acertar quem marcou gol'),
('pts_selecao_fase', '2', 'Pontos a cada fase que a seleção escolhida avança'),
('pts_selecao_campea', '20', 'Pontos se a seleção escolhida for campeã'),
('pts_jogador_fase', '2', 'Pontos a cada fase que o jogador escolhido avança'),
('pts_jogador_melhor', '15', 'Pontos se o jogador escolhido ganhar melhor da Copa'),
('minutos_antes_fechar', '5', 'Minutos antes do jogo para fechar palpites')
ON CONFLICT (chave) DO NOTHING;
