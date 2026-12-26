<?php

require __DIR__ . '/config/database.php';
require __DIR__ . '/includes/account-auth.php';

if (account_is_admin_logged_in()) {
    header('Location: admin/dashboard.php');
    exit;
}

if (account_is_logged_in()) {
    header('Location: account.php');
    exit;
}

$pageTitle = 'Create an Account | Premier Auto Motors';
$activePage = 'account';
$errors = array();
$values = array(
    'username' => '',
    'email' => '',
);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $values['username'] = isset($_POST['username']) && is_string($_POST['username']) ? trim($_POST['username']) : '';
    $values['email'] = isset($_POST['email']) && is_string($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['password']) && is_string($_POST['password']) ? $_POST['password'] : '';
    $passwordConfirmation = isset($_POST['password_confirmation']) && is_string($_POST['password_confirmation'])
        ? $_POST['password_confirmation']
        : '';

    if (!account_verify_csrf_token('register')) {
        http_response_code(400);
        $errors[] = 'The form expired. Reload the page and try again.';
    }

    if (!preg_match('/^[A-Za-z0-9._-]{3,50}$/D', $values['username'])) {
        $errors[] = 'Choose a username using 3–50 letters, numbers, dots, underscores or hyphens.';
    }

    if (!filter_var($values['email'], FILTER_VALIDATE_EMAIL) || strlen($values['email']) > 120) {
        $errors[] = 'Enter a valid email address (maximum 120 characters).';
    }

    if (strlen($password) < 10 || strlen($password) > 72) {
        $errors[] = 'Use a password between 10 and 72 characters.';
    } elseif ($password !== $passwordConfirmation) {
        $errors[] = 'The passwords do not match.';
    }

    if (!$errors) {
        $statement = $pdo->prepare(
            "INSERT INTO users (username, email, password, role)
            VALUES (:username, :email, :password, 'user')"
        );

        try {
            $statement->execute(array(
                ':username' => $values['username'],
                ':email' => $values['email'],
                ':password' => password_hash($password, PASSWORD_DEFAULT),
            ));
        } catch (PDOException $exception) {
            if ($exception->getCode() === '23000') {
                $errors[] = 'That username or email address is already in use.';
            } else {
                throw $exception;
            }
        }

        if (!$errors) {
            account_sign_in_user($pdo->lastInsertId(), $values['username'], $values['email']);
            account_set_flash('notice', 'Your customer account has been created.');
            header('Location: account.php');
            exit;
        }
    }
}

$csrfToken = account_csrf_token('register');
include __DIR__ . '/includes/header.php';
?>

<main class="public-form-page">
    <section class="page-top">
        <div class="container">
            <nav class="page-breadcrumb" aria-label="Breadcrumb">
                <a href="index.php">Home</a>
                <span aria-hidden="true">/</span>
                <a href="account-login.php">Sign In</a>
                <span aria-hidden="true">/</span>
                <span aria-current="page">Create an Account</span>
            </nav>
            <p class="eyebrow"><span></span> Join the showroom</p>
            <h1>Create an <span>Account</span></h1>
            <p class="page-top-copy">Register a customer account to access your personal showroom page.</p>
        </div>
    </section>

    <div class="container public-form-content">
        <div class="public-form-layout">
            <aside class="public-form-note">
                <p class="eyebrow"><span></span> Customer account</p>
                <h2>Your showroom, made personal.</h2>
                <p>Use your account to return to the inventory, contact the showroom, or request a test drive.</p>
                <p class="public-form-note-help">Customer registration cannot create administrator accounts. Admin access is managed separately.</p>
            </aside>

            <section class="public-form-card" aria-label="Customer registration form">
                <?php if ($errors): ?>
                    <div class="public-form-feedback public-form-errors" role="alert">
                        <strong>Please correct the following:</strong>
                        <ul>
                            <?php foreach ($errors as $error): ?>
                                <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form class="public-form" action="account-register.php" method="post">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                    <div class="public-form-grid">
                        <label class="public-form-field public-form-field-wide">
                            <span>Username</span>
                            <input type="text" name="username" required minlength="3" maxlength="50" pattern="[A-Za-z0-9._\-]+" autocomplete="username" value="<?= htmlspecialchars($values['username'], ENT_QUOTES, 'UTF-8') ?>">
                        </label>
                        <label class="public-form-field public-form-field-wide">
                            <span>Email</span>
                            <input type="email" name="email" required maxlength="120" autocomplete="email" value="<?= htmlspecialchars($values['email'], ENT_QUOTES, 'UTF-8') ?>">
                        </label>
                        <label class="public-form-field">
                            <span>Password</span>
                            <input type="password" name="password" required minlength="10" maxlength="72" autocomplete="new-password">
                        </label>
                        <label class="public-form-field">
                            <span>Confirm Password</span>
                            <input type="password" name="password_confirmation" required minlength="10" maxlength="72" autocomplete="new-password">
                        </label>
                    </div>
                    <div class="public-form-actions">
                        <button class="button button-primary" type="submit">Create Customer Account</button>
                    </div>
                </form>
            </section>
        </div>
    </div>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
