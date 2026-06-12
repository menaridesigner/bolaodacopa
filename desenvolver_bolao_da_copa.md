# 🏆 Prompt para Agente IA — BolãoDaCopa
**Stack:** PHP 8.3+ · PostgreSQL · HTML/CSS/JS · Responsivo

---

## 🎯 VISÃO GERAL DO PROJETO

Você é um desenvolvedor sênior full-stack. Sua missão é construir o **BolãoDaCopa** — uma plataforma de bolão para a Copa do Mundo com identidade visual jovem, moderna e envolvente. O sistema roda localmente em PHP + PostgreSQL e deve estar pronto para migração a uma VPS (sem Docker obrigatório, mas com estrutura limpa).

**Sem sistema de pagamento.** Vence quem somar mais pontos ao final da Copa.

**Idioma da plataforma:** 100% Português do Brasil.

---

## 🗂️ ESTRUTURA DE DIRETÓRIOS

```
bolao-da-copa/
├── public/                  # Document root
│   ├── index.php
│   ├── assets/
│   │   ├── css/
│   │   ├── js/
│   │   └── flags/           # SVGs/PNGs das bandeiras (ISO 3166-1 alpha-2)
├── src/
│   ├── Controllers/
│   ├── Models/
│   ├── Services/
│   ├── Middleware/
│   └── Helpers/
├── templates/               # Views PHP puras (sem framework de template)
│   ├── layout/
│   ├── auth/
│   ├── user/
│   └── admin/
├── config/
│   ├── database.php
│   └── app.php
├── migrations/              # Arquivos SQL versionados
├── seeds/                   # Dados iniciais (seleções, jogos da Copa)
└── .env.example
```

---

## 🗄️ SCHEMA COMPLETO — PostgreSQL

Execute na ordem abaixo. Use `migrations/001_schema.sql`.

```sql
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
```

---

## 🔑 REGRAS DE NEGÓCIO — PONTUAÇÃO

| Evento | Pontos |
|---|---|
| Acertar o placar exato | 10 pts |
| Acertar apenas o resultado (vitória/derrota/empate) | 5 pts |
| Acertar 1 artilheiro do jogo | 3 pts por jogador |
| Seleção escolhida avança de fase | 2 pts por fase |
| Seleção escolhida é campeã | 20 pts (bônus) |
| Jogador escolhido avança de fase | 2 pts por fase |
| Jogador escolhido ganha prêmio de melhor da Copa | 15 pts |

> Todos os valores são configuráveis via tabela `configuracoes`.

**Janela de palpite:** Aceitar palpites até `data_hora - 5 minutos`. Após isso, bloquear via `status = 'agendado'` + verificação de timestamp no servidor.

---

## 🔐 FLUXO DE AUTENTICAÇÃO (OTP)

### Cadastro
1. Usuário preenche: nome, e-mail, senha.
2. Sistema gera código OTP de 6 dígitos, salva em `otp_codigo` com `otp_expira_em = NOW() + interval '10 minutes'`.
3. Envia OTP por **e-mail** (PHPMailer / SMTP) — configurar no `.env`.
4. Usuário insere o código → `otp_verificado = TRUE`.

### Pós-OTP — Palpites Globais (onboarding)
Após confirmação do OTP, exibir um **wizard de 2 passos** antes de liberar o acesso completo:

**Passo 1 — Qual seleção você acha que vai ser campeã?**
- Grid de cards com bandeirinha + nome de cada seleção.
- Seleção clicada fica destacada.
- Botão "Próximo →"

**Passo 2 — Quem vai ser o melhor jogador da Copa?**
- Lista pesquisável de jogadores (nome + seleção + bandeirinha).
- Botão "Entrar no BolãoDaCopa →"

Salvar em `usuarios.selecao_campea_id` e `usuarios.melhor_jogador_id`.

---

## 🏠 PÁGINAS — USUÁRIO

### `/` — Home (logado)
- Próximos jogos em cards horizontais com: bandeiras, nomes das seleções, data/hora local, countdown timer.
- Seção "Meus Palpites Pendentes" — jogos abertos para palpitar.
- Seção "Meus Resultados Recentes".

### `/palpitar/{jogo_id}` — Tela de Palpite
- Exibe: bandeiras grandes, nomes, data, fase.
- Dois inputs numéricos para placar.
- Lista de jogadores (com foto/bandeirinha) para marcar quem vai fazer gol (opcional, bônus).
- Countdown mostrando tempo restante para fechar.
- Botão "Confirmar Palpite" (desabilitado após fechar ou se já palpitou).

### `/ranking` — Ranking Geral
- Tabela paginada: posição, avatar/inicial, nome, pontos por categoria, total.
- Destaque top 3 com medalhas 🥇🥈🥉.
- Filtro por fase da Copa.

### `/meu-perfil` — Perfil do Usuário
- Dados pessoais (editar nome, senha).
- Minha seleção campeã + meu melhor jogador (com bandeirinha).
- Histórico de palpites com resultado e pontos ganhos.
- Gráfico de evolução de pontos.

### `/jogos` — Lista de Jogos
- Filtro por fase e por grupo.
- Cards com: bandeiras, placar (se encerrado), status.

---

## ⚙️ PÁGINAS — ADMIN

Protegidas por `role = 'admin'` + middleware.

### `/admin` — Dashboard
- KPIs: total de usuários, palpites realizados, jogos pendentes de resultado.

### `/admin/jogos` — Gerenciar Jogos
- CRUD completo.
- Ao criar: selecionar seleções, fase, data/hora, estádio.
- Ao encerrar: inserir placar real e registrar artilheiros em `gols_jogo`.
- Botão "Processar Pontuações" → dispara cálculo para todos os palpites do jogo.

### `/admin/selecoes` — Gerenciar Seleções
- CRUD: nome, código ISO, grupo.
- Upload de bandeira (PNG/SVG).

### `/admin/jogadores` — Gerenciar Jogadores
- CRUD: nome, seleção, posição, foto.

### `/admin/usuarios` — Gerenciar Usuários
- Listar, ativar/desativar, promover a admin.

### `/admin/configuracoes` — Configurações
- Editar todos os valores da tabela `configuracoes` via formulário dinâmico.

---

## 🎨 IDENTIDADE VISUAL — BolãoDaCopa

**Paleta:**
```
--verde-campo:   #00C853   /* principal, CTAs */
--amarelo-ouro:  #FFD600   /* destaque, ranking */
--azul-noite:    #0D1B2A   /* background principal */
--cinza-carbon:  #1A2A3A   /* cards, superfícies */
--branco-gelo:   #F0F4F8   /* textos primários */
--vermelho-gol:  #FF3D3D   /* alertas, gol */
```

**Tipografia:**
- Display/Títulos: `Bebas Neue` (Google Fonts) — impacto esportivo
- Corpo/UI: `Inter` (Google Fonts) — legibilidade

**Estilo geral:**
- Fundo escuro (`azul-noite`), cards em `cinza-carbon` com borda sutil `1px solid rgba(255,255,255,0.08)`.
- Bandeiras como elemento visual central — grandes, sem texto redundante quando possível.
- Bordas arredondadas `border-radius: 12px` nos cards.
- Gradientes verdes/amarelos nos CTAs.
- Placar com fonte `Bebas Neue` grande, centralizado.
- Micro-animações: hover nos cards (translateY -4px), pulse no countdown < 5 min.
- Totalmente responsivo: mobile-first, breakpoints 480px / 768px / 1024px.

---

## 📡 SERVIÇOS PHP — CLASSES PRINCIPAIS

### `src/Services/OtpService.php`
```php
// Gerar código 6 dígitos, salvar hash no banco, enviar e-mail via PHPMailer
generateOtp(int $userId): string
verifyOtp(int $userId, string $codigo): bool
```

### `src/Services/PlacarService.php`
```php
// Processar pontuações após admin inserir resultado
processarJogo(int $jogoId): void
calcularPontosPalpite(array $palpite, array $resultadoReal): int
```

### `src/Services/RankingService.php`
```php
getRankingGeral(int $limit, int $offset): array
getRankingPorFase(int $faseId): array
```

### `src/Services/PalpiteService.php`
```php
podePalpitar(int $jogoId): bool  // Verifica janela dos 5 min
salvarPalpite(int $userId, int $jogoId, int $golsA, int $golsB, array $jogadoresGol): bool
```

### `src/Middleware/AuthMiddleware.php`
```php
// Verificar sessão válida, OTP confirmado, onboarding completo
handle(Request $request): void
```

---

## 🔧 CONFIGURAÇÃO (.env)

```ini
APP_NAME=BolãoDaCopa
APP_URL=http://localhost:8000
APP_DEBUG=true

DB_HOST=127.0.0.1
DB_PORT=5432
DB_NAME=bolao_da_copa
DB_USER=postgres
DB_PASS=sua_senha

MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USER=seu@email.com
MAIL_PASS=sua_senha_app
MAIL_FROM_NAME=BolãoDaCopa

SESSION_LIFETIME=86400
OTP_EXPIRA_MINUTOS=10
```

---

## 📦 DEPENDÊNCIAS (Composer)

```json
{
  "require": {
    "php": ">=8.3",
    "vlucas/phpdotenv": "^5.6",
    "phpmailer/phpmailer": "^6.9",
    "bramus/router": "^1.6"
  }
}
```

> **Sem framework pesado.** Roteamento com `bramus/router`, queries diretas via PDO.

---

## 🚀 ROADMAP DE DESENVOLVIMENTO — ORDEM SUGERIDA

1. **Setup:** `composer install`, `.env`, conexão PDO com PostgreSQL.
2. **Migrations:** Executar `migrations/001_schema.sql`, depois seeds de fases e seleções.
3. **Auth:** Cadastro → OTP → Onboarding (seleção campeã + melhor jogador).
4. **Layout base:** Header, footer, sistema de grid responsivo, paleta CSS.
5. **Página de Jogos:** listagem com bandeiras, datas, filtros.
6. **Tela de Palpite:** placar + artilheiros + countdown.
7. **Ranking:** tabela paginada + destaques top 3.
8. **Perfil do Usuário:** histórico, edição.
9. **Admin — Jogos:** CRUD + inserção de resultado + processamento de pontuações.
10. **Admin — Seleções / Jogadores / Usuários / Configurações.**
11. **Cálculo de pontos automático:** `PlacarService::processarJogo()`.
12. **Pontos de fase:** rotina para processar quando fase encerra.
13. **Testes manuais + ajustes responsivos.**
14. **Preparar para VPS:** revisar `.env`, desativar `APP_DEBUG`, configurar HTTPS, cron job para atualizar status de jogos.

---

## 🖥️ MIGRAÇÃO PARA VPS

Quando for migrar:
- Servidor: Ubuntu 22.04+ com PHP-FPM + Nginx.
- Banco: PostgreSQL na própria VPS ou serviço gerenciado.
- Usar `pg_dump` para exportar dados locais → `pg_restore` na VPS.
- Configurar `systemd` ou `supervisor` se necessário.
- Certificado SSL via Let's Encrypt (`certbot`).
- Variáveis de ambiente via arquivo `/etc/environment` ou `.env` fora do `public/`.

---

## ✅ CHECKLIST FINAL DO AGENTE

Antes de considerar uma funcionalidade pronta, verificar:

- [ ] Funciona no mobile (320px–480px)?
- [ ] Todos os textos estão em Português do Brasil?
- [ ] Janela de palpite fecha 5 minutos antes do jogo?
- [ ] OTP expira em 10 minutos?
- [ ] Usuário sem OTP verificado não acessa nada além da tela de verificação?
- [ ] Usuário sem onboarding (seleção/jogador) é redirecionado ao wizard?
- [ ] Admin pode inserir resultado e processar pontuações?
- [ ] Ranking atualiza após processamento?
- [ ] Bandeiras das seleções aparecem em todas as listagens de jogos?
- [ ] Countdown no palpite funciona em tempo real (JS)?

---

*Gerado para o projeto BolãoDaCopa — plataforma de bolão para Copa do Mundo.*
