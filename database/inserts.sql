-- Inserts de exemplo para a base de dados zoo_picoas_db
-- Executar após database.sql
USE zoo_picoas_db;

-- Habitats / Zonas do Zoo (4 zonas principais de acordo com mapa.php)
INSERT INTO habitats (nome, descricao, localizacao) VALUES
('Zona A - Mamíferos', 'Leões, pandas gigantes, tigres e primatas em habitats amplos junto à entrada norte.', 'Zona A · Entrada Norte'),
('Zona B - Aves', 'Viveiro tropical com araras, papagaios, flamingos e aves de rapina.', 'Zona B · Viveiro Tropical'),
('Zona C - Répteis', 'Terrários climatizados com camaleões, iguanas, tartarugas e serpentes.', 'Zona C · Terrários Climatizados'),
('Zona D - Anfíbios e Outros', 'Lagos e zonas húmidas dedicadas a sapos, rãs, axolotes e pequenas espécies aquáticas.', 'Zona D · Lagos e Zonas Húmidas');

-- Espécies (tudo em minúsculas e sem acentos, compatível com especies.php?especie=...)
INSERT INTO especies (nome, descricao) VALUES
('mamiferos', 'Espécies de mamíferos que vivem no ZooPicoas.'),
('aves', 'Espécies de aves que vivem no ZooPicoas.'),
('repteis', 'Espécies de répteis que vivem no ZooPicoas.'),
('anfibios', 'Espécies de anfíbios e outros animais que vivem no ZooPicoas.');

-- Animais (40 registos: 10 mais famosos de cada espécie)
INSERT INTO animais (nome, especie_id, habitat_id, descricao, imagem, estado_conservacao) VALUES
-- Mamíferos (10)
('Leão Africano', 1, 1, 'Grande felino social que vive em bandos liderados por fêmeas.', 'mamiferos.png', 'Vulnerável'),
('Tigre-de-Bengala', 1, 1, 'Felino solitário de pelagem alaranjada com riscas negras.', 'TigreMamiferoDIV.png', 'Em Perigo'),
('Panda Gigante', 1, 1, 'Urso preto e branco especializado em alimentar-se de bambu.', 'panda-gigante.jpg', 'Vulnerável'),
('Elefante-Africano', 1, 1, 'O maior animal terrestre vivo, dotado de tromba versátil.', 'elefante-africano.jpg', 'Em Perigo'),
('Girafa-Reticulada', 1, 1, 'O mamífero terrestre mais alto, com pescoço longo e manchas poligonais.', 'girafa-reticulada.jpg', 'Em Perigo'),
('Zebra-de-Planície', 1, 1, 'Equídeo africano conhecido pelo padrão único de riscas.', 'zebra-planicie.jpg', 'Quase Ameaçado'),
('Chimpanzé', 1, 1, 'Primata inteligente que utiliza ferramentas e vive em grupos complexos.', 'chimpanze.jpg', 'Em Perigo'),
('Gorila-das-Terras-Baixas', 1, 1, 'O maior primata vivo, pacífico e herbívoro.', 'gorila-terras-baixas.jpg', 'Criticamente em Perigo'),
('Lobo-Ibérico', 1, 1, 'Subespécie ibérica de lobo com manchas escuras nas patas.', 'lobo-iberico.jpg', 'Em Perigo'),
('Lince-Ibérico', 1, 1, 'Felino endémico da Península Ibérica com tufos nas orelhas.', 'lince-iberico.jpg', 'Em Perigo'),

-- Aves (10)
('Flamingo-Rosa', 2, 2, 'Ave alta e elegante de plumagem rosada derivada da alimentação.', 'aves.png', 'Pouco Preocupante'),
('Arara-Vermelha', 2, 2, 'Ave tropical de grande porte com penas vermelhas, azuis e amarelas.', 'PapagaioAveDIV.png', 'Pouco Preocupante'),
('Papagaio-Cinzento', 2, 2, 'Reconhecido mundialmente pela notável capacidade de imitação vocal.', 'papagaio-cinzento.jpg', 'Em Perigo'),
('Tucano-Toco', 2, 2, 'Ave inconfundível pelo enorme bico alaranjado leve e oco.', 'tucano-toco.jpg', 'Pouco Preocupante'),
('Águia-Real', 2, 2, 'Majestosa ave de rapina das montanhas com enorme envergadura.', 'aguia-real.jpg', 'Pouco Preocupante'),
('Falcão-Peregrino', 2, 2, 'O animal mais rápido do planeta em voo picado.', 'falcao-peregrino.jpg', 'Pouco Preocupante'),
('Coruja-das-Torres', 2, 2, 'Ave noturna de rosto em forma de coração e voo silencioso.', 'coruja-torres.jpg', 'Pouco Preocupante'),
('Pinguim-Imperador', 2, 2, 'O maior de todos os pinguins, resistente ao inverno antártico.', 'pinguim-imperador.jpg', 'Quase Ameaçado'),
('Pavão-Azul', 2, 2, 'Ave famosa pela exuberante cauda em leque exibida pelos machos.', 'pavao-azul.jpg', 'Pouco Preocupante'),
('Cegonha-Branca', 2, 2, 'Grande ave migratória que nidifica frequentemente em chaminés e torres.', 'cegonha-branca.jpg', 'Pouco Preocupante'),

-- Répteis (10)
('Crocodilo-do-Nilo', 3, 3, 'Um dos maiores répteis africanos, caçador paciente nas margens.', 'repteis.png', 'Pouco Preocupante'),
('Camaleão-Pantera', 3, 3, 'Camaleão colorido de Madagáscar com olhos independentes.', 'CamaleaoReptilDIV.png', 'Pouco Preocupante'),
('Dragão-de-Komodo', 3, 3, 'O maior lagarto vivo, predador robusto das ilhas indonésias.', 'dragao-komodo.jpg', 'Em Perigo'),
('Iguana-Verde', 3, 3, 'Grande lagarto herbívoro arborícola com crista dorsal.', 'iguana-verde.jpg', 'Pouco Preocupante'),
('Tartaruga-Gigante-de-Galápagos', 3, 3, 'Pode ultrapassar os 100 anos de idade e atingir mais de 200 kg.', 'tartaruga-galapagos.jpg', 'Vulnerável'),
('Píton-Real', 3, 3, 'Serpente calma africana que se enrola em bola quando intimidada.', 'piton-real.jpg', 'Quase Ameaçado'),
('Aligátor-Americano', 3, 3, 'Grande réptil de focinho largo típico dos pântanos da Flórida.', 'aligator-americano.jpg', 'Pouco Preocupante'),
('Cobra-do-Milho', 3, 3, 'Colubrídeo dócil norte-americano importante no controlo de roedores.', 'cobra-milho.jpg', 'Pouco Preocupante'),
('Gecko-Cauda-de-Folha', 3, 3, 'Mestre absoluto da camuflagem com cauda idêntica a uma folha seca.', 'gecko-cauda-folha.jpg', 'Vulnerável'),
('Tartaruga-Verde-Marinha', 3, 3, 'Grande tartaruga migratória herbívora dos oceanos tropicais.', 'tartaruga-verde.jpg', 'Em Perigo'),

-- Anfíbios e Outros (10)
('Salamandra-de-Fogo', 4, 4, 'Anfíbio preto com manchas amarelas vibrantes comum em bosques húmidos.', 'anfibios.jpg', 'Pouco Preocupante'),
('Axolote', 4, 4, 'Salamandra aquática mexicana famosa pela capacidade de regeneração.', 'axolote.jpg', 'Criticamente em Perigo'),
('Rela-Comum', 4, 4, 'Pequena rã arborícola verde brilhante com ventosas nos dedos.', 'SapoAnfibioDIV.png', 'Pouco Preocupante'),
('Sapo-Comum', 4, 4, 'O maior sapo europeu, útil no controlo de pragas em jardins.', 'sapo-comum.jpg', 'Pouco Preocupante'),
('Rã-de-Olhos-Vermelhos', 4, 4, 'Perereca icónica de olhos vermelhos e flancos azuis e amarelos.', 'ra-olhos-vermelhos.jpg', 'Pouco Preocupante'),
('Rã-Seta-Venenosa-Azul', 4, 4, 'Pequena rã de azul elétrico e manchas pretas.', 'ra-seta-azul.jpg', 'Pouco Preocupante'),
('Tritão-Marmorado', 4, 4, 'Tritão verde e preto com crista vistosa nos machos durante a primavera.', 'tritao-marmorado.jpg', 'Pouco Preocupante'),
('Polvo-Comum', 4, 4, 'Molusco extremamente inteligente capaz de mudar rapidamente de cor.', 'polvo-comum.jpg', 'Pouco Preocupante'),
('Cavalo-Marinho-de-Focinho-Longo', 4, 4, 'Pequeno peixe em que o macho incuba os ovos numa bolsa.', 'cavalo-marinho.jpg', 'Vulnerável'),
('Borboleta-Monarca', 4, 4, 'Famosa pela longa migração anual e asas laranja e pretas.', 'borboleta-monarca.jpg', 'Em Perigo');

-- Tipos de bilhete (5 registos)
INSERT INTO tipos_bilhete (nome, preco, ativo) VALUES
('Adulto', 24.50, TRUE),
('Criança', 14.00, TRUE),
('Sénior', 17.50, TRUE),
('Estudante', 18.00, TRUE),
('Família', 68.00, TRUE);

-- Utilizadores de teste (palavra-passe de exemplo com hash bcrypt)
INSERT INTO utilizadores (nome, email, palavra_passe, funcao, telefone, biografia) VALUES
('Ana Silva', 'ana.silva@zoopicoas.pt', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', '+351910000001', 'Coordenadora de conservação.'),
('Bruno Costa', 'bruno.costa@zoopicoas.pt', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', '+351910000002', 'Equipa de validação e bilheteira.'),
('Carla Ferreira', 'carla.ferreira@zoopicoas.pt', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'utilizador', '+351910000003', 'Apaixonada por felinos e fotografia.'),
('Diogo Mendes', 'diogo.mendes@zoopicoas.pt', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'utilizador', '+351910000004', 'Visitante frequente com a família.'),
('Inês Rodrigues', 'ines.rodrigues@zoopicoas.pt', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'utilizador', '+351910000005', 'Estudante de biologia.'),
('João Almeida', 'joao.almeida@zoopicoas.pt', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'utilizador', '+351910000006', 'Gosta especialmente de aves tropicais.'),
('Mariana Sousa', 'mariana.sousa@zoopicoas.pt', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'utilizador', '+351910000007', 'Interessada em répteis e terrários.'),
('Pedro Santos', 'pedro.santos@zoopicoas.pt', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'utilizador', '+351910000008', 'Fotógrafo amador de natureza.'),
('Rita Oliveira', 'rita.oliveira@zoopicoas.pt', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'utilizador', '+351910000009', 'Defensora da proteção animal.'),
('Tiago Pereira', 'tiago.pereira@zoopicoas.pt', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'utilizador', '+351910000010', 'Colecionador de visitas a zoos.');

-- Bilhetes (15 registos)
INSERT INTO bilhetes (utilizador_id, tipo_bilhete_id, pin, quantidade, preco_total, data_visita, estado) VALUES
((SELECT id FROM utilizadores WHERE email = 'carla.ferreira@zoopicoas.pt'), (SELECT id FROM tipos_bilhete WHERE nome = 'Adulto'), 'ZP-10001A', 2, 49.00, '2026-12-28', 'pendente'),
((SELECT id FROM utilizadores WHERE email = 'diogo.mendes@zoopicoas.pt'), (SELECT id FROM tipos_bilhete WHERE nome = 'Família'), 'ZP-10002B', 1, 68.00, '2026-12-20', 'usado'),
((SELECT id FROM utilizadores WHERE email = 'ines.rodrigues@zoopicoas.pt'), (SELECT id FROM tipos_bilhete WHERE nome = 'Estudante'), 'ZP-10003C', 1, 18.00, '2026-12-19', 'usado'),
((SELECT id FROM utilizadores WHERE email = 'joao.almeida@zoopicoas.pt'), (SELECT id FROM tipos_bilhete WHERE nome = 'Adulto'), 'ZP-10004D', 1, 24.50, '2026-12-29', 'pendente'),
((SELECT id FROM utilizadores WHERE email = 'mariana.sousa@zoopicoas.pt'), (SELECT id FROM tipos_bilhete WHERE nome = 'Estudante'), 'ZP-10005E', 2, 36.00, '2026-12-18', 'usado'),
((SELECT id FROM utilizadores WHERE email = 'pedro.santos@zoopicoas.pt'), (SELECT id FROM tipos_bilhete WHERE nome = 'Adulto'), 'ZP-10006F', 1, 24.50, '2026-12-15', 'cancelado'),
((SELECT id FROM utilizadores WHERE email = 'rita.oliveira@zoopicoas.pt'), (SELECT id FROM tipos_bilhete WHERE nome = 'Sénior'), 'ZP-10007G', 2, 35.00, '2026-12-30', 'pendente'),
((SELECT id FROM utilizadores WHERE email = 'tiago.pereira@zoopicoas.pt'), (SELECT id FROM tipos_bilhete WHERE nome = 'Adulto'), 'ZP-10008H', 3, 73.50, '2026-12-21', 'usado'),
((SELECT id FROM utilizadores WHERE email = 'carla.ferreira@zoopicoas.pt'), (SELECT id FROM tipos_bilhete WHERE nome = 'Criança'), 'ZP-10009I', 1, 14.00, '2026-12-28', 'pendente'),
((SELECT id FROM utilizadores WHERE email = 'diogo.mendes@zoopicoas.pt'), (SELECT id FROM tipos_bilhete WHERE nome = 'Criança'), 'ZP-10010J', 2, 28.00, '2026-12-22', 'usado'),
((SELECT id FROM utilizadores WHERE email = 'ines.rodrigues@zoopicoas.pt'), (SELECT id FROM tipos_bilhete WHERE nome = 'Adulto'), 'ZP-10011K', 1, 24.50, '2027-01-03', 'pendente'),
((SELECT id FROM utilizadores WHERE email = 'joao.almeida@zoopicoas.pt'), (SELECT id FROM tipos_bilhete WHERE nome = 'Família'), 'ZP-10012L', 1, 68.00, '2027-01-05', 'pendente'),
((SELECT id FROM utilizadores WHERE email = 'mariana.sousa@zoopicoas.pt'), (SELECT id FROM tipos_bilhete WHERE nome = 'Adulto'), 'ZP-10013M', 1, 24.50, '2026-12-17', 'usado'),
((SELECT id FROM utilizadores WHERE email = 'pedro.santos@zoopicoas.pt'), (SELECT id FROM tipos_bilhete WHERE nome = 'Estudante'), 'ZP-10014N', 1, 18.00, '2027-01-08', 'pendente'),
((SELECT id FROM utilizadores WHERE email = 'rita.oliveira@zoopicoas.pt'), (SELECT id FROM tipos_bilhete WHERE nome = 'Adulto'), 'ZP-10015O', 2, 49.00, '2026-12-16', 'usado');

-- Validações de bilhetes (8 registos)
INSERT INTO validacoes_bilhete (bilhete_id, funcionario_id, resultado) VALUES
((SELECT id FROM bilhetes WHERE pin = 'ZP-10002B'), (SELECT id FROM utilizadores WHERE email = 'bruno.costa@zoopicoas.pt'), 'valido'),
((SELECT id FROM bilhetes WHERE pin = 'ZP-10003C'), (SELECT id FROM utilizadores WHERE email = 'bruno.costa@zoopicoas.pt'), 'valido'),
((SELECT id FROM bilhetes WHERE pin = 'ZP-10005E'), (SELECT id FROM utilizadores WHERE email = 'ana.silva@zoopicoas.pt'), 'valido'),
((SELECT id FROM bilhetes WHERE pin = 'ZP-10006F'), (SELECT id FROM utilizadores WHERE email = 'bruno.costa@zoopicoas.pt'), 'invalido'),
((SELECT id FROM bilhetes WHERE pin = 'ZP-10008H'), (SELECT id FROM utilizadores WHERE email = 'bruno.costa@zoopicoas.pt'), 'valido'),
((SELECT id FROM bilhetes WHERE pin = 'ZP-10010J'), (SELECT id FROM utilizadores WHERE email = 'ana.silva@zoopicoas.pt'), 'valido'),
((SELECT id FROM bilhetes WHERE pin = 'ZP-10013M'), (SELECT id FROM utilizadores WHERE email = 'bruno.costa@zoopicoas.pt'), 'valido'),
((SELECT id FROM bilhetes WHERE pin = 'ZP-10015O'), (SELECT id FROM utilizadores WHERE email = 'ana.silva@zoopicoas.pt'), 'valido');

-- Favoritos (15 registos)
INSERT INTO favoritos (utilizador_id, animal_id) VALUES
((SELECT id FROM utilizadores WHERE email = 'carla.ferreira@zoopicoas.pt'), (SELECT id FROM animais WHERE nome = 'Leão Africano' LIMIT 1)),
((SELECT id FROM utilizadores WHERE email = 'carla.ferreira@zoopicoas.pt'), (SELECT id FROM animais WHERE nome = 'Tigre-de-Bengala' LIMIT 1)),
((SELECT id FROM utilizadores WHERE email = 'carla.ferreira@zoopicoas.pt'), (SELECT id FROM animais WHERE nome = 'Lince-Ibérico' LIMIT 1)),
((SELECT id FROM utilizadores WHERE email = 'diogo.mendes@zoopicoas.pt'), (SELECT id FROM animais WHERE nome = 'Panda Gigante' LIMIT 1)),
((SELECT id FROM utilizadores WHERE email = 'diogo.mendes@zoopicoas.pt'), (SELECT id FROM animais WHERE nome = 'Elefante-Africano' LIMIT 1)),
((SELECT id FROM utilizadores WHERE email = 'ines.rodrigues@zoopicoas.pt'), (SELECT id FROM animais WHERE nome = 'Axolote' LIMIT 1)),
((SELECT id FROM utilizadores WHERE email = 'ines.rodrigues@zoopicoas.pt'), (SELECT id FROM animais WHERE nome = 'Salamandra-de-Fogo' LIMIT 1)),
((SELECT id FROM utilizadores WHERE email = 'joao.almeida@zoopicoas.pt'), (SELECT id FROM animais WHERE nome = 'Arara-Vermelha' LIMIT 1)),
((SELECT id FROM utilizadores WHERE email = 'joao.almeida@zoopicoas.pt'), (SELECT id FROM animais WHERE nome = 'Flamingo-Rosa' LIMIT 1)),
((SELECT id FROM utilizadores WHERE email = 'mariana.sousa@zoopicoas.pt'), (SELECT id FROM animais WHERE nome = 'Camaleão-Pantera' LIMIT 1)),
((SELECT id FROM utilizadores WHERE email = 'mariana.sousa@zoopicoas.pt'), (SELECT id FROM animais WHERE nome = 'Crocodilo-do-Nilo' LIMIT 1)),
((SELECT id FROM utilizadores WHERE email = 'pedro.santos@zoopicoas.pt'), (SELECT id FROM animais WHERE nome = 'Águia-Real' LIMIT 1)),
((SELECT id FROM utilizadores WHERE email = 'rita.oliveira@zoopicoas.pt'), (SELECT id FROM animais WHERE nome = 'Lobo-Ibérico' LIMIT 1)),
((SELECT id FROM utilizadores WHERE email = 'tiago.pereira@zoopicoas.pt'), (SELECT id FROM animais WHERE nome = 'Dragão-de-Komodo' LIMIT 1)),
((SELECT id FROM utilizadores WHERE email = 'tiago.pereira@zoopicoas.pt'), (SELECT id FROM animais WHERE nome = 'Pinguim-Imperador' LIMIT 1));

-- Animal principal por utilizador (5 registos)
INSERT INTO utilizador_animal_principal (utilizador_id, animal_id) VALUES
((SELECT id FROM utilizadores WHERE email = 'carla.ferreira@zoopicoas.pt'), (SELECT id FROM animais WHERE nome = 'Tigre-de-Bengala' LIMIT 1)),
((SELECT id FROM utilizadores WHERE email = 'diogo.mendes@zoopicoas.pt'), (SELECT id FROM animais WHERE nome = 'Panda Gigante' LIMIT 1)),
((SELECT id FROM utilizadores WHERE email = 'ines.rodrigues@zoopicoas.pt'), (SELECT id FROM animais WHERE nome = 'Axolote' LIMIT 1)),
((SELECT id FROM utilizadores WHERE email = 'joao.almeida@zoopicoas.pt'), (SELECT id FROM animais WHERE nome = 'Arara-Vermelha' LIMIT 1)),
((SELECT id FROM utilizadores WHERE email = 'mariana.sousa@zoopicoas.pt'), (SELECT id FROM animais WHERE nome = 'Camaleão-Pantera' LIMIT 1));
