-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 11-09-2024 a las 03:07:06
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
-- Base de datos: `tjp`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categoria`
--

CREATE TABLE `categoria` (
  `id_categoria` int(4) NOT NULL,
  `nom_categoria` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `categoria`
--

INSERT INTO `categoria` (`id_categoria`, `nom_categoria`) VALUES
(1, 'Celulares'),
(2, 'Tablets'),
(3, 'Smartwatchs'),
(4, 'Audio');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `compras`
--

CREATE TABLE `compras` (
  `id` int(11) NOT NULL,
  `id_compra` int(11) NOT NULL,
  `id_prod` int(11) NOT NULL,
  `nom_prod` varchar(120) NOT NULL,
  `precio_prod` varchar(20) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `descuento` float NOT NULL,
  `sub_total` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `compras`
--

INSERT INTO `compras` (`id`, `id_compra`, `id_prod`, `nom_prod`, `precio_prod`, `cantidad`, `descuento`, `sub_total`) VALUES
(1, 1, 1, 'JBL Wave 200 TWS', '250.000', 1, 0, '250.000'),
(4, 4, 2, 'Samsung Galaxy Z Flip 4 128GB', '4.999.900', 1, 0, '4.999.900'),
(5, 5, 1, 'JBL Wave 200 TWS', '250000', 4, 0, '1000000'),
(7, 7, 3, 'Samsung Galaxy Z Flip 4 256GB', '5300000', 22, 0, '116600000');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `configuracion`
--

CREATE TABLE `configuracion` (
  `id_configuracion` int(4) NOT NULL,
  `nit` varchar(20) NOT NULL,
  `nombre_emp` varchar(40) NOT NULL,
  `telefono` varchar(15) NOT NULL,
  `direccion` varchar(90) NOT NULL,
  `local` int(11) NOT NULL,
  `correo` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `configuracion`
--

INSERT INTO `configuracion` (`id_configuracion`, `nit`, `nombre_emp`, `telefono`, `direccion`, `local`, `correo`) VALUES
(1, '717747401', 'TECNOLOGIA JP', '3148502668', 'calle 46 No.51A-26', 437, 'tecnologiajp26@gmail.com');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalles`
--

CREATE TABLE `detalles` (
  `id` int(11) NOT NULL,
  `id_prod` int(11) NOT NULL,
  `nom_prod` varchar(120) NOT NULL,
  `precio_prod` varchar(20) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `descuento` double NOT NULL,
  `sub_total` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalle_carrito`
--

CREATE TABLE `detalle_carrito` (
  `id_compra` int(11) NOT NULL,
  `fecha_compra` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `total` double NOT NULL,
  `id_metodo_pago` int(11) NOT NULL,
  `id_envio` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `detalle_carrito`
--

INSERT INTO `detalle_carrito` (`id_compra`, `fecha_compra`, `total`, `id_metodo_pago`, `id_envio`) VALUES
(5, '2024-09-10 21:53:13', 1000000, 1, 3),
(7, '2024-09-10 22:03:27', 116600000, 1, 5);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `entradas`
--

CREATE TABLE `entradas` (
  `id` int(11) NOT NULL,
  `nom_prov` varchar(100) NOT NULL,
  `nom_prod` varchar(200) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `precio_compra` varchar(20) NOT NULL,
  `Fecha` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `entradas`
--

INSERT INTO `entradas` (`id`, `nom_prov`, `nom_prod`, `cantidad`, `precio_compra`, `Fecha`) VALUES
(1, 'Celuplanet', 'Samsung Galaxy Z Flip 4 128GB', 32, '4.800.000', '2024-09-07 02:24:02'),
(2, 'Celuplanet', 'Samsung Galaxy Z Flip 4 256GB', 10, '5.200.000', '2024-09-07 02:35:33'),
(3, 'Francisco Gutierrez', 'Alcatel 1T 7', 5, '290.000', '2024-09-07 04:27:26'),
(4, 'Francisco Gutierrez', 'Alcatel 1T 7', 5, '290.000', '2024-09-07 04:36:54'),
(5, 'Stiven Colmenares', 'Huawei Watch GT 3 Pro', 5, '1.400.000', '2024-09-07 19:36:34'),
(6, 'Stiven Colmenares', 'Huawei Watch GT 3 Pro', 5, '1.400.000', '2024-09-07 19:43:04'),
(7, 'Francisco Gutierrez', 'Alcatel 1T 7', 4, '220.000', '2024-09-10 21:21:01'),
(8, 'Celuplanet', 'Samsung Galaxy Z Flip 4 256GB', 8, '5.200.000', '2024-09-10 21:23:14');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `envios`
--

CREATE TABLE `envios` (
  `id_envio` int(15) NOT NULL,
  `tipo_entrega` varchar(20) NOT NULL,
  `fecha_envio` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `municipio` varchar(20) NOT NULL,
  `departamento` varchar(20) NOT NULL,
  `tipo_via` varchar(20) NOT NULL,
  `numero_via_prefijo` varchar(20) NOT NULL,
  `numero_via_generadora_prefijo` varchar(20) NOT NULL,
  `numero_placa` int(20) NOT NULL,
  `complemento_direccion` varchar(60) NOT NULL,
  `notas_envio` varchar(200) NOT NULL,
  `estado_envio` varchar(40) NOT NULL,
  `id_u` int(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `envios`
--

INSERT INTO `envios` (`id_envio`, `tipo_entrega`, `fecha_envio`, `municipio`, `departamento`, `tipo_via`, `numero_via_prefijo`, `numero_via_generadora_prefijo`, `numero_placa`, `complemento_direccion`, `notas_envio`, `estado_envio`, `id_u`) VALUES
(3, 'Tienda', '2024-09-10 21:53:13', 'Medellín', 'Antioquia', 'Calle', '46', '51a', 26, 'San Andresito principal - Local 114', 'Color rojo', 'No aprobado', 3),
(5, 'Tienda', '2024-09-10 22:03:27', 'Medellín', 'Antioquia', 'Calle', '46', '51a', 26, 'San Andresito principal - Local 114', 'color negro', 'No aprobado', 4);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `metodo_pago`
--

CREATE TABLE `metodo_pago` (
  `id_metodo_pago` int(10) NOT NULL,
  `metodo_pago` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `metodo_pago`
--

INSERT INTO `metodo_pago` (`id_metodo_pago`, `metodo_pago`) VALUES
(1, 'Transferencia'),
(2, 'Efectivo');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `id_prod` int(20) NOT NULL,
  `nom_prod` varchar(40) NOT NULL,
  `marca_prod` varchar(20) NOT NULL,
  `estado` varchar(20) NOT NULL,
  `cantidad` int(5) NOT NULL,
  `precio_prod` varchar(20) NOT NULL,
  `color` varchar(100) NOT NULL,
  `descripcion` varchar(700) NOT NULL,
  `foto` varchar(200) NOT NULL,
  `id_prov` int(10) NOT NULL,
  `id_categoria` int(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`id_prod`, `nom_prod`, `marca_prod`, `estado`, `cantidad`, `precio_prod`, `color`, `descripcion`, `foto`, `id_prov`, `id_categoria`) VALUES
(1, 'JBL Wave 200 TWS', 'JBL', 'disponible', 6, '250.000', 'Blanco - Gris - Morado - Negro', 'Versión Bluetooth: 5.0  Tiempo de carga: 2h  Duración de carga: 15h- 20h  Cancelación de ruido: Si  Micrófono integrado: Si  Peso del auricular: 8.7g  Garantía: 6 meses', 'JBL Wave 2000 TWD Morado.PNG', 5, 4),
(2, 'Samsung Galaxy Z Flip 4 128GB', 'Samsung', 'disponible', 29, '4.999.900', 'Negro - Azul - Beige', 'Pantalla: 6,7\" Dynamic AMOLED 120Hz  Pantalla Externa: Super AMOLED de 1,9 pulgadas  Procesador: Qualcomm Snapdragon 8+ Gen 1 (SM8475)  Ram: 8GB  Almacenamiento interno: 128GB  Cámara trasera: 12.2MP + 12MP  Camara frontal: 10MP  Sistema operativo: Android 12  Bateria: 3700mAh  Garantía: 1 año', 'Samsung Galaxy Z Flip 4 Azul.jpg', 8, 1),
(3, 'Samsung Galaxy Z Flip 4 256GB', 'Samsung', 'disponible', 8, '5.300.000', 'Negro - Azul - Beige', 'Pantalla: 6,7\" Dynamic AMOLED 120Hz  Pantalla Externa: Super AMOLED de 1,9 pulgadas  Procesador: Qualcomm Snapdragon 8+ Gen 1 (SM8475)  Ram: 8GB  Almacenamiento interno: 256GB  Cámara trasera: 12.2MP + 12MP  Camara frontal: 10MP  Sistema operativo: Android 12  Bateria: 3700mAh  Garantía: 1 año', 'Samsung Galaxy Z Flip 4 Beige.jpg', 8, 1),
(4, 'Alcatel 1T 7', 'Alcatel', 'disponible', 4, '320.000', 'Negro', 'Pantalla: 7.0” TFT 1024 x 600 píxeles  Procesador: Mediatek MT8321  Ram: 1GB  Almacenamiento interno:  16GB  Cámara trasera: 5 MP  Camara frontal: 2MP  Sistema operativo: Android Oreo 8.1  Bateria: 2580mAh  Precio: 320.000  Garantía: 1 año', 'Alcatel 1T 7.png', 15, 2),
(5, 'Huawei Watch GT 3 Pro', 'Huawei', 'disponible', 10, '1.500.000', 'Negro - Gris', 'Pantalla: AMOLED de 1.43”  Dimensiones: 46.6 mm x 46.6 mm x 10.9 mm  Duracion de bateria: de 8 - 14 días  Peso: 54 g  Material: Titanio + cristal de zafiro  Carga: Carga inalámbrica  Resistencia al agua: IP68, 5 ATM (hasta 30 metros)  Micrófono: Si  Bocina: Si  Garantía: 6 Meses', 'HUAWEI WATCH GT 3 Pro Marrón .png', 1, 3);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `proveedor`
--

CREATE TABLE `proveedor` (
  `id_prov` int(10) NOT NULL,
  `nom_prov` varchar(30) NOT NULL,
  `telefono_prov` varchar(15) NOT NULL,
  `correo_prov` varchar(70) NOT NULL,
  `direccion_prov` varchar(40) NOT NULL,
  `estado` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `proveedor`
--

INSERT INTO `proveedor` (`id_prov`, `nom_prov`, `telefono_prov`, `correo_prov`, `direccion_prov`, `estado`) VALUES
(1, 'Stiven Colmenares', '2147483649', 'stivencolme345@gmail.com', 'cra45#12gg374', 'Activo'),
(2, 'Raul Fernandez', '3059128472', 'Raulf23@gmail.com', 'calle34c-23hh12', 'Inactivo'),
(4, 'JJMayoristas', '3049740184', 'jjmayoristas123@gmail.com', 'cra103c#87ff45', 'Inactivo'),
(5, 'Blest StorE', '234567879', 'blest12@gmail.com', 'cra45#23qq67', 'Activo'),
(8, 'Celuplanet', '3049740184', 'stivencolme3457@gmail.com', 'cra103c#87ff45', 'Activo'),
(15, 'Francisco Gutierrez', '3048194650', 'frangu234567@gmail.com', 'calle20sur45-70', 'Activo'),
(16, 'Motorola', '8765433457', 'motog16935@hotmail.com', 'cra108cc78gg', 'Activo');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `roles`
--

CREATE TABLE `roles` (
  `id_rol` int(2) NOT NULL,
  `nom_rol` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `roles`
--

INSERT INTO `roles` (`id_rol`, `nom_rol`) VALUES
(1, 'Administrador'),
(2, 'Trabajador'),
(3, 'Cliente');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id_u` int(20) NOT NULL,
  `nombre_u` varchar(80) NOT NULL,
  `correo_u` varchar(80) NOT NULL,
  `num_contacto_u` varchar(15) NOT NULL,
  `estado` varchar(20) NOT NULL,
  `fecha_u` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `id_rol` int(2) NOT NULL,
  `pass` varchar(250) DEFAULT NULL,
  `tipo_documento` varchar(20) DEFAULT NULL,
  `num_doc` varchar(60) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id_u`, `nombre_u`, `correo_u`, `num_contacto_u`, `estado`, `fecha_u`, `id_rol`, `pass`, `tipo_documento`, `num_doc`) VALUES
(1, 'Administrador', 'admintjp@gmail.com', '3059572401', 'Activo', '2024-09-10 02:58:40', 1, '7fcf4ba391c48784edde599889d6e3f1e47a27db36ecc050cc92f259bfac38afad2c68a1ae804d77075e8fb722503f3eca2b2c1006ee6f6c7b7628cb45fffd1d', NULL, NULL),
(2, 'Maria Alejandra Rojas Burgos', 'mariaalejandrarojasburgos03@gmail.com', '3108459113', 'Activo', '2024-09-10 03:26:48', 2, 'a0fee1e8509d7f5cb13cfa3e05174c07e0288f58559ec9f355da8d5f2e0b2d73b09b067d0e0bf6e5f8c64cc0fcbbf9a28cb8883d92f18a7f8b30d2f203fe7c4f', NULL, NULL),
(3, 'Maria Rojas', 'mariaalejandrarojasburgos@gmail.com', '3108459113', 'activo', '2024-09-10 05:55:52', 3, '', 'Cédula de ciudadania', '1015187597'),
(4, 'Brayan Zapata', 'brayan29zm@gmail.com', '3013764425', 'activo', '2024-09-10 21:55:51', 3, '', 'Cédula de ciudadania', '1013458481');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `venta`
--

CREATE TABLE `venta` (
  `id_venta` int(15) NOT NULL,
  `fecha` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `total` varchar(50) NOT NULL,
  `precio_pagado` varchar(50) NOT NULL,
  `devuelta` varchar(50) NOT NULL,
  `cliente` varchar(120) NOT NULL,
  `identificacion` varchar(15) NOT NULL,
  `telefono` varchar(15) NOT NULL,
  `correo` varchar(200) NOT NULL,
  `tipo_venta` varchar(20) NOT NULL,
  `id_metodo_pago` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `venta`
--

INSERT INTO `venta` (`id_venta`, `fecha`, `total`, `precio_pagado`, `devuelta`, `cliente`, `identificacion`, `telefono`, `correo`, `tipo_venta`, `id_metodo_pago`) VALUES
(1, '2024-09-10 05:44:32', '250.000', '250.000', '0', 'Maria Alejandra Rojas Burgos', '1015187597', '3108459113', 'mariaalejandrarojasburgos@gmail.com', 'Fisica', 1),
(4, '2024-09-10 15:43:31', '4.999.900', '5.000.000', '100', 'sdfghjkhg', '1152193594', '3108459113', 'mariaalejandrarojasburgos@gmail.com', 'Fisica', 1);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `categoria`
--
ALTER TABLE `categoria`
  ADD PRIMARY KEY (`id_categoria`);

--
-- Indices de la tabla `compras`
--
ALTER TABLE `compras`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `configuracion`
--
ALTER TABLE `configuracion`
  ADD PRIMARY KEY (`id_configuracion`);

--
-- Indices de la tabla `detalles`
--
ALTER TABLE `detalles`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `detalle_carrito`
--
ALTER TABLE `detalle_carrito`
  ADD PRIMARY KEY (`id_compra`),
  ADD KEY `id_metodo_pago` (`id_metodo_pago`),
  ADD KEY `id_envio` (`id_envio`);

--
-- Indices de la tabla `entradas`
--
ALTER TABLE `entradas`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `envios`
--
ALTER TABLE `envios`
  ADD PRIMARY KEY (`id_envio`),
  ADD KEY `id_u` (`id_u`);

--
-- Indices de la tabla `metodo_pago`
--
ALTER TABLE `metodo_pago`
  ADD PRIMARY KEY (`id_metodo_pago`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id_prod`),
  ADD KEY `id_prov` (`id_prov`),
  ADD KEY `id_categoria` (`id_categoria`);

--
-- Indices de la tabla `proveedor`
--
ALTER TABLE `proveedor`
  ADD PRIMARY KEY (`id_prov`);

--
-- Indices de la tabla `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id_rol`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id_u`),
  ADD KEY `id_rol` (`id_rol`);

--
-- Indices de la tabla `venta`
--
ALTER TABLE `venta`
  ADD PRIMARY KEY (`id_venta`),
  ADD KEY `id_metodo_pago` (`id_metodo_pago`) USING BTREE;

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `categoria`
--
ALTER TABLE `categoria`
  MODIFY `id_categoria` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `compras`
--
ALTER TABLE `compras`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `configuracion`
--
ALTER TABLE `configuracion`
  MODIFY `id_configuracion` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `detalles`
--
ALTER TABLE `detalles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=74;

--
-- AUTO_INCREMENT de la tabla `detalle_carrito`
--
ALTER TABLE `detalle_carrito`
  MODIFY `id_compra` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `entradas`
--
ALTER TABLE `entradas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `envios`
--
ALTER TABLE `envios`
  MODIFY `id_envio` int(15) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `metodo_pago`
--
ALTER TABLE `metodo_pago`
  MODIFY `id_metodo_pago` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `id_prod` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `proveedor`
--
ALTER TABLE `proveedor`
  MODIFY `id_prov` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT de la tabla `roles`
--
ALTER TABLE `roles`
  MODIFY `id_rol` int(2) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id_u` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `venta`
--
ALTER TABLE `venta`
  MODIFY `id_venta` int(15) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `detalle_carrito`
--
ALTER TABLE `detalle_carrito`
  ADD CONSTRAINT `detalle_carrito_ibfk_1` FOREIGN KEY (`id_metodo_pago`) REFERENCES `metodo_pago` (`id_metodo_pago`),
  ADD CONSTRAINT `detalle_carrito_ibfk_2` FOREIGN KEY (`id_envio`) REFERENCES `envios` (`id_envio`);

--
-- Filtros para la tabla `envios`
--
ALTER TABLE `envios`
  ADD CONSTRAINT `envios_ibfk_1` FOREIGN KEY (`id_u`) REFERENCES `usuarios` (`id_u`);

--
-- Filtros para la tabla `productos`
--
ALTER TABLE `productos`
  ADD CONSTRAINT `productos_ibfk_1` FOREIGN KEY (`id_prov`) REFERENCES `proveedor` (`id_prov`),
  ADD CONSTRAINT `productos_ibfk_2` FOREIGN KEY (`id_categoria`) REFERENCES `categoria` (`id_categoria`);

--
-- Filtros para la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD CONSTRAINT `usuarios_ibfk_1` FOREIGN KEY (`id_rol`) REFERENCES `roles` (`id_rol`);

--
-- Filtros para la tabla `venta`
--
ALTER TABLE `venta`
  ADD CONSTRAINT `venta_ibfk_2` FOREIGN KEY (`id_metodo_pago`) REFERENCES `metodo_pago` (`id_metodo_pago`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
