<?php
session_start();
require __DIR__ . '/config.php';
require __DIR__ . '/functions.php';

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!checkCsrf($_POST['csrf'] ?? null)) { http_response_code(403); exit('CSRF'); }

    $email = is_string($_POST['email'] ?? null) ? trim($_POST['email']) : '';
    $pass  = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';

    $stmt = $pdo->prepare("SELECT id,name,email,password_hash,role FROM users WHERE email = :e");
    $stmt->execute([':e'=>$email]);
    $u = $stmt->fetch();

    if (!$u || !password_verify($pass, $u['password_hash'])) {
        $error = 'Неверный email или пароль';
    } else {
        session_regenerate_id(true);
        $_SESSION['user'] = ['id'=>$u['id'],'name'=>$u['name'],'email'=>$u['email'],'role'=>$u['role']];
        flash('Вы вошли как ' . $u['name']);
        header('Location: profile.php', true, 303); exit;
    }
}

$pageTitle = 'Вход';
require __DIR__ . '/includes/header.php';
?>
<h1>Вход</h1>
<?php if ($error): ?><p class="notice" style="border-color:#a00"><?= e($error) ?></p><?php endif; ?>
<form class="form" method="post" action="login.php">
    <?= csrfField() ?>
    <label>Email<input type="email" name="email" value="<?= e($email) ?>" required autocomplete="username"></label>
    <label>Пароль<input type="password" name="password" required autocomplete="current-password"></label>
    <button>Войти</button>
</form>
<p><a href="register.php">Создать учётную запись</a></p>
<?php require __DIR__ . '/includes/footer.php'; ?>