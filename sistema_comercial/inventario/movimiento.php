<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/comun.php';
exigir_administrador();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Método no permitido');
}
validar_csrf();
$id = filter_input(INPUT_POST, 'producto_id', FILTER_VALIDATE_INT);
$tipo = $_POST['tipo'] ?? '';
$cantidad = numero_post('cantidad');
$obs = trim((string) ($_POST['observacion'] ?? ''));
if (!$id || !in_array($tipo, ['entrada', 'salida', 'ajuste'], true) || $cantidad === null || $cantidad <= 0 || strlen($obs) > 255)
    redirigir('index.php?mensaje=error');
try {
    $pdo->beginTransaction();
    $s = $pdo->prepare('SELECT existencia FROM productos WHERE id=? AND estado=1 FOR UPDATE');
    $s->execute([$id]);
    $prod = $s->fetch();
    if (!$prod)
        throw new RuntimeException();
    $actual = (float) $prod['existencia'];
    if ($tipo === 'entrada')
        $nuevo = $actual + $cantidad;
    elseif ($tipo === 'salida') {
        if ($cantidad > $actual)
            throw new RuntimeException();
        $nuevo = $actual - $cantidad;
    } else
        $nuevo = $cantidad;
    $u = $pdo->prepare('UPDATE productos SET existencia=? WHERE id=?');
    $u->execute([$nuevo, $id]);
    $m = $pdo->prepare('INSERT INTO movimientos_inventario(producto_id,tipo,cantidad,observacion) VALUES(?,?,?,?)');
    $m->execute([$id, $tipo, $cantidad, $obs !== '' ? $obs : null]);
    $pdo->commit();
    redirigir('index.php?mensaje=movimiento');
} catch (Throwable $e) {
    if ($pdo->inTransaction())
        $pdo->rollBack();
    redirigir('index.php?mensaje=error');
}
