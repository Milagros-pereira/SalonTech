-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 07-12-2026 a las 22:15:26
-- Versión del servidor: 10.11.19-MariaDB
-- Versión de PHP: 8.5.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `salontech_db`
--

CREATE DATABASE IF NOT EXISTS `salontech_db`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
USE `salontech_db`;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `estudiantes`
--

CREATE TABLE `estudiantes` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `ci` varchar(20) NOT NULL,
  `grupo` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `estudiantes`
--

INSERT INTO `estudiantes` (`id`, `nombre`, `ci`, `grupo`) VALUES
(1, 'Lucas Ferreira', '48123456', '3B'),
(2, 'Valentina Sosa', '51234567', '3A'),
(4, 'Renzo', '56352221', '6A'),
(5, 'evelin pereira', '56716029', '3MC');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `materiales`
--

CREATE TABLE `materiales` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `codigo` varchar(40) NOT NULL,
  `estado` enum('disponible','prestado') NOT NULL DEFAULT 'disponible'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `materiales`
--

INSERT INTO `materiales` (`id`, `nombre`, `codigo`, `estado`) VALUES
(1, 'Notebook HP ProBook', 'NB-001', 'disponible'),
(2, 'Proyector Epson HDMI', 'PR-002', 'disponible'),
(3, 'Cable HDMI 2m', 'CB-003', 'disponible'),
(4, 'Macbook pro', 'MB-33', 'disponible');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `prestamos`
--

CREATE TABLE `prestamos` (
  `id` int(11) NOT NULL,
  `estudiante_id` int(11) NOT NULL,
  `material_id` int(11) NOT NULL,
  `fecha_prestamo` date NOT NULL,
  `fecha_devolucion` date DEFAULT NULL,
  `estado` enum('activo','devuelto') NOT NULL DEFAULT 'activo'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `prestamos`
--

INSERT INTO `prestamos` (`id`, `estudiante_id`, `material_id`, `fecha_prestamo`, `fecha_devolucion`, `estado`) VALUES
(1, 1, 1, '2026-12-06', '2026-12-06', 'devuelto'),
(2, 2, 1, '2026-12-06', '2026-12-06', 'devuelto'),
(3, 1, 1, '2026-12-06', '2026-12-06', 'devuelto'),
(4, 2, 1, '2026-12-06', '2026-12-06', 'devuelto'),
(5, 4, 4, '2026-12-06', '2026-12-06', 'devuelto'),
(6, 4, 4, '2026-12-06', '2026-12-06', 'devuelto'),
(7, 4, 4, '2026-12-06', '2026-12-06', 'devuelto'),
(8, 4, 4, '2026-12-06', '2026-12-06', 'devuelto'),
(9, 4, 4, '2026-12-06', '2026-12-06', 'devuelto'),
(10, 4, 4, '2026-12-06', '2026-12-06', 'devuelto'),
(11, 4, 4, '2026-12-06', '2026-12-06', 'devuelto'),
(12, 4, 4, '2026-12-07', '2026-12-07', 'devuelto'),
(13, 4, 4, '2026-12-07', '2026-12-07', 'devuelto'),
(14, 5, 3, '2026-12-07', '2026-12-07', 'devuelto'),
(15, 4, 4, '2026-12-07', '2026-12-07', 'devuelto'),
(16, 5, 1, '2026-12-07', '2026-12-07', 'devuelto'),
(17, 1, 2, '2026-12-07', '2026-12-07', 'devuelto'),
(18, 2, 3, '2026-12-07', '2026-12-07', 'devuelto');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `estudiantes`
--
ALTER TABLE `estudiantes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ci` (`ci`);

--
-- Indices de la tabla `materiales`
--
ALTER TABLE `materiales`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `codigo` (`codigo`);

--
-- Indices de la tabla `prestamos`
--
ALTER TABLE `prestamos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `estudiante_id` (`estudiante_id`),
  ADD KEY `material_id` (`material_id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `estudiantes`
--
ALTER TABLE `estudiantes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `materiales`
--
ALTER TABLE `materiales`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `prestamos`
--
ALTER TABLE `prestamos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `prestamos`
--
ALTER TABLE `prestamos`
  ADD CONSTRAINT `prestamos_ibfk_1` FOREIGN KEY (`estudiante_id`) REFERENCES `estudiantes` (`id`),
  ADD CONSTRAINT `prestamos_ibfk_2` FOREIGN KEY (`material_id`) REFERENCES `materiales` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
```[cite: 4]

Le agregué arriba el `CREATE DATABASE IF NOT EXISTS salontech_db` y `USE salontech_db` para que, si alguien importa ese archivo en otro equipo o phpMyAdmin desde cero, cree la base y las tablas sin tener que crearla a mano antes[cite: 4].

Guardá el archivo con `Ctrl + S` y hacé el `push` a GitHub. ¿Ya quedó guardado y subido?