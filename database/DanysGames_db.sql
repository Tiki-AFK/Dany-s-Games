CREATE DATABASE IF NOT EXISTS danys_games_db;

USE danys_games_db;

CREATE TABLE IF NOT EXISTS usuarios (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    correo VARCHAR(100) NOT NULL UNIQUE,
    contrasena VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS videojuegos (
    id_videojuego INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    plataforma VARCHAR(50) NOT NULL,
    genero VARCHAR(50) NOT NULL,
    precio DECIMAL(10,2) NOT NULL,
    stock INT NOT NULL,
    descripcion TEXT,
    imagen VARCHAR(255)
);

INSERT INTO videojuegos (nombre, plataforma, genero, precio, stock, descripcion)
VALUES
('EA Sports FC 25', 'PlayStation 5', 'Deportes', 1299.00, 10, 'Videojuego de fútbol con equipos y jugadores actualizados.'),
('Minecraft', 'PC', 'Aventura', 499.00, 20, 'Juego de construcción, exploración y supervivencia.'),
('Mario Kart 8 Deluxe', 'Nintendo Switch', 'Carreras', 1199.00, 8, 'Juego de carreras con personajes de Nintendo.');