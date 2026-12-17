-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 17-12-2026 a las 18:44:42
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `pdval_db`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `almacen_entradas`
--

CREATE TABLE `almacen_entradas` (
  `id` int(11) NOT NULL,
  `fecha` timestamp NOT NULL DEFAULT current_timestamp(),
  `ton_proteina` decimal(10,2) DEFAULT 0.00,
  `ton_carbohidratos` decimal(10,2) DEFAULT 0.00,
  `ton_granos` decimal(10,2) DEFAULT 0.00,
  `ton_hipercalorico` decimal(10,2) DEFAULT 0.00,
  `observacion` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `almacen_entradas`
--

INSERT INTO `almacen_entradas` (`id`, `fecha`, `ton_proteina`, `ton_carbohidratos`, `ton_granos`, `ton_hipercalorico`, `observacion`) VALUES
(1, '2026-11-12 01:31:29', 140.00, 140.00, 140.00, 140.00, 'Entrega completada');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `almacen_stock`
--

CREATE TABLE `almacen_stock` (
  `id` int(11) NOT NULL,
  `ton_proteina` decimal(10,2) DEFAULT 0.00,
  `ton_carbohidratos` decimal(10,2) DEFAULT 0.00,
  `ton_granos` decimal(10,2) DEFAULT 0.00,
  `ton_hipercalorico` decimal(10,2) DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `almacen_stock`
--

INSERT INTO `almacen_stock` (`id`, `ton_proteina`, `ton_carbohidratos`, `ton_granos`, `ton_hipercalorico`) VALUES
(1, 140.00, 140.00, 140.00, 140.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `auditoria_cambios`
--

CREATE TABLE `auditoria_cambios` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) DEFAULT NULL,
  `tabla` varchar(50) NOT NULL,
  `registro_id` int(11) NOT NULL,
  `accion` enum('CREAR','ACTUALIZAR','ELIMINAR') NOT NULL,
  `valores_antes` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`valores_antes`)),
  `valores_despues` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`valores_despues`)),
  `fecha` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `auditoria_cambios`
--

INSERT INTO `auditoria_cambios` (`id`, `usuario_id`, `tabla`, `registro_id`, `accion`, `valores_antes`, `valores_despues`, `fecha`) VALUES
(1, 4, 'ciudadanos', 4, 'CREAR', NULL, '{\"cedula\":\"V11284833\",\"nombre\":\"Maria Alexdra\",\"apellido\":\"Veliz corro\",\"sexo\":\"Femenino\"}', '2026-10-31 16:30:59'),
(2, 3, 'ciudadanos', 5, 'CREAR', NULL, '{\"cedula\":\"V32658387\",\"nombre\":\"Juan carlos\",\"apellido\":\"Perez Avarez\",\"sexo\":\"Masculino\"}', '2026-11-02 04:02:03'),
(3, 2, 'ciudadanos', 6, 'CREAR', NULL, '{\"cedula\":\"V33116749\",\"nombre\":\"oswald eliathan\",\"apellido\":\"romero rojas\",\"sexo\":\"Masculino\"}', '2026-11-02 12:08:33'),
(4, 2, 'ciudadanos', 7, 'CREAR', NULL, '{\"cedula\":\"V33416908\",\"nombre\":\"Stefany valentina\",\"apellido\":\"Abreu cuicas\",\"sexo\":\"Femenino\"}', '2026-11-02 12:12:09'),
(5, 2, 'ciudadanos', 8, 'CREAR', NULL, '{\"cedula\":\"V31876277\",\"nombre\":\"Jonas David\",\"apellido\":\"Diaz Gil\",\"sexo\":\"Masculino\"}', '2026-11-02 12:17:02');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `auditoria_transiciones`
--

CREATE TABLE `auditoria_transiciones` (
  `id` int(11) NOT NULL,
  `tabla_afectada` varchar(50) NOT NULL,
  `registro_id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `estado_anterior` varchar(50) DEFAULT NULL,
  `estado_nuevo` varchar(50) DEFAULT NULL,
  `fecha_hora` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `auditoria_transiciones`
--

INSERT INTO `auditoria_transiciones` (`id`, `tabla_afectada`, `registro_id`, `usuario_id`, `estado_anterior`, `estado_nuevo`, `fecha_hora`) VALUES
(1, 'entregas_casas', 2, 2, 'Creado', 'En revision', '2026-10-29 21:46:59'),
(2, 'entregas_casas', 2, 2, 'En revision', 'Aprobado', '2026-10-29 21:47:02'),
(3, 'entregas_casas', 2, 2, 'Aprobado', 'Procesando', '2026-10-29 21:47:04'),
(4, 'entregas_casas', 3, 2, 'Creado', 'En revision', '2026-10-29 21:48:36'),
(5, 'entregas_casas', 4, 2, 'Creado', 'En revision', '2026-10-29 21:54:13'),
(6, 'entregas_casas', 4, 2, 'En revision', 'Aprobado', '2026-10-29 21:54:24'),
(7, 'entregas_casas', 4, 2, 'Aprobado', 'Procesando', '2026-10-29 21:54:27'),
(8, 'despacho_alimentos', 1, 2, 'Creado', 'En revision', '2026-10-29 22:00:21'),
(9, 'despacho_alimentos', 1, 2, 'En revision', 'Aprobado', '2026-10-29 22:01:36'),
(10, 'despacho_alimentos', 1, 2, 'Aprobado', 'Procesando', '2026-10-29 22:01:37'),
(11, 'entregas_casas', 3, 2, 'En revision', 'Aprobado', '2026-10-30 13:14:07'),
(12, 'entregas_casas', 1, 2, 'Creado', 'En revision', '2026-10-30 13:14:18'),
(13, 'entregas_casas', 1, 2, 'En revision', 'Aprobado', '2026-10-30 13:14:21'),
(14, 'entregas_casas', 1, 2, 'Aprobado', 'Procesando', '2026-10-30 13:14:23'),
(15, 'despacho_alimentos', 2, 2, 'Creado', 'En revision', '2026-10-30 13:52:00'),
(16, 'despacho_alimentos', 2, 2, 'En revision', 'Aprobado', '2026-10-30 13:52:02'),
(17, 'entregas_comunidades', 1, 2, 'Creado', 'En revision', '2026-10-30 15:26:25'),
(18, 'entregas_comunidades', 1, 2, 'En revision', 'Aprobado', '2026-10-30 15:26:26'),
(19, 'entregas_comunidades', 1, 2, 'Aprobado', 'Procesando', '2026-10-30 16:20:01'),
(20, 'entregas_comunidades', 2, 2, 'Creado', 'En revision', '2026-10-30 17:23:08'),
(21, 'entregas_comunidades', 2, 2, 'En revision', 'Aprobado', '2026-10-30 17:23:10'),
(22, 'entregas_casas', 3, 3, 'Aprobado', 'Procesando', '2026-10-30 22:29:46'),
(23, 'entregas_casas', 5, 3, 'Creado', 'En revision', '2026-10-30 22:30:04'),
(24, 'entregas_casas', 5, 3, 'En revision', 'Aprobado', '2026-10-30 22:30:07'),
(25, 'red_1x10', 1, 4, 'Pendiente', 'En Proceso', '2026-10-31 18:15:29'),
(26, 'red_1x10', 1, 4, 'En Proceso', 'Votado', '2026-10-31 18:15:31'),
(27, 'red_1x10', 1, 4, 'Votado', 'Aprobado', '2026-10-31 18:15:34'),
(28, 'solicitudes', 3, 2, 'Recibida', 'En Proceso', '2026-10-31 18:16:19'),
(29, 'solicitudes', 3, 2, 'En Proceso', 'Resuelta', '2026-10-31 18:16:20'),
(30, 'solicitudes', 3, 2, 'Resuelta', 'Cerrada', '2026-10-31 18:16:23'),
(31, 'entregas_casas', 5, 2, 'Aprobado', 'Procesando', '2026-10-31 18:59:52'),
(32, 'entregas_casas', 5, 2, 'Procesando', 'Finalizado', '2026-10-31 18:59:54'),
(33, 'entregas_casas', 4, 2, 'Procesando', 'Finalizado', '2026-10-31 18:59:56'),
(34, 'entregas_casas', 3, 2, 'Procesando', 'Finalizado', '2026-10-31 18:59:58'),
(35, 'entregas_casas', 2, 2, 'Procesando', 'Finalizado', '2026-10-31 18:59:59'),
(36, 'entregas_casas', 1, 2, 'Procesando', 'Finalizado', '2026-10-31 19:00:01'),
(37, 'despacho_alimentos', 2, 2, 'Aprobado', 'Procesando', '2026-10-31 19:13:51'),
(38, 'despacho_alimentos', 2, 2, 'Procesando', 'Finalizado', '2026-10-31 19:13:53'),
(39, 'despacho_alimentos', 1, 2, 'Procesando', 'Finalizado', '2026-10-31 19:13:54'),
(40, 'entregas_comunidades', 2, 2, 'Aprobado', 'Procesando', '2026-10-31 19:24:31'),
(41, 'entregas_comunidades', 2, 2, 'Procesando', 'Finalizado', '2026-10-31 19:24:33'),
(42, 'entregas_comunidades', 1, 2, 'Procesando', 'Finalizado', '2026-10-31 19:24:36'),
(43, 'entregas_comunas', 1, 2, 'Creado', 'En revision', '2026-10-31 19:25:25'),
(44, 'entregas_comunas', 1, 2, 'En revision', 'Aprobado', '2026-10-31 19:25:27'),
(45, 'entregas_comunas', 1, 2, 'Aprobado', 'Procesando', '2026-10-31 19:25:28'),
(46, 'entregas_comunas', 1, 2, 'Procesando', 'Finalizado', '2026-10-31 19:25:31'),
(47, 'entregas_misiones', 1, 2, 'Creado', 'En revision', '2026-10-31 19:25:51'),
(48, 'entregas_misiones', 1, 2, 'En revision', 'Aprobado', '2026-10-31 19:25:53'),
(49, 'entregas_misiones', 1, 2, 'Aprobado', 'Procesando', '2026-10-31 19:25:54'),
(50, 'entregas_misiones', 1, 2, 'Procesando', 'Finalizado', '2026-10-31 19:25:56'),
(51, 'entregas_casas', 6, 2, 'Creado', 'En revision', '2026-11-02 09:04:12'),
(52, 'entregas_casas', 6, 2, 'En revision', 'Aprobado', '2026-11-02 09:04:14'),
(53, 'entregas_casas', 6, 2, 'Aprobado', 'Procesando', '2026-11-02 09:04:16'),
(54, 'entregas_casas', 6, 2, 'Procesando', 'Finalizado', '2026-11-02 09:04:17'),
(55, 'entregas_casas', 8, 2, 'Creado', 'En revision', '2026-11-02 09:06:09'),
(56, 'entregas_casas', 8, 2, 'En revision', 'Aprobado', '2026-11-02 09:06:11'),
(57, 'entregas_casas', 8, 2, 'Aprobado', 'Procesando', '2026-11-02 09:06:12'),
(58, 'entregas_casas', 8, 2, 'Procesando', 'Finalizado', '2026-11-02 09:06:15'),
(59, 'entregas_casas', 9, 2, 'Creado', 'En revision', '2026-11-02 13:14:05'),
(60, 'entregas_casas', 9, 2, 'En revision', 'Aprobado', '2026-11-02 13:14:40'),
(61, 'entregas_casas', 9, 2, 'Aprobado', 'Procesando', '2026-11-02 13:14:48'),
(62, 'entregas_casas', 9, 2, 'Procesando', 'Finalizado', '2026-11-02 13:14:57'),
(63, 'red_1x10', 2, 5, 'Pendiente', 'En Proceso', '2026-11-02 13:49:19'),
(64, 'red_1x10', 2, 5, 'En Proceso', 'Votado', '2026-11-02 13:49:28'),
(65, 'red_1x10', 2, 2, 'Votado', 'Aprobado', '2026-11-03 19:26:17'),
(66, 'solicitudes', 4, 5, 'Recibida', 'En Proceso', '2026-11-04 19:48:19'),
(67, 'solicitudes', 4, 5, 'En Proceso', 'Resuelta', '2026-11-04 19:48:21'),
(68, 'solicitudes', 4, 5, 'Resuelta', 'Cerrada', '2026-11-04 19:48:23'),
(69, 'red_1x10', 3, 2, 'Pendiente', 'En Proceso', '2026-11-04 23:06:05'),
(70, 'red_1x10', 3, 2, 'En Proceso', 'Votado', '2026-11-04 23:06:08'),
(71, 'red_1x10', 3, 2, 'Votado', 'Aprobado', '2026-11-04 23:06:10'),
(72, 'despacho_alimentos', 3, 2, 'Creado', 'En revision', '2026-11-05 00:52:06'),
(73, 'despacho_alimentos', 3, 2, 'En revision', 'Aprobado', '2026-11-05 00:52:07'),
(74, 'despacho_alimentos', 3, 2, 'Aprobado', 'Procesando', '2026-11-05 00:52:09'),
(75, 'despacho_alimentos', 3, 2, 'Procesando', 'Finalizado', '2026-11-05 00:52:10'),
(76, 'solicitudes', 5, 2, 'Recibida', 'En Proceso', '2026-11-05 00:55:14'),
(77, 'solicitudes', 5, 2, 'En Proceso', 'Resuelta', '2026-11-05 00:55:15'),
(78, 'solicitudes', 5, 2, 'Resuelta', 'Cerrada', '2026-11-05 00:55:17'),
(79, 'red_1x10', 4, 2, 'Pendiente', 'En Proceso', '2026-11-05 01:19:20'),
(80, 'red_1x10', 4, 2, 'En Proceso', 'Votado', '2026-11-05 01:19:21'),
(81, 'red_1x10', 4, 2, 'Votado', 'Aprobado', '2026-11-05 01:19:23'),
(82, 'entregas_comunidades', 3, 2, 'Creado', 'En revision', '2026-11-05 01:47:40'),
(83, 'entregas_comunidades', 3, 2, 'En revision', 'Aprobado', '2026-11-05 01:47:42'),
(84, 'entregas_comunidades', 3, 2, 'Aprobado', 'Procesando', '2026-11-05 01:47:44'),
(85, 'entregas_comunidades', 3, 2, 'Procesando', 'Finalizado', '2026-11-05 01:47:45'),
(86, 'entregas_casas', 10, 2, 'Creado', 'En revision', '2026-11-05 11:29:19'),
(87, 'entregas_casas', 10, 2, 'En revision', 'Aprobado', '2026-11-05 11:29:21'),
(88, 'entregas_casas', 10, 2, 'Aprobado', 'Procesando', '2026-11-05 11:29:23'),
(89, 'entregas_casas', 10, 2, 'Procesando', 'Finalizado', '2026-11-05 11:29:26'),
(90, 'despacho_alimentos', 4, 2, 'Creado', 'En revision', '2026-11-05 11:36:09'),
(91, 'despacho_alimentos', 4, 2, 'En revision', 'Aprobado', '2026-11-05 11:36:11'),
(92, 'despacho_alimentos', 4, 2, 'Aprobado', 'Procesando', '2026-11-05 11:36:12'),
(93, 'despacho_alimentos', 4, 2, 'Procesando', 'Finalizado', '2026-11-05 11:36:14'),
(94, 'solicitudes', 7, 2, 'Recibida', 'En Proceso', '2026-11-05 14:56:25'),
(95, 'solicitudes', 7, 2, 'En Proceso', 'Resuelta', '2026-11-05 14:56:27'),
(96, 'solicitudes', 7, 2, 'Resuelta', 'Cerrada', '2026-11-05 14:56:30'),
(97, 'solicitudes', 8, 2, 'Resuelta', 'Cerrada', '2026-11-06 04:01:17'),
(98, 'solicitudes', 9, 2, 'Recibida', 'En Proceso', '2026-11-08 16:23:49'),
(99, 'solicitudes', 9, 2, 'En Proceso', 'Resuelta', '2026-11-08 16:23:51'),
(100, 'solicitudes', 9, 2, 'Resuelta', 'Cerrada', '2026-11-08 16:23:53'),
(101, 'solicitudes', 10, 2, 'Recibida', 'En Proceso', '2026-11-08 16:28:59'),
(102, 'solicitudes', 10, 2, 'En Proceso', 'Resuelta', '2026-11-08 16:29:08'),
(103, 'solicitudes', 10, 2, 'Resuelta', 'Cerrada', '2026-11-08 16:29:23'),
(104, 'entregas_casas', 11, 2, 'Creado', 'En revision', '2026-11-11 23:11:14'),
(105, 'entregas_casas', 11, 2, 'En revision', 'Aprobado', '2026-11-11 23:11:15'),
(106, 'entregas_casas', 11, 2, 'Aprobado', 'Procesando', '2026-11-11 23:11:17'),
(107, 'entregas_casas', 11, 2, 'Procesando', 'Finalizado', '2026-11-11 23:11:19');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `bases_misiones`
--

CREATE TABLE `bases_misiones` (
  `id` int(11) NOT NULL,
  `codigo` varchar(50) DEFAULT NULL,
  `nombre` varchar(100) NOT NULL,
  `municipio_id` int(11) DEFAULT NULL,
  `parroquia_id` int(11) DEFAULT NULL,
  `comunidad_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `bases_misiones`
--

INSERT INTO `bases_misiones` (`id`, `codigo`, `nombre`, `municipio_id`, `parroquia_id`, `comunidad_id`, `created_at`) VALUES
(1, 'COM-001', 'Bertha', 1, 1, 1, '2026-10-24 18:50:51');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `casas`
--

CREATE TABLE `casas` (
  `id` int(11) NOT NULL,
  `codigo` varchar(20) DEFAULT NULL,
  `nombre_casa` varchar(100) NOT NULL,
  `direccion` text DEFAULT NULL,
  `municipio_id` int(11) DEFAULT NULL,
  `parroquia_id` int(11) DEFAULT NULL,
  `comunidad_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `casas`
--

INSERT INTO `casas` (`id`, `codigo`, `nombre_casa`, `direccion`, `municipio_id`, `parroquia_id`, `comunidad_id`, `created_at`) VALUES
(2, 'COM-001', 'Casa comunal esperanza', 'sdfsdfsdfsdf', 1, 1, 1, '2026-10-24 17:12:06'),
(7, 'CA-234', 'Casa Comunal Viva', 'dsfsdfsdfsdfsdfsdf', 4, 4, 4, '2026-11-05 11:27:45'),
(8, 'COM-02534', 'Casa Veliz', 'Calle 8 adasdasd', 2, 2, 2, '2026-11-11 23:21:32');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ciudadanos`
--

CREATE TABLE `ciudadanos` (
  `id` int(11) NOT NULL,
  `cedula` varchar(20) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `apellido` varchar(50) NOT NULL,
  `telefono` varchar(15) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `fecha_nacimiento` date DEFAULT NULL,
  `edad` int(11) DEFAULT NULL,
  `direccion` text DEFAULT NULL,
  `sexo` enum('Masculino','Femenino') DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `ciudadanos`
--

INSERT INTO `ciudadanos` (`id`, `cedula`, `nombre`, `apellido`, `telefono`, `email`, `fecha_nacimiento`, `edad`, `direccion`, `sexo`, `created_at`) VALUES
(2, 'V-32658386', 'jose', 'Gonzalez', '0412-8301496', 'josealejandrovelizcorro@gmail.com', '2007-02-21', 19, 'calle 8 entre avenida dos y tres', 'Masculino', '2026-10-24 14:28:52'),
(3, 'V-112848834', 'Bertha', 'Veliz', '04127278583', 'berhaveliz@gmail.com', '1958-07-12', 52, 'calle 8 entre avenida dos y tres', 'Femenino', '2026-10-24 15:42:31'),
(4, 'V-11284833', 'Maria Alexdra', 'Veliz corro', '0412-8301589', 'marialejandravelizcorro@gmail.com', '1949-04-08', 51, 'calle 8 entre avenida dos y tres', 'Femenino', '2026-10-31 16:30:59'),
(5, 'V32658387', 'Juan carlos', 'Perez Avarez', '04127278678', 'juamcarlos321@gmail.com', '2000-02-22', 26, 'Av principal 3 y 2 entre calle 8 y 9', 'Masculino', '2026-11-02 04:02:03'),
(6, 'V-33116749', 'oswald eliathan', 'romero rojas', '04127040450', 'oswaldromero@gmail.com', '2008-10-23', 18, 'calle caja de agua', 'Masculino', '2026-11-02 12:08:33'),
(7, 'V-33416908', 'Stefany valentina', 'Abreu cuicas', '04140545338', 'Abreustefanya@gmail.com', '2008-10-06', 18, 'barrio la libertad Av 5 calle 2', 'Femenino', '2026-11-02 12:12:09'),
(8, 'V31876277', 'Jonas David', 'Diaz Gil', '04125622605', 'Jonasdiaz@proton.me', '2007-03-28', 19, 'Calle 1 Los Bolivarianos, Chivacoa, Bruzual, Yaracuy', 'Masculino', '2026-11-02 12:17:02');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `comunas`
--

CREATE TABLE `comunas` (
  `id` int(11) NOT NULL,
  `codigo` varchar(50) DEFAULT NULL,
  `nombre` varchar(100) NOT NULL,
  `numero_comunidades` int(11) DEFAULT 0,
  `municipio_id` int(11) DEFAULT NULL,
  `parroquia_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `comunas`
--

INSERT INTO `comunas` (`id`, `codigo`, `nombre`, `numero_comunidades`, `municipio_id`, `parroquia_id`, `created_at`) VALUES
(1, 'COM-001', 'Angel rafael gonzalez', 8, 1, 1, '2026-10-24 17:10:54'),
(2, 'COM-002', 'Angel rafael gonzalez', 60, 2, 2, '2026-11-02 03:41:06'),
(3, 'C999', 'VIda', 1, 3, 3, '2026-11-05 01:45:57'),
(4, 'C-589', 'Vida bella', 2, 4, 4, '2026-11-05 11:26:03');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `comunidades`
--

CREATE TABLE `comunidades` (
  `id` int(11) NOT NULL,
  `codigo` varchar(20) DEFAULT NULL,
  `nombre` varchar(100) NOT NULL,
  `numero_familias` int(11) DEFAULT 0,
  `comuna_id` int(11) DEFAULT NULL,
  `municipio_id` int(11) DEFAULT NULL,
  `parroquia_id` int(11) DEFAULT NULL,
  `descripcion_ubicacion` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `comunidades`
--

INSERT INTO `comunidades` (`id`, `codigo`, `nombre`, `numero_familias`, `comuna_id`, `municipio_id`, `parroquia_id`, `descripcion_ubicacion`, `created_at`) VALUES
(1, 'COM-0256', 'Cementerio los chorritos', 90, 1, 1, 1, 'dfgdfg', '2026-10-24 17:11:25'),
(2, 'COM-003', 'EL cantil', 50, 2, 2, 2, 'dfgdfg', '2026-11-02 03:41:47'),
(3, '890C', 'Jonas David', 12, 3, 3, 3, 'tduygdss', '2026-11-02 13:36:46'),
(4, 'C-328', 'Villa nueva', 60, 4, 4, 4, 'sdfsdfsdfsdfsfsdf', '2026-11-05 11:26:50');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `despacho_alimentos`
--

CREATE TABLE `despacho_alimentos` (
  `id` int(11) NOT NULL,
  `institucion_id` int(11) NOT NULL,
  `fecha_entrega` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `estado` enum('Creado','En revision','Aprobado','Procesando','Finalizado') DEFAULT 'Creado',
  `ton_proteina` decimal(10,2) DEFAULT 0.00,
  `ton_carbohidratos` decimal(10,2) DEFAULT 0.00,
  `ton_granos` decimal(10,2) DEFAULT 0.00,
  `ton_hipercalorico` decimal(10,2) DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `despacho_alimentos`
--

INSERT INTO `despacho_alimentos` (`id`, `institucion_id`, `fecha_entrega`, `created_at`, `estado`, `ton_proteina`, `ton_carbohidratos`, `ton_granos`, `ton_hipercalorico`) VALUES
(1, 1, '2020-02-22', '2026-10-29 22:00:18', 'Finalizado', 0.00, 0.00, 0.00, 0.00),
(2, 2, '2026-10-30', '2026-10-30 13:48:49', 'Finalizado', 230.00, 450.00, 566.00, 10.00),
(3, 1, '0000-00-00', '2026-11-05 00:52:04', 'Finalizado', 22.00, 22.00, 22.00, 22.00),
(4, 3, '0000-00-00', '2026-11-05 11:36:02', 'Finalizado', 400.00, 300.00, 100.00, 30.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `documentos_emitidos`
--

CREATE TABLE `documentos_emitidos` (
  `id` int(11) NOT NULL,
  `correlativo` varchar(50) NOT NULL,
  `tipo` varchar(50) NOT NULL,
  `registro_id` int(11) NOT NULL,
  `codigo_validacion` varchar(64) NOT NULL,
  `fecha_emision` timestamp NOT NULL DEFAULT current_timestamp(),
  `usuario_id` int(11) DEFAULT NULL,
  `estado` enum('activo','anulado') DEFAULT 'activo'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `documentos_emitidos`
--

INSERT INTO `documentos_emitidos` (`id`, `correlativo`, `tipo`, `registro_id`, `codigo_validacion`, `fecha_emision`, `usuario_id`, `estado`) VALUES
(1, 'PDVAL-COM-2026-00001', 'comunidad', 1, '0927B91A', '2026-11-02 02:46:44', 4, 'activo'),
(2, 'PDVAL-CAS-2026-00003', 'casa', 3, '649EF996', '2026-11-02 03:19:53', 4, 'activo'),
(4, 'PDVAL-CIU-2026-00007', 'ciudadano', 7, '76323C95', '2026-11-02 12:12:14', 2, 'activo'),
(5, 'PDVAL-CIU-2026-00008', 'ciudadano', 8, '4E36B1A1', '2026-11-02 12:22:35', 2, 'activo'),
(6, 'PDVAL-COM-2026-00002', 'comunidad', 2, 'DE838AC8', '2026-11-02 12:43:46', 2, 'activo'),
(7, 'PDVAL-CAS-2026-00002', 'casa', 2, 'A5D38D3B', '2026-11-03 22:42:26', 2, 'activo'),
(8, 'PDVAL-RES-2026-00006', 'responsable', 6, 'F3AAC8CD', '2026-11-03 23:04:52', 2, 'activo'),
(9, 'PDVAL-COM-2026-00003', 'comunidad', 3, '072F3A24', '2026-11-04 03:16:32', 2, 'activo'),
(10, 'PDVAL-RED-2026-00003', 'red_1x10', 3, '96CC6263', '2026-11-04 20:26:16', 2, 'activo'),
(11, 'PDVAL-RED-2026-00004', 'red_1x10', 4, 'F71F93CB', '2026-11-04 20:40:27', 2, 'activo'),
(12, 'PDVAL-RED-2026-00002', 'red_1x10', 2, '29E53688', '2026-11-04 23:06:33', 2, 'activo'),
(16, 'PDVAL-RES-2026-00001', 'responsable_mision', 1, '3DC75CEE', '2026-11-05 02:22:31', 2, 'activo'),
(17, 'PDVAL-CIU-2026-00006', 'ciudadano', 6, '0717A5EA', '2026-11-05 02:39:13', 2, 'activo'),
(18, 'PDVAL-ELE-2026-00001', 'eleccion', 1, '2B6EA039', '2026-11-06 03:15:05', 2, 'activo'),
(19, 'PDVAL-SOL-2026-00013', 'solicitud', 13, 'CD0D1F3C', '2026-11-08 18:14:48', 2, 'activo'),
(20, 'PDVAL-REV-2026-00020', 'revision', 20, 'BA72D137', '2026-11-08 18:52:16', 2, 'activo');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `elecciones`
--

CREATE TABLE `elecciones` (
  `id` int(11) NOT NULL,
  `codigo` varchar(50) NOT NULL,
  `nombre` varchar(150) NOT NULL,
  `municipio_id` int(11) DEFAULT NULL,
  `parroquia_id` int(11) DEFAULT NULL,
  `comuna_id` int(11) DEFAULT NULL,
  `comunidad_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `elecciones`
--

INSERT INTO `elecciones` (`id`, `codigo`, `nombre`, `municipio_id`, `parroquia_id`, `comuna_id`, `comunidad_id`, `created_at`) VALUES
(3, '41E92BEA78', 'sdsfsdfsdf', 2, 2, 2, 2, '2026-11-06 03:36:19');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `entregas_casas`
--

CREATE TABLE `entregas_casas` (
  `id` int(11) NOT NULL,
  `casa_id` int(11) NOT NULL,
  `responsable_id` int(11) NOT NULL,
  `fecha_entrega` timestamp NOT NULL DEFAULT current_timestamp(),
  `ton_proteina` decimal(10,2) DEFAULT 0.00,
  `ton_carbohidratos` decimal(10,2) DEFAULT 0.00,
  `ton_granos` decimal(10,2) DEFAULT 0.00,
  `ton_hipercalorico` decimal(10,2) DEFAULT 0.00,
  `estado` enum('Creado','En revision','Aprobado','Procesando','Finalizado') DEFAULT 'Creado'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `entregas_casas`
--

INSERT INTO `entregas_casas` (`id`, `casa_id`, `responsable_id`, `fecha_entrega`, `ton_proteina`, `ton_carbohidratos`, `ton_granos`, `ton_hipercalorico`, `estado`) VALUES
(1, 2, 2, '2026-10-29 03:12:47', 0.00, 0.00, 0.00, 0.00, 'Finalizado'),
(2, 2, 2, '2026-10-29 03:16:35', 500.00, 300.00, 400.00, 500.00, 'Finalizado'),
(3, 2, 2, '2026-10-29 21:44:38', 20.00, 30.00, 45.00, 65.00, 'Finalizado'),
(4, 2, 2, '2026-10-29 21:53:58', 250.00, 350.00, 400.00, 567.00, 'Finalizado'),
(5, 2, 2, '2026-10-30 22:30:00', 11111.00, 11111.00, 1111.00, 1111.00, 'Finalizado'),
(10, 7, 7, '2026-11-05 11:29:17', 300.00, 250.00, 150.00, 40.00, 'Finalizado'),
(11, 2, 2, '2026-11-11 23:11:09', 130.00, 11.00, 11.00, 11.00, 'Finalizado');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `entregas_comunas`
--

CREATE TABLE `entregas_comunas` (
  `id` int(11) NOT NULL,
  `comuna_id` int(11) NOT NULL,
  `ton_proteina` decimal(10,2) DEFAULT 0.00,
  `ton_carbohidratos` decimal(10,2) DEFAULT 0.00,
  `ton_granos` decimal(10,2) DEFAULT 0.00,
  `ton_hipercalorico` decimal(10,2) DEFAULT 0.00,
  `fecha_entrega` timestamp NOT NULL DEFAULT current_timestamp(),
  `estado` enum('Creado','En revision','Aprobado','Procesando','Finalizado') DEFAULT 'Creado'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `entregas_comunas`
--

INSERT INTO `entregas_comunas` (`id`, `comuna_id`, `ton_proteina`, `ton_carbohidratos`, `ton_granos`, `ton_hipercalorico`, `fecha_entrega`, `estado`) VALUES
(1, 1, 20.00, 20.00, 20.00, 20.00, '2026-10-30 18:03:05', 'Finalizado');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `entregas_comunidades`
--

CREATE TABLE `entregas_comunidades` (
  `id` int(11) NOT NULL,
  `comunidad_id` int(11) NOT NULL,
  `responsable_id` int(11) DEFAULT NULL,
  `ton_proteina` decimal(10,2) DEFAULT 0.00,
  `ton_carbohidratos` decimal(10,2) DEFAULT 0.00,
  `ton_granos` decimal(10,2) DEFAULT 0.00,
  `ton_hipercalorico` decimal(10,2) DEFAULT 0.00,
  `fecha_entrega` timestamp NOT NULL DEFAULT current_timestamp(),
  `estado` enum('Creado','En revision','Aprobado','Procesando','Finalizado') DEFAULT 'Creado'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `entregas_comunidades`
--

INSERT INTO `entregas_comunidades` (`id`, `comunidad_id`, `responsable_id`, `ton_proteina`, `ton_carbohidratos`, `ton_granos`, `ton_hipercalorico`, `fecha_entrega`, `estado`) VALUES
(1, 1, NULL, 2494.00, 245.00, 245.00, 255.00, '2026-10-30 15:26:22', 'Finalizado'),
(2, 1, 1, 1.00, 2.00, 3.00, 4.00, '2026-10-30 17:23:01', 'Finalizado'),
(3, 3, 2, 400.00, 1000.00, 1000.00, 200.00, '2026-11-05 01:47:38', 'Finalizado');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `entregas_misiones`
--

CREATE TABLE `entregas_misiones` (
  `id` int(11) NOT NULL,
  `mision_id` int(11) NOT NULL,
  `responsable_id` int(11) DEFAULT NULL,
  `ton_proteina` decimal(10,2) DEFAULT 0.00,
  `ton_carbohidratos` decimal(10,2) DEFAULT 0.00,
  `ton_granos` decimal(10,2) DEFAULT 0.00,
  `ton_hipercalorico` decimal(10,2) DEFAULT 0.00,
  `fecha_entrega` timestamp NOT NULL DEFAULT current_timestamp(),
  `estado` enum('Creado','En revision','Aprobado','Procesando','Finalizado') DEFAULT 'Creado'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `entregas_misiones`
--

INSERT INTO `entregas_misiones` (`id`, `mision_id`, `responsable_id`, `ton_proteina`, `ton_carbohidratos`, `ton_granos`, `ton_hipercalorico`, `fecha_entrega`, `estado`) VALUES
(1, 1, 1, 1.00, 1.00, 2.00, 3.00, '2026-10-31 19:25:49', 'Finalizado');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `instituciones`
--

CREATE TABLE `instituciones` (
  `id` int(11) NOT NULL,
  `codigo` varchar(20) DEFAULT NULL,
  `nombre` varchar(100) NOT NULL,
  `matricula` int(11) DEFAULT 0,
  `municipio_id` int(11) DEFAULT NULL,
  `parroquia_id` int(11) DEFAULT NULL,
  `comunidad_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `instituciones`
--

INSERT INTO `instituciones` (`id`, `codigo`, `nombre`, `matricula`, `municipio_id`, `parroquia_id`, `comunidad_id`, `created_at`) VALUES
(1, 'EMT-001', 'Angel rafael gonzalez', 0, 1, 1, 1, '2026-10-24 18:21:26'),
(2, 'COM-001', 'JAvier', 250, 1, 1, 1, '2026-10-30 13:45:51'),
(3, 'C-678', 'Miguel Angel Granado', 1200, 4, 4, 4, '2026-11-05 11:35:26');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `intentos_verificacion`
--

CREATE TABLE `intentos_verificacion` (
  `ip` varchar(45) NOT NULL,
  `intentos` int(11) DEFAULT 0,
  `ultimo_intento` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `municipios`
--

CREATE TABLE `municipios` (
  `id` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `municipios`
--

INSERT INTO `municipios` (`id`, `nombre`) VALUES
(1, 'Aristides Bastidas'),
(2, 'Bolivar'),
(3, 'Bruzual'),
(4, 'Cocorote'),
(5, 'Independencia'),
(6, 'La Trinidad'),
(7, 'Manuel Monge'),
(8, 'Nirgua'),
(9, 'Paez'),
(10, 'Peña'),
(11, 'San Felipe'),
(12, 'Sucre'),
(13, 'Urachiche'),
(14, 'Veroes');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `parroquias`
--

CREATE TABLE `parroquias` (
  `id` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `municipio_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `parroquias`
--

INSERT INTO `parroquias` (`id`, `nombre`, `municipio_id`) VALUES
(2, 'Aroa', 2),
(6, 'Boraure', 6),
(3, 'Chivacoa', 3),
(4, 'Cocorote', 4),
(14, 'Farriar', 14),
(12, 'Guama', 12),
(5, 'Independencia', 5),
(8, 'Nirgua', 8),
(9, 'Sabana de Parra', 9),
(11, 'San Felipe', 11),
(1, 'San Pablo', 1),
(13, 'Urachiche', 13),
(10, 'Yaritagua', 10),
(7, 'Yumare', 7);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `proyectos_comunitarios`
--

CREATE TABLE `proyectos_comunitarios` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `municipio_id` int(11) DEFAULT NULL,
  `parroquia_id` int(11) DEFAULT NULL,
  `estado` enum('Aprobado','Denegado','Pendiente') DEFAULT 'Pendiente',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `red_1x10`
--

CREATE TABLE `red_1x10` (
  `id` int(11) NOT NULL,
  `cedula` varchar(20) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `apellido` varchar(100) NOT NULL,
  `telefono` varchar(15) DEFAULT NULL,
  `cargo` varchar(100) DEFAULT NULL,
  `municipio_id` int(11) DEFAULT NULL,
  `parroquia_id` int(11) DEFAULT NULL,
  `centro_votacion` varchar(150) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `estado` enum('Pendiente','En Proceso','Votado','Aprobado') DEFAULT 'Pendiente'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `red_1x10`
--

INSERT INTO `red_1x10` (`id`, `cedula`, `nombre`, `apellido`, `telefono`, `cargo`, `municipio_id`, `parroquia_id`, `centro_votacion`, `created_at`, `estado`) VALUES
(1, 'V-32658386', 'jose', 'Gonzalez', '0412-8301496', 'maquinista', 4, 4, 'escuela', '2026-10-24 19:30:23', 'Aprobado'),
(2, 'V31876277', 'Jonas David', 'Diaz Gil', '04125622605', 'Maquinista', 1, 1, 'julio urrutia', '2026-11-02 13:48:45', 'Aprobado'),
(3, 'V-33416908', 'Stefany valentina', 'Abreu cuicas', '04140545338', 'secretaria', 1, 1, 'julio urrutia', '2026-11-04 18:22:35', 'Aprobado'),
(4, 'V-11284833', 'Maria Alexdra', 'Veliz corro', '0412-8301589', 'Administradora', 4, 4, 'Francisco Javir Ustariz', '2026-11-04 20:39:16', 'Aprobado');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `red_1x10_integrantes`
--

CREATE TABLE `red_1x10_integrantes` (
  `id` int(11) NOT NULL,
  `red_1x10_id` int(11) NOT NULL,
  `cedula` varchar(20) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `voto` tinyint(1) DEFAULT 0,
  `proyecto_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `red_1x10_integrantes`
--

INSERT INTO `red_1x10_integrantes` (`id`, `red_1x10_id`, `cedula`, `created_at`, `voto`, `proyecto_id`) VALUES
(1, 1, '32658386', '2026-10-24 19:30:30', 0, NULL),
(2, 1, '11284833', '2026-10-25 13:48:01', 0, NULL),
(3, 1, '11284444', '2026-10-30 18:49:56', 0, NULL),
(18, 4, '12233445', '2026-11-04 20:57:06', 0, 2),
(19, 4, '1111111', '2026-11-04 20:57:54', 0, 2),
(20, 3, '454456456', '2026-11-04 21:40:39', 1, 3),
(21, 3, '32456756856', '2026-11-04 21:41:03', 0, 3),
(22, 4, '1231231231', '2026-11-06 03:36:32', 1, 3);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `responsables`
--

CREATE TABLE `responsables` (
  `id` int(11) NOT NULL,
  `cedula` varchar(20) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `apellido` varchar(100) DEFAULT NULL,
  `telefono` varchar(15) DEFAULT NULL,
  `fecha_nacimiento` date DEFAULT NULL,
  `edad` int(11) DEFAULT NULL,
  `casa_id` int(11) DEFAULT NULL,
  `municipio_id` int(11) DEFAULT NULL,
  `parroquia_id` int(11) DEFAULT NULL,
  `fecha_ingreso` date NOT NULL,
  `fecha_retiro` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `responsables`
--

INSERT INTO `responsables` (`id`, `cedula`, `nombre`, `apellido`, `telefono`, `fecha_nacimiento`, `edad`, `casa_id`, `municipio_id`, `parroquia_id`, `fecha_ingreso`, `fecha_retiro`, `created_at`) VALUES
(2, 'V-32658386', 'jose', 'Gonzalez', '0412-8301496', '2007-02-21', 19, 2, 1, 1, '2222-02-21', NULL, '2026-10-25 02:08:41'),
(3, 'V32658387', 'Juan carlos', 'Perez Avarez', '04127278678', '2000-02-22', 26, NULL, 2, 2, '2004-02-21', NULL, '2026-11-02 09:03:46'),
(4, 'V11284833', 'Maria Alexdra', 'Veliz corro', '0412-8301589', '1949-04-08', 51, 8, 2, 2, '2222-02-22', NULL, '2026-11-02 09:05:45'),
(5, 'V31876277', 'Jonas David', 'Diaz Gil', '04125622605', '2007-03-28', 19, 2, 1, 1, '2025-01-01', NULL, '2026-11-02 12:18:32'),
(7, 'V-33116749', 'oswald eliathan', 'romero rojas', '04127040450', '2008-10-23', 18, 7, 4, 4, '2010-03-19', NULL, '2026-11-05 11:28:44');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `responsables_comunidad`
--

CREATE TABLE `responsables_comunidad` (
  `id` int(11) NOT NULL,
  `cedula` varchar(20) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `apellido` varchar(100) DEFAULT NULL,
  `telefono` varchar(15) DEFAULT NULL,
  `municipio_id` int(11) DEFAULT NULL,
  `parroquia_id` int(11) DEFAULT NULL,
  `comunidad_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `responsables_comunidad`
--

INSERT INTO `responsables_comunidad` (`id`, `cedula`, `nombre`, `apellido`, `telefono`, `municipio_id`, `parroquia_id`, `comunidad_id`, `created_at`) VALUES
(1, 'V-32658386', 'jose', 'Gonzalez', '0412-8301496', 1, 1, 1, '2026-10-25 02:15:19'),
(2, 'V-33416908', 'Stefany valentina', 'Abreu cuicas', '04140545338', 3, 3, 3, '2026-11-05 01:46:46');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `responsables_misiones`
--

CREATE TABLE `responsables_misiones` (
  `id` int(11) NOT NULL,
  `mision_id` int(11) NOT NULL,
  `cedula` varchar(20) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `apellido` varchar(100) DEFAULT NULL,
  `telefono` varchar(15) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `responsables_misiones`
--

INSERT INTO `responsables_misiones` (`id`, `mision_id`, `cedula`, `nombre`, `apellido`, `telefono`, `created_at`) VALUES
(1, 1, 'V-32658386', 'jose', 'Gonzalez', '0412-8301496', '2026-10-31 03:42:26');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `solicitudes`
--

CREATE TABLE `solicitudes` (
  `id` int(11) NOT NULL,
  `comunidad_id` int(11) DEFAULT NULL,
  `municipio_id` int(11) DEFAULT NULL,
  `parroquia_id` int(11) DEFAULT NULL,
  `motivo` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `estado` enum('Recibida','En Proceso','Resuelta','Cerrada') DEFAULT 'Recibida',
  `respuesta` text DEFAULT NULL,
  `fecha_resolucion` datetime DEFAULT NULL,
  `evidencia_foto` varchar(255) DEFAULT NULL,
  `notas_revision` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `solicitudes`
--

INSERT INTO `solicitudes` (`id`, `comunidad_id`, `municipio_id`, `parroquia_id`, `motivo`, `created_at`, `estado`, `respuesta`, `fecha_resolucion`, `evidencia_foto`, `notas_revision`) VALUES
(19, 2, 2, 2, 'sdfsdfsdfsdfds', '2026-11-08 18:40:58', '', NULL, NULL, 'uploads/evidencias/1794163494_Captura de pantalla 2026-11-03 145623.png', 'dsfsfsdfsdfsdf'),
(20, 3, 3, 3, 'sdfsdfsdfsdfsd', '2026-11-08 18:45:05', '', NULL, NULL, 'uploads/evidencias/1794163514_Captura de pantalla 2026-11-03 145724.png', 'fsdfsdfsdfsdf'),
(21, 2, 2, 2, 'sdsdsdsdsdsdsdsdd', '2026-11-09 03:19:00', 'Recibida', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `trabajadores`
--

CREATE TABLE `trabajadores` (
  `id` int(11) NOT NULL,
  `cedula` varchar(20) NOT NULL,
  `cargo` varchar(100) NOT NULL,
  `fecha_ingreso` date NOT NULL,
  `fecha_retiro` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `trabajadores`
--

INSERT INTO `trabajadores` (`id`, `cedula`, `cargo`, `fecha_ingreso`, `fecha_retiro`, `created_at`) VALUES
(1, 'V-32658386', 'maquinista', '2007-02-21', NULL, '2026-10-24 14:31:37'),
(2, 'V-112848834', 'secretaria', '2015-11-11', '2020-02-21', '2026-10-24 16:33:35'),
(4, 'V31876277', 'Maquinisto', '2026-01-05', NULL, '2026-11-02 12:17:37'),
(5, 'V-33416908', 'secretaria', '2020-02-20', NULL, '2026-11-04 18:22:17'),
(6, 'V-11284833', 'Administradora', '2000-04-16', NULL, '2026-11-04 20:38:39');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `apellido` varchar(50) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `rol` enum('Administrativo','Tecnico') DEFAULT 'Tecnico',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `activo` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombre`, `apellido`, `username`, `password`, `rol`, `created_at`, `activo`) VALUES
(1, 'Admin', 'Sistema', 'admin', '$2y$10$eImiTXuWVxfM37uY4JANjQ==.mJgK5vK5K5K5K5K5K5K5K5K5K5K5K5K', 'Tecnico', '2026-10-22 01:36:39', 1),
(2, 'jose', 'Gonzalez', 'Enderguor', '$2y$10$6WPKgLmkQ4K1veXQe9uVmuG61cudoziZ5/rwnjOf1Uh0JcUIOUw9u', 'Tecnico', '2026-10-24 14:25:42', 1),
(3, 'Bertha', 'Veliz', 'Bertha', '$2y$10$VCtzC7s0tC4MrjnrKDZy2OZ1xhMHe1NxPI3li3sKkk2Lh7i9iPSei', 'Tecnico', '2026-10-30 22:27:14', 1),
(4, 'JAvier', 'Veliz', 'Veliz123.', '$2y$10$QdTQGPN4S.yMqS7yyhfLZupec.Abnwyjc0lWVm9DfwAnWlpuCHsbO', 'Administrativo', '2026-10-31 15:25:17', 1),
(5, 'alanny', 'camacho', 'alannyc', '$2y$10$K13cdlhVvkhVGwH6.SSi2O/4PY0ALDDu1NgNsA0tGLDtgtkpzI1z2', 'Administrativo', '2026-11-02 13:41:18', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `votos`
--

CREATE TABLE `votos` (
  `id` int(11) NOT NULL,
  `cedula_ciudadano` varchar(20) NOT NULL,
  `proyecto_id` int(11) NOT NULL,
  `aprobado` tinyint(1) DEFAULT 0,
  `fecha_voto` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `almacen_entradas`
--
ALTER TABLE `almacen_entradas`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `almacen_stock`
--
ALTER TABLE `almacen_stock`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `auditoria_cambios`
--
ALTER TABLE `auditoria_cambios`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- Indices de la tabla `auditoria_transiciones`
--
ALTER TABLE `auditoria_transiciones`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- Indices de la tabla `bases_misiones`
--
ALTER TABLE `bases_misiones`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `codigo` (`codigo`),
  ADD KEY `municipio_id` (`municipio_id`),
  ADD KEY `parroquia_id` (`parroquia_id`),
  ADD KEY `comunidad_id` (`comunidad_id`);

--
-- Indices de la tabla `casas`
--
ALTER TABLE `casas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `codigo` (`codigo`),
  ADD KEY `municipio_id` (`municipio_id`),
  ADD KEY `parroquia_id` (`parroquia_id`),
  ADD KEY `comunidad_id` (`comunidad_id`);

--
-- Indices de la tabla `ciudadanos`
--
ALTER TABLE `ciudadanos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `cedula` (`cedula`);

--
-- Indices de la tabla `comunas`
--
ALTER TABLE `comunas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `codigo` (`codigo`),
  ADD KEY `municipio_id` (`municipio_id`),
  ADD KEY `parroquia_id` (`parroquia_id`);

--
-- Indices de la tabla `comunidades`
--
ALTER TABLE `comunidades`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `codigo` (`codigo`),
  ADD KEY `comuna_id` (`comuna_id`),
  ADD KEY `municipio_id` (`municipio_id`),
  ADD KEY `parroquia_id` (`parroquia_id`);

--
-- Indices de la tabla `despacho_alimentos`
--
ALTER TABLE `despacho_alimentos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `institucion_id` (`institucion_id`);

--
-- Indices de la tabla `documentos_emitidos`
--
ALTER TABLE `documentos_emitidos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `correlativo` (`correlativo`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- Indices de la tabla `elecciones`
--
ALTER TABLE `elecciones`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `codigo` (`codigo`);

--
-- Indices de la tabla `entregas_casas`
--
ALTER TABLE `entregas_casas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `casa_id` (`casa_id`),
  ADD KEY `responsable_id` (`responsable_id`);

--
-- Indices de la tabla `entregas_comunas`
--
ALTER TABLE `entregas_comunas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `comuna_id` (`comuna_id`);

--
-- Indices de la tabla `entregas_comunidades`
--
ALTER TABLE `entregas_comunidades`
  ADD PRIMARY KEY (`id`),
  ADD KEY `comunidad_id` (`comunidad_id`);

--
-- Indices de la tabla `entregas_misiones`
--
ALTER TABLE `entregas_misiones`
  ADD PRIMARY KEY (`id`),
  ADD KEY `mision_id` (`mision_id`),
  ADD KEY `responsable_id` (`responsable_id`);

--
-- Indices de la tabla `instituciones`
--
ALTER TABLE `instituciones`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `codigo` (`codigo`),
  ADD KEY `municipio_id` (`municipio_id`),
  ADD KEY `parroquia_id` (`parroquia_id`),
  ADD KEY `comunidad_id` (`comunidad_id`);

--
-- Indices de la tabla `intentos_verificacion`
--
ALTER TABLE `intentos_verificacion`
  ADD PRIMARY KEY (`ip`);

--
-- Indices de la tabla `municipios`
--
ALTER TABLE `municipios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nombre` (`nombre`);

--
-- Indices de la tabla `parroquias`
--
ALTER TABLE `parroquias`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_parroquia_municipio` (`nombre`,`municipio_id`),
  ADD KEY `municipio_id` (`municipio_id`);

--
-- Indices de la tabla `proyectos_comunitarios`
--
ALTER TABLE `proyectos_comunitarios`
  ADD PRIMARY KEY (`id`),
  ADD KEY `municipio_id` (`municipio_id`),
  ADD KEY `parroquia_id` (`parroquia_id`);

--
-- Indices de la tabla `red_1x10`
--
ALTER TABLE `red_1x10`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cedula` (`cedula`),
  ADD KEY `municipio_id` (`municipio_id`),
  ADD KEY `parroquia_id` (`parroquia_id`);

--
-- Indices de la tabla `red_1x10_integrantes`
--
ALTER TABLE `red_1x10_integrantes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `red_1x10_id` (`red_1x10_id`),
  ADD KEY `fk_voto_proyecto` (`proyecto_id`);

--
-- Indices de la tabla `responsables`
--
ALTER TABLE `responsables`
  ADD PRIMARY KEY (`id`),
  ADD KEY `casa_id` (`casa_id`),
  ADD KEY `municipio_id` (`municipio_id`),
  ADD KEY `parroquia_id` (`parroquia_id`);

--
-- Indices de la tabla `responsables_comunidad`
--
ALTER TABLE `responsables_comunidad`
  ADD PRIMARY KEY (`id`),
  ADD KEY `municipio_id` (`municipio_id`),
  ADD KEY `parroquia_id` (`parroquia_id`),
  ADD KEY `comunidad_id` (`comunidad_id`);

--
-- Indices de la tabla `responsables_misiones`
--
ALTER TABLE `responsables_misiones`
  ADD PRIMARY KEY (`id`),
  ADD KEY `mision_id` (`mision_id`);

--
-- Indices de la tabla `solicitudes`
--
ALTER TABLE `solicitudes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `municipio_id` (`municipio_id`),
  ADD KEY `parroquia_id` (`parroquia_id`),
  ADD KEY `fk_solicitud_comunidad` (`comunidad_id`);

--
-- Indices de la tabla `trabajadores`
--
ALTER TABLE `trabajadores`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cedula` (`cedula`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indices de la tabla `votos`
--
ALTER TABLE `votos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cedula_ciudadano` (`cedula_ciudadano`),
  ADD KEY `proyecto_id` (`proyecto_id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `almacen_entradas`
--
ALTER TABLE `almacen_entradas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `almacen_stock`
--
ALTER TABLE `almacen_stock`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `auditoria_cambios`
--
ALTER TABLE `auditoria_cambios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `auditoria_transiciones`
--
ALTER TABLE `auditoria_transiciones`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=108;

--
-- AUTO_INCREMENT de la tabla `bases_misiones`
--
ALTER TABLE `bases_misiones`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `casas`
--
ALTER TABLE `casas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `ciudadanos`
--
ALTER TABLE `ciudadanos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `comunas`
--
ALTER TABLE `comunas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `comunidades`
--
ALTER TABLE `comunidades`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `despacho_alimentos`
--
ALTER TABLE `despacho_alimentos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `documentos_emitidos`
--
ALTER TABLE `documentos_emitidos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT de la tabla `elecciones`
--
ALTER TABLE `elecciones`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `entregas_casas`
--
ALTER TABLE `entregas_casas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de la tabla `entregas_comunas`
--
ALTER TABLE `entregas_comunas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `entregas_comunidades`
--
ALTER TABLE `entregas_comunidades`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `entregas_misiones`
--
ALTER TABLE `entregas_misiones`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `instituciones`
--
ALTER TABLE `instituciones`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `municipios`
--
ALTER TABLE `municipios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT de la tabla `parroquias`
--
ALTER TABLE `parroquias`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT de la tabla `proyectos_comunitarios`
--
ALTER TABLE `proyectos_comunitarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `red_1x10`
--
ALTER TABLE `red_1x10`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `red_1x10_integrantes`
--
ALTER TABLE `red_1x10_integrantes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT de la tabla `responsables`
--
ALTER TABLE `responsables`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `responsables_comunidad`
--
ALTER TABLE `responsables_comunidad`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `responsables_misiones`
--
ALTER TABLE `responsables_misiones`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `solicitudes`
--
ALTER TABLE `solicitudes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT de la tabla `trabajadores`
--
ALTER TABLE `trabajadores`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `votos`
--
ALTER TABLE `votos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `auditoria_cambios`
--
ALTER TABLE `auditoria_cambios`
  ADD CONSTRAINT `auditoria_cambios_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `auditoria_transiciones`
--
ALTER TABLE `auditoria_transiciones`
  ADD CONSTRAINT `auditoria_transiciones_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`);

--
-- Filtros para la tabla `bases_misiones`
--
ALTER TABLE `bases_misiones`
  ADD CONSTRAINT `bases_misiones_ibfk_1` FOREIGN KEY (`municipio_id`) REFERENCES `municipios` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `bases_misiones_ibfk_2` FOREIGN KEY (`parroquia_id`) REFERENCES `parroquias` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `bases_misiones_ibfk_3` FOREIGN KEY (`comunidad_id`) REFERENCES `comunidades` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `casas`
--
ALTER TABLE `casas`
  ADD CONSTRAINT `casas_ibfk_1` FOREIGN KEY (`municipio_id`) REFERENCES `municipios` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `casas_ibfk_2` FOREIGN KEY (`parroquia_id`) REFERENCES `parroquias` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `casas_ibfk_3` FOREIGN KEY (`comunidad_id`) REFERENCES `comunidades` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `comunas`
--
ALTER TABLE `comunas`
  ADD CONSTRAINT `comunas_ibfk_1` FOREIGN KEY (`municipio_id`) REFERENCES `municipios` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `comunas_ibfk_2` FOREIGN KEY (`parroquia_id`) REFERENCES `parroquias` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `comunidades`
--
ALTER TABLE `comunidades`
  ADD CONSTRAINT `comunidades_ibfk_1` FOREIGN KEY (`comuna_id`) REFERENCES `comunas` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `comunidades_ibfk_2` FOREIGN KEY (`municipio_id`) REFERENCES `municipios` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `comunidades_ibfk_3` FOREIGN KEY (`parroquia_id`) REFERENCES `parroquias` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `despacho_alimentos`
--
ALTER TABLE `despacho_alimentos`
  ADD CONSTRAINT `despacho_alimentos_ibfk_1` FOREIGN KEY (`institucion_id`) REFERENCES `instituciones` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `documentos_emitidos`
--
ALTER TABLE `documentos_emitidos`
  ADD CONSTRAINT `documentos_emitidos_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `entregas_casas`
--
ALTER TABLE `entregas_casas`
  ADD CONSTRAINT `entregas_casas_ibfk_1` FOREIGN KEY (`casa_id`) REFERENCES `casas` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `entregas_casas_ibfk_2` FOREIGN KEY (`responsable_id`) REFERENCES `responsables` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `entregas_comunas`
--
ALTER TABLE `entregas_comunas`
  ADD CONSTRAINT `entregas_comunas_ibfk_1` FOREIGN KEY (`comuna_id`) REFERENCES `comunas` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `entregas_comunidades`
--
ALTER TABLE `entregas_comunidades`
  ADD CONSTRAINT `entregas_comunidades_ibfk_1` FOREIGN KEY (`comunidad_id`) REFERENCES `comunidades` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `entregas_misiones`
--
ALTER TABLE `entregas_misiones`
  ADD CONSTRAINT `entregas_misiones_ibfk_1` FOREIGN KEY (`mision_id`) REFERENCES `bases_misiones` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `entregas_misiones_ibfk_2` FOREIGN KEY (`responsable_id`) REFERENCES `responsables_misiones` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `instituciones`
--
ALTER TABLE `instituciones`
  ADD CONSTRAINT `instituciones_ibfk_1` FOREIGN KEY (`municipio_id`) REFERENCES `municipios` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `instituciones_ibfk_2` FOREIGN KEY (`parroquia_id`) REFERENCES `parroquias` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `instituciones_ibfk_3` FOREIGN KEY (`comunidad_id`) REFERENCES `comunidades` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `parroquias`
--
ALTER TABLE `parroquias`
  ADD CONSTRAINT `parroquias_ibfk_1` FOREIGN KEY (`municipio_id`) REFERENCES `municipios` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `proyectos_comunitarios`
--
ALTER TABLE `proyectos_comunitarios`
  ADD CONSTRAINT `proyectos_comunitarios_ibfk_1` FOREIGN KEY (`municipio_id`) REFERENCES `municipios` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `proyectos_comunitarios_ibfk_2` FOREIGN KEY (`parroquia_id`) REFERENCES `parroquias` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `red_1x10`
--
ALTER TABLE `red_1x10`
  ADD CONSTRAINT `red_1x10_ibfk_1` FOREIGN KEY (`cedula`) REFERENCES `ciudadanos` (`cedula`) ON DELETE CASCADE,
  ADD CONSTRAINT `red_1x10_ibfk_2` FOREIGN KEY (`municipio_id`) REFERENCES `municipios` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `red_1x10_ibfk_3` FOREIGN KEY (`parroquia_id`) REFERENCES `parroquias` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `red_1x10_integrantes`
--
ALTER TABLE `red_1x10_integrantes`
  ADD CONSTRAINT `red_1x10_integrantes_ibfk_1` FOREIGN KEY (`red_1x10_id`) REFERENCES `red_1x10` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `responsables`
--
ALTER TABLE `responsables`
  ADD CONSTRAINT `responsables_ibfk_1` FOREIGN KEY (`casa_id`) REFERENCES `casas` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `responsables_ibfk_2` FOREIGN KEY (`municipio_id`) REFERENCES `municipios` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `responsables_ibfk_3` FOREIGN KEY (`parroquia_id`) REFERENCES `parroquias` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `responsables_comunidad`
--
ALTER TABLE `responsables_comunidad`
  ADD CONSTRAINT `responsables_comunidad_ibfk_1` FOREIGN KEY (`municipio_id`) REFERENCES `municipios` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `responsables_comunidad_ibfk_2` FOREIGN KEY (`parroquia_id`) REFERENCES `parroquias` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `responsables_comunidad_ibfk_3` FOREIGN KEY (`comunidad_id`) REFERENCES `comunidades` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `responsables_misiones`
--
ALTER TABLE `responsables_misiones`
  ADD CONSTRAINT `responsables_misiones_ibfk_1` FOREIGN KEY (`mision_id`) REFERENCES `bases_misiones` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `solicitudes`
--
ALTER TABLE `solicitudes`
  ADD CONSTRAINT `fk_solicitud_comunidad` FOREIGN KEY (`comunidad_id`) REFERENCES `comunidades` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `solicitudes_ibfk_1` FOREIGN KEY (`municipio_id`) REFERENCES `municipios` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `solicitudes_ibfk_2` FOREIGN KEY (`parroquia_id`) REFERENCES `parroquias` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `trabajadores`
--
ALTER TABLE `trabajadores`
  ADD CONSTRAINT `trabajadores_ibfk_1` FOREIGN KEY (`cedula`) REFERENCES `ciudadanos` (`cedula`) ON DELETE CASCADE;

--
-- Filtros para la tabla `votos`
--
ALTER TABLE `votos`
  ADD CONSTRAINT `votos_ibfk_1` FOREIGN KEY (`cedula_ciudadano`) REFERENCES `ciudadanos` (`cedula`) ON DELETE CASCADE,
  ADD CONSTRAINT `votos_ibfk_2` FOREIGN KEY (`proyecto_id`) REFERENCES `proyectos_comunitarios` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
