<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
exigir_login();
$filtro = trim((string) ($_GET['buscar'] ?? ''));
$sql = "SELECT p.nombre, p.unidad_medida, p.precio, p.existencia, c.nombre AS categoria
        FROM productos p LEFT JOIN categorias c ON c.id = p.categoria_id
        WHERE p.estado = 1";
$params = [];
if ($filtro !== '') {
    $sql .= " AND (p.nombre LIKE ? OR c.nombre LIKE ?)";
    $params = ["%{$filtro}%", "%{$filtro}%"];
}
$sql .= " ORDER BY p.nombre";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$productos = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Informe de inventario</title>
    <link rel="stylesheet" href="../public/css/estilos.css">
</head>

<body>
    <header class="encabezado">
        <div class="contenedor barra">
            <div>
                <h1>Informe de inventario</h1>
                <p>Existencias de productos activos</p>
            </div>
            <nav><a href="../index.php">Panel principal</a> | <a href="index.php">Informes</a> | <a
                    href="../logout.php">Salir</a></nav>
        </div>
    </header>
    <main class="contenedor">
        <section class="bienvenida">
            <h2>Consulta de productos</h2>
        </section>
        <form class="filtros" method="get"><label for="buscar">Buscar por producto o categoría</label><input id="buscar"
                name="buscar" value="<?= escapar($filtro) ?>" placeholder="Escribe para buscar"><button class="boton"
                type="submit">Buscar</button><a class="enlace" href="inventario.php">Limpiar</a><button
                class="boton boton-secundario" type="button" onclick="window.print()">Imprimir / Guardar PDF</button>
        </form>
        <div class="tabla-contenedor">
            <table>
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th>Categoría</th>
                        <th>Unidad</th>
                        <th>Precio</th>
                        <th>Existencia</th>
                        <th>Estado de inventario</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!$productos): ?>
                        <tr>
                            <td colspan="6">No se encontraron productos.</td>
                        </tr><?php else:
                        foreach ($productos as $p): ?>
                            <tr>
                                <td><?= escapar($p['nombre']) ?></td>
                                <td><?= escapar($p['categoria'] ?? 'Sin categoría') ?></td>
                                <td><?= escapar($p['unidad_medida']) ?></td>
                                <td>$<?= number_format((float) $p['precio'], 2, ',', '.') ?></td>
                                <td><?= number_format((float) $p['existencia'], 2, ',', '.') ?></td>
                                <td><?= (float) $p['existencia'] <= 5 ? '<span class="estado-bajo">Bajo</span>' : 'Disponible' ?>
                                </td>
                            </tr><?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
        <p class="nota">Regla provisional: se considera bajo inventario cuando la existencia es igual o inferior a 5
            unidades.</p>
    </main>
</body>

</html>