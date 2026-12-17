<?php
session_start();
require __DIR__ . '/config.php';
require __DIR__ . '/functions.php';
requireAdmin();

$errors = [];
$old = ['title'=>'','content'=>'','status'=>'Новая','id'=>0];
$editId = 0;

// Предзаполнение из GET ?edit=
if (isset($_GET['edit']) && is_string($_GET['edit']) && ctype_digit($_GET['edit'])) {
    $editId = (int)$_GET['edit'];
    $s = $pdo->prepare("SELECT id,title,content,status FROM tickets WHERE id = :id");
    $s->execute([':id'=>$editId]);
    if ($r = $s->fetch()) $old = $r + ['id'=>$r['id']];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!checkCsrf($_POST['csrf'] ?? null)) { http_response_code(403); exit('CSRF'); }
    $action = $_POST['action'] ?? '';

    if ($action === 'delete') {
        $delId = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]);
        if (!$delId) { flash('Некорректный id'); }
        else {
            $st = $pdo->prepare("DELETE FROM tickets WHERE id = :id");
            $st->execute([':id'=>$delId]);
            flash($st->rowCount() ? 'Заявка удалена' : 'Запись не найдена');
        }
        header('Location: admin.php', true, 303); exit;
    }

    // create / update
    foreach (['title','content','status'] as $f) {
        if (isset($_POST[$f]) && !is_string($_POST[$f])) $errors[$f] = 'Некорректный тип поля ' . $f;
    }
    $old['title']   = is_string($_POST['title']   ?? null) ? trim($_POST['title'])   : '';
    $old['content'] = is_string($_POST['content'] ?? null) ? trim($_POST['content']) : '';
    $old['status']  = is_string($_POST['status']  ?? null) ? $_POST['status']         : '';
    $old['id']      = isset($_POST['id']) && ctype_digit((string)$_POST['id']) ? (int)$_POST['id'] : 0;

    if (!isset($errors['title'])) {
        $len = mb_strlen($old['title'], 'UTF-8');
        if ($old['title'] === '')     $errors['title'] = 'Заголовок обязателен';
        elseif ($len < 3)             $errors['title'] = 'Минимум 3 символа';
        elseif ($len > 120)           $errors['title'] = 'Максимум 120 символов';
    }
    if (!isset($errors['content'])) {
        $len = mb_strlen($old['content'], 'UTF-8');
        if ($len < 20)   $errors['content'] = 'Минимум 20 символов';
        elseif ($len > 3000) $errors['content'] = 'Максимум 3000 символов';
    }
    if (!in_array($old['status'], ['Новая','В работе','Решена'], true)) {
        $errors['status'] = 'Недопустимый статус';
    }

    if (!$errors) {
        if ($action === 'update' && $old['id'] > 0) {
            $st = $pdo->prepare("UPDATE tickets SET title=:t, content=:c, status=:s WHERE id=:id");
            $st->execute([':t'=>$old['title'], ':c'=>$old['content'], ':s'=>$old['status'], ':id'=>$old['id']]);
            flash('Заявка обновлена');
        } else {
            $st = $pdo->prepare("INSERT INTO tickets (title, content, status) VALUES (:t, :c, :s)");
            $st->execute([':t'=>$old['title'], ':c'=>$old['content'], ':s'=>$old['status']]);
            flash('Заявка добавлена');
        }
        header('Location: admin.php', true, 303); exit;
    }
    // после ошибки — сохраняем значения, останавливаемся
    $editId = $old['id'];
}

$rows = $pdo->query("SELECT id,title,created_at,status FROM tickets ORDER BY id")->fetchAll();
$allowed = ['Новая','В работе','Решена'];

$pageTitle = 'Управление';
require __DIR__ . '/includes/header.php';
?>
<h1><?= $editId ? 'Редактирование заявки #' . $editId : 'Управление заявками' ?></h1>

<form class="form" method="post" action="admin.php" novalidate>
    <?= csrfField() ?>
    <input type="hidden" name="action" value="<?= $editId ? 'update' : 'create' ?>">
    <?php if ($editId): ?><input type="hidden" name="id" value="<?= $editId ?>"><?php endif; ?>

    <label>Название
        <input name="title" value="<?= e($old['title']) ?>" maxlength="120">
        <?php if (isset($errors['title'])): ?><small style="color:#a00"><?= e($errors['title']) ?></small><?php endif; ?>
    </label>
    <label>Описание
        <textarea name="content" maxlength="3000"><?= e($old['content']) ?></textarea>
        <?php if (isset($errors['content'])): ?><small style="color:#a00"><?= e($errors['content']) ?></small><?php endif; ?>
    </label>
    <label>Статус
        <select name="status">
            <?php foreach ($allowed as $s): ?>
                <option <?= $old['status']===$s ? 'selected' : '' ?>><?= e($s) ?></option>
            <?php endforeach; ?>
        </select>
        <?php if (isset($errors['status'])): ?><small style="color:#a00"><?= e($errors['status']) ?></small><?php endif; ?>
    </label>
    <button>Сохранить</button>
    <?php if ($editId): ?><a href="admin.php">Отмена</a><?php endif; ?>
</form>

<h2>Записи</h2>
<div class="table-wrap">
<table>
    <thead><tr><th>ID</th><th>Название</th><th>Статус</th><th>Действия</th></tr></thead>
    <tbody>
    <?php foreach ($rows as $r): ?>
        <tr>
            <td><?= (int)$r['id'] ?></td>
            <td><?= e($r['title']) ?></td>
            <td><?= e($r['status']) ?></td>
            <td>
                <a href="admin.php?edit=<?= (int)$r['id'] ?>">Редактировать</a>
                <form method="post" action="admin.php" onsubmit="return confirm('Удалить заявку?')" style="display:inline">
                    <?= csrfField() ?>
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                    <button>Удалить</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>