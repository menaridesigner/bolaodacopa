-- ============================================================
-- ATUALIZAÇÃO DE GRUPOS DAS SELEÇÕES (BASEADO NA 2ª RODADA)
-- ============================================================

-- Grupo A
UPDATE selecoes SET grupo = 'A' WHERE nome IN ('Tchéquia', 'África do Sul', 'México', 'Coreia do Sul');
-- Grupo B
UPDATE selecoes SET grupo = 'B' WHERE nome IN ('Suíça', 'Bósnia', 'Canadá', 'Catar');
-- Grupo C
UPDATE selecoes SET grupo = 'C' WHERE nome IN ('Escócia', 'Marrocos', 'Brasil', 'Haiti');
-- Grupo D
UPDATE selecoes SET grupo = 'D' WHERE nome IN ('Turquia', 'Paraguai', 'Estados Unidos', 'Austrália');
-- Grupo E
UPDATE selecoes SET grupo = 'E' WHERE nome IN ('Alemanha', 'Costa do Marfim', 'Equador', 'Curaçau');
-- Grupo F
UPDATE selecoes SET grupo = 'F' WHERE nome IN ('Tunísia', 'Japão', 'Holanda', 'Suécia');
-- Grupo G
UPDATE selecoes SET grupo = 'G' WHERE nome IN ('Bélgica', 'Irã', 'Nova Zelândia', 'Egito');
-- Grupo H
UPDATE selecoes SET grupo = 'H' WHERE nome IN ('Espanha', 'Arábia Saudita', 'Uruguai', 'Cabo Verde');
-- Grupo I
UPDATE selecoes SET grupo = 'I' WHERE nome IN ('França', 'Iraque', 'Noruega', 'Senegal');
-- Grupo J
UPDATE selecoes SET grupo = 'J' WHERE nome IN ('Argentina', 'Áustria', 'Jordânia', 'Argélia');
-- Grupo K
UPDATE selecoes SET grupo = 'K' WHERE nome IN ('Portugal', 'Uzbequistão', 'Colômbia', 'RD Congo');
-- Grupo L
UPDATE selecoes SET grupo = 'L' WHERE nome IN ('Inglaterra', 'Gana', 'Panamá', 'Croácia');
