<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/comun.php';
$productos = $pdo->query("SELECT id,nombre,unidad_medida,existencia FROM productos WHERE estado=1 ORDER BY nombre")->fetchAll();
$movimientos = $pdo->query("SELECT m.id,m.tipo,m.cantidad,m.observacion,m.creado_en,p.nombre AS producto,p.unidad_medida FROM movimientos_inventario m JOIN productos p ON p.id=m.producto_id ORDER BY m.id DESC LIMIT 30")->fetchAll();
$mensaje = $_GET['mensaje'] ?? '';
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Inventario</title>
    <link rel="stylesheet" href="../public/css/estilos.css">
</head>

<body>
    <header class="encabezado">
        <div class="contenedor">
            <h1>Control de inventario</h1>
            <p>Existencias y movimientos de productos</p>
        </div>
    </header>
    <main class="contenedor pagina">
        <p><a href="../index.php">← Panel principal</a></p>
        <?php if ($mensaje === 'movimiento'): ?>
            <p class="aviso">Movimiento registrado y existencia actualizada.</p><?php elseif ($mensaje === 'error'): ?>
            <p class="errores">No fue posible registrar el movimiento. Verifica los datos y la existencia disponible.</p>
        <?php endif; ?>
        <h2>Existencias actuales</h2>
        <div class="tabla-contenedor">
            <table>
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th>Existencia</th>
                        <th>Unidad</th>
                    </tr>
                </thead>
                <tbody><?php foreach ($productos as $x): ?>
                        <tr>
                            <td><?= e($x['nombre']) ?></td>
                            <td><?= number_format((float) $x['existencia'], 2, ',', '.') ?></td>
                            <td><?= e($x['unidad_medida']) ?></td>
                        </tr><?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php if (($_SESSION['usuario_rol'] ?? '') === 'administrador'): ?>
            <h2>Registrar movimiento</h2>
            <form class="formulario" method="post" action="movimiento.php"><input type="hidden" name="token_csrf"
                    value="<?= e(token_csrf()) ?>"><label>Producto<select name="producto_id" required>
                        <option value="">Seleccione...</option><?php foreach ($productos as $x): ?>
                            <option value="<?= (int) $x['id'] ?>"><?= e($x['nombre']) ?></option><?php endforeach; ?>
                    </select></label>
                <div class="dos-columnas"><label>Tipo<select name="tipo" required>
                            <option value="entrada">Entrada</option>
                            <option value="salida">Salida</option>
                            <option value="ajuste">Ajuste de existencia</option>
                        </select></label><label>Cantidad<input type="number" name="cantidad" min="0.01" step="0.01"
                            required></label></div><label>Observación (opcional)<textarea name="observacion"
                        maxlength="255"></textarea></label><button class="boton" type="submit">Guardar movimiento</button>
            </form><?php endif; ?>
        <h2>Últimos movimientos</h2>
        <div class="tabla-contenedor">
            <table>
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Producto</th>
                        <th>Tipo</th>
                        <th>Cantidad</th>
                        <th>Observación</th>
                    </tr>
                </thead>
                <tbody><?php foreach ($movimientos as $m): ?>
                        <tr>
                            <td><?= e($m['creado_en']) ?></td>
                            <td><?= e($m['producto']) ?></td>
                            <td><?= e(ucfirst($m['tipo'])) ?></td>
                            <td><?= number_format((float) $m['cantidad'], 2, ',', '.') ?>     <?= e($m['unidad_medida']) ?></td>
                            <td><?= e($m['observacion'] ?? '') ?></td>
                        </tr><?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>
    <footer>
        <p>Prototipo académico — Proyecto de grado</p>
    </footer>
</body>

</html>