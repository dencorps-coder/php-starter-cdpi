DROP DATABASE IF EXISTS db_mediatheque;
CREATE DATABASE IF NOT EXISTS db_mediatheque
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_0900_ai_ci;
USE db_mediatheque;

-- --------------------------------------------------------
-- Users table
-- --------------------------------------------------------
CREATE TABLE users (
  id INT NOT NULL AUTO_INCREMENT,
  first_name VARCHAR(50) NOT NULL,
  last_name VARCHAR(50) NOT NULL,
  email VARCHAR(100) NOT NULL,
  password CHAR(60) NOT NULL,
  role ENUM('user','admin') NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY email (email),
  CONSTRAINT CK_Users_First_Name_Length CHECK (CHAR_LENGTH(first_name) >= 2),
  CONSTRAINT CK_Users_Last_Name_Length CHECK (CHAR_LENGTH(last_name) >= 2)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------
-- Creators table
-- --------------------------------------------------------
CREATE TABLE creators (
  id INT NOT NULL AUTO_INCREMENT,
  name VARCHAR(100) NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY name (name),
  CONSTRAINT CK_Creator_Name_Length CHECK (CHAR_LENGTH(name) >= 2)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------
-- Medias table
-- --------------------------------------------------------
CREATE TABLE medias (
  id INT NOT NULL AUTO_INCREMENT,
  title VARCHAR(200) NOT NULL,
  media_type ENUM('book','movie','game') NOT NULL,
  media_genre ENUM('action','fantasy','sci-fi','horror','crime','rpg','fps','mmo','strategy','romance','history','biography','documentary') NOT NULL,
  year INT DEFAULT NULL,
  stock INT DEFAULT 1,
  description VARCHAR(500) DEFAULT NULL,
  image VARCHAR(250) DEFAULT NULL,
  PRIMARY KEY (id),
  CONSTRAINT CK_Medias_Title_Length CHECK (CHAR_LENGTH(title) >= 1),
  CONSTRAINT CK_Medias_Year_Length CHECK (year BETWEEN 1900 AND 2025)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------
-- Books table (child of medias + creators)
-- --------------------------------------------------------
CREATE TABLE books (
  id INT NOT NULL AUTO_INCREMENT,
  media_id INT NOT NULL,
  author INT NOT NULL,
  isbn VARCHAR(13) DEFAULT NULL,
  page_nbr INT DEFAULT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY isbn (isbn),
  CONSTRAINT books_ibfk_1 FOREIGN KEY (media_id)
    REFERENCES medias (id) ON DELETE CASCADE,
  CONSTRAINT books_ibfk_2 FOREIGN KEY (author)
    REFERENCES creators (id),
  CONSTRAINT CK_Books_ISBN_Length CHECK (CHAR_LENGTH(isbn) IN (10, 13)),
  CONSTRAINT CK_Books_Pagenbr_Length CHECK (page_nbr BETWEEN 1 AND 9999)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------
-- Movies table (child of medias + creators)
-- --------------------------------------------------------
CREATE TABLE movies (
  id INT NOT NULL AUTO_INCREMENT,
  media_id INT NOT NULL,
  director INT NOT NULL,
  duration INT DEFAULT NULL,
  classification ENUM('12','16','18') NOT NULL,
  PRIMARY KEY (id),
  CONSTRAINT movies_ibfk_1 FOREIGN KEY (media_id)
    REFERENCES medias (id) ON DELETE CASCADE,
  CONSTRAINT movies_ibfk_2 FOREIGN KEY (director)
    REFERENCES creators (id),
  CONSTRAINT CK_Movies_Duration_Length CHECK (duration BETWEEN 2 AND 999)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------
-- Games table (child of medias + creators)
-- --------------------------------------------------------
CREATE TABLE games (
  id INT NOT NULL AUTO_INCREMENT,
  media_id INT NOT NULL,
  platform ENUM('PC','PlayStation','Xbox','Nintendo','Mobile') DEFAULT NULL,
  studio INT NOT NULL,
  minimum_age ENUM('3','7','12','16','18') DEFAULT NULL,
  PRIMARY KEY (id),
  CONSTRAINT games_ibfk_1 FOREIGN KEY (media_id)
    REFERENCES medias (id) ON DELETE CASCADE,
  CONSTRAINT games_ibfk_2 FOREIGN KEY (studio)
    REFERENCES creators (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------
-- Rents table (child of users + medias)
-- --------------------------------------------------------
CREATE TABLE rents (
  id INT NOT NULL AUTO_INCREMENT,
  user_id INT NOT NULL,
  media_id INT NOT NULL,
  date_created TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  date_returned TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (id),
  CONSTRAINT rents_ibfk_1 FOREIGN KEY (user_id)
    REFERENCES users (id) ON DELETE CASCADE,
  CONSTRAINT rents_ibfk_2 FOREIGN KEY (media_id)
    REFERENCES medias (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;