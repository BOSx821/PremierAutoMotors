<?php

$projectRoot = dirname(dirname(__DIR__));
require_once $projectRoot . DIRECTORY_SEPARATOR . 'config' . DIRECTORY_SEPARATOR . 'database.php';

if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_only_cookies', '1');
    session_set_cookie_params(0, '/', '', false, true);
    session_start();
}

function admin_escape($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function admin_is_logged_in()
{
    return isset($_SESSION['admin_id'], $_SESSION['admin_username'], $_SESSION['admin_role'])
        && $_SESSION['admin_role'] === 'admin';
}

function admin_require_login()
{
    if (!admin_is_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

function admin_csrf_token()
{
    if (!isset($_SESSION['admin_csrf_token'])) {
        $_SESSION['admin_csrf_token'] = hash_hmac('sha256', 'admin-form', session_id());
    }

    return $_SESSION['admin_csrf_token'];
}

function admin_verify_csrf_token()
{
    $submittedToken = isset($_POST['csrf_token']) && is_string($_POST['csrf_token'])
        ? $_POST['csrf_token']
        : '';

    if ($submittedToken === '' || !hash_equals(admin_csrf_token(), $submittedToken)) {
        http_response_code(400);
        exit('The form token is invalid. Reload the page and try again.');
    }
}
