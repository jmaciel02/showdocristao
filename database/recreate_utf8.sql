-- Recrear banco com encoding UTF-8 correto
DROP DATABASE IF EXISTS show_do_milhao;
CREATE DATABASE show_do_milhao CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE show_do_milhao;

-- Importar schema
source /docker-entrypoint-initdb.d/schema.sql;

-- Importar perguntas corrigidas
INSERT INTO questions (text, phase) VALUES 
('Qual é o nome dado ao estado da água em forma de gelo?', 1),
('Em qual continente está localizado o Brasil?', 1),
('Qual é a capital do Brasil?', 1),
('Quantos dias tem um ano bissexto?', 1),
('Qual é o maior planeta do Sistema Solar?', 1),
('Qual é o maior oceano do mundo?', 1),
('Quantos dias tem uma semana?', 1),
('Qual é a cor do céu em um dia sem nuvens?', 1),
('Qual animal mia?', 1),
('Quanto é 2 + 2?', 1);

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
