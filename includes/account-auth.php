<?php

if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_only_cookies', '1');
    session_set_cookie_params(0, '/', '', false, true);
    session_start();
}

function account_is_logged_in()
{
    return isset($_SESSION['account_user_id'], $_SESSION['account_username'], $_SESSION['account_email'], $_SESSION['account_user_role'])
        && $_SESSION['account_user_role'] === 'user';
}

function account_is_admin_logged_in()
{
    return isset($_SESSION['admin_id'], $_SESSION['admin_username'], $_SESSION['admin_role'])
        && $_SESSION['admin_role'] === 'admin';
}

function account_csrf_token($formName)
{
    $key = 'account_csrf_' . $formName;

    if (!isset($_SESSION[$key]) || !is_string($_SESSION[$key])) {
        $_SESSION[$key] = hash_hmac('sha256', 'account-form:' . $formName, session_id());
    }

    return $_SESSION[$key];
}

function account_verify_csrf_token($formName)
{
    $key = 'account_csrf_' . $formName;
    $submittedToken = isset($_POST['csrf_token']) && is_string($_POST['csrf_token'])
        ? $_POST['csrf_token']
        : '';

    return $submittedToken !== ''
        && isset($_SESSION[$key])
        && hash_equals(account_csrf_token($formName), $submittedToken);
}

function account_clear_form_tokens()
{
    foreach (array_keys($_SESSION) as $key) {
        if (
            $key === 'admin_csrf_token'
            || strpos($key, 'account_csrf_') === 0
            || strpos($key, 'public_form_csrf_') === 0
        ) {
            unset($_SESSION[$key]);
        }
    }
}

function account_sign_in_user($userId, $username, $email)
{
    session_regenerate_id(true);
    account_clear_form_tokens();
    unset($_SESSION['admin_id'], $_SESSION['admin_username'], $_SESSION['admin_role']);

    $_SESSION['account_user_id'] = (int) $userId;
    $_SESSION['account_username'] = $username;
    $_SESSION['account_email'] = $email;
    $_SESSION['account_user_role'] = 'user';
}

function account_sign_in_admin($adminId, $username)
{
    session_regenerate_id(true);
    account_clear_form_tokens();
    unset($_SESSION['account_user_id'], $_SESSION['account_username'], $_SESSION['account_email'], $_SESSION['account_user_role']);

    $_SESSION['admin_id'] = (int) $adminId;
    $_SESSION['admin_username'] = $username;
    $_SESSION['admin_role'] = 'admin';
}

function account_set_flash($name, $message)
{
    $_SESSION['account_flash_' . $name] = $message;
}

function account_take_flash($name)
{
    $key = 'account_flash_' . $name;
    $message = isset($_SESSION[$key]) && is_string($_SESSION[$key]) ? $_SESSION[$key] : '';
    unset($_SESSION[$key]);

    return $message;
}

function account_require_user()
{
    if (account_is_admin_logged_in()) {
        header('Location: admin/dashboard.php');
        exit;
    }

    if (!account_is_logged_in()) {
        header('Location: account-login.php');
        exit;
    }
}
