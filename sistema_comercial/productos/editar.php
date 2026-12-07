<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/seguridad.php';
exigir_administrador();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    http_response_code(400);
    exit('Identificador de producto no válido.');
}
$stmt = $pdo->prepare('SELECT * FROM productos WHERE id = :id');
$stmt->execute([':id' => $id]);
$producto = $stmt->fetch();
if (!$producto) {
    http_response_code(404);
    exit('No se encontró el producto solicitado.');
}
$categorias = $pdo->query('SELECT id, nombre FROM categorias WHERE estado = 1 ORDER BY nombre')->fetchAll();
$errores = [];
$datos = ['nombre' => $producto['nombre'], 'categoria_id' => $producto['categoria_id'] ?? '', 'descripcion' => $producto['descripcion'] ?? '', 'unidad_medida' => $producto['unidad_medida'], 'precio' => $producto['precio'], 'estado' => (string) $producto['estado']];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validar_csrf();
    foreach ($datos as $campo => $valor)
        $datos[$campo] = trim((string) ($_POST[$campo] ?? $valor));
    if ($datos['nombre'] === '' || mb_strlen($datos['nombre']) > 150)
        $errores[] = 'El nombre es obligatorio y debe tener máximo 150 caracteres.';
    if ($datos['descripcion'] !== '' && mb_strlen($datos['descripcion']) > 255)
        $errores[] = 'La descripción no puede superar 255 caracteres.';
    if ($datos['unidad_medida'] === '' || mb_strlen($datos['unidad_medida']) > 30)
        $errores[] = 'Indica una unidad de medida de máximo 30 caracteres.';
    foreach (['precio'] as $campo)
        if (!is_numeric($datos[$campo]) || (float) $datos[$campo] < 0)
            $errores[] = ucfirst($campo) . ' debe ser un número igual o mayor que cero.';
    if (!in_array($datos['estado'], ['0', '1'], true))
        $errores[] = 'Selecciona un estado válido.';
    $categoriaId = $datos['categoria_id'] === '' ? null : filter_var($datos['categoria_id'], FILTER_VALIDATE_INT);
    if ($datos['categoria_id'] !== '' && ($categoriaId === false || !in_array((int) $categoriaId, array_column($categorias, 'id'))))
        $errores[] = 'Selecciona una categoría válida.';
    if (!$errores) {
        $stmt = $pdo->prepare('UPDATE productos SET categoria_id=:categoria_id, nombre=:nombre, descripcion=:descripcion, unidad_medida=:unidad, precio=:precio, estado=:estado WHERE id=:id');
        $stmt->execute([':categoria_id' => $categoriaId ?: null, ':nombre' => $datos['nombre'], ':descripcion' => $datos['descripcion'] !== '' ? $datos['descripcion'] : null, ':unidad' => $datos['unidad_medida'], ':precio' => $datos['precio'], ':estado' => $datos['estado'], ':id' => $id]);
        redirigir('index.php?mensaje=actualizado');
    }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar producto</title>
    <link rel="stylesheet" href="../public/css/estilos.css">
</head>

<body>
    <header class="encabezado">
        <div class="contenedor">
            <h1>Editar producto</h1>
            <p>Modifica la información registrada</p>
        </div>
    </header>
    <main class="contenedor pagina">
        <p><a href="index.php">← Volver al listado</a></p>
        <?php if ($errores): ?>
            <div class="errores"><strong>Revisa la información:</strong>
                <ul><?php foreach ($errores as $error): ?>
                        <li><?= e($error) ?></li><?php endforeach; ?>
                </ul>
            </div><?php endif; ?>
        <form class="formulario" method="post"><input type="hidden" name="token_csrf" value="<?= e(token_csrf()) ?>">
            <label>Nombre del producto *<input name="nombre" maxlength="150" required
                    value="<?= e($datos['nombre']) ?>"></label>
            <label>Categoría<select name="categoria_id">
                    <option value="">Sin categoría</option><?php foreach ($categorias as $categoria): ?>
                        <option value="<?= (int) $categoria['id'] ?>"
                            <?= (string) $datos['categoria_id'] === (string) $categoria['id'] ? 'selected' : '' ?>>
                            <?= e($categoria['nombre']) ?></option><?php endforeach; ?>
                </select></label>
            <label>Descripción<textarea name="descripcion" maxlength="255"
                    rows="3"><?= e($datos['descripcion']) ?></textarea></label>
            <div class="dos-columnas"><label>Unidad de medida *<input name="unidad_medida" maxlength="30" required
                        value="<?= e($datos['unidad_medida']) ?>"></label><label>Precio *<input type="number"
                        name="precio" min="0" step="0.01" required
                        value="<?= e($datos['precio']) ?>"></label><label>Estado<select name="estado">
                        <option value="1" <?= $datos['estado'] === '1' ? 'selected' : '' ?>>Activo</option>
                        <option value="0" <?= $datos['estado'] === '0' ? 'selected' : '' ?>>Inactivo</option>
                    </select></label></div>
            <p class="etiqueta">La existencia se administra desde el módulo de inventario para conservar el historial de
                movimientos.</p>
            <div class="barra-acciones"><button class="boton" type="submit">Guardar cambios</button><a
                    href="index.php">Cancelar</a></div>
        </form>
    </main>
    <footer>
        <p>Prototipo académico — Proyecto de grado</p>
    </footer>
</body>

</html>