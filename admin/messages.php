<?php

require __DIR__ . '/includes/auth.php';
admin_require_login();

$adminTitle = 'Contact Messages';
$activeAdminPage = 'messages';
$messages = $pdo->query(
    'SELECT id, name, email, phone, subject, message, created_at
    FROM messages
    ORDER BY created_at DESC'
)->fetchAll();

include __DIR__ . '/includes/header.php';
?>

<section class="admin-card">
    <div class="admin-card-heading">
        <div>
            <h2>Customer messages</h2>
            <p><?= count($messages) ?> message<?= count($messages) === 1 ? '' : 's' ?> received</p>
        </div>
    </div>

    <?php if ($messages): ?>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr><th>Received</th><th>Customer</th><th>Subject</th><th>Message</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($messages as $message): ?>
                        <tr>
                            <td><?= admin_escape($message['created_at']) ?></td>
                            <td>
                                <strong><?= admin_escape($message['name']) ?></strong>
                                <a class="admin-table-link" href="mailto:<?= admin_escape($message['email']) ?>"><?= admin_escape($message['email']) ?></a>
                                <?php if ($message['phone'] !== null && $message['phone'] !== ''): ?>
                                    <a class="admin-table-link" href="tel:<?= admin_escape($message['phone']) ?>"><?= admin_escape($message['phone']) ?></a>
                                <?php endif; ?>
                            </td>
                            <td><?= admin_escape($message['subject']) ?></td>
                            <td class="admin-message-cell"><?= nl2br(admin_escape($message['message'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="admin-empty">
            <h3>No messages have been received.</h3>
            <p>Contact form submissions will appear here.</p>
        </div>
    <?php endif; ?>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
