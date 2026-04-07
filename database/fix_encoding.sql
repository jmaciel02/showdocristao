-- Corrigir encoding das perguntas e respostas
SET NAMES utf8mb4;
SET CHARACTER SET utf8mb4;

-- Atualizar perguntas com caracteres especiais corrigidos
UPDATE questions SET text = 'Qual é o nome dado ao estado da água em forma de gelo?' WHERE id = 1;
UPDATE questions SET text = 'Em qual continente está localizado o Brasil?' WHERE id = 2;
UPDATE questions SET text = 'Qual é a capital do Brasil?' WHERE id = 3;
UPDATE questions SET text = 'Quantos dias tem um ano bissexto?' WHERE id = 4;
UPDATE questions SET text = 'Qual é o maior planeta do Sistema Solar?' WHERE id = 5;
UPDATE questions SET text = 'Qual é o maior oceano do mundo?' WHERE id = 6;
UPDATE questions SET text = 'Quantos dias tem uma semana?' WHERE id = 7;
UPDATE questions SET text = 'Qual é a cor do céu em um dia sem nuvens?' WHERE id = 8;
UPDATE questions SET text = 'Qual animal mia?' WHERE id = 9;
UPDATE questions SET text = 'Quanto é 2 + 2?' WHERE id = 10;

-- Fase 2
UPDATE questions SET text = 'Quem pintou a Mona Lisa?' WHERE id = 11;
UPDATE questions SET text = 'Qual é o menor país do mundo?' WHERE id = 12;
UPDATE questions SET text = 'Qual é o metal mais precioso do mundo?' WHERE id = 13;
UPDATE questions SET text = 'Quem escreveu "Dom Quixote"?' WHERE id = 14;
UPDATE questions SET text = 'Qual é o rio mais extenso do mundo?' WHERE id = 15;

-- Atualizar respostas com caracteres especiais corrigidos
UPDATE answers SET text = 'Sólido' WHERE question_id = 1 AND is_correct = 1;
UPDATE answers SET text = 'Líquido' WHERE question_id = 1 AND text = 'Lquido';
UPDATE answers SET text = 'Gasoso' WHERE question_id = 1 AND text = 'Gasoso';
UPDATE answers SET text = 'Plasma' WHERE question_id = 1 AND text = 'Plasma';

UPDATE answers SET text = 'América do Sul' WHERE question_id = 2 AND is_correct = 1;
UPDATE answers SET text = 'América do Norte' WHERE question_id = 2 AND text = 'Amrica do Norte';
UPDATE answers SET text = 'Europa' WHERE question_id = 2 AND text = 'Europa';
UPDATE answers SET text = 'África' WHERE question_id = 2 AND text = 'frica';

UPDATE answers SET text = 'Brasília' WHERE question_id = 3 AND is_correct = 1;
UPDATE answers SET text = 'Rio de Janeiro' WHERE question_id = 3 AND text = 'Rio de Janeiro';
UPDATE answers SET text = 'São Paulo' WHERE question_id = 3 AND text = 'So Paulo';
UPDATE answers SET text = 'Salvador' WHERE question_id = 3 AND text = 'Salvador';
