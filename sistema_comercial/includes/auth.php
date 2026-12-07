<?php
declare(strict_types=1);
if (session_status() !== PHP_SESSION_ACTIVE) {
    ini_set('session.use_strict_mode', '1');
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off']);
    session_start();
}
function usuario_autenticado(): bool
{
    return isset($_SESSION['usuario_id'], $_SESSION['usuario_nombre']);
}
function exigir_login(): void
{
    if (!usuario_autenticado()) {
        header('Location: ' . app_url('login.php'));
        exit;
    }
}
function exigir_administrador(): void
{
    exigir_login();
    if (($_SESSION['usuario_rol'] ?? '') !== 'administrador') {
        http_response_code(403);
        exit('No tienes permisos para acceder a esta sección.');
    }
}
function escapar(mixed $valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}
function e(mixed $valor): string
{
    return escapar($valor);
}
function token_csrf(): string
{
    if (empty($_SESSION['csrf_token']))
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf_token'];
}
function validar_csrf(): void
{
    $v = $_POST['csrf_token'] ?? $_POST['token_csrf'] ?? '';
    if (!is_string($v) || !hash_equals(token_csrf(), $v)) {
        http_response_code(403);
        exit('La solicitud expiró o no pudo validarse. Regresa e inténtalo de nuevo.');
    }
}
function app_url(string $ruta = ''): string
{
    $script = str_replace('\\\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? '/'));
    $dir = rtrim(str_replace('\\\\', '/', dirname($script)), '/');
    // Cuando se ejecuta desde un módulo, vuelve a la carpeta raíz de la aplicación.
    $dir = preg_replace('#/(productos|ventas|inventario|informes|admin)$#', '', $dir);
    $base = ($dir === '' || $dir === '/') ? '/' : $dir . '/';
    return $base . ltrim($ruta, '/');
}
function redirigir(string $ruta): void
{
    header('Location: ' . $ruta);
    exit;
}
