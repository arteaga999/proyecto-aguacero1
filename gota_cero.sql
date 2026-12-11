-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 11-12-2026 a las 06:15:39
-- Versión del servidor: 10.11.19-MariaDB
-- Versión de PHP: 8.3.37

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `gota_cero`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `abastecimientos`
--

CREATE TABLE `abastecimientos` (
  `id_abastecimiento` int(11) NOT NULL,
  `fecha` date NOT NULL,
  `tipo` varchar(80) NOT NULL,
  `litros` int(11) NOT NULL,
  `costo` decimal(10,2) DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `bitacora`
--

CREATE TABLE `bitacora` (
  `id_bitacora` int(11) NOT NULL,
  `fecha` datetime DEFAULT current_timestamp(),
  `usuario` varchar(100) DEFAULT NULL,
  `accion` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `bitacora`
--

INSERT INTO `bitacora` (`id_bitacora`, `fecha`, `usuario`, `accion`) VALUES
(1, '2026-12-04 13:30:39', 'Sistema', 'Base de datos inicializada - CBTis 166'),
(2, '2026-12-09 13:02:55', 'Usuario CBTis 166', 'Registró consumo de 912 L (2026-12-09)'),
(3, '2026-12-09 13:06:37', 'Usuario CBTis 166', 'Reportó fuga FUG-732-0637 en Sanitarios Edificio A'),
(4, '2026-12-09 13:09:34', 'Usuario CBTis 166', 'Fuga undefined cambió a En proceso'),
(5, '2026-12-09 13:35:11', 'angel jesus arteaga', 'Reportó fuga FUG-215-3511 en Sanitarios Edificio A'),
(6, '2026-12-09 13:43:03', 'angel jesus arteaga rosales', 'Reportó fuga FUG-564-4303 en Talleres y Laboratorios'),
(7, '2026-12-09 13:44:58', 'pancho', 'Registró consumo de 2000 L (2026-12-09)'),
(8, '2026-12-09 13:45:34', 'pancho', 'Actualizó Cisterna Sanitarios al 100%'),
(9, '2026-12-09 13:46:34', 'pancho', 'Fuga FUG-3 cambió a Reparada'),
(10, '2026-12-09 13:46:38', 'pancho', 'Fuga FUG-3 cambió a Reparada'),
(11, '2026-12-09 13:46:43', 'pancho', 'Fuga FUG-3 cambió a Reparada'),
(12, '2026-12-09 13:48:41', 'pancho', 'Fuga FUG-3 cambió a Reparada'),
(13, '2026-12-09 13:48:47', 'pancho', 'Fuga FUG-3 cambió a Reparada'),
(14, '2026-12-09 13:48:50', 'pancho', 'Fuga FUG-2 cambió a Reparada'),
(15, '2026-12-09 13:49:10', 'pancho', 'Fuga FUG-3 cambió a Reparada'),
(16, '2026-12-09 13:49:12', 'pancho', 'Fuga FUG-3 cambió a En proceso'),
(17, '2026-12-09 13:49:16', 'pancho', 'Fuga FUG-3 cambió a En proceso'),
(18, '2026-12-09 13:49:19', 'pancho', 'Fuga FUG-2 cambió a En proceso'),
(19, '2026-12-09 13:49:22', 'pancho', 'Fuga FUG-2 cambió a Reparada'),
(20, '2026-12-09 13:50:39', 'pancho', 'Fuga FUG-3 cambió a En proceso'),
(21, '2026-12-09 13:50:53', 'pancho', 'Reportó fuga FUG-274-5053 en Jardines / Riego'),
(22, '2026-12-09 13:50:58', 'pancho', 'Fuga FUG-4 cambió a Reparada'),
(23, '2026-12-09 13:51:24', 'pancho', 'Fuga FUG-4 cambió a En proceso'),
(24, '2026-12-09 13:51:27', 'pancho', 'Fuga FUG-4 cambió a En proceso'),
(25, '2026-12-09 13:54:23', 'Usuario CBTis 166', 'Fuga FUG-4 cambió a Reparada'),
(26, '2026-12-09 13:54:26', 'Usuario CBTis 166', 'Fuga FUG-3 cambió a Reparada'),
(27, '2026-12-09 14:11:28', 'aimeedelgadotomas', 'Reportó fuga FUG-453-1128 en Jardines / Riego'),
(28, '2026-12-09 14:14:30', 'aimeedelgadotomas', 'Registró consumo de 10 L (2026-12-09)'),
(29, '2026-12-09 14:14:45', 'aimeedelgadotomas', 'Registró consumo de 100 L (2026-12-09)'),
(30, '2026-12-09 14:17:02', 'aimeedelgadotomas', 'Registró consumo de 1000 L (2026-12-09)');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cisternas`
--

CREATE TABLE `cisternas` (
  `id_cisterna` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `ubicacion` varchar(120) DEFAULT NULL,
  `capacidad` int(11) NOT NULL,
  `nivel_actual` int(11) NOT NULL DEFAULT 0,
  `estado` varchar(30) DEFAULT 'operativa'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `cisternas`
--

INSERT INTO `cisternas` (`id_cisterna`, `nombre`, `ubicacion`, `capacidad`, `nivel_actual`, `estado`) VALUES
(1, 'Cisterna Principal', 'Edificio A', 40000, 27988, 'operativa'),
(2, 'Cisterna Talleres', 'Zona de Talleres', 25000, 18000, 'operativa'),
(3, 'Cisterna Sanitarios', 'Edificio B', 20000, 19990, 'operativa');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `consumos`
--

CREATE TABLE `consumos` (
  `id_consumo` int(11) NOT NULL,
  `cisterna` varchar(100) NOT NULL,
  `nivel` int(11) NOT NULL,
  `lectura_inicial` decimal(10,2) NOT NULL,
  `lectura_final` decimal(10,2) NOT NULL,
  `litros` decimal(10,2) NOT NULL,
  `fecha` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `consumos`
--

INSERT INTO `consumos` (`id_consumo`, `cisterna`, `nivel`, `lectura_inicial`, `lectura_final`, `litros`, `fecha`) VALUES
(1, '', 0, 1000.00, 88.00, 912.00, '2026-12-09 00:00:00'),
(2, '', 0, 12000.00, 10000.00, 2000.00, '2026-12-09 00:00:00'),
(3, '', 0, 1010.00, 1000.00, 10.00, '2026-12-09 00:00:00'),
(4, '', 0, 1000.00, 900.00, 100.00, '2026-12-09 00:00:00'),
(5, '', 0, 12000.00, 11000.00, 1000.00, '2026-12-09 00:00:00');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `fugas`
--

CREATE TABLE `fugas` (
  `id_fuga` int(11) NOT NULL,
  `ubicacion` varchar(100) NOT NULL,
  `descripcion` text NOT NULL,
  `prioridad` varchar(20) NOT NULL,
  `estado` varchar(20) DEFAULT 'Pendiente',
  `fecha_reporte` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `fugas`
--

INSERT INTO `fugas` (`id_fuga`, `ubicacion`, `descripcion`, `prioridad`, `estado`, `fecha_reporte`) VALUES
(1, 'Sanitarios Edificio A', 'jedygk3uygf32l4iu', 'Media', 'Pendiente', '2026-12-09 13:06:37'),
(2, 'Sanitarios Edificio A', 'se sale toda el agua de los banos', 'Media', 'Pendiente', '2026-12-09 13:35:11'),
(3, 'Talleres y Laboratorios', 'se sale muchisima agua', 'Alta', 'Reparada', '2026-12-09 13:43:03'),
(4, 'Jardines / Riego', 'dlfkweñojweñofuqrehfe', 'Alta', 'Reparada', '2026-12-09 13:50:53'),
(5, 'Jardines / Riego', 'sale bastante agua', 'Alta', 'Pendiente', '2026-12-09 14:11:28');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `lecturas`
--

CREATE TABLE `lecturas` (
  `id_lectura` int(11) NOT NULL,
  `id_cisterna` int(11) NOT NULL,
  `fecha` datetime DEFAULT current_timestamp(),
  `nivel` int(11) NOT NULL,
  `id_usuario` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `lecturas`
--

INSERT INTO `lecturas` (`id_lectura`, `id_cisterna`, `fecha`, `nivel`, `id_usuario`) VALUES
(1, 3, '2026-12-09 13:45:34', 20000, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `mantenimientos`
--

CREATE TABLE `mantenimientos` (
  `id_mantenimiento` int(11) NOT NULL,
  `id_fuga` int(11) NOT NULL,
  `fecha` date NOT NULL,
  `actividad` text NOT NULL,
  `responsable` varchar(100) DEFAULT NULL,
  `observaciones` text DEFAULT NULL,
  `costo` decimal(10,2) DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `metas`
--

CREATE TABLE `metas` (
  `id_meta` int(11) NOT NULL,
  `periodo` varchar(30) NOT NULL,
  `porcentaje_reduccion` decimal(5,2) DEFAULT 0.00,
  `consumo_objetivo` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `metas`
--

INSERT INTO `metas` (`id_meta`, `periodo`, `porcentaje_reduccion`, `consumo_objetivo`) VALUES
(1, 'diario', 15.00, 18000);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id_usuario` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `correo` varchar(120) NOT NULL,
  `contrasena` varchar(255) NOT NULL,
  `rol` enum('admin','mantenimiento','alumno') NOT NULL,
  `estado` enum('activo','inactivo') DEFAULT 'activo'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id_usuario`, `nombre`, `correo`, `contrasena`, `rol`, `estado`) VALUES
(1, 'Administrador CBTis', 'admin@cbtis166.edu.mx', 'admin123', 'admin', 'activo'),
(2, 'Encargado Mantenimiento', 'mant@cbtis166.edu.mx', 'mant123', 'mantenimiento', 'activo'),
(3, 'Alumno Demo', 'alumno@cbtis166.edu.mx', 'cbtis166', 'alumno', 'activo');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `abastecimientos`
--
ALTER TABLE `abastecimientos`
  ADD PRIMARY KEY (`id_abastecimiento`);

--
-- Indices de la tabla `bitacora`
--
ALTER TABLE `bitacora`
  ADD PRIMARY KEY (`id_bitacora`);

--
-- Indices de la tabla `cisternas`
--
ALTER TABLE `cisternas`
  ADD PRIMARY KEY (`id_cisterna`);

--
-- Indices de la tabla `consumos`
--
ALTER TABLE `consumos`
  ADD PRIMARY KEY (`id_consumo`);

--
-- Indices de la tabla `fugas`
--
ALTER TABLE `fugas`
  ADD PRIMARY KEY (`id_fuga`);

--
-- Indices de la tabla `lecturas`
--
ALTER TABLE `lecturas`
  ADD PRIMARY KEY (`id_lectura`),
  ADD KEY `id_cisterna` (`id_cisterna`),
  ADD KEY `id_usuario` (`id_usuario`);

--
-- Indices de la tabla `mantenimientos`
--
ALTER TABLE `mantenimientos`
  ADD PRIMARY KEY (`id_mantenimiento`),
  ADD KEY `id_fuga` (`id_fuga`);

--
-- Indices de la tabla `metas`
--
ALTER TABLE `metas`
  ADD PRIMARY KEY (`id_meta`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id_usuario`),
  ADD UNIQUE KEY `correo` (`correo`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `abastecimientos`
--
ALTER TABLE `abastecimientos`
  MODIFY `id_abastecimiento` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `bitacora`
--
ALTER TABLE `bitacora`
  MODIFY `id_bitacora` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT de la tabla `cisternas`
--
ALTER TABLE `cisternas`
  MODIFY `id_cisterna` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `consumos`
--
ALTER TABLE `consumos`
  MODIFY `id_consumo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `fugas`
--
ALTER TABLE `fugas`
  MODIFY `id_fuga` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `lecturas`
--
ALTER TABLE `lecturas`
  MODIFY `id_lectura` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `mantenimientos`
--
ALTER TABLE `mantenimientos`
  MODIFY `id_mantenimiento` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `metas`
--
ALTER TABLE `metas`
  MODIFY `id_meta` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `lecturas`
--
ALTER TABLE `lecturas`
  ADD CONSTRAINT `lecturas_ibfk_1` FOREIGN KEY (`id_cisterna`) REFERENCES `cisternas` (`id_cisterna`),
  ADD CONSTRAINT `lecturas_ibfk_2` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`);

--
-- Filtros para la tabla `mantenimientos`
--
ALTER TABLE `mantenimientos`
  ADD CONSTRAINT `mantenimientos_ibfk_1` FOREIGN KEY (`id_fuga`) REFERENCES `fugas` (`id_fuga`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
