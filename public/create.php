<?php

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/crypto.php';
require_once __DIR__ . '/../includes/helpers.php';

requireAuth();

$error = '';

if (isPost()) { // якщо користувач відправив форму
    
    // отримуємо дані з форми і очищаємо пробіли
    $resourceName = trim($_POST['resource_name'] ?? '');
    $resourceUrl = trim($_POST['resource_url'] ?? '');
    $login = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? ''; // пароль не trim бо можуть бути пробіли
    $notes = trim($_POST['notes'] ?? '');

    // перевіряємо чи заповнені обов'язкові поля
    if ($resourceName === '' || $login === '' || $password === '') {
        $error = 'Заповніть назву ресурсу, логін або пошту та пароль.';
    } else {
        // підготовляємо SQL запит для додавання запису
        $stmt = getDb()->prepare(
            'INSERT INTO credentials (user_id, resource_name, resource_url, login_encrypted, password_encrypted, notes_encrypted)
             VALUES (:user_id, :resource_name, :resource_url, :login_encrypted, :password_encrypted, :notes_encrypted)'
        );

        // виконуємо запит з даними
        $stmt->execute([
            'user_id' => currentUserId(),        // ID поточного користувача
            'resource_name' => $resourceName,    // назва ресурсу
            'resource_url' => $resourceUrl,      // URL ресурсу
            'login_encrypted' => encryptData($login),       // шифруємо логін
            'password_encrypted' => encryptData($password), // шифруємо пароль
            'notes_encrypted' => encryptData($notes),       // шифруємо примітки
        ]);

        redirect('index.php'); // перенаправляємо на головну після збереження
    }
}
?>
<!doctype html>
<html lang="uk">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Додати запис | Credentials Vault</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="app-shell">
    <aside class="sidebar">
        <div class="sidebar-brand">Credentials Vault</div>
        <nav>
            <a href="index.php">Записи</a>
            <a class="active" href="create.php">Додати запис</a>
            <a href="logout.php">Вийти</a>
        </nav>
    </aside>

    <main class="content narrow">
        <header class="page-header">
            <h1>Додати запис</h1>
        </header>

        <?php if ($error): ?>
            <div class="alert alert-error"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="post" class="panel form">
            <label for="resource_name">Назва ресурсу</label>
            <input type="text" id="resource_name" name="resource_name" value="<?= e($_POST['resource_name'] ?? '') ?>" required>

            <label for="resource_url">URL</label>
            <input type="url" id="resource_url" name="resource_url" value="<?= e($_POST['resource_url'] ?? '') ?>" placeholder="https://example.com">

            <label for="login">Логін або пошта</label>
            <input type="text" id="login" name="login" value="<?= e($_POST['login'] ?? '') ?>" required>

            <label for="password">Пароль</label>
            <input type="text" id="password" name="password" value="<?= e($_POST['password'] ?? '') ?>" required>

            <label for="notes">Примітки</label>
            <textarea id="notes" name="notes" rows="5"><?= e($_POST['notes'] ?? '') ?></textarea>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Зберегти</button>
                <a href="index.php" class="btn btn-secondary">Скасувати</a>
            </div>
        </form>
    </main>
</div>
</body>
</html>
