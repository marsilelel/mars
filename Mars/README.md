# Технические заявки (Вариант 17)

## Запуск
1. OpenServer: PHP 8+, MySQL, pdo_mysql, mbstring.
2. Папка проекта: OSPanel/domains/variant-17.
3. Скопировать config.example.php → config.php, прописать доступы к MySQL.
4. phpMyAdmin → импорт sql/schema.sql (создаст БД variant_17 и 12 заявок + 2 контакта).
5. Открыть http://variant-17/ .

## Создание учётных записей
- Открой /register.php → зарегистрируй пользователя (12–72 байта пароля).
- В phpMyAdmin → users → у нужного пользователя поставь role='admin'.

## Маршруты
- / — последние 3 заявки + статистика и % решённых.
- /catalog.php — поиск, фильтр по статусу, сортировка, пагинация по 3.
- /detail.php?id=N — просмотр, 400 при невалидном id, 404 при отсутствии.
- /admin.php — CRUD (только admin).
- /api.php, /api-tickets.php — JSON (GET публично, изменения — admin).
- /api-app.php — страница с fetch.
- /saved.php — избранное из сессии.

## Особенность варианта
Процент решённых заявок (см. plan.md), при отсутствии записей — «нет данных».

## Файлы для сдачи
- schema.sql, 12 записей tickets, 2 contacts.
- plan.md, journal.md, README.md.
- config.example.php (без реального пароля), config.php — НЕ включать в архив.
- Скриншоты успехов и ошибок из journal.md.