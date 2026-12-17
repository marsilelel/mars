<?php
session_start();
require __DIR__ . '/config.php';
require __DIR__ . '/functions.php';

$items = $pdo->query("SELECT id,title,content,created_at,status FROM tickets ORDER BY created_at DESC, id DESC")->fetchAll();
$last3 = array_slice($items, 0, 3);
$total = count($items);
$avgLen = avgTitleLen($items);
$solved = solvedPercent($items);

$pageTitle = 'Главная';
require __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <h1>Решаем вопросы вместе</h1>
    <p>Вопросы о технике, аудиториях и учебных материалах.</p>
    <p>Всего заявок: <strong><?= $total ?></strong> · Средняя длина заголовка: <strong><?= $avgLen ?></strong> симв.</p>
    <p>Решено: <strong><?= $solved === null ? 'нет данных' : $solved . ' %' ?></strong></p>
    <a class="button" href="catalog.php">Открыть каталог</a>
</section>

<h2>Последние обновления</h2>
<div class="grid">
    <?php foreach ($last3 as $t): ?>
    <article class="card">
        <span class="tag"><?= e($t['status']) ?></span>
        <h2><a href="detail.php?id=<?= (int)$t['id'] ?>"><?= e($t['title']) ?></a></h2>
        <p class="meta"><time datetime="<?= e(substr($t['created_at'],0,10)) ?>"><?= e($t['created_at']) ?></time></p>
        <p><?= e($t['content']) ?></p>
        <a href="detail.php?id=<?= (int)$t['id'] ?>">Подробнее</a>
    </article>
    <?php endforeach; ?>
</div>

<h2>О проекте</h2>
<p><?= e($appName) ?> — небольшой учебный сайт. Все имена и записи вымышлены.</p>
<?php require __DIR__ . '/includes/footer.php'; ?>