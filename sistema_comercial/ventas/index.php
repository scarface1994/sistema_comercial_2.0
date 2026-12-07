<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/comun.php';
$ventas = $pdo->query("SELECT v.id,v.total,v.fecha,p.nombre AS cliente FROM ventas v LEFT JOIN clientes_ventas p ON p.id=v.cliente_id ORDER BY v.id DESC LIMIT 100")->fetchAll();
$mensaje = $_GET['mensaje'] ?? '';
?><!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ventas</title>
    <link rel="stylesheet" href="../public/css/estilos.css">
</head>

<body>
    <header class="encabezado">
        <div class="contenedor">
            <h1>Gestión de ventas</h1>
            <p>Registro y consulta de operaciones comerciales</p>
        </div>
    </header>
    <main class="contenedor pagina">
        <p><a href="../index.php">← Panel principal</a></p><?php if ($mensaje === 'creada'): ?>
            <p class="aviso">Venta registrada correctamente y existencias descontadas.</p>
        <?php elseif ($mensaje === 'error'): ?>
            <p class="errores">No se pudo registrar la venta. Verifica cantidades, productos y existencias.</p>
        <?php endif; ?>
        <div class="barra-acciones">
            <h2>Ventas recientes</h2><?php if (($_SESSION['usuario_rol'] ?? '') === 'administrador'): ?><a class="boton"
                    href="crear.php">＋ Registrar venta</a><?php endif; ?>
        </div>
        <div class="tabla-contenedor">
            <table>
                <thead>
                    <tr>
                        <th>Número</th>
                        <th>Fecha</th>
                        <th>Cliente</th>
                        <th>Total</th>
                        <th>Detalle</th>
                    </tr>
                </thead>
                <tbody><?php foreach ($ventas as $v): ?>
                        <tr>
                            <td>#<?= (int) $v['id'] ?></td>
                            <td><?= e($v['fecha']) ?></td>
                            <td><?= e($v['cliente'] ?? 'Consumidor final') ?></td>
                            <td>$ <?= number_format((float) $v['total'], 2, ',', '.') ?></td>
                            <td><a href="detalle.php?id=<?= (int) $v['id'] ?>">Ver detalle</a></td>
                        </tr><?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>
    <footer>
        <p>Prototipo académico </p>
    </footer>
</body>

</html>