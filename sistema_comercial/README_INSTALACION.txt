SISTEMA COMERCIAL - VERSION INTEGRADA
====================================

CONTENIDO
- Login y cierre de sesión.
- Dashboard profesional.
- Productos (crear, listar, editar y desactivar).
- Inventario (entradas, salidas y ajustes).
- Ventas (registro, detalle y descuento de inventario).
- Informes de ventas por rango de fechas, productos más vendidos e inventario.
- Administración de usuarios (crear, activar/desactivar y restablecer contraseña).
- Roles: administrador y consulta.

IMPORTANTE: ESTA VERSION UTILIZA LA BASE DE DATOS EXISTENTE `sistema_comercial`.
El SQL que compartiste ya contiene las tablas y columnas requeridas. No importes otro dump y no borres tus datos.

INSTALACION EN XAMPP
1. Haz copia de seguridad de la carpeta actual y de la base de datos.
2. Descomprime la carpeta `sistema_comercial` dentro de C:\xampp\htdocs\
   La ruta final debe ser C:\xampp\htdocs\sistema_comercial\index.php
3. En XAMPP inicia Apache y MySQL.
4. Revisa config/database.php. Por defecto usa host localhost, base sistema_comercial,
   usuario root y contraseña vacía (configuración habitual de XAMPP).
5. Abre http://localhost/sistema_comercial/login.php

RECUPERAR EL ADMINISTRADOR EXISTENTE
Como el dump contiene un usuario `1` pero no sabemos la contraseña original:
1. Abre SOLO desde el mismo computador: http://localhost/sistema_comercial/restablecer_admin_local.php
2. Usuario administrador: 1
3. Escribe y confirma una contraseña nueva de mínimo 8 caracteres.
4. Ingresa por http://localhost/sistema_comercial/login.php
5. INMEDIATAMENTE elimina `restablecer_admin_local.php` de la carpeta del proyecto.
   La herramienta solo acepta conexiones locales (127.0.0.1 o ::1), pero debe borrarse tras usarla.

GESTION DE USUARIOS
Una vez dentro, entra en Usuarios desde el menú. Solo el rol administrador puede acceder.
Puedes crear usuarios con rol administrador o consulta, activar/desactivar cuentas y cambiar contraseñas.

PRUEBAS RECOMENDADAS
- Iniciar sesión con administrador.
- Crear una cuenta de consulta y comprobar que puede ingresar.
- Confirmar que la cuenta consulta no ve el módulo Usuarios.
- Crear un producto, registrar entrada/salida y comprobar existencia.
- Registrar una venta y verificar el descuento automático de inventario.
- Consultar informes con un rango de fechas que incluya ventas existentes.
- Cerrar sesión y comprobar que las páginas protegidas redirigen al login.

NOTAS
- Los informes consultan las tablas reales ventas, detalle_ventas, productos y movimientos_inventario.
- El SQL incluido define las siete tablas necesarias. La tabla usuarios se crea con CREATE TABLE IF NOT EXISTS, por lo que una tabla existente y sus registros se conservan.
- El proyecto está preparado para la ruta /sistema_comercial. Si cambias el nombre de la carpeta,
  actualiza app_url() en includes/auth.php.
- No se puede afirmar que la conexión a tu MySQL local fue probada desde este entorno; debes completar
  las pruebas anteriores en tu XAMPP.
