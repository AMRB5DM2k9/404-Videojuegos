-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 10-12-2026 a las 10:14:04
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
-- Base de datos: `basededatos_404`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `alumnos`
--

CREATE TABLE `alumnos` (
  `IDAlumno` int(11) NOT NULL,
  `APaterno` varchar(200) NOT NULL,
  `AMaterno` varchar(200) NOT NULL,
  `Nombre` varchar(200) NOT NULL,
  `Grupo` varchar(5) NOT NULL,
  `nombreUsuario` varchar(200) NOT NULL,
  `Contrasena` varchar(11) NOT NULL,
  `Estado` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `alumnos`
--

INSERT INTO `alumnos` (`IDAlumno`, `APaterno`, `AMaterno`, `Nombre`, `Grupo`, `nombreUsuario`, `Contrasena`, `Estado`) VALUES
(1, 'Carrilo', 'Fuentes', 'Carlos234', '5DM', 'jhasddfjlkasdfjkl', 'hola', 'casado'),
(2, 'Ramirez', 'Barragan', 'Arian', '5DM', 'elpepevsetesech', '67', 'civil'),
(3, 'iggi', 'giugigiug', 'uly', 'iugug', 'giugugig', 'ugiugiugiug', 'iugg'),
(4, 'Castillo', 'Rodriguez', 'Waluigi', '3CM', 'Castillo.Rodriguez@Waluigi', '4234234', 'Inactivo'),
(5, 'Ramirez', 'Carioca', 'Paco', '3CV', 'Ramirez.Carioca@Paco', '2322342', 'Activo'),
(6, 'Armenta', 'Tafoya', 'Daniel', '5DM', 'Armenta.Tafoya@Daniel', '482348', 'Activo'),
(7, 'Jardin', 'Meneses', 'Juan', '6DV', 'Juan.Meneses@Jardin', '482394', 'Activo'),
(8, 'mateo1', 'cabrera', 'garcia', 'A2AM', 'pepe', '9090', 'civil o no'),
(10, 'pepeete', 'Cabrera', 'Garcia', '43e23', 'Lalocomotora', '6767ewq', 'metal2'),
(12, 'Hernandez', 'Lopez', 'Carlos', '4DV', 'carlos_hl', 'pass1234', 'Activo'),
(13, 'Martinez', 'Gomez', 'Sofía', '4DV', 'sofia_mg', 'sofia2026', 'Activo'),
(14, 'Perez', 'Sanchez', 'Diego', '5AM', 'diego_ps', 'diego99', 'Activo'),
(15, 'Torres', 'Diaz', 'Valeria', '5BM', 'vale_td', 'valeria01', 'Baja temporal'),
(16, 'Flores', 'Cruz', 'Luis', '4DV', 'luis_fc', 'luis404', 'Activo'),
(17, 'Morales', 'Reyes', 'Fernanda', '3CM', 'fer_mr', 'fer2025', 'Activo'),
(18, 'Ortiz', 'Vargas', 'Jorge', '5DM', 'jorge_ov', 'jorge88', 'Activo'),
(19, 'Castillo', 'Mendoza', 'Andrea', '4DV', 'andrea_cm', 'andy77', 'Activo'),
(20, 'Rojas', 'Silva', 'Miguel', '2AM', 'miguel_rs', 'miguel12', 'Inactivo'),
(21, 'Navarro', 'Rios', 'Paola', '5DM', 'paola_nr', 'pao2026', 'Activo'),
(22, 'Dominguez', 'Castro', 'Kevin', '4DV', 'kevin_dc', 'kev987', 'Activo'),
(23, 'Vazquez', 'Ruiz', 'Daniela', '3BM', 'dani_vr', 'dani321', 'Activo'),
(24, 'Jimenez', 'Aguilar', 'Alejandro', '5AM', 'alex_ja', 'alex456', 'Activo'),
(25, 'Medina', 'Herrera', 'Camila', '4DV', 'cami_mh', 'cami111', 'Activo'),
(26, 'Guerrero', 'Pena', 'Sebastian', '5DM', 'sebas_gp', 'sebas22', 'Baja temporal'),
(27, 'Estrada', 'Soto', 'Natalia', '4DV', 'nati_es', 'nati333', 'Activo'),
(28, 'Cortes', 'Delgado', 'Ricardo', '2BM', 'ricky_cd', 'rick444', 'Activo'),
(29, 'Ramos', 'Vega', 'Mariana', '5DM', 'mari_rv', 'mari555', 'Activo'),
(30, 'Molina', 'Campos', 'Eduardo', '3AM', 'lalo_mc', 'lalo666', 'Inactivo'),
(31, 'Suarez', 'Ibarra', 'Ximena', '4DV', 'xime_si', 'xime777', 'Activo'),
(32, 'Chavez', 'Leon', 'Angel', '5DM', 'angel_cl', 'angel888', 'Activo'),
(33, 'Salazar', 'Fuentes', 'Regina', '4DV', 'regi_sf', 'regi999', 'Activo');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `bibliotecaspersonales`
--

CREATE TABLE `bibliotecaspersonales` (
  `id_biblioteca` int(6) NOT NULL,
  `cantidad_juegos` varchar(10) NOT NULL,
  `cantidad_contenidoExtra` varchar(10) NOT NULL,
  `cantidad_listaDeseados` varchar(10) NOT NULL,
  `cantidad_favoritos` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `bibliotecaspersonales`
--

INSERT INTO `bibliotecaspersonales` (`id_biblioteca`, `cantidad_juegos`, `cantidad_contenidoExtra`, `cantidad_listaDeseados`, `cantidad_favoritos`) VALUES
(1, '22', '6', '3', '16'),
(2, '40', '2', '4', '25'),
(3, '15', '3', '12', '5'),
(4, '68', '14', '30', '20'),
(5, '5', '0', '8', '2'),
(6, '120', '45', '50', '40'),
(7, '33', '7', '15', '11'),
(8, '19', '2', '9', '6'),
(9, '84', '21', '18', '32'),
(10, '12', '1', '25', '4'),
(11, '51', '10', '14', '19'),
(12, '95', '30', '42', '28'),
(13, '8', '0', '6', '3'),
(14, '47', '12', '19', '15'),
(15, '62', '18', '22', '24'),
(16, '29', '5', '11', '9'),
(17, '150', '60', '75', '55'),
(18, '14', '4', '7', '5'),
(19, '37', '9', '16', '13'),
(20, '73', '19', '28', '27'),
(21, '11', '2', '10', '4'),
(22, '58', '15', '21', '18'),
(23, '26', '6', '13', '8'),
(24, '90', '25', '35', '30'),
(25, '44', '11', '17', '14');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `carrito_compras`
--

CREATE TABLE `carrito_compras` (
  `id_carrito` int(11) NOT NULL,
  `precio_juego` float(5,2) NOT NULL,
  `cantidad_juegos` int(3) NOT NULL,
  `precio_total` float(5,2) NOT NULL,
  `id_juegos` int(3) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `carrito_compras`
--

INSERT INTO `carrito_compras` (`id_carrito`, `precio_juego`, `cantidad_juegos`, `precio_total`, `id_juegos`) VALUES
(1, 231.40, 5, 345.00, 0),
(2, 91.00, 3, 678.00, 0),
(3, 783.00, 6, 881.50, 0),
(4, 12.00, 2, 154.00, 0),
(5, 545.00, 4, 667.70, 0),
(6, 1.00, 12, 1.00, 12),
(7, 150.00, 2, 300.00, 1),
(8, 299.50, 1, 299.50, 2),
(9, 120.00, 3, 360.00, 3),
(10, 450.00, 2, 900.00, 4),
(11, 85.00, 4, 340.00, 5),
(12, 199.99, 1, 199.99, 6),
(13, 320.00, 2, 640.00, 7),
(14, 75.50, 6, 453.00, 8),
(15, 499.00, 1, 499.00, 9),
(16, 110.00, 5, 550.00, 10),
(17, 250.00, 3, 750.00, 11),
(18, 60.00, 4, 240.00, 12),
(19, 399.00, 2, 798.00, 13),
(20, 145.00, 3, 435.00, 14),
(21, 89.90, 2, 179.80, 15),
(22, 599.00, 1, 599.00, 16),
(23, 130.00, 4, 520.00, 17),
(24, 215.00, 2, 430.00, 18),
(25, 95.00, 7, 665.00, 19);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `clasificaciones_edad`
--

CREATE TABLE `clasificaciones_edad` (
  `id_clasificacion` int(11) NOT NULL,
  `letra_clasificacion` varchar(3) NOT NULL,
  `edad_minima` int(3) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `clasificaciones_edad`
--

INSERT INTO `clasificaciones_edad` (`id_clasificacion`, `letra_clasificacion`, `edad_minima`) VALUES
(1, 'A', 5),
(2, 'E', 3),
(3, 'E10', 10),
(4, 'AA', 7),
(5, 'B', 13),
(6, 'C', 18),
(7, 'CC', 21),
(8, 'T', 13),
(9, 'M', 17),
(10, 'AO', 18),
(11, 'RP', 0),
(12, 'B15', 15),
(13, 'P3', 3),
(14, 'P7', 7),
(15, 'P12', 12),
(16, 'P16', 16),
(17, 'P18', 18),
(18, 'CA', 0),
(19, 'CB', 6),
(20, 'CC1', 12),
(21, 'CD', 15),
(22, 'CE', 18),
(23, 'Z', 18),
(24, 'D', 17),
(25, 'G', 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `compras`
--

CREATE TABLE `compras` (
  `id_compra` int(11) NOT NULL,
  `costo` varchar(30) NOT NULL,
  `fecha_compra` varchar(50) NOT NULL,
  `id_juegos_comprados` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `compras`
--

INSERT INTO `compras` (`id_compra`, `costo`, `fecha_compra`, `id_juegos_comprados`) VALUES
(1, '24.89', '2002-10-27', 8),
(2, '50$', '26/10/2026', 1),
(3, '80$', '12/02/2024', 2),
(4, '20$', '16/12/2025', 3),
(5, '65$', '05/01/2026', 4),
(6, '120$', '14/02/2026', 5),
(7, '35$', '20/03/2026', 6),
(8, '45$', '02/04/2026', 7),
(9, '15$', '18/05/2026', 9),
(10, '90', '23/10/2026', 2),
(11, '70$', '10/06/2026', 10),
(12, '55$', '22/06/2026', 11),
(13, '110$', '04/07/2026', 12),
(14, '29.99$', '15/07/2026', 13),
(15, '49.99$', '28/07/2026', 14),
(16, '85$', '09/08/2026', 15),
(17, '19.50$', '19/08/2026', 16),
(18, '95$', '01/09/2026', 17),
(19, '40$', '12/09/2026', 18),
(20, '60$', '25/09/2026', 19),
(21, '130$', '03/10/2026', 20),
(22, '25$', '11/10/2026', 21),
(23, '75$', '19/10/2026', 22),
(24, '105$', '02/11/2026', 23),
(25, '59.99$', '15/11/2026', 24);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `departamentos`
--

CREATE TABLE `departamentos` (
  `codigo_departamento` int(3) NOT NULL,
  `nombre_departamento` varchar(100) NOT NULL,
  `encargado_departamento` varchar(100) NOT NULL,
  `estado` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `departamentos`
--

INSERT INTO `departamentos` (`codigo_departamento`, `nombre_departamento`, `encargado_departamento`, `estado`) VALUES
(0, 'atencion a cliente11', 'Jose Barradas1111', 'Activo1111'),
(1, 'Soporte Técnico', 'Carlos Méndez', 'Activo'),
(2, 'Ventas Digitales', 'Laura Gómez', 'Activo'),
(3, 'Recursos Humanos', 'Sofía Herrera', 'Activo'),
(4, 'Desarrollo Web', 'Arian Ramírez', 'Activo'),
(5, 'Contabilidad y Finanzas', 'Roberto Díaz', 'Activo'),
(6, 'Marketing y Redes', 'Fernanda Ruiz', 'Activo'),
(7, 'Gestión de Licencias', 'Daniel Armenta', 'Activo'),
(8, 'Control de Calidad', 'Valeria Torres', 'Activo'),
(9, 'Logística y Envíos', 'Miguel Ángel Soto', 'Activo'),
(10, 'Seguridad Informática', 'Jorge Ortiz', 'Activo'),
(11, 'Alianzas Comerciales', 'Andrea Castillo', 'Activo'),
(12, 'Atención VIP', 'Paola Navarro', 'Activo'),
(13, 'Diseño Gráfico', 'Camila Medina', 'Activo'),
(14, 'Base de Datos', 'Kevin Domínguez', 'Activo'),
(15, 'Auditoría Interna', 'Ricardo Cortés', 'Inactivo'),
(16, 'Compras y Proveedores', 'Mariana Ramos', 'Activo'),
(17, 'Publicidad', 'Sebastián Guerrero', 'Activo'),
(18, 'Comunidad y Torneos', 'Ximena Suárez', 'Activo'),
(19, 'Legal y Derechos', 'Ángel Chávez', 'Activo'),
(20, 'Innovación', 'Regina Salazar', 'Activo'),
(21, 'Soporte Nocturno', 'Luis Morales', 'Activo'),
(22, 'Facturación', 'Natalia Estrada', 'Activo'),
(23, 'Capacitación', 'Eduardo Molina', 'Inactivo'),
(24, 'Infraestructura Cloud', 'Alejandro Jiménez', 'Activo');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `desarrolladores`
--

CREATE TABLE `desarrolladores` (
  `id_desarrollador` int(12) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `edad` int(3) NOT NULL,
  `Juegos_creados` int(4) NOT NULL,
  `nombre_compania` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `desarrolladores`
--

INSERT INTO `desarrolladores` (`id_desarrollador`, `nombre`, `edad`, `Juegos_creados`, `nombre_compania`) VALUES
(1, 'valve', 99, 67, 'valve estudios'),
(2, 'pepito', 23, 8, 'garena'),
(3, 'leprechaun', 32, 45, 'ubisoft'),
(4, 'miyamoto', 54, 200, 'nintendo'),
(5, 'helon musk', 60, 300, 'play station'),
(6, '1', 12, 1, '12'),
(7, 'Hideo Kojima', 62, 35, 'Kojima Productions'),
(8, 'Gabe Newell', 63, 42, 'Valve Corporation'),
(9, 'Todd Howard', 55, 28, 'Bethesda Game Studios'),
(10, 'Hidetaka Miyazaki', 51, 18, 'FromSoftware'),
(11, 'Neil Druckmann', 47, 14, 'Naughty Dog'),
(12, 'Cory Barlog', 50, 12, 'Santa Monica Studio'),
(13, 'Markus Persson', 46, 9, 'Mojang Studios'),
(14, 'Toby Fox', 34, 4, 'Royal Sciences'),
(15, 'Eric Barone', 38, 2, 'ConcernedApe'),
(16, 'Ed Boon', 61, 30, 'NetherRealm Studios'),
(17, 'Shinji Mikami', 60, 40, 'Tango Gameworks'),
(18, 'Hideki Kamiya', 55, 25, 'PlatinumGames'),
(19, 'Sam Houser', 54, 33, 'Rockstar Games'),
(20, 'Sid Meier', 71, 60, 'Firaxis Games'),
(21, 'Yoko Taro', 55, 19, 'Square Enix'),
(22, 'Masahiro Sakurai', 55, 27, 'Sora Ltd'),
(23, 'Eiji Aonuma', 62, 31, 'Nintendo EPD'),
(24, 'Phil Spencer', 57, 50, 'Xbox Game Studios'),
(25, 'Vince Zampella', 55, 22, 'Respawn Entertainment');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ediciones_juego`
--

CREATE TABLE `ediciones_juego` (
  `id_edicion` int(11) NOT NULL,
  `juego` varchar(50) NOT NULL,
  `edicion` varchar(50) NOT NULL,
  `version_juego` varchar(50) NOT NULL,
  `num_lanzamiento` varchar(50) NOT NULL,
  `imagen` varchar(255) NOT NULL DEFAULT 'default.jpg'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `ediciones_juego`
--

INSERT INTO `ediciones_juego` (`id_edicion`, `juego`, `edicion`, `version_juego`, `num_lanzamiento`, `imagen`) VALUES
(1, 'Halo Infinite', 'Campaign Edition', '1.0.5', '1', 'BatmanRTA.jpg'),
(2, 'Elden Ring', 'Shadow of the Erdtree', '1.12', '2', 'Halo3.jpg'),
(3, 'The Last of Us', 'Base game', '2.1', '1', 'LastofUs.jpg'),
(4, 'Super Mario Maker 2', 'Deluxe Edition', '3.4', '25', 'MarioMaker2.jpg'),
(5, 'Metroid Dread', 'Base game', '1.6', '7', 'MetroidDread.jpg'),
(6, 'Marvel Vs Capcom 2', 'Base game', 'Arcade 1.2', '2', 'MVC2.jpg'),
(7, 'Stardew Valley', 'DLC pack', '1.2.4', '3', 'StardewValley.jpg'),
(8, 'Resident Evil: Requiem', 'Base Game', '1.2.0', '1', 'RERequiem.jpg'),
(9, 'Godzilla Destroy All Monsters Melee', 'Remaster ', '2.1.0', '4', 'GodzillaDAMM.jpg'),
(10, 'Control', 'Deluxe Edition', '3.1.0', '3', 'Control.jpg'),
(11, 'Animal Crossing NH', 'DLC year 1', '2.1.3', '2', 'AnimalCrossingNH.jpg'),
(12, 'God Of War (2018)', 'Base Game', '2.1.2', '1', '1796277871_GOW.jpg'),
(13, 'Cyberpunk 2077', 'Ultimate Edition', '2.13', '3', 'PVZ.jpg'),
(14, 'The Witcher 3', 'Complete Edition', '4.04', '4', 'jediFO.jpg'),
(15, 'Red Dead Redemption 2', 'Special Edition', '1.31', '2', 'PokemonHG.jpg'),
(16, 'Hollow Knight', 'Voidheart Edition', '1.5.78', '1', 'MVC2.jpg'),
(17, 'Zelda Tears of the Kingdom', 'Collector Edition', '1.2.1', '1', 'SpidermanSD.jpg'),
(18, 'Doom Eternal', 'Deluxe Edition', '6.66', '2', 'SBF.jpg'),
(19, 'Persona 5 Royal', 'Standard Edition', '1.04', '2', 'Skate3.jpg'),
(20, 'Minecraft', 'Java & Bedrock', '1.21', '15', 'ZeldaWW.jpg'),
(21, 'Portal 2', 'Base Game', '2.0', '1', 'Uncharted3.jpg'),
(22, 'Left 4 Dead 2', 'The Last Stand', '2.2.3', '3', 'GOW.jpg'),
(23, 'Terraria', 'Labor of Love', '1.4.4', '4', 'RERequiem.jpg'),
(24, 'Cuphead', 'The Delicious Last Course', '1.3.4', '2', 'TombRaiderR.jpg'),
(25, 'Sekiro', 'GOTY Edition', '1.06', '2', 'SonicMania.jpg');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `empleados`
--

CREATE TABLE `empleados` (
  `id_empleado` int(11) NOT NULL,
  `nombre` text NOT NULL,
  `edad` int(2) NOT NULL,
  `puesto` text NOT NULL,
  `horario` text NOT NULL,
  `foto` varchar(255) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `empleados`
--

INSERT INTO `empleados` (`id_empleado`, `nombre`, `edad`, `puesto`, `horario`, `foto`) VALUES
(1, 'Carlos Hernández', 28, 'Gerente', '08:00 - 16:00', 'random-person1.jpg'),
(3, 'Sofía Martínez', 25, 'Cajera', '09:00 - 17:00', 'random-person2.jpg'),
(4, 'Diego Pérez', 31, 'Soporte Técnico', '10:00 - 18:00', 'random-person3.jpg'),
(5, 'Valeria Torres', 27, 'Almacenista', '08:00 - 16:00', 'random-person4.jpg'),
(7, 'Luis Flores', 29, 'Vendedor', '14:00 - 22:00', 'random-person5.jpg'),
(8, 'Fernanda Morales', 24, 'Atención al Cliente', '09:00 - 17:00', 'random-person6.jpg'),
(9, 'Jorge Ortiz', 35, 'Supervisor', '12:00 - 20:00', 'random-person7.jpg'),
(10, 'Andrea Castillo', 26, 'Cajera', '14:00 - 22:00', 'random-person8.jpg'),
(11, 'Miguel Rojas', 33, 'Técnico en Consolas', '10:00 - 18:00', 'random-person9.jpg'),
(12, 'Paola Navarro', 23, 'Vendedor', '08:00 - 16:00', 'random-person10.jpg'),
(13, 'Kevin Domínguez', 30, 'Encargado de Inventario', '07:00 - 15:00', 'random-person11.jpg'),
(14, 'Daniela Vázquez', 28, 'Marketing', '09:00 - 17:00', 'random-person12.jpg'),
(15, 'Alejandro Jiménez', 34, 'Subgerente', '13:00 - 21:00', 'random-person13.jpg'),
(16, 'Camila Medina', 22, 'Cajera', '10:00 - 18:00', 'random-person14.jpg'),
(17, 'Sebastián Guerrero', 27, 'Soporte Técnico', '14:00 - 22:00', 'random-person15.jpg'),
(18, 'Natalia Estrada', 25, 'Vendedor', '11:00 - 19:00', 'random-person17.jpg'),
(19, 'Ricardo Cortés', 36, 'Seguridad', '08:00 - 16:00', 'random-person18.jpg'),
(20, 'Mariana Ramos', 29, 'Contabilidad', '09:00 - 17:00', 'random-person19.jpg'),
(21, 'Eduardo Molina', 31, 'Almacenista', '13:00 - 21:00', 'random-person20.jpg'),
(22, 'Ximena Suárez', 24, 'Atención al Cliente', '12:00 - 20:00', 'random-person21.jpg'),
(23, 'Ángel Chávez', 28, 'Vendedor', '14:00 - 22:00', 'random-person22.jpg'),
(24, 'Regina Salazar', 26, 'Diseñadora', '09:00 - 17:00', 'random-person23.jpg'),
(25, 'Héctor Mendoza', 32, 'Repartidor', '10:00 - 18:00', 'random-person24.jpg');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `facturas`
--

CREATE TABLE `facturas` (
  `id_factura` int(3) NOT NULL,
  `fecha` varchar(50) NOT NULL,
  `total` varchar(50) NOT NULL,
  `subtotal` varchar(50) NOT NULL,
  `iva` varchar(50) NOT NULL,
  `descuento` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `facturas`
--

INSERT INTO `facturas` (`id_factura`, `fecha`, `total`, `subtotal`, `iva`, `descuento`) VALUES
(1, '22/10/2026', '508$', '525$', '0.10', '0.15'),
(2, '23/10/2026', '116$', '100$', '0.16', '0.00'),
(3, '24/10/2026', '232$', '200$', '0.16', '0.00'),
(4, '25/10/2026', '313.20$', '300$', '0.16', '0.10'),
(5, '26/10/2026', '58$', '50$', '0.16', '0.00'),
(6, '27/10/2026', '464$', '400$', '0.16', '0.00'),
(7, '28/10/2026', '174$', '150$', '0.16', '0.00'),
(8, '29/10/2026', '522$', '500$', '0.16', '0.10'),
(9, '30/10/2026', '92.80$', '80$', '0.16', '0.00'),
(10, '31/10/2026', '696$', '600$', '0.16', '0.00'),
(11, '01/11/2026', '139.20$', '120$', '0.16', '0.00'),
(12, '02/11/2026', '261$', '250$', '0.16', '0.10'),
(13, '03/11/2026', '406$', '350$', '0.16', '0.00'),
(14, '04/11/2026', '81.20$', '70$', '0.16', '0.00'),
(15, '05/11/2026', '580$', '500$', '0.16', '0.00'),
(16, '06/11/2026', '197.20$', '170$', '0.16', '0.00'),
(17, '07/11/2026', '348$', '300$', '0.16', '0.00'),
(18, '08/11/2026', '104.40$', '90$', '0.16', '0.00'),
(19, '09/11/2026', '487.20$', '420$', '0.16', '0.00'),
(20, '10/11/2026', '150.80$', '130$', '0.16', '0.00'),
(21, '11/11/2026', '290$', '250$', '0.16', '0.00'),
(22, '12/11/2026', '638$', '550$', '0.16', '0.00'),
(23, '13/11/2026', '110.20$', '95$', '0.16', '0.00'),
(24, '14/11/2026', '371.20$', '320$', '0.16', '0.00'),
(25, '15/11/2026', '208.80$', '180$', '0.16', '0.00');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `generos`
--

CREATE TABLE `generos` (
  `IDGenero` int(11) NOT NULL,
  `Nombre` text NOT NULL,
  `Edad_Minima` int(100) NOT NULL,
  `Letra` varchar(100) NOT NULL,
  `Descripcion` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `generos`
--

INSERT INTO `generos` (`IDGenero`, `Nombre`, `Edad_Minima`, `Letra`, `Descripcion`) VALUES
(1, 'Aventura', 7, 'AA', 'Exploración de mundos y resolución de acertijos'),
(2, 'Acción', 13, 'B', 'Combate dinámico y reflejos rápidos'),
(3, 'RPG', 10, 'C', 'Roleplay'),
(4, 'Plataformas', 5, 'A', 'Saltos y obstáculos entre niveles'),
(5, 'Terror', 15, 'B', 'Juegos de horror'),
(6, 'FPS', 16, 'B', 'Juegos de disparos en primera persona'),
(7, 'Deportes', 10, 'AA', 'Juegos deportivos'),
(8, 'Educativo', 5, 'A', 'Juegos orientados a la educacion'),
(9, 'Carreras', 5, 'A', 'Competencias de velocidad en vehículos'),
(10, 'Estrategia', 10, 'AA', 'Planificación táctica y gestión de recursos'),
(11, 'Simulación', 7, 'AA', 'Recreación realista de actividades o mundos'),
(12, 'Peleas', 13, 'B', 'Combate cuerpo a cuerpo entre personajes'),
(13, 'Musical', 5, 'A', 'Juegos basados en ritmo y melodías'),
(14, 'Puzzle', 5, 'A', 'Rompecabezas y lógica mental'),
(15, 'Mundo Abierto', 15, 'B15', 'Exploración libre en mapas extensos'),
(16, 'Supervivencia', 15, 'B15', 'Recolección y gestión para sobrevivir'),
(17, 'Sigilo', 15, 'B15', 'Infiltración sin ser detectado'),
(18, 'Metroidvania', 10, 'AA', 'Exploración interconectada con habilidades'),
(19, 'Roguelike', 12, 'B', 'Niveles procedurales y muerte permanente'),
(20, 'Sandbox', 7, 'AA', 'Creatividad y construcción libre'),
(21, 'Novela Visual', 13, 'B', 'Narrativa interactiva ilustrada'),
(22, 'MOBA', 12, 'B', 'Arena de batalla multijugador en línea'),
(23, 'Battle Royale', 13, 'B', 'Último jugador o equipo en pie'),
(24, 'MMORPG', 13, 'B', 'Rol multijugador masivo en línea'),
(25, 'Arcade', 5, 'A', 'Partidas rápidas de puntuación clásica');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `juegos`
--

CREATE TABLE `juegos` (
  `id_juego` int(11) NOT NULL,
  `nombre` text NOT NULL,
  `id_clasificacion` text NOT NULL,
  `genero` text NOT NULL,
  `descripcion` text NOT NULL,
  `requisitos_sistema` text NOT NULL,
  `precio` float(5,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `juegos`
--

INSERT INTO `juegos` (`id_juego`, `nombre`, `id_clasificacion`, `genero`, `descripcion`, `requisitos_sistema`, `precio`) VALUES
(1, 'Minecraft', 'AA', 'Sandbox', 'Construye y explora mundos infinitos hechos de bloques', 'Windows 10, 4 GB RAM, Intel Core i3, 4 GB almacenamiento', 29.99),
(2, 'The Witcher 3', 'C', 'RPG', 'Caza monstruos en un mundo de fantasía oscura como Geralt de Rivia', 'Windows 10 64-bit, 8 GB RAM, GTX 1060, 50 GB SSD', 39.99),
(3, 'GTA 67', 'CC', 'RPG', 'Juego de rol en mundo abierto ambientado en Florida', '• Sistema operativo: Windows 11 de 64 bits• Procesador (CPU): Intel Core i7-12700K / AMD Ryzen 7 5800X• Tarjeta gráfica (GPU): NVIDIA GeForce RTX 3080 / AMD Radeon RX 6800 XT (12 GB o más de VRAM)• Memoria RAM: 16 GB o 32 GB (muy recomendado para evitar cuellos de botella en zonas urbanas)• Almacenamiento: Disco SSD NVMe con 150–200 GB libres', 93.00),
(4, 'Portal 2', 'AA', 'Puzzle', 'Resuelve acertijos físicos utilizando una pistola de portales', 'Windows 7/10, 2 GB RAM, Gráficos compatibles con DirectX 9, 8 GB espacio', 9.99),
(5, 'FNAF', 'BB', 'terror', 'Encarna al guardia de seguridad de Five Nights At Freddy´s para sobrevivir noche con noche', '• Sistema operativo: Windows XP, Vista, Windows 7 o superior.\r\n• Procesador (CPU): Intel Pentium 4 a 2 GHz o AMD Athlon / equivalente.\r\n• Memoria RAM: 1 GB de RAM.\r\n• Tarjeta gráfica (GPU): 1 GB de memoria de vídeo.\r\n• DirectX: Versión 9.0.\r\n• Almacenamiento: 250 MB de espacio libre.', 999.99),
(6, 'Pokemon', 'AA', 'RPG', 'se un entrenador pokemon y captura a cuantos mas mejor', '• Sistema operativo: Windows 10 u macOS (64 bits)\r\n• Procesador: Intel Core 2 Duo (2.2 GHz) / AMD Athlon 64 X2 (2.6 GHz) o superior\r\n• Memoria RAM: 4 GB de RAM\r\n• Almacenamiento: 3 GB de espacio libre en disco\r\n• Tarjeta gráfica: NVIDIA GeForce 240 GT / ATI Radeon HD 4850 o superior', 999.99),
(7, 'supermariomon', 'BB', 'RPG', 'el pokemon pero con personajes de mario', '• Juego base: Una ROM de Pokémon Emerald (GBA).\r\n• Parcheador: Herramienta FLIPS (Lunar IPS) para aplicar el archivo', 999.99),
(8, 'Cornite', 'B', 'FPS', 'Batete en batalla con otros jugadores en una isla donde solo uno de los 100 que llegan sale.', '• Sistema operativo: Windows 10 o Windows 11 de 64 bits\r\n• Procesador: Intel Core i3-3225 (3.3 GHz) o equivalente\r\n• Memoria RAM: 8 GB de RAM\r\n• Tarjeta gráfica: Intel HD 4000 o AMD Radeon Vega 8\r\n• Almacenamiento: Unidad de estado sólido (SSD recomendada)', 32.00),
(9, 'Elden Ring', 'C', 'RPG', 'Explora las Tierras Intermedias y conviértete en el Señor del Círculo', 'Windows 10/11, 12 GB RAM, GTX 1060 3GB, 60 GB almacenamiento', 59.99),
(10, 'Hollow Knight', 'AA', 'Metroidvania', 'Aventúrate en el reino subterráneo de insectos de Hallownest', 'Windows 10, 4 GB RAM, GeForce 9800GTX+, 9 GB espacio', 14.99),
(11, 'Cyberpunk 2077', 'C', 'RPG', 'Sobrevive como mercenario en la megalópolis futurista de Night City', 'Windows 10 64-bit, 12 GB RAM, GTX 1060 6GB, 70 GB SSD', 59.99),
(12, 'Stardew Valley', 'A', 'Simulación', 'Hereda la vieja granja de tu abuelo y comienza una nueva vida', 'Windows Vista o superior, 2 GB RAM, 500 MB almacenamiento', 14.99),
(13, 'Terraria', 'AA', 'Sandbox', 'Excava, lucha, explora y construye en un mundo 2D lleno de acción', 'Windows 7/10, 2.5 GB RAM, 200 MB almacenamiento', 9.99),
(14, 'Doom Eternal', 'C', 'FPS', 'Enfréntate a las legiones del infierno como el Doom Slayer', 'Windows 10 64-bit, 8 GB RAM, GTX 1050Ti, 80 GB almacenamiento', 39.99),
(15, 'Cuphead', 'AA', 'Plataformas', 'Juego clásico de acción y disparos inspirado en caricaturas de los años 30', 'Windows 7/10, 3 GB RAM, Intel Core2 Duo E8400, 4 GB espacio', 19.99),
(16, 'Red Dead Redemption 2', 'C', 'Mundo Abierto', 'Vive la historia de Arthur Morgan y la banda de Van der Linde en 1899', 'Windows 10, 12 GB RAM, GTX 1060 6GB, 150 GB almacenamiento', 59.99),
(17, 'Left 4 Dead 2', 'C', 'FPS', 'Sobrevive al apocalipsis zombi cooperando con otros 3 supervivientes', 'Windows 7/10, 2 GB RAM, 13 GB almacenamiento', 9.99),
(18, 'Resident Evil 4 Remake', 'C', 'Terror', 'Rescata a la hija del presidente en un pueblo europeo hostil', 'Windows 10 64-bit, 8 GB RAM, GTX 1050 Ti, 67 GB almacenamiento', 49.99),
(19, 'Rocket League', 'A', 'Deportes', 'Fútbol de alto octanaje con autos propulsados por cohetes', 'Windows 7/10, 4 GB RAM, NVIDIA GeForce 760, 20 GB espacio', 19.99),
(20, 'Celeste', 'AA', 'Plataformas', 'Ayuda a Madeline a sobrevivir a sus demonios internos en la montaña Celeste', 'Windows 7 o superior, 2 GB RAM, 1200 MB almacenamiento', 19.99),
(21, 'God of War', 'C', 'Acción', 'Kratos y su hijo Atreus viajan por los reinos de la mitología nórdica', 'Windows 10 64-bit, 8 GB RAM, GTX 960, 70 GB almacenamiento', 49.99),
(22, 'Hades', 'B', 'Roguelike', 'Desafía al dios de los muertos mientras escapas del Inframundo', 'Windows 7 SP1, 4 GB RAM, 15 GB almacenamiento', 24.99),
(23, 'Among Us', 'AA', 'Estrategia', 'Prepara tu nave espacial mientras descubres al impostor en la tripulación', 'Windows 10, 1 GB RAM, 250 MB almacenamiento', 4.99),
(24, 'Sekiro Shadows Die Twice', 'C', 'Acción', 'Toma venganza y restaura tu honor en el Japón de la era Sengoku', 'Windows 7/10 64-bit, 4 GB RAM, GTX 760, 25 GB espacio', 59.99),
(25, 'Undertale', 'AA', 'RPG', 'Un RPG donde nadie tiene que salir herido si no quieres', 'Windows XP/7/10, 2 GB RAM, 200 MB almacenamiento', 9.99);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `licencias`
--

CREATE TABLE `licencias` (
  `codigo_licencia` int(11) NOT NULL,
  `juego_licencia` varchar(150) NOT NULL,
  `propietario_licencia` int(40) NOT NULL,
  `empresa_licencia` varchar(100) NOT NULL,
  `imagen` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `licencias`
--

INSERT INTO `licencias` (`codigo_licencia`, `juego_licencia`, `propietario_licencia`, `empresa_licencia`, `imagen`) VALUES
(1, 'Call of Freddie: Chava Warfare 3', 3, 'Activision111', 'BioShock_cover.jpg'),
(2, 'Friday Night Freddie: Joseo Week', 654, 'Yo', 'BioShock2.png'),
(3, 'sdfhg', 0, 'asdf', 'BioShockInfinite.jpg'),
(4, 'egdsfg', 555, '13', 'bRC.jpg'),
(5, 'asdf', 0, 'asfd', 'CastleCrashers.png'),
(6, 'Halo Infinite', 101, 'Xbox Game Studios', 'HaloReach.jpg'),
(7, 'Jet Set Radio', 102, 'Sega', 'JetSetRadio.jpg'),
(8, 'Terraria', 103, 'Re-Logic', 'terraria.jpg'),
(9, 'Cyberpunk 2077', 104, 'CD Projekt Red', 'GTAVI.jpg'),
(10, 'The Witcher 3', 105, 'CD Projekt Red', 'Hollow_Knight_2026_cover_art.jpg'),
(11, 'Grand Theft Auto V', 106, 'Rockstar Games', 'GTAV.jpg'),
(12, 'Red Dead Redemption 2', 107, 'Rockstar Games', 'Hell_Yeah!_cover_art.png'),
(13, 'Super Mario Odyssey', 108, 'Nintendo', 'JetSetRadioFuturebox.jpg'),
(14, 'Zelda Breath of the Wild', 109, 'Nintendo', 'CastleMiner_Coverart.jpg'),
(15, 'God of War Ragnarok', 110, 'Sony Interactive', 'Hollow_Knight_2026_cover_art.jpg'),
(16, 'Spider-Man Remastered', 111, 'Insomniac Games', 'hyperfunk.jpg'),
(17, 'Resident Evil Village', 112, 'Capcom', 'CrueltySquad.jpg'),
(18, 'Geometry Dash', 113, 'Robtop', 'GeometryDash.jpg'),
(19, 'Final Fantasy VII Remake', 114, 'Square Enix', 'Guacamelee!_STCE_box_art.jpg'),
(20, 'NieR Automata', 115, 'Square Enix', 'Mouse.jpg'),
(21, 'System Shock', 116, '2k Games', 'SystemShock.jpg'),
(22, 'System Shock 2', 117, '2k Games', 'SystemShock2.jpg'),
(23, 'Half-Life Alyx', 118, 'Valve Corporation', 'MarioKart8.jpg'),
(24, 'Portal 2', 119, 'Valve Corporation', 'CastleMinerZ.jpg'),
(25, 'Hollow Knight', 120, 'Team Cherry', 'fortnite.jpg');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `metodos_depago`
--

CREATE TABLE `metodos_depago` (
  `id_metodo_pago` int(2) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `tipo` varchar(50) NOT NULL,
  `descripcion` text NOT NULL,
  `estado` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `metodos_depago`
--

INSERT INTO `metodos_depago` (`id_metodo_pago`, `nombre`, `tipo`, `descripcion`, `estado`) VALUES
(1, 'Tarjeta', 'Electronico', 'Pues un metodo de pago por tarjeta que mas quieres saber', 'Permitido'),
(2, 'Cheque', 'Efectivo', 'Pues pagas con un papelito hijo mio', 'Permitido'),
(3, 'billetes', 'Efectivo', 'Pues pagas con billetitos como los del monopoly', 'No permitido'),
(4, '1', '111', '12', '12'),
(5, 'PayPal', 'Electronico', 'Pago rápido mediante cuenta digital PayPal', 'Permitido'),
(6, 'Transferencia SPEI', 'Bancario', 'Transferencia interbancaria inmediata', 'Permitido'),
(7, 'OXXO Pay', 'Efectivo', 'Pago en efectivo en tiendas de conveniencia con referencia', 'Permitido'),
(8, 'Tarjeta de Débito Visa', 'Electronico', 'Cargo directo a cuenta bancaria Visa', 'Permitido'),
(9, 'Tarjeta de Crédito Mastercard', 'Electronico', 'Pago a meses o contado con Mastercard', 'Permitido'),
(10, 'American Express', 'Electronico', 'Tarjeta de crédito internacional Amex', 'Permitido'),
(11, 'Apple Pay', 'Digital', 'Pago sin contacto desde dispositivos Apple', 'Permitido'),
(12, 'Google Pay', 'Digital', 'Billetera digital vinculada a cuenta Google', 'Permitido'),
(13, 'Mercado Pago', 'Electronico', 'Saldo o tarjetas mediante plataforma Mercado Pago', 'Permitido'),
(14, 'Tarjeta Regalo 404', 'Prepago', 'Código canjeable por saldo en la tienda 404', 'Permitido'),
(15, 'Paysafecard', 'Prepago', 'PIN prepagado de 16 dígitos sin cuenta bancaria', 'Permitido'),
(16, 'Depósito Ventanilla', 'Bancario', 'Depósito directo en sucursal bancaria', 'Permitido'),
(17, 'Criptomonedas USDT', 'Cripto', 'Pago con stablecoin en red TRC20', 'No permitido'),
(18, 'Bitcoin', 'Cripto', 'Pago descentralizado mediante red BTC', 'No permitido'),
(19, '7-Eleven Pay', 'Efectivo', 'Pago en caja presentando código de barras', 'Permitido'),
(20, 'Kueski Pay', 'Credito', 'Compra ahora y paga en quincenas sin tarjeta', 'Permitido'),
(21, 'Aplazo', 'Credito', 'Pagos diferidos en plazos quincenales', 'Permitido'),
(22, 'Saldo Cartera 404', 'Interno', 'Crédito acumulado por reembolsos en la cuenta', 'Permitido'),
(23, 'Vales de Despensa', 'Tarjeta', 'Tarjetas electrónicas de prestaciones', 'No permitido'),
(24, 'Western Union', 'Transferencia', 'Envío internacional de dinero en efectivo', 'No permitido'),
(56, 'asdfs', 'asdfs', 'asdfs', 'asdfs');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pedidos`
--

CREATE TABLE `pedidos` (
  `IDPedido` int(11) NOT NULL,
  `Fecha` date NOT NULL,
  `Nombre_usuario` text NOT NULL,
  `Importe` float NOT NULL,
  `Objeto_adquirido` text NOT NULL,
  `impuestos` float NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `pedidos`
--

INSERT INTO `pedidos` (`IDPedido`, `Fecha`, `Nombre_usuario`, `Importe`, `Objeto_adquirido`, `impuestos`) VALUES
(1, '2026-10-14', 'Doraemon Jackson', 1499.67, 'No se que se robo la neta', 16),
(2, '2067-10-11', 'CorniteReaper67', 974.99, 'Unos bi bacs lol', 16),
(3, '2026-10-31', 'Ranalan', 5421.98, 'Peluche tamano real de Phoenguin', 16),
(4, '2027-02-17', 'Barrarian', 999.87, 'Juego de mesa tematizado', 16),
(5, '2067-04-23', 'Freddingle', 885.9, 'El jeilo 3 ou ma gad', 16),
(6, '2026-10-25', 'Rompepantallas677', 9, 'Chicle ', 16),
(7, '2026-11-01', 'CharlieGamer99', 599, 'Elden Ring Edición Estándar', 16),
(8, '2026-11-02', 'SofiPlayz', 299.5, 'Minecraft Java & Bedrock', 16),
(9, '2026-11-03', 'MateoPro_MX', 1199, 'Cyberpunk 2077 Ultimate', 16),
(10, '2026-11-04', 'ValeQueen404', 180, 'Hollow Knight', 16),
(11, '2026-11-05', 'DiegoShadow', 899, 'Red Dead Redemption 2', 16),
(12, '2026-11-06', 'FerNyanCat', 179, 'Stardew Valley', 16),
(13, '2026-11-07', 'LuisMasterChief', 799, 'Halo Infinite Campaña', 16),
(14, '2026-11-08', 'AndyPixel', 240, 'Celeste', 16),
(15, '2026-11-09', 'JorgeSpeedrun', 350, 'Portal 2 Pack', 16),
(16, '2026-11-10', 'CamiStarlight', 450, 'Cuphead + DLC', 16),
(17, '2026-11-11', 'MigueDarkSouls', 950, 'Sekiro Shadows Die Twice', 16),
(18, '2026-11-12', 'PaoKawaii', 120, 'Undertale', 16),
(19, '2026-11-13', 'KevinNoobSlayer', 640, 'Doom Eternal Deluxe', 16),
(20, '2026-11-14', 'DaniRetro', 130, 'Terraria', 16),
(21, '2026-11-15', 'AlexZeldaFan', 1299, 'Zelda Tears of the Kingdom', 16),
(22, '2026-11-16', 'NatiCraft', 320, 'Pase de Batalla Temporada 5', 16),
(23, '2026-11-17', 'RickyRocket', 250, 'Créditos Rocket League', 16),
(24, '2026-11-18', 'MariSunshine', 850, 'God of War PC', 16),
(25, '2026-11-19', 'SebasNinja', 499, 'Hades II Acceso Anticipado', 16);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `plataformas`
--

CREATE TABLE `plataformas` (
  `id_plataforma` int(11) NOT NULL,
  `tipo_plataforma` varchar(20) NOT NULL,
  `nombre_plataforma` varchar(50) NOT NULL,
  `encargado_plataforma` varchar(100) NOT NULL,
  `imagen` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `plataformas`
--

INSERT INTO `plataformas` (`id_plataforma`, `tipo_plataforma`, `nombre_plataforma`, `encargado_plataforma`, `imagen`) VALUES
(1, 'PC', 'Windows', 'Microsoft', 'WindowsStore.png'),
(2, 'PC', 'Linux', 'Linux Foundation', 'linux.jpg'),
(5, 'PC', 'MacOS', 'Apple', 'appstore.jpg'),
(6, 'Consola', 'Nintendo Switch', 'Nintendo', 'switch.png'),
(7, 'PC', 'MichelleOS', 'Michelle', 'epic.png'),
(8, 'PC', 'Steam', 'Valve Corporation', ''),
(9, 'PC', 'GOG Galaxy', 'CD Projekt', ''),
(10, 'PC', 'EA App', 'Electronic Arts', ''),
(11, 'PC', 'Ubisoft Connect', 'Ubisoft', ''),
(12, 'PC', 'Battle.net', 'Blizzard Entertainment', ''),
(13, 'PC', 'Rockstar Launcher', 'Rockstar Games', ''),
(14, 'Consola', 'PlayStation 5', 'Sony Interactive', ''),
(15, 'Consola', 'PlayStation 4', 'Sony Interactive', ''),
(16, 'Consola', 'Xbox Series X|S', 'Microsoft Gaming', ''),
(17, 'Consola', 'Xbox One', 'Microsoft Gaming', ''),
(18, 'Portátil', 'Steam Deck', 'Valve Corporation', ''),
(19, 'Portátil', 'ROG Ally', 'ASUS', ''),
(20, 'Móvil', 'Android Google Play', 'Google', ''),
(21, 'Móvil', 'iOS App Store', 'Apple', ''),
(22, 'Nube', 'GeForce NOW', 'NVIDIA', ''),
(23, 'Nube', 'Xbox Cloud Gaming', 'Microsoft', ''),
(24, 'VR', 'Meta Quest', 'Meta Platforms', ''),
(25, 'PC', 'Itch.io', 'Leaf Corcoran', '');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `requisitos_sistemaoperativo`
--

CREATE TABLE `requisitos_sistemaoperativo` (
  `id_categoria_sistema_operativo` int(3) NOT NULL,
  `juegos_windows` int(2) NOT NULL,
  `juegos_macOS` int(2) NOT NULL,
  `juegos_linux` int(2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `requisitos_sistemaoperativo`
--

INSERT INTO `requisitos_sistemaoperativo` (`id_categoria_sistema_operativo`, `juegos_windows`, `juegos_macOS`, `juegos_linux`) VALUES
(1, 50, 12, 18),
(2, 65, 20, 25),
(3, 40, 10, 15),
(4, 80, 30, 35),
(5, 25, 5, 8),
(6, 90, 40, 45),
(7, 30, 15, 12),
(8, 55, 22, 20),
(9, 70, 28, 30),
(10, 45, 18, 16),
(11, 85, 35, 38),
(12, 20, 8, 10),
(13, 60, 24, 22),
(14, 75, 32, 28),
(15, 35, 14, 11),
(16, 95, 42, 48),
(17, 15, 4, 6),
(18, 48, 19, 17),
(19, 68, 26, 24),
(20, 52, 21, 19),
(21, 78, 33, 31),
(22, 33, 11, 13),
(23, 88, 38, 40),
(24, 42, 16, 14),
(25, 62, 25, 27);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id_usuarios` int(11) NOT NULL,
  `nombre` text NOT NULL,
  `edad` int(3) NOT NULL,
  `genero` text NOT NULL,
  `username` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id_usuarios`, `nombre`, `edad`, `genero`, `username`) VALUES
(1, 'daniel', 7, 'hombre', 'hombredeacero'),
(2, 'ALANAN', 81, 'prefiero no decirle', 'xXLaloGarzaXx'),
(3, '', 0, '', ''),
(4, '', 0, '', ''),
(5, 'Carlos Mendoza', 22, 'hombre', 'CharlieGamer99'),
(6, 'Sofía Ramírez', 19, 'mujer', 'SofiPlayz'),
(7, 'Mateo López', 25, 'hombre', 'MateoPro_MX'),
(8, 'Valeria Torres', 21, 'mujer', 'ValeQueen404'),
(9, 'Diego Hernández', 28, 'hombre', 'DiegoShadow'),
(10, 'Fernanda Cruz', 17, 'mujer', 'FerNyanCat'),
(11, 'Luis Morales', 30, 'hombre', 'LuisMasterChief'),
(12, 'Andrea Castillo', 24, 'mujer', 'AndyPixel'),
(13, 'Jorge Ortiz', 20, 'hombre', 'JorgeSpeedrun'),
(14, 'Camila Reyes', 18, 'mujer', 'CamiStarlight'),
(15, 'Miguel Rojas', 27, 'hombre', 'MigueDarkSouls'),
(16, 'Paola Navarro', 23, 'mujer', 'PaoKawaii'),
(17, 'Kevin Domínguez', 16, 'hombre', 'KevinNoobSlayer'),
(18, 'Daniela Vázquez', 29, 'mujer', 'DaniRetro'),
(19, 'Alejandro Jiménez', 32, 'hombre', 'AlexZeldaFan'),
(20, 'Natalia Estrada', 20, 'mujer', 'NatiCraft'),
(21, 'Ricardo Cortés', 26, 'hombre', 'RickyRocket'),
(22, 'Mariana Ramos', 22, 'mujer', 'MariSunshine'),
(23, 'Sebastián Guerrero', 19, 'hombre', 'SebasNinja'),
(24, 'Ximena Suárez', 21, 'prefiero no decirle', 'XimeGhost'),
(25, 'Ángel Chávez', 24, 'hombre', 'AngelCyberpunk');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `alumnos`
--
ALTER TABLE `alumnos`
  ADD PRIMARY KEY (`IDAlumno`);

--
-- Indices de la tabla `bibliotecaspersonales`
--
ALTER TABLE `bibliotecaspersonales`
  ADD PRIMARY KEY (`id_biblioteca`);

--
-- Indices de la tabla `carrito_compras`
--
ALTER TABLE `carrito_compras`
  ADD PRIMARY KEY (`id_carrito`);

--
-- Indices de la tabla `clasificaciones_edad`
--
ALTER TABLE `clasificaciones_edad`
  ADD PRIMARY KEY (`id_clasificacion`);

--
-- Indices de la tabla `compras`
--
ALTER TABLE `compras`
  ADD PRIMARY KEY (`id_compra`);

--
-- Indices de la tabla `departamentos`
--
ALTER TABLE `departamentos`
  ADD PRIMARY KEY (`codigo_departamento`);

--
-- Indices de la tabla `desarrolladores`
--
ALTER TABLE `desarrolladores`
  ADD PRIMARY KEY (`id_desarrollador`);

--
-- Indices de la tabla `ediciones_juego`
--
ALTER TABLE `ediciones_juego`
  ADD PRIMARY KEY (`id_edicion`);

--
-- Indices de la tabla `empleados`
--
ALTER TABLE `empleados`
  ADD PRIMARY KEY (`id_empleado`);

--
-- Indices de la tabla `facturas`
--
ALTER TABLE `facturas`
  ADD PRIMARY KEY (`id_factura`);

--
-- Indices de la tabla `generos`
--
ALTER TABLE `generos`
  ADD PRIMARY KEY (`IDGenero`);

--
-- Indices de la tabla `juegos`
--
ALTER TABLE `juegos`
  ADD PRIMARY KEY (`id_juego`);

--
-- Indices de la tabla `licencias`
--
ALTER TABLE `licencias`
  ADD PRIMARY KEY (`codigo_licencia`);

--
-- Indices de la tabla `metodos_depago`
--
ALTER TABLE `metodos_depago`
  ADD PRIMARY KEY (`id_metodo_pago`);

--
-- Indices de la tabla `pedidos`
--
ALTER TABLE `pedidos`
  ADD PRIMARY KEY (`IDPedido`);

--
-- Indices de la tabla `plataformas`
--
ALTER TABLE `plataformas`
  ADD PRIMARY KEY (`id_plataforma`);

--
-- Indices de la tabla `requisitos_sistemaoperativo`
--
ALTER TABLE `requisitos_sistemaoperativo`
  ADD PRIMARY KEY (`id_categoria_sistema_operativo`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id_usuarios`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `alumnos`
--
ALTER TABLE `alumnos`
  MODIFY `IDAlumno` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT de la tabla `bibliotecaspersonales`
--
ALTER TABLE `bibliotecaspersonales`
  MODIFY `id_biblioteca` int(6) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT de la tabla `carrito_compras`
--
ALTER TABLE `carrito_compras`
  MODIFY `id_carrito` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT de la tabla `clasificaciones_edad`
--
ALTER TABLE `clasificaciones_edad`
  MODIFY `id_clasificacion` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT de la tabla `compras`
--
ALTER TABLE `compras`
  MODIFY `id_compra` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT de la tabla `departamentos`
--
ALTER TABLE `departamentos`
  MODIFY `codigo_departamento` int(3) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT de la tabla `desarrolladores`
--
ALTER TABLE `desarrolladores`
  MODIFY `id_desarrollador` int(12) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT de la tabla `ediciones_juego`
--
ALTER TABLE `ediciones_juego`
  MODIFY `id_edicion` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT de la tabla `empleados`
--
ALTER TABLE `empleados`
  MODIFY `id_empleado` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT de la tabla `facturas`
--
ALTER TABLE `facturas`
  MODIFY `id_factura` int(3) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT de la tabla `generos`
--
ALTER TABLE `generos`
  MODIFY `IDGenero` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT de la tabla `juegos`
--
ALTER TABLE `juegos`
  MODIFY `id_juego` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT de la tabla `licencias`
--
ALTER TABLE `licencias`
  MODIFY `codigo_licencia` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT de la tabla `metodos_depago`
--
ALTER TABLE `metodos_depago`
  MODIFY `id_metodo_pago` int(2) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=57;

--
-- AUTO_INCREMENT de la tabla `pedidos`
--
ALTER TABLE `pedidos`
  MODIFY `IDPedido` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT de la tabla `plataformas`
--
ALTER TABLE `plataformas`
  MODIFY `id_plataforma` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id_usuarios` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
