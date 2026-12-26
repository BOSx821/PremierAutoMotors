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

$pageTitle = 'Sign In | Premier Auto Motors';
$activePage = 'account';
$errors = array();
$identity = '';
$password = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identity = isset($_POST['identity']) && is_string($_POST['identity']) ? trim($_POST['identity']) : '';
    $password = isset($_POST['password']) && is_string($_POST['password']) ? $_POST['password'] : '';

    if (!account_verify_csrf_token('login')) {
        http_response_code(400);
        $errors[] = 'The form expired. Reload the page and try again.';
    } elseif ($identity === '' || $password === '') {
        $errors[] = 'Enter your username or email and password.';
    } else {
        $statement = $pdo->prepare(
            "SELECT id, username, email, password, role
            FROM users
            WHERE (username = :username OR email = :email) AND role IN ('user', 'admin')
            LIMIT 1"
        );
        $statement->execute(array(
            ':username' => $identity,
            ':email' => $identity,
        ));
        $user = $statement->fetch();

        if (!$user || !password_verify($password, $user['password'])) {
            $errors[] = 'The username/email or password is incorrect.';
        } elseif ($user['role'] === 'admin') {
            account_sign_in_admin($user['id'], $user['username']);
            header('Location: admin/dashboard.php');
            exit;
        } else {
            account_sign_in_user($user['id'], $user['username'], $user['email']);
            header('Location: account.php');
            exit;
        }
    }
}

$csrfToken = account_csrf_token('login');
include __DIR__ . '/includes/header.php';
?>

<main class="public-form-page">
    <section class="page-top">
        <div class="container">
            <nav class="page-breadcrumb" aria-label="Breadcrumb">
                <a href="index.php">Home</a>
                <span aria-hidden="true">/</span>
                <span aria-current="page">Sign In</span>
            </nav>
            <p class="eyebrow"><span></span> Welcome back</p>
            <h1>Sign <span>In</span></h1>
            <p class="page-top-copy">Sign in to your customer account or administration area.</p>
        </div>
    </section>

    <div class="container public-form-content">
        <div class="public-form-layout">
            <aside class="public-form-note">
                <p class="eyebrow"><span></span> New to Premier Auto Motors?</p>
                <h2>Create a customer account.</h2>
                <p>Register to have your own account and quick links to the showroom inventory and customer forms.</p>
                <a class="button button-outline" href="account-register.php">Create an Account</a>
                <p class="public-form-note-help">Administrators can use this sign-in form too. The first admin account is set up separately.</p>
                <a class="text-link" href="admin/login.php">Admin setup or sign in</a>
            </aside>

            <section class="public-form-card" aria-label="Sign-in form">
                <?php if ($errors): ?>
                    <div class="public-form-feedback public-form-errors" role="alert">
                        <strong>Sign in was not successful:</strong>
                        <ul>
                            <?php foreach ($errors as $error): ?>
                                <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form class="public-form" action="account-login.php" method="post">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                    <div class="public-form-grid">
                        <label class="public-form-field public-form-field-wide">
                            <span>Username or Email</span>
                            <input type="text" name="identity" required maxlength="120" autocomplete="username" value="<?= htmlspecialchars($identity, ENT_QUOTES, 'UTF-8') ?>">
                        </label>
                        <label class="public-form-field public-form-field-wide">
                            <span>Password</span>
                            <input type="password" name="password" required autocomplete="current-password">
                        </label>
                    </div>
                    <div class="public-form-actions">
                        <button class="button button-primary" type="submit">Sign In</button>
                    </div>
                </form>
            </section>
        </div>
    </div>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
