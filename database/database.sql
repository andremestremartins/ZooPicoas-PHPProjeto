
CREATE DATABASE IF NOT EXISTS zoo_picoas_db
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE zoo_picoas_db;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL, 
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('user','admin') DEFAULT 'user',
    phone VARCHAR(30),
    bio TEXT,
    avatar VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS species (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    description TEXT, 
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS habitats (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
    location VARCHAR(150),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS animals (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    species_id INT NOT NULL,
    habitat_id INT NOT NULL,
    description TEXT,
    image VARCHAR(255),
    conservation_status BOOLEAN(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT fk_animals_species
        FOREIGN KEY (species_id)
        REFERENCES species(id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,

    CONSTRAINT fk_animals_habitats
        FOREIGN KEY (habitat_id)
        REFERENCES habitats(id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
);
CREATE TABLE IF NOT EXISTS favorites (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    animal_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    UNIQUE KEY unique_favorite (user_id, animal_id),

    CONSTRAINT fk_favorites_users
        FOREIGN KEY (user_id) REFERENCES users(id)
        ON UPDATE CASCADE ON DELETE CASCADE,

    CONSTRAINT fk_favorites_animals
        FOREIGN KEY (animal_id) REFERENCES animals(id)
        ON UPDATE CASCADE ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS user_main_animal (
    user_id INT PRIMARY KEY,
    animal_id INT NOT NULL,

    CONSTRAINT fk_main_animal_user
        FOREIGN KEY (user_id) REFERENCES users(id)
        ON UPDATE CASCADE ON DELETE CASCADE,

    CONSTRAINT fk_main_animal_animal
        FOREIGN KEY (animal_id) REFERENCES animals(id)
        ON UPDATE CASCADE ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS ticket_types (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    price DECIMAL(8,2) NOT NULL,
    active BOOLEAN DEFAULT TRUE,
    CHECK (price >= 0)
);

CREATE TABLE IF NOT EXISTS tickets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    ticket_type_id INT NOT NULL,
    pin VARCHAR(10) NOT NULL UNIQUE,
    quantity INT NOT NULL,
    total_price DECIMAL(10,2) NOT NULL,
    visit_date DATE NOT NULL,
    status ENUM('pending','used','cancelled') DEFAULT 'pending',

    CONSTRAINT fk_tickets_users
        FOREIGN KEY (user_id) REFERENCES users(id)
        ON UPDATE CASCADE ON DELETE RESTRICT,

    CONSTRAINT fk_tickets_types
        FOREIGN KEY (ticket_type_id) REFERENCES ticket_types(id)
        ON UPDATE CASCADE ON DELETE RESTRICT,

    CHECK (quantity > 0),
    CHECK (total_price >= 0)
);

CREATE TABLE IF NOT EXISTS ticket_validations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ticket_id INT NOT NULL,
    employee_id INT NOT NULL,
    result ENUM('valid','invalid') NOT NULL,
    validation_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_validations_ticket
        FOREIGN KEY (ticket_id) REFERENCES tickets(id)
        ON UPDATE CASCADE ON DELETE RESTRICT,

    CONSTRAINT fk_validations_employee
        FOREIGN KEY (employee_id) REFERENCES users(id)
        ON UPDATE CASCADE ON DELETE RESTRICT
);
