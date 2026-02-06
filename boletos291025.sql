-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1:3307
-- Tiempo de generación: 01-11-2025 a las 17:40:31
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `boletos291025`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `boletos`
--

CREATE TABLE `boletos` (
  `id` int(11) NOT NULL,
  `evento` varchar(100) NOT NULL,
  `descripcion` varchar(150) NOT NULL,
  `precio` int(11) NOT NULL,
  `imagen` varchar(150) NOT NULL,
  `estado` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `boletos`
--

INSERT INTO `boletos` (`id`, `evento`, `descripcion`, `precio`, `imagen`, `estado`) VALUES
(1, 'UFC 450', 'Evento de peleas de artes marciales mixtas en vivo', 550, 'https://images-cdn.ubuy.co.id/63f28ce3b1803178d1258b32-pyramid-america-official-ufc-229-khabib.jpg', 'activo'),
(2, 'Formula 1', 'Evento final de carreas de autos formula 1.', 350, 'https://i.pinimg.com/564x/04/98/ae/0498ae0efa269050ec9256cfd96b9860.jpg', 'activo'),
(4, 'Ultra Music Festival', 'Evento de musica con djs internacionales.', 1200, 'https://i.pinimg.com/736x/9c/5f/79/9c5f790ff51ceed7aea2de10635d552f.jpg', 'Activo'),
(5, 'Minecraft Movie', 'Pelicula en pantalla gigante, con actores invitados.', 175, 'https://i.ebayimg.com/thumbs/images/g/fA0AAOSwPixn-Yfn/s-l1200.jpg', 'Activo'),
(6, 'Expo Anime', 'Convivencia y exposicion de cosplay invitados youtubers y streamers.', 150, 'https://img.freepik.com/vector-premium/diseno-colorido-cartel-festival-anime_150972-1774.jpg', 'Activo');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `usuario` varchar(50) NOT NULL,
  `correo` varchar(100) NOT NULL,
  `password` varchar(50) NOT NULL,
  `rol` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `usuario`, `correo`, `password`, `rol`) VALUES
(1, 'admin', 'admin@boletos.com', '12345', 'admin'),
(2, 'user', 'user@boletos.com', '12345', 'user'),
(3, 'visitante', 'visitante@boletos.com', '12345', 'visitante');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `boletos`
--
ALTER TABLE `boletos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `boletos`
--
ALTER TABLE `boletos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
