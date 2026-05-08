<?php

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';
// якщо залогінений вже
if (isAuthenticated()) {
    redirect('index.php');
}

$error = '';
// якщо користувач відправив форму
if (isPost()) {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Введіть логін і пароль.';
    } else {                                                                                    //мітка
        $stmt = getDb()->prepare('SELECT id, username, password_hash FROM users WHERE username = :username LIMIT 1');
                        //мітка     значення
        $stmt->execute(['username' => $username]);
        $user = $stmt->fetch();
//чи знайшли користувача в БД  чи співпадає введений пароль з паролем в БД
        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);  //творюємо новий ID сесії 
            $_SESSION['user_id'] = (int) $user['id']; //бд призначила айді користувачевів
            $_SESSION['username'] = $user['username']; // користувач вводить сам
            redirect('index.php');
        }

        $error = 'Невірний логін або пароль.';
    }
}
?>
<!doctype html>
<html lang="uk">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Вхід | Credentials Vault</title>
    <link rel="stylesheet" href="assets/css/style.css"> 
</head>
<body class="login-page">
    <main class="login-card">
        <div class="brand-mark">CV</div>
        <h1>Credentials Vault</h1>
        <p>Захищене сховище облікових даних</p>

        <?php if ($error): ?>
            <div class="alert alert-error"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="post" class="form">
            <label for="username">Логін</label>             
            <input type="text" id="username" name="username" value="<?= e($_POST['username'] ?? '') ?>" required>

            <label for="password">Пароль</label>
            <input type="password" id="password" name="password" required>

            <button type="submit" class="btn btn-primary btn-full">Увійти</button>
        </form>
    </main>
</body>
</html>
