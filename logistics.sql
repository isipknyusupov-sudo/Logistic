-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1
-- Время создания: Апр 20 2026 г., 20:58
-- Версия сервера: 10.4.32-MariaDB
-- Версия PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `logistics`
--

-- --------------------------------------------------------

--
-- Структура таблицы `contacts`
--

CREATE TABLE `contacts` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `subject` varchar(100) DEFAULT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` varchar(50) DEFAULT 'new'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `contacts`
--

INSERT INTO `contacts` (`id`, `name`, `email`, `phone`, `subject`, `message`, `created_at`, `status`) VALUES
(1, 'Юсупов Камиль', 'usupovk756@gmail.com', '+79250753331', 'order', 'Заказ не приехал', '2026-04-20 18:26:17', 'new');

-- --------------------------------------------------------

--
-- Структура таблицы `documents`
--

CREATE TABLE `documents` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `document_text` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `track_number` varchar(6) NOT NULL,
  `status` varchar(255) DEFAULT 'Заказ создан',
  `current_lat` double DEFAULT 43.2389,
  `current_lng` double DEFAULT 76.8897,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `sender_name` varchar(255) NOT NULL,
  `receiver_name` varchar(255) NOT NULL,
  `from_city` varchar(255) NOT NULL,
  `to_city` varchar(255) NOT NULL,
  `weight` decimal(10,2) NOT NULL,
  `sender_city` varchar(100) DEFAULT NULL,
  `receiver_city` varchar(100) DEFAULT NULL,
  `from_address` varchar(255) NOT NULL,
  `to_address` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `track_number`, `status`, `current_lat`, `current_lng`, `created_at`, `sender_name`, `receiver_name`, `from_city`, `to_city`, `weight`, `sender_city`, `receiver_city`, `from_address`, `to_address`) VALUES
(1, 3, '266755', 'Заказ создан', 43.2389, 76.8897, '2026-02-16 16:14:08', '', '', '', '', 0.00, NULL, NULL, '', ''),
(2, 3, '181286', 'Заказ создан', 43.2389, 76.8897, '2026-02-16 17:28:21', '', '', '', '', 0.00, NULL, NULL, '', ''),
(3, 3, '924372', 'Заказ создан', 43.2389, 76.8897, '2026-02-16 17:30:25', 'Камиль', 'Наиль', 'Москва', 'Одинцово', 5.00, NULL, NULL, '', ''),
(4, 3, '522826', 'Заказ создан', 43.2389, 76.8897, '2026-02-16 17:30:33', 'Камиль', 'Наиль', 'Москва', 'Одинцово', 5.00, NULL, NULL, '', ''),
(5, 3, '092558', 'Заказ создан', 43.2389, 76.8897, '2026-02-17 09:26:33', 'Камиль', 'Наиль', 'Москва', 'Одинцово', 5.00, NULL, NULL, '', ''),
(6, 3, '447394', 'Заказ создан', 43.2389, 76.8897, '2026-02-17 09:26:34', 'Камиль', 'Наиль', 'Москва', 'Одинцово', 5.00, NULL, NULL, '', ''),
(7, 3, '334285', 'Заказ создан', 43.2389, 76.8897, '2026-02-17 09:26:35', 'Камиль', 'Наиль', 'Москва', 'Одинцово', 5.00, NULL, NULL, '', ''),
(8, 3, '354238', 'Заказ создан', 43.2389, 76.8897, '2026-02-17 09:36:28', 'Камиль', 'Наиль', 'Москва', 'Одинцово', 5.00, NULL, NULL, '', ''),
(9, 3, '373323', 'Заказ создан', 43.2389, 76.8897, '2026-02-17 09:45:00', 'Камиль', 'Наиль', 'Москва', 'Одинцово', 1.00, NULL, NULL, '', ''),
(10, 3, '935836', 'Доставлен', 43.2389, 76.8897, '2026-02-17 16:09:14', 'Камиль', 'Наиль', 'Москва', 'Одинцово', 1.00, NULL, NULL, '', ''),
(11, 3, '018243', 'Заказ создан', 43.2389, 76.8897, '2026-02-19 11:32:11', '', '', 'Москва', 'Москва', 5.00, NULL, NULL, 'Охотный ряд', 'Карл Марш'),
(12, 8, '481531', 'Заказ создан', 43.2389, 76.8897, '2026-03-25 15:38:10', '', '', 'Одинцово', 'Троицк', 4.00, NULL, NULL, 'ул чистяковой', 'Какашкина');

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(50) NOT NULL DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `created_at`) VALUES
(3, '', 'usupovk756@gmail.com', '$2y$10$oCuSUt2sLnyVlw/y5IqvEe5yL7PZTPq.Nq0kaq1O2tCAKIH2437yq', 'user', '2026-02-16 16:06:32'),
(7, 'Администратор', 'admin@logistics.ru', '$2y$10$MZH/eYWxTxdLmQjSTRs8p.WVG0SxPsY9cjT5Qz/CDcMRj1olKefcm', 'admin', '2026-02-19 18:03:42'),
(8, '', 'isip_k.n.yusupov@mpt.ru', '$2y$10$ynKYOu8SKljrqG7WrhYz7emO8WxIYSeW5WFNxxdctW1WWpMtdXK4q', 'user', '2026-03-25 15:36:04'),
(9, '', 'admin@logtics.ru', '$2y$10$Hkea6jDcdjyVbcN/mYH92.5ODLZVA4SNI43G6KSGktnF7RnHTy6WC', 'user', '2026-04-20 17:55:31'),
(10, '', 'admi@logistics.ru', '$2y$10$ykla6tJRMtugm5cMGUeOh.uoOpIUZFDjEbVvxinPq7Skc2Xq3cVUW', 'user', '2026-04-20 17:57:52'),
(11, '', 'a@logistics.ru', '$2y$10$DtxYnC2loHB0IUdk7q47n.CZpiN7t2MB7.AekMrtyWKWet1Mx2Gla', 'user', '2026-04-20 17:58:29'),
(12, '', '1@logistics.ru', '$2y$10$vjLMlJ5ho/MVpwPpAbXjUujvs4119HoyRKZ0tEbrrxXt10bKNMQy2', 'user', '2026-04-20 17:58:59');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `documents`
--
ALTER TABLE `documents`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`);

--
-- Индексы таблицы `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `track_number` (`track_number`),
  ADD KEY `user_id` (`user_id`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT для таблицы `documents`
--
ALTER TABLE `documents`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `documents`
--
ALTER TABLE `documents`
  ADD CONSTRAINT `documents_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Ограничения внешнего ключа таблицы `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
