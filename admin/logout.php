<?php

require __DIR__ . '/includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Use the sign-out form to end the admin session.');
}

admin_verify_csrf_token();
$_SESSION = array();
$cookieParameters = session_get_cookie_params();
setcookie(session_name(), '', time() - 42000, $cookieParameters['path'], $cookieParameters['domain'], $cookieParameters['secure'], $cookieParameters['httponly']);
session_destroy();

header('Location: login.php');
exit;
