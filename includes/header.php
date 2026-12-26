<?php

require_once __DIR__ . '/account-auth.php';

$sitePath = isset($sitePath) ? $sitePath : '';
$pageTitle = isset($pageTitle) ? $pageTitle : 'Premier Auto Motors';
$activePage = isset($activePage) ? $activePage : 'home';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#080808">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="<?= htmlspecialchars($sitePath, ENT_QUOTES, 'UTF-8') ?>assets/css/style.css">
</head>
<body>
    <header class="site-header">
        <div class="container header-inner">
            <a class="site-logo" href="<?= htmlspecialchars($sitePath, ENT_QUOTES, 'UTF-8') ?>index.php" aria-label="Premier Auto Motors home">
                <svg class="logo-car" viewBox="0 0 170 30" aria-hidden="true">
                    <path d="M16 20c11-1 18-3 27-9 6-4 12-6 20-6 10 0 17 4 25 10 8 6 16 7 28 7" />
                    <path d="M25 21h97M42 13h68M56 11l9-5M101 12l-9-5" />
                </svg>
                <span class="logo-name">PREMIER</span>
                <span class="logo-subtitle">AUTO MOTORS</span>
            </a>

            <button class="menu-toggle" type="button" aria-label="Open navigation menu" aria-expanded="false">
                <span></span><span></span><span></span>
            </button>

            <nav class="main-nav" aria-label="Main navigation">
                <a class="<?= $activePage === 'home' ? 'is-current' : '' ?>" href="<?= htmlspecialchars($sitePath, ENT_QUOTES, 'UTF-8') ?>index.php">Home</a>
                <a class="<?= $activePage === 'inventory' ? 'is-current' : '' ?>" href="<?= htmlspecialchars($sitePath, ENT_QUOTES, 'UTF-8') ?>inventory.php">Inventory</a>
                <a class="<?= $activePage === 'finance' ? 'is-current' : '' ?>" href="<?= htmlspecialchars($sitePath, ENT_QUOTES, 'UTF-8') ?>finance.php">Finance</a>
                <a class="<?= $activePage === 'services' ? 'is-current' : '' ?>" href="<?= htmlspecialchars($sitePath, ENT_QUOTES, 'UTF-8') ?>services.php">Services</a>
                <a class="<?= $activePage === 'about' ? 'is-current' : '' ?>" href="<?= htmlspecialchars($sitePath, ENT_QUOTES, 'UTF-8') ?>about.php">About Us</a>
                <a class="<?= $activePage === 'contact' ? 'is-current' : '' ?>" href="<?= htmlspecialchars($sitePath, ENT_QUOTES, 'UTF-8') ?>contact.php">Contact</a>
                <?php if (account_is_admin_logged_in()): ?>
                    <a class="nav-account-link" href="<?= htmlspecialchars($sitePath, ENT_QUOTES, 'UTF-8') ?>admin/dashboard.php">Admin Dashboard</a>
                <?php elseif (account_is_logged_in()): ?>
                    <a class="nav-account-link" href="<?= htmlspecialchars($sitePath, ENT_QUOTES, 'UTF-8') ?>account.php">My Account</a>
                <?php else: ?>
                    <a class="nav-account-link" href="<?= htmlspecialchars($sitePath, ENT_QUOTES, 'UTF-8') ?>account-login.php">Sign In</a>
                <?php endif; ?>
            </nav>

            <a class="header-phone" href="tel:+21673456780">
                <svg viewBox="0 0 20 20" aria-hidden="true"><path d="M5.2 2.8 8 2l1.4 4-1.8 1.4a13 13 0 0 0 5 5l1.4-1.8 4 1.4-.8 2.8c-.3 1-1.3 1.6-2.3 1.4A15.4 15.4 0 0 1 3.8 5.1c-.2-1 .4-2 1.4-2.3Z"/></svg>
                <span>(+216) 73456780</span>
            </a>
            <a class="button button-primary header-cta" href="<?= htmlspecialchars($sitePath, ENT_QUOTES, 'UTF-8') ?>book-test-drive.php">
                <svg viewBox="0 0 20 20" aria-hidden="true"><rect x="3.5" y="5" width="13" height="12" rx="1.5"/><path d="M6.5 3v4M13.5 3v4M3.5 9h13"/></svg>
                Book a Test Drive
            </a>
        </div>
    </header>
