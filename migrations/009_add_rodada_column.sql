-- Adicionar coluna rodada na tabela jogos
ALTER TABLE jogos ADD COLUMN rodada INT DEFAULT 1;

-- Atualizar os jogos da 1ª rodada (que já estão lá)
UPDATE jogos SET rodada = 1;

-- Atualizar os jogos da 2ª rodada (IDs 30 a 53, assumindo a sequência)
-- Nota: Se você ainda não inseriu a 2ª rodada, o INSERT abaixo já virá com a rodada certa.
