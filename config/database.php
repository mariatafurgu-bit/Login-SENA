<?php
// Configuracion central de la conexion a MySQL usando PDO.
// Ajusta estos valores segun tu servidor local.
const DB_HOST = 'localhost';
const DB_NAME = 'evidencia_login';
const DB_USER = 'root';
const DB_PASS = 'majo';

/**
 * Retorna una conexion PDO lista para usar.
 */
function getConnection(): PDO
{
    // Reutiliza la misma conexion en toda la solicitud (patron singleton simple).
    static $pdo = null;

    if ($pdo === null) {
        // DSN con charset utf8mb4 para soportar tildes, emojis y caracteres especiales.
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';

        // Opciones recomendadas para manejo de errores y seguridad en consultas.
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];

        // Crea la conexion real.
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    }

    // Devuelve la conexion activa para ser usada en los endpoints.
    return $pdo;
}
