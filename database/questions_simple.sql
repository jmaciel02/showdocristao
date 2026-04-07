-- Perguntas sem acentos para evitar problemas de encoding UTF-8
SET NAMES utf8mb4;

-- Perguntas Fase 1 (R$ 1.000 - R$ 5.000)
INSERT INTO questions (text, phase) VALUES 
('Qual e o nome dado ao estado da agua em forma de gelo?', 1),
('Em qual continente esta localizado o Brasil?', 1),
('Qual e a capital do Brasil?', 1),
('Quantos dias tem um ano bissexto?', 1),
('Qual e o maior planeta do Sistema Solar?', 1),
('Qual e o maior oceano do mundo?', 1),
('Quantos dias tem uma semana?', 1),
('Qual e a cor do ceu em um dia sem nuvens?', 1),
('Qual animal mia?', 1),
('Quanto e 2 + 2?', 1);

INSERT INTO answers (question_id, text, is_correct) VALUES
(1, 'Solido', 1), (1, 'Liquido', 0), (1, 'Gasoso', 0), (1, 'Plasma', 0),
(2, 'America do Sul', 1), (2, 'America do Norte', 0), (2, 'Europa', 0), (2, 'Africa', 0),
(3, 'Brasilia', 1), (3, 'Rio de Janeiro', 0), (3, 'Sao Paulo', 0), (3, 'Salvador', 0),
(4, '366', 1), (4, '365', 0), (4, '364', 0), (4, '367', 0),
(5, 'Jupiter', 1), (5, 'Saturno', 0), (5, 'Urano', 0), (5, 'Netuno', 0),
(6, 'Oceano Pacifico', 1), (6, 'Oceano Atlantico', 0), (6, 'Oceano Indico', 0), (6, 'Oceano Artico', 0),
(7, '7', 1), (7, '5', 0), (7, '6', 0), (7, '8', 0),
(8, 'Azul', 1), (8, 'Verde', 0), (8, 'Amarelo', 0), (8, 'Roxo', 0),
(9, 'Gato', 1), (9, 'Cachorro', 0), (9, 'Vaca', 0), (9, 'Passaro', 0),
(10, '4', 1), (10, '3', 0), (10, '5', 0), (10, '6', 0);

-- Perguntas Fase 2 (R$ 10.000 - R$ 50.000)
INSERT INTO questions (text, phase) VALUES 
('Quem pintou a Mona Lisa?', 2),
('Qual e o menor pais do mundo?', 2),
('Qual e o metal mais precioso do mundo?', 2),
('Quem escreveu Dom Quixote?', 2),
('Qual e o rio mais extenso do mundo?', 2),
('Quem escreveu O Pequeno Principe?', 2),
('Qual planeta e conhecido como planeta vermelho?', 2),
('Qual e a capital da Franca?', 2),
('Quantos lados tem um hexagono?', 2),
('Em qual esporte se usa raquete e rede?', 2);

INSERT INTO answers (question_id, text, is_correct) VALUES
(11, 'Leonardo da Vinci', 1), (11, 'Michelangelo', 0), (11, 'Rafael', 0), (11, 'Donatello', 0),
(12, 'Vaticano', 1), (12, 'Monaco', 0), (12, 'Nauru', 0), (12, 'Tuvalu', 0),
(13, 'Rodio', 1), (13, 'Ouro', 0), (13, 'Platina', 0), (13, 'Paladio', 0),
(14, 'Miguel de Cervantes', 1), (14, 'William Shakespeare', 0), (14, 'Jorge Luis Borges', 0), (14, 'Gabriel Garcia Marquez', 0),
(15, 'Rio Nilo', 1), (15, 'Rio Amazonas', 0), (15, 'Rio Yangtze', 0), (15, 'Rio Mississippi', 0),
(16, 'Antoine de Saint-Exupery', 1), (16, 'Victor Hugo', 0), (16, 'Jules Verne', 0), (16, 'Albert Camus', 0),
(17, 'Marte', 1), (17, 'Venus', 0), (17, 'Mercurio', 0), (17, 'Jupiter', 0),
(18, 'Paris', 1), (18, 'Londres', 0), (18, 'Roma', 0), (18, 'Madri', 0),
(19, '6', 1), (19, '5', 0), (19, '7', 0), (19, '8', 0),
(20, 'Tenis', 1), (20, 'Basquete', 0), (20, 'Futebol', 0), (20, 'Natacao', 0);

-- Perguntas Fase 3 (R$ 100.000 - R$ 500.000)
INSERT INTO questions (text, phase) VALUES 
('Qual e o elemento quimico mais abundante no universo?', 3),
('Quem foi o primeiro ser humano a viajar para o espaco?', 3),
('Em que ano foi fundada a Organizacao das Nacoes Unidas ONU?', 3),
('Qual e a velocidade da luz no vacuo?', 3),
('Quem desenvolveu a teoria da relatividade?', 3),
('Qual e o nome do processo pelo qual as plantas produzem seu alimento?', 3),
('Quem formulou as leis do movimento?', 3),
('Qual e a capital da Australia?', 3),
('Qual e a unidade de resistencia eletrica?', 3),
('Qual e o maior orgao do corpo humano?', 3);

INSERT INTO answers (question_id, text, is_correct) VALUES
(21, 'Hidrogenio', 1), (21, 'Helio', 0), (21, 'Carbono', 0), (21, 'Oxigenio', 0),
(22, 'Yuri Gagarin', 1), (22, 'Neil Armstrong', 0), (22, 'Alan Shepard', 0), (22, 'John Glenn', 0),
(23, '1945', 1), (23, '1944', 0), (23, '1946', 0), (23, '1947', 0),
(24, '299.792.458 m/s', 1), (24, '300.000.000 m/s', 0), (24, '299.000.000 m/s', 0), (24, '301.000.000 m/s', 0),
(25, 'Albert Einstein', 1), (25, 'Isaac Newton', 0), (25, 'Stephen Hawking', 0), (25, 'Niels Bohr', 0),
(26, 'Fotossintese', 1), (26, 'Respiracao', 0), (26, 'Fermentacao', 0), (26, 'Digestao', 0),
(27, 'Isaac Newton', 1), (27, 'Galileu Galilei', 0), (27, 'Nicolau Copernico', 0), (27, 'Johannes Kepler', 0),
(28, 'Canberra', 1), (28, 'Sydney', 0), (28, 'Melbourne', 0), (28, 'Perth', 0),
(29, 'Ohm', 1), (29, 'Watt', 0), (29, 'Volt', 0), (29, 'Ampere', 0),
(30, 'Pele', 1), (30, 'Coracao', 0), (30, 'Figado', 0), (30, 'Pulmao', 0);

-- Perguntas Fase 4 (R$ 1.000.000)
INSERT INTO questions (text, phase) VALUES 
('Qual foi o primeiro elemento quimico criado artificialmente?', 4),
('Quem foi o primeiro cientista a receber dois Premios Nobel em diferentes areas?', 4),
('Qual e o teorema que estabelece que e impossivel resolver algebricamente equacoes gerais de grau maior que 4?', 4),
('Qual e o numero de Avogadro?', 4),
('Qual e o nome do primeiro computador eletronico digital de grande escala?', 4),
('Qual e o principio fisico que relaciona posicao e momento com limite de precisao simultanea?', 4),
('Qual foi o primeiro satelite artificial da Terra?', 4),
('Quem formulou a teoria da evolucao por selecao natural?', 4),
('Qual e o nome da particula mediadora da forca eletromagnetica?', 4),
('Qual matematico esta associado ao Ultimo Teorema de Fermat?', 4);

INSERT INTO answers (question_id, text, is_correct) VALUES
(31, 'Tecnecio', 1), (31, 'Uranio', 0), (31, 'Plutonio', 0), (31, 'Americio', 0),
(32, 'Marie Curie', 1), (32, 'Linus Pauling', 0), (32, 'John Bardeen', 0), (32, 'Frederick Sanger', 0),
(33, 'Teorema de Abel-Ruffini', 1), (33, 'Teorema de Pitagoras', 0), (33, 'Teorema de Fermat', 0), (33, 'Teorema de Euler', 0),
(34, '6.022 x 10^23', 1), (34, '6.023 x 10^23', 0), (34, '6.021 x 10^23', 0), (34, '6.024 x 10^23', 0),
(35, 'ENIAC', 1), (35, 'UNIVAC', 0), (35, 'EDVAC', 0), (35, 'COLOSSUS', 0),
(36, 'Principio de Incerteza de Heisenberg', 1), (36, 'Principio de Arquimedes', 0), (36, 'Lei de Boyle', 0), (36, 'Teorema de Bayes', 0),
(37, 'Sputnik 1', 1), (37, 'Apollo 11', 0), (37, 'Explorer 1', 0), (37, 'Vostok 1', 0),
(38, 'Charles Darwin', 1), (38, 'Gregor Mendel', 0), (38, 'Louis Pasteur', 0), (38, 'Alfred Wallace', 0),
(39, 'Foton', 1), (39, 'Gluon', 0), (39, 'Boson de Higgs', 0), (39, 'Neutron', 0),
(40, 'Andrew Wiles', 1), (40, 'Pierre de Fermat', 0), (40, 'Leonhard Euler', 0), (40, 'Carl Gauss', 0);
