-- Inserir 48 Seleções (Copa 2026 - 12 Grupos)
INSERT INTO selecoes (nome, codigo_iso, grupo) VALUES 
('Canadá', 'ca', 'A'), ('México', 'mx', 'A'), ('Estados Unidos', 'us', 'A'), ('Panamá', 'pa', 'A'),
('Argentina', 'ar', 'B'), ('Uruguai', 'uy', 'B'), ('Colômbia', 'co', 'B'), ('Equador', 'ec', 'B'),
('Brasil', 'br', 'C'), ('Chile', 'cl', 'C'), ('Peru', 'pe', 'C'), ('Paraguai', 'py', 'C'),
('França', 'fr', 'D'), ('Holanda', 'nl', 'D'), ('Áustria', 'at', 'D'), ('Polônia', 'pl', 'D'),
('Inglaterra', 'gb', 'E'), ('Dinamarca', 'dk', 'E'), ('Sérvia', 'rs', 'E'), ('Eslovênia', 'si', 'E'),
('Bélgica', 'be', 'F'), ('Romênia', 'ro', 'F'), ('Eslováquia', 'sk', 'F'), ('Ucrânia', 'ua', 'F'),
('Espanha', 'es', 'G'), ('Portugal', 'pt', 'G'), ('Suíça', 'ch', 'G'), ('Turquia', 'tr', 'G'),
('Alemanha', 'de', 'H'), ('Hungria', 'hu', 'H'), ('Itália', 'it', 'H'), ('Croácia', 'hr', 'H'),
('Marrocos', 'ma', 'I'), ('Senegal', 'sn', 'I'), ('Nigéria', 'ng', 'I'), ('Egito', 'eg', 'I'),
('Japão', 'jp', 'J'), ('Coreia do Sul', 'kr', 'J'), ('Austrália', 'au', 'J'), ('Arábia Saudita', 'sa', 'J'),
('Catar', 'qa', 'K'), ('Tunísia', 'tn', 'K'), ('Camarões', 'cm', 'K'), ('Argélia', 'dz', 'K'),
('Costa do Marfim', 'ci', 'L'), ('Mali', 'ml', 'L'), ('Gana', 'gh', 'L'), ('África do Sul', 'za', 'L')
ON CONFLICT (codigo_iso) DO NOTHING;
