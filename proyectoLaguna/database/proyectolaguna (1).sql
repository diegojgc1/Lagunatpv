-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1:3306
-- Tiempo de generación: 30-01-2026 a las 13:19:15
-- Versión del servidor: 8.0.31
-- Versión de PHP: 8.0.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `proyectolaguna`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categorias`
--

DROP TABLE IF EXISTS `categorias`;
CREATE TABLE IF NOT EXISTS `categorias` (
  `idcategoria` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`idcategoria`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `categorias`
--

INSERT INTO `categorias` (`idcategoria`, `nombre`) VALUES
(1, 'Bebidas'),
(2, 'Entrantes'),
(3, 'Primeros'),
(4, 'Segundos'),
(5, 'Postres');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `lineas_ticket`
--

DROP TABLE IF EXISTS `lineas_ticket`;
CREATE TABLE IF NOT EXISTS `lineas_ticket` (
  `idlinea` int NOT NULL AUTO_INCREMENT,
  `idticket` int NOT NULL,
  `idproducto` int NOT NULL,
  `cantidad` int NOT NULL DEFAULT '1',
  `precio` decimal(10,2) NOT NULL,
  PRIMARY KEY (`idlinea`),
  KEY `fk_linea_ticket` (`idticket`),
  KEY `fk_linea_producto` (`idproducto`)
) ENGINE=MyISAM AUTO_INCREMENT=79 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `lineas_ticket`
--

INSERT INTO `lineas_ticket` (`idlinea`, `idticket`, `idproducto`, `cantidad`, `precio`) VALUES
(1, 1, 2, 3, '2.20'),
(2, 1, 18, 1, '14.50'),
(3, 1, 22, 1, '3.50'),
(4, 1, 6, 1, '3.00'),
(5, 1, 11, 1, '6.50'),
(6, 1, 20, 1, '3.50'),
(13, 1, 8, 1, '1.60'),
(8, 6, 8, 5, '1.60'),
(9, 6, 1, 2, '1.50'),
(10, 6, 22, 1, '3.00'),
(11, 6, 2, 2, '2.20'),
(12, 6, 3, 2, '2.20'),
(14, 6, 4, 1, '2.20'),
(15, 9, 1, 1, '1.50'),
(16, 9, 2, 1, '2.20'),
(17, 9, 4, 2, '2.20'),
(18, 9, 5, 1, '2.50'),
(19, 9, 8, 1, '1.60'),
(20, 5, 1, 1, '1.50'),
(21, 10, 1, 1, '1.50'),
(22, 10, 2, 1, '2.20'),
(23, 10, 3, 1, '2.20'),
(24, 10, 6, 1, '3.00'),
(25, 8, 2, 4, '2.20'),
(26, 3, 1, 1, '1.50'),
(27, 3, 4, 1, '2.20'),
(28, 3, 7, 2, '1.40'),
(29, 1, 4, 4, '2.20'),
(30, 11, 4, 1, '2.20'),
(31, 11, 7, 1, '1.40'),
(32, 11, 5, 1, '2.50'),
(33, 11, 8, 1, '1.60'),
(34, 4, 1, 3, '1.50'),
(35, 4, 21, 1, '4.00'),
(36, 4, 4, 1, '2.20'),
(37, 4, 10, 2, '1.20'),
(38, 2, 1, 5, '1.50'),
(39, 2, 14, 1, '6.00'),
(40, 2, 7, 1, '1.40'),
(41, 12, 1, 1, '1.50'),
(42, 12, 10, 2, '1.20'),
(43, 12, 19, 2, '18.00'),
(44, 12, 4, 2, '2.20'),
(57, 13, 17, 1, '15.00'),
(46, 7, 10, 1, '1.20'),
(47, 7, 28, 1, '3.00'),
(48, 7, 18, 1, '10.50'),
(49, 7, 8, 1, '1.60'),
(50, 7, 2, 1, '2.20'),
(51, 7, 9, 1, '2.00'),
(52, 7, 15, 1, '8.50'),
(58, 13, 18, 1, '10.50'),
(56, 13, 16, 1, '14.50'),
(55, 7, 16, 1, '14.50'),
(59, 13, 1, 1, '1.50'),
(71, 15, 10, 2, '1.20'),
(61, 14, 4, 1, '2.20'),
(62, 14, 7, 2, '1.40'),
(63, 15, 1, 1, '1.50'),
(64, 15, 3, 1, '2.20'),
(70, 15, 8, 1, '1.60'),
(66, 14, 3, 1, '2.20'),
(69, 14, 6, 1, '3.00'),
(68, 14, 2, 1, '2.20'),
(72, 15, 19, 1, '18.00'),
(73, 16, 1, 1, '1.60'),
(74, 16, 9, 1, '2.00'),
(75, 16, 14, 1, '6.00'),
(76, 16, 17, 1, '15.00'),
(77, 16, 27, 1, '3.00'),
(78, 16, 34, 1, '20.00');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `mesas`
--

DROP TABLE IF EXISTS `mesas`;
CREATE TABLE IF NOT EXISTS `mesas` (
  `idmesa` int NOT NULL AUTO_INCREMENT,
  `numero` int NOT NULL,
  `estado` enum('libre','ocupada') COLLATE utf8mb4_unicode_ci DEFAULT 'libre',
  PRIMARY KEY (`idmesa`),
  UNIQUE KEY `numero` (`numero`)
) ENGINE=MyISAM AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `mesas`
--

INSERT INTO `mesas` (`idmesa`, `numero`, `estado`) VALUES
(1, 1, 'ocupada'),
(2, 2, 'ocupada'),
(3, 3, 'libre'),
(4, 4, 'libre'),
(5, 5, 'libre'),
(6, 6, 'libre'),
(7, 7, 'libre'),
(8, 8, 'libre');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

DROP TABLE IF EXISTS `productos`;
CREATE TABLE IF NOT EXISTS `productos` (
  `idproducto` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `precio` decimal(10,2) NOT NULL,
  `idcategoria` int NOT NULL,
  `activo` tinyint(1) DEFAULT '1',
  PRIMARY KEY (`idproducto`),
  KEY `fk_producto_categoria` (`idcategoria`)
) ENGINE=MyISAM AUTO_INCREMENT=35 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`idproducto`, `nombre`, `precio`, `idcategoria`, `activo`) VALUES
(1, 'Agua 50cl', '1.60', 1, 1),
(2, 'Coca-Cola', '2.20', 1, 1),
(3, 'Coca-Cola Zero', '2.20', 1, 1),
(4, 'Fanta Naranja', '2.20', 1, 1),
(5, 'Cerveza', '2.50', 1, 1),
(6, 'Vino tinto', '3.00', 1, 1),
(7, 'Café solo', '1.40', 1, 1),
(8, 'Café con leche', '1.60', 1, 1),
(9, 'Aceitunas', '2.00', 2, 1),
(10, 'Pan', '1.20', 2, 1),
(11, 'Croquetas caseras', '6.50', 2, 1),
(12, 'Patatas bravas', '5.50', 2, 1),
(13, 'Ensalada mixta', '7.50', 3, 1),
(14, 'Sopa del día', '6.00', 3, 1),
(15, 'Pasta boloñesa', '8.50', 3, 1),
(16, 'Presa ibérica', '14.50', 4, 1),
(17, 'Lubina a la plancha', '15.00', 4, 1),
(18, 'Hamburguesa completa', '10.50', 4, 1),
(19, 'Entrecot de ternera', '18.00', 4, 1),
(20, 'Flan casero', '3.50', 5, 1),
(21, 'Tarta de queso', '4.00', 5, 1),
(22, 'Helado', '3.00', 5, 1),
(23, 'Helado chocolate', '3.00', 5, 1),
(24, 'Helado vainilla', '3.00', 5, 1),
(25, 'Helado fresa', '3.00', 5, 1),
(26, 'cheescake', '3.00', 5, 1),
(27, 'brownie', '3.00', 5, 1),
(28, 'tarta tres leches', '3.00', 5, 1),
(34, 'pabellon criollo', '20.00', 4, 1),
(31, 'arepa de carne mechada', '7.00', 2, 1),
(33, 'empanada', '5.00', 2, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `roles`
--

DROP TABLE IF EXISTS `roles`;
CREATE TABLE IF NOT EXISTS `roles` (
  `idperfil` int NOT NULL AUTO_INCREMENT,
  `descperfil` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`idperfil`)
) ENGINE=MyISAM AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `roles`
--

INSERT INTO `roles` (`idperfil`, `descperfil`) VALUES
(1, 'Encargado general'),
(2, 'Encargado'),
(3, 'Camarero');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tickets`
--

DROP TABLE IF EXISTS `tickets`;
CREATE TABLE IF NOT EXISTS `tickets` (
  `idticket` int NOT NULL AUTO_INCREMENT,
  `idmesa` int NOT NULL,
  `usuario` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `estado` enum('abierto','cerrado') COLLATE utf8mb4_unicode_ci DEFAULT 'abierto',
  `creado_en` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`idticket`),
  KEY `idmesa` (`idmesa`),
  KEY `usuario` (`usuario`)
) ENGINE=MyISAM AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `tickets`
--

INSERT INTO `tickets` (`idticket`, `idmesa`, `usuario`, `estado`, `creado_en`) VALUES
(1, 2, 'julen.garcia.edu@gmail.com', 'cerrado', '2026-01-09 11:29:40'),
(2, 5, 'julen.garcia.edu@gmail.com', 'cerrado', '2026-01-09 11:29:47'),
(3, 7, 'julen.garcia.edu@gmail.com', 'cerrado', '2026-01-09 11:29:52'),
(4, 1, 'julen.garcia.edu@gmail.com', 'cerrado', '2026-01-19 09:26:33'),
(5, 6, 'julen', 'cerrado', '2026-01-20 12:34:59'),
(6, 3, 'julen', 'cerrado', '2026-01-20 12:41:37'),
(7, 1, 'admin', 'cerrado', '2026-01-22 08:46:43'),
(8, 4, 'julen', 'cerrado', '2026-01-26 12:04:07'),
(9, 3, 'julen', 'cerrado', '2026-01-27 12:47:45'),
(10, 3, 'julen', 'cerrado', '2026-01-27 12:56:34'),
(11, 6, 'julen', 'cerrado', '2026-01-27 13:08:59'),
(12, 2, 'julen', 'cerrado', '2026-01-27 13:10:46'),
(13, 2, 'julen', 'abierto', '2026-01-30 09:56:49'),
(14, 3, 'julen', 'cerrado', '2026-01-30 09:57:01'),
(15, 1, 'julen', 'abierto', '2026-01-30 09:57:04'),
(16, 3, 'ana', 'cerrado', '2026-01-30 12:49:11');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ticket_detalle`
--

DROP TABLE IF EXISTS `ticket_detalle`;
CREATE TABLE IF NOT EXISTS `ticket_detalle` (
  `iddetalle` int NOT NULL AUTO_INCREMENT,
  `idticket` int NOT NULL,
  `producto` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `precio` decimal(10,2) DEFAULT NULL,
  `cantidad` int DEFAULT '1',
  PRIMARY KEY (`iddetalle`),
  KEY `idticket` (`idticket`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

DROP TABLE IF EXISTS `usuarios`;
CREATE TABLE IF NOT EXISTS `usuarios` (
  `nombcusuapp` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `passusuapp` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `idperfil` int NOT NULL,
  PRIMARY KEY (`nombcusuapp`),
  KEY `fk_usuario_rol` (`idperfil`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`nombcusuapp`, `passusuapp`, `idperfil`) VALUES
('julen', '$argon2id$v=19$m=65536,t=4,p=1$czdNM3RwNjZLeS5BOFNpSw$QHe7ngAINP7icVtsD3+k04wKp4i2hE61rl2/8zHBm3U', 1),
('pedro', '$argon2id$v=19$m=65536,t=4,p=1$VkJEUkpibXFFNXpiaDJBUw$VG9/jxTRgLJPMSuN2NJnb/FPfrBi2q9A8j9W3gsLLOQ', 1),
('diego', '$argon2id$v=19$m=65536,t=4,p=1$Vi9McS5JV2pIUXBaQmFBUg$3UkoN4LPKak5L8O007GqH7ScHhZUp/PD+6P0gJ6l4Ak', 2),
('ana', '$argon2id$v=19$m=65536,t=4,p=1$Vi9McS5JV2pIUXBaQmFBUg$3UkoN4LPKak5L8O007GqH7ScHhZUp/PD+6P0gJ6l4Ak', 1);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
