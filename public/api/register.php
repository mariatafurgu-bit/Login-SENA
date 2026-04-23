<?php
declare(strict_types=1);

// Archivo puente para exponer el registro dentro del document root (public).
// Esto evita errores 404 cuando el servidor se inicia con "-t public".
require_once __DIR__ . '/../../api/register.php';
