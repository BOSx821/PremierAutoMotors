<?php

require __DIR__ . '/includes/auth.php';
require_once dirname(__DIR__) . '/includes/account-auth.php';

if (admin_is_logged_in()) {
    header('Location: dashboard.php');
    exit;
}

$errorMessage = '';
$adminExists = (int) $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'admin'")->fetchColumn() > 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    admin_verify_csrf_token();
    $action = isset($_POST['action']) && is_string($_POST['action']) ? $_POST['action'] : '';

    if ($action === 'setup') {
        if ($adminExists) {
            $errorMessage = 'The first administrator has already been created. Please sign in.';
        } else {
            $username = isset($_POST['username']) && is_string($_POST['username']) ? trim($_POST['username']) : '';
            $email = isset($_POST['email']) && is_string($_POST['email']) ? trim($_POST['email']) : '';
            $password = isset($_POST['password']) && is_string($_POST['password']) ? $_POST['password'] : '';
            $passwordConfirmation = isset($_POST['password_confirmation']) && is_string($_POST['password_confirmation'])
                ? $_POST['password_confirmation']
                : '';

            if (!preg_match('/^[A-Za-z0-9._-]{3,50}$/D', $username)) {
                $errorMessage = 'Choose a username using 3–50 letters, numbers, dots, underscores or hyphens.';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 120) {
                $errorMessage = 'Enter a valid email address.';
            } elseif (strlen($password) < 10) {
                $errorMessage = 'Use a password with at least 10 characters.';
            } elseif ($password !== $passwordConfirmation) {
                $errorMessage = 'The passwords do not match.';
            } else {
                $statement = $pdo->prepare(
                    "INSERT INTO users (username, email, password, role)
                    VALUES (:username, :email, :password, 'admin')"
                );

                try {
                    $statement->execute(array(
                        ':username' => $username,
                        ':email' => $email,
                        ':password' => password_hash($password, PASSWORD_DEFAULT),
                    ));
                } catch (PDOException $exception) {
                    if ($exception->getCode() === '23000') {
                        $errorMessage = 'That username or email address is already in use.';
                    } else {
                        throw $exception;
                    }
                }

                if ($errorMessage === '') {
                    account_sign_in_admin($pdo->lastInsertId(), $username);
                    header('Location: dashboard.php');
                    exit;
                }
            }
        }
    } elseif ($action === 'login') {
        $identity = isset($_POST['identity']) && is_string($_POST['identity']) ? trim($_POST['identity']) : '';
        $password = isset($_POST['password']) && is_string($_POST['password']) ? $_POST['password'] : '';

        if ($identity === '' || $password === '') {
            $errorMessage = 'Enter your username or email and password.';
        } else {
            $statement = $pdo->prepare(
                "SELECT id, username, password
                FROM users
                WHERE (username = :username OR email = :email) AND role = 'admin'
                LIMIT 1"
            );
            $statement->execute(array(
                ':username' => $identity,
                ':email' => $identity,
            ));
            $admin = $statement->fetch();

            if (!$admin || !password_verify($password, $admin['password'])) {
                $errorMessage = 'The username/email or password is incorrect.';
            } else {
                account_sign_in_admin($admin['id'], $admin['username']);
                header('Location: dashboard.php');
                exit;
            }
        }
    } else {
        $errorMessage = 'Choose a valid login action.';
    }
}

$pageHeading = $adminExists ? 'Admin Login' : 'Create the First Admin';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#080808">
    <title><?= admin_escape($pageHeading) ?> | Premier Auto Motors</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="admin-login-page">
    <main class="admin-login-card">
        <a class="admin-brand admin-login-brand" href="../index.php">
            <span>PREMIER <b>AUTO MOTORS</b></span>
            <small>ADMINISTRATION</small>
        </a>
        <p class="eyebrow"><span></span> Secure area</p>
        <h1><?= admin_escape($pageHeading) ?></h1>

        <?php if ($errorMessage !== ''): ?>
            <div class="admin-alert admin-alert-error" role="alert"><?= admin_escape($errorMessage) ?></div>
        <?php endif; ?>

        <?php if (!$adminExists): ?>
            <p class="admin-login-copy">Set up the first administrator account. This form is disabled after an admin is created.</p>
            <form class="admin-form admin-login-form" method="post" action="login.php">
                <input type="hidden" name="csrf_token" value="<?= admin_escape(admin_csrf_token()) ?>">
                <input type="hidden" name="action" value="setup">
                <label>
                    <span>Username</span>
                    <input type="text" name="username" required minlength="3" maxlength="50" autocomplete="username">
                </label>
                <label>
                    <span>Email</span>
                    <input type="email" name="email" required maxlength="120" autocomplete="email">
                </label>
                <label>
                    <span>Password</span>
                    <input type="password" name="password" required minlength="10" autocomplete="new-password">
                </label>
                <label>
                    <span>Confirm password</span>
                    <input type="password" name="password_confirmation" required minlength="10" autocomplete="new-password">
                </label>
                <button class="button button-primary" type="submit">Create Admin Account</button>
            </form>
        <?php else: ?>
            <p class="admin-login-copy">Sign in to manage vehicles and showroom requests.</p>
            <form class="admin-form admin-login-form" method="post" action="login.php">
                <input type="hidden" name="csrf_token" value="<?= admin_escape(admin_csrf_token()) ?>">
                <input type="hidden" name="action" value="login">
                <label>
                    <span>Username or email</span>
                    <input type="text" name="identity" required maxlength="120" autocomplete="username">
                </label>
                <label>
                    <span>Password</span>
                    <input type="password" name="password" required autocomplete="current-password">
                </label>
                <button class="button button-primary" type="submit">Sign In</button>
            </form>
        <?php endif; ?>

        <a class="admin-login-back" href="../index.php">Back to the showroom</a>
    </main>
</body>
</html>
