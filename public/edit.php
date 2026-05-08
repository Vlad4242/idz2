<?php

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/crypto.php';
require_once __DIR__ . '/../includes/helpers.php';

requireAuth();

$id = (int) ($_GET['id'] ?? 0);
$stmt = getDb()->prepare('SELECT * FROM credentials WHERE id = :id AND user_id = :user_id LIMIT 1');
$stmt->execute(['id' => $id, 'user_id' => currentUserId()]);
$item = $stmt->fetch();

if (!$item) {
    http_response_code(404);
    die('Запис не знайдено.');
}

$form = [
    'resource_name' => $item['resource_name'],
    'resource_url' => $item['resource_url'],
    'login' => decryptData($item['login_encrypted']),
    'password' => decryptData($item['password_encrypted']),
    'notes' => decryptData($item['notes_encrypted']),
];
$error = '';

if (isPost()) {
    $form = [
        'resource_name' => trim($_POST['resource_name'] ?? ''),
        'resource_url' => trim($_POST['resource_url'] ?? ''),
        'login' => trim($_POST['login'] ?? ''),
        'password' => $_POST['password'] ?? '',
        'notes' => trim($_POST['notes'] ?? ''),
    ];

    if ($form['resource_name'] === '' || $form['login'] === '' || $form['password'] === '') {
        $error = 'Заповніть назву ресурсу, логін або пошту та пароль.';
    } else {
        $update = getDb()->prepare(
            'UPDATE credentials
             SET resource_name = :resource_name,
                 resource_url = :resource_url,
                 login_encrypted = :login_encrypted,
                 password_encrypted = :password_encrypted,
                 notes_encrypted = :notes_encrypted
             WHERE id = :id AND user_id = :user_id'
        );
//зв'язуванням міток і значень для SQL запиту
        $update->execute([
            'resource_name' => $form['resource_name'],
            'resource_url' => $form['resource_url'],
            'login_encrypted' => encryptData($form['login']),
            'password_encrypted' => encryptData($form['password']),
            'notes_encrypted' => encryptData($form['notes']),
            'id' => $id,
            'user_id' => currentUserId(),
        ]);

        redirect('view.php?id=' . $id);
    }
}
?>
<!doctype html>
<html lang="uk">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Редагувати запис | Credentials Vault</title>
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
            <h1>Редагувати запис</h1>
        </header>

        <?php if ($error): ?>
            <div class="alert alert-error"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="post" class="panel form">
            <label for="resource_name">Назва ресурсу</label>
            <input type="text" id="resource_name" name="resource_name" value="<?= e($form['resource_name']) ?>" required>

            <label for="resource_url">URL</label>
            <input type="url" id="resource_url" name="resource_url" value="<?= e($form['resource_url']) ?>" placeholder="https://example.com">

            <label for="login">Логін або пошта</label>
            <input type="text" id="login" name="login" value="<?= e($form['login']) ?>" required>

            <label for="password">Пароль</label>
            <input type="text" id="password" name="password" value="<?= e($form['password']) ?>" required>

            <label for="notes">Примітки</label>
            <textarea id="notes" name="notes" rows="5"><?= e($form['notes']) ?></textarea>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Зберегти</button>
                <a href="view.php?id=<?= (int) $id ?>" class="btn btn-secondary">Скасувати</a>
            </div>
        </form>
    </main>
</div>
</body>
</html>
