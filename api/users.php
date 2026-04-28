<?php
declare(strict_types=1);

// Endpoint CRUD parcial de usuarios para pruebas de metodos GET, PUT y DELETE.
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../config/database.php';

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

/**
 * Lee el cuerpo JSON y devuelve arreglo asociativo.
 */
function readJsonBody(): array
{
    $raw = file_get_contents('php://input');
    $json = json_decode($raw, true);
    return is_array($json) ? $json : [];
}

/**
 * Normaliza y valida el id recibido por query string.
 */
function readIdFromQuery(): ?int
{
    $idRaw = $_GET['id'] ?? null;
    if ($idRaw === null || $idRaw === '') {
        return null;
    }

    $id = filter_var($idRaw, FILTER_VALIDATE_INT);
    return $id !== false && $id > 0 ? (int)$id : null;
}

try {
    $pdo = getConnection();

    if ($method === 'GET') {
        $id = readIdFromQuery();

        // GET sin id: lista todos los usuarios (sin password_hash).
        if ($id === null) {
            $stmt = $pdo->query(
                'SELECT id, username, nombre, apellido, correo, telefono, created_at
                 FROM usuarios
                 ORDER BY id DESC'
            );

            echo json_encode([
                'ok' => true,
                'message' => 'Listado de usuarios.',
                'data' => $stmt->fetchAll(),
            ]);
            exit;
        }

        // GET con id: retorna un usuario especifico.
        $stmt = $pdo->prepare(
            'SELECT id, username, nombre, apellido, correo, telefono, created_at
             FROM usuarios
             WHERE id = :id
             LIMIT 1'
        );
        $stmt->execute(['id' => $id]);
        $user = $stmt->fetch();

        if (!$user) {
            http_response_code(404);
            echo json_encode(['ok' => false, 'message' => 'Usuario no encontrado.']);
            exit;
        }

        echo json_encode(['ok' => true, 'message' => 'Usuario encontrado.', 'data' => $user]);
        exit;
    }

    if ($method === 'PUT') {
        $id = readIdFromQuery();
        if ($id === null) {
            http_response_code(400);
            echo json_encode(['ok' => false, 'message' => 'Debe enviar id en query string. Ejemplo: ?id=1']);
            exit;
        }

        $data = readJsonBody();

        // Campos permitidos para actualizar.
        $username = trim((string)($data['username'] ?? ''));
        $nombre = trim((string)($data['nombre'] ?? ''));
        $apellido = trim((string)($data['apellido'] ?? ''));
        $correo = trim((string)($data['correo'] ?? ''));
        $telefono = trim((string)($data['telefono'] ?? ''));
        $password = (string)($data['password'] ?? '');

        if ($username === '' || $nombre === '' || $apellido === '' || $correo === '' || $telefono === '') {
            http_response_code(400);
            echo json_encode(['ok' => false, 'message' => 'username, nombre, apellido, correo y telefono son obligatorios.']);
            exit;
        }

        if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            http_response_code(400);
            echo json_encode(['ok' => false, 'message' => 'El correo no tiene un formato valido.']);
            exit;
        }

        // Valida que el username no quede duplicado en otro usuario.
        $checkStmt = $pdo->prepare('SELECT id FROM usuarios WHERE username = :username AND id <> :id LIMIT 1');
        $checkStmt->execute(['username' => $username, 'id' => $id]);
        if ($checkStmt->fetch()) {
            http_response_code(409);
            echo json_encode(['ok' => false, 'message' => 'El nombre de usuario ya existe en otro registro.']);
            exit;
        }

        // Si llega password, se actualiza hash; si no llega, se conserva la existente.
        if ($password !== '') {
            if (strlen($password) < 6) {
                http_response_code(400);
                echo json_encode(['ok' => false, 'message' => 'La contrasena debe tener minimo 6 caracteres.']);
                exit;
            }

            $passwordHash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare(
                'UPDATE usuarios
                 SET username = :username, nombre = :nombre, apellido = :apellido,
                     correo = :correo, telefono = :telefono, password_hash = :password_hash
                 WHERE id = :id'
            );
            $stmt->execute([
                'username' => $username,
                'nombre' => $nombre,
                'apellido' => $apellido,
                'correo' => $correo,
                'telefono' => $telefono,
                'password_hash' => $passwordHash,
                'id' => $id,
            ]);
        } else {
            $stmt = $pdo->prepare(
                'UPDATE usuarios
                 SET username = :username, nombre = :nombre, apellido = :apellido,
                     correo = :correo, telefono = :telefono
                 WHERE id = :id'
            );
            $stmt->execute([
                'username' => $username,
                'nombre' => $nombre,
                'apellido' => $apellido,
                'correo' => $correo,
                'telefono' => $telefono,
                'id' => $id,
            ]);
        }

        if ($stmt->rowCount() === 0) {
            http_response_code(404);
            echo json_encode(['ok' => false, 'message' => 'Usuario no encontrado o sin cambios para actualizar.']);
            exit;
        }

        echo json_encode(['ok' => true, 'message' => 'Usuario actualizado correctamente.']);
        exit;
    }

    if ($method === 'DELETE') {
        $id = readIdFromQuery();
        if ($id === null) {
            http_response_code(400);
            echo json_encode(['ok' => false, 'message' => 'Debe enviar id en query string. Ejemplo: ?id=1']);
            exit;
        }

        $stmt = $pdo->prepare('DELETE FROM usuarios WHERE id = :id');
        $stmt->execute(['id' => $id]);

        if ($stmt->rowCount() === 0) {
            http_response_code(404);
            echo json_encode(['ok' => false, 'message' => 'Usuario no encontrado para eliminar.']);
            exit;
        }

        echo json_encode(['ok' => true, 'message' => 'Usuario eliminado correctamente.']);
        exit;
    }

    http_response_code(405);
    echo json_encode(['ok' => false, 'message' => 'Metodo no permitido. Use GET, PUT o DELETE.']);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'message' => 'Error interno al procesar usuarios.']);
}
