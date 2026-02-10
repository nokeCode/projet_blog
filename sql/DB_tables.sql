-- Création de la base de données
CREATE DATABASE IF NOT EXISTS foodblog;
USE foodblog;
-- Création de la table users
CREATE TABLE IF NOT EXISTS users (
    id_user INT PRIMARY KEY AUTO_INCREMENT,
    nom_user VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_u VARCHAR(255) NOT NULL,
    date_inscription TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
-- Création de la table categories
CREATE TABLE IF NOT EXISTS categories (
    id_categ INT PRIMARY KEY AUTO_INCREMENT,
    nom_categ VARCHAR(50) NOT NULL
);
-- Création de la table recettes
CREATE TABLE IF NOT EXISTS recettes (
    id_re INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    images VARCHAR(255) NOT NULL,
    date_post TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    id_categ INT,
    id_user INT,
    FOREIGN KEY (id_categ) REFERENCES categories(id_categ) ON DELETE CASCADE,
    FOREIGN KEY (id_user) REFERENCES users(id_user) ON DELETE CASCADE
);
-- Insertion des catégories de base
INSERT INTO categories (nom_categ) VALUES
('Entrées'),
('Plats principaux'),
('Desserts'),
('Boissons'),
('Salades'),
('Soupes'),
('Viandes'),
('Poissons'),
('Végétarien'),
('Vegan');