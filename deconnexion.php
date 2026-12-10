<?php
require_once './includes/functions.php';
demarrerSession();

$_SESSION = [];

if (ini_get('session.use_cookies')) {
    $parametresCookie = session_get_cookie_params();
    setcookie(session_name(), '', [
        'expires' => time() - 42000,
        'path' => $parametresCookie['path'],
        'domain' => $parametresCookie['domain'],
        'secure' => $parametresCookie['secure'],
        'httponly' => $parametresCookie['httponly'],
        'samesite' => 'Lax',
    ]);
}

session_destroy();
header('Location: index.php');
exit;
