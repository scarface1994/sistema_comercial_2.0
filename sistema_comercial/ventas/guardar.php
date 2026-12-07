<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/comun.php';
exigir_administrador();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Método no permitido');
}
validar_csrf();
$cliente = trim((string) ($_POST['cliente'] ?? ''));
$ids = $_POST['producto_id'] ?? [];
$cantidades = $_POST['cantidad'] ?? [];
if (strlen($cliente) > 120 || !is_array($ids) || !is_array($cantidades) || count($ids) < 1 || count($ids) !== count($cantidades) || count($ids) > 50)
    redirigir('crear.php?error=1');
$items = [];
foreach ($ids as $i => $rawId) {
    $id = filter_var($rawId, FILTER_VALIDATE_INT);
    $q = $cantidades[$i] ?? null;
    if (!$id || !is_string($q) || !is_numeric($q) || (float) $q <= 0)
        redirigir('crear.php?error=1');
    $items[$id] = ($items[$id] ?? 0) + (float) $q;
}
try {
    $pdo->beginTransaction();
    $lineas = [];
    $total = 0.0;
    foreach ($items as $id => $cantidad) {
        $s = $pdo->prepare('SELECT id,nombre,precio,existencia FROM productos WHERE id=? AND estado=1 FOR UPDATE');
        $s->execute([$id]);
        $prod = $s->fetch();
        if (!$prod || (float) $prod['existencia'] < $cantidad)
            throw new RuntimeException();
        $precio = (float) $prod['precio'];
        $subtotal = round($precio * $cantidad, 2);
        $total += $subtotal;
        $lineas[] = ['id' => $id, 'cantidad' => $cantidad, 'precio' => $precio, 'subtotal' => $subtotal];
    }
    $cid = null;
    if ($cliente !== '') {
        $s = $pdo->prepare('SELECT id FROM clientes_ventas WHERE nombre=? LIMIT 1');
        $s->execute([$cliente]);
        $cid = $s->fetchColumn();
        if (!$cid) {
            $s = $pdo->prepare('INSERT INTO clientes_ventas(nombre) VALUES(?)');
            $s->execute([$cliente]);
            $cid = (int) $pdo->lastInsertId();
        }
    }
    $s = $pdo->prepare('INSERT INTO ventas(cliente_id,total) VALUES(?,?)');
    $s->execute([$cid, $total]);
    $ventaId = (int) $pdo->lastInsertId();
    $det = $pdo->prepare('INSERT INTO detalle_ventas(venta_id,producto_id,cantidad,precio_unitario,subtotal) VALUES(?,?,?,?,?)');
    $upd = $pdo->prepare('UPDATE productos SET existencia=existencia-? WHERE id=?');
    $mov = $pdo->prepare("INSERT INTO movimientos_inventario(producto_id,tipo,cantidad,observacion) VALUES(?,'salida',?,'Salida automática por venta')");
    foreach ($lineas as $l) {
        $det->execute([$ventaId, $l['id'], $l['cantidad'], $l['precio'], $l['subtotal']]);
        $upd->execute([$l['cantidad'], $l['id']]);
        $mov->execute([$l['id'], $l['cantidad']]);
    }
    $pdo->commit();
    redirigir('index.php?mensaje=creada');
} catch (Throwable $e) {
    if ($pdo->inTransaction())
        $pdo->rollBack();
    redirigir('crear.php?error=1');
}
