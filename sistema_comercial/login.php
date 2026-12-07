<?php
declare(strict_types=1);
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
if (usuario_autenticado()) {
  header('Location: index.php');
  exit;
}
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (!hash_equals(token_csrf(), (string) ($_POST['csrf_token'] ?? '')))
    $error = 'La sesión del formulario expiró. Recarga e inténtalo nuevamente.';
  else {
    $usuario = trim((string) ($_POST['usuario'] ?? ''));
    $clave = (string) ($_POST['clave'] ?? '');
    if ($usuario === '' || $clave === '')
      $error = 'Escribe tu usuario y contraseña.';
    else {
      $s = $pdo->prepare('SELECT id,nombre,usuario,password_hash,rol FROM usuarios WHERE usuario=? AND estado=1 LIMIT 1');
      $s->execute([$usuario]);
      $u = $s->fetch();
      if ($u && password_verify($clave, (string) $u['password_hash'])) {
        if (password_needs_rehash((string) $u['password_hash'], PASSWORD_DEFAULT)) {
          $up = $pdo->prepare('UPDATE usuarios SET password_hash=? WHERE id=?');
          $up->execute([password_hash($clave, PASSWORD_DEFAULT), (int) $u['id']]);
        }
        session_regenerate_id(true);
        $_SESSION['usuario_id'] = (int) $u['id'];
        $_SESSION['usuario_nombre'] = $u['nombre'];
        $_SESSION['usuario_rol'] = $u['rol'];
        header('Location: index.php');
        exit;
      }
      $error = 'Usuario o contraseña incorrectos. Si es el administrador inicial, utiliza la herramienta de recuperación local incluida.';
    }
  }
}
?><!doctype html>
<html lang="es">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Acceso | Sistema Comercial</title>
  <link rel="stylesheet" href="<?= e(app_url('public/css/estilos.css')) ?>?v=2">
  <style>
    html,
    body {
      min-height: 100%;
    }

    body.login-page {
      margin: 0;
      min-height: 100vh;
      background: radial-gradient(circle at 15% 15%, #315783 0, transparent 34%), linear-gradient(135deg, #101d31, #203c60 62%, #315b88);
      display: grid;
      place-items: center;
      padding: 28px;
      box-sizing: border-box;
      font-family: Inter, system-ui, -apple-system, "Segoe UI", sans-serif;
      color: #1d2939
    }

    .login-shell {
      width: min(460px, 100%);
      margin: auto
    }

    .login-brand {
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 12px;
      color: #fff;
      font-weight: 800;
      letter-spacing: 1.7px;
      font-size: 12px;
      margin: 0 0 22px
    }

    .brand-mark {
      width: 44px;
      height: 44px;
      border-radius: 13px;
      background: #477be0;
      display: grid;
      place-items: center;
      color: #fff;
      font-size: 15px;
      box-shadow: 0 8px 22px #07162d55
    }

    .login-card {
      background: #fff;
      border: 1px solid #e8edf5;
      border-radius: 20px;
      padding: 40px;
      box-shadow: 0 28px 80px #07162d66
    }

    .login-card .eyebrow {
      font-size: 10px;
      letter-spacing: 1.6px;
      color: #4773c7;
      font-weight: 800;
      margin: 0 0 10px
    }

    .login-card h1 {
      font-size: 28px;
      letter-spacing: -.8px;
      margin: 0 0 8px;
      color: #17263b
    }

    .login-card>.muted {
      color: #738096;
      font-size: 13px;
      line-height: 1.6;
      margin: 0 0 25px
    }

    .form-stack {
      display: grid;
      gap: 17px
    }

    .form-stack label {
      display: grid;
      gap: 8px;
      color: #39485e;
      font-weight: 650;
      font-size: 12px
    }

    .form-stack input {
      width: 100%;
      box-sizing: border-box;
      border: 1px solid #dce3ed;
      border-radius: 9px;
      padding: 13px 14px;
      font: inherit;
      color: #1d2939;
      background: #fbfcfe;
      outline: none;
      transition: .15s
    }

    .form-stack input:focus {
      border-color: #477be0;
      box-shadow: 0 0 0 4px #477be01c;
      background: #fff
    }

    .btn.primary.full {
      width: 100%;
      border: 0;
      border-radius: 9px;
      padding: 14px;
      background: #315fc0;
      color: #fff;
      font-weight: 750;
      font-size: 13px;
      cursor: pointer;
      box-shadow: 0 8px 18px #315fc033
    }

    .btn.primary.full:hover {
      background: #274fa5
    }

    .login-foot {
      text-align: center;
      color: #9aa5b5;
      font-size: 10px;
      margin: 22px 0 0
    }

    .copyright {
      text-align: center;
      color: #d4deeb;
      font-size: 11px;
      margin: 18px 0 0
    }

    .alert.error {
      background: #fff1f1;
      border: 1px solid #ffdada;
      color: #a93636;
      padding: 12px 14px;
      border-radius: 9px;
      font-size: 12px;
      margin: 14px 0
    }

    .alert.success {
      background: #eaf8f0;
      color: #16734f;
      padding: 12px 14px;
      border-radius: 9px
    }

    @media(max-width:520px) {
      .login-card {
        padding: 29px 23px
      }

      .login-card h1 {
        font-size: 24px
      }
    }
  </style>
</head>

<body class="login-page">
  <main class="login-shell">
    <div class="login-brand">
      <div class="brand-mark">IRIS</div><span>Sistema para la gestión y automatización de 
inventarios y ventas</span>
    </div>
    <section class="login-card">
      <p class="eyebrow">BIENVENIDO</p>
      <h1>Inicia sesión</h1>
      <p class="muted">Administra productos, inventario y ventas desde un solo lugar.</p><?php if ($error): ?>
        <div class="alert error"><?= e($error) ?></div><?php endif; ?><?php if (isset($_GET['salio'])): ?>
        <div class="alert success">Sesión cerrada correctamente.</div><?php endif; ?>
      <form method="post" class="form-stack"><input type="hidden" name="csrf_token"
          value="<?= e(token_csrf()) ?>"><label>Usuario<input name="usuario" maxlength="60" required
            autocomplete="username" autofocus></label><label>Contraseña<input type="password" name="clave" required
            autocomplete="current-password"></label><button class="btn primary full" type="submit">Ingresar al sistema
          <span>→</span></button></form>
      <p class="login-foot">Acceso privado · Gestión de inventario y ventas</p>
    </section>
    <p class="copyright">© <?= date('Y') ?> Sistema de Gestión Comercial</p>
  </main>
</body>

</html>