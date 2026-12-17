<?php
session_start();
require __DIR__ . '/config.php';
require __DIR__ . '/functions.php';
requireUser();

// Всегда перечитываем из БД по id из сессии — роль может смениться в БД
$stmt = $pdo->prepare("SELECT id,name,email,role FROM users WHERE id = :id");
$stmt->execute([':id' => $_SESSION['user']['id']]);
$u = $stmt->fetch();
if (!$u) {
    // пользователя удалили — разлогиним
    $_SESSION = []; session_destroy();
    header('Location: login.php', true, 303); exit;
}

$pageTitle = 'Профиль';
require __DIR__ . '/includes/header.php';
?>
<h1>Профиль</h1>
<dl>
    <dt>Имя</dt><dd><?= e($u['name']) ?></dd>
    <dt>Email</dt><dd><?= e($u['email']) ?></dd>
    <dt>Роль</dt><dd><?= e($u['role']) ?></dd>
</dl>
<p><a href="saved.php">Избранное</a></p>
<?php require __DIR__ . '/includes/footer.php'; ?>