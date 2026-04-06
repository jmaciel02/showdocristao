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

-- Perguntas Fase 2 (R$ 10.000 - R$ 50.000)
INSERT INTO questions (text, phase) VALUES 
('Quem pintou a Mona Lisa?', 2),
('Qual é o menor país do mundo?', 2),
('Qual é o metal mais precioso do mundo?', 2),
('Quem escreveu "Dom Quixote"?', 2),
('Qual é o rio mais extenso do mundo?', 2);

-- Respostas Fase 2
INSERT INTO answers (question_id, text, is_correct) VALUES
(6, 'Leonardo da Vinci', 1),
(6, 'Michelangelo', 0),
(6, 'Rafael', 0),
(6, 'Donatello', 0);

INSERT INTO answers (question_id, text, is_correct) VALUES
(7, 'Vaticano', 1),
(7, 'Mônaco', 0),
(7, 'Nauru', 0),
(7, 'Tuvalu', 0);

INSERT INTO answers (question_id, text, is_correct) VALUES
(8, 'Ródio', 1),
(8, 'Ouro', 0),
(8, 'Platina', 0),
(8, 'Paládio', 0);

INSERT INTO answers (question_id, text, is_correct) VALUES
(9, 'Miguel de Cervantes', 1),
(9, 'William Shakespeare', 0),
(9, 'Jorge Luis Borges', 0),
(9, 'Gabriel García Márquez', 0);

INSERT INTO answers (question_id, text, is_correct) VALUES
(10, 'Rio Nilo', 1),
(10, 'Rio Amazonas', 0),
(10, 'Rio Yangtzé', 0),
(10, 'Rio Mississipi', 0);

-- Perguntas Fase 3 (R$ 100.000 - R$ 500.000)
INSERT INTO questions (text, phase) VALUES 
('Qual é o elemento químico mais abundante no universo?', 3),
('Quem foi o primeiro ser humano a viajar para o espaço?', 3),
('Em que ano foi fundada a Organização das Nações Unidas (ONU)?', 3),
('Qual é a velocidade da luz no vácuo?', 3),
('Quem desenvolveu a teoria da relatividade?', 3);

-- Respostas Fase 3
INSERT INTO answers (question_id, text, is_correct) VALUES
(11, 'Hidrogênio', 1),
(11, 'Hélio', 0),
(11, 'Carbono', 0),
(11, 'Oxigênio', 0);

INSERT INTO answers (question_id, text, is_correct) VALUES
(12, 'Yuri Gagarin', 1),
(12, 'Neil Armstrong', 0),
(12, 'Alan Shepard', 0),
(12, 'John Glenn', 0);

INSERT INTO answers (question_id, text, is_correct) VALUES
(13, '1945', 1),
(13, '1944', 0),
(13, '1946', 0),
(13, '1947', 0);

INSERT INTO answers (question_id, text, is_correct) VALUES
(14, '299.792.458 m/s', 1),
(14, '300.000.000 m/s', 0),
(14, '299.000.000 m/s', 0),
(14, '301.000.000 m/s', 0);

INSERT INTO answers (question_id, text, is_correct) VALUES
(15, 'Albert Einstein', 1),
(15, 'Isaac Newton', 0),
(15, 'Stephen Hawking', 0),
(15, 'Niels Bohr', 0);

-- Perguntas Fase 4 (R$ 1.000.000)
INSERT INTO questions (text, phase) VALUES 
('Qual foi o primeiro elemento químico criado artificialmente?', 4),
('Quem foi o primeiro cientista a receber dois Prêmios Nobel em diferentes áreas?', 4),
('Qual é o teorema que estabelece que é impossível resolver algebricamente equações gerais de grau maior que 4?', 4),
('Qual é o número de Avogadro?', 4),
('Qual é o nome do primeiro computador eletrônico digital de grande escala?', 4);

-- Respostas Fase 4
INSERT INTO answers (question_id, text, is_correct) VALUES
(16, 'Tecnécio', 1),
(16, 'Urânio', 0),
(16, 'Plutônio', 0),
(16, 'Amerício', 0);

INSERT INTO answers (question_id, text, is_correct) VALUES
(17, 'Marie Curie', 1),
(17, 'Linus Pauling', 0),
(17, 'John Bardeen', 0),
(17, 'Frederick Sanger', 0);

INSERT INTO answers (question_id, text, is_correct) VALUES
(18, 'Teorema de Abel-Ruffini', 1),
(18, 'Teorema de Pitágoras', 0),
(18, 'Teorema de Fermat', 0),
(18, 'Teorema de Euler', 0);

INSERT INTO answers (question_id, text, is_correct) VALUES
(19, '6,022 × 10²³', 1),
(19, '6,023 × 10²³', 0),
(19, '6,021 × 10²³', 0),
(19, '6,024 × 10²³', 0);

INSERT INTO answers (question_id, text, is_correct) VALUES
(20, 'ENIAC', 1),
(20, 'UNIVAC', 0),
(20, 'EDVAC', 0),
(20, 'COLOSSUS', 0); 
