<?php

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';

requireAuth();

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
$stmt = getDb()->prepare('SELECT id, resource_name FROM credentials WHERE id = :id AND user_id = :user_id LIMIT 1');
$stmt->execute(['id' => $id, 'user_id' => currentUserId()]);
$item = $stmt->fetch();

if (!$item) {
    http_response_code(404);
    die('Запис не знайдено.');
}

if (isPost()) {
    $delete = getDb()->prepare('DELETE FROM credentials WHERE id = :id AND user_id = :user_id');
    $delete->execute(['id' => $id, 'user_id' => currentUserId()]);
    redirect('index.php');
}
?>
<!doctype html>
<html lang="uk">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Видалити запис | Credentials Vault</title>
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
        <section class="panel delete-panel">
            <div class="warning-icon">!</div>
            <h1>Видалити запис</h1>
            <p>Ви точно хочете видалити цей запис? Цю дію неможливо скасувати.</p>
            <strong><?= e($item['resource_name']) ?></strong>

            <form method="post" class="form-actions" data-delete-form>
                <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
                <a href="index.php" class="btn btn-secondary">Скасувати</a>
                <button type="submit" class="btn btn-danger">Видалити</button>
            </form>
        </section>
    </main>
</div>
<script src="assets/js/app.js"></script>
</body>
</html>
