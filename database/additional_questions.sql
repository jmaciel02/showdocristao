-- Perguntas Adicionais Fase 1 (R$ 1.000 - R$ 5.000)
INSERT INTO questions (text, phase) VALUES 
('Qual é a capital da França?', 1),
('Quantas patas tem um cachorro?', 1),
('Qual é a cor da bandeira do Brasil?', 1),
('Em que mês comemoramos o Natal?', 1),
('Qual é o animal terrestre mais rápido do mundo?', 1),
('Quantos minutos tem uma hora?', 1),
('Qual fruta é conhecida como a fruta do amor?', 1),
('Qual é o maior mamífero do mundo?', 1),
('Quantos lados tem um triângulo?', 1),
('Qual metal é líquido à temperatura ambiente?', 1);

-- ID 11
INSERT INTO answers (question_id, text, is_correct) VALUES
(LAST_INSERT_ID() - 9, 'Paris', 1),
(LAST_INSERT_ID() - 9, 'Londres', 0),
(LAST_INSERT_ID() - 9, 'Berlim', 0),
(LAST_INSERT_ID() - 9, 'Roma', 0);

-- ID 12
INSERT INTO answers (question_id, text, is_correct) VALUES
(LAST_INSERT_ID() - 8, '4', 1),
(LAST_INSERT_ID() - 8, '2', 0),
(LAST_INSERT_ID() - 8, '6', 0),
(LAST_INSERT_ID() - 8, '8', 0);

-- ID 13
INSERT INTO answers (question_id, text, is_correct) VALUES
(LAST_INSERT_ID() - 7, 'Verde, Amarelo, Azul e Branco', 1),
(LAST_INSERT_ID() - 7, 'Verde e Amarelo', 0),
(LAST_INSERT_ID() - 7, 'Azul e Branco', 0),
(LAST_INSERT_ID() - 7, 'Vermelho e Branco', 0);

-- ID 14
INSERT INTO answers (question_id, text, is_correct) VALUES
(LAST_INSERT_ID() - 6, 'Dezembro', 1),
(LAST_INSERT_ID() - 6, 'Janeiro', 0),
(LAST_INSERT_ID() - 6, 'Novembro', 0),
(LAST_INSERT_ID() - 6, 'Outubro', 0);

-- ID 15
INSERT INTO answers (question_id, text, is_correct) VALUES
(LAST_INSERT_ID() - 5, 'Guepardo', 1),
(LAST_INSERT_ID() - 5, 'Leão', 0),
(LAST_INSERT_ID() - 5, 'Cavalo', 0),
(LAST_INSERT_ID() - 5, 'Tigre', 0);

-- ID 16
INSERT INTO answers (question_id, text, is_correct) VALUES
(LAST_INSERT_ID() - 4, '60', 1),
(LAST_INSERT_ID() - 4, '100', 0),
(LAST_INSERT_ID() - 4, '50', 0),
(LAST_INSERT_ID() - 4, '30', 0);

-- ID 17
INSERT INTO answers (question_id, text, is_correct) VALUES
(LAST_INSERT_ID() - 3, 'Morango', 1),
(LAST_INSERT_ID() - 3, 'Maçã', 0),
(LAST_INSERT_ID() - 3, 'Banana', 0),
(LAST_INSERT_ID() - 3, 'Uva', 0);

-- ID 18
INSERT INTO answers (question_id, text, is_correct) VALUES
(LAST_INSERT_ID() - 2, 'Baleia Azul', 1),
(LAST_INSERT_ID() - 2, 'Elefante', 0),
(LAST_INSERT_ID() - 2, 'Girafa', 0),
(LAST_INSERT_ID() - 2, 'Hipopótamo', 0);

-- ID 19
INSERT INTO answers (question_id, text, is_correct) VALUES
(LAST_INSERT_ID() - 1, '3', 1),
(LAST_INSERT_ID() - 1, '4', 0),
(LAST_INSERT_ID() - 1, '5', 0),
(LAST_INSERT_ID() - 1, '6', 0);

-- ID 20
INSERT INTO answers (question_id, text, is_correct) VALUES
(LAST_INSERT_ID(), 'Mercúrio', 1),
(LAST_INSERT_ID(), 'Ferro', 0),
(LAST_INSERT_ID(), 'Cobre', 0),
(LAST_INSERT_ID(), 'Alumínio', 0);

-- Perguntas Adicionais Fase 2 (R$ 10.000 - R$ 50.000)
INSERT INTO questions (text, phase) VALUES 
('Qual é a fórmula química da água?', 2),
('Quem descobriu o Brasil?', 2),
('Qual é a língua mais falada no mundo?', 2),
('Em que ano o homem pisou na Lua pela primeira vez?', 2),
('Qual é a montanha mais alta do mundo?', 2),
('Quantos estados tem o Brasil?', 2),
('Qual é a moeda oficial do Japão?', 2),
('Quem pintou o teto da Capela Sistina?', 2),
('Qual é o continente mais populoso?', 2),
('Qual é o instrumento musical de Beethoven?', 2);

-- Respostas Fase 2
INSERT INTO answers (question_id, text, is_correct) VALUES
(LAST_INSERT_ID() - 9, 'H2O', 1),
(LAST_INSERT_ID() - 9, 'CO2', 0),
(LAST_INSERT_ID() - 9, 'O2', 0),
(LAST_INSERT_ID() - 9, 'H2SO4', 0);

INSERT INTO answers (question_id, text, is_correct) VALUES
(LAST_INSERT_ID() - 8, 'Pedro Álvares Cabral', 1),
(LAST_INSERT_ID() - 8, 'Cristóvão Colombo', 0),
(LAST_INSERT_ID() - 8, 'Vasco da Gama', 0),
(LAST_INSERT_ID() - 8, 'Fernando de Magalhães', 0);

INSERT INTO answers (question_id, text, is_correct) VALUES
(LAST_INSERT_ID() - 7, 'Mandarim', 1),
(LAST_INSERT_ID() - 7, 'Inglês', 0),
(LAST_INSERT_ID() - 7, 'Espanhol', 0),
(LAST_INSERT_ID() - 7, 'Hindi', 0);

INSERT INTO answers (question_id, text, is_correct) VALUES
(LAST_INSERT_ID() - 6, '1969', 1),
(LAST_INSERT_ID() - 6, '1968', 0),
(LAST_INSERT_ID() - 6, '1970', 0),
(LAST_INSERT_ID() - 6, '1971', 0);

INSERT INTO answers (question_id, text, is_correct) VALUES
(LAST_INSERT_ID() - 5, 'Monte Everest', 1),
(LAST_INSERT_ID() - 5, 'K2', 0),
(LAST_INSERT_ID() - 5, 'Kangchenjunga', 0),
(LAST_INSERT_ID() - 5, 'Lhotse', 0);

INSERT INTO answers (question_id, text, is_correct) VALUES
(LAST_INSERT_ID() - 4, '27', 1),
(LAST_INSERT_ID() - 4, '26', 0),
(LAST_INSERT_ID() - 4, '28', 0),
(LAST_INSERT_ID() - 4, '25', 0);

INSERT INTO answers (question_id, text, is_correct) VALUES
(LAST_INSERT_ID() - 3, 'Iene', 1),
(LAST_INSERT_ID() - 3, 'Yuan', 0),
(LAST_INSERT_ID() - 3, 'Won', 0),
(LAST_INSERT_ID() - 3, 'Rupia', 0);

INSERT INTO answers (question_id, text, is_correct) VALUES
(LAST_INSERT_ID() - 2, 'Michelangelo', 1),
(LAST_INSERT_ID() - 2, 'Leonardo da Vinci', 0),
(LAST_INSERT_ID() - 2, 'Rafael', 0),
(LAST_INSERT_ID() - 2, 'Donatello', 0);

INSERT INTO answers (question_id, text, is_correct) VALUES
(LAST_INSERT_ID() - 1, 'Ásia', 1),
(LAST_INSERT_ID() - 1, 'África', 0),
(LAST_INSERT_ID() - 1, 'Europa', 0),
(LAST_INSERT_ID() - 1, 'América', 0);

INSERT INTO answers (question_id, text, is_correct) VALUES
(LAST_INSERT_ID(), 'Piano', 1),
(LAST_INSERT_ID(), 'Violino', 0),
(LAST_INSERT_ID(), 'Flauta', 0),
(LAST_INSERT_ID(), 'Guitarra', 0);

-- Perguntas Adicionais Fase 3 (R$ 100.000 - R$ 500.000)
INSERT INTO questions (text, phase) VALUES 
('Qual cientista desenvolveu a teoria da relatividade?', 3),
('Quantos ossos tem o corpo humano adulto?', 3),
('Qual é a velocidade da luz no vácuo?', 3),
('Quem foi o primeiro presidente do Brasil?', 3),
('Qual é o elemento químico mais abundante no universo?', 3),
('Em que ano caiu o Muro de Berlim?', 3),
('Qual é a capital da Austrália?', 3),
('Quem escreveu "A Divina Comédia"?', 3),
('Qual é o menor osso do corpo humano?', 3),
('Quantos cromossomos tem uma célula humana normal?', 3);

-- Respostas Fase 3
INSERT INTO answers (question_id, text, is_correct) VALUES
(LAST_INSERT_ID() - 9, 'Albert Einstein', 1),
(LAST_INSERT_ID() - 9, 'Isaac Newton', 0),
(LAST_INSERT_ID() - 9, 'Galileu Galilei', 0),
(LAST_INSERT_ID() - 9, 'Stephen Hawking', 0);

INSERT INTO answers (question_id, text, is_correct) VALUES
(LAST_INSERT_ID() - 8, '206', 1),
(LAST_INSERT_ID() - 8, '200', 0),
(LAST_INSERT_ID() - 8, '210', 0),
(LAST_INSERT_ID() - 8, '195', 0);

INSERT INTO answers (question_id, text, is_correct) VALUES
(LAST_INSERT_ID() - 7, '299.792.458 m/s', 1),
(LAST_INSERT_ID() - 7, '300.000.000 m/s', 0),
(LAST_INSERT_ID() - 7, '250.000.000 m/s', 0),
(LAST_INSERT_ID() - 7, '350.000.000 m/s', 0);

INSERT INTO answers (question_id, text, is_correct) VALUES
(LAST_INSERT_ID() - 6, 'Deodoro da Fonseca', 1),
(LAST_INSERT_ID() - 6, 'Floriano Peixoto', 0),
(LAST_INSERT_ID() - 6, 'Getúlio Vargas', 0),
(LAST_INSERT_ID() - 6, 'Dom Pedro II', 0);

INSERT INTO answers (question_id, text, is_correct) VALUES
(LAST_INSERT_ID() - 5, 'Hidrogênio', 1),
(LAST_INSERT_ID() - 5, 'Hélio', 0),
(LAST_INSERT_ID() - 5, 'Oxigênio', 0),
(LAST_INSERT_ID() - 5, 'Carbono', 0);

INSERT INTO answers (question_id, text, is_correct) VALUES
(LAST_INSERT_ID() - 4, '1989', 1),
(LAST_INSERT_ID() - 4, '1990', 0),
(LAST_INSERT_ID() - 4, '1988', 0),
(LAST_INSERT_ID() - 4, '1991', 0);

INSERT INTO answers (question_id, text, is_correct) VALUES
(LAST_INSERT_ID() - 3, 'Camberra', 1),
(LAST_INSERT_ID() - 3, 'Sydney', 0),
(LAST_INSERT_ID() - 3, 'Melbourne', 0),
(LAST_INSERT_ID() - 3, 'Brisbane', 0);

INSERT INTO answers (question_id, text, is_correct) VALUES
(LAST_INSERT_ID() - 2, 'Dante Alighieri', 1),
(LAST_INSERT_ID() - 2, 'William Shakespeare', 0),
(LAST_INSERT_ID() - 2, 'Homero', 0),
(LAST_INSERT_ID() - 2, 'Virgílio', 0);

INSERT INTO answers (question_id, text, is_correct) VALUES
(LAST_INSERT_ID() - 1, 'Estribo', 1),
(LAST_INSERT_ID() - 1, 'Fêmur', 0),
(LAST_INSERT_ID() - 1, 'Patela', 0),
(LAST_INSERT_ID() - 1, 'Úmero', 0);

INSERT INTO answers (question_id, text, is_correct) VALUES
(LAST_INSERT_ID(), '46', 1),
(LAST_INSERT_ID(), '48', 0),
(LAST_INSERT_ID(), '44', 0),
(LAST_INSERT_ID(), '50', 0);

-- Perguntas Adicionais Fase 4 (R$ 1.000.000)
INSERT INTO questions (text, phase) VALUES 
('Qual é a constante de Planck aproximadamente?', 4),
('Quem foi o primeiro ser humano no espaço?', 4),
('Qual é o nome da galáxia mais próxima da Via Láctea?', 4),
('Em que ano foi assinada a Lei Áurea no Brasil?', 4),
('Qual partícula subatômica foi descoberta por J.J. Thomson?', 4);

-- Respostas Fase 4
INSERT INTO answers (question_id, text, is_correct) VALUES
(LAST_INSERT_ID() - 4, '6.626 × 10⁻³⁴ J·s', 1),
(LAST_INSERT_ID() - 4, '6.626 × 10⁻³³ J·s', 0),
(LAST_INSERT_ID() - 4, '3.14 × 10⁻³⁴ J·s', 0),
(LAST_INSERT_ID() - 4, '9.81 × 10⁻³⁴ J·s', 0);

INSERT INTO answers (question_id, text, is_correct) VALUES
(LAST_INSERT_ID() - 3, 'Yuri Gagarin', 1),
(LAST_INSERT_ID() - 3, 'Neil Armstrong', 0),
(LAST_INSERT_ID() - 3, 'Alan Shepard', 0),
(LAST_INSERT_ID() - 3, 'John Glenn', 0);

INSERT INTO answers (question_id, text, is_correct) VALUES
(LAST_INSERT_ID() - 2, 'Andrômeda', 1),
(LAST_INSERT_ID() - 2, 'Triângulo', 0),
(LAST_INSERT_ID() - 2, 'Nuvem de Magalhães', 0),
(LAST_INSERT_ID() - 2, 'Sombrero', 0);

INSERT INTO answers (question_id, text, is_correct) VALUES
(LAST_INSERT_ID() - 1, '1888', 1),
(LAST_INSERT_ID() - 1, '1889', 0),
(LAST_INSERT_ID() - 1, '1887', 0),
(LAST_INSERT_ID() - 1, '1890', 0);

INSERT INTO answers (question_id, text, is_correct) VALUES
(LAST_INSERT_ID(), 'Elétron', 1),
(LAST_INSERT_ID(), 'Próton', 0),
(LAST_INSERT_ID(), 'Nêutron', 0),
(LAST_INSERT_ID(), 'Pósitron', 0);
