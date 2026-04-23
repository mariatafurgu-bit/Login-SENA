<?php
declare(strict_types=1);

// Responde siempre en JSON para que el frontend pueda interpretar la salida.
header('Content-Type: application/json; charset=utf-8');

// Importa la conexion PDO central del proyecto.
require_once __DIR__ . '/../config/database.php';

// Este endpoint solo acepta solicitudes POST.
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
$nombre = trim((string)($data['nombre'] ?? ''));
$apellido = trim((string)($data['apellido'] ?? ''));
$correo = trim((string)($data['correo'] ?? ''));
$telefono = trim((string)($data['telefono'] ?? ''));
$password = (string)($data['password'] ?? '');
$confirmPassword = (string)($data['confirm_password'] ?? '');

// Valida que todos los campos requeridos vengan informados.
if (
    $username === '' || $nombre === '' || $apellido === '' || $correo === '' ||
    $telefono === '' || $password === '' || $confirmPassword === ''
) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'message' => 'Todos los campos son obligatorios.']);
    exit;
}

// Valida formato de correo con la funcion nativa de PHP.
if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'message' => 'El correo no tiene un formato valido.']);
    exit;
}

// Verifica que la contrasena y su confirmacion coincidan.
if ($password !== $confirmPassword) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'message' => 'Las contrasenas no coinciden.']);
    exit;
}

// Reglas minimas de seguridad para la clave.
if (strlen($password) < 6) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'message' => 'La contrasena debe tener minimo 6 caracteres.']);
    exit;
}

try {
    // Abre conexion a base de datos.
    $pdo = getConnection();

    // Valida que no exista otro registro con el mismo nombre de usuario.
    $checkStmt = $pdo->prepare('SELECT id FROM usuarios WHERE username = :username LIMIT 1');
    $checkStmt->execute(['username' => $username]);

    if ($checkStmt->fetch()) {
        http_response_code(409);
        echo json_encode(['ok' => false, 'message' => 'El nombre de usuario ya existe.']);
        exit;
    }

    // Nunca se guarda la contrasena en texto plano.
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    // Inserta el nuevo usuario usando consulta preparada para evitar inyeccion SQL.
    $insertStmt = $pdo->prepare(
        'INSERT INTO usuarios (username, nombre, apellido, correo, telefono, password_hash)
         VALUES (:username, :nombre, :apellido, :correo, :telefono, :password_hash)'
    );

    $insertStmt->execute([
        'username' => $username,
        'nombre' => $nombre,
        'apellido' => $apellido,
        'correo' => $correo,
        'telefono' => $telefono,
        'password_hash' => $passwordHash,
    ]);

    // Respuesta exitosa para el frontend.
    echo json_encode(['ok' => true, 'message' => 'Registro creado correctamente.']);
} catch (PDOException $e) {
    // Error de base de datos o conexion.
    http_response_code(500);
    echo json_encode(['ok' => false, 'message' => 'No fue posible crear el registro.']);
}
