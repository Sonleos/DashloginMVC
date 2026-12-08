-- =====================================================================
-- Base de datos del proyecto: empresa_mvc
-- Motor: MySQL 8.x / MariaDB
-- Codificación: utf8mb4
-- =====================================================================

CREATE DATABASE IF NOT EXISTS `empresa_mvc`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE `empresa_mvc`;

-- ---------------------------------------------------------------------
-- Tabla de usuarios del sistema
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `usuarios` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `nombre` VARCHAR(50) NOT NULL,
    `password_hash` VARCHAR(255) NOT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_usuarios_nombre` (`nombre`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Tabla de empleados
-- La cédula es única para impedir registros duplicados.
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `empleados` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `cedula` VARCHAR(20) NOT NULL,
    `nombre` VARCHAR(80) NOT NULL,
    `apellido` VARCHAR(80) NOT NULL,
    `correo` VARCHAR(120) NOT NULL,
    `cargo` VARCHAR(80) NOT NULL,
    `salario` DECIMAL(12, 2) NOT NULL,
    `fecha_ingreso` DATE NOT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_empleados_cedula` (`cedula`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Datos de ejemplo
-- INSERT IGNORE permite volver a ejecutar el script sin duplicar filas.
-- ---------------------------------------------------------------------
INSERT IGNORE INTO `empleados`
    (`cedula`, `nombre`, `apellido`, `correo`, `cargo`, `salario`, `fecha_ingreso`)
VALUES
    ('1710034065', 'María', 'Gómez', 'maria.gomez@empresa.test', 'Analista de Sistemas', 1850.00, '2023-02-15'),
    ('0923456789', 'Carlos', 'Pérez', 'carlos.perez@empresa.test', 'Jefe de Ventas', 2400.50, '2021-08-01'),
    ('0104567890', 'Ana', 'Torres', 'ana.torres@empresa.test', 'Contadora', 2100.00, '2022-11-10'),
    ('1723456781', 'Luis', 'Herrera', 'luis.herrera@empresa.test', 'Técnico de Soporte', 1250.75, '2024-04-22');
