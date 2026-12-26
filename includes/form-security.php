<?php

require_once __DIR__ . '/account-auth.php';

function public_form_csrf_token($formName)
{
    $key = 'public_form_csrf_' . $formName;

    if (!isset($_SESSION[$key]) || !is_string($_SESSION[$key])) {
        $_SESSION[$key] = hash_hmac('sha256', 'public-form:' . $formName, session_id());
    }

    return $_SESSION[$key];
}

function public_form_verify_csrf_token($formName)
{
    $key = 'public_form_csrf_' . $formName;
    $submittedToken = isset($_POST['csrf_token']) && is_string($_POST['csrf_token'])
        ? $_POST['csrf_token']
        : '';

    return $submittedToken !== ''
        && isset($_SESSION[$key])
        && hash_equals(public_form_csrf_token($formName), $submittedToken);
}

function public_form_set_flash($formName, $message)
{
    $_SESSION['public_form_flash_' . $formName] = $message;
}

function public_form_take_flash($formName)
{
    $key = 'public_form_flash_' . $formName;
    $message = isset($_SESSION[$key]) && is_string($_SESSION[$key]) ? $_SESSION[$key] : '';
    unset($_SESSION[$key]);

    return $message;
}
