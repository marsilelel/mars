<?php
session_start();
require __DIR__ . '/config.php';
require __DIR__ . '/functions.php';

if (!isset($_GET['id']))      { http_response_code(400); exit('id обязателен'); }
if (!is_string($_GET['id']))  { http_response_code(400); exit('id должен быть строкой'); }
$raw = trim($_GET['id']);
if ($raw === '' || !ctype_digit($raw)) { http_response_code(400); exit('id — целое число'); }
$id = (int)$raw;
if ($id < 1) { http_response_code(400); exit('id > 0'); }

$stmt = $pdo->prepare("SELECT id,title,content,created_at,status FROM tickets WHERE id = :id");
$stmt->execute([':id' => $id]);
$t = $stmt->fetch();

if (!$t) {
    http_response_code(404);
    $pageTitle = '404';
    require __DIR__ . '/includes/header.php';
    echo '<h1>404 — заявка не найдена</h1>';
    require __DIR__ . '/includes/footer.php';
    exit;
}

$pageTitle = $t['title'];
require __DIR__ . '/includes/header.php';
?>
<p><a href="catalog.php">← В каталог</a></p>
<article class="prose">
    <h1><?= e($t['title']) ?></h1>
    <p class="meta"><time datetime="<?= e(substr($t['created_at'],0,10)) ?>"><?= e($t['created_at']) ?></time></p>
    <p><strong>Статус:</strong> <span class="tag"><?= e($t['status']) ?></span></p>
    <p><?= nl2br(e($t['content'])) ?></p>
</article>

<form method="post" action="saved.php" class="form">
    <?= csrfField() ?>
    <input type="hidden" name="action" value="add">
    <input type="hidden" name="id" value="<?= (int)$t['id'] ?>">
    <button>Сохранить заявку</button>
</form>
<?php require __DIR__ . '/includes/footer.php'; ?>