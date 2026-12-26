<?php

$adminTitle = isset($adminTitle) ? $adminTitle : 'Admin Dashboard';
$activeAdminPage = isset($activeAdminPage) ? $activeAdminPage : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#080808">
    <title><?= admin_escape($adminTitle) ?> | Premier Auto Motors</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="admin-body">
    <header class="admin-topbar">
        <div class="container admin-topbar-inner">
            <a class="admin-brand" href="dashboard.php">
                <span>PREMIER <b>AUTO MOTORS</b></span>
                <small>ADMINISTRATION</small>
            </a>
            <nav class="admin-nav" aria-label="Admin navigation">
                <a class="<?= $activeAdminPage === 'dashboard' ? 'is-current' : '' ?>" href="dashboard.php">Dashboard</a>
                <a class="<?= $activeAdminPage === 'cars' ? 'is-current' : '' ?>" href="cars.php">Cars</a>
                <a class="<?= $activeAdminPage === 'messages' ? 'is-current' : '' ?>" href="messages.php">Messages</a>
                <a class="<?= $activeAdminPage === 'test-drives' ? 'is-current' : '' ?>" href="test-drives.php">Test Drives</a>
            </nav>
            <div class="admin-user">
                <span><?= admin_escape($_SESSION['admin_username']) ?></span>
                <form action="logout.php" method="post">
                    <input type="hidden" name="csrf_token" value="<?= admin_escape(admin_csrf_token()) ?>">
                    <button class="admin-logout" type="submit">Sign out</button>
                </form>
            </div>
        </div>
    </header>
    <main class="container admin-main">
        <div class="admin-page-heading">
            <div>
                <p class="eyebrow"><span></span> Premier Auto Motors</p>
                <h1><?= admin_escape($adminTitle) ?></h1>
            </div>
            <a class="admin-public-link" href="../index.php">View website</a>
        </div>
