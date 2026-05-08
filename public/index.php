<?php

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/crypto.php';
require_once __DIR__ . '/../includes/helpers.php';

requireAuth();

$search = trim($_GET['search'] ?? ''); //отримуємо значення з URL
$params = ['user_id' => currentUserId()];
$sql = 'SELECT * FROM credentials WHERE user_id = :user_id';

if ($search !== '') {
    $sql .= ' AND resource_name LIKE :search'; //шукає часткове співпадіння в назві рес
    $params['search'] = '%' . $search . '%';  // % означає "будь-які символи до і після"
}

$sql .= ' ORDER BY updated_at DESC';
$stmt = getDb()->prepare($sql);
$stmt->execute($params);
$credentials = $stmt->fetchAll();
?>
<!doctype html>
<html lang="uk">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Мої облікові дані | Credentials Vault</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="app-shell">
    <aside class="sidebar">
        <div class="sidebar-brand">Credentials Vault</div>
        <nav>
            <a class="active" href="index.php">Записи</a>
            <a href="create.php">Додати запис</a>
            <a href="logout.php">Вийти</a>
        </nav>
    </aside>

    <main class="content">
        <header class="page-header">
            <div>
                <span class="eyebrow">Secure vault</span>
                <h1>Мої облікові дані</h1>
            </div>
            <a href="create.php" class="btn btn-primary">Додати запис</a>
        </header>

        <form method="get" class="search-form">
            <input type="search" name="search" placeholder="Пошук за назвою ресурсу" value="<?= e($search) ?>">
            <button type="submit" class="btn btn-secondary">Пошук</button>
        </form>

        <?php if (empty($credentials)): ?>
            <section class="empty-state">
                <h2>Немає записів</h2>
                <p>У вас ще немає збережених облікових даних. Додайте перший запис, щоб зберегти логін, пароль та примітки для потрібного ресурсу.</p>
            </section>
        <?php else: ?>
            <section class="records-list">
                <?php foreach ($credentials as $item): ?>
                    <article class="record-card">
                        <div class="record-main"> 
                            <h2><?= e($item['resource_name']) ?></h2>
                            <a href="<?= e($item['resource_url']) ?>" target="_blank" rel="noopener"><?= e($item['resource_url']) ?></a>
                            <p><?= e(decryptData($item['login_encrypted'])) ?></p>
                            <span>Оновлено: <?= e(formatDate($item['updated_at'])) ?></span>
                        </div>
                        <div class="record-actions">
                            <a class="btn btn-small btn-secondary" href="view.php?id=<?= (int) $item['id'] ?>">Переглянути</a>
                            <a class="btn btn-small btn-warning" href="edit.php?id=<?= (int) $item['id'] ?>">Редагувати</a>
                            <a class="btn btn-small btn-danger" href="delete.php?id=<?= (int) $item['id'] ?>">Видалити</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </section>
        <?php endif; ?>
    </main>
</div>
</body>
</html>
