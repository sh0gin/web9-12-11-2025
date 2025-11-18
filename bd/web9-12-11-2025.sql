-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Хост: MySQL-8.0
-- Время создания: Ноя 18 2025 г., 07:45
-- Версия сервера: 8.0.41
-- Версия PHP: 8.2.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `web9-12-11-2025`
--

-- --------------------------------------------------------

--
-- Структура таблицы `before_work`
--

CREATE TABLE `before_work` (
  `id` int NOT NULL,
  `title` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `before_work`
--

INSERT INTO `before_work` (`id`, `title`) VALUES
(1, 'Требует обработки'),
(2, 'Обработка не нужна');

-- --------------------------------------------------------

--
-- Структура таблицы `category_food`
--

CREATE TABLE `category_food` (
  `id` int NOT NULL,
  `title` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `category_food`
--

INSERT INTO `category_food` (`id`, `title`) VALUES
(1, 'первое блюдо'),
(2, 'десерты');

-- --------------------------------------------------------

--
-- Структура таблицы `category_product`
--

CREATE TABLE `category_product` (
  `id` int NOT NULL,
  `title` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `category_product`
--

INSERT INTO `category_product` (`id`, `title`) VALUES
(1, 'овощи'),
(2, 'специи и подобное'),
(3, 'пряность');

-- --------------------------------------------------------

--
-- Структура таблицы `composition`
--

CREATE TABLE `composition` (
  `id` int NOT NULL,
  `count_food` int NOT NULL,
  `sequence` int NOT NULL,
  `count_portion` int NOT NULL,
  `before_work_id` int NOT NULL,
  `food_id` int NOT NULL,
  `product_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `composition`
--

INSERT INTO `composition` (`id`, `count_food`, `sequence`, `count_portion`, `before_work_id`, `food_id`, `product_id`) VALUES
(1, 1, 1, 1, 1, 2, 1),
(2, 1, 2, 1, 2, 1, 2),
(3, 1, 1, 1, 1, 1, 1),
(4, 12, 1, 1, 1, 2, 4),
(5, 2, 1, 1, 1, 1, 5),
(6, 2, 1, 1, 2, 4, 6),
(7, 1, 3, 3, 2, 4, 5),
(8, 1, 3, 1, 2, 1, 2),
(9, 1, 1, 1, 2, 3, 1),
(10, 1, 2, 1, 2, 3, 5);

-- --------------------------------------------------------

--
-- Структура таблицы `food`
--

CREATE TABLE `food` (
  `id` int NOT NULL,
  `title` varchar(255) NOT NULL,
  `recipe` varchar(255) NOT NULL,
  `weight` int NOT NULL,
  `category_food_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `food`
--

INSERT INTO `food` (`id`, `title`, `recipe`, `weight`, `category_food_id`) VALUES
(1, 'борщ', 'рецепт борща', 334, 1),
(2, 'чизкейк', 'рецепт чищкейка', 150, 2),
(3, 'sad', 'asd', 123, 1),
(4, 'пряник', 'рецепт пряника', 450, 2);

-- --------------------------------------------------------

--
-- Структура таблицы `measurment`
--

CREATE TABLE `measurment` (
  `id` int NOT NULL,
  `title` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `measurment`
--

INSERT INTO `measurment` (`id`, `title`) VALUES
(1, 'килограммы'),
(2, 'граммы');

-- --------------------------------------------------------

--
-- Структура таблицы `product`
--

CREATE TABLE `product` (
  `id` int NOT NULL,
  `calories` int NOT NULL,
  `category_product_id` int NOT NULL,
  `title` varchar(255) NOT NULL,
  `measurement_id` int NOT NULL,
  `cost_for_one` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `product`
--

INSERT INTO `product` (`id`, `calories`, `category_product_id`, `title`, `measurement_id`, `cost_for_one`) VALUES
(1, 23, 1, 'морковка', 2, 25),
(2, 235, 2, 'перец', 2, 25),
(3, 23, 1, 'sd', 2, 23),
(4, 255, 1, 'ап', 1, 255),
(5, 12, 3, 'паприка', 2, 450),
(6, 12, 3, 'корица', 1, 450);

-- --------------------------------------------------------

--
-- Структура таблицы `user`
--

CREATE TABLE `user` (
  `id` int NOT NULL,
  `email` varchar(255) NOT NULL,
  `login` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `authKey` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `user`
--

INSERT INTO `user` (`id`, `email`, `login`, `phone`, `password`, `username`, `authKey`) VALUES
(1, '1111', '1111', '1111', '$2y$13$z3S2T0nqhQ8AtbO5ofIWTOh2T/KC8jgYNSbmuEQikIUhsjX4l7hZ.', '1111', '38b3c7IVQGsQI1lLzKUJj7qPGSSYFWtc');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `before_work`
--
ALTER TABLE `before_work`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `category_food`
--
ALTER TABLE `category_food`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `category_product`
--
ALTER TABLE `category_product`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `composition`
--
ALTER TABLE `composition`
  ADD PRIMARY KEY (`id`),
  ADD KEY `before_work_id` (`before_work_id`),
  ADD KEY `food_od` (`food_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Индексы таблицы `food`
--
ALTER TABLE `food`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_food` (`category_food_id`);

--
-- Индексы таблицы `measurment`
--
ALTER TABLE `measurment`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `product`
--
ALTER TABLE `product`
  ADD PRIMARY KEY (`id`),
  ADD KEY `measurement_id` (`measurement_id`),
  ADD KEY `category_product_id` (`category_product_id`);

--
-- Индексы таблицы `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `before_work`
--
ALTER TABLE `before_work`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT для таблицы `category_food`
--
ALTER TABLE `category_food`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT для таблицы `category_product`
--
ALTER TABLE `category_product`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT для таблицы `composition`
--
ALTER TABLE `composition`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT для таблицы `food`
--
ALTER TABLE `food`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT для таблицы `measurment`
--
ALTER TABLE `measurment`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT для таблицы `product`
--
ALTER TABLE `product`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT для таблицы `user`
--
ALTER TABLE `user`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `composition`
--
ALTER TABLE `composition`
  ADD CONSTRAINT `composition_ibfk_1` FOREIGN KEY (`before_work_id`) REFERENCES `before_work` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `composition_ibfk_2` FOREIGN KEY (`food_id`) REFERENCES `food` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `composition_ibfk_3` FOREIGN KEY (`product_id`) REFERENCES `product` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `food`
--
ALTER TABLE `food`
  ADD CONSTRAINT `food_ibfk_1` FOREIGN KEY (`category_food_id`) REFERENCES `category_food` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `product`
--
ALTER TABLE `product`
  ADD CONSTRAINT `product_ibfk_1` FOREIGN KEY (`measurement_id`) REFERENCES `measurment` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `product_ibfk_2` FOREIGN KEY (`category_product_id`) REFERENCES `category_product` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
