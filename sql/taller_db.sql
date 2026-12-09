-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: localhost
-- Tiempo de generación: 09-12-2026 a las 05:57:50
-- Versión del servidor: 10.4.28-MariaDB
-- Versión de PHP: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `taller_db`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `clientes`
--

CREATE TABLE `clientes` (
  `id_cliente` int(11) NOT NULL,
  `nombre` varchar(60) NOT NULL,
  `contacto` varchar(100) NOT NULL,
  `metodo_pago` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `clientes`
--

INSERT INTO `clientes` (`id_cliente`, `nombre`, `contacto`, `metodo_pago`) VALUES
(1, 'Carlos Ramírez', '477 123 4567', 'Efectivo'),
(2, 'Ana Torres', 'ana.torres@correo.com', 'Tarjeta'),
(3, 'Luis Hernández', '462 555 0198', 'Transferencia'),
(4, 'María Gómez', '477 987 6543', 'Efectivo'),
(5, 'José Martínez', 'jose.martinez@correo.com', 'Tarjeta'),
(6, 'Laura Díaz', '462 555 0121', 'Efectivo');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `mecanicos`
--

CREATE TABLE `mecanicos` (
  `id_mecanico` int(11) NOT NULL,
  `nombre` varchar(60) NOT NULL,
  `contacto` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `proveedores`
--

CREATE TABLE `proveedores` (
  `id_proveedor` int(11) NOT NULL,
  `nombre` varchar(60) NOT NULL,
  `contacto` varchar(100) NOT NULL,
  `costo_envio_comision` decimal(10,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `proveedor_refaccion`
--

CREATE TABLE `proveedor_refaccion` (
  `id_proveedor` int(11) NOT NULL,
  `id_refaccion` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `refacciones`
--

CREATE TABLE `refacciones` (
  `id_refaccion` int(11) NOT NULL,
  `nombre` varchar(60) NOT NULL,
  `costo` decimal(10,2) NOT NULL DEFAULT 0.00,
  `estado_envio` enum('pendiente','en camino','recibido') NOT NULL DEFAULT 'pendiente'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `servicios`
--

CREATE TABLE `servicios` (
  `id_servicio` int(11) NOT NULL,
  `id_vehiculo` int(11) NOT NULL,
  `tipo_servicio` varchar(60) NOT NULL,
  `estado` enum('pendiente','cancelado','listo') NOT NULL DEFAULT 'pendiente',
  `costo_total` decimal(10,2) NOT NULL DEFAULT 0.00,
  `fecha` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `servicios`
--

INSERT INTO `servicios` (`id_servicio`, `id_vehiculo`, `tipo_servicio`, `estado`, `costo_total`, `fecha`) VALUES
(1, 4, 'Revisión eléctrica', 'cancelado', 0.00, '2026-11-24'),
(2, 6, 'Cambio de batería', 'listo', 1450.00, '2026-11-27'),
(3, 5, 'Alineación y balanceo', 'listo', 780.00, '2026-11-30'),
(4, 3, 'Cambio de aceite', 'listo', 3200.00, '2026-12-01'),
(5, 1, 'Cambio de frenos', 'pendiente', 1850.00, '2026-12-02'),
(6, 2, 'Afinación mayor', 'pendiente', 0.00, '2026-12-03'),
(7, 7, 'Cambio de aceite', 'cancelado', 0.00, '2026-12-04'),
(8, 2, 'Revisión eléctrica', 'listo', 600.00, '2026-12-05');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `servicio_mecanico`
--

CREATE TABLE `servicio_mecanico` (
  `id_servicio` int(11) NOT NULL,
  `id_mecanico` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `servicio_refaccion`
--

CREATE TABLE `servicio_refaccion` (
  `id_servicio` int(11) NOT NULL,
  `id_refaccion` int(11) NOT NULL,
  `cantidad` int(11) NOT NULL DEFAULT 1,
  `costo_aplicado` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id_usuario` int(11) NOT NULL,
  `nombre` varchar(60) NOT NULL,
  `usuario` varchar(25) NOT NULL,
  `password` varchar(255) NOT NULL,
  `tipo_usuario` enum('administrador','consulta') NOT NULL,
  `estado` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id_usuario`, `nombre`, `usuario`, `password`, `tipo_usuario`, `estado`) VALUES
(1, 'Ana Pérez', 'admin', '$2y$10$571Z5B4CDXxvxY3riyhAKennMMxKDz6QzNNye7QRtDtpv8f4fZ08u', 'administrador', 1),
(2, 'Luis Gómez', 'lgomez', '$2y$10$3Q///3vtQppexnujNZjeGO5VgXRdocBFtnbBq.GHzjke2dag9f1mS', 'consulta', 1),
(3, 'Marta Ruiz', 'mruiz', '$2y$10$3Q///3vtQppexnujNZjeGO5VgXRdocBFtnbBq.GHzjke2dag9f1mS', 'consulta', 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `vehiculos`
--

CREATE TABLE `vehiculos` (
  `id_vehiculo` int(11) NOT NULL,
  `modelo` varchar(50) NOT NULL,
  `anio_modelo` smallint(6) NOT NULL,
  `matricula` varchar(15) NOT NULL,
  `id_cliente` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `vehiculos`
--

INSERT INTO `vehiculos` (`id_vehiculo`, `modelo`, `anio_modelo`, `matricula`, `id_cliente`) VALUES
(1, 'Nissan Versa', 2018, 'ABC-123-D', 1),
(2, 'Chevrolet Aveo', 2015, 'GTO-456-A', 2),
(3, 'Ford Ranger', 2020, 'XYZ-789-B', 3),
(4, 'Volkswagen Jetta', 2017, 'JKL-321-C', 4),
(5, 'Toyota Hilux', 2019, 'MNP-654-E', 5),
(6, 'Honda Civic', 2016, 'RST-987-F', 6),
(7, 'Nissan March', 2014, 'DEF-852-G', 1);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `clientes`
--
ALTER TABLE `clientes`
  ADD PRIMARY KEY (`id_cliente`);

--
-- Indices de la tabla `mecanicos`
--
ALTER TABLE `mecanicos`
  ADD PRIMARY KEY (`id_mecanico`);

--
-- Indices de la tabla `proveedores`
--
ALTER TABLE `proveedores`
  ADD PRIMARY KEY (`id_proveedor`);

--
-- Indices de la tabla `proveedor_refaccion`
--
ALTER TABLE `proveedor_refaccion`
  ADD PRIMARY KEY (`id_proveedor`,`id_refaccion`),
  ADD KEY `fk_pr_refaccion` (`id_refaccion`);

--
-- Indices de la tabla `refacciones`
--
ALTER TABLE `refacciones`
  ADD PRIMARY KEY (`id_refaccion`);

--
-- Indices de la tabla `servicios`
--
ALTER TABLE `servicios`
  ADD PRIMARY KEY (`id_servicio`),
  ADD KEY `fk_servicios_vehiculo` (`id_vehiculo`);

--
-- Indices de la tabla `servicio_mecanico`
--
ALTER TABLE `servicio_mecanico`
  ADD PRIMARY KEY (`id_servicio`,`id_mecanico`),
  ADD KEY `fk_sm_mecanico` (`id_mecanico`);

--
-- Indices de la tabla `servicio_refaccion`
--
ALTER TABLE `servicio_refaccion`
  ADD PRIMARY KEY (`id_servicio`,`id_refaccion`),
  ADD KEY `fk_sr_refaccion` (`id_refaccion`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id_usuario`),
  ADD UNIQUE KEY `usuario` (`usuario`);

--
-- Indices de la tabla `vehiculos`
--
ALTER TABLE `vehiculos`
  ADD PRIMARY KEY (`id_vehiculo`),
  ADD UNIQUE KEY `matricula` (`matricula`),
  ADD KEY `fk_vehiculos_cliente` (`id_cliente`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `clientes`
--
ALTER TABLE `clientes`
  MODIFY `id_cliente` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `mecanicos`
--
ALTER TABLE `mecanicos`
  MODIFY `id_mecanico` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `proveedores`
--
ALTER TABLE `proveedores`
  MODIFY `id_proveedor` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `refacciones`
--
ALTER TABLE `refacciones`
  MODIFY `id_refaccion` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `servicios`
--
ALTER TABLE `servicios`
  MODIFY `id_servicio` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `vehiculos`
--
ALTER TABLE `vehiculos`
  MODIFY `id_vehiculo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `proveedor_refaccion`
--
ALTER TABLE `proveedor_refaccion`
  ADD CONSTRAINT `fk_pr_proveedor` FOREIGN KEY (`id_proveedor`) REFERENCES `proveedores` (`id_proveedor`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_pr_refaccion` FOREIGN KEY (`id_refaccion`) REFERENCES `refacciones` (`id_refaccion`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `servicios`
--
ALTER TABLE `servicios`
  ADD CONSTRAINT `fk_servicios_vehiculo` FOREIGN KEY (`id_vehiculo`) REFERENCES `vehiculos` (`id_vehiculo`) ON UPDATE CASCADE;

--
-- Filtros para la tabla `servicio_mecanico`
--
ALTER TABLE `servicio_mecanico`
  ADD CONSTRAINT `fk_sm_mecanico` FOREIGN KEY (`id_mecanico`) REFERENCES `mecanicos` (`id_mecanico`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_sm_servicio` FOREIGN KEY (`id_servicio`) REFERENCES `servicios` (`id_servicio`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `servicio_refaccion`
--
ALTER TABLE `servicio_refaccion`
  ADD CONSTRAINT `fk_sr_refaccion` FOREIGN KEY (`id_refaccion`) REFERENCES `refacciones` (`id_refaccion`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_sr_servicio` FOREIGN KEY (`id_servicio`) REFERENCES `servicios` (`id_servicio`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `vehiculos`
--
ALTER TABLE `vehiculos`
  ADD CONSTRAINT `fk_vehiculos_cliente` FOREIGN KEY (`id_cliente`) REFERENCES `clientes` (`id_cliente`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
