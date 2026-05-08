<?php

function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

function redirect(string $path): void
{
    header('Location: ' . $path);
    exit;
}

function isPost(): bool
{
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}

// функція приймає рядок з датою або null, завжди повертає рядок
function formatDate(?string $date): string
{
    // якщо дата пуста або null - повертаємо порожній рядок
    if (empty($date)) {
        return '';
    }

    // перетворюємо дату з бази даних (2024-01-15 14:30:00)
    // на читабельний формат (15.01.2024 14:30)
    return date('d.m.Y H:i', strtotime($date));
}
