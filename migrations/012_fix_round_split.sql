-- Garantir que a coluna rodada existe
DO $$ 
BEGIN 
    IF NOT EXISTS (SELECT 1 FROM information_schema.columns WHERE table_name='jogos' AND column_name='rodada') THEN
        ALTER TABLE jogos ADD COLUMN rodada INT DEFAULT 1;
    END IF;
END $$;

-- 1. Marcar TODOS os jogos como Rodada 1 inicialmente
UPDATE jogos SET rodada = 1;

-- 2. Marcar como Rodada 2 apenas os jogos que sabemos que são da 2ª Rodada
-- Usando a data limite de 18/06/2026 12:00 (Brasília) para garantir que nenhum jogo do dia 17 (mesmo que tarde) entre.
-- Na VPS, as datas estão vindo com fuso.
UPDATE jogos 
SET rodada = 2 
WHERE (data_hora AT TIME ZONE 'America/Sao_Paulo') >= '2026-06-18 00:00:00';

-- 3. Caso algum jogo específico da 1ª rodada tenha caído no dia 18 por erro, você pode corrigir pelo ID:
-- UPDATE jogos SET rodada = 1 WHERE id = [ID_DO_JOGO];
