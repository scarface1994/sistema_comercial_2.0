CREATE DATABASE IF NOT EXISTS sistema_comercial
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE sistema_comercial;

CREATE TABLE IF NOT EXISTS categorias (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL UNIQUE,
    descripcion VARCHAR(255) NULL,
    estado TINYINT(1) NOT NULL DEFAULT 1,
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS productos (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    categoria_id INT UNSIGNED NULL,
    nombre VARCHAR(150) NOT NULL,
    descripcion VARCHAR(255) NULL,
    unidad_medida VARCHAR(30) NOT NULL DEFAULT 'unidad',
    precio DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    existencia DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    estado TINYINT(1) NOT NULL DEFAULT 1,
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_productos_categoria
        FOREIGN KEY (categoria_id) REFERENCES categorias(id)
        ON UPDATE CASCADE ON DELETE SET NULL,
    CONSTRAINT chk_producto_precio CHECK (precio >= 0),
    CONSTRAINT chk_producto_existencia CHECK (existencia >= 0)
) ENGINE=InnoDB;

INSERT IGNORE INTO categorias (nombre, descripcion)
VALUES
('General', 'Categoría inicial para organizar productos'),
('Insumos', 'Materiales o insumos utilizados en la operación');


-- Estructuras adicionales para inventario y ventas (iteración integrada)
CREATE TABLE IF NOT EXISTS movimientos_inventario (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 producto_id INT UNSIGNED NOT NULL,
 tipo ENUM('entrada','salida','ajuste') NOT NULL,
 cantidad DECIMAL(12,2) NOT NULL,
 observacion VARCHAR(255) NULL,
 creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_movimientos_producto FOREIGN KEY(producto_id) REFERENCES productos(id),
 CONSTRAINT chk_movimiento_cantidad CHECK(cantidad > 0)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS clientes_ventas (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 nombre VARCHAR(120) NOT NULL UNIQUE,
 creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;


-- Tabla de usuarios para el inicio de sesión y la administración de cuentas.
-- IF NOT EXISTS conserva la tabla y los registros si ya existen.
CREATE TABLE IF NOT EXISTS usuarios (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nombre VARCHAR(120) NOT NULL,
    usuario VARCHAR(60) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    rol ENUM('administrador','consulta') NOT NULL DEFAULT 'consulta',
    estado TINYINT(1) NOT NULL DEFAULT 1,
    creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_usuarios_usuario (usuario)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS ventas (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 cliente_id INT UNSIGNED NULL,
 total DECIMAL(14,2) NOT NULL DEFAULT 0,
 fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_ventas_cliente FOREIGN KEY(cliente_id) REFERENCES clientes_ventas(id) ON DELETE SET NULL,
 CONSTRAINT chk_venta_total CHECK(total >= 0)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS detalle_ventas (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 venta_id BIGINT UNSIGNED NOT NULL,
 producto_id INT UNSIGNED NOT NULL,
 cantidad DECIMAL(12,2) NOT NULL,
 precio_unitario DECIMAL(12,2) NOT NULL,
 subtotal DECIMAL(14,2) NOT NULL,
 CONSTRAINT fk_detalle_venta FOREIGN KEY(venta_id) REFERENCES ventas(id),
 CONSTRAINT fk_detalle_producto FOREIGN KEY(producto_id) REFERENCES productos(id),
 CONSTRAINT chk_detalle_cantidad CHECK(cantidad > 0),
 CONSTRAINT chk_detalle_precio CHECK(precio_unitario >= 0)
) ENGINE=InnoDB;
