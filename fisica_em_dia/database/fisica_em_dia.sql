USE fisica_em_dia;

-- Passo 2: Remover a tabela antiga (se existir)
DROP TABLE IF EXISTS progresso;
DROP TABLE IF EXISTS videos;
DROP TABLE IF EXISTS materiais;
DROP TABLE IF EXISTS usuario;

-- Passo 3: Criar tabela usuario com estrutura CORRETA
CREATE TABLE usuario (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    tipo ENUM('aluno', 'professor') DEFAULT 'aluno',
    data_cadastro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_tipo (tipo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Passo 4: Inserir usuários de teste
-- Senha para ambos: 12345678
INSERT INTO usuario (nome, email, senha, tipo) VALUES 
('Aluno Teste', 'aluno@teste.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'aluno'),
('Professor Teste', 'professor@teste.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'professor');

-- Passo 5: Tabelas adicionais (opcional)
CREATE TABLE IF NOT EXISTS materiais (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(200) NOT NULL,
    descricao TEXT,
    tipo ENUM('apostila', 'resumo', 'guia') NOT NULL,
    materia ENUM('mecanica', 'termologia', 'optica', 'ondulatoria', 'eletromagnetico', 'fisica_moderna') NOT NULL,
    arquivo_url VARCHAR(255),
    num_paginas INT,
    visualizacoes INT DEFAULT 0,
    data_upload TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_materia (materia),
    INDEX idx_tipo (tipo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS videos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(200) NOT NULL,
    descricao TEXT,
    categoria ENUM('mecanica', 'termologia', 'optica', 'ondulatoria', 'eletromagnetico', 'fisica_moderna') NOT NULL,
    url_video VARCHAR(255),
    duracao VARCHAR(10),
    visualizacoes INT DEFAULT 0,
    data_upload TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_categoria (categoria)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS progresso (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    materia ENUM('mecanica', 'termologia', 'optica', 'ondulatoria', 'eletromagnetico', 'fisica_moderna') NOT NULL,
    percentual_conclusao DECIMAL(5,2) DEFAULT 0.00,
    ultima_atualizacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuario(id) ON DELETE CASCADE,
    INDEX idx_usuario (usuario_id),
    INDEX idx_materia (materia)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Verificar se tudo foi criado corretamente
SELECT 'Tabelas criadas com sucesso!' AS status;
SHOW TABLES;
DESCRIBE usuario;
SELECT * FROM usuario;

-- Adicionar ao arquivo fisica_em_dia.sql

-- Tabela de materiais escritos
CREATE TABLE IF NOT EXISTS materiais (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(200) NOT NULL,
    descricao TEXT,
    tipo ENUM('apostila', 'resumo', 'guia') NOT NULL,
    materia ENUM('mecanica', 'termologia', 'optica', 'ondulatoria', 'eletromagnetico', 'fisica_moderna') NOT NULL,
    arquivo_url VARCHAR(255),
    num_paginas INT,
    visualizacoes INT DEFAULT 0,
    professor_id INT NOT NULL,
    data_upload TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (professor_id) REFERENCES usuario(id) ON DELETE CASCADE,
    INDEX idx_materia (materia),
    INDEX idx_tipo (tipo),
    INDEX idx_professor (professor_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabela de vídeos
CREATE TABLE IF NOT EXISTS videos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(200) NOT NULL,
    descricao TEXT,
    categoria ENUM('mecanica', 'termologia', 'optica', 'ondulatoria', 'eletromagnetico', 'fisica_moderna') NOT NULL,
    url_video VARCHAR(255) NOT NULL,
    duracao VARCHAR(10),
    visualizacoes INT DEFAULT 0,
    professor_id INT NOT NULL,
    data_upload TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (professor_id) REFERENCES usuario(id) ON DELETE CASCADE,
    INDEX idx_categoria (categoria),
    INDEX idx_professor (professor_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Inserir alguns dados de exemplo
INSERT INTO materiais (titulo, descricao, tipo, materia, arquivo_url, num_paginas, professor_id) VALUES 
('Apostila Completa - Cinemática', 'Material completo sobre cinemática, incluindo MRU, MRUV, lançamento horizontal e oblíquo.', 'apostila', 'mecanica', '#', 30, 2),
('Resumo - Leis de Newton', 'Resumo objetivo das três leis de Newton com aplicações práticas.', 'resumo', 'mecanica', '#', 12, 2);

INSERT INTO videos (titulo, descricao, categoria, url_video, duracao, professor_id) VALUES 
('Cinemática - Movimento Uniforme', 'Entenda os conceitos fundamentais de MRU com exemplos práticos.', 'mecanica', '#', '25:30', 2),
('Leis de Newton - Parte 1', 'Primeira e segunda lei de Newton explicadas de forma didática.', 'mecanica', '#', '18:45', 2);