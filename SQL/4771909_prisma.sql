-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: fdb1029.awardspace.net
-- Tiempo de generación: 30-11-2026 a las 03:12:23
-- Versión del servidor: 8.0.32
-- Versión de PHP: 8.1.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `4771909_prisma`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cursos_catalogo`
--

CREATE TABLE `cursos_catalogo` (
  `id` int NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `descripcion` varchar(255) DEFAULT NULL,
  `categoria` varchar(50) NOT NULL,
  `imagen` varchar(255) DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `fecha_creacion` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `cursos_catalogo`
--

INSERT INTO `cursos_catalogo` (`id`, `nombre`, `descripcion`, `categoria`, `imagen`, `activo`, `fecha_creacion`) VALUES
(1, 'Panadería y Repostería', 'Aprende panificación y pastelería desde cero', 'Panadería', NULL, 1, '2026-07-27 00:54:52'),
(2, 'Belleza Integral', 'Estilismo, barbería y cosmetología', 'Belleza', NULL, 1, '2026-07-27 00:54:52'),
(3, 'Auxiliar de Farmacia', 'Farmacología básica y atención al cliente', 'Farmacia', NULL, 1, '2026-07-27 00:54:52'),
(5, 'Mantenimiento de Aires', 'revisión, reparación, mantenimiento', 'Reparacion', NULL, 1, '2026-11-19 19:21:49'),
(6, 'Electricidad Residencial', 'Instalaciones eléctricas del hogar, lectura de planos y normas de seguridad', 'Electricidad', 'curso_portada_6_1785250800_8165a0.jpg', 1, '2026-07-28 15:10:00'),
(7, 'Cocina Profesional', 'Técnicas de cocina, cortes, salsas y presentación de platos', 'Cocina', 'curso_portada_7_1786374000_7b21f7.jpg', 1, '2026-08-10 16:30:00'),
(8, 'Computación Básica', 'Ofimática, internet seguro y manejo de archivos para el trabajo', 'Computación', 'curso_portada_8_1788620400_95ab9f.jpg', 1, '2026-09-05 14:45:00'),
(9, 'Mecánica Automotriz', 'Mantenimiento preventivo, frenos, suspensión y diagnóstico básico', 'Automotriz', 'curso_portada_9_1785250800_4a7b3c.jpg', 1, '2026-07-28 15:40:00');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cursos_galeria`
--

CREATE TABLE `cursos_galeria` (
  `id` int NOT NULL,
  `curso_id` int NOT NULL,
  `imagen` varchar(255) NOT NULL,
  `fecha_creacion` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `cursos_galeria`
--

INSERT INTO `cursos_galeria` (`id`, `curso_id`, `imagen`, `fecha_creacion`) VALUES
(1, 5, 'curso_gal_5_1795126642_4ce4c6.jpg', '2026-11-19 22:17:22'),
(2, 5, 'curso_gal_5_1795126661_3eeb81.jpg', '2026-11-19 22:17:41'),
(3, 6, 'curso_gal_6_1785250840_a6dd2b.jpg', '2026-07-28 15:10:00'),
(4, 6, 'curso_gal_6_1785250880_650662.jpg', '2026-07-28 15:10:00'),
(5, 7, 'curso_gal_7_1786374040_62e1f5.jpg', '2026-08-10 16:30:00'),
(6, 7, 'curso_gal_7_1786374080_3ae97a.jpg', '2026-08-10 16:30:00'),
(7, 8, 'curso_gal_8_1788620440_f3d54e.jpg', '2026-09-05 14:45:00'),
(8, 8, 'curso_gal_8_1788620480_79c24d.jpg', '2026-09-05 14:45:00'),
(9, 9, 'curso_gal_9_1785250840_013e00.jpg', '2026-07-28 15:40:00'),
(10, 9, 'curso_gal_9_1785250880_8f545b.jpg', '2026-07-28 15:40:00');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `inscripciones`
--

CREATE TABLE `inscripciones` (
  `id` int NOT NULL,
  `usuario_id` int NOT NULL,
  `profesor_id` int DEFAULT NULL,
  `curso` varchar(50) NOT NULL,
  `horario` varchar(50) NOT NULL,
  `especialidad` varchar(100) NOT NULL,
  `fecha_inscripcion` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `pedido_id` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `inscripciones`
--

INSERT INTO `inscripciones` (`id`, `usuario_id`, `profesor_id`, `curso`, `horario`, `especialidad`, `fecha_inscripcion`, `pedido_id`) VALUES
(1, 1, 1, 'Panadería', 'matutino', 'pan_comun', '2026-07-12 04:16:08', NULL),
(2, 2, 1, 'Panadería', 'vespertino', 'pasteleria', '2026-07-26 21:25:03', NULL),
(3, 4, 1, 'Panadería', 'matutino', 'pan_comun', '2026-07-29 00:22:58', NULL),
(4, 4, 3, 'Belleza', 'vespertino', 'estetica', '2026-07-29 00:24:54', NULL),
(5, 39, 3, 'Belleza', 'matutino', 'estetica', '2026-07-28 17:14:52', NULL),
(6, 43, 3, 'Belleza', 'matutino', 'estetica', '2026-07-29 15:57:20', NULL),
(7, 48, 5, 'Farmacia', 'sabados', 'farmacologia', '2026-07-29 22:53:38', NULL),
(8, 56, 12, 'Electricidad', 'intensivo', 'General', '2026-07-31 14:45:20', NULL),
(9, 34, 12, 'Electricidad', 'vespertino', 'General', '2026-07-31 17:53:56', NULL),
(10, 41, 15, 'Automotriz', 'intensivo', 'General', '2026-07-31 20:29:28', NULL),
(11, 8, 1, 'Panadería', 'intensivo', 'reposteria', '2026-08-01 16:23:15', NULL),
(12, 17, 5, 'Farmacia', 'sabados', 'inventario', '2026-08-02 15:17:07', NULL),
(13, 17, 3, 'Belleza', 'vespertino', 'unas', '2026-08-02 22:26:45', NULL),
(14, 35, 12, 'Electricidad', 'matutino', 'General', '2026-08-03 19:42:27', NULL),
(15, 56, 1, 'Panadería', 'vespertino', 'reposteria', '2026-08-03 23:39:34', NULL),
(16, 50, 1, 'Panadería', 'vespertino', 'pasteleria', '2026-08-04 15:13:41', NULL),
(17, 37, 3, 'Belleza', 'matutino', 'estilismo', '2026-08-04 15:48:58', NULL),
(18, 59, 12, 'Electricidad', 'matutino', 'General', '2026-08-04 18:37:54', NULL),
(19, 14, 5, 'Farmacia', 'sabados', 'inventario', '2026-08-04 21:27:38', NULL),
(20, 49, 15, 'Automotriz', 'intensivo', 'General', '2026-08-04 22:13:01', NULL),
(21, 51, 1, 'Panadería', 'vespertino', 'pasteleria', '2026-08-05 14:01:17', NULL),
(22, 33, 1, 'Panadería', 'matutino', 'reposteria', '2026-08-05 16:30:27', NULL),
(23, 46, 5, 'Farmacia', 'vespertino', 'inventario', '2026-08-05 17:15:55', NULL),
(24, 24, 12, 'Electricidad', 'intensivo', 'General', '2026-08-05 22:23:51', NULL),
(25, 41, 3, 'Belleza', 'matutino', 'estetica', '2026-08-07 15:44:03', NULL),
(26, 46, 3, 'Belleza', 'matutino', 'estilismo', '2026-08-07 19:32:12', NULL),
(27, 54, 5, 'Farmacia', 'vespertino', 'inventario', '2026-08-07 21:17:58', NULL),
(28, 36, 1, 'Panadería', 'matutino', 'reposteria', '2026-08-07 21:55:27', NULL),
(29, 40, 3, 'Belleza', 'matutino', 'estetica', '2026-08-08 13:42:56', NULL),
(30, 32, 15, 'Automotriz', 'vespertino', 'General', '2026-08-09 15:17:34', NULL),
(31, 15, 3, 'Belleza', 'matutino', 'estetica', '2026-08-09 16:54:37', NULL),
(32, 7, 12, 'Electricidad', 'intensivo', 'General', '2026-08-09 20:58:05', NULL),
(33, 10, 12, 'Electricidad', 'vespertino', 'General', '2026-08-10 21:49:00', NULL),
(34, 50, 5, 'Farmacia', 'sabados', 'farmacologia', '2026-08-11 13:59:48', NULL),
(35, 37, 10, 'Panadería', 'vespertino', 'pasteleria', '2026-08-13 17:37:38', NULL),
(36, 50, 13, 'Cocina', 'matutino', 'General', '2026-08-13 17:54:01', NULL),
(37, 45, 5, 'Farmacia', 'vespertino', 'farmacologia', '2026-08-13 18:48:01', NULL),
(38, 19, 5, 'Farmacia', 'sabados', 'inventario', '2026-08-14 18:56:26', NULL),
(39, 11, 11, 'Belleza', 'vespertino', 'unas', '2026-08-14 22:33:07', NULL),
(40, 13, 1, 'Panadería', 'vespertino', 'pan_comun', '2026-08-15 13:05:37', NULL),
(41, 5, 10, 'Panadería', 'matutino', 'pasteleria', '2026-08-15 15:34:55', NULL),
(42, 15, 15, 'Automotriz', 'vespertino', 'General', '2026-08-15 19:25:18', NULL),
(43, 35, 10, 'Panadería', 'vespertino', 'pan_comun', '2026-08-16 19:11:04', NULL),
(44, 40, 1, 'Panadería', 'vespertino', 'reposteria', '2026-08-16 20:15:20', NULL),
(45, 5, 3, 'Belleza', 'vespertino', 'estilismo', '2026-08-16 23:09:25', NULL),
(46, 53, 1, 'Panadería', 'matutino', 'pan_comun', '2026-08-17 15:45:32', NULL),
(47, 39, 5, 'Farmacia', 'vespertino', 'inventario', '2026-08-17 17:02:41', NULL),
(48, 60, 10, 'Panadería', 'matutino', 'pasteleria', '2026-08-17 22:30:37', NULL),
(49, 52, 11, 'Belleza', 'matutino', 'unas', '2026-08-18 15:11:13', NULL),
(50, 54, 13, 'Cocina', 'matutino', 'General', '2026-08-19 13:39:33', NULL),
(51, 24, 11, 'Belleza', 'matutino', 'unas', '2026-08-19 18:10:06', NULL),
(52, 31, 1, 'Panadería', 'vespertino', 'reposteria', '2026-08-20 16:19:40', NULL),
(53, 55, 15, 'Automotriz', 'matutino', 'General', '2026-08-20 20:24:38', NULL),
(54, 9, 15, 'Automotriz', 'vespertino', 'General', '2026-08-20 21:52:50', NULL),
(55, 58, 11, 'Belleza', 'vespertino', 'estetica', '2026-08-22 20:32:46', NULL),
(56, 18, 12, 'Electricidad', 'intensivo', 'General', '2026-08-22 23:39:34', NULL),
(57, 12, 10, 'Panadería', 'matutino', 'reposteria', '2026-08-24 20:13:38', NULL),
(58, 10, 3, 'Belleza', 'matutino', 'estilismo', '2026-08-25 17:27:59', NULL),
(59, 12, 5, 'Farmacia', 'vespertino', 'inventario', '2026-08-25 18:14:02', NULL),
(60, 44, 12, 'Electricidad', 'matutino', 'General', '2026-08-25 21:54:33', NULL),
(61, 8, 5, 'Farmacia', 'vespertino', 'inventario', '2026-08-25 22:06:24', NULL),
(62, 25, 1, 'Panadería', 'vespertino', 'pan_comun', '2026-08-28 15:06:50', NULL),
(63, 27, 5, 'Farmacia', 'vespertino', 'farmacologia', '2026-08-28 16:24:46', NULL),
(64, 9, 11, 'Belleza', 'matutino', 'estetica', '2026-08-28 17:08:44', NULL),
(65, 47, 5, 'Farmacia', 'vespertino', 'inventario', '2026-08-28 18:42:21', NULL),
(66, 28, 12, 'Electricidad', 'matutino', 'General', '2026-08-28 21:29:56', NULL),
(67, 13, 15, 'Automotriz', 'matutino', 'General', '2026-08-28 23:52:48', NULL),
(68, 14, 11, 'Belleza', 'matutino', 'estetica', '2026-08-29 14:40:11', NULL),
(69, 42, 12, 'Electricidad', 'matutino', 'General', '2026-08-29 16:38:11', NULL),
(70, 22, 5, 'Farmacia', 'vespertino', 'farmacologia', '2026-08-29 19:19:13', NULL),
(71, 23, 12, 'Electricidad', 'matutino', 'General', '2026-08-29 21:01:19', NULL),
(72, 37, 15, 'Automotriz', 'intensivo', 'General', '2026-08-30 23:34:49', NULL),
(73, 11, 10, 'Panadería', 'matutino', 'pasteleria', '2026-08-31 13:18:36', NULL),
(74, 30, 10, 'Panadería', 'vespertino', 'reposteria', '2026-08-31 18:46:58', NULL),
(75, 24, 1, 'Panadería', 'vespertino', 'pasteleria', '2026-08-31 19:44:16', NULL),
(76, 60, 5, 'Farmacia', 'sabados', 'farmacologia', '2026-08-31 20:53:41', NULL),
(77, 49, 1, 'Panadería', 'vespertino', 'pan_comun', '2026-09-01 13:04:03', NULL),
(78, 29, 15, 'Automotriz', 'vespertino', 'General', '2026-09-01 14:29:43', NULL),
(79, 25, 3, 'Belleza', 'matutino', 'estetica', '2026-09-01 15:21:52', NULL),
(80, 19, 1, 'Panadería', 'vespertino', 'pan_comun', '2026-09-01 15:29:25', NULL),
(81, 21, 1, 'Panadería', 'matutino', 'reposteria', '2026-09-01 15:48:16', NULL),
(82, 60, 13, 'Cocina', 'vespertino', 'General', '2026-09-01 16:04:25', NULL),
(83, 52, 13, 'Cocina', 'vespertino', 'General', '2026-09-01 18:20:38', NULL),
(84, 38, 3, 'Belleza', 'vespertino', 'estetica', '2026-09-01 22:30:05', NULL),
(85, 26, 10, 'Panadería', 'matutino', 'pan_comun', '2026-09-02 17:27:52', NULL),
(86, 16, 10, 'Panadería', 'matutino', 'pasteleria', '2026-09-02 17:53:48', NULL),
(87, 26, 3, 'Belleza', 'vespertino', 'unas', '2026-09-03 13:22:38', NULL),
(88, 48, 13, 'Cocina', 'matutino', 'General', '2026-09-04 13:11:27', NULL),
(89, 46, 1, 'Panadería', 'intensivo', 'pasteleria', '2026-09-05 18:45:36', NULL),
(90, 15, 13, 'Cocina', 'intensivo', 'General', '2026-09-07 13:35:09', NULL),
(91, 32, 13, 'Cocina', 'intensivo', 'General', '2026-09-07 16:41:30', NULL),
(92, 45, 13, 'Cocina', 'matutino', 'General', '2026-09-12 14:50:09', NULL),
(93, 8, 11, 'Belleza', 'matutino', 'estetica', '2026-09-13 21:15:27', NULL),
(94, 7, 10, 'Panadería', 'vespertino', 'reposteria', '2026-09-14 14:28:43', NULL),
(95, 30, 14, 'Computación', 'matutino', 'General', '2026-09-14 15:39:25', NULL),
(96, 57, 10, 'Panadería', 'matutino', 'pasteleria', '2026-09-14 21:46:31', NULL),
(97, 38, 10, 'Panadería', 'matutino', 'pasteleria', '2026-09-15 23:16:32', NULL),
(98, 14, 14, 'Computación', 'vespertino', 'General', '2026-09-17 16:14:42', NULL),
(99, 56, 11, 'Belleza', 'matutino', 'unas', '2026-09-17 21:45:09', NULL),
(100, 44, 10, 'Panadería', 'vespertino', 'reposteria', '2026-09-18 16:47:47', NULL),
(101, 30, 13, 'Cocina', 'intensivo', 'General', '2026-09-19 14:54:32', NULL),
(102, 40, 14, 'Computación', 'intensivo', 'General', '2026-09-19 15:08:56', NULL),
(103, 57, 13, 'Cocina', 'intensivo', 'General', '2026-09-20 17:18:47', NULL),
(104, 18, 11, 'Belleza', 'matutino', 'estetica', '2026-09-20 18:07:16', NULL),
(105, 34, 11, 'Belleza', 'matutino', 'unas', '2026-09-20 19:34:39', NULL),
(106, 16, 13, 'Cocina', 'intensivo', 'General', '2026-09-21 14:29:14', NULL),
(107, 6, 10, 'Panadería', 'intensivo', 'pasteleria', '2026-09-21 21:20:48', NULL),
(108, 18, 14, 'Computación', 'vespertino', 'General', '2026-09-24 20:08:35', NULL),
(109, 58, 14, 'Computación', 'intensivo', 'General', '2026-09-30 22:42:05', NULL),
(110, 43, 14, 'Computación', 'vespertino', 'General', '2026-10-05 18:42:51', NULL),
(111, 7, 14, 'Computación', 'matutino', 'General', '2026-10-09 16:58:30', NULL),
(112, 6, 9, 'Reparacion', 'vespertino', 'General', '2026-11-19 18:31:54', NULL),
(113, 20, 9, 'Reparacion', 'matutino', 'General', '2026-11-19 23:55:02', NULL),
(114, 58, 9, 'Reparacion', 'matutino', 'General', '2026-11-20 18:45:43', NULL),
(115, 31, 9, 'Reparacion', 'matutino', 'General', '2026-11-22 20:06:31', NULL),
(116, 43, 9, 'Reparacion', 'intensivo', 'General', '2026-11-23 14:00:35', NULL),
(117, 48, 9, 'Reparacion', 'vespertino', 'General', '2026-11-25 16:32:55', NULL),
(118, 33, 9, 'Reparacion', 'vespertino', 'General', '2026-11-25 19:00:15', NULL),
(119, 11, 9, 'Reparacion', 'intensivo', 'General', '2026-11-25 21:00:20', NULL),
(120, 1, 14, 'Computación', 'intensivo', 'General', '2026-11-29 11:36:53', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pagos`
--

CREATE TABLE `pagos` (
  `id` int NOT NULL,
  `inscripcion_id` int NOT NULL,
  `numero_cuota` tinyint NOT NULL,
  `monto` decimal(8,2) NOT NULL DEFAULT '40.00',
  `metodo_pago` enum('efectivo','transferencia','tarjeta') DEFAULT NULL,
  `estado` enum('pagado','pendiente') NOT NULL DEFAULT 'pagado',
  `fecha_vencimiento` date NOT NULL,
  `fecha_pago` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `pagos`
--

INSERT INTO `pagos` (`id`, `inscripcion_id`, `numero_cuota`, `monto`, `metodo_pago`, `estado`, `fecha_vencimiento`, `fecha_pago`) VALUES
(1, 1, 1, 40.00, 'tarjeta', 'pagado', '2026-08-22', '2026-07-13 04:24:08'),
(2, 1, 2, 40.00, 'efectivo', 'pagado', '2026-09-22', '2026-09-22 15:04:00'),
(3, 1, 3, 40.00, 'transferencia', 'pagado', '2026-10-22', '2026-10-22 19:16:00'),
(4, 2, 1, 40.00, 'transferencia', 'pagado', '2026-08-22', '2026-07-28 21:48:03'),
(5, 2, 2, 40.00, 'transferencia', 'pagado', '2026-09-22', '2026-09-30 21:06:00'),
(6, 2, 3, 40.00, 'tarjeta', 'pagado', '2026-10-22', '2026-10-24 18:28:00'),
(7, 3, 1, 40.00, 'tarjeta', 'pagado', '2026-08-22', '2026-07-30 00:25:58'),
(8, 3, 2, 40.00, 'efectivo', 'pagado', '2026-09-22', '2026-09-24 23:56:00'),
(9, 3, 3, 40.00, 'transferencia', 'pagado', '2026-10-22', '2026-10-22 23:44:00'),
(10, 4, 1, 40.00, 'efectivo', 'pagado', '2026-08-22', '2026-07-31 00:43:54'),
(11, 4, 2, 40.00, 'efectivo', 'pagado', '2026-09-22', '2026-09-22 21:00:00'),
(12, 4, 3, 40.00, 'tarjeta', 'pagado', '2026-10-22', '2026-10-22 20:09:00'),
(13, 5, 1, 40.00, 'transferencia', 'pagado', '2026-08-22', '2026-07-29 17:53:52'),
(14, 5, 2, 40.00, NULL, 'pendiente', '2026-09-22', NULL),
(15, 5, 3, 40.00, NULL, 'pendiente', '2026-10-22', NULL),
(16, 6, 1, 40.00, 'transferencia', 'pagado', '2026-08-22', '2026-07-29 16:04:20'),
(17, 6, 2, 40.00, 'transferencia', 'pagado', '2026-09-22', '2026-09-25 22:15:00'),
(18, 6, 3, 40.00, 'tarjeta', 'pagado', '2026-10-22', '2026-10-24 17:12:00'),
(19, 7, 1, 40.00, 'tarjeta', 'pagado', '2026-08-22', '2026-08-01 23:31:38'),
(20, 7, 2, 40.00, 'transferencia', 'pagado', '2026-09-22', '2026-09-24 18:54:00'),
(21, 7, 3, 40.00, 'efectivo', 'pagado', '2026-10-22', '2026-10-22 21:50:00'),
(22, 8, 1, 40.00, 'tarjeta', 'pagado', '2026-08-22', '2026-07-31 15:03:20'),
(23, 8, 2, 40.00, 'tarjeta', 'pagado', '2026-09-22', '2026-09-22 14:31:00'),
(24, 8, 3, 40.00, 'transferencia', 'pagado', '2026-10-22', '2026-10-30 18:07:00'),
(25, 8, 4, 40.00, NULL, 'pendiente', '2026-11-22', NULL),
(26, 9, 1, 40.00, 'efectivo', 'pagado', '2026-08-22', '2026-08-02 18:26:56'),
(27, 9, 2, 40.00, 'efectivo', 'pagado', '2026-09-22', '2026-09-24 21:28:00'),
(28, 9, 3, 40.00, 'efectivo', 'pagado', '2026-10-22', '2026-10-22 18:58:00'),
(29, 9, 4, 40.00, NULL, 'pendiente', '2026-11-22', NULL),
(30, 10, 1, 40.00, 'transferencia', 'pagado', '2026-08-22', '2026-08-01 20:54:28'),
(31, 10, 2, 40.00, 'tarjeta', 'pagado', '2026-09-22', '2026-09-22 22:41:00'),
(32, 10, 3, 40.00, 'efectivo', 'pagado', '2026-10-22', '2026-10-22 19:56:00'),
(33, 10, 4, 40.00, 'efectivo', 'pagado', '2026-11-22', '2026-11-24 18:17:00'),
(34, 11, 1, 40.00, 'transferencia', 'pagado', '2026-08-22', '2026-08-03 16:40:15'),
(35, 11, 2, 40.00, 'transferencia', 'pagado', '2026-09-22', '2026-09-22 14:16:00'),
(36, 11, 3, 40.00, 'transferencia', 'pagado', '2026-10-22', '2026-10-22 15:53:00'),
(37, 12, 1, 40.00, 'tarjeta', 'pagado', '2026-08-22', '2026-08-04 15:51:07'),
(38, 12, 2, 40.00, 'transferencia', 'pagado', '2026-09-22', '2026-09-22 14:59:00'),
(39, 12, 3, 40.00, 'tarjeta', 'pagado', '2026-10-22', '2026-10-22 15:41:00'),
(40, 13, 1, 40.00, 'efectivo', 'pagado', '2026-08-22', '2026-08-03 23:00:45'),
(41, 13, 2, 40.00, 'tarjeta', 'pagado', '2026-09-22', '2026-09-22 14:44:00'),
(42, 13, 3, 40.00, 'transferencia', 'pagado', '2026-10-22', '2026-10-24 15:47:00'),
(43, 14, 1, 40.00, 'transferencia', 'pagado', '2026-08-22', '2026-08-06 20:11:27'),
(44, 14, 2, 40.00, 'transferencia', 'pagado', '2026-09-22', '2026-09-22 19:22:00'),
(45, 14, 3, 40.00, 'tarjeta', 'pagado', '2026-10-22', '2026-10-22 20:50:00'),
(46, 14, 4, 40.00, 'transferencia', 'pagado', '2026-11-22', '2026-11-22 19:19:00'),
(47, 15, 1, 40.00, 'transferencia', 'pagado', '2026-08-22', '2026-08-04 23:48:34'),
(48, 15, 2, 40.00, 'tarjeta', 'pagado', '2026-09-22', '2026-09-23 18:30:00'),
(49, 15, 3, 40.00, NULL, 'pendiente', '2026-10-22', NULL),
(50, 16, 1, 40.00, 'tarjeta', 'pagado', '2026-08-22', '2026-08-06 15:41:41'),
(51, 16, 2, 40.00, 'efectivo', 'pagado', '2026-09-22', '2026-09-22 16:07:00'),
(52, 16, 3, 40.00, 'transferencia', 'pagado', '2026-10-22', '2026-10-22 23:49:00'),
(53, 17, 1, 40.00, 'efectivo', 'pagado', '2026-08-22', '2026-08-06 15:56:58'),
(54, 17, 2, 40.00, 'efectivo', 'pagado', '2026-09-22', '2026-09-27 16:35:00'),
(55, 17, 3, 40.00, 'tarjeta', 'pagado', '2026-10-22', '2026-10-23 23:16:00'),
(56, 18, 1, 40.00, 'efectivo', 'pagado', '2026-08-22', '2026-08-05 19:00:54'),
(57, 18, 2, 40.00, 'transferencia', 'pagado', '2026-09-22', '2026-09-22 18:26:00'),
(58, 18, 3, 40.00, 'efectivo', 'pagado', '2026-10-22', '2026-10-22 19:32:00'),
(59, 18, 4, 40.00, 'efectivo', 'pagado', '2026-11-22', '2026-11-22 17:52:00'),
(60, 19, 1, 40.00, 'transferencia', 'pagado', '2026-08-22', '2026-08-06 22:00:38'),
(61, 19, 2, 40.00, 'efectivo', 'pagado', '2026-09-22', '2026-09-27 18:10:00'),
(62, 19, 3, 40.00, 'transferencia', 'pagado', '2026-10-22', '2026-10-22 19:48:00'),
(63, 20, 1, 40.00, 'efectivo', 'pagado', '2026-08-22', '2026-08-04 22:51:01'),
(64, 20, 2, 40.00, 'efectivo', 'pagado', '2026-09-22', '2026-09-30 14:44:00'),
(65, 20, 3, 40.00, 'efectivo', 'pagado', '2026-10-22', '2026-10-25 21:07:00'),
(66, 20, 4, 40.00, 'efectivo', 'pagado', '2026-11-22', '2026-11-22 23:45:00'),
(67, 21, 1, 40.00, 'efectivo', 'pagado', '2026-08-22', '2026-08-07 14:18:17'),
(68, 21, 2, 40.00, 'transferencia', 'pagado', '2026-09-22', '2026-09-22 19:23:00'),
(69, 21, 3, 40.00, 'transferencia', 'pagado', '2026-10-22', '2026-10-24 16:00:00'),
(70, 22, 1, 40.00, 'transferencia', 'pagado', '2026-08-22', '2026-08-06 16:45:27'),
(71, 22, 2, 40.00, 'tarjeta', 'pagado', '2026-09-22', '2026-09-23 23:08:00'),
(72, 22, 3, 40.00, 'tarjeta', 'pagado', '2026-10-22', '2026-10-22 16:39:00'),
(73, 23, 1, 40.00, 'efectivo', 'pagado', '2026-08-22', '2026-08-07 17:53:55'),
(74, 23, 2, 40.00, 'tarjeta', 'pagado', '2026-09-22', '2026-09-23 15:56:00'),
(75, 23, 3, 40.00, 'transferencia', 'pagado', '2026-10-22', '2026-10-22 18:56:00'),
(76, 24, 1, 40.00, 'transferencia', 'pagado', '2026-08-22', '2026-08-08 22:43:51'),
(77, 24, 2, 40.00, 'transferencia', 'pagado', '2026-09-22', '2026-09-22 16:58:00'),
(78, 24, 3, 40.00, 'transferencia', 'pagado', '2026-10-22', '2026-10-30 18:11:00'),
(79, 24, 4, 40.00, 'transferencia', 'pagado', '2026-11-22', '2026-11-27 21:14:00'),
(80, 25, 1, 40.00, 'tarjeta', 'pagado', '2026-08-22', '2026-08-08 15:47:03'),
(81, 25, 2, 40.00, 'tarjeta', 'pagado', '2026-09-22', '2026-09-22 23:10:00'),
(82, 25, 3, 40.00, 'efectivo', 'pagado', '2026-10-22', '2026-10-22 14:43:00'),
(83, 26, 1, 40.00, 'efectivo', 'pagado', '2026-08-22', '2026-08-07 19:55:12'),
(84, 26, 2, 40.00, 'transferencia', 'pagado', '2026-09-22', '2026-09-27 19:03:00'),
(85, 26, 3, 40.00, 'efectivo', 'pagado', '2026-10-22', '2026-10-22 15:52:00'),
(86, 27, 1, 40.00, 'transferencia', 'pagado', '2026-08-22', '2026-08-10 21:49:58'),
(87, 27, 2, 40.00, 'transferencia', 'pagado', '2026-09-22', '2026-09-30 21:15:00'),
(88, 27, 3, 40.00, 'tarjeta', 'pagado', '2026-10-22', '2026-10-22 21:04:00'),
(89, 28, 1, 40.00, 'transferencia', 'pagado', '2026-08-22', '2026-08-07 22:05:27'),
(90, 28, 2, 40.00, 'transferencia', 'pagado', '2026-09-22', '2026-09-22 19:56:00'),
(91, 28, 3, 40.00, 'efectivo', 'pagado', '2026-10-22', '2026-10-24 22:45:00'),
(92, 29, 1, 40.00, 'efectivo', 'pagado', '2026-08-22', '2026-08-08 14:04:56'),
(93, 29, 2, 40.00, 'transferencia', 'pagado', '2026-09-22', '2026-09-24 15:33:00'),
(94, 29, 3, 40.00, 'efectivo', 'pagado', '2026-10-22', '2026-10-23 16:16:00'),
(95, 30, 1, 40.00, 'transferencia', 'pagado', '2026-08-22', '2026-08-12 15:35:34'),
(96, 30, 2, 40.00, 'transferencia', 'pagado', '2026-09-22', '2026-09-22 21:18:00'),
(97, 30, 3, 40.00, 'transferencia', 'pagado', '2026-10-22', '2026-10-22 19:13:00'),
(98, 30, 4, 40.00, 'efectivo', 'pagado', '2026-11-22', '2026-11-22 19:36:00'),
(99, 31, 1, 40.00, 'efectivo', 'pagado', '2026-08-22', '2026-08-12 16:59:37'),
(100, 31, 2, 40.00, 'tarjeta', 'pagado', '2026-09-22', '2026-09-22 17:26:00'),
(101, 31, 3, 40.00, 'tarjeta', 'pagado', '2026-10-22', '2026-10-22 18:38:00'),
(102, 32, 1, 40.00, 'transferencia', 'pagado', '2026-08-22', '2026-08-12 21:25:05'),
(103, 32, 2, 40.00, 'transferencia', 'pagado', '2026-09-22', '2026-09-22 14:35:00'),
(104, 32, 3, 40.00, 'tarjeta', 'pagado', '2026-10-22', '2026-10-23 21:25:00'),
(105, 32, 4, 40.00, 'tarjeta', 'pagado', '2026-11-22', '2026-11-22 17:56:00'),
(106, 33, 1, 40.00, 'efectivo', 'pagado', '2026-08-22', '2026-08-13 21:52:00'),
(107, 33, 2, 40.00, 'transferencia', 'pagado', '2026-09-22', '2026-09-23 16:17:00'),
(108, 33, 3, 40.00, 'tarjeta', 'pagado', '2026-10-22', '2026-10-22 16:48:00'),
(109, 33, 4, 40.00, 'tarjeta', 'pagado', '2026-11-22', '2026-11-27 17:52:00'),
(110, 34, 1, 40.00, 'tarjeta', 'pagado', '2026-08-22', '2026-08-14 14:35:48'),
(111, 34, 2, 40.00, 'efectivo', 'pagado', '2026-09-22', '2026-09-22 16:19:00'),
(112, 34, 3, 40.00, 'tarjeta', 'pagado', '2026-10-22', '2026-10-22 20:32:00'),
(113, 35, 1, 40.00, 'efectivo', 'pagado', '2026-09-07', '2026-08-14 18:03:38'),
(114, 35, 2, 40.00, 'transferencia', 'pagado', '2026-10-07', '2026-10-07 19:14:00'),
(115, 35, 3, 40.00, 'transferencia', 'pagado', '2026-11-07', '2026-11-10 18:01:00'),
(116, 36, 1, 40.00, 'transferencia', 'pagado', '2026-09-07', '2026-08-13 18:15:01'),
(117, 36, 2, 40.00, 'efectivo', 'pagado', '2026-10-07', '2026-10-07 21:17:00'),
(118, 36, 3, 40.00, 'tarjeta', 'pagado', '2026-11-07', '2026-11-07 23:31:00'),
(119, 37, 1, 40.00, 'efectivo', 'pagado', '2026-08-22', '2026-08-15 18:51:01'),
(120, 37, 2, 40.00, NULL, 'pendiente', '2026-09-22', NULL),
(121, 37, 3, 40.00, NULL, 'pendiente', '2026-10-22', NULL),
(122, 38, 1, 40.00, 'efectivo', 'pagado', '2026-08-22', '2026-08-14 19:04:26'),
(123, 38, 2, 40.00, 'efectivo', 'pagado', '2026-09-22', '2026-09-30 18:10:00'),
(124, 38, 3, 40.00, 'transferencia', 'pagado', '2026-10-22', '2026-10-22 20:39:00'),
(125, 39, 1, 40.00, 'efectivo', 'pagado', '2026-09-07', '2026-08-15 23:05:07'),
(126, 39, 2, 40.00, 'transferencia', 'pagado', '2026-10-07', '2026-10-12 17:37:00'),
(127, 39, 3, 40.00, 'transferencia', 'pagado', '2026-11-07', '2026-11-09 18:35:00'),
(128, 40, 1, 40.00, 'efectivo', 'pagado', '2026-08-22', '2026-08-16 13:42:37'),
(129, 40, 2, 40.00, 'transferencia', 'pagado', '2026-09-22', '2026-09-25 16:40:00'),
(130, 40, 3, 40.00, 'tarjeta', 'pagado', '2026-10-22', '2026-10-23 22:18:00'),
(131, 41, 1, 40.00, 'tarjeta', 'pagado', '2026-09-07', '2026-08-15 15:47:55'),
(132, 41, 2, 40.00, 'efectivo', 'pagado', '2026-10-07', '2026-10-09 19:19:00'),
(133, 41, 3, 40.00, 'transferencia', 'pagado', '2026-11-07', '2026-11-07 18:21:00'),
(134, 42, 1, 40.00, 'efectivo', 'pagado', '2026-08-22', '2026-08-18 19:52:18'),
(135, 42, 2, 40.00, 'tarjeta', 'pagado', '2026-09-22', '2026-09-30 20:16:00'),
(136, 42, 3, 40.00, 'tarjeta', 'pagado', '2026-10-22', '2026-10-22 21:28:00'),
(137, 42, 4, 40.00, NULL, 'pendiente', '2026-11-22', NULL),
(138, 43, 1, 40.00, 'transferencia', 'pagado', '2026-09-07', '2026-08-19 19:31:04'),
(139, 43, 2, 40.00, 'transferencia', 'pagado', '2026-10-07', '2026-10-07 21:29:00'),
(140, 43, 3, 40.00, 'efectivo', 'pagado', '2026-11-07', '2026-11-15 17:09:00'),
(141, 44, 1, 40.00, 'transferencia', 'pagado', '2026-08-22', '2026-08-18 20:25:20'),
(142, 44, 2, 40.00, 'efectivo', 'pagado', '2026-09-22', '2026-09-27 17:22:00'),
(143, 44, 3, 40.00, 'tarjeta', 'pagado', '2026-10-22', '2026-10-22 21:50:00'),
(144, 45, 1, 40.00, 'transferencia', 'pagado', '2026-08-22', '2026-08-19 23:27:25'),
(145, 45, 2, 40.00, 'tarjeta', 'pagado', '2026-09-22', '2026-09-22 19:22:00'),
(146, 45, 3, 40.00, 'efectivo', 'pagado', '2026-10-22', '2026-10-22 17:07:00'),
(147, 46, 1, 40.00, 'efectivo', 'pagado', '2026-08-22', '2026-08-19 15:50:32'),
(148, 46, 2, 40.00, 'tarjeta', 'pagado', '2026-09-22', '2026-09-22 16:36:00'),
(149, 46, 3, 40.00, 'transferencia', 'pagado', '2026-10-22', '2026-10-25 21:37:00'),
(150, 47, 1, 40.00, 'efectivo', 'pagado', '2026-08-22', '2026-08-19 17:28:41'),
(151, 47, 2, 40.00, 'transferencia', 'pagado', '2026-09-22', '2026-09-22 16:43:00'),
(152, 47, 3, 40.00, 'efectivo', 'pagado', '2026-10-22', '2026-10-24 21:08:00'),
(153, 48, 1, 40.00, 'efectivo', 'pagado', '2026-09-07', '2026-08-20 22:34:37'),
(154, 48, 2, 40.00, 'efectivo', 'pagado', '2026-10-07', '2026-10-07 19:50:00'),
(155, 48, 3, 40.00, 'efectivo', 'pagado', '2026-11-07', '2026-11-07 23:37:00'),
(156, 49, 1, 40.00, 'efectivo', 'pagado', '2026-09-07', '2026-08-19 15:34:13'),
(157, 49, 2, 40.00, 'transferencia', 'pagado', '2026-10-07', '2026-10-10 20:34:00'),
(158, 49, 3, 40.00, 'tarjeta', 'pagado', '2026-11-07', '2026-11-08 20:21:00'),
(159, 50, 1, 40.00, 'transferencia', 'pagado', '2026-09-07', '2026-08-19 13:47:33'),
(160, 50, 2, 40.00, 'efectivo', 'pagado', '2026-10-07', '2026-10-07 23:30:00'),
(161, 50, 3, 40.00, 'transferencia', 'pagado', '2026-11-07', '2026-11-15 22:05:00'),
(162, 51, 1, 40.00, 'transferencia', 'pagado', '2026-09-07', '2026-08-19 18:17:06'),
(163, 51, 2, 40.00, 'efectivo', 'pagado', '2026-10-07', '2026-10-10 23:37:00'),
(164, 51, 3, 40.00, 'transferencia', 'pagado', '2026-11-07', '2026-11-08 17:06:00'),
(165, 52, 1, 40.00, 'efectivo', 'pagado', '2026-08-22', '2026-08-22 16:51:40'),
(166, 52, 2, 40.00, 'transferencia', 'pagado', '2026-09-22', '2026-09-27 20:23:00'),
(167, 52, 3, 40.00, 'efectivo', 'pagado', '2026-10-22', '2026-10-24 15:03:00'),
(168, 53, 1, 40.00, 'efectivo', 'pagado', '2026-08-22', '2026-08-21 20:39:38'),
(169, 53, 2, 40.00, 'efectivo', 'pagado', '2026-09-22', '2026-09-22 19:21:00'),
(170, 53, 3, 40.00, 'efectivo', 'pagado', '2026-10-22', '2026-10-22 21:49:00'),
(171, 53, 4, 40.00, NULL, 'pendiente', '2026-11-22', NULL),
(172, 54, 1, 40.00, 'transferencia', 'pagado', '2026-08-22', '2026-08-23 21:58:50'),
(173, 54, 2, 40.00, 'transferencia', 'pagado', '2026-09-22', '2026-09-25 18:01:00'),
(174, 54, 3, 40.00, 'transferencia', 'pagado', '2026-10-22', '2026-10-22 21:35:00'),
(175, 54, 4, 40.00, NULL, 'pendiente', '2026-11-22', NULL),
(176, 55, 1, 40.00, 'efectivo', 'pagado', '2026-09-07', '2026-08-24 21:03:46'),
(177, 55, 2, 40.00, 'efectivo', 'pagado', '2026-10-07', '2026-10-15 21:13:00'),
(178, 55, 3, 40.00, 'efectivo', 'pagado', '2026-11-07', '2026-11-07 15:38:00'),
(179, 56, 1, 40.00, 'efectivo', 'pagado', '2026-08-22', '2026-08-24 23:42:34'),
(180, 56, 2, 40.00, NULL, 'pendiente', '2026-09-22', NULL),
(181, 56, 3, 40.00, NULL, 'pendiente', '2026-10-22', NULL),
(182, 56, 4, 40.00, NULL, 'pendiente', '2026-11-22', NULL),
(183, 57, 1, 40.00, 'transferencia', 'pagado', '2026-09-07', '2026-08-24 20:40:38'),
(184, 57, 2, 40.00, 'transferencia', 'pagado', '2026-10-07', '2026-10-12 14:22:00'),
(185, 57, 3, 40.00, 'efectivo', 'pagado', '2026-11-07', '2026-11-07 15:34:00'),
(186, 58, 1, 40.00, 'transferencia', 'pagado', '2026-08-22', '2026-08-28 17:57:59'),
(187, 58, 2, 40.00, 'transferencia', 'pagado', '2026-09-22', '2026-09-22 19:26:00'),
(188, 58, 3, 40.00, NULL, 'pendiente', '2026-10-22', NULL),
(189, 59, 1, 40.00, 'transferencia', 'pagado', '2026-08-22', '2026-08-27 18:18:02'),
(190, 59, 2, 40.00, 'efectivo', 'pagado', '2026-09-22', '2026-09-23 21:11:00'),
(191, 59, 3, 40.00, 'transferencia', 'pagado', '2026-10-22', '2026-10-22 18:12:00'),
(192, 60, 1, 40.00, 'efectivo', 'pagado', '2026-08-22', '2026-08-28 22:26:33'),
(193, 60, 2, 40.00, 'transferencia', 'pagado', '2026-09-22', '2026-09-22 21:02:00'),
(194, 60, 3, 40.00, 'transferencia', 'pagado', '2026-10-22', '2026-10-24 21:11:00'),
(195, 60, 4, 40.00, NULL, 'pendiente', '2026-11-22', NULL),
(196, 61, 1, 40.00, 'efectivo', 'pagado', '2026-08-22', '2026-08-28 22:09:24'),
(197, 61, 2, 40.00, 'efectivo', 'pagado', '2026-09-22', '2026-09-30 21:09:00'),
(198, 61, 3, 40.00, NULL, 'pendiente', '2026-10-22', NULL),
(199, 62, 1, 40.00, 'transferencia', 'pagado', '2026-08-22', '2026-08-31 15:24:50'),
(200, 62, 2, 40.00, 'efectivo', 'pagado', '2026-09-22', '2026-09-27 19:13:00'),
(201, 62, 3, 40.00, 'efectivo', 'pagado', '2026-10-22', '2026-10-22 21:30:00'),
(202, 63, 1, 40.00, 'tarjeta', 'pagado', '2026-08-22', '2026-08-29 16:35:46'),
(203, 63, 2, 40.00, 'efectivo', 'pagado', '2026-09-22', '2026-09-22 15:55:00'),
(204, 63, 3, 40.00, 'transferencia', 'pagado', '2026-10-22', '2026-10-23 15:31:00'),
(205, 64, 1, 40.00, 'efectivo', 'pagado', '2026-09-07', '2026-08-30 17:33:44'),
(206, 64, 2, 40.00, 'tarjeta', 'pagado', '2026-10-07', '2026-10-07 22:48:00'),
(207, 64, 3, 40.00, 'efectivo', 'pagado', '2026-11-07', '2026-11-07 22:00:00'),
(208, 65, 1, 40.00, 'tarjeta', 'pagado', '2026-08-22', '2026-08-29 19:08:21'),
(209, 65, 2, 40.00, 'transferencia', 'pagado', '2026-09-22', '2026-09-22 14:27:00'),
(210, 65, 3, 40.00, 'efectivo', 'pagado', '2026-10-22', '2026-10-22 14:35:00'),
(211, 66, 1, 40.00, 'efectivo', 'pagado', '2026-08-22', '2026-08-31 21:50:56'),
(212, 66, 2, 40.00, 'tarjeta', 'pagado', '2026-09-22', '2026-09-22 19:09:00'),
(213, 66, 3, 40.00, 'efectivo', 'pagado', '2026-10-22', '2026-10-22 19:52:00'),
(214, 66, 4, 40.00, NULL, 'pendiente', '2026-11-22', NULL),
(215, 67, 1, 40.00, 'tarjeta', 'pagado', '2026-08-22', '2026-09-01 00:32:48'),
(216, 67, 2, 40.00, 'efectivo', 'pagado', '2026-09-22', '2026-09-22 14:30:00'),
(217, 67, 3, 40.00, 'efectivo', 'pagado', '2026-10-22', '2026-10-22 16:02:00'),
(218, 67, 4, 40.00, 'efectivo', 'pagado', '2026-11-22', '2026-11-25 20:26:00'),
(219, 68, 1, 40.00, 'efectivo', 'pagado', '2026-09-07', '2026-08-31 15:19:11'),
(220, 68, 2, 40.00, 'transferencia', 'pagado', '2026-10-07', '2026-10-07 21:42:00'),
(221, 68, 3, 40.00, 'efectivo', 'pagado', '2026-11-07', '2026-11-07 15:49:00'),
(222, 69, 1, 40.00, 'transferencia', 'pagado', '2026-08-22', '2026-09-01 16:55:11'),
(223, 69, 2, 40.00, 'efectivo', 'pagado', '2026-09-22', '2026-09-22 15:50:00'),
(224, 69, 3, 40.00, 'transferencia', 'pagado', '2026-10-22', '2026-10-22 16:54:00'),
(225, 69, 4, 40.00, 'transferencia', 'pagado', '2026-11-22', '2026-11-22 23:16:00'),
(226, 70, 1, 40.00, 'efectivo', 'pagado', '2026-08-22', '2026-09-01 19:44:13'),
(227, 70, 2, 40.00, 'tarjeta', 'pagado', '2026-09-22', '2026-09-30 14:57:00'),
(228, 70, 3, 40.00, 'transferencia', 'pagado', '2026-10-22', '2026-10-25 21:47:00'),
(229, 71, 1, 40.00, 'efectivo', 'pagado', '2026-08-22', '2026-08-31 21:13:19'),
(230, 71, 2, 40.00, 'efectivo', 'pagado', '2026-09-22', '2026-09-22 14:21:00'),
(231, 71, 3, 40.00, 'efectivo', 'pagado', '2026-10-22', '2026-10-23 18:29:00'),
(232, 71, 4, 40.00, NULL, 'pendiente', '2026-11-22', NULL),
(233, 72, 1, 40.00, 'tarjeta', 'pagado', '2026-08-22', '2026-09-02 23:52:49'),
(234, 72, 2, 40.00, 'efectivo', 'pagado', '2026-09-22', '2026-09-22 21:44:00'),
(235, 72, 3, 40.00, 'efectivo', 'pagado', '2026-10-22', '2026-10-23 18:53:00'),
(236, 72, 4, 40.00, NULL, 'pendiente', '2026-11-22', NULL),
(237, 73, 1, 40.00, 'transferencia', 'pagado', '2026-09-07', '2026-09-01 13:34:36'),
(238, 73, 2, 40.00, 'transferencia', 'pagado', '2026-10-07', '2026-10-07 17:04:00'),
(239, 73, 3, 40.00, 'transferencia', 'pagado', '2026-11-07', '2026-11-09 21:02:00'),
(240, 74, 1, 40.00, 'tarjeta', 'pagado', '2026-09-07', '2026-09-02 18:51:58'),
(241, 74, 2, 40.00, 'tarjeta', 'pagado', '2026-10-07', '2026-10-12 21:34:00'),
(242, 74, 3, 40.00, 'tarjeta', 'pagado', '2026-11-07', '2026-11-15 21:01:00'),
(243, 75, 1, 40.00, 'efectivo', 'pagado', '2026-08-22', '2026-09-02 19:50:16'),
(244, 75, 2, 40.00, 'tarjeta', 'pagado', '2026-09-22', '2026-09-30 18:59:00'),
(245, 75, 3, 40.00, 'tarjeta', 'pagado', '2026-10-22', '2026-10-30 16:44:00'),
(246, 76, 1, 40.00, 'transferencia', 'pagado', '2026-08-22', '2026-09-03 21:23:41'),
(247, 76, 2, 40.00, 'transferencia', 'pagado', '2026-09-22', '2026-09-22 18:03:00'),
(248, 76, 3, 40.00, 'transferencia', 'pagado', '2026-10-22', '2026-10-22 20:17:00'),
(249, 77, 1, 40.00, 'tarjeta', 'pagado', '2026-08-22', '2026-09-02 13:40:03'),
(250, 77, 2, 40.00, 'efectivo', 'pagado', '2026-09-22', '2026-09-30 14:03:00'),
(251, 77, 3, 40.00, 'efectivo', 'pagado', '2026-10-22', '2026-10-22 19:27:00'),
(252, 78, 1, 40.00, 'efectivo', 'pagado', '2026-08-22', '2026-09-02 15:09:43'),
(253, 78, 2, 40.00, 'tarjeta', 'pagado', '2026-09-22', '2026-09-22 15:45:00'),
(254, 78, 3, 40.00, 'transferencia', 'pagado', '2026-10-22', '2026-10-23 17:59:00'),
(255, 78, 4, 40.00, NULL, 'pendiente', '2026-11-22', NULL),
(256, 79, 1, 40.00, 'efectivo', 'pagado', '2026-08-22', '2026-09-02 15:54:52'),
(257, 79, 2, 40.00, 'transferencia', 'pagado', '2026-09-22', '2026-09-22 16:15:00'),
(258, 79, 3, 40.00, 'tarjeta', 'pagado', '2026-10-22', '2026-10-22 16:01:00'),
(259, 80, 1, 40.00, 'efectivo', 'pagado', '2026-08-22', '2026-09-01 15:59:25'),
(260, 80, 2, 40.00, 'transferencia', 'pagado', '2026-09-22', '2026-09-22 21:11:00'),
(261, 80, 3, 40.00, 'efectivo', 'pagado', '2026-10-22', '2026-10-22 17:38:00'),
(262, 81, 1, 40.00, 'transferencia', 'pagado', '2026-08-22', '2026-09-01 16:07:16'),
(263, 81, 2, 40.00, NULL, 'pendiente', '2026-09-22', NULL),
(264, 81, 3, 40.00, NULL, 'pendiente', '2026-10-22', NULL),
(265, 82, 1, 40.00, 'tarjeta', 'pagado', '2026-09-07', '2026-09-02 16:38:25'),
(266, 82, 2, 40.00, 'transferencia', 'pagado', '2026-10-07', '2026-10-12 15:48:00'),
(267, 82, 3, 40.00, 'tarjeta', 'pagado', '2026-11-07', '2026-11-10 22:14:00'),
(268, 83, 1, 40.00, 'transferencia', 'pagado', '2026-09-07', '2026-09-03 18:32:38'),
(269, 83, 2, 40.00, 'transferencia', 'pagado', '2026-10-07', '2026-10-09 21:55:00'),
(270, 83, 3, 40.00, 'efectivo', 'pagado', '2026-11-07', '2026-11-15 19:39:00'),
(271, 84, 1, 40.00, 'transferencia', 'pagado', '2026-08-22', '2026-09-03 22:35:05'),
(272, 84, 2, 40.00, 'efectivo', 'pagado', '2026-09-22', '2026-09-22 19:45:00'),
(273, 84, 3, 40.00, 'efectivo', 'pagado', '2026-10-22', '2026-10-24 15:46:00'),
(274, 85, 1, 40.00, 'transferencia', 'pagado', '2026-09-07', '2026-09-04 18:02:52'),
(275, 85, 2, 40.00, 'transferencia', 'pagado', '2026-10-07', '2026-10-07 15:21:00'),
(276, 85, 3, 40.00, 'efectivo', 'pagado', '2026-11-07', '2026-11-09 14:22:00'),
(277, 86, 1, 40.00, 'transferencia', 'pagado', '2026-09-07', '2026-09-03 18:25:48'),
(278, 86, 2, 40.00, 'transferencia', 'pagado', '2026-10-07', '2026-10-07 14:09:00'),
(279, 86, 3, 40.00, 'tarjeta', 'pagado', '2026-11-07', '2026-11-07 18:38:00'),
(280, 87, 1, 40.00, 'transferencia', 'pagado', '2026-08-22', '2026-09-03 13:44:38'),
(281, 87, 2, 40.00, 'efectivo', 'pagado', '2026-09-22', '2026-09-23 14:21:00'),
(282, 87, 3, 40.00, 'efectivo', 'pagado', '2026-10-22', '2026-10-30 17:03:00'),
(283, 88, 1, 40.00, 'tarjeta', 'pagado', '2026-09-07', '2026-09-05 13:46:27'),
(284, 88, 2, 40.00, NULL, 'pendiente', '2026-10-07', NULL),
(285, 88, 3, 40.00, NULL, 'pendiente', '2026-11-07', NULL),
(286, 89, 1, 40.00, 'transferencia', 'pagado', '2026-08-22', '2026-09-08 19:19:36'),
(287, 89, 2, 40.00, 'efectivo', 'pagado', '2026-09-22', '2026-09-25 23:44:00'),
(288, 89, 3, 40.00, 'efectivo', 'pagado', '2026-10-22', '2026-10-22 17:46:00'),
(289, 90, 1, 40.00, 'efectivo', 'pagado', '2026-09-07', '2026-09-07 14:05:09'),
(290, 90, 2, 40.00, 'transferencia', 'pagado', '2026-10-07', '2026-10-09 18:19:00'),
(291, 90, 3, 40.00, 'tarjeta', 'pagado', '2026-11-07', '2026-11-07 23:06:00'),
(292, 91, 1, 40.00, 'efectivo', 'pagado', '2026-09-07', '2026-09-10 16:48:30'),
(293, 91, 2, 40.00, 'efectivo', 'pagado', '2026-10-07', '2026-10-12 23:49:00'),
(294, 91, 3, 40.00, 'transferencia', 'pagado', '2026-11-07', '2026-11-08 20:29:00'),
(295, 92, 1, 40.00, 'transferencia', 'pagado', '2026-09-07', '2026-09-13 15:10:09'),
(296, 92, 2, 40.00, 'efectivo', 'pagado', '2026-10-07', '2026-10-07 14:30:00'),
(297, 92, 3, 40.00, 'efectivo', 'pagado', '2026-11-07', '2026-11-07 15:07:00'),
(298, 93, 1, 40.00, 'efectivo', 'pagado', '2026-09-07', '2026-09-14 21:25:27'),
(299, 93, 2, 40.00, 'tarjeta', 'pagado', '2026-10-07', '2026-10-07 18:42:00'),
(300, 93, 3, 40.00, 'transferencia', 'pagado', '2026-11-07', '2026-11-07 20:07:00'),
(301, 94, 1, 40.00, 'transferencia', 'pagado', '2026-09-07', '2026-09-16 14:50:43'),
(302, 94, 2, 40.00, 'efectivo', 'pagado', '2026-10-07', '2026-10-10 15:21:00'),
(303, 94, 3, 40.00, 'transferencia', 'pagado', '2026-11-07', '2026-11-07 16:29:00'),
(304, 95, 1, 40.00, 'transferencia', 'pagado', '2026-10-05', '2026-09-16 16:02:25'),
(305, 95, 2, 40.00, 'transferencia', 'pagado', '2026-11-05', '2026-11-07 14:41:00'),
(306, 96, 1, 40.00, 'efectivo', 'pagado', '2026-09-07', '2026-09-15 22:18:31'),
(307, 96, 2, 40.00, 'tarjeta', 'pagado', '2026-10-07', '2026-10-12 18:13:00'),
(308, 96, 3, 40.00, 'efectivo', 'pagado', '2026-11-07', '2026-11-12 20:04:00'),
(309, 97, 1, 40.00, 'transferencia', 'pagado', '2026-09-07', '2026-09-18 23:25:32'),
(310, 97, 2, 40.00, 'transferencia', 'pagado', '2026-10-07', '2026-10-07 18:41:00'),
(311, 97, 3, 40.00, 'transferencia', 'pagado', '2026-11-07', '2026-11-08 18:03:00'),
(312, 98, 1, 40.00, 'tarjeta', 'pagado', '2026-10-05', '2026-09-18 16:23:42'),
(313, 98, 2, 40.00, 'efectivo', 'pagado', '2026-11-05', '2026-11-05 16:47:00'),
(314, 99, 1, 40.00, 'efectivo', 'pagado', '2026-09-07', '2026-09-17 21:50:09'),
(315, 99, 2, 40.00, NULL, 'pendiente', '2026-10-07', NULL),
(316, 99, 3, 40.00, NULL, 'pendiente', '2026-11-07', NULL),
(317, 100, 1, 40.00, 'transferencia', 'pagado', '2026-09-07', '2026-09-18 16:50:47'),
(318, 100, 2, 40.00, 'transferencia', 'pagado', '2026-10-07', '2026-10-08 20:10:00'),
(319, 100, 3, 40.00, 'tarjeta', 'pagado', '2026-11-07', '2026-11-08 21:50:00'),
(320, 101, 1, 40.00, 'tarjeta', 'pagado', '2026-09-07', '2026-09-19 15:08:32'),
(321, 101, 2, 40.00, 'transferencia', 'pagado', '2026-10-07', '2026-10-07 23:31:00'),
(322, 101, 3, 40.00, 'transferencia', 'pagado', '2026-11-07', '2026-11-07 23:46:00'),
(323, 102, 1, 40.00, 'efectivo', 'pagado', '2026-10-05', '2026-09-20 15:31:56'),
(324, 102, 2, 40.00, 'efectivo', 'pagado', '2026-11-05', '2026-11-07 19:35:00'),
(325, 103, 1, 40.00, 'tarjeta', 'pagado', '2026-09-07', '2026-09-20 17:32:47'),
(326, 103, 2, 40.00, 'tarjeta', 'pagado', '2026-10-07', '2026-10-08 19:17:00'),
(327, 103, 3, 40.00, 'efectivo', 'pagado', '2026-11-07', '2026-11-12 20:36:00'),
(328, 104, 1, 40.00, 'transferencia', 'pagado', '2026-09-07', '2026-09-22 18:32:16'),
(329, 104, 2, 40.00, 'tarjeta', 'pagado', '2026-10-07', '2026-10-07 15:16:00'),
(330, 104, 3, 40.00, 'efectivo', 'pagado', '2026-11-07', '2026-11-08 19:15:00'),
(331, 105, 1, 40.00, 'efectivo', 'pagado', '2026-09-07', '2026-09-20 19:46:39'),
(332, 105, 2, 40.00, 'transferencia', 'pagado', '2026-10-07', '2026-10-07 15:58:00'),
(333, 105, 3, 40.00, NULL, 'pendiente', '2026-11-07', NULL),
(334, 106, 1, 40.00, 'transferencia', 'pagado', '2026-09-07', '2026-09-21 14:44:14'),
(335, 106, 2, 40.00, 'efectivo', 'pagado', '2026-10-07', '2026-10-15 18:48:00'),
(336, 106, 3, 40.00, 'efectivo', 'pagado', '2026-11-07', '2026-11-07 14:49:00'),
(337, 107, 1, 40.00, 'efectivo', 'pagado', '2026-09-07', '2026-09-23 21:23:48'),
(338, 107, 2, 40.00, 'transferencia', 'pagado', '2026-10-07', '2026-10-07 15:26:00'),
(339, 107, 3, 40.00, 'efectivo', 'pagado', '2026-11-07', '2026-11-15 22:15:00'),
(340, 108, 1, 40.00, 'efectivo', 'pagado', '2026-10-05', '2026-09-24 20:20:35'),
(341, 108, 2, 40.00, 'tarjeta', 'pagado', '2026-11-05', '2026-11-05 19:25:00'),
(342, 109, 1, 40.00, 'tarjeta', 'pagado', '2026-10-05', '2026-10-02 23:02:05'),
(343, 109, 2, 40.00, 'transferencia', 'pagado', '2026-11-05', '2026-11-06 19:16:00'),
(344, 110, 1, 40.00, 'efectivo', 'pagado', '2026-10-05', '2026-10-06 19:00:51'),
(345, 110, 2, 40.00, 'tarjeta', 'pagado', '2026-11-05', '2026-11-10 22:56:00'),
(346, 111, 1, 40.00, 'transferencia', 'pagado', '2026-10-05', '2026-10-11 17:08:30'),
(347, 111, 2, 40.00, 'efectivo', 'pagado', '2026-11-05', '2026-11-05 19:20:00'),
(348, 112, 1, 40.00, 'efectivo', 'pagado', '2026-12-01', '2026-11-20 18:47:54'),
(349, 113, 1, 40.00, 'efectivo', 'pagado', '2026-12-01', '2026-11-20 00:01:02'),
(350, 114, 1, 40.00, 'tarjeta', 'pagado', '2026-12-01', '2026-11-20 19:10:43'),
(351, 115, 1, 40.00, 'tarjeta', 'pagado', '2026-12-01', '2026-11-25 20:25:31'),
(352, 116, 1, 40.00, 'transferencia', 'pagado', '2026-12-01', '2026-11-26 14:09:35'),
(353, 117, 1, 40.00, 'transferencia', 'pagado', '2026-12-01', '2026-11-27 17:05:55'),
(354, 118, 1, 40.00, 'efectivo', 'pagado', '2026-12-01', '2026-11-25 19:33:15'),
(355, 119, 1, 40.00, 'transferencia', 'pagado', '2026-12-01', '2026-11-25 21:11:20'),
(356, 120, 1, 40.00, 'transferencia', 'pagado', '2026-10-05', '2026-11-29 11:36:53');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pedidos`
--

CREATE TABLE `pedidos` (
  `id` int NOT NULL,
  `usuario_id` int NOT NULL,
  `total` decimal(8,2) NOT NULL,
  `metodo_pago` enum('tarjeta','transferencia') NOT NULL,
  `estado` enum('pagado','cancelado') NOT NULL DEFAULT 'pagado',
  `fecha_pedido` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `pedidos`
--

INSERT INTO `pedidos` (`id`, `usuario_id`, `total`, `metodo_pago`, `estado`, `fecha_pedido`) VALUES
(1, 1, 40.00, 'transferencia', 'pagado', '2026-11-29 11:36:53');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `profesores`
--

CREATE TABLE `profesores` (
  `id` int NOT NULL,
  `nombre` varchar(150) NOT NULL,
  `curso` varchar(50) NOT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `cupo_maximo` int NOT NULL DEFAULT '30',
  `fecha_inicio` date DEFAULT NULL,
  `fecha_fin` date DEFAULT NULL,
  `fecha_registro` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `profesores`
--

INSERT INTO `profesores` (`id`, `nombre`, `curso`, `foto`, `cupo_maximo`, `fecha_inicio`, `fecha_fin`, `fecha_registro`) VALUES
(1, 'Prof. Carlos Andrade', 'Panadería', NULL, 25, '2026-08-22', '2026-11-21', '2026-07-16 23:56:47'),
(3, 'Prof. Gabriela Torres', 'Belleza', NULL, 25, '2026-08-22', '2026-11-21', '2026-07-16 23:56:47'),
(5, 'Prof. Jorge Espinoza', 'Farmacia', NULL, 25, '2026-08-22', '2026-11-21', '2026-07-16 23:56:47'),
(9, 'Prof. Anthony Méndez', 'Reparacion', NULL, 25, '2026-12-01', '2027-03-01', '2026-11-19 20:07:39'),
(10, 'Prof. Lucía Mendoza', 'Panadería', NULL, 25, '2026-09-07', '2026-12-07', '2026-07-27 16:00:00'),
(11, 'Prof. Marcela Ortiz', 'Belleza', NULL, 25, '2026-09-07', '2026-12-07', '2026-07-27 16:00:00'),
(12, 'Prof. Ricardo Paredes', 'Electricidad', NULL, 25, '2026-08-22', '2026-12-22', '2026-07-28 16:00:00'),
(13, 'Prof. Daniela Cedeño', 'Cocina', NULL, 25, '2026-09-07', '2026-12-07', '2026-08-10 16:00:00'),
(14, 'Prof. Esteban Villamar', 'Computación', NULL, 25, '2026-10-05', '2027-01-05', '2026-09-05 16:00:00'),
(15, 'Prof. Marco Intriago', 'Automotriz', NULL, 25, '2026-08-22', '2027-02-22', '2026-07-28 16:00:00');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int NOT NULL,
  `nombres` varchar(100) NOT NULL,
  `apellidos` varchar(100) NOT NULL,
  `cedula` varchar(10) NOT NULL,
  `correo` varchar(150) NOT NULL,
  `contrasena` varchar(255) NOT NULL,
  `rol` enum('estudiante','admin') NOT NULL DEFAULT 'estudiante',
  `foto_perfil` varchar(255) DEFAULT 'default.png',
  `fecha_registro` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombres`, `apellidos`, `cedula`, `correo`, `contrasena`, `rol`, `foto_perfil`, `fecha_registro`) VALUES
(1, 'Daniel Isaac', 'Cevallos  Ladines', '0954444097', 'danielscout20@gmail.com', '$2y$12$oEyXK1du5VucWhx8/JhSJ.EC/EKe1dJd5hhSaS4iD.ZAkrzHbk7Yu', 'estudiante', 'avatar_1_1784940849.jpg', '2026-07-12 04:15:24'),
(2, 'Ashley', 'Valle Hurtado', '0956505267', 'vallehurtadoashleyfernanda@gmail.com', '$2y$12$pqLuZYREcX6Si.zK/jGNvuTNyuN2AIx16wrnS3ECdHFxjYKYe8/qW', 'estudiante', 'avatar_2_1785110756.webp', '2026-07-26 21:24:27'),
(3, 'Administrador', 'Sistema', '0000000000', 'admin@prisma.com', '$2b$10$ZmuaSya3dcnpn02r5ewn.OJWpBlAyM28uI7U.m3fFvpAHo.TDqY3S', 'admin', 'default.png', '2026-07-27 00:54:52'),
(4, 'Andrea', 'Sinche', '0987654321', 'asinche@gmail.com', '$2y$12$66dCGGLUki5.aEoYnGf1Be.fMR8HHNumtxRiRHPW1TFV6h7VmDRuK', 'estudiante', 'default.png', '2026-07-29 00:21:52'),
(5, 'Brenda', 'Carrillo Plúas', '0990147513', 'brenda_carrillo@gmail.com', '$2b$12$3VfGZZAT350PHQVXTdRusOIo8pQpWWjhCT1YduZjoMmzs8vfQbcme', 'estudiante', 'default.png', '2026-08-15 13:17:55'),
(6, 'Fabricio', 'Burgos Ponce', '0990798193', 'fabricio_burgos@gmail.com', '$2b$12$3VfGZZAT350PHQVXTdRusOIo8pQpWWjhCT1YduZjoMmzs8vfQbcme', 'estudiante', 'default.png', '2026-09-20 16:03:48'),
(7, 'Camila', 'Peña Vargas', '0990319084', 'camila_pena@gmail.com', '$2b$12$3VfGZZAT350PHQVXTdRusOIo8pQpWWjhCT1YduZjoMmzs8vfQbcme', 'estudiante', 'default.png', '2026-08-07 19:37:05'),
(8, 'Gustavo', 'Carrillo Barrera', '0990520599', 'gustavo_carrillo@gmail.com', '$2b$12$3VfGZZAT350PHQVXTdRusOIo8pQpWWjhCT1YduZjoMmzs8vfQbcme', 'estudiante', 'default.png', '2026-07-31 15:34:15'),
(9, 'Steven', 'Muñoz Cruz', '0990728379', 'steven_munoz@gmail.com', '$2b$12$3VfGZZAT350PHQVXTdRusOIo8pQpWWjhCT1YduZjoMmzs8vfQbcme', 'estudiante', 'default.png', '2026-08-19 21:44:50'),
(10, 'Karen', 'Pincay Espinoza', '0990628360', 'karen_pincay@gmail.com', '$2b$12$3VfGZZAT350PHQVXTdRusOIo8pQpWWjhCT1YduZjoMmzs8vfQbcme', 'estudiante', 'default.png', '2026-08-05 19:07:00'),
(11, 'Génesis', 'Vélez Ramírez', '0990161055', 'genesis_velez@gmail.com', '$2b$12$3VfGZZAT350PHQVXTdRusOIo8pQpWWjhCT1YduZjoMmzs8vfQbcme', 'estudiante', 'default.png', '2026-08-14 20:55:07'),
(12, 'Freddy', 'Reyes Torres', '0990008754', 'freddy_reyes@gmail.com', '$2b$12$3VfGZZAT350PHQVXTdRusOIo8pQpWWjhCT1YduZjoMmzs8vfQbcme', 'estudiante', 'default.png', '2026-08-22 19:02:38'),
(13, 'Néstor', 'Suárez Ponce', '0990751779', 'nestor_suarez@gmail.com', '$2b$12$3VfGZZAT350PHQVXTdRusOIo8pQpWWjhCT1YduZjoMmzs8vfQbcme', 'estudiante', 'default.png', '2026-08-10 12:15:37'),
(14, 'Jennifer', 'Espinoza Peña', '0990922983', 'jennifer_espinoza@gmail.com', '$2b$12$3VfGZZAT350PHQVXTdRusOIo8pQpWWjhCT1YduZjoMmzs8vfQbcme', 'estudiante', 'default.png', '2026-08-02 19:06:38'),
(15, 'Washington', 'Zambrano Torres', '0990186032', 'washington_zambrano@gmail.com', '$2b$12$3VfGZZAT350PHQVXTdRusOIo8pQpWWjhCT1YduZjoMmzs8vfQbcme', 'estudiante', 'default.png', '2026-08-03 13:32:37'),
(16, 'Tatiana', 'Intriago Cabrera', '0990080737', 'tatiana_intriago@gmail.com', '$2b$12$3VfGZZAT350PHQVXTdRusOIo8pQpWWjhCT1YduZjoMmzs8vfQbcme', 'estudiante', 'default.png', '2026-09-01 12:40:48'),
(17, 'Mónica', 'Bajaña Solís', '0990028382', 'monica_bajana@gmail.com', '$2b$12$3VfGZZAT350PHQVXTdRusOIo8pQpWWjhCT1YduZjoMmzs8vfQbcme', 'estudiante', 'default.png', '2026-07-28 11:07:07'),
(18, 'Byron', 'Alvarado Medina', '0990226468', 'byron_alvarado@gmail.com', '$2b$12$3VfGZZAT350PHQVXTdRusOIo8pQpWWjhCT1YduZjoMmzs8vfQbcme', 'estudiante', 'default.png', '2026-08-21 17:51:34'),
(19, 'Édison', 'Espinoza Muñoz', '0990616425', 'edison_espinoza@gmail.com', '$2b$12$3VfGZZAT350PHQVXTdRusOIo8pQpWWjhCT1YduZjoMmzs8vfQbcme', 'estudiante', 'default.png', '2026-08-09 17:23:26'),
(20, 'Vanessa', 'Arias Aguirre', '0990247764', 'vanessa_arias@gmail.com', '$2b$12$3VfGZZAT350PHQVXTdRusOIo8pQpWWjhCT1YduZjoMmzs8vfQbcme', 'estudiante', 'default.png', '2026-11-18 20:24:02'),
(21, 'Fernanda', 'Medina Naranjo', '0990725877', 'fernanda_medina@gmail.com', '$2b$12$3VfGZZAT350PHQVXTdRusOIo8pQpWWjhCT1YduZjoMmzs8vfQbcme', 'estudiante', 'default.png', '2026-08-30 11:24:16'),
(22, 'Verónica', 'Burgos Suárez', '0990188413', 'veronica_burgos@gmail.com', '$2b$12$3VfGZZAT350PHQVXTdRusOIo8pQpWWjhCT1YduZjoMmzs8vfQbcme', 'estudiante', 'default.png', '2026-08-29 19:07:13'),
(23, 'José', 'Castro Suárez', '0990820525', 'jose_castro@gmail.com', '$2b$12$3VfGZZAT350PHQVXTdRusOIo8pQpWWjhCT1YduZjoMmzs8vfQbcme', 'estudiante', 'default.png', '2026-08-28 16:51:19'),
(24, 'Kevin', 'Muñoz Intriago', '0990898319', 'kevin_munoz@gmail.com', '$2b$12$3VfGZZAT350PHQVXTdRusOIo8pQpWWjhCT1YduZjoMmzs8vfQbcme', 'estudiante', 'default.png', '2026-08-04 20:50:51'),
(25, 'Valeria', 'Ramírez Muñoz', '0990489394', 'valeria_ramirez@gmail.com', '$2b$12$3VfGZZAT350PHQVXTdRusOIo8pQpWWjhCT1YduZjoMmzs8vfQbcme', 'estudiante', 'default.png', '2026-08-26 10:30:50'),
(26, 'Óscar', 'Plúas Ruiz', '0990948214', 'oscar_pluas@gmail.com', '$2b$12$3VfGZZAT350PHQVXTdRusOIo8pQpWWjhCT1YduZjoMmzs8vfQbcme', 'estudiante', 'default.png', '2026-09-02 13:44:52'),
(27, 'Pamela', 'Santos Yagual', '0990162105', 'pamela_santos@gmail.com', '$2b$12$3VfGZZAT350PHQVXTdRusOIo8pQpWWjhCT1YduZjoMmzs8vfQbcme', 'estudiante', 'default.png', '2026-08-27 16:07:46'),
(28, 'Emily', 'Guerrero Suárez', '0990218549', 'emily_guerrero@gmail.com', '$2b$12$3VfGZZAT350PHQVXTdRusOIo8pQpWWjhCT1YduZjoMmzs8vfQbcme', 'estudiante', 'default.png', '2026-08-25 16:08:56'),
(29, 'Lorena', 'Medina Moreira', '0990145244', 'lorena_medina@gmail.com', '$2b$12$3VfGZZAT350PHQVXTdRusOIo8pQpWWjhCT1YduZjoMmzs8vfQbcme', 'estudiante', 'default.png', '2026-08-31 12:51:43'),
(30, 'Silvia', 'Vélez Andrade', '0990013041', 'silvia_velez@gmail.com', '$2b$12$3VfGZZAT350PHQVXTdRusOIo8pQpWWjhCT1YduZjoMmzs8vfQbcme', 'estudiante', 'default.png', '2026-08-31 17:24:58'),
(31, 'Diana', 'Pincay Arias', '0990990659', 'diana_pincay@gmail.com', '$2b$12$3VfGZZAT350PHQVXTdRusOIo8pQpWWjhCT1YduZjoMmzs8vfQbcme', 'estudiante', 'default.png', '2026-08-16 15:30:40'),
(32, 'Rosa', 'Paredes Andrade', '0990397615', 'rosa_paredes@gmail.com', '$2b$12$3VfGZZAT350PHQVXTdRusOIo8pQpWWjhCT1YduZjoMmzs8vfQbcme', 'estudiante', 'default.png', '2026-08-05 12:56:34'),
(33, 'Joel', 'Peña Montalvo', '0990846450', 'joel_pena@gmail.com', '$2b$12$3VfGZZAT350PHQVXTdRusOIo8pQpWWjhCT1YduZjoMmzs8vfQbcme', 'estudiante', 'default.png', '2026-07-31 14:01:27'),
(34, 'Nataly', 'Ponce Santos', '0990604541', 'nataly_ponce@gmail.com', '$2b$12$3VfGZZAT350PHQVXTdRusOIo8pQpWWjhCT1YduZjoMmzs8vfQbcme', 'estudiante', 'default.png', '2026-07-27 17:03:56'),
(35, 'Alejandra', 'Suárez Peña', '0990538012', 'alejandra_suarez@gmail.com', '$2b$12$3VfGZZAT350PHQVXTdRusOIo8pQpWWjhCT1YduZjoMmzs8vfQbcme', 'estudiante', 'default.png', '2026-07-30 17:19:27'),
(36, 'Jonathan', 'Muñoz Pincay', '0990911028', 'jonathan_munoz@gmail.com', '$2b$12$3VfGZZAT350PHQVXTdRusOIo8pQpWWjhCT1YduZjoMmzs8vfQbcme', 'estudiante', 'default.png', '2026-08-05 20:41:27'),
(37, 'Ángel', 'Burgos Mendoza', '0990594069', 'angel_burgos@gmail.com', '$2b$12$3VfGZZAT350PHQVXTdRusOIo8pQpWWjhCT1YduZjoMmzs8vfQbcme', 'estudiante', 'default.png', '2026-07-31 10:32:58'),
(38, 'Santiago', 'Pazmiño León', '0990256663', 'santiago_pazmino@gmail.com', '$2b$12$3VfGZZAT350PHQVXTdRusOIo8pQpWWjhCT1YduZjoMmzs8vfQbcme', 'estudiante', 'default.png', '2026-08-28 18:28:05'),
(39, 'Josué', 'Mero Quiñónez', '0990632280', 'josue_mero@gmail.com', '$2b$12$3VfGZZAT350PHQVXTdRusOIo8pQpWWjhCT1YduZjoMmzs8vfQbcme', 'estudiante', 'default.png', '2026-07-24 15:07:52'),
(40, 'Katherine', 'Rosado Castro', '0990886423', 'katherine_rosado@gmail.com', '$2b$12$3VfGZZAT350PHQVXTdRusOIo8pQpWWjhCT1YduZjoMmzs8vfQbcme', 'estudiante', 'default.png', '2026-08-05 11:22:56'),
(41, 'Rafael', 'Montalvo Muñoz', '0990004876', 'rafael_montalvo@gmail.com', '$2b$12$3VfGZZAT350PHQVXTdRusOIo8pQpWWjhCT1YduZjoMmzs8vfQbcme', 'estudiante', 'default.png', '2026-07-31 15:15:28'),
(42, 'Paola', 'Barrera Yagual', '0990452912', 'paola_barrera@gmail.com', '$2b$12$3VfGZZAT350PHQVXTdRusOIo8pQpWWjhCT1YduZjoMmzs8vfQbcme', 'estudiante', 'default.png', '2026-08-28 16:09:11'),
(43, 'Ana Belén', 'Peña Espinoza', '0990808458', 'ana_pena@gmail.com', '$2b$12$3VfGZZAT350PHQVXTdRusOIo8pQpWWjhCT1YduZjoMmzs8vfQbcme', 'estudiante', 'default.png', '2026-07-26 13:16:20'),
(44, 'Johanna', 'Cruz Lucas', '0990500370', 'johanna_cruz@gmail.com', '$2b$12$3VfGZZAT350PHQVXTdRusOIo8pQpWWjhCT1YduZjoMmzs8vfQbcme', 'estudiante', 'default.png', '2026-08-24 18:37:33'),
(45, 'Luis Alberto', 'Mendoza Vélez', '0990382653', 'luis_mendoza@gmail.com', '$2b$12$3VfGZZAT350PHQVXTdRusOIo8pQpWWjhCT1YduZjoMmzs8vfQbcme', 'estudiante', 'default.png', '2026-08-10 18:29:01'),
(46, 'Darwin', 'Santos Cruz', '0990845355', 'darwin_santos@gmail.com', '$2b$12$3VfGZZAT350PHQVXTdRusOIo8pQpWWjhCT1YduZjoMmzs8vfQbcme', 'estudiante', 'default.png', '2026-08-01 12:38:55'),
(47, 'Bryan', 'Yagual Ponce', '0990778794', 'bryan_yagual@gmail.com', '$2b$12$3VfGZZAT350PHQVXTdRusOIo8pQpWWjhCT1YduZjoMmzs8vfQbcme', 'estudiante', 'default.png', '2026-08-23 15:36:21'),
(48, 'Patricio', 'Cabrera Solís', '0990326270', 'patricio_cabrera@gmail.com', '$2b$12$3VfGZZAT350PHQVXTdRusOIo8pQpWWjhCT1YduZjoMmzs8vfQbcme', 'estudiante', 'default.png', '2026-07-26 18:36:38'),
(49, 'Alex', 'Cruz Peña', '0990586021', 'alex_cruz@gmail.com', '$2b$12$3VfGZZAT350PHQVXTdRusOIo8pQpWWjhCT1YduZjoMmzs8vfQbcme', 'estudiante', 'default.png', '2026-08-04 20:07:01'),
(50, 'Sofía', 'Burgos Andrade', '0990458421', 'sofia_burgos@gmail.com', '$2b$12$3VfGZZAT350PHQVXTdRusOIo8pQpWWjhCT1YduZjoMmzs8vfQbcme', 'estudiante', 'default.png', '2026-07-31 12:48:41'),
(51, 'Mateo', 'Arias Rosado', '0990083949', 'mateo_arias@gmail.com', '$2b$12$3VfGZZAT350PHQVXTdRusOIo8pQpWWjhCT1YduZjoMmzs8vfQbcme', 'estudiante', 'default.png', '2026-08-05 10:37:17'),
(52, 'Henry', 'León Pazmiño', '0990066882', 'henry_leon@gmail.com', '$2b$12$3VfGZZAT350PHQVXTdRusOIo8pQpWWjhCT1YduZjoMmzs8vfQbcme', 'estudiante', 'default.png', '2026-08-16 13:44:13'),
(53, 'Wilson', 'Villacís Yagual', '0990811265', 'wilson_villacis@gmail.com', '$2b$12$3VfGZZAT350PHQVXTdRusOIo8pQpWWjhCT1YduZjoMmzs8vfQbcme', 'estudiante', 'default.png', '2026-08-13 14:59:32'),
(54, 'Dayana', 'Peña Aguirre', '0990844093', 'dayana_pena@gmail.com', '$2b$12$3VfGZZAT350PHQVXTdRusOIo8pQpWWjhCT1YduZjoMmzs8vfQbcme', 'estudiante', 'default.png', '2026-08-04 19:54:58'),
(55, 'Stefany', 'Tomalá Santos', '0990244845', 'stefany_tomala@gmail.com', '$2b$12$3VfGZZAT350PHQVXTdRusOIo8pQpWWjhCT1YduZjoMmzs8vfQbcme', 'estudiante', 'default.png', '2026-08-19 19:59:38'),
(56, 'David', 'Medina Palacios', '0990658280', 'david_medina@gmail.com', '$2b$12$3VfGZZAT350PHQVXTdRusOIo8pQpWWjhCT1YduZjoMmzs8vfQbcme', 'estudiante', 'default.png', '2026-07-25 13:56:20'),
(57, 'Iván', 'Ponce Vélez', '0990438299', 'ivan_ponce@gmail.com', '$2b$12$3VfGZZAT350PHQVXTdRusOIo8pQpWWjhCT1YduZjoMmzs8vfQbcme', 'estudiante', 'default.png', '2026-09-11 19:09:31'),
(58, 'Cristian', 'Tomalá Macías', '0990321571', 'cristian_tomala@gmail.com', '$2b$12$3VfGZZAT350PHQVXTdRusOIo8pQpWWjhCT1YduZjoMmzs8vfQbcme', 'estudiante', 'default.png', '2026-08-22 19:43:46'),
(59, 'Cristina', 'Burgos León', '0990164941', 'cristina_burgos@gmail.com', '$2b$12$3VfGZZAT350PHQVXTdRusOIo8pQpWWjhCT1YduZjoMmzs8vfQbcme', 'estudiante', 'default.png', '2026-07-29 16:33:54'),
(60, 'Mayra', 'Gómez Suárez', '0990577188', 'mayra_gomez@gmail.com', '$2b$12$3VfGZZAT350PHQVXTdRusOIo8pQpWWjhCT1YduZjoMmzs8vfQbcme', 'estudiante', 'default.png', '2026-08-12 19:28:37');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `cursos_catalogo`
--
ALTER TABLE `cursos_catalogo`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `cursos_galeria`
--
ALTER TABLE `cursos_galeria`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_galeria_curso` (`curso_id`);

--
-- Indices de la tabla `inscripciones`
--
ALTER TABLE `inscripciones`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_usuario_curso` (`usuario_id`,`curso`),
  ADD KEY `fk_inscripciones_profesor` (`profesor_id`),
  ADD KEY `fk_inscripciones_pedido` (`pedido_id`);

--
-- Indices de la tabla `pagos`
--
ALTER TABLE `pagos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_inscripcion_cuota` (`inscripcion_id`,`numero_cuota`);

--
-- Indices de la tabla `pedidos`
--
ALTER TABLE `pedidos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_pedidos_usuario` (`usuario_id`);

--
-- Indices de la tabla `profesores`
--
ALTER TABLE `profesores`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `cedula` (`cedula`),
  ADD UNIQUE KEY `correo` (`correo`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `cursos_catalogo`
--
ALTER TABLE `cursos_catalogo`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de la tabla `cursos_galeria`
--
ALTER TABLE `cursos_galeria`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `inscripciones`
--
ALTER TABLE `inscripciones`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=121;

--
-- AUTO_INCREMENT de la tabla `pagos`
--
ALTER TABLE `pagos`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=357;

--
-- AUTO_INCREMENT de la tabla `pedidos`
--
ALTER TABLE `pedidos`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `profesores`
--
ALTER TABLE `profesores`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=61;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `cursos_galeria`
--
ALTER TABLE `cursos_galeria`
  ADD CONSTRAINT `fk_galeria_curso` FOREIGN KEY (`curso_id`) REFERENCES `cursos_catalogo` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `inscripciones`
--
ALTER TABLE `inscripciones`
  ADD CONSTRAINT `fk_inscripciones_pedido` FOREIGN KEY (`pedido_id`) REFERENCES `pedidos` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_inscripciones_profesor` FOREIGN KEY (`profesor_id`) REFERENCES `profesores` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_inscripciones_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `pagos`
--
ALTER TABLE `pagos`
  ADD CONSTRAINT `fk_pagos_inscripcion` FOREIGN KEY (`inscripcion_id`) REFERENCES `inscripciones` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `pedidos`
--
ALTER TABLE `pedidos`
  ADD CONSTRAINT `fk_pedidos_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
