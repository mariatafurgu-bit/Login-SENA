-- Crear base de datos del proyecto
CREATE DATABASE IF NOT EXISTS evidencia_login CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Seleccionar la base de datos donde se creara la tabla.
USE evidencia_login;

-- Tabla para almacenar usuarios registrados
CREATE TABLE IF NOT EXISTS usuarios (
    -- Identificador unico incremental para cada usuario.
    id INT AUTO_INCREMENT PRIMARY KEY,

    -- Username unico para impedir registros duplicados.
    username VARCHAR(50) NOT NULL UNIQUE,

    -- Datos personales solicitados por la evidencia.
    nombre VARCHAR(80) NOT NULL,
    apellido VARCHAR(80) NOT NULL,
    correo VARCHAR(120) NOT NULL,
    telefono VARCHAR(20) NOT NULL,

    -- Se almacena hash, nunca la contrasena en texto plano.
    password_hash VARCHAR(255) NOT NULL,

    -- Fecha y hora de creacion automatica del registro.
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
