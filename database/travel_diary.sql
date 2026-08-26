-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1:3306
-- Время создания: Авг 25 2026 г., 22:56
-- Версия сервера: 8.0.30
-- Версия PHP: 8.1.9

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `travel_diary`
--

-- --------------------------------------------------------

--
-- Структура таблицы `travels`
--

CREATE TABLE `travels` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `title` varchar(200) NOT NULL,
  `description` text,
  `location` varchar(255) NOT NULL,
  `visit_cost` decimal(10,2) DEFAULT '0.00',
  `is_cultural_heritage` tinyint(1) DEFAULT '0',
  `cultural_heritage_type` varchar(100) DEFAULT NULL,
  `places_to_visit` text,
  `safety_rating` tinyint DEFAULT '5',
  `convenience_rating` tinyint DEFAULT '5',
  `visit_date` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `travels`
--

INSERT INTO `travels` (`id`, `user_id`, `title`, `description`, `location`, `visit_cost`, `is_cultural_heritage`, `cultural_heritage_type`, `places_to_visit`, `safety_rating`, `convenience_rating`, `visit_date`, `created_at`, `updated_at`) VALUES
(1, 1, 'Культурная столица России', 'Невероятное путешествие по Санкт-Петербургу! Посетили Эрмитаж, Исаакиевский собор, Петергоф. Город произвел неизгладимое впечатление своей архитектурой и культурным наследием. Белые ночи - это что-то невероятное!', 'Санкт-Петербург, Россия', '45000.00', 1, 'Исторический центр города, объект ЮНЕСКО', 'Эрмитаж, Исаакиевский собор, Петергоф, Царское Село, Кронштадт, Невский проспект, Казанский собор, Спас на Крови', 9, 9, '2026-06-15', '2026-08-25 08:01:42', '2026-08-25 08:01:42'),
(2, 2, 'Столичные впечатления', 'Москва удивила своим масштабом и динамикой! Красная площадь, Кремль, Третьяковка - всё впечатляет. Отличная инфраструктура и транспорт.', 'Москва, Россия', '52000.00', 1, 'Кремль и Красная площадь - объект ЮНЕСКО', 'Красная площадь, Кремль, Третьяковская галерея, Большой театр, ВДНХ, Парк Горького, Москва-Сити, Арбат', 8, 10, '2026-07-20', '2026-08-25 08:01:42', '2026-08-25 08:01:42'),
(3, 1, 'Третья столица России', 'Казань - город, где встречаются Восток и Запад. Казанский Кремль, мечеть Кул-Шариф, улица Баумана. Очень вкусная татарская кухня!', 'Казань, Россия', '28000.00', 1, 'Казанский Кремль - объект ЮНЕСКО', 'Казанский Кремль, мечеть Кул-Шариф, улица Баумана, храм всех религий, остров-град Свияжск', 9, 8, '2026-05-10', '2026-08-25 08:01:42', '2026-08-25 08:01:42'),
(4, 3, 'Черноморское побережье', 'Отличный пляжный отдых в Сочи! Красивые пляжи, горы, олимпийские объекты. Жара, море и позитив!', 'Сочи, Россия', '65000.00', 0, NULL, 'Олимпийский парк, Роза Хутор, дендрарий, морпорт, парк Ривьера, водопады в ущелье Ахцу', 7, 8, '2026-08-01', '2026-08-25 08:01:42', '2026-08-25 08:01:42'),
(5, 4, 'Жемчужина Сибири', 'Байкал - это магия! Кристально чистая вода, невероятные пейзажи, остров Ольхон. Место силы и энергии.', 'Озеро Байкал, Иркутская область', '85000.00', 1, 'Объект Всемирного наследия ЮНЕСКО', 'Остров Ольхон, мыс Бурхан, бухта Песчаная, Листвянка, Кругобайкальская железная дорога', 6, 5, '2026-07-05', '2026-08-25 08:01:42', '2026-08-25 08:01:42');

-- --------------------------------------------------------

--
-- Структура таблицы `travel_images`
--

CREATE TABLE `travel_images` (
  `id` int NOT NULL,
  `travel_id` int NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `image_description` varchar(255) DEFAULT NULL,
  `uploaded_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `travel_images`
--

INSERT INTO `travel_images` (`id`, `travel_id`, `image_path`, `image_description`, `uploaded_at`) VALUES
(4, 1, 'uploads/travels/one.jpg', 'Белые ночи на Неве', '2026-08-25 08:01:42'),
(5, 2, 'uploads/travels/mosck.jpg', 'Московский Кремль', '2026-08-25 08:01:42'),
(6, 2, 'uploads/travels/two.jpg', 'Красная площадь', '2026-08-25 08:01:42'),
(7, 2, 'uploads/travels/teatr.jpg', 'Большой театр', '2026-08-25 08:01:42'),
(8, 3, 'uploads/travels/five.jpg', 'Казанский Кремль', '2026-08-25 08:01:42');

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `created_at`, `updated_at`) VALUES
(1, 'alex_traveler', 'alex@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-08-25 08:01:42', '2026-08-25 08:01:42'),
(2, 'maria_explorer', 'maria@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-08-25 08:01:42', '2026-08-25 08:01:42'),
(3, 'dmitry_wanderer', 'dmitry@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-08-25 08:01:42', '2026-08-25 08:01:42'),
(4, 'anna_adventurer', 'anna@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-08-25 08:01:42', '2026-08-25 08:01:42'),
(5, 'ivan_nomad', 'ivan@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-08-25 08:01:42', '2026-08-25 08:01:42');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `travels`
--
ALTER TABLE `travels`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Индексы таблицы `travel_images`
--
ALTER TABLE `travel_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `travel_id` (`travel_id`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `travels`
--
ALTER TABLE `travels`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT для таблицы `travel_images`
--
ALTER TABLE `travel_images`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `travels`
--
ALTER TABLE `travels`
  ADD CONSTRAINT `travels_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ограничения внешнего ключа таблицы `travel_images`
--
ALTER TABLE `travel_images`
  ADD CONSTRAINT `travel_images_ibfk_1` FOREIGN KEY (`travel_id`) REFERENCES `travels` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
