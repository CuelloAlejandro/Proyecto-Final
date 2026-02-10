-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 10-02-2026 a las 14:22:34
-- Versión del servidor: 8.0.44
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `indumentaria_villaa`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categorias`
--

CREATE TABLE `categorias` (
  `id_categoria` int NOT NULL,
  `nombre` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `categorias`
--

INSERT INTO `categorias` (`id_categoria`, `nombre`) VALUES
(1, 'auricular'),
(2, 'monitor'),
(4, 'mouse'),
(3, 'teclado');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalle_compras`
--

CREATE TABLE `detalle_compras` (
  `id_detalle` int NOT NULL,
  `id_pedido` int NOT NULL,
  `id_producto` int NOT NULL,
  `nombre_producto` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `cantidad` int NOT NULL,
  `precio_unitario` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `detalle_compras`
--

INSERT INTO `detalle_compras` (`id_detalle`, `id_pedido`, `id_producto`, `nombre_producto`, `cantidad`, `precio_unitario`) VALUES
(1, 9, 6, 'camisa azul reflactante', 1, 40000.00),
(2, 9, 3, 'borcegos negros caña corta', 1, 25000.00),
(3, 10, 11, 'camisa celeste', 1, 40000.00),
(4, 10, 13, 'camisa negra', 1, 40000.00),
(5, 11, 2, 'Borcegos negros caña alta', 1, 35000.00),
(6, 11, 4, 'bota frigorifico', 1, 35000.00),
(7, 12, 1, 'borcegos marron caña corta', 1, 25000.00),
(8, 12, 4, 'bota frigorifico', 1, 35000.00),
(9, 13, 1, 'borcegos marron caña corta', 1, 25000.00),
(10, 14, 1, 'Monitor Xiaomi A27i Full Hd - ', 1, 25000.00),
(11, 15, 5, 'Monitor Gamer 27 Samsung Full ', 1, 35000.00),
(12, 16, 8, 'Teclado Clasico Usb Standard P', 1, 40000.00),
(13, 17, 7, 'Teclado MLOGIX MK104 Ghost Bus', 2, 40000.00),
(14, 18, 19, 'Mouse MLOGIX MG16', 1, 30000.00),
(15, 19, 3, 'Monitor Gamer AOC 24G4E 1Ms Ad', 1, 25000.00),
(16, 19, 2, 'Monitor LG 27 27us500-w 4k Ips', 1, 35000.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pedidos`
--

CREATE TABLE `pedidos` (
  `id_pedido` int NOT NULL,
  `fecha` datetime DEFAULT CURRENT_TIMESTAMP,
  `nombre_cliente` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `direccion_cliente` text COLLATE utf8mb4_general_ci,
  `telefono_cliente` varchar(15) COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `pedidos`
--

INSERT INTO `pedidos` (`id_pedido`, `fecha`, `nombre_cliente`, `direccion_cliente`, `telefono_cliente`) VALUES
(9, '2024-12-05 18:26:44', 'lucas', 'reconquista calle 43 n 322', '3482645924'),
(10, '2024-12-05 18:40:15', 'carlos marchelli', 'avellaneda calle 11 1456', '3482445894'),
(11, '2024-12-12 20:55:56', 'alejandro cuello', 'calle 11 n 345', '3482645826'),
(12, '2024-12-13 08:54:52', 'pablo escobar', 'calle 15 1564', '3482334455'),
(13, '2024-12-14 10:40:45', 'jose', 'calle 3', '34821234'),
(14, '2025-11-01 19:18:50', 'lucas', 'c 45', '3482645924'),
(15, '2025-11-21 20:29:01', 'pep', 'c 73', '124555'),
(16, '2025-11-25 19:12:32', 'pep', 'mayo', '7777'),
(17, '2025-11-25 19:40:25', 'pep', '4gv4g', '124555'),
(18, '2025-12-01 15:01:32', 'maximiliano ramirez', 'calle 45 n 699', '3482645924'),
(19, '2025-12-18 18:02:32', 'pedro', 'c 43 n322', '123456789');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `producto`
--

CREATE TABLE `producto` (
  `id_Producto` int NOT NULL,
  `Nombre_p` varchar(30) COLLATE utf8mb4_general_ci NOT NULL,
  `imagen_p` varchar(250) COLLATE utf8mb4_general_ci NOT NULL,
  `precio_p` float NOT NULL,
  `descripcion_p` longtext COLLATE utf8mb4_general_ci NOT NULL,
  `estado` tinyint(1) NOT NULL DEFAULT '1',
  `id_categoria` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `producto`
--

INSERT INTO `producto` (`id_Producto`, `Nombre_p`, `imagen_p`, `precio_p`, `descripcion_p`, `estado`, `id_categoria`) VALUES
(1, 'Monitor Xiaomi A27i Full Hd -', 'https://http2.mlstatic.com/D_Q_NP_2X_793113-MLA94801410380_102025-E.webp', 250001, 'Monitor', 1, 2),
(2, 'Monitor LG 27 27us500-w 4k Ips', 'https://http2.mlstatic.com/D_Q_NP_2X_858156-MLA94801914348_102025-E.webp', 35000, 'Monitor', 1, 2),
(3, 'Monitor Gamer AOC 24G4E 1Ms Ad', 'https://http2.mlstatic.com/D_Q_NP_2X_700774-MLA95123487485_102025-E.webp', 25000, 'Monitor', 1, 2),
(4, 'Monitor Gamer Gigabyte 25 200h', 'https://http2.mlstatic.com/D_Q_NP_2X_821047-MLA95235855695_102025-E.webp', 35000, 'Monitor', 1, 2),
(5, 'Monitor Gamer 27 Samsung Full ', 'https://http2.mlstatic.com/D_Q_NP_2X_786384-MLA94698904284_102025-E.webp', 35000, 'Monitor', 1, 2),
(6, 'Teclado MLOGIX MK87 Ghost Bust', 'https://encrypted-tbn0.gstatic.com/shopping?q=tbn:ANd9GcQIXRk3-GN85hRmV4vMTHWZqXHAgpFYaUseZykVRV8rW9QDE18jxL0atr9RuDXNrntDufU3Il4KZTEZjkl8ig5FZdXylfvIWTRLX2MWj9c8aBinPrO6QuGjBsMmDv_LS2PxmfogQ6k&usqp=CAc', 40000, '', 1, 3),
(7, 'Teclado MLOGIX MK104 Ghost Bus', 'https://encrypted-tbn2.gstatic.com/shopping?q=tbn:ANd9GcS73lb8J_nni66myhSwmQ_a2agxPSWd4X8bqJDwiA_ewQo1opxq8-PV0raPa9cpFmEma7wU7cuEZXsUuNEwdGVOqTBhaSRJ4tRr5ms_Ff-_b4LmeKlKrAWQP1m6Yw8WssGOmXr-xQ&usqp=CAc', 40000, 'Teclado', 1, 3),
(8, 'Teclado Clasico Usb Standard P', 'https://encrypted-tbn3.gstatic.com/shopping?q=tbn:ANd9GcTjwx3YxCO-VUOohx9R5Pv-8Wf1-HfSwfIpvPvOcOVV8IK_AUs4CEA4I-qwqE37e6HbpBSrcAjva-ZRcA1eWQobIeVT_jS5gluK9UqCqA7XQpjZrTj3zU7IaLkuVHbkCEXjYeiahfaB&usqp=CAc', 40000, 'Teclado', 1, 3),
(9, 'Teclado K120 Logitech', 'https://encrypted-tbn1.gstatic.com/shopping?q=tbn:ANd9GcRV5xstnl5Y9JamUZJ2v6Rr83Vg6NtNv9JGXun55mmVfAZO0omwJ-hCkBkofHGgpzrxF9K0miX_QKaMj5pIU8nqWJg4L-_wycoZvCk4QSUFDlXfGtieGCQwlmg0VYtl4DQ-5MBdAzc&usqp=CAc', 40000, 'Teclado', 1, 3),
(10, 'Teclado Inalambrico Redragon', 'https://encrypted-tbn3.gstatic.com/shopping?q=tbn:ANd9GcSdHcfCcygR_snONBu8aiZhbYKXpZSG8RdbPxzMMozj30ptM5BN7xhE7XoKc5Z4USMm95p-yRlwTubRnVqWPTkWk3ttBGe3yfEBvlnlyuuULDsdNVON43pohFa3EnIfW5OgYBYD-ow&usqp=CAc', 40000, 'Teclado', 1, 3),
(11, 'Auricular Redragon H510 Zeus', 'https://encrypted-tbn2.gstatic.com/shopping?q=tbn:ANd9GcT5rSE7NhbpRJPAv8qATnxMmZCDDys0A6iYOPNHOyeakWWy6rAKcErdWe4_abb4EaACtPmFLirBgamkm7YSK1V6fzczqVMGdviSDnMSFNqEgvm4E01mYF2vvjNPQmsdwO7wTZewg7k&usqp=CAc', 40000, 'Auriculares', 1, 1),
(12, 'Auriculares Inalámbricos JBL T', 'https://encrypted-tbn0.gstatic.com/shopping?q=tbn:ANd9GcRrK6yJLUUGYz10RG13QX-mIkrkoqIa0MuOdx6rDioqUyVkvYZUfnv9sGAB5uCFKiUv5dWz2HoEIO6-8KfNik4wcAbu1XfAIBnZhHazviFXUL_rFbjUPct0AhL6bmIrJFU0sjEeNJcLhw&usqp=CAc', 40000, 'Auricular', 1, 1),
(13, 'JBL Quantum 100M2', 'https://encrypted-tbn3.gstatic.com/shopping?q=tbn:ANd9GcRcmfJLXT5Ops_7GogfbTGpxFxu6NwRMgSK_QC5_zTE3wGn3gfA5AsEsUYwv2REqwkix2oKPVUBDqsxmfWje8IzPSuq55Gh1VbShlCmqFQj-FgUN7gY9SipI30Helg5ONq7LGjmZe02pg&usqp=CAc', 40000, 'Auricular', 1, 1),
(14, 'JBL Wave Beam 2', 'https://encrypted-tbn3.gstatic.com/shopping?q=tbn:ANd9GcQyeRQ8Sq1RXRrC7VtlvsY3LIm6dETXO-2SkHD51LGjm_y62-7QowWu1ih-0ZwPWrRkYPKMqbiDA4ctsin1moLR-SbaRuREq-8IOPTH901-qpvIcBjIcvtQhWv07jAcwhQmIM48KeQ&usqp=CAc', 40000, 'Auricular', 1, 1),
(15, 'Auriculares Bluetooth 5.3', 'https://encrypted-tbn0.gstatic.com/shopping?q=tbn:ANd9GcRCEH6RBOwtXwf3Ws1AdvD77I7RBQaevcZHinWWBLmid30e0d0tAn2OAIetpwc0m7mM1K3UfO7iF4JJPvyMntHWbFHk9pejHe8gRLsXYAqSWgUmDpMdfgUal3jr0RPI8ZSl4DJkOBRY9Q&usqp=CAc', 37000, 'Auricular', 1, 1),
(16, 'Mouse MLOGIX MG32 Lancer', 'https://encrypted-tbn1.gstatic.com/shopping?q=tbn:ANd9GcQDn7MmxOwml7vrK90lxW4iKln7cpUYRvH1u1jWyR2Ha6lxlE7qQmORiLEOS4CWemQWbf_tpTLq3kDK_xhKJ5GrM9HEBzAmUKscHsmS9H_sWW63sHjawt1FJjhJ6q5ukRhdDBR4c7qwKuE&usqp=CAc', 37000, 'Mouse', 1, 4),
(17, 'Mouse C/cable Logitech G502', 'https://encrypted-tbn1.gstatic.com/shopping?q=tbn:ANd9GcQcKZzzwckl0TOqCwQDo8f-hRAIiK24zrOove7NDzLil9V6OPq4ybzjc3q5iPvSU8bVV6kuRxGfa9Mou2qhIyfZbk3XZchMwPq_dYtdudF71SiaM5dwPonAqqI1Wza_2WFfU74_X9X2Hg&usqp=CAc', 37000, 'Mouse', 1, 4),
(18, 'Redragon M917GB-PRO', 'https://encrypted-tbn3.gstatic.com/shopping?q=tbn:ANd9GcQVSwUw_6FwDM7z1MqojQw62aWs1tmS1EFD5wRXpfRoHY9ZlqLEipf1UVjiWt_fhr7H3t0HEWoZauW3jKRVko82-Us02oUzGF0AEeahvn3UwetuacJZh3V0JCMI2cwgL5z6yowp-k_KHQ&usqp=CAc', 37000, 'Mouse', 1, 4),
(19, 'Mouse MLOGIX MG16', 'https://encrypted-tbn2.gstatic.com/shopping?q=tbn:ANd9GcS-Ybmnncs7LgAq8Zx31jxW8uOHsL5Blut_xieCsW2ATyhaNm1aBhOkxQ5A2hZSC6bsbKpO5DiApQSdQZz3BSipt-rRBCNy2vmleHLh4p-sxiuD6mQJ6taehUSzpQtPbhFQQEKBMK3QgA&usqp=CAc', 30000, 'Mouse', 1, 4),
(28, 'Mouse', 'https://www.mastecnologia.com.ar/images/productos/16654.png?1719002023', 100, 'mouse1', 1, 4);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `IdUsuario` int NOT NULL,
  `Nombre` varchar(255) NOT NULL,
  `Correo` varchar(255) NOT NULL,
  `Usuario` varchar(255) NOT NULL,
  `Password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`IdUsuario`, `Nombre`, `Correo`, `Usuario`, `Password`) VALUES
(1, 'Alejandro', 'ale_10@gmail.com', 'Vaso', '$2y$10$TD79vDXE9JoQu8lBI.bjweIk3Nxm018xPTKNrUrMpDvngJ2aXb9s2'),
(2, 'Tomasin', 'tom_11@gmail.com', 'Admin', '$2y$10$d2mafRrio3.jImx67Ud/wOOx5MLpo3io/BkFUockz9AOoLpvCuDuW');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `categorias`
--
ALTER TABLE `categorias`
  ADD PRIMARY KEY (`id_categoria`),
  ADD UNIQUE KEY `nombre` (`nombre`);

--
-- Indices de la tabla `detalle_compras`
--
ALTER TABLE `detalle_compras`
  ADD PRIMARY KEY (`id_detalle`),
  ADD KEY `id_pedido` (`id_pedido`),
  ADD KEY `producto_id_producto_detalle_compra` (`id_producto`);

--
-- Indices de la tabla `pedidos`
--
ALTER TABLE `pedidos`
  ADD PRIMARY KEY (`id_pedido`);

--
-- Indices de la tabla `producto`
--
ALTER TABLE `producto`
  ADD PRIMARY KEY (`id_Producto`),
  ADD KEY `fk_categoria` (`id_categoria`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`IdUsuario`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `categorias`
--
ALTER TABLE `categorias`
  MODIFY `id_categoria` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `detalle_compras`
--
ALTER TABLE `detalle_compras`
  MODIFY `id_detalle` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT de la tabla `pedidos`
--
ALTER TABLE `pedidos`
  MODIFY `id_pedido` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT de la tabla `producto`
--
ALTER TABLE `producto`
  MODIFY `id_Producto` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `IdUsuario` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `detalle_compras`
--
ALTER TABLE `detalle_compras`
  ADD CONSTRAINT `detalle_compras_ibfk_1` FOREIGN KEY (`id_pedido`) REFERENCES `pedidos` (`id_pedido`),
  ADD CONSTRAINT `producto_id_producto_detalle_compra` FOREIGN KEY (`id_producto`) REFERENCES `producto` (`id_Producto`);

--
-- Filtros para la tabla `producto`
--
ALTER TABLE `producto`
  ADD CONSTRAINT `fk_categoria` FOREIGN KEY (`id_categoria`) REFERENCES `categorias` (`id_categoria`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
