-- Esegui questo SQL sul tuo database (es. phpMyAdmin) per creare la tabella per gli esercizi

CREATE DATABASE IF NOT EXISTS corso_php;
USE corso_php;

CREATE TABLE IF NOT EXISTS utenti (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    data_creazione TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO utenti (nome, email, password) VALUES 
('Biagio', 'biagio@example.com', '123456'),
('Mario', 'mario@example.com', 'password'),
('Luigi', 'luigi@example.com', 'segreto');
