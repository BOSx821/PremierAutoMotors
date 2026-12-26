<?php

require __DIR__ . '/includes/account-auth.php';
account_require_user();

$pageTitle = 'My Account | Premier Auto Motors';
$activePage = 'account';
$noticeMessage = account_take_flash('notice');
$escape = function ($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};

include __DIR__ . '/includes/header.php';
?>

<main class="public-form-page">
    <section class="page-top">
        <div class="container">
            <nav class="page-breadcrumb" aria-label="Breadcrumb">
                <a href="index.php">Home</a>
                <span aria-hidden="true">/</span>
                <span aria-current="page">My Account</span>
            </nav>
            <p class="eyebrow"><span></span> Customer area</p>
            <h1>My <span>Account</span></h1>
            <p class="page-top-copy">Welcome back, <?= $escape($_SESSION['account_username']) ?>.</p>
        </div>
    </section>

    <div class="container public-form-content">
        <section class="public-form-card account-card" aria-label="Customer account details">
            <?php if ($noticeMessage !== ''): ?>
                <div class="public-form-feedback public-form-success" role="status"><?= $escape($noticeMessage) ?></div>
            <?php endif; ?>

            <p class="eyebrow"><span></span> Account details</p>
            <h2><?= $escape($_SESSION['account_username']) ?></h2>
            <p class="account-email"><?= $escape($_SESSION['account_email']) ?></p>

            <div class="account-actions">
                <a class="button button-primary" href="inventory.php">Browse Inventory</a>
                <a class="button button-outline" href="book-test-drive.php">Request a Test Drive</a>
                <a class="button button-outline" href="contact.php">Contact the Showroom</a>
            </div>

            <form class="account-logout-form" action="account-logout.php" method="post">
                <input type="hidden" name="csrf_token" value="<?= $escape(account_csrf_token('logout')) ?>">
                <button class="text-link" type="submit">Sign Out</button>
            </form>
        </section>
    </div>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
