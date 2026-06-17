-- ============================================================
-- JOGOS DA 2ª RODADA - COPA DO MUNDO 2026 (COM RODADA ATUALIZADA)
-- ============================================================

-- Primeiro, rode o 009_add_rodada_column.sql para criar a coluna rodada se ainda não o fez.

-- Quinta-feira, 18 de junho de 2026
INSERT INTO public.jogos (fase_id, selecao_a_id, selecao_b_id, data_hora, cidade, status, rodada) VALUES 
(1, (SELECT id FROM selecoes WHERE codigo_iso = 'CZ'), (SELECT id FROM selecoes WHERE codigo_iso = 'ZA'), '2026-06-18 13:00:00-03', 'Atlanta', 'agendado', 2),
(1, (SELECT id FROM selecoes WHERE codigo_iso = 'CH'), (SELECT id FROM selecoes WHERE codigo_iso = 'BA'), '2026-06-18 16:00:00-03', 'Los Angeles', 'agendado', 2),
(1, (SELECT id FROM selecoes WHERE codigo_iso = 'CA'), (SELECT id FROM selecoes WHERE codigo_iso = 'QA'), '2026-06-18 19:00:00-03', 'Vancouver', 'agendado', 2),
(1, (SELECT id FROM selecoes WHERE codigo_iso = 'MX'), (SELECT id FROM selecoes WHERE codigo_iso = 'KR'), '2026-06-18 22:00:00-03', 'Guadalajara', 'agendado', 2);

-- Sexta-feira, 19 de junho de 2026
INSERT INTO public.jogos (fase_id, selecao_a_id, selecao_b_id, data_hora, cidade, status, rodada) VALUES 
(1, (SELECT id FROM selecoes WHERE codigo_iso = 'TR'), (SELECT id FROM selecoes WHERE codigo_iso = 'PY'), '2026-06-19 00:00:00-03', 'Santa Clara', 'agendado', 2),
(1, (SELECT id FROM selecoes WHERE codigo_iso = 'US'), (SELECT id FROM selecoes WHERE codigo_iso = 'AU'), '2026-06-19 16:00:00-03', 'Seattle', 'agendado', 2),
(1, (SELECT id FROM selecoes WHERE codigo_iso = 'gb-sct'), (SELECT id FROM selecoes WHERE codigo_iso = 'MA'), '2026-06-19 19:00:00-03', 'Boston', 'agendado', 2),
(1, (SELECT id FROM selecoes WHERE codigo_iso = 'BR'), (SELECT id FROM selecoes WHERE codigo_iso = 'HT'), '2026-06-19 21:30:00-03', 'Filadélfia', 'agendado', 2);

-- Sábado, 20 de junho de 2026
INSERT INTO public.jogos (fase_id, selecao_a_id, selecao_b_id, data_hora, cidade, status, rodada) VALUES 
(1, (SELECT id FROM selecoes WHERE codigo_iso = 'TN'), (SELECT id FROM selecoes WHERE codigo_iso = 'JP'), '2026-06-20 23:00:00-03', 'Monterrey', 'agendado', 2),
(1, (SELECT id FROM selecoes WHERE codigo_iso = 'NL'), (SELECT id FROM selecoes WHERE codigo_iso = 'SE'), '2026-06-20 14:00:00-03', 'Houston', 'agendado', 2),
(1, (SELECT id FROM selecoes WHERE codigo_iso = 'DE'), (SELECT id FROM selecoes WHERE codigo_iso = 'CI'), '2026-06-20 17:00:00-03', 'Toronto', 'agendado', 2),
(1, (SELECT id FROM selecoes WHERE codigo_iso = 'EC'), (SELECT id FROM selecoes WHERE codigo_iso = 'CW'), '2026-06-20 21:00:00-03', 'Kansas City', 'agendado', 2);

-- Domingo, 21 de junho de 2026
INSERT INTO public.jogos (fase_id, selecao_a_id, selecao_b_id, data_hora, cidade, status, rodada) VALUES 
(1, (SELECT id FROM selecoes WHERE codigo_iso = 'ES'), (SELECT id FROM selecoes WHERE codigo_iso = 'SA'), '2026-06-21 13:00:00-03', 'Atlanta', 'agendado', 2),
(1, (SELECT id FROM selecoes WHERE codigo_iso = 'BE'), (SELECT id FROM selecoes WHERE codigo_iso = 'IR'), '2026-06-21 16:00:00-03', 'Los Angeles', 'agendado', 2),
(1, (SELECT id FROM selecoes WHERE codigo_iso = 'UY'), (SELECT id FROM selecoes WHERE codigo_iso = 'CV'), '2026-06-21 19:00:00-03', 'Miami', 'agendado', 2),
(1, (SELECT id FROM selecoes WHERE codigo_iso = 'NZ'), (SELECT id FROM selecoes WHERE codigo_iso = 'EG'), '2026-06-21 22:00:00-03', 'Vancouver', 'agendado', 2);

-- Segunda-feira, 22 de junho de 2026
INSERT INTO public.jogos (fase_id, selecao_a_id, selecao_b_id, data_hora, cidade, status, rodada) VALUES 
(1, (SELECT id FROM selecoes WHERE codigo_iso = 'AR'), (SELECT id FROM selecoes WHERE codigo_iso = 'AT'), '2026-06-22 14:00:00-03', 'Dallas', 'agendado', 2),
(1, (SELECT id FROM selecoes WHERE codigo_iso = 'FR'), (SELECT id FROM selecoes WHERE codigo_iso = 'IQ'), '2026-06-22 18:00:00-03', 'Filadélfia', 'agendado', 2),
(1, (SELECT id FROM selecoes WHERE codigo_iso = 'NO'), (SELECT id FROM selecoes WHERE codigo_iso = 'SN'), '2026-06-22 21:00:00-03', 'Nova York/Nova Jersey', 'agendado', 2);

-- Terça-feira, 23 de junho de 2026
INSERT INTO public.jogos (fase_id, selecao_a_id, selecao_b_id, data_hora, cidade, status, rodada) VALUES 
(1, (SELECT id FROM selecoes WHERE codigo_iso = 'JO'), (SELECT id FROM selecoes WHERE codigo_iso = 'DZ'), '2026-06-23 00:00:00-03', 'Santa Clara', 'agendado', 2),
(1, (SELECT id FROM selecoes WHERE codigo_iso = 'PT'), (SELECT id FROM selecoes WHERE codigo_iso = 'UZ'), '2026-06-23 14:00:00-03', 'Houston', 'agendado', 2),
(1, (SELECT id FROM selecoes WHERE codigo_iso = 'gb-eng'), (SELECT id FROM selecoes WHERE codigo_iso = 'GH'), '2026-06-23 17:00:00-03', 'Boston', 'agendado', 2),
(1, (SELECT id FROM selecoes WHERE codigo_iso = 'PA'), (SELECT id FROM selecoes WHERE codigo_iso = 'HR'), '2026-06-23 20:00:00-03', 'Toronto', 'agendado', 2),
(1, (SELECT id FROM selecoes WHERE codigo_iso = 'CO'), (SELECT id FROM selecoes WHERE codigo_iso = 'CD'), '2026-06-23 23:00:00-03', 'Guadalajara', 'agendado', 2);
