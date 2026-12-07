<?php
declare(strict_types=1);
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';

$total = (int) $pdo->query('SELECT COUNT(*) FROM usuarios')->fetchColumn();
$mensaje = '';
if ($total > 0) {
    http_response_code(403);
    exit('La configuración inicial ya fue realizada. Por seguridad, elimina el archivo crear_admin.php.');
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validar_csrf()) {
        $mensaje = 'La solicitud expiró. Recarga la página e inténtalo nuevamente.';
    } else {
        $nombre = trim((string)($_POST['nombre'] ?? ''));
        $usuario = trim((string)($_POST['usuario'] ?? ''));
        $clave = (string)($_POST['clave'] ?? '');
        if ($nombre === '' || $usuario === '' || strlen($clave) < 8) {
            $mensaje = 'Completa todos los campos. La contraseña debe tener mínimo 8 caracteres.';
        } else {
            $stmt = $pdo->prepare("INSERT INTO usuarios (nombre, usuario, password_hash, rol) VALUES (?, ?, ?, 'administrador')");
            $stmt->execute([$nombre, $usuario, password_hash($clave, PASSWORD_DEFAULT)]);
            header('Location: login.php?creado=1');
            exit;
        }
    }
}
?>
<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Crear administrador</title><link rel="stylesheet" href="public/css/estilos.css"></head>
<body class="fondo-login"><main class="caja-login"><h1>Crear administrador</h1><p>Configuración inicial del sistema. Este formulario solo funciona cuando todavía no hay usuarios.</p>
<?php if ($mensaje): ?><p class="alerta"><?= escapar($mensaje) ?></p><?php endif; ?>
<form method="post"><input type="hidden" name="csrf_token" value="<?= escapar(token_csrf()) ?>">
<label>Nombre completo</label><input name="nombre" required maxlength="120">
<label>Usuario</label><input name="usuario" required maxlength="60" autocomplete="username">
<label>Contraseña (mínimo 8 caracteres)</label><input type="password" name="clave" required minlength="8" autocomplete="new-password">
<button class="boton" type="submit">Crear administrador</button></form></main></body></html>
