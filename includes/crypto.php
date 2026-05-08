<?php

require_once __DIR__ . '/config.php';

// функція повертає ключ шифрування у вигляді рядка
function encryptionKey(): string
{
    return hash('sha256', ENCRYPTION_KEY, true);
}
// функція приймає звичайний текст і повертає зашифрований рядок
function encryptData(?string $plainText): string
{
    $plainText = $plainText ?? '';
     // вказуємо алгоритм шифрування
    $cipher = 'AES-256-CBC';
    $ivLength = openssl_cipher_iv_length($cipher);
    $iv = random_bytes($ivLength); //текст який треба зашифрувати  алгоритм шифрування (AES-256-CBC)  ключ шифрування (32 байти) повернути сирі дані вектор ініціалізації
    $encrypted = openssl_encrypt($plainText, $cipher, encryptionKey(), OPENSSL_RAW_DATA, $iv);

    if ($encrypted === false) {
        return '';
    }
//склеїли їх разом, щоб потім просто було декодувати
    return base64_encode($iv . $encrypted);
}
// функція приймає зашифрований текст і повертає розшифрований рядок
function decryptData(?string $encryptedText): string
{
    if (empty($encryptedText)) {
        return '';
    }

    $cipher = 'AES-256-CBC';
    $data = base64_decode($encryptedText, true);

    if ($data === false) {
        return '';
    }

    $ivLength = openssl_cipher_iv_length($cipher);
    $iv = substr($data, 0, $ivLength);
    $encrypted = substr($data, $ivLength); // вирізаємо зашифрований текст - все що йде після IV
    $plainText = openssl_decrypt($encrypted, $cipher, encryptionKey(), OPENSSL_RAW_DATA, $iv);
    //якщо розшифрування не вдалося, то повертаємо пусто, якщо вдалося, то плейнтекст
    return $plainText === false ? '' : $plainText;
}
