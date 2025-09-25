CREATE USER 'saas_user'@'localhost' IDENTIFIED BY 'C@ncer8207';
GRANT ALL PRIVILEGES ON *.* TO 'saas_user'@'localhost' WITH GRANT OPTION;
FLUSH PRIVILEGES;



CREATE DATABASE IF NOT EXISTS `haydear_remoto` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `haydear_remoto`;
CREATE TABLE `cumplimientos` (
  `id` int(11) NOT NULL,
  `numero_do` varchar(50) NOT NULL,
  `fecha_reembolso` date DEFAULT NULL,
  `cumplio_nac` enum('SI CUMPLE','NO CUMPLE') DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `fecha_merca_transito` date DEFAULT NULL,
  `fecha_precosteo` date DEFAULT NULL,
  `observaciones` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `cumplimientos`
--

INSERT INTO `cumplimientos` (`id`, `numero_do`, `fecha_reembolso`, `cumplio_nac`, `updated_at`, `fecha_merca_transito`, `fecha_precosteo`, `observaciones`) VALUES
(1, 'BAQ-010-25', '2025-04-02', 'SI CUMPLE', '2025-09-03 19:23:47', '2025-09-01', '2025-09-02', 'prueba nueva'),
(2, 'BAQ-020-25', '2025-09-10', 'NO CUMPLE', '2025-09-03 19:23:29', '2025-09-08', '2025-09-09', 'mmamamam'),
(4, 'BAQ-023-25', '2025-09-30', 'NO CUMPLE', '2025-09-03 19:23:35', '2025-09-08', '2025-09-18', 'mejora'),
(14, 'BAQ-029-1-25', '2025-09-24', 'NO CUMPLE', '2025-09-03 19:24:47', '2025-09-22', '2025-09-23', 'ultima prueba'),
(15, 'BAQ-093-24', '2025-09-28', 'NO CUMPLE', '2025-09-03 19:25:23', '2025-09-30', '2025-09-29', 'el ultimo registro');



ALTER TABLE `cumplimientos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `numero_do` (`numero_do`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `cumplimientos`
--
ALTER TABLE `cumplimientos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;
COMMIT;


ALTER TABLE cumplimientos 
MODIFY cumplio_merca_transito ENUM('SI CUMPLE','NO CUMPLE') NULL;

SHOW CREATE TABLE cumplimientos

SHOW COLUMNS FROM cumplimientos LIKE 'cumplio_merca_transito'; 


