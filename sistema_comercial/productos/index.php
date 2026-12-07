<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/seguridad.php';

$sql = "SELECT p.id, p.nombre, p.unidad_medida, p.precio, p.existencia, p.estado,
               c.nombre AS categoria
        FROM productos p
        LEFT JOIN categorias c ON c.id = p.categoria_id
        ORDER BY p.nombre ASC";
$productos = $pdo->query($sql)->fetchAll();
$mensaje = $_GET['mensaje'] ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Productos | Sistema de gestión comercial</title>
    <link rel="stylesheet" href="../public/css/estilos.css">
</head>
<body>
<header class="encabezado"><div class="contenedor"><h1>Gestión de productos</h1><p>Registro y consulta de productos del establecimiento</p></div></header>
<main class="contenedor pagina">
    <p><a href="../index.php">← Volver al panel principal</a></p>
    <?php if ($mensaje === 'creado'): ?><p class="aviso">Producto registrado correctamente.</p><?php endif; ?>
    <?php if ($mensaje === 'actualizado'): ?><p class="aviso">Producto actualizado correctamente.</p><?php endif; ?>
    <?php if ($mensaje === 'desactivado'): ?><p class="aviso">Producto desactivado correctamente.</p><?php endif; ?>
    <div class="barra-acciones"><h2>Listado de productos</h2><?php if(($_SESSION['usuario_rol']??'')==='administrador'): ?><a class="boton" href="crear.php">＋ Registrar producto</a><?php endif; ?></div>
    <?php if (!$productos): ?>
        <p>Aún no hay productos registrados. Usa el botón “Registrar producto” para agregar el primero.</p>
    <?php else: ?>
    <div class="tabla-contenedor"><table>
        <thead><tr><th>Producto</th><th>Categoría</th><th>Unidad</th><th>Precio</th><th>Existencia</th><th>Estado</th><?php if(($_SESSION['usuario_rol']??'')==='administrador'): ?><th>Acciones</th><?php endif; ?></tr></thead>
        <tbody>
        <?php foreach ($productos as $producto): ?>
            <tr>
                <td><?= e($producto['nombre']) ?></td><td><?= e($producto['categoria'] ?? 'Sin categoría') ?></td>
                <td><?= e($producto['unidad_medida']) ?></td><td>$ <?= number_format((float)$producto['precio'], 2, ',', '.') ?></td>
                <td><?= number_format((float)$producto['existencia'], 2, ',', '.') ?></td>
                <td><?= (int)$producto['estado'] === 1 ? 'Activo' : 'Inactivo' ?></td>
                <?php if(($_SESSION['usuario_rol']??'')==='administrador'): ?><td class="acciones"><a href="editar.php?id=<?= (int)$producto['id'] ?>">Editar</a>
                <?php if ((int)$producto['estado'] === 1): ?>
                <form method="post" action="desactivar.php" onsubmit="return confirm('¿Deseas desactivar este producto?');">
                    <input type="hidden" name="token_csrf" value="<?= e(token_csrf()) ?>">
                    <input type="hidden" name="id" value="<?= (int)$producto['id'] ?>">
                    <button class="boton-secundario" type="submit">Desactivar</button>
                </form>
                <?php endif; ?></td><?php endif; ?>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table></div>
    <?php endif; ?>
</main>
<footer><p>Prototipo académico </p></footer>
</body></html>
