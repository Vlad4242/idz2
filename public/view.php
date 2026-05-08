<?php

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/crypto.php';
require_once __DIR__ . '/../includes/helpers.php';

requireAuth();

// отримуємо ID запису з URL (наприклад view.php?id=5)
$id = (int) ($_GET['id'] ?? 0);

// шукаємо запис у базі по ID і ID користувача
$stmt = getDb()->prepare('SELECT * FROM credentials WHERE id = :id AND user_id = :user_id LIMIT 1');
$stmt->execute(['id' => $id, 'user_id' => currentUserId()]);
$item = $stmt->fetch(); // отримуємо один запис

// якщо запис не знайдено - показуємо помилку 404
if (!$item) {
    http_response_code(404);
    die('Запис не знайдено.');
}

// розшифровуємо дані для відображення
$login = decryptData($item['login_encrypted']);       // розшифровуємо логін
$password = decryptData($item['password_encrypted']); // розшифровуємо пароль
$notes = decryptData($item['notes_encrypted']);        // розшифровуємо примітки
?>
<!doctype html>
<html lang="uk">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($item['resource_name']) ?> | Credentials Vault</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="app-shell">
    <aside class="sidebar">
        <div class="sidebar-brand">Credentials Vault</div>
        <nav>
            <a href="index.php">Записи</a>
            <a href="create.php">Додати запис</a>
            <a href="logout.php">Вийти</a>
        </nav>
    </aside>

    <main class="content narrow">
        <header class="page-header">
            <h1><?= e($item['resource_name']) ?></h1>
            <a href="edit.php?id=<?= (int) $item['id'] ?>" class="btn btn-warning">Редагувати</a>
        </header>

        <section class="panel details">
            <div>
                <span>URL</span>
                <a href="<?= e($item['resource_url']) ?>" target="_blank" rel="noopener"><?= e($item['resource_url']) ?></a>
            </div>
            <div>
                <span>Логін або пошта</span>
                <strong><?= e($login) ?></strong>
            </div>
            <div>
                <span>Пароль</span>
                <div class="password-row">
                    <strong id="savedPassword" data-password="<?= e($password) ?>">••••••••••</strong>
                    <button type="button" class="btn btn-small btn-secondary" data-toggle-password>Показати пароль</button>
                </div>
            </div>
            <div>
                <span>Примітки</span>
                <p><?= nl2br(e($notes)) ?></p>
            </div>
            <div>
                <span>Створено</span>
                <strong><?= e(formatDate($item['created_at'])) ?></strong>
            </div>
            <div>
                <span>Оновлено</span>
                <strong><?= e(formatDate($item['updated_at'])) ?></strong>
            </div>
        </section>

        <div class="form-actions">
            <a href="index.php" class="btn btn-secondary">Назад</a>
        </div>
    </main>
</div>
<script src="assets/js/app.js"></script> 
</body>
</html>
