<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/comun.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    http_response_code(404);
    exit('Venta no encontrada');
}
$s = $pdo->prepare("SELECT v.id,v.fecha,v.total,c.nombre AS cliente FROM ventas v LEFT JOIN clientes_ventas c ON c.id=v.cliente_id WHERE v.id=?");
$s->execute([$id]);
$venta = $s->fetch();
if (!$venta) {
    http_response_code(404);
    exit('Venta no encontrada');
}
$s = $pdo->prepare('SELECT p.nombre,d.cantidad,d.precio_unitario,d.subtotal,p.unidad_medida FROM detalle_ventas d JOIN productos p ON p.id=d.producto_id WHERE d.venta_id=?');
$s->execute([$id]);
$lineas = $s->fetchAll();
?><!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detalle de venta</title>
    <link rel="stylesheet" href="../public/css/estilos.css">
</head>

<body>
    <header class="encabezado">
        <div class="contenedor">
            <h1>Venta #<?= (int) $venta['id'] ?></h1>
            <p><?= e($venta['fecha']) ?> · <?= e($venta['cliente'] ?? 'Consumidor final') ?></p>
        </div>
    </header>
    <main class="contenedor pagina">
        <p><a href="index.php">← Volver a ventas</a></p>
        <div class="tabla-contenedor">
            <table>
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th>Cantidad</th>
                        <th>Precio unitario</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody><?php foreach ($lineas as $l): ?>
                        <tr>
                            <td><?= e($l['nombre']) ?></td>
                            <td><?= number_format((float) $l['cantidad'], 2, ',', '.') ?>     <?= e($l['unidad_medida']) ?></td>
                            <td>$ <?= number_format((float) $l['precio_unitario'], 2, ',', '.') ?></td>
                            <td>$ <?= number_format((float) $l['subtotal'], 2, ',', '.') ?></td>
                        </tr><?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <h2>Total: $ <?= number_format((float) $venta['total'], 2, ',', '.') ?></h2>
    </main>
</body>

</html>