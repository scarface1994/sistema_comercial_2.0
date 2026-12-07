<?php
declare(strict_types=1);
$ip = $_SERVER['REMOTE_ADDR'] ?? '';
if (!in_array($ip, ['127.0.0.1', '::1'], true)) {
    http_response_code(403);
    exit('Esta herramienta solo funciona desde el mismo computador donde está XAMPP.');
}
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
$mensaje = '';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim((string)($_POST['usuario'] ?? ''));
    $clave = (string)($_POST['clave'] ?? '');
    $confirmar = (string)($_POST['confirmar'] ?? '');
    if ($usuario === '' || strlen($clave) < 8) {
        $error = 'Escribe el usuario administrador y una contraseña de mínimo 8 caracteres.';
    } elseif ($clave !== $confirmar) {
        $error = 'Las contraseñas no coinciden.';
    } else {
        $buscar = $pdo->prepare("SELECT id FROM usuarios WHERE usuario = ? LIMIT 1");
        $buscar->execute([$usuario]);
        $id = $buscar->fetchColumn();
        if (!$id) {
            $error = 'No existe ese usuario en la tabla usuarios. Verifica el valor de la columna usuario.';
        } else {
            $actualizar = $pdo->prepare("UPDATE usuarios SET password_hash = ?, estado = 1, rol = 'administrador' WHERE id = ? LIMIT 1");
            $actualizar->execute([password_hash($clave, PASSWORD_DEFAULT), (int)$id]);
            $mensaje = 'Contraseña restablecida correctamente. Ya puedes ingresar al sistema. Por seguridad, elimina este archivo después de entrar.';
        }
    }
}
?><!doctype html>
<html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Recuperar acceso | Nexo Comercial</title>
<link rel="stylesheet" href="<?=e(app_url('public/css/estilos.css'))?>">
<style>body.login-page{margin:0;min-height:100vh;background:linear-gradient(135deg,#101d31,#315b88);display:grid;place-items:center;padding:25px;font-family:Inter,Arial,sans-serif}.login-shell{width:min(460px,100%)}.login-card{background:#fff;border-radius:18px;padding:35px;box-shadow:0 25px 70px #07162d66}.form-stack{display:grid;gap:15px}.form-stack label{display:grid;gap:7px;font-size:12px;font-weight:650}.form-stack input{padding:12px;border:1px solid #dce3ed;border-radius:8px}.btn{display:block;width:100%;padding:13px;border:0;border-radius:8px;background:#315fc0;color:#fff;font-weight:700;cursor:pointer}.alert{padding:12px;border-radius:8px;margin:12px 0}.error{background:#fff0f0;color:#a33}.success{background:#eaf8f0;color:#16734f}</style></head>
<body class="login-page"><main class="login-shell"><section class="login-card"><p class="eyebrow">RECUPERACIÓN LOCAL</p><h1>Restablecer administrador</h1><p>Usa esta herramienta una sola vez para recuperar el acceso en tu computador con XAMPP.</p>
<?php if ($mensaje): ?><div class="alert success"><?=e($mensaje)?></div><p><a href="<?=e(app_url('login.php'))?>">Ir al inicio de sesión</a></p><?php else: ?>
<?php if ($error): ?><div class="alert error"><?=e($error)?></div><?php endif; ?>
<form method="post" class="form-stack"><label>Usuario administrador<input name="usuario" value="1" required autocomplete="username"></label><label>Nueva contraseña<input type="password" name="clave" minlength="8" required autocomplete="new-password"></label><label>Confirmar contraseña<input type="password" name="confirmar" minlength="8" required autocomplete="new-password"></label><button class="btn" type="submit">Guardar nueva contraseña</button></form><?php endif; ?></section></main></body></html>
