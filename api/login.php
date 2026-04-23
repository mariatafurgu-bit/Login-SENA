<?php
declare(strict_types=1);

// Responde siempre en JSON para consumo del frontend.
header('Content-Type: application/json; charset=utf-8');

// Importa la conexion PDO del sistema.
require_once __DIR__ . '/../config/database.php';

// El login solo se atiende via POST.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'message' => 'Metodo no permitido.']);
    exit;
}

// Permite recibir datos como JSON o como formulario tradicional.
$rawInput = file_get_contents('php://input');
$jsonData = json_decode($rawInput, true);
$data = is_array($jsonData) ? $jsonData : $_POST;

$username = trim((string)($data['username'] ?? ''));
$password = (string)($data['password'] ?? '');

// Valida campos basicos requeridos para autenticar.
if ($username === '' || $password === '') {
    http_response_code(400);
    echo json_encode(['ok' => false, 'message' => 'Usuario y contrasena son obligatorios.']);
    exit;
}

try {
    // Abre conexion a base de datos.
    $pdo = getConnection();

    // Busca el hash del usuario para validar la contrasena ingresada.
    $stmt = $pdo->prepare('SELECT id, password_hash FROM usuarios WHERE username = :username LIMIT 1');
    $stmt->execute(['username' => $username]);
    $user = $stmt->fetch();

    // Si no existe usuario o no coincide la clave, se reporta error de autenticacion.
    if (!$user || !password_verify($password, $user['password_hash'])) {
        http_response_code(401);
        echo json_encode(['ok' => false, 'message' => 'Error en la autenticacion.']);
        exit;
    }

    // Credenciales correctas.
    echo json_encode(['ok' => true, 'message' => 'Autenticacion satisfactoria.']);
} catch (PDOException $e) {
    // Error interno de conexion o consulta.
    http_response_code(500);
    echo json_encode(['ok' => false, 'message' => 'No fue posible validar la autenticacion.']);
}
