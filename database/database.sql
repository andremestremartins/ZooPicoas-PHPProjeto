CREATE DATABASE IF NOT EXISTS zoo_picoas_db
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE zoo_picoas_db;

CREATE TABLE IF NOT EXISTS utilizadores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    palavra_passe VARCHAR(255) NOT NULL,
    funcao ENUM('utilizador','admin') DEFAULT 'utilizador',
    telefone VARCHAR(30),
    biografia TEXT,
    avatar VARCHAR(255),
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    atualizado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS especies (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL UNIQUE,
    descricao TEXT,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS habitats (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL UNIQUE,
    descricao TEXT,
    localizacao VARCHAR(150),
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS animais (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    especie_id INT NOT NULL,
    habitat_id INT NOT NULL,
    descricao TEXT,
    imagem VARCHAR(255),
    estado_conservacao VARCHAR(100),
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    atualizado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT fk_animais_especies
        FOREIGN KEY (especie_id)
        REFERENCES especies(id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,

    CONSTRAINT fk_animais_habitats
        FOREIGN KEY (habitat_id)
        REFERENCES habitats(id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
);

CREATE TABLE IF NOT EXISTS favoritos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    utilizador_id INT NOT NULL,
    animal_id INT NOT NULL,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    UNIQUE KEY favorito_unico (utilizador_id, animal_id),

    CONSTRAINT fk_favoritos_utilizadores
        FOREIGN KEY (utilizador_id) REFERENCES utilizadores(id)
        ON UPDATE CASCADE ON DELETE CASCADE,

    CONSTRAINT fk_favoritos_animais
        FOREIGN KEY (animal_id) REFERENCES animais(id)
        ON UPDATE CASCADE ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS utilizador_animal_principal (
    utilizador_id INT PRIMARY KEY,
    animal_id INT NOT NULL,

    CONSTRAINT fk_animal_principal_utilizador
        FOREIGN KEY (utilizador_id) REFERENCES utilizadores(id)
        ON UPDATE CASCADE ON DELETE CASCADE,

    CONSTRAINT fk_animal_principal_animal
        FOREIGN KEY (animal_id) REFERENCES animais(id)
        ON UPDATE CASCADE ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS tipos_bilhete (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL UNIQUE,
    preco DECIMAL(8,2) NOT NULL,
    ativo BOOLEAN DEFAULT TRUE,
    CHECK (preco >= 0)
);

CREATE TABLE IF NOT EXISTS bilhetes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    utilizador_id INT NOT NULL,
    tipo_bilhete_id INT NOT NULL,
    pin VARCHAR(10) NOT NULL UNIQUE,
    quantidade INT NOT NULL,
    preco_total DECIMAL(10,2) NOT NULL,
    data_visita DATE NOT NULL,
    estado ENUM('pendente','usado','cancelado') DEFAULT 'pendente',

    CONSTRAINT fk_bilhetes_utilizadores
        FOREIGN KEY (utilizador_id) REFERENCES utilizadores(id)
        ON UPDATE CASCADE ON DELETE RESTRICT,

    CONSTRAINT fk_bilhetes_tipos
        FOREIGN KEY (tipo_bilhete_id) REFERENCES tipos_bilhete(id)
        ON UPDATE CASCADE ON DELETE RESTRICT,

    CHECK (quantidade > 0),
    CHECK (preco_total >= 0)
);

CREATE TABLE IF NOT EXISTS validacoes_bilhete (
    id INT AUTO_INCREMENT PRIMARY KEY,
    bilhete_id INT NOT NULL,
    funcionario_id INT NOT NULL,
    resultado ENUM('valido','invalido') NOT NULL,
    data_validacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_validacoes_bilhete
        FOREIGN KEY (bilhete_id) REFERENCES bilhetes(id)
        ON UPDATE CASCADE ON DELETE RESTRICT,

    CONSTRAINT fk_validacoes_funcionario
        FOREIGN KEY (funcionario_id) REFERENCES utilizadores(id)
        ON UPDATE CASCADE ON DELETE RESTRICT
);

CREATE TABLE IF NOT EXISTS mensagens_chat (
    id INT AUTO_INCREMENT PRIMARY KEY,
    utilizador_id INT NULL,
    emissor ENUM('utilizador', 'bot') NOT NULL,
    mensagem TEXT NOT NULL,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_mensagens_chat_utilizadores
        FOREIGN KEY (utilizador_id) REFERENCES utilizadores(id)
        ON UPDATE CASCADE ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS newsletter (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(150) NOT NULL UNIQUE,
    ativo BOOLEAN DEFAULT TRUE,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
