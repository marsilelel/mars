<?php
session_start();
require __DIR__ . '/config.php';
require __DIR__ . '/functions.php';

$rows = $pdo->query("SELECT name,email,address,working_hours FROM contacts ORDER BY id")->fetchAll();
$pageTitle = 'Контакты';
require __DIR__ . '/includes/header.php';
?>
<h1>Контакты</h1>
<div class="grid">
    <?php foreach ($rows as $c): ?>
    <section class="card">
        <h2><?= e($c['name']) ?></h2>
        <p><a href="mailto:<?= e($c['email']) ?>"><?= e($c['email']) ?></a></p>
        <p><?= e($c['address']) ?></p>
        <p class="meta"><?= e($c['working_hours']) ?></p>
    </section>
    <?php endforeach; ?>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>