<?php

require_once __DIR__ . '/../includes/auth.php';

$_SESSION = []; // очищення сесії

if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
            // назва     значення  час у минулому       шлях для якого діє cookie (наприклад "/") домен для якого діє cookie (наприклад "example.com")
    setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
}                                                                      //безпека чи тільки через HTTPS (true/false)  // чи недоступне для JavaScript (true/false)

session_destroy();

header('Location: login.php');
exit;
