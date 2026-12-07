<?php
declare(strict_types=1);
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
exigir_login();
$productos = (int) $pdo->query('SELECT COUNT(*) FROM productos WHERE estado=1')->fetchColumn();
$categorias = (int) $pdo->query('SELECT COUNT(*) FROM categorias WHERE estado=1')->fetchColumn();
$existencias = (float) $pdo->query('SELECT COALESCE(SUM(existencia),0) FROM productos WHERE estado=1')->fetchColumn();
$ventasHoy = (float) $pdo->query('SELECT COALESCE(SUM(total),0) FROM ventas WHERE DATE(fecha)=CURDATE()')->fetchColumn();
$ventasMes = (float) $pdo->query('SELECT COALESCE(SUM(total),0) FROM ventas WHERE YEAR(fecha)=YEAR(CURDATE()) AND MONTH(fecha)=MONTH(CURDATE())')->fetchColumn();
$bajo = (int) $pdo->query('SELECT COUNT(*) FROM productos WHERE estado=1 AND existencia<=5')->fetchColumn();
$recientes = $pdo->query('SELECT v.id,v.fecha,v.total,COALESCE(c.nombre,"Consumidor final") cliente FROM ventas v LEFT JOIN clientes_ventas c ON c.id=v.cliente_id ORDER BY v.fecha DESC LIMIT 5')->fetchAll();
?><!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Panel | Sistema Comercial</title>
    <link rel="stylesheet" href="public/css/estilos.css">
</head>

<body>
    <div class="app-layout">
        <aside class="sidebar"><a class="brand" href="index.php"><span class="brand-mark">SC</span><span>Sistema
                    Comercial<small>Panel de gestión</small></span></a>
            <nav class="side-nav"><span class="nav-caption">GENERAL</span><a class="active" href="index.php">▦ &nbsp;
                    Dashboard</a><span class="nav-caption">OPERACIÓN</span><a href="productos/index.php">▣ &nbsp;
                    Productos</a><a href="inventario/index.php">▤ &nbsp; Inventario</a><a href="ventas/index.php">＄
                    &nbsp; Ventas</a><span class="nav-caption">ANÁLISIS</span><a href="informes/index.php">▥ &nbsp;
                    Informes</a><?php if (($_SESSION['usuario_rol'] ?? '') === 'administrador'): ?><span
                        class="nav-caption">CONFIGURACIÓN</span><a href="admin/usuarios.php">♙ &nbsp;
                        Usuarios</a><?php endif; ?></nav>
            <div class="sidebar-bottom">
                <div class="user-mini"><span
                        class="avatar"><?= e(strtoupper(substr((string) $_SESSION['usuario_nombre'], 0, 1))) ?></span><span><?= e($_SESSION['usuario_nombre']) ?><small><?= e(ucfirst((string) $_SESSION['usuario_rol'])) ?></small></span>
                </div><a class="logout-link" href="logout.php">Cerrar sesión ↗</a>
            </div>
        </aside>
        <main class="main-area">
            <header class="topbar">
                <div><span class="eyebrow">RESUMEN GENERAL</span>
                    <h1>Dashboard</h1>
                </div>
                <div class="top-user">Hola, <strong><?= e($_SESSION['usuario_nombre']) ?></strong><span
                        class="status-dot"></span></div>
            </header>
            <section class="page-content">
                <div class="welcome-row">
                    <div>
                        <h2>Bienvenido al sistema</h2>
                        <p>Este es el resumen de la actividad comercial registrada.</p>
                    </div><span class="date-chip"><?= date('d/m/Y') ?></span>
                </div>
                <div class="stats-grid">
                    <article class="stat-card"><span class="stat-icon blue">▣</span><span class="stat-label">Productos
                            activos</span><strong><?= number_format($productos) ?></strong><small>En catálogo</small>
                    </article>
                    <article class="stat-card"><span class="stat-icon violet">▤</span><span class="stat-label">Unidades
                            en
                            inventario</span><strong><?= number_format($existencias, 2, ',', '.') ?></strong><small><?= $bajo ?>
                            productos con existencia ≤ 5</small></article>
                    <article class="stat-card"><span class="stat-icon green">＄</span><span class="stat-label">Ventas del
                            mes</span><strong>$<?= number_format($ventasMes, 0, ',', '.') ?></strong><small>Hoy:
                            $<?= number_format($ventasHoy, 0, ',', '.') ?></small></article>
                    <article class="stat-card"><span class="stat-icon amber">▦</span><span class="stat-label">Categorías
                            activas</span><strong><?= number_format($categorias) ?></strong><small>Clasificación de
                            productos</small></article>
                </div>
                <div class="content-grid">
                    <section class="panel">
                        <div class="panel-head">
                            <div>
                                <h3>Ventas recientes</h3>
                                <p>Últimas operaciones registradas</p>
                            </div><a href="ventas/index.php">Ver todas →</a>
                        </div>
                        <div class="table-wrap">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Venta</th>
                                        <th>Cliente</th>
                                        <th>Fecha</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>
                                <tbody><?php if (!$recientes): ?>
                                        <tr>
                                            <td colspan="4" class="empty">Todavía no hay ventas registradas.</td>
                                        </tr><?php else:
                                    foreach ($recientes as $v): ?>
                                            <tr>
                                                <td>#<?= (int) $v['id'] ?></td>
                                                <td><?= e($v['cliente']) ?></td>
                                                <td><?= e($v['fecha']) ?></td>
                                                <td class="money">$<?= number_format((float) $v['total'], 2, ',', '.') ?></td>
                                            </tr><?php endforeach; endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </section>
                    <section class="panel shortcuts">
                        <div class="panel-head">
                            <div>
                                <h3>Accesos rápidos</h3>
                                <p>Continúa con una tarea</p>
                            </div>
                        </div><?php if (($_SESSION['usuario_rol'] ?? '') === 'administrador'): ?><a
                                href="productos/crear.php">＋ <span><b>Registrar producto</b><small>Agregar un producto al
                                        catálogo</small></span></a><a href="ventas/crear.php">＄ <span><b>Registrar
                                        venta</b><small>Crear una nueva operación</small></span></a><a
                                href="inventario/index.php">↗ <span><b>Movimiento de inventario</b><small>Registrar entrada,
                                        salida o ajuste</small></span></a><?php endif; ?><a href="informes/index.php">▥
                            <span><b>Consultar informes</b><small>Revisar resultados del negocio</small></span></a>
                    </section>
                </div>
                <footer class="app-footer">Sistema de Gestión Comercial </footer>
            </section>
        </main>
    </div>
</body>

</html>