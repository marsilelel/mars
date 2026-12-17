<?php
session_start();
require __DIR__ . '/config.php';
require __DIR__ . '/functions.php';

$errors = [];
$old = ['name'=>'','email'=>''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!checkCsrf($_POST['csrf'] ?? null)) { http_response_code(403); exit('CSRF'); }

    $name  = is_string($_POST['name']  ?? null) ? trim($_POST['name'])  : '';
    $email = is_string($_POST['email'] ?? null) ? trim($_POST['email']) : '';
    $pass  = is_string($_POST['password']     ?? null) ? $_POST['password']     : '';
    $conf  = is_string($_POST['confirmation'] ?? null) ? $_POST['confirmation'] : '';

    if (mb_strlen($name,'UTF-8') < 2 || mb_strlen($name,'UTF-8') > 80) $errors['name'] = 'Имя 2–80 символов';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL))                    $errors['email'] = 'Некорректный email';

    $bytes = strlen($pass);
    if ($bytes < 12 || $bytes > 72) $errors['password'] = 'Пароль 12–72 байта';
    if ($pass !== $conf)            $errors['confirmation'] = 'Пароли не совпадают';

    if (!$errors) {
        try {
            $stmt = $pdo->prepare("INSERT INTO users (name,email,password_hash,role) VALUES (:n,:e,:h,'user')");
            $stmt->execute([':n'=>$name, ':e'=>$email, ':h'=>password_hash($pass, PASSWORD_DEFAULT)]);
            flash('Регистрация успешна. Войдите.');
            header('Location: login.php', true, 303); exit;
        } catch (PDOException $ex) {
            if ($ex->getCode() === '23000') $errors['email'] = 'Email уже занят';
            else throw $ex;
        }
    }
    $old['name'] = $name; $old['email'] = $email;
}

$pageTitle = 'Регистрация';
require __DIR__ . '/includes/header.php';
?>
<h1>Регистрация</h1>
<form class="form" method="post" action="register.php" novalidate>
    <?= csrfField() ?>
    <label>Имя
        <input name="name" value="<?= e($old['name']) ?>" maxlength="80">
        <?php if (isset($errors['name'])): ?><small style="color:#a00"><?= e($errors['name']) ?></small><?php endif; ?>
    </label>
    <label>Email
        <input type="email" name="email" value="<?= e($old['email']) ?>" maxlength="191">
        <?php if (isset($errors['email'])): ?><small style="color:#a00"><?= e($errors['email']) ?></small><?php endif; ?>
    </label>
    <label>Пароль
        <input type="password" name="password" autocomplete="new-password">
        <small>12–72 байта.</small>
        <?php if (isset($errors['password'])): ?><small style="color:#a00"><?= e($errors['password']) ?></small><?php endif; ?>
    </label>
    <label>Повтор пароля
        <input type="password" name="confirmation" autocomplete="new-password">
        <?php if (isset($errors['confirmation'])): ?><small style="color:#a00"><?= e($errors['confirmation']) ?></small><?php endif; ?>
    </label>
    <button>Зарегистрироваться</button>
</form>
<p><a href="login.php">Уже есть учётная запись</a></p>
<?php require __DIR__ . '/includes/footer.php'; ?>