<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/seguridad.php';
exigir_administrador();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Método no permitido.');
}
validar_csrf();
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    http_response_code(400);
    exit('Identificador de producto no válido.');
}
$stmt = $pdo->prepare('UPDATE productos SET estado = 0 WHERE id = :id');
$stmt->execute([':id' => $id]);
redirigir('index.php?mensaje=desactivado');
