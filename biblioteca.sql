-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 30-11-2021 a las 17:11:58
-- Versión del servidor: 10.4.20-MariaDB
-- Versión de PHP: 8.0.9

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `biblioteca`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `autor`
--

CREATE TABLE `autor` (
  `id_autor` int(11) NOT NULL,
  `nom_autor` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `autor`
--

INSERT INTO `autor` (`id_autor`, `nom_autor`) VALUES
(1, 'Rober W. Jhonson'),
(2, 'Steve Maguire'),
(3, 'Roger G. Schroeder'),
(4, 'Richard Bronson'),
(5, 'Katsuhiko Ogata'),
(6, 'Michae Hammer'),
(7, 'James Champy'),
(8, 'Chihiro Ishizuka'),
(9, 'Hugh Mungus');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `biblioteca`
--

CREATE TABLE `biblioteca` (
  `id_biblioteca` int(11) NOT NULL,
  `nom_biblioteca` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `biblioteca`
--

INSERT INTO `biblioteca` (`id_biblioteca`, `nom_biblioteca`) VALUES
(1, 'INGENIERIA'),
(2, 'INGENIERIA POSGRADO'),
(3, 'DERECHO'),
(4, 'CONTADURIA'),
(5, 'ECONOMIA'),
(6, 'ARQUITECTURA'),
(7, 'LENGUAS'),
(8, 'TURISMO');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `det_prestamo`
--

CREATE TABLE `det_prestamo` (
  `id_det_prestamo` int(11) NOT NULL,
  `id_enc_prestamo` int(11) NOT NULL,
  `id_libro_biblioteca` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `det_prestamo`
--

INSERT INTO `det_prestamo` (`id_det_prestamo`, `id_enc_prestamo`, `id_libro_biblioteca`) VALUES
(1, 1, 3),
(2, 2, 4),
(3, 2, 7),
(4, 2, 9),
(5, 3, 18),
(6, 3, 27),
(7, 4, 1),
(8, 4, 10),
(9, 4, 19),
(10, 5, 3),
(11, 5, 14),
(12, 6, 2),
(13, 6, 9),
(14, 7, 11),
(15, 7, 15),
(16, 7, 21),
(17, 8, 23),
(18, 8, 12),
(19, 9, 48),
(20, 9, 33),
(21, 10, 79),
(22, 10, 16),
(23, 11, 73),
(24, 12, 36),
(25, 12, 45),
(26, 13, 170),
(27, 13, 173);

--
-- Disparadores `det_prestamo`
--
DELIMITER $$
CREATE TRIGGER `trg_no_disponible` AFTER INSERT ON `det_prestamo` FOR EACH ROW UPDATE libro_biblioteca
SET libro_biblioteca.id_estatus = 2
WHERE libro_biblioteca.id_libro_biblioteca = NEW.id_libro_biblioteca
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `devolucion`
--

CREATE TABLE `devolucion` (
  `id_devolucion` int(11) NOT NULL,
  `id_det_prestamo` int(11) NOT NULL,
  `id_empleado` int(11) NOT NULL,
  `fecha_devolucion` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `devolucion`
--

INSERT INTO `devolucion` (`id_devolucion`, `id_det_prestamo`, `id_empleado`, `fecha_devolucion`) VALUES
(1, 2, 1, '2021-10-18'),
(2, 19, 1, '2021-11-21'),
(3, 20, 1, '2021-11-21'),
(4, 7, 1, '2021-11-23'),
(8, 1, 1, '2021-11-29'),
(9, 5, 1, '2021-11-29'),
(10, 24, 1, '2021-11-30'),
(11, 25, 1, '2021-11-30');

--
-- Disparadores `devolucion`
--
DELIMITER $$
CREATE TRIGGER `trg_disponible` AFTER INSERT ON `devolucion` FOR EACH ROW UPDATE libro_biblioteca lb
SET lb.id_estatus = 1
WHERE lb.id_libro_biblioteca = (SELECT dp.id_libro_biblioteca 
FROM det_prestamo dp
WHERE dp.id_det_prestamo = NEW.id_det_prestamo)
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `editorial`
--

CREATE TABLE `editorial` (
  `id_editorial` int(11) NOT NULL,
  `nom_editorial` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `editorial`
--

INSERT INTO `editorial` (`id_editorial`, `nom_editorial`) VALUES
(1, 'McGraw-Hill'),
(2, 'CECSA'),
(3, 'Prentice Hall'),
(4, 'Grupo Editorial Norma'),
(5, 'Trillas'),
(6, 'Vertical Comics'),
(7, 'Viz Media');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `empleado`
--

CREATE TABLE `empleado` (
  `id_empleado` int(11) NOT NULL,
  `nom_empleado` varchar(30) NOT NULL,
  `ape_empleado` varchar(30) NOT NULL,
  `psw_empleado` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `empleado`
--

INSERT INTO `empleado` (`id_empleado`, `nom_empleado`, `ape_empleado`, `psw_empleado`) VALUES
(1, 'Adriana', 'Lopez', 'asdf123'),
(2, 'Juan', 'Perez', 'qwerty123'),
(3, 'Banano', 'Dominico', '123');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `enc_prestamo`
--

CREATE TABLE `enc_prestamo` (
  `id_enc_prestamo` int(11) NOT NULL,
  `id_empleado` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `fecha_prestamo` date NOT NULL,
  `fec_lim_devolucion` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `enc_prestamo`
--

INSERT INTO `enc_prestamo` (`id_enc_prestamo`, `id_empleado`, `id_usuario`, `fecha_prestamo`, `fec_lim_devolucion`) VALUES
(1, 1, 1, '2021-10-15', '2021-10-18'),
(2, 1, 2, '2021-10-15', '2021-10-19'),
(3, 1, 1, '2021-10-20', '2021-10-31'),
(4, 2, 3, '2021-11-14', '2021-12-14'),
(5, 1, 4, '2021-11-14', '2021-12-14'),
(6, 2, 3, '2021-11-14', '2021-12-14'),
(7, 2, 4, '2021-11-13', '2021-12-13'),
(8, 2, 2, '2021-11-13', '2021-12-13'),
(9, 1, 1, '2021-11-21', '2021-12-21'),
(10, 1, 2, '2021-11-21', '2021-12-21'),
(11, 1, 2, '2021-11-21', '2021-11-28'),
(12, 1, 2, '2021-11-29', '2021-12-20'),
(13, 1, 2, '2021-11-29', '2021-12-20');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `estatus`
--

CREATE TABLE `estatus` (
  `id_estatus` int(11) NOT NULL,
  `des_estatus` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `estatus`
--

INSERT INTO `estatus` (`id_estatus`, `des_estatus`) VALUES
(1, 'DISPONIBLE'),
(2, 'PRESTADO'),
(3, 'RESTRINGIDO'),
(4, 'DAÑADO');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `libro`
--

CREATE TABLE `libro` (
  `id_libro` int(11) NOT NULL,
  `isbn` varchar(20) NOT NULL,
  `titulo` varchar(50) NOT NULL,
  `id_editorial` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `libro`
--

INSERT INTO `libro` (`id_libro`, `isbn`, `titulo`, `id_editorial`) VALUES
(1, '1a', 'Calculo Superior', 1),
(2, '2a', 'Administracion Financiera', 2),
(3, '3a', 'Codigo sin errores', 1),
(4, '4a', 'Administracion de Operaciones', 1),
(5, '5a', 'Investigacion de Operaciones', 1),
(6, '6a', 'Ingenieria de Control Moderna', 3),
(7, '7a', 'Reingenieria', 4),
(8, '8a', 'Libro Vaquero', 5),
(9, '9a', 'Ecuaciones Diferenciales', 3),
(10, '10a', 'Derecho Penal', 3),
(11, '11a', 'Gramatica Italiana', 1),
(12, '12a', 'Vocabulario Chino', 5),
(13, '13a', 'Libro Magico', 5),
(14, '14a', 'Derecho Constitucional', 1),
(15, '15a', 'Ingles C1', 1),
(16, '16a', 'Crypto', 7);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `libro_autor`
--

CREATE TABLE `libro_autor` (
  `id_libro_autor` int(11) NOT NULL,
  `id_libro` int(11) NOT NULL,
  `id_autor` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `libro_autor`
--

INSERT INTO `libro_autor` (`id_libro_autor`, `id_libro`, `id_autor`) VALUES
(1, 1, 1),
(2, 2, 2),
(3, 3, 3),
(4, 4, 4),
(5, 4, 3),
(6, 5, 5),
(7, 6, 6),
(8, 6, 7),
(9, 8, 9);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `libro_biblioteca`
--

CREATE TABLE `libro_biblioteca` (
  `id_libro_biblioteca` int(11) NOT NULL,
  `id_libro` int(11) NOT NULL,
  `id_biblioteca` int(11) NOT NULL,
  `id_estatus` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `libro_biblioteca`
--

INSERT INTO `libro_biblioteca` (`id_libro_biblioteca`, `id_libro`, `id_biblioteca`, `id_estatus`) VALUES
(1, 1, 1, 1),
(2, 1, 1, 2),
(3, 1, 1, 1),
(4, 1, 1, 1),
(5, 1, 1, 1),
(6, 2, 3, 1),
(7, 2, 3, 1),
(8, 2, 1, 1),
(9, 2, 1, 2),
(10, 2, 1, 2),
(11, 2, 4, 2),
(12, 2, 5, 2),
(13, 3, 1, 1),
(14, 3, 1, 2),
(15, 3, 4, 2),
(16, 3, 4, 2),
(17, 3, 5, 1),
(18, 4, 1, 1),
(19, 4, 1, 2),
(20, 4, 1, 1),
(21, 4, 4, 2),
(22, 4, 4, 1),
(23, 4, 5, 2),
(24, 4, 5, 1),
(25, 4, 6, 1),
(26, 5, 1, 1),
(27, 5, 1, 1),
(28, 5, 4, 1),
(29, 5, 4, 1),
(30, 5, 4, 1),
(31, 5, 5, 1),
(32, 5, 6, 1),
(33, 5, 6, 1),
(34, 6, 1, 1),
(35, 6, 1, 1),
(36, 6, 1, 1),
(37, 7, 1, 1),
(38, 7, 1, 1),
(39, 7, 4, 1),
(40, 7, 4, 1),
(41, 7, 4, 1),
(42, 9, 1, 1),
(43, 9, 1, 1),
(44, 9, 1, 1),
(45, 9, 1, 1),
(46, 9, 1, 1),
(47, 9, 1, 1),
(48, 1, 6, 1),
(49, 1, 6, 1),
(50, 1, 6, 1),
(51, 1, 6, 1),
(52, 2, 5, 1),
(53, 2, 5, 1),
(54, 2, 5, 1),
(55, 2, 5, 1),
(56, 2, 5, 1),
(57, 4, 4, 1),
(58, 4, 4, 1),
(59, 4, 4, 1),
(60, 4, 4, 1),
(61, 5, 1, 1),
(62, 5, 1, 1),
(63, 5, 1, 1),
(64, 8, 8, 1),
(65, 8, 8, 1),
(66, 8, 7, 1),
(67, 8, 7, 1),
(68, 8, 7, 1),
(69, 8, 3, 1),
(70, 8, 3, 1),
(71, 8, 3, 1),
(72, 9, 2, 1),
(73, 9, 2, 2),
(74, 6, 6, 1),
(75, 6, 6, 1),
(76, 6, 6, 1),
(77, 6, 6, 1),
(78, 6, 6, 1),
(79, 2, 4, 2),
(80, 9, 2, 1),
(81, 9, 2, 1),
(82, 9, 2, 1),
(83, 9, 2, 1),
(84, 1, 2, 1),
(85, 1, 2, 1),
(86, 5, 2, 1),
(87, 5, 2, 1),
(88, 3, 2, 1),
(89, 3, 2, 1),
(90, 2, 5, 1),
(91, 2, 5, 1),
(92, 10, 3, 1),
(93, 10, 3, 1),
(94, 10, 3, 1),
(95, 11, 7, 1),
(96, 11, 7, 1),
(97, 11, 7, 1),
(98, 9, 6, 1),
(99, 9, 6, 1),
(100, 9, 6, 1),
(101, 6, 6, 1),
(102, 6, 6, 1),
(103, 6, 6, 1),
(104, 12, 7, 1),
(105, 12, 7, 1),
(106, 12, 7, 1),
(107, 11, 7, 1),
(108, 11, 7, 1),
(109, 11, 7, 1),
(110, 10, 3, 1),
(111, 10, 3, 1),
(112, 10, 3, 1),
(113, 13, 7, 1),
(114, 13, 7, 1),
(115, 13, 7, 1),
(116, 13, 7, 1),
(117, 13, 7, 1),
(118, 13, 7, 1),
(119, 13, 7, 1),
(120, 3, 2, 1),
(121, 3, 2, 1),
(122, 3, 2, 1),
(123, 3, 2, 1),
(124, 3, 2, 1),
(125, 3, 2, 1),
(126, 3, 2, 1),
(127, 13, 8, 1),
(128, 13, 8, 1),
(129, 13, 8, 1),
(130, 13, 8, 1),
(131, 13, 8, 1),
(132, 13, 8, 1),
(133, 13, 8, 1),
(134, 7, 2, 1),
(135, 7, 2, 1),
(136, 7, 2, 1),
(137, 7, 2, 1),
(138, 7, 2, 1),
(139, 7, 2, 1),
(140, 7, 2, 1),
(141, 4, 4, 1),
(142, 4, 4, 1),
(143, 12, 7, 1),
(144, 12, 7, 1),
(145, 14, 3, 1),
(146, 14, 3, 1),
(147, 14, 3, 1),
(148, 14, 3, 1),
(149, 14, 3, 1),
(150, 14, 3, 1),
(151, 14, 3, 1),
(152, 2, 5, 1),
(153, 2, 5, 1),
(154, 2, 5, 1),
(155, 2, 5, 1),
(156, 2, 5, 1),
(157, 2, 5, 1),
(158, 2, 5, 1),
(159, 1, 6, 1),
(160, 1, 6, 1),
(161, 1, 6, 1),
(162, 1, 6, 1),
(163, 1, 6, 1),
(164, 1, 6, 1),
(165, 1, 6, 1),
(166, 11, 8, 1),
(167, 11, 8, 1),
(168, 11, 8, 1),
(169, 11, 8, 1),
(170, 11, 8, 2),
(171, 11, 8, 1),
(172, 11, 8, 1),
(173, 12, 8, 2),
(174, 12, 8, 1),
(175, 12, 8, 1),
(176, 12, 8, 1),
(177, 12, 8, 1),
(178, 12, 8, 1),
(179, 12, 8, 1),
(180, 1, 1, 1),
(181, 1, 1, 1),
(182, 11, 8, 1),
(183, 11, 8, 1),
(184, 5, 4, 1),
(185, 5, 4, 1),
(186, 5, 4, 1),
(187, 6, 2, 1),
(188, 6, 2, 1),
(189, 6, 2, 1),
(190, 5, 5, 1),
(191, 5, 5, 1),
(192, 5, 5, 1),
(193, 5, 5, 1),
(194, 5, 5, 1),
(195, 5, 5, 1),
(196, 5, 5, 1),
(197, 12, 5, 1),
(198, 12, 5, 1),
(199, 12, 5, 1),
(200, 1, 5, 1),
(201, 1, 5, 1),
(202, 1, 5, 1),
(203, 5, 1, 1),
(204, 5, 1, 1),
(205, 5, 1, 1),
(206, 15, 7, 1),
(207, 15, 7, 1),
(208, 15, 7, 1),
(209, 15, 7, 1),
(210, 15, 7, 1),
(211, 15, 7, 1),
(212, 15, 8, 1),
(213, 15, 8, 1),
(214, 15, 8, 1),
(215, 15, 3, 1),
(216, 15, 3, 1),
(217, 15, 3, 1),
(218, 15, 8, 1),
(219, 15, 8, 1),
(220, 15, 8, 1),
(221, 15, 8, 1),
(222, 15, 8, 1),
(223, 15, 8, 1),
(224, 15, 8, 1),
(225, 15, 6, 1),
(226, 15, 6, 1),
(227, 15, 6, 1),
(228, 15, 6, 1),
(229, 15, 4, 1),
(230, 15, 4, 1),
(231, 15, 1, 1),
(232, 15, 1, 1),
(233, 15, 1, 1),
(234, 15, 1, 1),
(235, 15, 1, 1),
(236, 15, 1, 1),
(237, 15, 1, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `libro_tema`
--

CREATE TABLE `libro_tema` (
  `id_libro_tema` int(11) NOT NULL,
  `id_libro` int(11) NOT NULL,
  `id_tema` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `libro_tema`
--

INSERT INTO `libro_tema` (`id_libro_tema`, `id_libro`, `id_tema`) VALUES
(1, 1, 1),
(2, 1, 2),
(3, 1, 3),
(4, 1, 4),
(5, 2, 5),
(6, 2, 6),
(7, 3, 1),
(8, 3, 7),
(9, 3, 2),
(10, 4, 8),
(11, 4, 9),
(12, 4, 5),
(13, 5, 10),
(14, 5, 11),
(15, 5, 12),
(16, 5, 13),
(17, 6, 7),
(18, 6, 14),
(19, 6, 5),
(20, 8, 9),
(21, 8, 16);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tema`
--

CREATE TABLE `tema` (
  `id_tema` int(11) NOT NULL,
  `nom_tema` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `tema`
--

INSERT INTO `tema` (`id_tema`, `nom_tema`) VALUES
(1, 'Administración'),
(2, 'Planeación'),
(3, 'Finanzas'),
(4, 'Organización'),
(5, 'Sistemas'),
(6, 'Programación'),
(7, 'Procesos'),
(8, 'Programación Lineal'),
(9, 'Teoría de Juegos'),
(10, 'Sistemas de Control'),
(11, 'Transformadas'),
(12, 'Matrices'),
(13, 'Optimización'),
(14, 'Reingeniería'),
(15, 'Supernatural'),
(16, 'Quimica');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuario`
--

CREATE TABLE `usuario` (
  `id_usuario` int(11) NOT NULL,
  `nom_usuario` varchar(30) NOT NULL,
  `ape_usuario` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `usuario`
--

INSERT INTO `usuario` (`id_usuario`, `nom_usuario`, `ape_usuario`) VALUES
(1, 'Roberto', 'Garcia'),
(2, 'Elizabeth', 'Lara'),
(3, 'Daniel', 'Sotelo'),
(4, 'Rick', 'Roll');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `autor`
--
ALTER TABLE `autor`
  ADD PRIMARY KEY (`id_autor`);

--
-- Indices de la tabla `biblioteca`
--
ALTER TABLE `biblioteca`
  ADD PRIMARY KEY (`id_biblioteca`);

--
-- Indices de la tabla `det_prestamo`
--
ALTER TABLE `det_prestamo`
  ADD PRIMARY KEY (`id_det_prestamo`),
  ADD KEY `id_enc_prestamo` (`id_enc_prestamo`),
  ADD KEY `id_libro_biblioteca` (`id_libro_biblioteca`);

--
-- Indices de la tabla `devolucion`
--
ALTER TABLE `devolucion`
  ADD PRIMARY KEY (`id_devolucion`),
  ADD KEY `id_det_prestamo` (`id_det_prestamo`),
  ADD KEY `id_empleado` (`id_empleado`);

--
-- Indices de la tabla `editorial`
--
ALTER TABLE `editorial`
  ADD PRIMARY KEY (`id_editorial`);

--
-- Indices de la tabla `empleado`
--
ALTER TABLE `empleado`
  ADD PRIMARY KEY (`id_empleado`);

--
-- Indices de la tabla `enc_prestamo`
--
ALTER TABLE `enc_prestamo`
  ADD PRIMARY KEY (`id_enc_prestamo`),
  ADD KEY `id_usuario` (`id_usuario`),
  ADD KEY `id_empleado` (`id_empleado`);

--
-- Indices de la tabla `estatus`
--
ALTER TABLE `estatus`
  ADD PRIMARY KEY (`id_estatus`);

--
-- Indices de la tabla `libro`
--
ALTER TABLE `libro`
  ADD PRIMARY KEY (`id_libro`),
  ADD KEY `id:editorial` (`id_editorial`);

--
-- Indices de la tabla `libro_autor`
--
ALTER TABLE `libro_autor`
  ADD PRIMARY KEY (`id_libro_autor`),
  ADD KEY `id_libro` (`id_libro`),
  ADD KEY `id_autor` (`id_autor`);

--
-- Indices de la tabla `libro_biblioteca`
--
ALTER TABLE `libro_biblioteca`
  ADD PRIMARY KEY (`id_libro_biblioteca`),
  ADD KEY `id_libro` (`id_libro`),
  ADD KEY `id_biblioteca` (`id_biblioteca`),
  ADD KEY `id_estatus` (`id_estatus`);

--
-- Indices de la tabla `libro_tema`
--
ALTER TABLE `libro_tema`
  ADD PRIMARY KEY (`id_libro_tema`),
  ADD KEY `id_libro` (`id_libro`),
  ADD KEY `id_tema` (`id_tema`);

--
-- Indices de la tabla `tema`
--
ALTER TABLE `tema`
  ADD PRIMARY KEY (`id_tema`);

--
-- Indices de la tabla `usuario`
--
ALTER TABLE `usuario`
  ADD PRIMARY KEY (`id_usuario`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `autor`
--
ALTER TABLE `autor`
  MODIFY `id_autor` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de la tabla `biblioteca`
--
ALTER TABLE `biblioteca`
  MODIFY `id_biblioteca` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `det_prestamo`
--
ALTER TABLE `det_prestamo`
  MODIFY `id_det_prestamo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT de la tabla `devolucion`
--
ALTER TABLE `devolucion`
  MODIFY `id_devolucion` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de la tabla `editorial`
--
ALTER TABLE `editorial`
  MODIFY `id_editorial` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `empleado`
--
ALTER TABLE `empleado`
  MODIFY `id_empleado` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `enc_prestamo`
--
ALTER TABLE `enc_prestamo`
  MODIFY `id_enc_prestamo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT de la tabla `estatus`
--
ALTER TABLE `estatus`
  MODIFY `id_estatus` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `libro`
--
ALTER TABLE `libro`
  MODIFY `id_libro` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT de la tabla `libro_autor`
--
ALTER TABLE `libro_autor`
  MODIFY `id_libro_autor` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de la tabla `libro_biblioteca`
--
ALTER TABLE `libro_biblioteca`
  MODIFY `id_libro_biblioteca` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=238;

--
-- AUTO_INCREMENT de la tabla `libro_tema`
--
ALTER TABLE `libro_tema`
  MODIFY `id_libro_tema` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT de la tabla `tema`
--
ALTER TABLE `tema`
  MODIFY `id_tema` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT de la tabla `usuario`
--
ALTER TABLE `usuario`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `det_prestamo`
--
ALTER TABLE `det_prestamo`
  ADD CONSTRAINT `det_prestamo_ibfk_1` FOREIGN KEY (`id_enc_prestamo`) REFERENCES `enc_prestamo` (`id_enc_prestamo`),
  ADD CONSTRAINT `det_prestamo_ibfk_2` FOREIGN KEY (`id_libro_biblioteca`) REFERENCES `libro_biblioteca` (`id_libro_biblioteca`);

--
-- Filtros para la tabla `devolucion`
--
ALTER TABLE `devolucion`
  ADD CONSTRAINT `devolucion_ibfk_1` FOREIGN KEY (`id_det_prestamo`) REFERENCES `det_prestamo` (`id_det_prestamo`),
  ADD CONSTRAINT `devolucion_ibfk_2` FOREIGN KEY (`id_empleado`) REFERENCES `empleado` (`id_empleado`);

--
-- Filtros para la tabla `enc_prestamo`
--
ALTER TABLE `enc_prestamo`
  ADD CONSTRAINT `enc_prestamo_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuario` (`id_usuario`),
  ADD CONSTRAINT `enc_prestamo_ibfk_2` FOREIGN KEY (`id_empleado`) REFERENCES `empleado` (`id_empleado`);

--
-- Filtros para la tabla `libro`
--
ALTER TABLE `libro`
  ADD CONSTRAINT `libro_ibfk_1` FOREIGN KEY (`id_editorial`) REFERENCES `editorial` (`id_editorial`);

--
-- Filtros para la tabla `libro_autor`
--
ALTER TABLE `libro_autor`
  ADD CONSTRAINT `libro_autor_ibfk_1` FOREIGN KEY (`id_libro`) REFERENCES `libro` (`id_libro`),
  ADD CONSTRAINT `libro_autor_ibfk_2` FOREIGN KEY (`id_autor`) REFERENCES `autor` (`id_autor`);

--
-- Filtros para la tabla `libro_biblioteca`
--
ALTER TABLE `libro_biblioteca`
  ADD CONSTRAINT `libro_biblioteca_ibfk_1` FOREIGN KEY (`id_libro`) REFERENCES `libro` (`id_libro`),
  ADD CONSTRAINT `libro_biblioteca_ibfk_2` FOREIGN KEY (`id_biblioteca`) REFERENCES `biblioteca` (`id_biblioteca`),
  ADD CONSTRAINT `libro_biblioteca_ibfk_3` FOREIGN KEY (`id_estatus`) REFERENCES `estatus` (`id_estatus`);

--
-- Filtros para la tabla `libro_tema`
--
ALTER TABLE `libro_tema`
  ADD CONSTRAINT `libro_tema_ibfk_1` FOREIGN KEY (`id_libro`) REFERENCES `libro` (`id_libro`),
  ADD CONSTRAINT `libro_tema_ibfk_2` FOREIGN KEY (`id_tema`) REFERENCES `tema` (`id_tema`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
