<?php

require __DIR__ . '/includes/auth.php';
admin_require_login();

$adminTitle = 'Dashboard';
$activeAdminPage = 'dashboard';
$totalCars = (int) $pdo->query('SELECT COUNT(*) FROM cars')->fetchColumn();
$availableCars = (int) $pdo->query("SELECT COUNT(*) FROM cars WHERE `status` = 'available'")->fetchColumn();
$messageCount = (int) $pdo->query('SELECT COUNT(*) FROM messages')->fetchColumn();
$pendingTestDrives = (int) $pdo->query("SELECT COUNT(*) FROM test_drives WHERE `status` = 'pending'")->fetchColumn();
$recentTestDrives = $pdo->query(
    'SELECT td.id, td.customer_name, td.preferred_date, td.preferred_time, td.status AS request_status,
        c.brand, c.model
    FROM test_drives td
    LEFT JOIN cars c ON c.id = td.car_id
    ORDER BY td.created_at DESC
    LIMIT 5'
)->fetchAll();

include __DIR__ . '/includes/header.php';
?>

<p class="admin-page-intro">A quick overview of your inventory and customer requests.</p>

<section class="admin-stat-grid" aria-label="Showroom overview">
    <article class="admin-stat-card">
        <span>Total cars</span>
        <strong><?= $totalCars ?></strong>
        <a href="cars.php">Manage inventory</a>
    </article>
    <article class="admin-stat-card">
        <span>Available cars</span>
        <strong><?= $availableCars ?></strong>
        <a href="cars.php">View availability</a>
    </article>
    <article class="admin-stat-card">
        <span>Contact messages</span>
        <strong><?= $messageCount ?></strong>
        <a href="messages.php">View messages</a>
    </article>
    <article class="admin-stat-card">
        <span>Pending test drives</span>
        <strong><?= $pendingTestDrives ?></strong>
        <a href="test-drives.php">Review requests</a>
    </article>
</section>

<section class="admin-card admin-dashboard-recent">
    <div class="admin-card-heading">
        <div>
            <h2>Recent test-drive requests</h2>
            <p>Review and update the status of customer bookings.</p>
        </div>
        <a class="button button-outline button-small" href="test-drives.php">View all</a>
    </div>

    <?php if ($recentTestDrives): ?>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr><th>Customer</th><th>Vehicle</th><th>Date</th><th>Status</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($recentTestDrives as $request): ?>
                        <tr>
                            <td><?= admin_escape($request['customer_name']) ?></td>
                            <td><?= $request['brand'] ? admin_escape($request['brand'] . ' ' . $request['model']) : 'Vehicle removed' ?></td>
                            <td><?= admin_escape($request['preferred_date']) ?> · <?= admin_escape(substr($request['preferred_time'], 0, 5)) ?></td>
                            <td><span class="admin-status"><?= admin_escape(ucfirst($request['request_status'])) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="admin-empty admin-empty-compact">
            <p>There are no test-drive requests yet.</p>
        </div>
    <?php endif; ?>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
