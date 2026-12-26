<?php

$sitePath = isset($sitePath) ? $sitePath : '';
?>
    <footer class="site-footer">
        <div class="container footer-main">
            <div class="footer-brand">
                <a class="site-logo" href="<?= htmlspecialchars($sitePath, ENT_QUOTES, 'UTF-8') ?>index.php" aria-label="Premier Auto Motors home">
                    <svg class="logo-car" viewBox="0 0 170 30" aria-hidden="true">
                        <path d="M16 20c11-1 18-3 27-9 6-4 12-6 20-6 10 0 17 4 25 10 8 6 16 7 28 7" />
                        <path d="M25 21h97M42 13h68M56 11l9-5M101 12l-9-5" />
                    </svg>
                    <span class="logo-name">PREMIER</span>
                    <span class="logo-subtitle">AUTO MOTORS</span>
                </a>
                <p>Exceptional vehicles. A better way to drive.</p>
            </div>
            <div class="footer-links">
                <h2>Explore</h2>
                <a href="<?= htmlspecialchars($sitePath, ENT_QUOTES, 'UTF-8') ?>inventory.php">Inventory</a>
                <a href="<?= htmlspecialchars($sitePath, ENT_QUOTES, 'UTF-8') ?>finance.php">Finance</a>
                <a href="<?= htmlspecialchars($sitePath, ENT_QUOTES, 'UTF-8') ?>services.php">Services</a>
            </div>
            <div class="footer-links">
                <h2>Get in touch</h2>
                <a href="<?= htmlspecialchars($sitePath, ENT_QUOTES, 'UTF-8') ?>about.php">About Us</a>
                <a href="<?= htmlspecialchars($sitePath, ENT_QUOTES, 'UTF-8') ?>contact.php">Contact</a>
                <a href="<?= htmlspecialchars($sitePath, ENT_QUOTES, 'UTF-8') ?>book-test-drive.php">Book a Test Drive</a>
            </div>
            <a class="button button-primary footer-cta" href="<?= htmlspecialchars($sitePath, ENT_QUOTES, 'UTF-8') ?>inventory.php">Explore Inventory</a>
        </div>
        <div class="container footer-bottom">
            <p>&copy; <?= date('Y') ?> Premier Auto Motors. All rights reserved.</p>
            <a href="<?= htmlspecialchars($sitePath, ENT_QUOTES, 'UTF-8') ?>contact.php">We’re here to help</a>
        </div>
    </footer>
    <script src="<?= htmlspecialchars($sitePath, ENT_QUOTES, 'UTF-8') ?>assets/js/script.js"></script>
</body>
</html>
