-- phpMyAdmin SQL Dump
-- version 5.0.4
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1:3306
-- Время создания: Дек 17 2026 г., 07:19
-- Версия сервера: 8.0.19
-- Версия PHP: 8.0.1

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `variant-17`
--

-- --------------------------------------------------------

--
-- Структура таблицы `contacts`
--

CREATE TABLE `contacts` (
  `id` int NOT NULL,
  `name` varchar(120) NOT NULL,
  `email` varchar(191) NOT NULL,
  `address` varchar(255) NOT NULL,
  `working_hours` varchar(120) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `contacts`
--

INSERT INTO `contacts` (`id`, `name`, `email`, `address`, `working_hours`) VALUES
(1, 'Команда проекта', 'team@example.test', 'Учебный корпус, каб. 205', 'Пн–Пт, 09:00–16:00'),
(2, 'Деканат ИТ', 'dekanat@example.test', 'Корпус 2, каб. 118', 'Пн–Пт, 10:00–17:00');

-- --------------------------------------------------------

--
-- Структура таблицы `tickets`
--

CREATE TABLE `tickets` (
  `id` int NOT NULL,
  `title` varchar(120) NOT NULL,
  `content` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `status` enum('Новая','В работе','Решена') NOT NULL DEFAULT 'Новая'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `tickets`
--

INSERT INTO `tickets` (`id`, `title`, `content`, `created_at`, `status`) VALUES
(1, 'Проектор не включается в 205', 'При нажатии на кнопку питания индикатор не загорается. Проверьте кабель и лампу.', '2026-10-14 04:15:00', 'Новая'),
(2, 'Нет доступа к материалам курса', 'Студенты группы ИС-21 не видят файлы на портале. Проверьте права на папку.', '2026-10-13 06:40:00', 'В работе'),
(3, 'Компьютер зависает при запуске', 'Рабочее место в аудитории 312 перезагружается циклически после входа в систему.', '2026-10-12 03:00:00', 'Решена'),
(4, 'Не работает звук в аудитории', 'Колонки подключены, но звук не идёт. Возможно, отключён драйвер.', '2026-10-11 09:20:00', 'Новая'),
(5, 'Нет доступа к Wi-Fi кампуса', 'Устройство не получает IP-адрес в сети Eduroam. Логин и пароль верные.', '2026-10-10 11:05:00', 'В работе'),
(6, 'Обновить ПО на кафедре', 'Требуется установить актуальную версию Python и пакетов на все машины.', '2026-10-09 05:30:00', 'Решена'),
(7, 'Заменить лампу в проекторе 401', 'Изображение стало тусклым, лампа отработала более 4000 часов.', '2026-10-08 04:00:00', 'Новая'),
(8, 'Настроить принтер в 218', 'Печать идёт с полосами. Нужна чистка и калибровка печатающей головки.', '2026-10-07 07:10:00', 'В работе'),
(9, 'Не открывается личный кабинет', 'После смены пароля страница выдаёт 500. Логин: test.user@example.test', '2026-10-06 10:25:00', 'Решена'),
(10, 'Установить ПО для 3D-печати', 'На кафедральный ПК нужно поставить Cura и настроить профиль принтера.', '2026-10-05 03:45:00', 'Новая'),
(11, 'Сбоит интерактивная доска', 'Касания не регистрируются в правой части доски, калибровка не помогает.', '2026-10-04 06:00:00', 'В работе'),
(12, '<script>alert(1)</script>', 'Проверка экранирования: <b>жирный</b> и &lt;теги&gt; должны выводиться как текст.', '2026-10-03 08:30:00', 'Решена');

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `name` varchar(80) NOT NULL,
  `email` varchar(191) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('user','admin') NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `tickets`
--
ALTER TABLE `tickets`
  ADD PRIMARY KEY (`id`);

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
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT для таблицы `tickets`
--
ALTER TABLE `tickets`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
