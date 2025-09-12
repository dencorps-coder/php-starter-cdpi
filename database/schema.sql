-- Schéma de base de données pour l'application PHP MVC
-- Exécutez ce script dans votre base de données MySQL

CREATE DATABASE IF NOT EXISTS php_mvc_app CHARACTER SET utf8 COLLATE utf8_general_ci;
USE php_mvc_app;

-- Table des utilisateurs
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name	varchar(50) NOT NULL,
    last_name	varchar(50) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Index pour optimiser les recherches
CREATE INDEX idx_users_email ON users(email);

-- Données de test (optionnel)
-- Mot de passe : "password123"
INSERT INTO users (first_name, last_name, email, password) VALUES 
('John', 'Doe', 'john@example.com', '$2y$10$/vD8hGtkBJsAae2TiSkbV.jg0bnNDAFv8xBewH14.OKvR0PpeVbq6'),
('Jane', 'Smith', 'jane@example.com', '$2y$10$/vD8hGtkBJsAae2TiSkbV.jg0bnNDAFv8xBewH14.OKvR0PpeVbq6'),
('Admin', 'User', 'admin@example.com', '$2y$10$/vD8hGtkBJsAae2TiSkbV.jg0bnNDAFv8xBewH14.OKvR0PpeVbq6');

-- Table de messages de contact (exemple d'extension)
CREATE TABLE contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    read_at TIMESTAMP NULL
);


-- Table de paramètres de configuration
CREATE TABLE settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    key_name VARCHAR(100) NOT NULL UNIQUE,
    value TEXT,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Paramètres par défaut
INSERT INTO settings (key_name, value, description) VALUES 
('site_name', 'PHP MVC Starter', 'Nom du site web'),
('maintenance_mode', '0', 'Mode maintenance (0 = désactivé, 1 = activé)'),
('max_login_attempts', '5', 'Nombre maximum de tentatives de connexion'),
('session_timeout', '3600', 'Timeout de session en secondes');

-- Table principale des médias
CREATE TABLE medias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    media_type ENUM('book', 'movie', 'game') NOT NULL,
    media_genre VARCHAR(100),
    year INT,
    stock INT DEFAULT 1,
    description TEXT,
    image VARCHAR(500),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Table des livres (extension de medias)
CREATE TABLE books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    media_id INT NOT NULL,
    author VARCHAR(255) NOT NULL,
    isbn VARCHAR(20),
    page_nbr INT,
    image VARCHAR(500),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (media_id) REFERENCES medias(id) ON DELETE CASCADE
);

-- Table des films (extension de medias)
CREATE TABLE movies (
    id INT AUTO_INCREMENT PRIMARY KEY,
    media_id INT NOT NULL,
    director VARCHAR(255) NOT NULL,
    duration INT, -- en minutes
    classification ENUM('12', '16', '18') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (media_id) REFERENCES medias(id) ON DELETE CASCADE
);

-- Table des jeux (extension de medias)
CREATE TABLE games (
    id INT AUTO_INCREMENT PRIMARY KEY,
    media_id INT NOT NULL,
    platform ENUM('PC', 'PlayStation', 'Xbox', 'Nintendo', 'Mobile'),
    studio VARCHAR(255),
    minimum_age ENUM('3', '7', '12', '16', '18'),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (media_id) REFERENCES medias(id) ON DELETE CASCADE
);

-- Table des locations/emprunts
CREATE TABLE rents (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    media_id INT NOT NULL,
    rent_date DATE NOT NULL,
    return_date DATE,
    expected_return_date DATE NOT NULL,
    status ENUM('active', 'returned', 'late') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (media_id) REFERENCES medias(id) ON DELETE CASCADE
);

-- Données de test pour les médias
INSERT INTO medias (title, media_type, media_genre, year, stock, description) VALUES 
('Le Seigneur des Anneaux', 'book', 'fantasy', 1954, 3, 'Un classique de la fantasy par J.R.R. Tolkien'),
('Matrix', 'movie', 'sci-fi', 1999, 2, 'Film de science-fiction révolutionnaire'),
('Zelda: Breath of the Wild', 'game', 'adventure', 2017, 1, 'Jeu d''aventure emblématique de Nintendo'),
('1984', 'book', 'dystopian', 1949, 2, 'Roman dystopique de George Orwell'),
('Inception', 'movie', 'thriller', 2010, 1, 'Thriller psychologique de Christopher Nolan');

-- Données de test pour les livres
INSERT INTO books (media_id, author, isbn, page_nbr) VALUES 
(1, 'J.R.R. Tolkien', '978-2-266-11531-1', 1200),
(4, 'George Orwell', '978-2-07-036822-5', 350);

-- Données de test pour les films
INSERT INTO movies (media_id, director, duration, classification) VALUES 
(2, 'Lana et Lilly Wachowski', 136, '16'),
(5, 'Christopher Nolan', 148, '12');

-- Données de test pour les jeux
INSERT INTO games (media_id, platform, studio, minimum_age) VALUES 
(3, 'Nintendo', 'Nintendo EPD', '7');

-- Vue pour les statistiques
CREATE VIEW user_stats AS
SELECT 
    COUNT(*) as total_users,
    COUNT(CASE WHEN created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY) THEN 1 END) as new_users_30d,
    COUNT(CASE WHEN created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY) THEN 1 END) as new_users_7d
FROM users;

-- Vue pour les statistiques des médias
CREATE VIEW media_stats AS
SELECT 
    media_type,
    COUNT(*) as total,
    SUM(stock) as total_stock
FROM medias
GROUP BY media_type;
