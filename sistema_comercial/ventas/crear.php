<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/comun.php';
exigir_administrador();
$productos = obtener_productos_activos($pdo);
$error = $_GET['error'] ?? '';
?><!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nueva venta</title>
    <link rel="stylesheet" href="../public/css/estilos.css">
</head>

<body>
    <header class="encabezado">
        <div class="contenedor">
            <h1>Registrar venta</h1>
            <p>Agrega uno o varios productos a la operación</p>
        </div>
    </header>
    <main class="contenedor pagina">
        <p><a href="index.php">← Volver a ventas</a></p><?php if ($error): ?>
            <p class="errores">Revisa los datos. No se permiten cantidades inválidas ni ventas superiores a las existencias.
            </p><?php endif; ?>
        <form class="formulario" method="post" action="guardar.php"><input type="hidden" name="token_csrf"
                value="<?= e(token_csrf()) ?>"><label>Nombre del cliente (opcional)<input name="cliente" maxlength="120"
                    placeholder="Consumidor final"></label>
            <div id="lineas">
                <div class="linea-venta dos-columnas"><label>Producto<select name="producto_id[]" required>
                            <option value="">Seleccione...</option><?php foreach ($productos as $x): ?>
                                <option value="<?= (int) $x['id'] ?>" data-precio="<?= e($x['precio']) ?>"
                                    data-stock="<?= e($x['existencia']) ?>"><?= e($x['nombre']) ?> — stock
                                    <?= e($x['existencia']) ?></option><?php endforeach; ?>
                        </select></label><label>Cantidad<input name="cantidad[]" type="number" min="0.01" step="0.01"
                            required></label></div>
            </div>
            <p><button class="boton-secundario" type="button" onclick="agregarLinea()">＋ Agregar otro producto</button>
            </p>
            <p class="etiqueta">El precio aplicado será el precio vigente del producto al momento de registrar la venta.
            </p><button class="boton" type="submit">Confirmar venta</button>
        </form>
    </main>
    <script>
        function agregarLinea() { const base = document.querySelector('.linea-venta'); const copia = base.cloneNode(true); copia.querySelectorAll('select,input').forEach(x => x.value = ''); const quitar = document.createElement('button'); quitar.type = 'button'; quitar.className = 'boton-secundario'; quitar.textContent = 'Quitar línea'; quitar.onclick = () => copia.remove(); copia.appendChild(quitar); document.getElementById('lineas').appendChild(copia); }
    </script>
    <footer>
        <p>Prototipo académico — Proyecto de grado</p>
    </footer>
</body>

</html>