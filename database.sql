CREATE DATABASE IF NOT EXISTS salontech_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE salontech_db;

CREATE TABLE estudiantes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    ci VARCHAR(20) NOT NULL UNIQUE,
    grupo VARCHAR(30) NOT NULL
);

CREATE TABLE materiales (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    codigo VARCHAR(40) NOT NULL UNIQUE,
    estado ENUM('disponible', 'prestado') NOT NULL DEFAULT 'disponible'
);

CREATE TABLE prestamos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    estudiante_id INT NOT NULL,
    material_id INT NOT NULL,
    fecha_prestamo DATE NOT NULL,
    fecha_devolucion DATE DEFAULT NULL,
    estado ENUM('activo', 'devuelto') NOT NULL DEFAULT 'activo',
    FOREIGN KEY (estudiante_id) REFERENCES estudiantes(id),
    FOREIGN KEY (material_id) REFERENCES materiales(id)
);

INSERT INTO estudiantes (nombre, ci, grupo) VALUES
('Lucas Ferreira', '48123456', '3B'),
('Valentina Sosa', '51234567', '3A');

INSERT INTO materiales (nombre, codigo, estado) VALUES
('Notebook HP ProBook', 'NB-001', 'disponible'),
('Proyector Epson HDMI', 'PR-002', 'disponible'),
('Cable HDMI 2m', 'CB-003', 'disponible');