<?php

require __DIR__ . '/includes/account-auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Use the sign-out form to end the customer session.');
}

if (!account_is_logged_in() || !account_verify_csrf_token('logout')) {
    http_response_code(400);
    exit('The sign-out form token is invalid. Reload the page and try again.');
}

$_SESSION = array();
$cookieParameters = session_get_cookie_params();
setcookie(
    session_name(),
    '',
    time() - 42000,
    $cookieParameters['path'],
    $cookieParameters['domain'],
    $cookieParameters['secure'],
    $cookieParameters['httponly']
);
session_destroy();

header('Location: index.php');
exit;
