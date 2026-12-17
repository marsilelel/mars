# План проекта «Технические заявки»

## Страницы
index.php, catalog.php, detail.php, contacts.php, admin.php, saved.php,
login.php, register.php, profile.php, logout.php, api.php, api-tickets.php, api-app.php.

## Схема БД variant_17
tickets(id INT AI PK, title VARCHAR(120) NN, content TEXT NN, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP NN, status ENUM('Новая','В работе','Решена') NN DEFAULT 'Новая')
contacts(id, name, email, address, working_hours)
users(id, name, email UNIQUE, password_hash, role ENUM('user','admin') DEFAULT 'user')

Обоснование ENUM для status: ровно 3 значения по правилу варианта, БД сама отсекает опечатки.
Альтернатива (не выбрана): VARCHAR(20) + CHECK — гибче, но требует CHECK-выражения и менее нагляден.

## Схема запроса
Браузер → GET catalog.php?q=&status=&sort=&page= → PHP: фильтры, COUNT, LIMIT/OFFSET
→ MySQL (prepared) → массив → htmlspecialchars → HTML → браузер.

## Три изменения интерфейса
1. Заголовок проекта: переменная $appName в includes/header.php — единая точка смены названия.
2. Подпись действия: «Добавить в избранное» → «Сохранить заявку» — короче и привычнее пользователю.
3. Поле «Статус»: вывод через <span class="tag"> с фиксированными подписями — быстро читается в списке.

## Особенность варианта 17 — процент решённых
Формула: (число записей со статусом «Решена») ÷ (общее число записей) × 100, округление до 0.1.
При 0 записей процент не определён, выводим «нет данных» (а не «0 %»).