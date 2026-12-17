<?php
session_start();
require __DIR__ . '/config.php';
require __DIR__ . '/functions.php';

$q      = $_GET['q']      ?? '';
$status = $_GET['status'] ?? '';
$sort   = $_GET['sort']   ?? 'new';
$page   = $_GET['page']   ?? '1';

if (!is_string($q) || !is_string($status) || !is_string($sort) || !is_string($page)) {
    http_response_code(400); exit('Некорректный параметр');
}
$q = trim($q);
if (mb_strlen($q, 'UTF-8') > 100) { http_response_code(400); exit('q длиннее 100 символов'); }

$allowedStatus = ['', 'Новая', 'В работе', 'Решена'];
if (!in_array($status, $allowedStatus, true)) { http_response_code(400); exit('Неверный status'); }

$allowedSort = [
    'new'   => 'created_at DESC, id DESC',
    'old'   => 'created_at ASC, id ASC',
    'title' => 'title ASC, id ASC',
];
if (!isset($allowedSort[$sort])) { http_response_code(400); exit('Неверный sort'); }

if (!ctype_digit($page) || (int)$page < 1) { http_response_code(400); exit('Неверный page'); }
$page = (int)$page;
$perPage = 3;

$where  = [];
$params = [];
if ($q !== '')      { $where[] = 'title LIKE :q'; $params[':q'] = '%' . $q . '%'; }
if ($status !== '') { $where[] = 'status = :s';   $params[':s'] = $status; }
$whereSql = $where ? ('WHERE ' . implode(' AND ', $where)) : '';

$cStmt = $pdo->prepare("SELECT COUNT(*) FROM tickets $whereSql");
$cStmt->execute($params);
$total = (int)$cStmt->fetchColumn();
$lastPage = max(1, (int)ceil($total / $perPage));
if ($page > $lastPage) $page = $lastPage;
$offset = ($page - 1) * $perPage;

$sql = "SELECT id,title,content,created_at,status FROM tickets $whereSql ORDER BY {$allowedSort[$sort]} LIMIT :l OFFSET :o";
$stmt = $pdo->prepare($sql);
foreach ($params as $k => $v) $stmt->bindValue($k, $v, PDO::PARAM_STR);
$stmt->bindValue(':l', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':o', $offset,  PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll();

$linkBase = ['q'=>$q, 'status'=>$status, 'sort'=>$sort];
$buildLink = function (array $extra) use ($linkBase) {
    return 'catalog.php?' . http_build_query(array_filter($linkBase, fn($v) => $v !== '') + $extra);
};

$pageTitle = 'Заявки';
require __DIR__ . '/includes/header.php';
?>
<h1>Заявки</h1>

<form class="filters" method="get" action="catalog.php">
    <label>Поиск
        <input type="search" name="q" maxlength="100" value="<?= e($q) ?>" placeholder="Название заявки">
    </label>
    <label>Статус
        <select name="status">
            <option value="">Все</option>
            <?php foreach (['Новая','В работе','Решена'] as $s): ?>
                <option <?= $status === $s ? 'selected' : '' ?>><?= e($s) ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <label>Порядок
        <select name="sort">
            <option value="new"   <?= $sort==='new'  ?'selected':'' ?>>Сначала новые</option>
            <option value="old"   <?= $sort==='old'  ?'selected':'' ?>>Сначала старые</option>
            <option value="title" <?= $sort==='title'?'selected':'' ?>>По названию</option>
        </select>
    </label>
    <button>Найти</button>
</form>

<p class="meta">Найдено: <?= $total ?>. Страница <?= $page ?> из <?= $lastPage ?>.</p>

<?php if (!$rows): ?>
    <p class="notice">Ничего не найдено.</p>
<?php else: ?>
<div class="grid" id="cards">
    <?php foreach ($rows as $t): ?>
    <article class="card" data-id="<?= (int)$t['id'] ?>">
        <span class="tag"><?= e($t['status']) ?></span>
        <h2><a href="detail.php?id=<?= (int)$t['id'] ?>"><?= e($t['title']) ?></a></h2>
        <p class="meta"><time datetime="<?= e(substr($t['created_at'],0,10)) ?>"><?= e($t['created_at']) ?></time></p>
        <p class="desc"><?= e($t['content']) ?></p>
        <a href="detail.php?id=<?= (int)$t['id'] ?>">Подробнее</a>
    </article>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<?php if ($lastPage > 1): ?>
<nav aria-label="Пагинация" class="actions">
    <?php if ($page > 1): ?><a href="<?= e($buildLink(['page'=>$page-1])) ?>">← Назад</a><?php endif; ?>
    <?php for ($p = 1; $p <= $lastPage; $p++): ?>
        <?php if ($p === $page): ?>
            <span aria-current="page"><strong><?= $p ?></strong></span>
        <?php else: ?>
            <a href="<?= e($buildLink(['page'=>$p])) ?>"><?= $p ?></a>
        <?php endif; ?>
    <?php endfor; ?>
    <?php if ($page < $lastPage): ?><a href="<?= e($buildLink(['page'=>$page+1])) ?>">Вперёд →</a><?php endif; ?>
</nav>
<?php endif; ?>

<p class="meta">Видимых карточек: <span id="visible-count">?</span></p>
<button type="button" id="toggle-desc">Скрыть описания</button>
<script src="catalog.js"></script>
<?php require __DIR__ . '/includes/footer.php'; ?>