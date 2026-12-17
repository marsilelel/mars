<?php
session_start();
require __DIR__ . '/config.php';
require __DIR__ . '/functions.php';
$pageTitle = 'Заявки через fetch';
require __DIR__ . '/includes/header.php';
?>
<h1>Заявки через fetch</h1>
<p id="status" role="status" aria-live="polite">Готово</p>

<button type="button" id="load">Загрузить</button>
<div id="list"></div>

<h2>Добавить заявку</h2>
<form id="create-form" class="form">
    <label>Название<input name="title" required minlength="3" maxlength="120"></label>
    <label>Описание<textarea name="content" required minlength="20" maxlength="3000"></textarea></label>
    <label>Статус
        <select name="status">
            <option>Новая</option>
            <option>В работе</option>
            <option>Решена</option>
        </select>
    </label>
    <button>Добавить</button>
</form>

<script>
const CSRF = '<?= e(csrf()) ?>';
const $status = document.getElementById('status');
const $list = document.getElementById('list');

async function load() {
    $status.textContent = 'Загрузка…';
    try {
        const r = await fetch('api-tickets.php', {headers:{'Accept':'application/json'}});
        if (!r.ok) throw new Error('HTTP ' + r.status);
        const data = await r.json();
        $list.textContent = '';
        if (!data.items.length) { $status.textContent = 'Список пуст'; return; }
        data.items.forEach(t => {
            const wrap = document.createElement('div');
            wrap.className = 'card';
            const h = document.createElement('h3');
            h.textContent = `#${t.id} [${t.status}] ${t.title}`;
            const del = document.createElement('button');
            del.textContent = 'Удалить';
            del.addEventListener('click', () => remove(t.id));
            wrap.append(h, del);
            $list.appendChild(wrap);
        });
        $status.textContent = `Загружено: ${data.items.length}`;
    } catch (err) {
        $status.textContent = 'Ошибка загрузки: ' + err.message;
    }
}

async function remove(id) {
    if (!confirm('Удалить заявку #' + id + '?')) return;
    try {
        const r = await fetch('api-tickets.php', {
            method: 'DELETE',
            headers: {'Content-Type':'application/json'},
            body: JSON.stringify({id, csrf: CSRF}),
        });
        const data = await r.json();
        if (!r.ok || !data.ok) throw new Error(data.error || ('HTTP ' + r.status));
        $status.textContent = 'Удалено #' + id;
        load();
    } catch (err) {
        $status.textContent = 'Ошибка удаления: ' + err.message;
    }
}

document.getElementById('load').addEventListener('click', load);

document.getElementById('create-form').addEventListener('submit', async (ev) => {
    ev.preventDefault();
    const fd = new FormData(ev.target);
    const payload = Object.fromEntries(fd.entries());
    payload.csrf = CSRF;
    try {
        const r = await fetch('api-tickets.php', {
            method: 'POST',
            headers: {'Content-Type':'application/json'},
            body: JSON.stringify(payload),
        });
        const data = await r.json();
        if (!r.ok || !data.ok) throw new Error(data.error || ('HTTP ' + r.status));
        $status.textContent = 'Создано #' + data.id;
        ev.target.reset();
        load();
    } catch (err) {
        $status.textContent = 'Ошибка создания: ' + err.message;
    }
});

load();
</script>
<?php require __DIR__ . '/includes/footer.php'; ?>