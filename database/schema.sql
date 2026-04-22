-- Crear base de datos del proyecto
CREATE DATABASE IF NOT EXISTS evidencia_login CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE evidencia_login;

-- Tabla para almacenar usuarios registrados
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    nombre VARCHAR(80) NOT NULL,
    apellido VARCHAR(80) NOT NULL,
    correo VARCHAR(120) NOT NULL,
    telefono VARCHAR(20) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
