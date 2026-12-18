-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 18-12-2026 a las 17:37:50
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
-- Base de datos: `propiel2`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `citas`
--

CREATE TABLE `citas` (
  `id` int(11) NOT NULL,
  `id_paciente` int(11) NOT NULL,
  `id_especialista` int(11) NOT NULL,
  `fecha` datetime NOT NULL,
  `motivo` text NOT NULL,
  `estado` enum('Pendiente','Confirmada','Rechazada','Reprogramada','Completada','Cancelada') NOT NULL DEFAULT 'Pendiente',
  `observaciones` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `citas`
--

INSERT INTO `citas` (`id`, `id_paciente`, `id_especialista`, `fecha`, `motivo`, `estado`, `observaciones`) VALUES
(1, 1, 1, '2026-11-20 10:00:00', 'Dolor en el pie derecho', 'Confirmada', 'Primera vez que visita al podólogo..'),
(2, 2, 2, '2026-11-21 15:30:00', 'Revisión de lunar', 'Confirmada', 'El lunar ha crecido un poco'),
(3, 4, 1, '2026-11-30 08:30:00', 'uña encarnada', 'Reprogramada', 'uña encarnada\r\n'),
(4, 4, 1, '2026-12-12 08:30:00', 'limpieza rutinaria', 'Pendiente', NULL),
(5, 4, 1, '2026-12-12 08:30:00', 'limpieza rutinaria', 'Pendiente', NULL),
(6, 4, 1, '2026-12-12 08:30:00', 'limpieza rutinaria', 'Pendiente', NULL),
(7, 4, 1, '2026-12-12 08:30:00', 'limpieza rutinaria', 'Pendiente', NULL),
(8, 4, 1, '2026-12-19 00:06:00', 'dolor de uña', 'Confirmada', 'le duele el dedo del pie por uña enterrada '),
(9, 4, 1, '2027-03-08 08:30:00', 'dolor en el dedo', 'Pendiente', NULL),
(10, 4, 1, '2026-12-19 08:30:00', 'limpieza', 'Pendiente', NULL),
(11, 4, 1, '2026-12-18 08:30:00', 'cayos', 'Pendiente', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `especialistas`
--

CREATE TABLE `especialistas` (
  `id` int(11) NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `especialidad` enum('Podologo','Dermatologo','Tamizologo') NOT NULL,
  `cedula` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `especialistas`
--

INSERT INTO `especialistas` (`id`, `nombre`, `email`, `password`, `especialidad`, `cedula`) VALUES
(1, 'Dr. Juan Lopez', 'juan@test.com', '$2y$10$Fe3rGNY13Xz9i5ntdqCF3.bbNbO3RszYgIwcpaaa44gXAVvX5sHey', 'Podologo', 'POD12345678'),
(2, 'Dra. Ana Ruiz', 'ana@test.com', '$2y$10$Fe3rGNY13Xz9i5ntdqCF3.bbNbO3RszYgIwcpaaa44gXAVvX5sHey', 'Dermatologo', 'DER12345678'),
(3, 'Dr. Miguel Torres', 'miguel@test.com', '$2y$10$Fe3rGNY13Xz9i5ntdqCF3.bbNbO3RszYgIwcpaaa44gXAVvX5sHey', 'Tamizologo', 'TMZ12345678');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `historial_medico`
--

CREATE TABLE `historial_medico` (
  `id` int(11) NOT NULL,
  `id_paciente` int(11) NOT NULL,
  `id_especialista` int(11) NOT NULL,
  `fecha` date NOT NULL,
  `diagnostico` text NOT NULL,
  `tratamiento` text NOT NULL,
  `observaciones` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `historial_medico`
--

INSERT INTO `historial_medico` (`id`, `id_paciente`, `id_especialista`, `fecha`, `diagnostico`, `tratamiento`, `observaciones`) VALUES
(1, 1, 1, '2026-10-15', 'Uña encarnada', 'Barmicil dos veces al día', 'Paciente con dolor al caminar'),
(2, 2, 2, '2026-09-10', 'Dermatitis', 'Crema hidratante', 'Evitar exposición al sol'),
(6, 4, 1, '2026-03-12', 'dolor', 'crema', '');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pacientes`
--

CREATE TABLE `pacientes` (
  `id` int(11) NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `fecha_nacimiento` date NOT NULL,
  `sexo` enum('Masculino','Femenino') NOT NULL,
  `telefono` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `pacientes`
--

INSERT INTO `pacientes` (`id`, `nombre`, `email`, `password`, `fecha_nacimiento`, `sexo`, `telefono`) VALUES
(1, 'Carlos Martinez', 'carlos@test.com', '$2y$10$e.wI.B1r1wX.1sX1sX1sXeX1sX1sX1sX1sX1sX1sX1sX1sX1sX1sX', '1985-07-22', 'Masculino', '7551234567'),
(2, 'Lucia Herrera', 'lucia@test.com', '$2y$10$e.wI.B1r1wX.1sX1sX1sXeX1sX1sX1sX1sX1sX1sX1sX1sX1sX1sX', '1990-03-15', 'Femenino', '7441234567'),
(3, 'Jose Garcia', 'jose@test.com', '$2y$10$e.wI.B1r1wX.1sX1sX1sXeX1sX1sX1sX1sX1sX1sX1sX1sX1sX1sX', '2000-11-10', 'Masculino', '7581234567'),
(4, 'Alexis Ramos', 'alexis207@gmail.com', '$2y$10$dllq1qsoPlWAwU.KZ0tA7.aSsUufe5VudQNMnw4Cl1hx61fWtufqG', '2023-01-02', 'Masculino', '7441234846');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `citas`
--
ALTER TABLE `citas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_citas_paciente` (`id_paciente`),
  ADD KEY `fk_citas_especialista` (`id_especialista`);

--
-- Indices de la tabla `especialistas`
--
ALTER TABLE `especialistas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indices de la tabla `historial_medico`
--
ALTER TABLE `historial_medico`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_historial_paciente` (`id_paciente`),
  ADD KEY `fk_historial_especialista` (`id_especialista`);

--
-- Indices de la tabla `pacientes`
--
ALTER TABLE `pacientes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `citas`
--
ALTER TABLE `citas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de la tabla `especialistas`
--
ALTER TABLE `especialistas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `historial_medico`
--
ALTER TABLE `historial_medico`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `pacientes`
--
ALTER TABLE `pacientes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `citas`
--
ALTER TABLE `citas`
  ADD CONSTRAINT `fk_citas_especialista` FOREIGN KEY (`id_especialista`) REFERENCES `especialistas` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_citas_paciente` FOREIGN KEY (`id_paciente`) REFERENCES `pacientes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `historial_medico`
--
ALTER TABLE `historial_medico`
  ADD CONSTRAINT `fk_historial_especialista` FOREIGN KEY (`id_especialista`) REFERENCES `especialistas` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_historial_paciente` FOREIGN KEY (`id_paciente`) REFERENCES `pacientes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
