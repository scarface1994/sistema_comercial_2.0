SISTEMA DE GESTIÓN COMERCIAL — ITERACIÓN INTEGRADA

Requisitos: XAMPP con Apache, MySQL/MariaDB y PHP 8.0 o superior.

INSTALACIÓN
1. Copiar la carpeta sistema_comercial en C:\xampp\htdocs\.
2. Iniciar Apache y MySQL desde XAMPP.
3. Abrir http://localhost/phpmyadmin.
4. Importar database/sistema_comercial.sql. Si ya existe la base, importar el archivo completo: las tablas se crean con IF NOT EXISTS. No borres datos existentes.
5. Revisar config/database.php. En XAMPP estándar suele usarse usuario root y contraseña vacía.
6. Abrir http://localhost/sistema_comercial/.

MÓDULOS
- Productos: listado, creación, edición y desactivación (archivos de la carpeta productos).
- Inventario: entradas, salidas y ajustes. Las salidas no pueden superar la existencia disponible.
- Ventas: una venta admite varias líneas; se registra cabecera y detalle y se descuenta el inventario dentro de una transacción. También se registra el movimiento de salida automático.

REGLAS IMPORTANTES
- El campo productos.existencia representa la existencia actual.
- En inventario, Entrada suma; Salida resta; Ajuste establece la existencia al valor indicado.
- Las ventas usan el precio vigente del producto al confirmar la operación.
- No se incluye todavía autenticación/roles, impuestos, devoluciones, compras a proveedores ni facturación electrónica.
- La importación SQL y las pruebas funcionales deben realizarse en el equipo local. El código no se considera validado en entorno real hasta completar dichas pruebas.
