-- ============================================================
-- EXTENSÕES
-- ============================================================
CREATE EXTENSION IF NOT EXISTS "pgcrypto";
CREATE EXTENSION IF NOT EXISTS "unaccent";

-- ============================================================
-- SELEÇÕES
-- ============================================================
CREATE TABLE selecoes (
    id            SERIAL PRIMARY KEY,
    nome          VARCHAR(100) NOT NULL,
    codigo_iso    CHAR(2)      NOT NULL UNIQUE,  -- ex: BR, AR, FR
    grupo         CHAR(1),                        -- A..H
    ativo         BOOLEAN DEFAULT TRUE,
    created_at    TIMESTAMPTZ DEFAULT NOW()
);

-- ============================================================
-- USUÁRIOS
-- ============================================================
CREATE TABLE usuarios (
    id                  SERIAL PRIMARY KEY,
    nome                VARCHAR(120) NOT NULL,
    email               VARCHAR(200) NOT NULL UNIQUE,
    telefone            VARCHAR(20),
    senha_hash          TEXT NOT NULL,
    otp_secret          VARCHAR(64),
    otp_verificado      BOOLEAN DEFAULT FALSE,
    otp_codigo          VARCHAR(6),
    otp_expira_em       TIMESTAMPTZ,
    role                VARCHAR(20) DEFAULT 'user' CHECK (role IN ('user','admin')),
    ativo               BOOLEAN DEFAULT TRUE,
    -- Palpites globais (feitos logo após OTP)
    selecao_campea_id   INT REFERENCES selecoes(id),
    melhor_jogador_id   INT,  -- FK para jogadores (criada depois)
    created_at          TIMESTAMPTZ DEFAULT NOW(),
    updated_at          TIMESTAMPTZ DEFAULT NOW()
);

-- ============================================================
-- JOGADORES
-- ============================================================
CREATE TABLE jogadores (
    id          SERIAL PRIMARY KEY,
    nome        VARCHAR(120) NOT NULL,
    selecao_id  INT NOT NULL REFERENCES selecoes(id),
    posicao     VARCHAR(40),
    foto_url    TEXT,
    ativo       BOOLEAN DEFAULT TRUE,
    created_at  TIMESTAMPTZ DEFAULT NOW()
);

-- FK agora que jogadores existe
ALTER TABLE usuarios
    ADD CONSTRAINT fk_melhor_jogador
    FOREIGN KEY (melhor_jogador_id) REFERENCES jogadores(id);

-- ============================================================
-- FASES DA COPA
-- ============================================================
CREATE TABLE fases (
    id      SERIAL PRIMARY KEY,
    nome    VARCHAR(60) NOT NULL,   -- 'Fase de Grupos', 'Oitavas', 'Quartas', 'Semi', 'Final'
    ordem   SMALLINT NOT NULL UNIQUE
);

-- ============================================================
-- JOGOS
-- ============================================================
CREATE TABLE jogos (
    id              SERIAL PRIMARY KEY,
    fase_id         INT NOT NULL REFERENCES fases(id),
    selecao_a_id    INT REFERENCES selecoes(id),
    selecao_b_id    INT REFERENCES selecoes(id),
    data_hora       TIMESTAMPTZ NOT NULL,
    estadio         VARCHAR(120),
    cidade          VARCHAR(80),
    -- Resultado real (preenchido pelo admin)
    gols_a          SMALLINT,
    gols_b          SMALLINT,
    status          VARCHAR(20) DEFAULT 'agendado'
                        CHECK (status IN ('agendado','ao_vivo','encerrado','cancelado')),
    created_at      TIMESTAMPTZ DEFAULT NOW(),
    updated_at      TIMESTAMPTZ DEFAULT NOW()
);

-- ============================================================
-- ARTILHEIROS DO JOGO (gols marcados por jogador)
-- ============================================================
CREATE TABLE gols_jogo (
    id          SERIAL PRIMARY KEY,
    jogo_id     INT NOT NULL REFERENCES jogos(id),
    jogador_id  INT NOT NULL REFERENCES jogadores(id),
    minuto      SMALLINT,
    tipo        VARCHAR(20) DEFAULT 'normal' CHECK (tipo IN ('normal','penalti','contra')),
    created_at  TIMESTAMPTZ DEFAULT NOW()
);

-- ============================================================
-- PALPITES DOS USUÁRIOS POR JOGO
-- ============================================================
CREATE TABLE palpites (
    id              SERIAL PRIMARY KEY,
    usuario_id      INT NOT NULL REFERENCES usuarios(id),
    jogo_id         INT NOT NULL REFERENCES jogos(id),
    gols_a          SMALLINT NOT NULL,
    gols_b          SMALLINT NOT NULL,
    -- Palpites de artilheiros (opcional, bonus de pontos)
    jogadores_gol   INT[],   -- array de jogador_id que o usuário acha que vão marcar
    pontos_ganhos   SMALLINT DEFAULT 0,
    processado      BOOLEAN DEFAULT FALSE,
    created_at      TIMESTAMPTZ DEFAULT NOW(),
    UNIQUE (usuario_id, jogo_id)
);

-- ============================================================
-- PONTUAÇÃO GLOBAL DO USUÁRIO
-- ============================================================
CREATE TABLE pontuacoes (
    id                          SERIAL PRIMARY KEY,
    usuario_id                  INT NOT NULL UNIQUE REFERENCES usuarios(id),
    pts_resultados              INT DEFAULT 0,  -- acertar placar
    pts_gols_marcadores         INT DEFAULT 0,  -- acertar quem fez gol
    pts_selecao_campea          INT DEFAULT 0,  -- seleção campeã (final)
    pts_selecao_fase            INT DEFAULT 0,  -- seleção passou de fase
    pts_melhor_jogador_fase     INT DEFAULT 0,  -- jogador avançou na copa
    pts_melhor_jogador_final    INT DEFAULT 0,  -- jogador ganhou prêmio
    total                       INT GENERATED ALWAYS AS (
        pts_resultados + pts_gols_marcadores + pts_selecao_campea +
        pts_selecao_fase + pts_melhor_jogador_fase + pts_melhor_jogador_final
    ) STORED,
    updated_at                  TIMESTAMPTZ DEFAULT NOW()
);

-- ============================================================
-- SESSÕES / TOKENS
-- ============================================================
CREATE TABLE sessoes (
    id          UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    usuario_id  INT NOT NULL REFERENCES usuarios(id),
    ip          INET,
    user_agent  TEXT,
    expira_em   TIMESTAMPTZ NOT NULL,
    created_at  TIMESTAMPTZ DEFAULT NOW()
);

-- ============================================================
-- CONFIGURAÇÕES DO SISTEMA
-- ============================================================
CREATE TABLE configuracoes (
    chave   VARCHAR(80) PRIMARY KEY,
    valor   TEXT,
    descricao TEXT
);

INSERT INTO configuracoes VALUES
    ('copa_nome',            'Copa do Mundo 2026',       'Nome da edição da Copa'),
    ('copa_ano',             '2026',                      'Ano da Copa'),
    ('pts_placar_exato',     '10',                        'Pontos por placar exato'),
    ('pts_resultado_certo',  '5',                         'Pontos por acertar só o vencedor/empate'),
    ('pts_gol_marcador',     '3',                         'Pontos por acertar quem marcou gol'),
    ('pts_selecao_fase',     '2',                         'Pontos a cada fase que a seleção escolhida avança'),
    ('pts_selecao_campea',   '20',                        'Pontos se a seleção escolhida for campeã'),
    ('pts_jogador_fase',     '2',                         'Pontos a cada fase que o jogador escolhido avança'),
    ('pts_jogador_melhor',   '15',                        'Pontos se o jogador escolhido ganhar melhor da Copa'),
    ('minutos_antes_fechar', '5',                         'Minutos antes do jogo para fechar palpites');

-- ============================================================
-- ÍNDICES DE PERFORMANCE
-- ============================================================
CREATE INDEX idx_palpites_usuario    ON palpites(usuario_id);
CREATE INDEX idx_palpites_jogo       ON palpites(jogo_id);
CREATE INDEX idx_jogos_data_hora     ON jogos(data_hora);
CREATE INDEX idx_jogos_status        ON jogos(status);
CREATE INDEX idx_pontuacoes_total    ON pontuacoes(total DESC);
CREATE INDEX idx_sessoes_usuario     ON sessoes(usuario_id);
CREATE INDEX idx_sessoes_expira      ON sessoes(expira_em);
