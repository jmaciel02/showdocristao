-- Definir encoding UTF-8 para a importação
SET NAMES utf8mb4;
SET CHARACTER SET utf8mb4;
SET CHARACTER_SET_CONNECTION = utf8mb4;
SET CHARACTER_SET_CLIENT = utf8mb4;
SET CHARACTER_SET_RESULTS = utf8mb4;

-- Perguntas Fase 1 (R$ 1.000 - R$ 5.000)
INSERT INTO questions (text, phase) VALUES 
('Qual é o nome dado ao estado da água em forma de gelo?', 1),
('Em qual continente está localizado o Brasil?', 1),
('Qual é a capital do Brasil?', 1),
('Quantos dias tem um ano bissexto?', 1),
('Qual é o maior planeta do Sistema Solar?', 1);

-- Respostas Fase 1
INSERT INTO answers (question_id, text, is_correct) VALUES
(1, 'Sólido', 1),
(1, 'Líquido', 0),
(1, 'Gasoso', 0),
(1, 'Plasma', 0);

INSERT INTO answers (question_id, text, is_correct) VALUES
(2, 'América do Sul', 1),
(2, 'América do Norte', 0),
(2, 'Europa', 0),
(2, 'África', 0);

INSERT INTO answers (question_id, text, is_correct) VALUES
(3, 'Brasília', 1),
(3, 'Rio de Janeiro', 0),
(3, 'São Paulo', 0),
(3, 'Salvador', 0);

INSERT INTO answers (question_id, text, is_correct) VALUES
(4, '366', 1),
(4, '365', 0),
(4, '364', 0),
(4, '367', 0);

INSERT INTO answers (question_id, text, is_correct) VALUES
(5, 'Júpiter', 1),
(5, 'Saturno', 0),
(5, 'Urano', 0),
(5, 'Netuno', 0);

INSERT INTO questions (text, phase) VALUES 
('Qual é o maior oceano do mundo?', 1),
('Quantos dias tem uma semana?', 1),
('Qual é a cor do céu em um dia sem nuvens?', 1),
('Qual animal mia?', 1),
('Quanto é 2 + 2?', 1);

INSERT INTO answers (question_id, text, is_correct) VALUES
(6, 'Oceano Pacífico', 1),
(6, 'Oceano Atlântico', 0),
(6, 'Oceano Índico', 0),
(6, 'Oceano Ártico', 0);

INSERT INTO answers (question_id, text, is_correct) VALUES
(7, '7', 1),
(7, '5', 0),
(7, '6', 0),
(7, '8', 0);

INSERT INTO answers (question_id, text, is_correct) VALUES
(8, 'Azul', 1),
(8, 'Verde', 0),
(8, 'Amarelo', 0),
(8, 'Roxo', 0);

INSERT INTO answers (question_id, text, is_correct) VALUES
(9, 'Gato', 1),
(9, 'Cachorro', 0),
(9, 'Vaca', 0),
(9, 'Pássaro', 0);

INSERT INTO answers (question_id, text, is_correct) VALUES
(10, '4', 1),
(10, '3', 0),
(10, '5', 0),
(10, '6', 0);

-- Perguntas Fase 2 (R$ 10.000 - R$ 50.000)
INSERT INTO questions (text, phase) VALUES 
('Quem pintou a Mona Lisa?', 2),
('Qual é o menor país do mundo?', 2),
('Qual é o metal mais precioso do mundo?', 2),
('Quem escreveu "Dom Quixote"?', 2),
('Qual é o rio mais extenso do mundo?', 2);

-- Respostas Fase 2
INSERT INTO answers (question_id, text, is_correct) VALUES
(11, 'Leonardo da Vinci', 1),
(11, 'Michelangelo', 0),
(11, 'Rafael', 0),
(11, 'Donatello', 0);

INSERT INTO answers (question_id, text, is_correct) VALUES
(12, 'Vaticano', 1),
(12, 'Mônaco', 0),
(12, 'Nauru', 0),
(12, 'Tuvalu', 0);

INSERT INTO answers (question_id, text, is_correct) VALUES
(13, 'Ródio', 1),
(13, 'Ouro', 0),
(13, 'Platina', 0),
(13, 'Paládio', 0);

INSERT INTO answers (question_id, text, is_correct) VALUES
(14, 'Miguel de Cervantes', 1),
(14, 'William Shakespeare', 0),
(14, 'Jorge Luis Borges', 0),
(14, 'Gabriel García Márquez', 0);

INSERT INTO answers (question_id, text, is_correct) VALUES
(15, 'Rio Nilo', 1),
(15, 'Rio Amazonas', 0),
(15, 'Rio Yangtzé', 0),
(15, 'Rio Mississippi', 0);

INSERT INTO questions (text, phase) VALUES 
('Quem escreveu "O Pequeno Príncipe"?', 2),
('Qual planeta é conhecido como planeta vermelho?', 2),
('Qual é a capital da França?', 2),
('Quantos lados tem um hexágono?', 2),
('Em qual esporte se usa raquete e rede?', 2);

INSERT INTO answers (question_id, text, is_correct) VALUES
(16, 'Antoine de Saint-Exupéry', 1),
(16, 'Victor Hugo', 0),
(16, 'Jules Verne', 0),
(16, 'Albert Camus', 0);

INSERT INTO answers (question_id, text, is_correct) VALUES
(17, 'Marte', 1),
(17, 'Vênus', 0),
(17, 'Mercúrio', 0),
(17, 'Júpiter', 0);

INSERT INTO answers (question_id, text, is_correct) VALUES
(18, 'Paris', 1),
(18, 'Londres', 0),
(18, 'Roma', 0),
(18, 'Madri', 0);

INSERT INTO answers (question_id, text, is_correct) VALUES
(19, '6', 1),
(19, '5', 0),
(19, '7', 0),
(19, '8', 0);

INSERT INTO answers (question_id, text, is_correct) VALUES
(20, 'Tênis', 1),
(20, 'Basquete', 0),
(20, 'Futebol', 0),
(20, 'Natação', 0);

-- Perguntas Fase 3 (R$ 100.000 - R$ 500.000)
INSERT INTO questions (text, phase) VALUES 
('Qual é o elemento químico mais abundante no universo?', 3),
('Quem foi o primeiro ser humano a viajar para o espaço?', 3),
('Em que ano foi fundada a Organização das Nações Unidas (ONU)?', 3),
('Qual é a velocidade da luz no vácuo?', 3),
('Quem desenvolveu a teoria da relatividade?', 3);

-- Respostas Fase 3
INSERT INTO answers (question_id, text, is_correct) VALUES
(21, 'Hidrogênio', 1),
(21, 'Hélio', 0),
(21, 'Carbono', 0),
(21, 'Oxigênio', 0);

INSERT INTO answers (question_id, text, is_correct) VALUES
(22, 'Yuri Gagarin', 1),
(22, 'Neil Armstrong', 0),
(22, 'Alan Shepard', 0),
(22, 'John Glenn', 0);

INSERT INTO answers (question_id, text, is_correct) VALUES
(23, '1945', 1),
(23, '1944', 0),
(23, '1946', 0),
(23, '1947', 0);

INSERT INTO answers (question_id, text, is_correct) VALUES
(24, '299.792.458 m/s', 1),
(24, '300.000.000 m/s', 0),
(24, '299.000.000 m/s', 0),
(24, '301.000.000 m/s', 0);

INSERT INTO answers (question_id, text, is_correct) VALUES
(25, 'Albert Einstein', 1),
(25, 'Isaac Newton', 0),
(25, 'Stephen Hawking', 0),
(25, 'Niels Bohr', 0);

INSERT INTO questions (text, phase) VALUES 
('Qual é o nome do processo pelo qual as plantas produzem seu alimento?', 3),
('Quem formulou as leis do movimento?', 3),
('Qual é a capital da Austrália?', 3),
('Qual é a unidade de resistência elétrica?', 3),
('Qual é o maior órgão do corpo humano?', 3);

INSERT INTO answers (question_id, text, is_correct) VALUES
(26, 'Fotossíntese', 1),
(26, 'Respiração', 0),
(26, 'Fermentação', 0),
(26, 'Digestão', 0);

INSERT INTO answers (question_id, text, is_correct) VALUES
(27, 'Isaac Newton', 1),
(27, 'Galileu Galilei', 0),
(27, 'Nicolau Copérnico', 0),
(27, 'Johannes Kepler', 0);

INSERT INTO answers (question_id, text, is_correct) VALUES
(28, 'Canberra', 1),
(28, 'Sydney', 0),
(28, 'Melbourne', 0),
(28, 'Perth', 0);

INSERT INTO answers (question_id, text, is_correct) VALUES
(29, 'Ohm', 1),
(29, 'Watt', 0),
(29, 'Volt', 0),
(29, 'Ampere', 0);

INSERT INTO answers (question_id, text, is_correct) VALUES
(30, 'Pelé', 1),
(30, 'Coração', 0),
(30, 'Fígado', 0),
(30, 'Pulmão', 0);

-- Perguntas Fase 4 (R$ 1.000.000)
INSERT INTO questions (text, phase) VALUES 
('Qual foi o primeiro elemento químico criado artificialmente?', 4),
('Quem foi o primeiro cientista a receber dois Prêmios Nobel em diferentes áreas?', 4),
('Qual é o teorema que estabelece que é impossível resolver algebricamente equações gerais de grau maior que 4?', 4),
('Qual é o número de Avogadro?', 4),
('Qual é o nome do primeiro computador eletrônico digital de grande escala?', 4);

-- Respostas Fase 4
INSERT INTO answers (question_id, text, is_correct) VALUES
(31, 'Tecnécio', 1),
(31, 'Urânio', 0),
(31, 'Plutônio', 0),
(31, 'Amerício', 0);

INSERT INTO answers (question_id, text, is_correct) VALUES
(32, 'Marie Curie', 1),
(32, 'Linus Pauling', 0),
(32, 'John Bardeen', 0),
(32, 'Frederick Sanger', 0);

INSERT INTO answers (question_id, text, is_correct) VALUES
(33, 'Teorema de Abel-Ruffini', 1),
(33, 'Teorema de Pitágoras', 0),
(33, 'Teorema de Fermat', 0),
(33, 'Teorema de Euler', 0);

INSERT INTO answers (question_id, text, is_correct) VALUES
(34, '6,022 × 10²³', 1),
(34, '6,023 × 10²³', 0),
(34, '6,021 × 10²³', 0),
(34, '6,024 × 10²³', 0);

INSERT INTO answers (question_id, text, is_correct) VALUES
(35, 'ENIAC', 1),
(35, 'UNIVAC', 0),
(35, 'EDVAC', 0),
(35, 'COLOSSUS', 0); 

INSERT INTO questions (text, phase) VALUES 
('Qual é o princípio físico que relaciona posição e momento com limite de precisão simultânea?', 4),
('Qual foi o primeiro satélite artificial da Terra?', 4),
('Quem formulou a teoria da evolução por seleção natural?', 4),
('Qual é o nome da partícula mediadora da força eletromagnética?', 4),
('Qual matemático está associado ao Último Teorema de Fermat?', 4);

INSERT INTO answers (question_id, text, is_correct) VALUES
(36, 'Princípio de Incerteza de Heisenberg', 1),
(36, 'Princípio de Arquimedes', 0),
(36, 'Lei de Boyle', 0),
(36, 'Teorema de Bayes', 0);

INSERT INTO answers (question_id, text, is_correct) VALUES
(37, 'Sputnik 1', 1),
(37, 'Apollo 11', 0),
(37, 'Explorer 1', 0),
(37, 'Vostok 1', 0);

INSERT INTO answers (question_id, text, is_correct) VALUES
(38, 'Charles Darwin', 1),
(38, 'Gregor Mendel', 0),
(38, 'Louis Pasteur', 0),
(38, 'Alfred Wallace', 0);

INSERT INTO answers (question_id, text, is_correct) VALUES
(39, 'Fóton', 1),
(39, 'Glúon', 0),
(39, 'Bóson de Higgs', 0),
(39, 'Nêutron', 0);

INSERT INTO answers (question_id, text, is_correct) VALUES
(40, 'Andrew Wiles', 1),
(40, 'Pierre de Fermat', 0),
(40, 'Leonhard Euler', 0),
(40, 'Carl Gauss', 0);
