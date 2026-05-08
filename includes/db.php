<?php

require_once __DIR__ . '/config.php';

function getDb(): PDO
{
    static $pdo = null;
// перевірка чи підключення вже було чи наразі воно нул
    if ($pdo instanceof PDO) {
        return $pdo;
    }
        //тип бд викор
    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
// створ підключення до бд
    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,  // обробка при виникненні помилок(відправл в кетч)
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, //повертати дані як асинхронний масив
            PDO::ATTR_EMULATE_PREPARES => false, // відправляє напряму запити у бд
        ]);
    } catch (PDOException $exception) {
        error_log($exception->getMessage());
        die('Помилка підключення до бази даних.');
    }

    return $pdo;
}
