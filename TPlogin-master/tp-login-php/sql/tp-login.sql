-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 20-10-2025 a las 07:20:26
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
-- Base de datos: `tp-login`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `auth_events`
--

CREATE TABLE `auth_events` (
  `id` int(11) NOT NULL,
  `user_id` char(36) DEFAULT NULL,
  `event_type` varchar(100) NOT NULL,
  `ip` varchar(45) DEFAULT NULL,
  `user_agent` varchar(512) DEFAULT NULL,
  `meta` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `auth_events`
--

INSERT INTO `auth_events` (`id`, `user_id`, `event_type`, `ip`, `user_agent`, `meta`, `created_at`) VALUES
(1, 'ab3beb6d-6cc2-448c-9096-52af1e686159', 'login_failed', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '{\"email\":\"mtorales@gmail.com\",\"reason\":\"invalid_password\"}', '2025-10-20 04:15:40'),
(2, NULL, 'register_failed', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '{\"errors\":[\"La contraseña debe tener al menos 8 caracteres e incluir mayúscula, minúscula, número y carácter especial.\"]}', '2025-10-20 04:24:53'),
(3, NULL, 'register_failed', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '{\"errors\":[\"La contraseña debe tener al menos 8 caracteres e incluir mayúscula, minúscula, número y carácter especial.\"]}', '2025-10-20 04:25:23'),
(4, '97345a2e-222b-45b2-bbe2-e9df10d04a44', 'register_success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', NULL, '2025-10-20 04:25:49'),
(5, '97345a2e-222b-45b2-bbe2-e9df10d04a44', 'login_success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', NULL, '2025-10-20 04:26:04'),
(6, '97345a2e-222b-45b2-bbe2-e9df10d04a44', 'login_success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', NULL, '2025-10-20 04:27:10'),
(7, 'ab3beb6d-6cc2-448c-9096-52af1e686159', 'login_success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', NULL, '2025-10-20 04:52:08'),
(8, '97345a2e-222b-45b2-bbe2-e9df10d04a44', 'login_success', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', NULL, '2025-10-20 04:55:05'),
(9, 'ab3beb6d-6cc2-448c-9096-52af1e686159', 'password_reset_requested', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '{\"token\":\"e00517404cb4dee967f3004c7f828798448ddb5c264fdf5ef9a51b976a025f42\"}', '2025-10-20 04:59:14');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `password_resets`
--

CREATE TABLE `password_resets` (
  `id` int(11) NOT NULL,
  `user_id` char(36) NOT NULL,
  `token` char(64) NOT NULL,
  `expires_at` datetime NOT NULL,
  `used` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `password_resets`
--

INSERT INTO `password_resets` (`id`, `user_id`, `token`, `expires_at`, `used`, `created_at`) VALUES
(1, 'ab3beb6d-6cc2-448c-9096-52af1e686159', 'e00517404cb4dee967f3004c7f828798448ddb5c264fdf5ef9a51b976a025f42', '2025-10-20 07:59:14', 0, '2025-10-20 04:59:14');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `users`
--

CREATE TABLE `users` (
  `id` char(36) NOT NULL,
  `email` varchar(255) NOT NULL,
  `fullname` varchar(255) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `birthdate` date NOT NULL,
  `role` enum('user','admin') NOT NULL DEFAULT 'user',
  `is_locked` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `users`
--

INSERT INTO `users` (`id`, `email`, `fullname`, `password_hash`, `birthdate`, `role`, `is_locked`, `created_at`) VALUES
('1f3b9a2e-4d5c-4b2f-9a1a-1234567890ab', 'admin@example.com', 'Administrador', '$2y$10$aCa4lexWtEDdI0JWDtG2BekyGJ1kVumbLyJ0DFeT8nEjDkwhZ3lqu', '1990-01-01', 'admin', 0, '2025-10-20 05:19:28'),
('2a4c8b7d-6e5f-4a3b-8c2b-abcdef123456', 'user@example.com', 'Usuario Normal', '$2y$10$aCa4lexWtEDdI0JWDtG2BekyGJ1kVumbLyJ0DFeT8nEjDkwhZ3lqu', '1995-05-05', 'user', 0, '2025-10-20 05:19:28'),
('97345a2e-222b-45b2-bbe2-e9df10d04a44', 'admin@gmail.com', 'admin', '$2y$10$aCa4lexWtEDdI0JWDtG2BekyGJ1kVumbLyJ0DFeT8nEjDkwhZ3lqu', '2012-12-12', 'admin', 0, '2025-10-20 04:25:49'),
('ab3beb6d-6cc2-448c-9096-52af1e686159', 'mtorales1999@gmail.com', 'Juan Mateo', '$2y$10$aCa4lexWtEDdI0JWDtG2BekyGJ1kVumbLyJ0DFeT8nEjDkwhZ3lqu', '1995-05-12', 'user', 0, '2025-10-20 02:37:13');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `auth_events`
--
ALTER TABLE `auth_events`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `event_type` (`event_type`);

--
-- Indices de la tabla `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indices de la tabla `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `auth_events`
--
ALTER TABLE `auth_events`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de la tabla `password_resets`
--
ALTER TABLE `password_resets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `password_resets`
--
ALTER TABLE `password_resets`
  ADD CONSTRAINT `fk_pr_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
