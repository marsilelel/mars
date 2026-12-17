<?php
$appName = 'Технические заявки';
$current = basename($_SERVER['SCRIPT_NAME']);
$pageTitle = $pageTitle ?? $appName;
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> — <?= e($appName) ?></title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<a class="skip" href="#main">К содержимому</a>
<header>
    <a class="brand" href="index.php"><?= e($appName) ?></a>
    <nav aria-label="Основная навигация">
        <a href="index.php"   <?= $current==='index.php'   ?'aria-current="page"':'' ?>>Главная</a>
        <a href="catalog.php" <?= $current==='catalog.php' ?'aria-current="page"':'' ?>>Заявки</a>
        <a href="contacts.php"<?= $current==='contacts.php'?'aria-current="page"':'' ?>>Контакты</a>
        <a href="saved.php"   <?= $current==='saved.php'   ?'aria-current="page"':'' ?>>Избранное</a>
        <?php if (!empty($_SESSION['user'])): ?>
            <a href="profile.php" <?= $current==='profile.php'?'aria-current="page"':'' ?>>Профиль</a>
            <a href="logout.php" onclick="event.preventDefault();document.getElementById('logout-form').submit();">Выход</a>
            <form id="logout-form" method="post" action="logout.php" style="display:none"><?= csrfField() ?></form>
        <?php else: ?>
            <a href="login.php" <?= $current==='login.php'?'aria-current="page"':'' ?>>Вход</a>
        <?php endif; ?>
        <?php if (!empty($_SESSION['user']) && $_SESSION['user']['role']==='admin'): ?>
            <a href="admin.php" <?= $current==='admin.php'?'aria-current="page"':'' ?>>Управление</a>
        <?php endif; ?>
    </nav>
</header>
<main class="guide" id="main">
<?php if ($f = takeFlash()): ?><p class="notice" role="status"><?= e($f) ?></p><?php endif; ?>