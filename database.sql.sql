-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Хост: localhost
-- Время создания: Дек 08 2026 г., 22:25
-- Версия сервера: 8.4.8-8-beget-1-2
-- Версия PHP: 8.3.37

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `neyzna46_content`
--

-- --------------------------------------------------------

--
-- Структура таблицы `bookings`
--
-- Создание: Дек 08 2026 г., 19:05
-- Последнее обновление: Дек 08 2026 г., 19:22
--

DROP TABLE IF EXISTS `bookings`;
CREATE TABLE `bookings` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `hall_id` int NOT NULL,
  `start_datetime` datetime NOT NULL,
  `payment_method` enum('onsite','sbp') COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('new','assigned','completed','cancelled') COLLATE utf8mb4_unicode_ci DEFAULT 'new',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `duration_hours` int DEFAULT '1',
  `total_price` decimal(10,2) DEFAULT '0.00',
  `promocode_id` int DEFAULT NULL,
  `discount_amount` decimal(10,2) DEFAULT '0.00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `bookings`
--

INSERT INTO `bookings` (`id`, `user_id`, `hall_id`, `start_datetime`, `payment_method`, `status`, `created_at`, `duration_hours`, `total_price`, `promocode_id`, `discount_amount`) VALUES
(1, 2, 1, '2026-12-18 21:17:00', 'sbp', 'new', '2026-12-05 17:17:25', 1, 0.00, NULL, 0.00),
(4, 3, 1, '2026-12-11 15:27:00', 'onsite', 'assigned', '2026-12-05 19:34:48', 1, 0.00, NULL, 0.00),
(5, 3, 2, '2026-12-05 23:37:00', 'sbp', 'cancelled', '2026-12-05 19:35:32', 1, 0.00, NULL, 0.00),
(6, 3, 2, '2026-12-10 00:15:00', 'onsite', 'completed', '2026-12-08 19:13:24', 4, 12000.00, NULL, 0.00),
(7, 3, 2, '2026-12-09 10:00:00', 'onsite', 'new', '2026-12-08 19:22:24', 2, 6000.00, NULL, 0.00);

-- --------------------------------------------------------

--
-- Структура таблицы `booking_options`
--
-- Создание: Дек 05 2026 г., 17:29
-- Последнее обновление: Дек 05 2026 г., 19:35
--

DROP TABLE IF EXISTS `booking_options`;
CREATE TABLE `booking_options` (
  `booking_id` int NOT NULL,
  `option_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `booking_options`
--

INSERT INTO `booking_options` (`booking_id`, `option_id`) VALUES
(5, 2),
(4, 3);

-- --------------------------------------------------------

--
-- Структура таблицы `halls`
--
-- Создание: Дек 08 2026 г., 19:05
-- Последнее обновление: Дек 08 2026 г., 19:15
--

DROP TABLE IF EXISTS `halls`;
CREATE TABLE `halls` (
  `id` int NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `price_per_hour` decimal(10,2) NOT NULL,
  `image_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `area_sqm` int DEFAULT '50',
  `ceiling_height` decimal(3,1) DEFAULT '3.0',
  `equipment` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT 'Софтбоксы, стойки, вентиляция',
  `rules` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT 'Сменная обувь, без животных, без еды'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `halls`
--

INSERT INTO `halls` (`id`, `name`, `description`, `price_per_hour`, `image_url`, `area_sqm`, `ceiling_height`, `equipment`, `rules`) VALUES
(1, 'Зал с циклорамой', 'Профессиональная циклорама для съёмок в полный рост. Идеальный свет.', 2500.00, 'https://images.unsplash.com/photo-1598899134739-24c46f58b8c0?q=80&w=1000&auto=format&fit=crop', 50, 3.0, 'Софтбоксы, стойки, вентиляция', 'Сменная обувь, без животных, без еды'),
(2, 'Неоновая комната', 'Яркая студия с неоновой подсветкой для креативных и смелых кадров.', 3000.00, 'https://images.unsplash.com/photo-1550684848-fac1c5b4e853?q=80&w=1000&auto=format&fit=crop', 50, 3.0, 'Софтбоксы, стойки, вентиляция', 'Сменная обувь, без животных, без еды'),
(3, 'Интерьерный зал', 'Уютный интерьерный зал для портретных и предметных съёмок.', 2200.00, 'https://images.unsplash.com/photo-1600607686527-6fb886090705?q=80&w=1000&auto=format&fit=crop', 50, 3.0, 'Софтбоксы, стойки, вентиляция', 'Сменная обувь, без животных, без еды'),
(4, 'Крутой ', 'ф', 3333.00, 'https://avatars.mds.yandex.net/i?id=cd842b4401cdca929607544fa2b8b863_l-5843498-images-thumbs&n=13', 50, 3.0, 'Софтбоксы, стойки, вентиляция', 'Сменная обувь, без животных, без еды');

-- --------------------------------------------------------

--
-- Структура таблицы `notifications`
--
-- Создание: Дек 08 2026 г., 19:05
-- Последнее обновление: Дек 08 2026 г., 19:18
--

DROP TABLE IF EXISTS `notifications`;
CREATE TABLE `notifications` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_read` tinyint DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `message`, `is_read`, `created_at`) VALUES
(1, 3, 'Статус вашей заявки №5 изменен на «Заявка отменена».', 0, '2026-12-08 19:18:23'),
(2, 3, 'Статус вашей заявки №4 изменен на «Съёмка назначена».', 0, '2026-12-08 19:18:25');

-- --------------------------------------------------------

--
-- Структура таблицы `options`
--
-- Создание: Дек 05 2026 г., 17:29
-- Последнее обновление: Дек 05 2026 г., 17:29
--

DROP TABLE IF EXISTS `options`;
CREATE TABLE `options` (
  `id` int NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `options`
--

INSERT INTO `options` (`id`, `name`, `price`) VALUES
(1, 'Базовый свет', 500.00),
(2, 'Цветной свет RGB', 800.00),
(3, 'Дым-машина', 1000.00);

-- --------------------------------------------------------

--
-- Структура таблицы `payments`
--
-- Создание: Дек 08 2026 г., 19:05
--

DROP TABLE IF EXISTS `payments`;
CREATE TABLE `payments` (
  `id` int NOT NULL,
  `booking_id` int NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `method` enum('onsite','sbp','card') COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('pending','paid','refunded') COLLATE utf8mb4_unicode_ci DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `promocodes`
--
-- Создание: Дек 08 2026 г., 19:05
--

DROP TABLE IF EXISTS `promocodes`;
CREATE TABLE `promocodes` (
  `id` int NOT NULL,
  `code` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `discount_type` enum('percent','fixed') COLLATE utf8mb4_unicode_ci NOT NULL,
  `discount_value` decimal(10,2) NOT NULL,
  `valid_until` date NOT NULL,
  `usage_limit` int DEFAULT '100',
  `times_used` int DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `reviews`
--
-- Создание: Дек 08 2026 г., 19:05
-- Последнее обновление: Дек 08 2026 г., 19:18
--

DROP TABLE IF EXISTS `reviews`;
CREATE TABLE `reviews` (
  `id` int NOT NULL,
  `booking_id` int NOT NULL,
  `rating` tinyint NOT NULL,
  `comment` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `is_approved` tinyint DEFAULT '0',
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `reviews`
--

INSERT INTO `reviews` (`id`, `booking_id`, `rating`, `comment`, `created_at`, `is_approved`, `updated_at`) VALUES
(2, 4, 5, 'Good', '2026-12-05 19:35:38', 1, '2026-12-08 19:15:27'),
(3, 6, 2, 'ы', '2026-12-08 19:18:58', 0, '2026-12-08 19:18:58');

-- --------------------------------------------------------

--
-- Структура таблицы `schedules`
--
-- Создание: Дек 08 2026 г., 19:05
--

DROP TABLE IF EXISTS `schedules`;
CREATE TABLE `schedules` (
  `id` int NOT NULL,
  `hall_id` int NOT NULL,
  `booking_id` int DEFAULT NULL,
  `date` date NOT NULL,
  `time_slot` time NOT NULL,
  `is_blocked` tinyint DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `services`
--
-- Создание: Дек 08 2026 г., 19:05
--

DROP TABLE IF EXISTS `services`;
CREATE TABLE `services` (
  `id` int NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--
-- Создание: Дек 05 2026 г., 17:14
-- Последнее обновление: Дек 08 2026 г., 19:19
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` int NOT NULL,
  `login` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password_hash` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `full_name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('user','admin') COLLATE utf8mb4_unicode_ci DEFAULT 'user',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id`, `login`, `password_hash`, `full_name`, `phone`, `email`, `role`, `created_at`) VALUES
(1, 'admin', '$2y$10$Uo7c9wU2x7c0M1Z2X3V4u.5R6T7Y8U9I0O1P2A3S4D5F6G7H8J9K', 'Администратор', '+7(999)000-00-00', 'admin@contentlab.ru', 'admin', '2026-12-05 17:14:13'),
(2, 'Privett', '$2y$10$bpZDiqrLFM51/mAXpyGD2uQcral4HEYxWLOXbaFXSre3jz39LWR4a', 'фывфывфыв', '+7(999)999-99-99', 'asjdasjdj@mail.com', 'admin', '2026-12-05 17:16:33'),
(3, 'MMMMMM', '$2y$10$ORPLC48gfgMqm74PpsvFauOzapgYCcH1uxrJNvrpD867dfMnjlakq', 'пидиди Гриша', '+7(991)922-22-22', 'nansdnasdn@mail.com', 'user', '2026-12-05 19:34:22');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `hall_id` (`hall_id`);

--
-- Индексы таблицы `booking_options`
--
ALTER TABLE `booking_options`
  ADD PRIMARY KEY (`booking_id`,`option_id`),
  ADD KEY `option_id` (`option_id`);

--
-- Индексы таблицы `halls`
--
ALTER TABLE `halls`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Индексы таблицы `options`
--
ALTER TABLE `options`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `booking_id` (`booking_id`);

--
-- Индексы таблицы `promocodes`
--
ALTER TABLE `promocodes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`);

--
-- Индексы таблицы `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `booking_id` (`booking_id`);

--
-- Индексы таблицы `schedules`
--
ALTER TABLE `schedules`
  ADD PRIMARY KEY (`id`),
  ADD KEY `hall_id` (`hall_id`);

--
-- Индексы таблицы `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `login` (`login`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT для таблицы `halls`
--
ALTER TABLE `halls`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT для таблицы `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT для таблицы `options`
--
ALTER TABLE `options`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT для таблицы `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `promocodes`
--
ALTER TABLE `promocodes`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT для таблицы `schedules`
--
ALTER TABLE `schedules`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `services`
--
ALTER TABLE `services`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `bookings_ibfk_2` FOREIGN KEY (`hall_id`) REFERENCES `halls` (`id`);

--
-- Ограничения внешнего ключа таблицы `booking_options`
--
ALTER TABLE `booking_options`
  ADD CONSTRAINT `booking_options_ibfk_1` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `booking_options_ibfk_2` FOREIGN KEY (`option_id`) REFERENCES `options` (`id`);

--
-- Ограничения внешнего ключа таблицы `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ограничения внешнего ключа таблицы `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE;

--
-- Ограничения внешнего ключа таблицы `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE;

--
-- Ограничения внешнего ключа таблицы `schedules`
--
ALTER TABLE `schedules`
  ADD CONSTRAINT `schedules_ibfk_1` FOREIGN KEY (`hall_id`) REFERENCES `halls` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
