-- ARM Gym - Sistema de gestión administrativa
-- MySQL 8+ / MariaDB 10.4+

CREATE DATABASE IF NOT EXISTS arm_gym CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE arm_gym;

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS historial_pagos;
DROP TABLE IF EXISTS pagos;
DROP TABLE IF EXISTS mensualidades;
DROP TABLE IF EXISTS bitacora;
DROP TABLE IF EXISTS clientes;
DROP TABLE IF EXISTS usuarios;
DROP TABLE IF EXISTS roles;
DROP TABLE IF EXISTS tipos_pago;
DROP TABLE IF EXISTS configuraciones;

SET FOREIGN_KEY_CHECKS = 1;

-- Roles del sistema
CREATE TABLE roles (
    id TINYINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL,
    slug VARCHAR(30) NOT NULL UNIQUE,
    descripcion VARCHAR(255) DEFAULT NULL,
    INDEX idx_roles_slug (slug)
) ENGINE=InnoDB;

INSERT INTO roles (nombre, slug, descripcion) VALUES
('Administrador', 'administrador', 'Acceso completo al sistema'),
('Trabajador', 'trabajador', 'Acceso limitado a clientes y pagos');

-- Usuarios del sistema
CREATE TABLE usuarios (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(80) NOT NULL,
    apellido VARCHAR(80) NOT NULL DEFAULT '',
    email VARCHAR(120) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    rol_id TINYINT UNSIGNED NOT NULL,
    activo TINYINT(1) NOT NULL DEFAULT 1,
    ultimo_acceso DATETIME NULL,
    token_reset VARCHAR(64) NULL,
    token_expira DATETIME NULL,
    intentos_login TINYINT UNSIGNED NOT NULL DEFAULT 0,
    bloqueado_hasta DATETIME NULL,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (rol_id) REFERENCES roles(id),
    INDEX idx_usuarios_email (email),
    INDEX idx_usuarios_rol (rol_id),
    INDEX idx_usuarios_activo (activo)
) ENGINE=InnoDB;

-- Tipos de pago (semanal / mensual)
CREATE TABLE tipos_pago (
    id TINYINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL,
    slug VARCHAR(30) NOT NULL UNIQUE,
    dias_vigencia SMALLINT UNSIGNED NOT NULL,
    monto_sugerido DECIMAL(10,2) DEFAULT 0.00,
    activo TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB;

INSERT INTO tipos_pago (nombre, slug, dias_vigencia, monto_sugerido) VALUES
('Semanal', 'semanal', 7, 15.00),
('Mensual', 'mensual', 30, 50.00);

-- Clientes del gimnasio
CREATE TABLE clientes (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    foto VARCHAR(255) NULL,
    nombre VARCHAR(80) NOT NULL,
    apellido VARCHAR(80) NOT NULL,
    cedula VARCHAR(30) NOT NULL UNIQUE,
    telefono VARCHAR(20) NULL,
    email VARCHAR(120) NULL,
    direccion TEXT NULL,
    fecha_inscripcion DATE NOT NULL,
    tipo_plan ENUM('semanal', 'mensual') NOT NULL DEFAULT 'mensual',
    observaciones TEXT NULL,
    estado ENUM('activo', 'moroso', 'suspendido', 'retirado') NOT NULL DEFAULT 'activo',
    fecha_vencimiento DATE NULL,
    activo TINYINT(1) NOT NULL DEFAULT 1,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion TIMESTAMP NULL ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_clientes_cedula (cedula),
    INDEX idx_clientes_estado (estado),
    INDEX idx_clientes_vencimiento (fecha_vencimiento),
    INDEX idx_clientes_nombre (nombre, apellido),
    FULLTEXT idx_clientes_busqueda (nombre, apellido, cedula, email, telefono)
) ENGINE=InnoDB;

-- Mensualidades / períodos de membresía
CREATE TABLE mensualidades (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    cliente_id INT UNSIGNED NOT NULL,
    tipo_pago_id TINYINT UNSIGNED NOT NULL,
    monto DECIMAL(10,2) NOT NULL,
    fecha_inicio DATE NOT NULL,
    fecha_vencimiento DATE NOT NULL,
    estado ENUM('pagado', 'pendiente', 'vencido') NOT NULL DEFAULT 'pendiente',
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (cliente_id) REFERENCES clientes(id) ON DELETE CASCADE,
    FOREIGN KEY (tipo_pago_id) REFERENCES tipos_pago(id),
    INDEX idx_mensualidades_cliente (cliente_id),
    INDEX idx_mensualidades_estado (estado),
    INDEX idx_mensualidades_vencimiento (fecha_vencimiento)
) ENGINE=InnoDB;

-- Pagos registrados
CREATE TABLE pagos (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    cliente_id INT UNSIGNED NOT NULL,
    mensualidad_id INT UNSIGNED NULL,
    tipo_pago_id TINYINT UNSIGNED NOT NULL,
    monto DECIMAL(10,2) NOT NULL,
    fecha_pago DATETIME NOT NULL,
    fecha_vencimiento DATE NOT NULL,
    metodo_pago ENUM('efectivo', 'transferencia', 'pago_movil', 'tarjeta') NOT NULL,
    estado ENUM('pagado', 'pendiente', 'vencido') NOT NULL DEFAULT 'pagado',
    referencia VARCHAR(80) NULL,
    comprobante VARCHAR(255) NULL,
    observaciones TEXT NULL,
    usuario_id INT UNSIGNED NOT NULL,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (cliente_id) REFERENCES clientes(id) ON DELETE CASCADE,
    FOREIGN KEY (mensualidad_id) REFERENCES mensualidades(id) ON DELETE SET NULL,
    FOREIGN KEY (tipo_pago_id) REFERENCES tipos_pago(id),
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id),
    INDEX idx_pagos_cliente (cliente_id),
    INDEX idx_pagos_fecha (fecha_pago),
    INDEX idx_pagos_estado (estado),
    INDEX idx_pagos_metodo (metodo_pago)
) ENGINE=InnoDB;

-- Historial de cambios en pagos
CREATE TABLE historial_pagos (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    pago_id INT UNSIGNED NOT NULL,
    usuario_id INT UNSIGNED NOT NULL,
    accion VARCHAR(50) NOT NULL,
    datos_anteriores JSON NULL,
    datos_nuevos JSON NULL,
    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (pago_id) REFERENCES pagos(id) ON DELETE CASCADE,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id),
    INDEX idx_historial_pago (pago_id)
) ENGINE=InnoDB;

-- Bitácora de actividad del sistema (OBLIGATORIO)
CREATE TABLE bitacora (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT UNSIGNED NULL,
    accion VARCHAR(80) NOT NULL,
    modulo VARCHAR(60) NOT NULL,
    descripcion TEXT NOT NULL,
    registro_id INT UNSIGNED NULL,
    datos_anteriores JSON NULL,
    datos_nuevos JSON NULL,
    ip VARCHAR(45) NULL,
    user_agent VARCHAR(255) NULL,
    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE SET NULL,
    INDEX idx_bitacora_fecha (fecha),
    INDEX idx_bitacora_modulo (modulo),
    INDEX idx_bitacora_usuario (usuario_id),
    INDEX idx_bitacora_accion (accion)
) ENGINE=InnoDB;

-- Configuración del gimnasio
CREATE TABLE configuraciones (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    clave VARCHAR(80) NOT NULL UNIQUE,
    valor TEXT NULL,
    tipo ENUM('texto', 'numero', 'booleano', 'json') NOT NULL DEFAULT 'texto',
    descripcion VARCHAR(255) NULL,
    fecha_actualizacion TIMESTAMP NULL ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO configuraciones (clave, valor, tipo, descripcion) VALUES
('gym_nombre', 'ARM Gym', 'texto', 'Nombre del gimnasio'),
('gym_telefono', '', 'texto', 'Teléfono de contacto'),
('gym_email', '', 'texto', 'Correo del gimnasio'),
('gym_direccion', '', 'texto', 'Dirección'),
('gym_logo', '', 'texto', 'Ruta del logo'),
('moneda_simbolo', '$', 'texto', 'Símbolo de moneda'),
('dias_alerta_vencimiento', '3', 'numero', 'Días antes de vencer para alertar'),
('tema', 'oscuro', 'texto', 'Tema de la interfaz');

-- Usuario administrador (contraseña: Admin123!)
INSERT INTO usuarios (nombre, apellido, email, password, rol_id) VALUES
('Administrador', 'Sistema', 'admin@gym.com', '$2y$10$8K1p/a0dL1LXMIgoEDFrwOfMQcg.PXnOJ1qH8qKxqKxqKxqKxqKxuq', 1);

-- Actualizar hash real del admin
-- Se generará al primer login o usar install.php

-- Datos de ejemplo
INSERT INTO usuarios (nombre, apellido, email, password, rol_id) VALUES
('María', 'López', 'trabajadora@gym.com', '$2y$10$8K1p/a0dL1LXMIgoEDFrwOfMQcg.PXnOJ1qH8qKxqKxqKxqKxqKxuq', 2);

INSERT INTO clientes (nombre, apellido, cedula, telefono, email, direccion, fecha_inscripcion, tipo_plan, estado, fecha_vencimiento) VALUES
('Juan', 'Pérez', '12345678', '555-0001', 'juan@email.com', 'Calle Principal 123', CURDATE(), 'mensual', 'activo', DATE_ADD(CURDATE(), INTERVAL 15 DAY)),
('María', 'García', '87654321', '555-0002', 'maria@email.com', 'Av. Central 456', CURDATE(), 'mensual', 'moroso', DATE_SUB(CURDATE(), INTERVAL 5 DAY)),
('Carlos', 'López', '11223344', '555-0003', 'carlos@email.com', NULL, CURDATE(), 'semanal', 'activo', DATE_ADD(CURDATE(), INTERVAL 3 DAY));
