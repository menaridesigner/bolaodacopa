--
-- PostgreSQL database dump
--

\restrict 8QCTnQj4DWDkLRHOXHF7ggxthDQSF7JXVMj7vMrwBDx4JyoYBZBngC6jdwxQWe8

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

ALTER TABLE IF EXISTS ONLY public.usuarios DROP CONSTRAINT IF EXISTS usuarios_selecao_campea_id_fkey;
ALTER TABLE IF EXISTS ONLY public.sessoes DROP CONSTRAINT IF EXISTS sessoes_usuario_id_fkey;
ALTER TABLE IF EXISTS ONLY public.pontuacoes DROP CONSTRAINT IF EXISTS pontuacoes_usuario_id_fkey;
ALTER TABLE IF EXISTS ONLY public.palpites DROP CONSTRAINT IF EXISTS palpites_usuario_id_fkey;
ALTER TABLE IF EXISTS ONLY public.palpites DROP CONSTRAINT IF EXISTS palpites_jogo_id_fkey;
ALTER TABLE IF EXISTS ONLY public.jogos DROP CONSTRAINT IF EXISTS jogos_selecao_b_id_fkey;
ALTER TABLE IF EXISTS ONLY public.jogos DROP CONSTRAINT IF EXISTS jogos_selecao_a_id_fkey;
ALTER TABLE IF EXISTS ONLY public.jogos DROP CONSTRAINT IF EXISTS jogos_fase_id_fkey;
ALTER TABLE IF EXISTS ONLY public.jogadores DROP CONSTRAINT IF EXISTS jogadores_selecao_id_fkey;
ALTER TABLE IF EXISTS ONLY public.gols_jogo DROP CONSTRAINT IF EXISTS gols_jogo_jogo_id_fkey;
ALTER TABLE IF EXISTS ONLY public.gols_jogo DROP CONSTRAINT IF EXISTS gols_jogo_jogador_id_fkey;
ALTER TABLE IF EXISTS ONLY public.usuarios DROP CONSTRAINT IF EXISTS fk_melhor_jogador;
DROP INDEX IF EXISTS public.idx_sessoes_usuario;
DROP INDEX IF EXISTS public.idx_sessoes_expira;
DROP INDEX IF EXISTS public.idx_pontuacoes_total;
DROP INDEX IF EXISTS public.idx_palpites_usuario;
DROP INDEX IF EXISTS public.idx_palpites_jogo;
DROP INDEX IF EXISTS public.idx_jogos_status;
DROP INDEX IF EXISTS public.idx_jogos_data_hora;
ALTER TABLE IF EXISTS ONLY public.usuarios DROP CONSTRAINT IF EXISTS usuarios_pkey;
ALTER TABLE IF EXISTS ONLY public.usuarios DROP CONSTRAINT IF EXISTS usuarios_email_key;
ALTER TABLE IF EXISTS ONLY public.sessoes DROP CONSTRAINT IF EXISTS sessoes_pkey;
ALTER TABLE IF EXISTS ONLY public.selecoes DROP CONSTRAINT IF EXISTS selecoes_pkey;
ALTER TABLE IF EXISTS ONLY public.selecoes DROP CONSTRAINT IF EXISTS selecoes_codigo_iso_key;
ALTER TABLE IF EXISTS ONLY public.pontuacoes DROP CONSTRAINT IF EXISTS pontuacoes_usuario_id_key;
ALTER TABLE IF EXISTS ONLY public.pontuacoes DROP CONSTRAINT IF EXISTS pontuacoes_pkey;
ALTER TABLE IF EXISTS ONLY public.palpites DROP CONSTRAINT IF EXISTS palpites_usuario_id_jogo_id_key;
ALTER TABLE IF EXISTS ONLY public.palpites DROP CONSTRAINT IF EXISTS palpites_pkey;
ALTER TABLE IF EXISTS ONLY public.jogos DROP CONSTRAINT IF EXISTS jogos_pkey;
ALTER TABLE IF EXISTS ONLY public.jogadores DROP CONSTRAINT IF EXISTS jogadores_pkey;
ALTER TABLE IF EXISTS ONLY public.gols_jogo DROP CONSTRAINT IF EXISTS gols_jogo_pkey;
ALTER TABLE IF EXISTS ONLY public.fases DROP CONSTRAINT IF EXISTS fases_pkey;
ALTER TABLE IF EXISTS ONLY public.fases DROP CONSTRAINT IF EXISTS fases_ordem_key;
ALTER TABLE IF EXISTS ONLY public.configuracoes DROP CONSTRAINT IF EXISTS configuracoes_pkey;
ALTER TABLE IF EXISTS public.usuarios ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.selecoes ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.pontuacoes ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.palpites ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.jogos ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.jogadores ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.gols_jogo ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.fases ALTER COLUMN id DROP DEFAULT;
DROP SEQUENCE IF EXISTS public.usuarios_id_seq;
DROP TABLE IF EXISTS public.usuarios;
DROP TABLE IF EXISTS public.sessoes;
DROP SEQUENCE IF EXISTS public.selecoes_id_seq;
DROP TABLE IF EXISTS public.selecoes;
DROP SEQUENCE IF EXISTS public.pontuacoes_id_seq;
DROP TABLE IF EXISTS public.pontuacoes;
DROP SEQUENCE IF EXISTS public.palpites_id_seq;
DROP TABLE IF EXISTS public.palpites;
DROP SEQUENCE IF EXISTS public.jogos_id_seq;
DROP TABLE IF EXISTS public.jogos;
DROP SEQUENCE IF EXISTS public.jogadores_id_seq;
DROP TABLE IF EXISTS public.jogadores;
DROP SEQUENCE IF EXISTS public.gols_jogo_id_seq;
DROP TABLE IF EXISTS public.gols_jogo;
DROP SEQUENCE IF EXISTS public.fases_id_seq;
DROP TABLE IF EXISTS public.fases;
DROP TABLE IF EXISTS public.configuracoes;
DROP EXTENSION IF EXISTS unaccent;
DROP EXTENSION IF EXISTS pgcrypto;
--
-- Name: pgcrypto; Type: EXTENSION; Schema: -; Owner: -
--

CREATE EXTENSION IF NOT EXISTS pgcrypto WITH SCHEMA public;


--
-- Name: EXTENSION pgcrypto; Type: COMMENT; Schema: -; Owner: -
--

COMMENT ON EXTENSION pgcrypto IS 'cryptographic functions';


--
-- Name: unaccent; Type: EXTENSION; Schema: -; Owner: -
--

CREATE EXTENSION IF NOT EXISTS unaccent WITH SCHEMA public;


--
-- Name: EXTENSION unaccent; Type: COMMENT; Schema: -; Owner: -
--

COMMENT ON EXTENSION unaccent IS 'text search dictionary that removes accents';


SET default_tablespace = '';

SET default_table_access_method = heap;

--
-- Name: configuracoes; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.configuracoes (
    chave character varying(80) NOT NULL,
    valor text,
    descricao text
);


--
-- Name: fases; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.fases (
    id integer NOT NULL,
    nome character varying(60) NOT NULL,
    ordem smallint NOT NULL
);


--
-- Name: fases_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.fases_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: fases_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.fases_id_seq OWNED BY public.fases.id;


--
-- Name: gols_jogo; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.gols_jogo (
    id integer NOT NULL,
    jogo_id integer NOT NULL,
    jogador_id integer NOT NULL,
    minuto smallint,
    tipo character varying(20) DEFAULT 'normal'::character varying,
    created_at timestamp with time zone DEFAULT now(),
    CONSTRAINT gols_jogo_tipo_check CHECK (((tipo)::text = ANY ((ARRAY['normal'::character varying, 'penalti'::character varying, 'contra'::character varying])::text[])))
);


--
-- Name: gols_jogo_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.gols_jogo_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: gols_jogo_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.gols_jogo_id_seq OWNED BY public.gols_jogo.id;


--
-- Name: jogadores; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.jogadores (
    id integer NOT NULL,
    nome character varying(120) NOT NULL,
    selecao_id integer NOT NULL,
    posicao character varying(40),
    foto_url text,
    ativo boolean DEFAULT true,
    created_at timestamp with time zone DEFAULT now()
);


--
-- Name: jogadores_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.jogadores_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: jogadores_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.jogadores_id_seq OWNED BY public.jogadores.id;


--
-- Name: jogos; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.jogos (
    id integer NOT NULL,
    fase_id integer NOT NULL,
    selecao_a_id integer,
    selecao_b_id integer,
    data_hora timestamp with time zone NOT NULL,
    estadio character varying(120),
    cidade character varying(80),
    gols_a smallint,
    gols_b smallint,
    status character varying(20) DEFAULT 'agendado'::character varying,
    created_at timestamp with time zone DEFAULT now(),
    updated_at timestamp with time zone DEFAULT now(),
    CONSTRAINT jogos_status_check CHECK (((status)::text = ANY ((ARRAY['agendado'::character varying, 'ao_vivo'::character varying, 'encerrado'::character varying, 'cancelado'::character varying])::text[])))
);


--
-- Name: jogos_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.jogos_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: jogos_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.jogos_id_seq OWNED BY public.jogos.id;


--
-- Name: palpites; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.palpites (
    id integer NOT NULL,
    usuario_id integer NOT NULL,
    jogo_id integer NOT NULL,
    gols_a smallint NOT NULL,
    gols_b smallint NOT NULL,
    jogadores_gol integer[],
    pontos_ganhos smallint DEFAULT 0,
    processado boolean DEFAULT false,
    created_at timestamp with time zone DEFAULT now()
);


--
-- Name: palpites_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.palpites_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: palpites_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.palpites_id_seq OWNED BY public.palpites.id;


--
-- Name: pontuacoes; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.pontuacoes (
    id integer NOT NULL,
    usuario_id integer NOT NULL,
    pts_resultados integer DEFAULT 0,
    pts_gols_marcadores integer DEFAULT 0,
    pts_selecao_campea integer DEFAULT 0,
    pts_selecao_fase integer DEFAULT 0,
    pts_melhor_jogador_fase integer DEFAULT 0,
    pts_melhor_jogador_final integer DEFAULT 0,
    total integer GENERATED ALWAYS AS ((((((pts_resultados + pts_gols_marcadores) + pts_selecao_campea) + pts_selecao_fase) + pts_melhor_jogador_fase) + pts_melhor_jogador_final)) STORED,
    updated_at timestamp with time zone DEFAULT now()
);


--
-- Name: pontuacoes_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.pontuacoes_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: pontuacoes_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.pontuacoes_id_seq OWNED BY public.pontuacoes.id;


--
-- Name: selecoes; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.selecoes (
    id integer NOT NULL,
    nome character varying(100) NOT NULL,
    codigo_iso character varying(10) NOT NULL,
    grupo character(1),
    ativo boolean DEFAULT true,
    created_at timestamp with time zone DEFAULT now()
);


--
-- Name: selecoes_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.selecoes_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: selecoes_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.selecoes_id_seq OWNED BY public.selecoes.id;


--
-- Name: sessoes; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.sessoes (
    id uuid DEFAULT gen_random_uuid() NOT NULL,
    usuario_id integer NOT NULL,
    ip inet,
    user_agent text,
    expira_em timestamp with time zone NOT NULL,
    created_at timestamp with time zone DEFAULT now()
);


--
-- Name: usuarios; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.usuarios (
    id integer NOT NULL,
    nome character varying(120) NOT NULL,
    email character varying(200) NOT NULL,
    telefone character varying(20),
    senha_hash text NOT NULL,
    otp_secret character varying(64),
    otp_verificado boolean DEFAULT false,
    otp_codigo character varying(6),
    otp_expira_em timestamp with time zone,
    role character varying(20) DEFAULT 'user'::character varying,
    ativo boolean DEFAULT true,
    selecao_campea_id integer,
    melhor_jogador_id integer,
    created_at timestamp with time zone DEFAULT now(),
    updated_at timestamp with time zone DEFAULT now(),
    CONSTRAINT usuarios_role_check CHECK (((role)::text = ANY ((ARRAY['user'::character varying, 'admin'::character varying])::text[])))
);


--
-- Name: usuarios_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.usuarios_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: usuarios_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.usuarios_id_seq OWNED BY public.usuarios.id;


--
-- Name: fases id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.fases ALTER COLUMN id SET DEFAULT nextval('public.fases_id_seq'::regclass);


--
-- Name: gols_jogo id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.gols_jogo ALTER COLUMN id SET DEFAULT nextval('public.gols_jogo_id_seq'::regclass);


--
-- Name: jogadores id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.jogadores ALTER COLUMN id SET DEFAULT nextval('public.jogadores_id_seq'::regclass);


--
-- Name: jogos id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.jogos ALTER COLUMN id SET DEFAULT nextval('public.jogos_id_seq'::regclass);


--
-- Name: palpites id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.palpites ALTER COLUMN id SET DEFAULT nextval('public.palpites_id_seq'::regclass);


--
-- Name: pontuacoes id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pontuacoes ALTER COLUMN id SET DEFAULT nextval('public.pontuacoes_id_seq'::regclass);


--
-- Name: selecoes id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.selecoes ALTER COLUMN id SET DEFAULT nextval('public.selecoes_id_seq'::regclass);


--
-- Name: usuarios id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.usuarios ALTER COLUMN id SET DEFAULT nextval('public.usuarios_id_seq'::regclass);


--
-- Data for Name: configuracoes; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.configuracoes (chave, valor, descricao) FROM stdin;
copa_nome	Copa do Mundo 2026	Nome da edição da Copa
copa_ano	2026	Ano da Copa
pts_placar_exato	10	Pontos por placar exato
pts_resultado_certo	5	Pontos por acertar só o vencedor/empate
pts_gol_marcador	3	Pontos por acertar quem marcou gol
pts_selecao_fase	2	Pontos a cada fase que a seleção escolhida avança
pts_selecao_campea	20	Pontos se a seleção escolhida for campeã
pts_jogador_fase	2	Pontos a cada fase que o jogador escolhido avança
pts_jogador_melhor	15	Pontos se o jogador escolhido ganhar melhor da Copa
minutos_antes_fechar	5	Minutos antes do jogo para fechar palpites
\.


--
-- Data for Name: fases; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.fases (id, nome, ordem) FROM stdin;
1	Fase de Grupos	1
2	Oitavas de Final	2
3	Quartas de Final	3
4	Semifinal	4
5	Final	5
\.


--
-- Data for Name: gols_jogo; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.gols_jogo (id, jogo_id, jogador_id, minuto, tipo, created_at) FROM stdin;
\.


--
-- Data for Name: jogadores; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.jogadores (id, nome, selecao_id, posicao, foto_url, ativo, created_at) FROM stdin;
1	Vinícius Júnior	1	Atacante	\N	t	2026-06-11 20:04:00.110245-03
2	Lionel Messi	2	Atacante	\N	t	2026-06-11 20:04:00.113682-03
3	Kylian Mbappé	3	Atacante	\N	t	2026-06-11 20:04:00.114483-03
4	Lamine Yamal	4	Atacante	\N	t	2026-06-11 20:04:00.115511-03
5	Jude Bellingham	8	Meio-campo	\N	t	2026-06-11 20:04:00.116462-03
\.


--
-- Data for Name: jogos; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.jogos (id, fase_id, selecao_a_id, selecao_b_id, data_hora, estadio, cidade, gols_a, gols_b, status, created_at, updated_at) FROM stdin;
9	1	52	67	2026-06-12 22:00:00-03	SoFi Stadium	Los Angeles	\N	\N	agendado	2026-06-12 01:47:38.325558-03	2026-06-12 01:47:38.325558-03
10	1	41	72	2026-06-13 16:00:00-03	Levi's Stadium	Santa Clara	\N	\N	agendado	2026-06-12 01:47:38.325558-03	2026-06-12 01:47:38.325558-03
11	1	1	62	2026-06-13 19:00:00-03	MetLife Stadium	Nova York	\N	\N	agendado	2026-06-12 01:47:38.325558-03	2026-06-12 01:47:38.325558-03
12	1	55	50	2026-06-13 22:00:00-03	Gillette Stadium	Boston	\N	\N	agendado	2026-06-12 01:47:38.325558-03	2026-06-12 01:47:38.325558-03
13	1	34	74	2026-06-14 01:00:00-03	BC Place	Vancouver	\N	\N	agendado	2026-06-12 01:47:38.325558-03	2026-06-12 01:47:38.325558-03
14	1	5	46	2026-06-14 14:00:00-03	NRG Stadium	Houston	\N	\N	agendado	2026-06-12 01:47:38.325558-03	2026-06-12 01:47:38.325558-03
15	1	44	49	2026-06-14 20:00:00-03	Lincoln Financial Field	Filadélfia	\N	\N	agendado	2026-06-12 01:47:38.325558-03	2026-06-12 01:47:38.325558-03
16	1	56	60	2026-06-14 17:00:00-03	AT&T Stadium	Dallas	\N	\N	agendado	2026-06-12 01:47:38.325558-03	2026-06-12 01:47:38.325558-03
17	1	71	73	2026-06-14 23:00:00-03	Estádio BBVA	Monterrey	\N	\N	agendado	2026-06-12 01:47:38.325558-03	2026-06-12 01:47:38.325558-03
18	1	4	39	2026-06-15 13:00:00-03	Mercedes-Benz Stadium	Atlanta	\N	\N	agendado	2026-06-12 01:47:38.325558-03	2026-06-12 01:47:38.325558-03
19	1	32	7	2026-06-15 19:00:00-03	Hard Rock Stadium	Miami	\N	\N	agendado	2026-06-12 01:47:38.325558-03	2026-06-12 01:47:38.325558-03
20	1	36	48	2026-06-15 16:00:00-03	Lumen Field	Seattle	\N	\N	agendado	2026-06-12 01:47:38.325558-03	2026-06-12 01:47:38.325558-03
21	1	58	65	2026-06-15 22:00:00-03	SoFi Stadium	Los Angeles	\N	\N	agendado	2026-06-12 01:47:38.325558-03	2026-06-12 01:47:38.325558-03
22	1	35	61	2026-06-17 01:00:00-03	Levi's Stadium	Santa Clara	\N	\N	agendado	2026-06-12 01:47:38.325558-03	2026-06-12 01:47:38.325558-03
23	1	3	70	2026-06-16 16:00:00-03	MetLife Stadium	Nova York	\N	\N	agendado	2026-06-12 01:47:38.325558-03	2026-06-12 01:47:38.325558-03
24	1	59	64	2026-06-16 19:00:00-03	Gillette Stadium	Boston	\N	\N	agendado	2026-06-12 01:47:38.325558-03	2026-06-12 01:47:38.325558-03
25	1	2	33	2026-06-16 22:00:00-03	GEHA Field	Kansas City	\N	\N	agendado	2026-06-12 01:47:38.325558-03	2026-06-12 01:47:38.325558-03
26	1	6	69	2026-06-17 14:00:00-03	NRG Stadium	Houston	\N	\N	agendado	2026-06-12 01:47:38.325558-03	2026-06-12 01:47:38.325558-03
27	1	57	45	2026-06-17 17:00:00-03	AT&T Stadium	Dallas	\N	\N	agendado	2026-06-12 01:47:38.325558-03	2026-06-12 01:47:38.325558-03
28	1	54	66	2026-06-17 20:00:00-03	BMO Field	Toronto	\N	\N	agendado	2026-06-12 01:47:38.325558-03	2026-06-12 01:47:38.325558-03
29	1	76	42	2026-06-17 21:00:00-03	Estádio Azteca	Cidade do México	\N	\N	agendado	2026-06-12 01:47:38.325558-03	2026-06-12 01:47:38.325558-03
6	1	63	77	2026-06-11 16:00:00-03	Estádio Azteca	Cidade do México	2	0	encerrado	2026-06-12 01:47:38.325558-03	2026-06-12 01:47:38.325558-03
7	1	43	47	2026-06-11 23:00:00-03	Estádio Akron	Guadalajara	2	1	encerrado	2026-06-12 01:47:38.325558-03	2026-06-12 01:47:38.325558-03
8	1	40	37	2026-06-12 16:00:00-03	BMO Field	Toronto	1	1	encerrado	2026-06-12 01:47:38.325558-03	2026-06-12 01:47:38.325558-03
\.


--
-- Data for Name: palpites; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.palpites (id, usuario_id, jogo_id, gols_a, gols_b, jogadores_gol, pontos_ganhos, processado, created_at) FROM stdin;
3	6	6	2	0	\N	20	t	2026-06-12 10:38:02.351335-03
4	6	7	1	0	\N	10	t	2026-06-12 10:38:02.351335-03
5	7	6	1	0	\N	10	t	2026-06-12 10:38:02.351335-03
6	7	7	0	1	\N	-2	t	2026-06-12 10:38:02.351335-03
7	5	9	0	1	\N	0	f	2026-06-12 12:43:53.873702-03
9	6	9	0	2	\N	0	f	2026-06-12 14:15:26.113985-03
13	8	11	3	1	\N	0	f	2026-06-12 16:34:58.271517-03
14	8	10	1	1	\N	0	f	2026-06-12 16:35:09.329336-03
12	8	9	3	1	\N	0	f	2026-06-12 16:37:54.770937-03
8	6	8	2	1	\N	-2	t	2026-06-12 14:15:09.807274-03
10	5	8	3	0	\N	-2	t	2026-06-12 14:17:27.172717-03
11	8	8	0	2	\N	-2	t	2026-06-12 15:05:31.281954-03
15	9	9	0	2	\N	0	f	2026-06-12 18:20:22.258401-03
\.


--
-- Data for Name: pontuacoes; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.pontuacoes (id, usuario_id, pts_resultados, pts_gols_marcadores, pts_selecao_campea, pts_selecao_fase, pts_melhor_jogador_fase, pts_melhor_jogador_final, updated_at) FROM stdin;
1	4	0	0	0	0	0	0	2026-06-12 02:49:19.833121-03
4	7	8	0	0	0	0	0	2026-06-12 10:38:02.351335-03
3	6	28	0	0	0	0	0	2026-06-12 10:38:02.351335-03
2	5	-2	0	0	0	0	0	2026-06-12 02:49:19.833121-03
5	8	-2	0	0	0	0	0	2026-06-12 15:02:16.079213-03
6	9	0	0	0	0	0	0	2026-06-12 18:20:07.153606-03
\.


--
-- Data for Name: selecoes; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.selecoes (id, nome, codigo_iso, grupo, ativo, created_at) FROM stdin;
1	Brasil	BR	A	t	2026-06-11 20:04:00.102874-03
2	Argentina	AR	A	t	2026-06-11 20:04:00.105489-03
3	França	FR	B	t	2026-06-11 20:04:00.106234-03
4	Espanha	ES	B	t	2026-06-11 20:04:00.106916-03
5	Alemanha	DE	C	t	2026-06-11 20:04:00.107561-03
6	Portugal	PT	C	t	2026-06-11 20:04:00.108154-03
7	Uruguai	UY	D	t	2026-06-11 20:04:00.108705-03
8	Inglaterra	GB	D	t	2026-06-11 20:04:00.109221-03
32	Arábia Saudita	SA	\N	t	2026-06-12 01:47:38.325558-03
33	Argélia	DZ	\N	t	2026-06-12 01:47:38.325558-03
34	Austrália	AU	\N	t	2026-06-12 01:47:38.325558-03
35	Áustria	AT	\N	t	2026-06-12 01:47:38.325558-03
36	Bélgica	BE	\N	t	2026-06-12 01:47:38.325558-03
39	Cabo Verde	CV	\N	t	2026-06-12 01:47:38.325558-03
40	Canadá	CA	\N	t	2026-06-12 01:47:38.325558-03
41	Catar	QA	\N	t	2026-06-12 01:47:38.325558-03
42	Colômbia	CO	\N	t	2026-06-12 01:47:38.325558-03
44	Costa do Marfim	CI	\N	t	2026-06-12 01:47:38.325558-03
45	Croácia	HR	\N	t	2026-06-12 01:47:38.325558-03
46	Curaçau	CW	\N	t	2026-06-12 01:47:38.325558-03
48	Egito	EG	\N	t	2026-06-12 01:47:38.325558-03
49	Equador	EC	\N	t	2026-06-12 01:47:38.325558-03
50	Escócia	gb-sct	\N	t	2026-06-12 01:47:38.325558-03
52	Estados Unidos	US	\N	t	2026-06-12 01:47:38.325558-03
54	Gana	GH	\N	t	2026-06-12 01:47:38.325558-03
55	Haiti	HT	\N	t	2026-06-12 01:47:38.325558-03
56	Holanda	NL	\N	t	2026-06-12 01:47:38.325558-03
57	Inglaterra	gb-eng	\N	t	2026-06-12 01:47:38.325558-03
58	Irã	IR	\N	t	2026-06-12 01:47:38.325558-03
59	Iraque	IQ	\N	t	2026-06-12 01:47:38.325558-03
60	Japão	JP	\N	t	2026-06-12 01:47:38.325558-03
61	Jordânia	JO	\N	t	2026-06-12 01:47:38.325558-03
62	Marrocos	MA	\N	t	2026-06-12 01:47:38.325558-03
63	México	MX	\N	t	2026-06-12 01:47:38.325558-03
64	Noruega	NO	\N	t	2026-06-12 01:47:38.325558-03
65	Nova Zelândia	NZ	\N	t	2026-06-12 01:47:38.325558-03
66	Panamá	PA	\N	t	2026-06-12 01:47:38.325558-03
67	Paraguai	PY	\N	t	2026-06-12 01:47:38.325558-03
70	Senegal	SN	\N	t	2026-06-12 01:47:38.325558-03
71	Suécia	SE	\N	t	2026-06-12 01:47:38.325558-03
72	Suíça	CH	\N	t	2026-06-12 01:47:38.325558-03
73	Tunísia	TN	\N	t	2026-06-12 01:47:38.325558-03
74	Turquia	TR	\N	t	2026-06-12 01:47:38.325558-03
76	Uzbequistão	UZ	\N	t	2026-06-12 01:47:38.325558-03
77	África do Sul	ZA	\N	t	2026-06-12 01:47:38.325558-03
43	Coreia do Sul	KR	\N	t	2026-06-12 01:47:38.325558-03
47	Tchéquia	CZ	\N	t	2026-06-12 01:47:38.325558-03
37	Bósnia	BA	<	t	2026-06-12 01:47:38.325558-03
69	RD Congo	CD	<	t	2026-06-12 01:47:38.325558-03
\.


--
-- Data for Name: sessoes; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.sessoes (id, usuario_id, ip, user_agent, expira_em, created_at) FROM stdin;
\.


--
-- Data for Name: usuarios; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.usuarios (id, nome, email, telefone, senha_hash, otp_secret, otp_verificado, otp_codigo, otp_expira_em, role, ativo, selecao_campea_id, melhor_jogador_id, created_at, updated_at) FROM stdin;
4	admin	admin@bolaodacopa.com	\N	$2y$10$1UjAGX8iaxwdxU5CsfBS3O7LRahHpNgpFqVBxcmAb7Lte7YsQuoru	\N	t	\N	\N	admin	t	\N	\N	2026-06-11 22:23:20.2165-03	2026-06-11 22:23:20.2165-03
6	Bebeto	bebeto@teste.com	\N	$2y$10$FFy7.YVzQaVMddTMrMtbdevF4ZEAN/AJ.6JhXeuAO2O6AQJSotEdu	\N	f	\N	\N	user	t	\N	\N	2026-06-12 10:38:02.351335-03	2026-06-12 10:38:02.351335-03
7	Romario	romario@teste.com	\N	$2y$10$d9AhFxgXgKIQ./jc7sOHkuE7OGBe.0QDSYRl7CnLF5pAhkJNMr3SG	\N	f	\N	\N	user	t	\N	\N	2026-06-12 10:38:02.351335-03	2026-06-12 10:38:02.351335-03
9	Rivaldo	rivaldo@gmail.com	\N	$2y$10$D.gl7j5tDWEVifY/BG06tOntMXYjL6AlUUw7Zb.CFr6S71Ue3S9u6	\N	f	\N	\N	user	t	\N	\N	2026-06-12 18:20:07.150924-03	2026-06-12 18:20:07.150924-03
5	Cafu	cafu@teste.com	\N	$2y$10$1UjAGX8iaxwdxU5CsfBS3O7LRahHpNgpFqVBxcmAb7Lte7YsQuoru	\N	t	\N	\N	user	t	\N	\N	2026-06-11 22:23:20.217781-03	2026-06-12 18:21:59.47574-03
8	Ronaldo	ronaldo@teste.com	\N	$2y$10$GIXFVpggL.7HXs4NdUHlkuRst.8GKi9A8X9EJyf8fQrUqI8aJ4pPu	\N	f	\N	\N	user	t	\N	\N	2026-06-12 15:02:16.074611-03	2026-06-12 18:22:33.29461-03
\.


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
-- Name: configuracoes configuracoes_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.configuracoes
    ADD CONSTRAINT configuracoes_pkey PRIMARY KEY (chave);


--
-- Name: fases fases_ordem_key; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.fases
    ADD CONSTRAINT fases_ordem_key UNIQUE (ordem);


--
-- Name: fases fases_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.fases
    ADD CONSTRAINT fases_pkey PRIMARY KEY (id);


--
-- Name: gols_jogo gols_jogo_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.gols_jogo
    ADD CONSTRAINT gols_jogo_pkey PRIMARY KEY (id);


--
-- Name: jogadores jogadores_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.jogadores
    ADD CONSTRAINT jogadores_pkey PRIMARY KEY (id);


--
-- Name: jogos jogos_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.jogos
    ADD CONSTRAINT jogos_pkey PRIMARY KEY (id);


--
-- Name: palpites palpites_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.palpites
    ADD CONSTRAINT palpites_pkey PRIMARY KEY (id);


--
-- Name: palpites palpites_usuario_id_jogo_id_key; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.palpites
    ADD CONSTRAINT palpites_usuario_id_jogo_id_key UNIQUE (usuario_id, jogo_id);


--
-- Name: pontuacoes pontuacoes_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pontuacoes
    ADD CONSTRAINT pontuacoes_pkey PRIMARY KEY (id);


--
-- Name: pontuacoes pontuacoes_usuario_id_key; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pontuacoes
    ADD CONSTRAINT pontuacoes_usuario_id_key UNIQUE (usuario_id);


--
-- Name: selecoes selecoes_codigo_iso_key; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.selecoes
    ADD CONSTRAINT selecoes_codigo_iso_key UNIQUE (codigo_iso);


--
-- Name: selecoes selecoes_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.selecoes
    ADD CONSTRAINT selecoes_pkey PRIMARY KEY (id);


--
-- Name: sessoes sessoes_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.sessoes
    ADD CONSTRAINT sessoes_pkey PRIMARY KEY (id);


--
-- Name: usuarios usuarios_email_key; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.usuarios
    ADD CONSTRAINT usuarios_email_key UNIQUE (email);


--
-- Name: usuarios usuarios_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.usuarios
    ADD CONSTRAINT usuarios_pkey PRIMARY KEY (id);


--
-- Name: idx_jogos_data_hora; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_jogos_data_hora ON public.jogos USING btree (data_hora);


--
-- Name: idx_jogos_status; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_jogos_status ON public.jogos USING btree (status);


--
-- Name: idx_palpites_jogo; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_palpites_jogo ON public.palpites USING btree (jogo_id);


--
-- Name: idx_palpites_usuario; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_palpites_usuario ON public.palpites USING btree (usuario_id);


--
-- Name: idx_pontuacoes_total; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_pontuacoes_total ON public.pontuacoes USING btree (total DESC);


--
-- Name: idx_sessoes_expira; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_sessoes_expira ON public.sessoes USING btree (expira_em);


--
-- Name: idx_sessoes_usuario; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_sessoes_usuario ON public.sessoes USING btree (usuario_id);


--
-- Name: usuarios fk_melhor_jogador; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.usuarios
    ADD CONSTRAINT fk_melhor_jogador FOREIGN KEY (melhor_jogador_id) REFERENCES public.jogadores(id);


--
-- Name: gols_jogo gols_jogo_jogador_id_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.gols_jogo
    ADD CONSTRAINT gols_jogo_jogador_id_fkey FOREIGN KEY (jogador_id) REFERENCES public.jogadores(id);


--
-- Name: gols_jogo gols_jogo_jogo_id_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.gols_jogo
    ADD CONSTRAINT gols_jogo_jogo_id_fkey FOREIGN KEY (jogo_id) REFERENCES public.jogos(id);


--
-- Name: jogadores jogadores_selecao_id_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.jogadores
    ADD CONSTRAINT jogadores_selecao_id_fkey FOREIGN KEY (selecao_id) REFERENCES public.selecoes(id);


--
-- Name: jogos jogos_fase_id_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.jogos
    ADD CONSTRAINT jogos_fase_id_fkey FOREIGN KEY (fase_id) REFERENCES public.fases(id);


--
-- Name: jogos jogos_selecao_a_id_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.jogos
    ADD CONSTRAINT jogos_selecao_a_id_fkey FOREIGN KEY (selecao_a_id) REFERENCES public.selecoes(id);


--
-- Name: jogos jogos_selecao_b_id_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.jogos
    ADD CONSTRAINT jogos_selecao_b_id_fkey FOREIGN KEY (selecao_b_id) REFERENCES public.selecoes(id);


--
-- Name: palpites palpites_jogo_id_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.palpites
    ADD CONSTRAINT palpites_jogo_id_fkey FOREIGN KEY (jogo_id) REFERENCES public.jogos(id);


--
-- Name: palpites palpites_usuario_id_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.palpites
    ADD CONSTRAINT palpites_usuario_id_fkey FOREIGN KEY (usuario_id) REFERENCES public.usuarios(id);


--
-- Name: pontuacoes pontuacoes_usuario_id_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pontuacoes
    ADD CONSTRAINT pontuacoes_usuario_id_fkey FOREIGN KEY (usuario_id) REFERENCES public.usuarios(id);


--
-- Name: sessoes sessoes_usuario_id_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.sessoes
    ADD CONSTRAINT sessoes_usuario_id_fkey FOREIGN KEY (usuario_id) REFERENCES public.usuarios(id);


--
-- Name: usuarios usuarios_selecao_campea_id_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.usuarios
    ADD CONSTRAINT usuarios_selecao_campea_id_fkey FOREIGN KEY (selecao_campea_id) REFERENCES public.selecoes(id);


--
-- PostgreSQL database dump complete
--

\unrestrict 8QCTnQj4DWDkLRHOXHF7ggxthDQSF7JXVMj7vMrwBDx4JyoYBZBngC6jdwxQWe8

