-- Inicialização automática do banco de dados - Show do Cristão
SET NAMES utf8mb4;

-- Tabela de usuários
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabela de perguntas
CREATE TABLE IF NOT EXISTS questions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    text TEXT NOT NULL,
    phase TINYINT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabela de respostas
CREATE TABLE IF NOT EXISTS answers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    question_id INT NOT NULL,
    text TEXT NOT NULL,
    is_correct BOOLEAN NOT NULL DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (question_id) REFERENCES questions(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabela de jogos
CREATE TABLE IF NOT EXISTS games (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    score INT NOT NULL DEFAULT 0,
    finished BOOLEAN NOT NULL DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabela de ajudas utilizadas
CREATE TABLE IF NOT EXISTS helps_used (
    id INT AUTO_INCREMENT PRIMARY KEY,
    game_id INT NOT NULL,
    help_type ENUM('university', 'cards', 'audience', 'skip') NOT NULL,
    question_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (game_id) REFERENCES games(id) ON DELETE CASCADE,
    FOREIGN KEY (question_id) REFERENCES questions(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Usuário admin padrão (senha: admin123)
INSERT IGNORE INTO users (name, email, password, role) VALUES 
('Admin', 'admin@example.com', '$2y$10$3i9/lVd8UOFIJ6PAMFt8zOKdUE4JS7.O92juwLD9i3b9nYInFI1Mu', 'admin');

-- ============================================
-- PERGUNTAS BÍBLICAS - SHOW DO CRISTÃO
-- ============================================

-- Perguntas Fase 1 (fáceis)
INSERT IGNORE INTO questions (id, text, phase) VALUES 
(1, 'Quem foi lançado na cova dos leões por continuar a orar a Deus?', 1),
(2, 'Qual o nome do profeta que construiu uma arca para salvar os animais do dilúvio?', 1),
(3, 'Quem matou o gigante Golias com uma pedra e uma funda?', 1),
(4, 'Qual o nome do apóstolo que negou Jesus três vezes antes do galo cantar?', 1),
(5, 'Quem foi a mãe de Jesus?', 1),
(6, 'Quantos discípulos Jesus tinha?', 1),
(7, 'Qual foi o primeiro milagre de Jesus?', 1),
(8, 'Quem foi enganada pela serpente a comer o fruto proibido no Éden?', 1),
(9, 'Qual o nome do irmão de Moisés que falava com o Faraó?', 1),
(10, 'Quem foi o primeiro homem criado por Deus?', 1);

-- Perguntas Fase 2 (médias)
INSERT IGNORE INTO questions (id, text, phase) VALUES 
(11, 'Qual apóstolo foi chamado "o discípulo que Jesus amava"?', 2),
(12, 'Quem foi o primeiro rei de Israel?', 2),
(13, 'Quantos mandamentos Deus deu a Moisés no Monte Sinai?', 2),
(14, 'Qual livro da Bíblia conta a história da criação do mundo?', 2),
(15, 'Quem foi engolido por um grande peixe e vomitado três dias depois?', 2),
(16, 'Qual apóstolo traiu Jesus por 30 moedas de prata?', 2),
(17, 'Quem construiu o templo de Jerusalém?', 2),
(18, 'Qual o nome do anjo que anunciou o nascimento de Jesus a Maria?', 2),
(19, 'Quantos livros tem o Novo Testamento?', 2),
(20, 'Quem foi o pai de João Batista?', 2);

-- Perguntas Fase 3 (difíceis)
INSERT IGNORE INTO questions (id, text, phase) VALUES 
(21, 'Quem escreveu a maioria dos Salmos?', 3),
(22, 'Qual foi o nome da esposa de Abraão?', 3),
(23, 'Quantos dias Jesus passou no deserto sendo tentado por Satanás?', 3),
(24, 'Quem foi o sucessor de Moisés que conduziu Israel à Terra Prometida?', 3),
(25, 'Qual apóstolo escreveu o Livro de Apocalipse?', 3),
(26, 'Qual era o nome do monte onde Jesus foi crucificado?', 3),
(27, 'Quem foi o primeiro mártir cristão mencionado no Novo Testamento?', 3),
(28, 'Quantos livros Paulo escreveu no Novo Testamento?', 3),
(29, 'Qual era o nome da irmã de Moisés?', 3),
(30, 'Quem foi o profeta que desafiou os profetas de Baal no Monte Carmelo?', 3);

-- Perguntas Fase 4 (muito difíceis)
INSERT IGNORE INTO questions (id, text, phase) VALUES 
(31, 'Qual era o nome do pai de Zaqueu, o publicano que Jesus visitou?', 4),
(32, 'Quantos anos o povo de Israel andou no deserto antes de entrar na Terra Prometida?', 4),
(33, 'Quem escreveu a Epístola de Judas, irmão de qual apóstolo?', 4),
(34, 'Qual era o nome da esposa de Esaú?', 4),
(35, 'Quem foi o juiz de Israel que fez um voto imprudente envolvendo sua filha?', 4),
(36, 'Qual era o nome da mãe de João, o apóstolo?', 4),
(37, 'Qual era o nome do servo do sumo sacerdote cuja orelha Pedro cortou?', 4),
(38, 'Quantos anos José tinha quando foi vendido como escravo pelos irmãos?', 4),
(39, 'Quem foi o rei de Judá que encontrou o Livro da Lei durante reformas no templo?', 4),
(40, 'Qual era o nome do rico que Jesus disse que um camelo passaria mais facilmente pelo fundo de uma agulha?', 4);

-- Respostas Fase 1
INSERT IGNORE INTO answers (question_id, text, is_correct) VALUES
(1, 'Daniel', 1), (1, 'José', 0), (1, 'Moisés', 0), (1, 'Jonas', 0),
(2, 'Noé', 1), (2, 'Abraão', 0), (2, 'Moisés', 0), (2, 'Isaac', 0),
(3, 'Davi', 1), (3, 'Saul', 0), (3, 'Salomão', 0), (3, 'Jonatas', 0),
(4, 'Pedro', 1), (4, 'João', 0), (4, 'Tiago', 0), (4, 'André', 0),
(5, 'Maria', 1), (5, 'Marta', 0), (5, 'Madalena', 0), (5, 'Raquel', 0),
(6, '12', 1), (6, '10', 0), (6, '7', 0), (6, '15', 0),
(7, 'Transformar água em vinho', 1), (7, 'Andar sobre as águas', 0), (7, 'Multiplicar pães e peixes', 0), (7, 'Curar um cego', 0),
(8, 'Eva', 1), (8, 'Maria', 0), (8, 'Sara', 0), (8, 'Rebeca', 0),
(9, 'Arão', 1), (9, 'Josué', 0), (9, 'Calebe', 0), (9, 'Miriam', 0),
(10, 'Adão', 1), (10, 'Noé', 0), (10, 'Abel', 0), (10, 'Caim', 0);

-- Respostas Fase 2
INSERT IGNORE INTO answers (question_id, text, is_correct) VALUES
(11, 'João', 1), (11, 'Pedro', 0), (11, 'Tiago', 0), (11, 'Filipe', 0),
(12, 'Saul', 1), (12, 'Davi', 0), (12, 'Salomão', 0), (12, 'Jonatas', 0),
(13, '10', 1), (13, '7', 0), (13, '12', 0), (13, '5', 0),
(14, 'Gênesis', 1), (14, 'Êxodo', 0), (14, 'Salmos', 0), (14, 'Provérbios', 0),
(15, 'Jonas', 1), (15, 'Daniel', 0), (15, 'Elias', 0), (15, 'Jeremias', 0),
(16, 'Judas Iscariotes', 1), (16, 'Pedro', 0), (16, 'Tomé', 0), (16, 'Bartolomeu', 0),
(17, 'Salomão', 1), (17, 'Davi', 0), (17, 'Saul', 0), (17, 'Ezequias', 0),
(18, 'Gabriel', 1), (18, 'Miguel', 0), (18, 'Rafael', 0), (18, 'Uriel', 0),
(19, '27', 1), (19, '39', 0), (19, '12', 0), (19, '4', 0),
(20, 'Zacarias', 1), (20, 'José', 0), (20, 'Simão', 0), (20, 'Eliseu', 0);

-- Respostas Fase 3
INSERT IGNORE INTO answers (question_id, text, is_correct) VALUES
(21, 'Davi', 1), (21, 'Salomão', 0), (21, 'Moisés', 0), (21, 'Asafe', 0),
(22, 'Sara', 1), (22, 'Rebeca', 0), (22, 'Raquel', 0), (22, 'Lea', 0),
(23, '40', 1), (23, '30', 0), (23, '7', 0), (23, '12', 0),
(24, 'Josué', 1), (24, 'Calebe', 0), (24, 'Arão', 0), (24, 'Eleazar', 0),
(25, 'João', 1), (25, 'Paulo', 0), (25, 'Pedro', 0), (25, 'Mateus', 0),
(26, 'Gólgota ou Calvário', 1), (26, 'Sinai', 0), (26, 'Oliveiras', 0), (26, 'Zomão', 0),
(27, 'Estevão', 1), (27, 'Tiago', 0), (27, 'Filipe', 0), (27, 'Barnabé', 0),
(28, '13', 1), (28, '10', 0), (28, '7', 0), (28, '5', 0),
(29, 'Miriam', 1), (29, 'Débora', 0), (29, 'Jael', 0), (29, 'Ana', 0),
(30, 'Elias', 1), (30, 'Eliseu', 0), (30, 'Isaías', 0), (30, 'Jeremias', 0);

-- Respostas Fase 4
INSERT IGNORE INTO answers (question_id, text, is_correct) VALUES
(31, 'Jeor', 1), (31, 'Zacarias', 0), (31, 'Matias', 0), (31, 'Simeão', 0),
(32, '40 anos', 1), (32, '30 anos', 0), (32, '7 anos', 0), (32, '12 anos', 0),
(33, 'Tiago', 1), (33, 'João', 0), (33, 'Pedro', 0), (33, 'André', 0),
(34, 'Judite (ou Basemate)', 1), (34, 'Raquel', 0), (34, 'Lea', 0), (34, 'Rebeca', 0),
(35, 'Jefté', 1), (35, 'Sansão', 0), (35, 'Gideão', 0), (35, 'Débora', 0),
(36, 'Salome', 1), (36, 'Maria', 0), (36, 'Joana', 0), (36, 'Susana', 0),
(37, 'Malco', 1), (37, 'Anás', 0), (37, 'Caifás', 0), (37, 'Nicodemos', 0),
(38, '17 anos', 1), (38, '12 anos', 0), (38, '20 anos', 0), (38, '25 anos', 0),
(39, 'Josias', 1), (39, 'Ezequias', 0), (39, 'Ezequiel', 0), (39, 'Manassés', 0),
(40, 'Não foi dito o nome', 1), (40, 'Lázaro', 0), (40, 'Jairo', 0), (40, 'Zaqueu', 0);
