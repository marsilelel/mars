DROP DATABASE IF EXISTS variant-17;
CREATE DATABASE variant-17 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE variant-17;

CREATE TABLE tickets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(120) NOT NULL,
    content TEXT NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    status ENUM('Новая','В работе','Решена') NOT NULL DEFAULT 'Новая'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(191) NOT NULL,
    address VARCHAR(255) NOT NULL,
    working_hours VARCHAR(120) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(80) NOT NULL,
    email VARCHAR(191) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('user','admin') NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO tickets (title, content, created_at, status) VALUES
('Проектор не включается в 205','При нажатии на кнопку питания индикатор не загорается. Проверьте кабель и лампу.','2026-10-14 09:15:00','Новая'),
('Нет доступа к материалам курса','Студенты группы ИС-21 не видят файлы на портале. Проверьте права на папку.','2026-10-13 11:40:00','В работе'),
('Компьютер зависает при запуске','Рабочее место в аудитории 312 перезагружается циклически после входа в систему.','2026-10-12 08:00:00','Решена'),
('Не работает звук в аудитории','Колонки подключены, но звук не идёт. Возможно, отключён драйвер.','2026-10-11 14:20:00','Новая'),
('Нет доступа к Wi-Fi кампуса','Устройство не получает IP-адрес в сети Eduroam. Логин и пароль верные.','2026-10-10 16:05:00','В работе'),
('Обновить ПО на кафедре','Требуется установить актуальную версию Python и пакетов на все машины.','2026-10-09 10:30:00','Решена'),
('Заменить лампу в проекторе 401','Изображение стало тусклым, лампа отработала более 4000 часов.','2026-10-08 09:00:00','Новая'),
('Настроить принтер в 218','Печать идёт с полосами. Нужна чистка и калибровка печатающей головки.','2026-10-07 12:10:00','В работе'),
('Не открывается личный кабинет','После смены пароля страница выдаёт 500. Логин: test.user@example.test','2026-10-06 15:25:00','Решена'),
('Установить ПО для 3D-печати','На кафедральный ПК нужно поставить Cura и настроить профиль принтера.','2026-10-05 08:45:00','Новая'),
('Сбоит интерактивная доска','Касания не регистрируются в правой части доски, калибровка не помогает.','2026-10-04 11:00:00','В работе'),
('<script>alert(1)</script>','Проверка экранирования: <b>жирный</b> и &lt;теги&gt; должны выводиться как текст.','2026-10-03 13:30:00','Решена');

INSERT INTO contacts (name, email, address, working_hours) VALUES
('Команда проекта','team@example.test','Учебный корпус, каб. 205','Пн–Пт, 09:00–16:00'),
('Деканат ИТ','dekanat@example.test','Корпус 2, каб. 118','Пн–Пт, 10:00–17:00');