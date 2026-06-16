--
-- PostgreSQL database dump
--

\restrict Pr1kgXdLHUE7AVOzigdNkfsifXmWQxZO3Pa7r4n63KGXJDc0LCFEGVyZUqOcfKx

-- Dumped from database version 18.3
-- Dumped by pg_dump version 18.3

SET statement_timeout = 0;
SET lock_timeout = 0;
SET idle_in_transaction_session_timeout = 0;
SET transaction_timeout = 0;
SET client_encoding = 'UTF8';
SET standard_conforming_strings = on;
SELECT pg_catalog.set_config('search_path', '', false);
SET check_function_bodies = false;
SET xmloption = content;
SET client_min_messages = warning;
SET row_security = off;

--
-- Data for Name: configuracoes; Type: TABLE DATA; Schema: public; Owner: -
--

INSERT INTO public.configuracoes (chave, valor, descricao) VALUES ('copa_nome', 'Copa do Mundo 2026', 'Nome da edição da Copa');
INSERT INTO public.configuracoes (chave, valor, descricao) VALUES ('copa_ano', '2026', 'Ano da Copa');
INSERT INTO public.configuracoes (chave, valor, descricao) VALUES ('pts_placar_exato', '10', 'Pontos por placar exato');
INSERT INTO public.configuracoes (chave, valor, descricao) VALUES ('pts_resultado_certo', '5', 'Pontos por acertar só o vencedor/empate');
INSERT INTO public.configuracoes (chave, valor, descricao) VALUES ('pts_gol_marcador', '3', 'Pontos por acertar quem marcou gol');
INSERT INTO public.configuracoes (chave, valor, descricao) VALUES ('pts_selecao_fase', '2', 'Pontos a cada fase que a seleção escolhida avança');
INSERT INTO public.configuracoes (chave, valor, descricao) VALUES ('pts_selecao_campea', '20', 'Pontos se a seleção escolhida for campeã');
INSERT INTO public.configuracoes (chave, valor, descricao) VALUES ('pts_jogador_fase', '2', 'Pontos a cada fase que o jogador escolhido avança');
INSERT INTO public.configuracoes (chave, valor, descricao) VALUES ('pts_jogador_melhor', '15', 'Pontos se o jogador escolhido ganhar melhor da Copa');
INSERT INTO public.configuracoes (chave, valor, descricao) VALUES ('minutos_antes_fechar', '5', 'Minutos antes do jogo para fechar palpites');


--
-- Data for Name: fases; Type: TABLE DATA; Schema: public; Owner: -
--

INSERT INTO public.fases (id, nome, ordem) VALUES (1, 'Fase de Grupos', 1);
INSERT INTO public.fases (id, nome, ordem) VALUES (2, 'Oitavas de Final', 2);
INSERT INTO public.fases (id, nome, ordem) VALUES (3, 'Quartas de Final', 3);
INSERT INTO public.fases (id, nome, ordem) VALUES (4, 'Semifinal', 4);
INSERT INTO public.fases (id, nome, ordem) VALUES (5, 'Final', 5);


--
-- Data for Name: selecoes; Type: TABLE DATA; Schema: public; Owner: -
--

INSERT INTO public.selecoes (id, nome, codigo_iso, grupo, ativo, created_at) VALUES (1, 'Brasil', 'BR', 'A', true, '2026-06-11 20:04:00.102874-03');
INSERT INTO public.selecoes (id, nome, codigo_iso, grupo, ativo, created_at) VALUES (2, 'Argentina', 'AR', 'A', true, '2026-06-11 20:04:00.105489-03');
INSERT INTO public.selecoes (id, nome, codigo_iso, grupo, ativo, created_at) VALUES (3, 'França', 'FR', 'B', true, '2026-06-11 20:04:00.106234-03');
INSERT INTO public.selecoes (id, nome, codigo_iso, grupo, ativo, created_at) VALUES (4, 'Espanha', 'ES', 'B', true, '2026-06-11 20:04:00.106916-03');
INSERT INTO public.selecoes (id, nome, codigo_iso, grupo, ativo, created_at) VALUES (5, 'Alemanha', 'DE', 'C', true, '2026-06-11 20:04:00.107561-03');
INSERT INTO public.selecoes (id, nome, codigo_iso, grupo, ativo, created_at) VALUES (6, 'Portugal', 'PT', 'C', true, '2026-06-11 20:04:00.108154-03');
INSERT INTO public.selecoes (id, nome, codigo_iso, grupo, ativo, created_at) VALUES (7, 'Uruguai', 'UY', 'D', true, '2026-06-11 20:04:00.108705-03');
INSERT INTO public.selecoes (id, nome, codigo_iso, grupo, ativo, created_at) VALUES (8, 'Inglaterra', 'GB', 'D', true, '2026-06-11 20:04:00.109221-03');
INSERT INTO public.selecoes (id, nome, codigo_iso, grupo, ativo, created_at) VALUES (32, 'Arábia Saudita', 'SA', NULL, true, '2026-06-12 01:47:38.325558-03');
INSERT INTO public.selecoes (id, nome, codigo_iso, grupo, ativo, created_at) VALUES (33, 'Argélia', 'DZ', NULL, true, '2026-06-12 01:47:38.325558-03');
INSERT INTO public.selecoes (id, nome, codigo_iso, grupo, ativo, created_at) VALUES (34, 'Austrália', 'AU', NULL, true, '2026-06-12 01:47:38.325558-03');
INSERT INTO public.selecoes (id, nome, codigo_iso, grupo, ativo, created_at) VALUES (35, 'Áustria', 'AT', NULL, true, '2026-06-12 01:47:38.325558-03');
INSERT INTO public.selecoes (id, nome, codigo_iso, grupo, ativo, created_at) VALUES (36, 'Bélgica', 'BE', NULL, true, '2026-06-12 01:47:38.325558-03');
INSERT INTO public.selecoes (id, nome, codigo_iso, grupo, ativo, created_at) VALUES (39, 'Cabo Verde', 'CV', NULL, true, '2026-06-12 01:47:38.325558-03');
INSERT INTO public.selecoes (id, nome, codigo_iso, grupo, ativo, created_at) VALUES (40, 'Canadá', 'CA', NULL, true, '2026-06-12 01:47:38.325558-03');
INSERT INTO public.selecoes (id, nome, codigo_iso, grupo, ativo, created_at) VALUES (41, 'Catar', 'QA', NULL, true, '2026-06-12 01:47:38.325558-03');
INSERT INTO public.selecoes (id, nome, codigo_iso, grupo, ativo, created_at) VALUES (42, 'Colômbia', 'CO', NULL, true, '2026-06-12 01:47:38.325558-03');
INSERT INTO public.selecoes (id, nome, codigo_iso, grupo, ativo, created_at) VALUES (44, 'Costa do Marfim', 'CI', NULL, true, '2026-06-12 01:47:38.325558-03');
INSERT INTO public.selecoes (id, nome, codigo_iso, grupo, ativo, created_at) VALUES (45, 'Croácia', 'HR', NULL, true, '2026-06-12 01:47:38.325558-03');
INSERT INTO public.selecoes (id, nome, codigo_iso, grupo, ativo, created_at) VALUES (46, 'Curaçau', 'CW', NULL, true, '2026-06-12 01:47:38.325558-03');
INSERT INTO public.selecoes (id, nome, codigo_iso, grupo, ativo, created_at) VALUES (48, 'Egito', 'EG', NULL, true, '2026-06-12 01:47:38.325558-03');
INSERT INTO public.selecoes (id, nome, codigo_iso, grupo, ativo, created_at) VALUES (49, 'Equador', 'EC', NULL, true, '2026-06-12 01:47:38.325558-03');
INSERT INTO public.selecoes (id, nome, codigo_iso, grupo, ativo, created_at) VALUES (50, 'Escócia', 'gb-sct', NULL, true, '2026-06-12 01:47:38.325558-03');
INSERT INTO public.selecoes (id, nome, codigo_iso, grupo, ativo, created_at) VALUES (52, 'Estados Unidos', 'US', NULL, true, '2026-06-12 01:47:38.325558-03');
INSERT INTO public.selecoes (id, nome, codigo_iso, grupo, ativo, created_at) VALUES (54, 'Gana', 'GH', NULL, true, '2026-06-12 01:47:38.325558-03');
INSERT INTO public.selecoes (id, nome, codigo_iso, grupo, ativo, created_at) VALUES (55, 'Haiti', 'HT', NULL, true, '2026-06-12 01:47:38.325558-03');
INSERT INTO public.selecoes (id, nome, codigo_iso, grupo, ativo, created_at) VALUES (56, 'Holanda', 'NL', NULL, true, '2026-06-12 01:47:38.325558-03');
INSERT INTO public.selecoes (id, nome, codigo_iso, grupo, ativo, created_at) VALUES (57, 'Inglaterra', 'gb-eng', NULL, true, '2026-06-12 01:47:38.325558-03');
INSERT INTO public.selecoes (id, nome, codigo_iso, grupo, ativo, created_at) VALUES (58, 'Irã', 'IR', NULL, true, '2026-06-12 01:47:38.325558-03');
INSERT INTO public.selecoes (id, nome, codigo_iso, grupo, ativo, created_at) VALUES (59, 'Iraque', 'IQ', NULL, true, '2026-06-12 01:47:38.325558-03');
INSERT INTO public.selecoes (id, nome, codigo_iso, grupo, ativo, created_at) VALUES (60, 'Japão', 'JP', NULL, true, '2026-06-12 01:47:38.325558-03');
INSERT INTO public.selecoes (id, nome, codigo_iso, grupo, ativo, created_at) VALUES (61, 'Jordânia', 'JO', NULL, true, '2026-06-12 01:47:38.325558-03');
INSERT INTO public.selecoes (id, nome, codigo_iso, grupo, ativo, created_at) VALUES (62, 'Marrocos', 'MA', NULL, true, '2026-06-12 01:47:38.325558-03');
INSERT INTO public.selecoes (id, nome, codigo_iso, grupo, ativo, created_at) VALUES (63, 'México', 'MX', NULL, true, '2026-06-12 01:47:38.325558-03');
INSERT INTO public.selecoes (id, nome, codigo_iso, grupo, ativo, created_at) VALUES (64, 'Noruega', 'NO', NULL, true, '2026-06-12 01:47:38.325558-03');
INSERT INTO public.selecoes (id, nome, codigo_iso, grupo, ativo, created_at) VALUES (65, 'Nova Zelândia', 'NZ', NULL, true, '2026-06-12 01:47:38.325558-03');
INSERT INTO public.selecoes (id, nome, codigo_iso, grupo, ativo, created_at) VALUES (66, 'Panamá', 'PA', NULL, true, '2026-06-12 01:47:38.325558-03');
INSERT INTO public.selecoes (id, nome, codigo_iso, grupo, ativo, created_at) VALUES (67, 'Paraguai', 'PY', NULL, true, '2026-06-12 01:47:38.325558-03');
INSERT INTO public.selecoes (id, nome, codigo_iso, grupo, ativo, created_at) VALUES (70, 'Senegal', 'SN', NULL, true, '2026-06-12 01:47:38.325558-03');
INSERT INTO public.selecoes (id, nome, codigo_iso, grupo, ativo, created_at) VALUES (71, 'Suécia', 'SE', NULL, true, '2026-06-12 01:47:38.325558-03');
INSERT INTO public.selecoes (id, nome, codigo_iso, grupo, ativo, created_at) VALUES (72, 'Suíça', 'CH', NULL, true, '2026-06-12 01:47:38.325558-03');
INSERT INTO public.selecoes (id, nome, codigo_iso, grupo, ativo, created_at) VALUES (73, 'Tunísia', 'TN', NULL, true, '2026-06-12 01:47:38.325558-03');
INSERT INTO public.selecoes (id, nome, codigo_iso, grupo, ativo, created_at) VALUES (74, 'Turquia', 'TR', NULL, true, '2026-06-12 01:47:38.325558-03');
INSERT INTO public.selecoes (id, nome, codigo_iso, grupo, ativo, created_at) VALUES (76, 'Uzbequistão', 'UZ', NULL, true, '2026-06-12 01:47:38.325558-03');
INSERT INTO public.selecoes (id, nome, codigo_iso, grupo, ativo, created_at) VALUES (77, 'África do Sul', 'ZA', NULL, true, '2026-06-12 01:47:38.325558-03');
INSERT INTO public.selecoes (id, nome, codigo_iso, grupo, ativo, created_at) VALUES (43, 'Coreia do Sul', 'KR', NULL, true, '2026-06-12 01:47:38.325558-03');
INSERT INTO public.selecoes (id, nome, codigo_iso, grupo, ativo, created_at) VALUES (47, 'Tchéquia', 'CZ', NULL, true, '2026-06-12 01:47:38.325558-03');
INSERT INTO public.selecoes (id, nome, codigo_iso, grupo, ativo, created_at) VALUES (37, 'Bósnia', 'BA', '<', true, '2026-06-12 01:47:38.325558-03');
INSERT INTO public.selecoes (id, nome, codigo_iso, grupo, ativo, created_at) VALUES (69, 'RD Congo', 'CD', '<', true, '2026-06-12 01:47:38.325558-03');


--
-- Data for Name: jogadores; Type: TABLE DATA; Schema: public; Owner: -
--

INSERT INTO public.jogadores (id, nome, selecao_id, posicao, foto_url, ativo, created_at) VALUES (1, 'Vinícius Júnior', 1, 'Atacante', NULL, true, '2026-06-11 20:04:00.110245-03');
INSERT INTO public.jogadores (id, nome, selecao_id, posicao, foto_url, ativo, created_at) VALUES (2, 'Lionel Messi', 2, 'Atacante', NULL, true, '2026-06-11 20:04:00.113682-03');
INSERT INTO public.jogadores (id, nome, selecao_id, posicao, foto_url, ativo, created_at) VALUES (3, 'Kylian Mbappé', 3, 'Atacante', NULL, true, '2026-06-11 20:04:00.114483-03');
INSERT INTO public.jogadores (id, nome, selecao_id, posicao, foto_url, ativo, created_at) VALUES (4, 'Lamine Yamal', 4, 'Atacante', NULL, true, '2026-06-11 20:04:00.115511-03');
INSERT INTO public.jogadores (id, nome, selecao_id, posicao, foto_url, ativo, created_at) VALUES (5, 'Jude Bellingham', 8, 'Meio-campo', NULL, true, '2026-06-11 20:04:00.116462-03');


--
-- Data for Name: jogos; Type: TABLE DATA; Schema: public; Owner: -
--

INSERT INTO public.jogos (id, fase_id, selecao_a_id, selecao_b_id, data_hora, estadio, cidade, gols_a, gols_b, status, created_at, updated_at) VALUES (9, 1, 52, 67, '2026-06-12 22:00:00-03', 'SoFi Stadium', 'Los Angeles', NULL, NULL, 'agendado', '2026-06-12 01:47:38.325558-03', '2026-06-12 01:47:38.325558-03');
INSERT INTO public.jogos (id, fase_id, selecao_a_id, selecao_b_id, data_hora, estadio, cidade, gols_a, gols_b, status, created_at, updated_at) VALUES (10, 1, 41, 72, '2026-06-13 16:00:00-03', 'Levi''s Stadium', 'Santa Clara', NULL, NULL, 'agendado', '2026-06-12 01:47:38.325558-03', '2026-06-12 01:47:38.325558-03');
INSERT INTO public.jogos (id, fase_id, selecao_a_id, selecao_b_id, data_hora, estadio, cidade, gols_a, gols_b, status, created_at, updated_at) VALUES (11, 1, 1, 62, '2026-06-13 19:00:00-03', 'MetLife Stadium', 'Nova York', NULL, NULL, 'agendado', '2026-06-12 01:47:38.325558-03', '2026-06-12 01:47:38.325558-03');
INSERT INTO public.jogos (id, fase_id, selecao_a_id, selecao_b_id, data_hora, estadio, cidade, gols_a, gols_b, status, created_at, updated_at) VALUES (12, 1, 55, 50, '2026-06-13 22:00:00-03', 'Gillette Stadium', 'Boston', NULL, NULL, 'agendado', '2026-06-12 01:47:38.325558-03', '2026-06-12 01:47:38.325558-03');
INSERT INTO public.jogos (id, fase_id, selecao_a_id, selecao_b_id, data_hora, estadio, cidade, gols_a, gols_b, status, created_at, updated_at) VALUES (13, 1, 34, 74, '2026-06-14 01:00:00-03', 'BC Place', 'Vancouver', NULL, NULL, 'agendado', '2026-06-12 01:47:38.325558-03', '2026-06-12 01:47:38.325558-03');
INSERT INTO public.jogos (id, fase_id, selecao_a_id, selecao_b_id, data_hora, estadio, cidade, gols_a, gols_b, status, created_at, updated_at) VALUES (14, 1, 5, 46, '2026-06-14 14:00:00-03', 'NRG Stadium', 'Houston', NULL, NULL, 'agendado', '2026-06-12 01:47:38.325558-03', '2026-06-12 01:47:38.325558-03');
INSERT INTO public.jogos (id, fase_id, selecao_a_id, selecao_b_id, data_hora, estadio, cidade, gols_a, gols_b, status, created_at, updated_at) VALUES (15, 1, 44, 49, '2026-06-14 20:00:00-03', 'Lincoln Financial Field', 'Filadélfia', NULL, NULL, 'agendado', '2026-06-12 01:47:38.325558-03', '2026-06-12 01:47:38.325558-03');
INSERT INTO public.jogos (id, fase_id, selecao_a_id, selecao_b_id, data_hora, estadio, cidade, gols_a, gols_b, status, created_at, updated_at) VALUES (16, 1, 56, 60, '2026-06-14 17:00:00-03', 'AT&T Stadium', 'Dallas', NULL, NULL, 'agendado', '2026-06-12 01:47:38.325558-03', '2026-06-12 01:47:38.325558-03');
INSERT INTO public.jogos (id, fase_id, selecao_a_id, selecao_b_id, data_hora, estadio, cidade, gols_a, gols_b, status, created_at, updated_at) VALUES (17, 1, 71, 73, '2026-06-14 23:00:00-03', 'Estádio BBVA', 'Monterrey', NULL, NULL, 'agendado', '2026-06-12 01:47:38.325558-03', '2026-06-12 01:47:38.325558-03');
INSERT INTO public.jogos (id, fase_id, selecao_a_id, selecao_b_id, data_hora, estadio, cidade, gols_a, gols_b, status, created_at, updated_at) VALUES (18, 1, 4, 39, '2026-06-15 13:00:00-03', 'Mercedes-Benz Stadium', 'Atlanta', NULL, NULL, 'agendado', '2026-06-12 01:47:38.325558-03', '2026-06-12 01:47:38.325558-03');
INSERT INTO public.jogos (id, fase_id, selecao_a_id, selecao_b_id, data_hora, estadio, cidade, gols_a, gols_b, status, created_at, updated_at) VALUES (19, 1, 32, 7, '2026-06-15 19:00:00-03', 'Hard Rock Stadium', 'Miami', NULL, NULL, 'agendado', '2026-06-12 01:47:38.325558-03', '2026-06-12 01:47:38.325558-03');
INSERT INTO public.jogos (id, fase_id, selecao_a_id, selecao_b_id, data_hora, estadio, cidade, gols_a, gols_b, status, created_at, updated_at) VALUES (20, 1, 36, 48, '2026-06-15 16:00:00-03', 'Lumen Field', 'Seattle', NULL, NULL, 'agendado', '2026-06-12 01:47:38.325558-03', '2026-06-12 01:47:38.325558-03');
INSERT INTO public.jogos (id, fase_id, selecao_a_id, selecao_b_id, data_hora, estadio, cidade, gols_a, gols_b, status, created_at, updated_at) VALUES (21, 1, 58, 65, '2026-06-15 22:00:00-03', 'SoFi Stadium', 'Los Angeles', NULL, NULL, 'agendado', '2026-06-12 01:47:38.325558-03', '2026-06-12 01:47:38.325558-03');
INSERT INTO public.jogos (id, fase_id, selecao_a_id, selecao_b_id, data_hora, estadio, cidade, gols_a, gols_b, status, created_at, updated_at) VALUES (22, 1, 35, 61, '2026-06-17 01:00:00-03', 'Levi''s Stadium', 'Santa Clara', NULL, NULL, 'agendado', '2026-06-12 01:47:38.325558-03', '2026-06-12 01:47:38.325558-03');
INSERT INTO public.jogos (id, fase_id, selecao_a_id, selecao_b_id, data_hora, estadio, cidade, gols_a, gols_b, status, created_at, updated_at) VALUES (23, 1, 3, 70, '2026-06-16 16:00:00-03', 'MetLife Stadium', 'Nova York', NULL, NULL, 'agendado', '2026-06-12 01:47:38.325558-03', '2026-06-12 01:47:38.325558-03');
INSERT INTO public.jogos (id, fase_id, selecao_a_id, selecao_b_id, data_hora, estadio, cidade, gols_a, gols_b, status, created_at, updated_at) VALUES (24, 1, 59, 64, '2026-06-16 19:00:00-03', 'Gillette Stadium', 'Boston', NULL, NULL, 'agendado', '2026-06-12 01:47:38.325558-03', '2026-06-12 01:47:38.325558-03');
INSERT INTO public.jogos (id, fase_id, selecao_a_id, selecao_b_id, data_hora, estadio, cidade, gols_a, gols_b, status, created_at, updated_at) VALUES (25, 1, 2, 33, '2026-06-16 22:00:00-03', 'GEHA Field', 'Kansas City', NULL, NULL, 'agendado', '2026-06-12 01:47:38.325558-03', '2026-06-12 01:47:38.325558-03');
INSERT INTO public.jogos (id, fase_id, selecao_a_id, selecao_b_id, data_hora, estadio, cidade, gols_a, gols_b, status, created_at, updated_at) VALUES (26, 1, 6, 69, '2026-06-17 14:00:00-03', 'NRG Stadium', 'Houston', NULL, NULL, 'agendado', '2026-06-12 01:47:38.325558-03', '2026-06-12 01:47:38.325558-03');
INSERT INTO public.jogos (id, fase_id, selecao_a_id, selecao_b_id, data_hora, estadio, cidade, gols_a, gols_b, status, created_at, updated_at) VALUES (27, 1, 57, 45, '2026-06-17 17:00:00-03', 'AT&T Stadium', 'Dallas', NULL, NULL, 'agendado', '2026-06-12 01:47:38.325558-03', '2026-06-12 01:47:38.325558-03');
INSERT INTO public.jogos (id, fase_id, selecao_a_id, selecao_b_id, data_hora, estadio, cidade, gols_a, gols_b, status, created_at, updated_at) VALUES (28, 1, 54, 66, '2026-06-17 20:00:00-03', 'BMO Field', 'Toronto', NULL, NULL, 'agendado', '2026-06-12 01:47:38.325558-03', '2026-06-12 01:47:38.325558-03');
INSERT INTO public.jogos (id, fase_id, selecao_a_id, selecao_b_id, data_hora, estadio, cidade, gols_a, gols_b, status, created_at, updated_at) VALUES (29, 1, 76, 42, '2026-06-17 21:00:00-03', 'Estádio Azteca', 'Cidade do México', NULL, NULL, 'agendado', '2026-06-12 01:47:38.325558-03', '2026-06-12 01:47:38.325558-03');
INSERT INTO public.jogos (id, fase_id, selecao_a_id, selecao_b_id, data_hora, estadio, cidade, gols_a, gols_b, status, created_at, updated_at) VALUES (6, 1, 63, 77, '2026-06-11 16:00:00-03', 'Estádio Azteca', 'Cidade do México', 2, 0, 'encerrado', '2026-06-12 01:47:38.325558-03', '2026-06-12 01:47:38.325558-03');
INSERT INTO public.jogos (id, fase_id, selecao_a_id, selecao_b_id, data_hora, estadio, cidade, gols_a, gols_b, status, created_at, updated_at) VALUES (7, 1, 43, 47, '2026-06-11 23:00:00-03', 'Estádio Akron', 'Guadalajara', 2, 1, 'encerrado', '2026-06-12 01:47:38.325558-03', '2026-06-12 01:47:38.325558-03');
INSERT INTO public.jogos (id, fase_id, selecao_a_id, selecao_b_id, data_hora, estadio, cidade, gols_a, gols_b, status, created_at, updated_at) VALUES (8, 1, 40, 37, '2026-06-12 16:00:00-03', 'BMO Field', 'Toronto', 1, 1, 'encerrado', '2026-06-12 01:47:38.325558-03', '2026-06-12 01:47:38.325558-03');


--
-- Data for Name: gols_jogo; Type: TABLE DATA; Schema: public; Owner: -
--



--
-- Data for Name: usuarios; Type: TABLE DATA; Schema: public; Owner: -
--

INSERT INTO public.usuarios (id, nome, email, telefone, senha_hash, otp_secret, otp_verificado, otp_codigo, otp_expira_em, role, ativo, selecao_campea_id, melhor_jogador_id, created_at, updated_at) VALUES (4, 'admin', 'admin@bolaodacopa.com', NULL, '$2y$10$1UjAGX8iaxwdxU5CsfBS3O7LRahHpNgpFqVBxcmAb7Lte7YsQuoru', NULL, true, NULL, NULL, 'admin', true, NULL, NULL, '2026-06-11 22:23:20.2165-03', '2026-06-11 22:23:20.2165-03');
INSERT INTO public.usuarios (id, nome, email, telefone, senha_hash, otp_secret, otp_verificado, otp_codigo, otp_expira_em, role, ativo, selecao_campea_id, melhor_jogador_id, created_at, updated_at) VALUES (6, 'Bebeto', 'bebeto@teste.com', NULL, '$2y$10$FFy7.YVzQaVMddTMrMtbdevF4ZEAN/AJ.6JhXeuAO2O6AQJSotEdu', NULL, false, NULL, NULL, 'user', true, NULL, NULL, '2026-06-12 10:38:02.351335-03', '2026-06-12 10:38:02.351335-03');
INSERT INTO public.usuarios (id, nome, email, telefone, senha_hash, otp_secret, otp_verificado, otp_codigo, otp_expira_em, role, ativo, selecao_campea_id, melhor_jogador_id, created_at, updated_at) VALUES (7, 'Romario', 'romario@teste.com', NULL, '$2y$10$d9AhFxgXgKIQ./jc7sOHkuE7OGBe.0QDSYRl7CnLF5pAhkJNMr3SG', NULL, false, NULL, NULL, 'user', true, NULL, NULL, '2026-06-12 10:38:02.351335-03', '2026-06-12 10:38:02.351335-03');
INSERT INTO public.usuarios (id, nome, email, telefone, senha_hash, otp_secret, otp_verificado, otp_codigo, otp_expira_em, role, ativo, selecao_campea_id, melhor_jogador_id, created_at, updated_at) VALUES (9, 'Rivaldo', 'rivaldo@gmail.com', NULL, '$2y$10$D.gl7j5tDWEVifY/BG06tOntMXYjL6AlUUw7Zb.CFr6S71Ue3S9u6', NULL, false, NULL, NULL, 'user', true, NULL, NULL, '2026-06-12 18:20:07.150924-03', '2026-06-12 18:20:07.150924-03');
INSERT INTO public.usuarios (id, nome, email, telefone, senha_hash, otp_secret, otp_verificado, otp_codigo, otp_expira_em, role, ativo, selecao_campea_id, melhor_jogador_id, created_at, updated_at) VALUES (5, 'Cafu', 'cafu@teste.com', NULL, '$2y$10$1UjAGX8iaxwdxU5CsfBS3O7LRahHpNgpFqVBxcmAb7Lte7YsQuoru', NULL, true, NULL, NULL, 'user', true, NULL, NULL, '2026-06-11 22:23:20.217781-03', '2026-06-12 18:21:59.47574-03');
INSERT INTO public.usuarios (id, nome, email, telefone, senha_hash, otp_secret, otp_verificado, otp_codigo, otp_expira_em, role, ativo, selecao_campea_id, melhor_jogador_id, created_at, updated_at) VALUES (8, 'Ronaldo', 'ronaldo@teste.com', NULL, '$2y$10$GIXFVpggL.7HXs4NdUHlkuRst.8GKi9A8X9EJyf8fQrUqI8aJ4pPu', NULL, false, NULL, NULL, 'user', true, NULL, NULL, '2026-06-12 15:02:16.074611-03', '2026-06-12 18:22:33.29461-03');


--
-- Data for Name: palpites; Type: TABLE DATA; Schema: public; Owner: -
--

INSERT INTO public.palpites (id, usuario_id, jogo_id, gols_a, gols_b, jogadores_gol, pontos_ganhos, processado, created_at) VALUES (3, 6, 6, 2, 0, NULL, 20, true, '2026-06-12 10:38:02.351335-03');
INSERT INTO public.palpites (id, usuario_id, jogo_id, gols_a, gols_b, jogadores_gol, pontos_ganhos, processado, created_at) VALUES (4, 6, 7, 1, 0, NULL, 10, true, '2026-06-12 10:38:02.351335-03');
INSERT INTO public.palpites (id, usuario_id, jogo_id, gols_a, gols_b, jogadores_gol, pontos_ganhos, processado, created_at) VALUES (5, 7, 6, 1, 0, NULL, 10, true, '2026-06-12 10:38:02.351335-03');
INSERT INTO public.palpites (id, usuario_id, jogo_id, gols_a, gols_b, jogadores_gol, pontos_ganhos, processado, created_at) VALUES (6, 7, 7, 0, 1, NULL, -2, true, '2026-06-12 10:38:02.351335-03');
INSERT INTO public.palpites (id, usuario_id, jogo_id, gols_a, gols_b, jogadores_gol, pontos_ganhos, processado, created_at) VALUES (7, 5, 9, 0, 1, NULL, 0, false, '2026-06-12 12:43:53.873702-03');
INSERT INTO public.palpites (id, usuario_id, jogo_id, gols_a, gols_b, jogadores_gol, pontos_ganhos, processado, created_at) VALUES (9, 6, 9, 0, 2, NULL, 0, false, '2026-06-12 14:15:26.113985-03');
INSERT INTO public.palpites (id, usuario_id, jogo_id, gols_a, gols_b, jogadores_gol, pontos_ganhos, processado, created_at) VALUES (13, 8, 11, 3, 1, NULL, 0, false, '2026-06-12 16:34:58.271517-03');
INSERT INTO public.palpites (id, usuario_id, jogo_id, gols_a, gols_b, jogadores_gol, pontos_ganhos, processado, created_at) VALUES (14, 8, 10, 1, 1, NULL, 0, false, '2026-06-12 16:35:09.329336-03');
INSERT INTO public.palpites (id, usuario_id, jogo_id, gols_a, gols_b, jogadores_gol, pontos_ganhos, processado, created_at) VALUES (12, 8, 9, 3, 1, NULL, 0, false, '2026-06-12 16:37:54.770937-03');
INSERT INTO public.palpites (id, usuario_id, jogo_id, gols_a, gols_b, jogadores_gol, pontos_ganhos, processado, created_at) VALUES (8, 6, 8, 2, 1, NULL, -2, true, '2026-06-12 14:15:09.807274-03');
INSERT INTO public.palpites (id, usuario_id, jogo_id, gols_a, gols_b, jogadores_gol, pontos_ganhos, processado, created_at) VALUES (10, 5, 8, 3, 0, NULL, -2, true, '2026-06-12 14:17:27.172717-03');
INSERT INTO public.palpites (id, usuario_id, jogo_id, gols_a, gols_b, jogadores_gol, pontos_ganhos, processado, created_at) VALUES (11, 8, 8, 0, 2, NULL, -2, true, '2026-06-12 15:05:31.281954-03');
INSERT INTO public.palpites (id, usuario_id, jogo_id, gols_a, gols_b, jogadores_gol, pontos_ganhos, processado, created_at) VALUES (15, 9, 9, 0, 2, NULL, 0, false, '2026-06-12 18:20:22.258401-03');


--
-- Data for Name: pontuacoes; Type: TABLE DATA; Schema: public; Owner: -
--

INSERT INTO public.pontuacoes (id, usuario_id, pts_resultados, pts_gols_marcadores, pts_selecao_campea, pts_selecao_fase, pts_melhor_jogador_fase, pts_melhor_jogador_final, updated_at) VALUES (1, 4, 0, 0, 0, 0, 0, 0, '2026-06-12 02:49:19.833121-03');
INSERT INTO public.pontuacoes (id, usuario_id, pts_resultados, pts_gols_marcadores, pts_selecao_campea, pts_selecao_fase, pts_melhor_jogador_fase, pts_melhor_jogador_final, updated_at) VALUES (4, 7, 8, 0, 0, 0, 0, 0, '2026-06-12 10:38:02.351335-03');
INSERT INTO public.pontuacoes (id, usuario_id, pts_resultados, pts_gols_marcadores, pts_selecao_campea, pts_selecao_fase, pts_melhor_jogador_fase, pts_melhor_jogador_final, updated_at) VALUES (3, 6, 28, 0, 0, 0, 0, 0, '2026-06-12 10:38:02.351335-03');
INSERT INTO public.pontuacoes (id, usuario_id, pts_resultados, pts_gols_marcadores, pts_selecao_campea, pts_selecao_fase, pts_melhor_jogador_fase, pts_melhor_jogador_final, updated_at) VALUES (2, 5, -2, 0, 0, 0, 0, 0, '2026-06-12 02:49:19.833121-03');
INSERT INTO public.pontuacoes (id, usuario_id, pts_resultados, pts_gols_marcadores, pts_selecao_campea, pts_selecao_fase, pts_melhor_jogador_fase, pts_melhor_jogador_final, updated_at) VALUES (5, 8, -2, 0, 0, 0, 0, 0, '2026-06-12 15:02:16.079213-03');
INSERT INTO public.pontuacoes (id, usuario_id, pts_resultados, pts_gols_marcadores, pts_selecao_campea, pts_selecao_fase, pts_melhor_jogador_fase, pts_melhor_jogador_final, updated_at) VALUES (6, 9, 0, 0, 0, 0, 0, 0, '2026-06-12 18:20:07.153606-03');


--
-- Data for Name: sessoes; Type: TABLE DATA; Schema: public; Owner: -
--



--
-- Name: fases_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.fases_id_seq', 5, true);


--
-- Name: gols_jogo_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.gols_jogo_id_seq', 1, false);


--
-- Name: jogadores_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.jogadores_id_seq', 5, true);


--
-- Name: jogos_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.jogos_id_seq', 29, true);


--
-- Name: palpites_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.palpites_id_seq', 15, true);


--
-- Name: pontuacoes_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.pontuacoes_id_seq', 6, true);


--
-- Name: selecoes_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.selecoes_id_seq', 77, true);


--
-- Name: usuarios_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.usuarios_id_seq', 9, true);


--
-- PostgreSQL database dump complete
--

\unrestrict Pr1kgXdLHUE7AVOzigdNkfsifXmWQxZO3Pa7r4n63KGXJDc0LCFEGVyZUqOcfKx

