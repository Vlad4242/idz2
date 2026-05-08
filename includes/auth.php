<?php

// перевіряємо поточний статус сесії
if (session_status() === PHP_SESSION_NONE) {
    // якщо сесія ще не запущена - запускаємо її
    session_start();
}

// перевіряє чи користувач залогінений
// повертає true якщо так, false якщо ні
function isAuthenticated(): bool
{
    // перевіряємо чи існує user в сесії
    return isset($_SESSION['user_id']);
}

// захищає сторінку від незалогінених користувачів
    function requireAuth(): void
{
    // якщо користувач не залогінений
    if (!isAuthenticated()) {
        // перекидаємо на сторінку входу
        header('Location: login.php');
        // зупиняємо виконання коду
        exit;
    }
}

// повертає id поточного залогіненого користувача
function currentUserId(): int
{
    // якщо user_id є в сесії - повертаємо його як число
    // якщо немає - повертаємо 0
    return (int) ($_SESSION['user_id'] ?? 0);
}
