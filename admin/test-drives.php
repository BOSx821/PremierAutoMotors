<?php

require __DIR__ . '/includes/auth.php';
admin_require_login();

$adminTitle = 'Test-Drive Requests';
$activeAdminPage = 'test-drives';
$allowedStatuses = array('pending', 'confirmed', 'completed', 'cancelled');
$errorMessage = '';
$noticeMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    admin_verify_csrf_token();
    $requestId = isset($_POST['request_id']) && is_string($_POST['request_id']) && ctype_digit($_POST['request_id'])
        ? (int) $_POST['request_id']
        : 0;
    $newStatus = isset($_POST['status']) && is_string($_POST['status']) ? $_POST['status'] : '';

    if ($requestId < 1 || !in_array($newStatus, $allowedStatuses, true)) {
        $errorMessage = 'Choose a valid request and status.';
    } else {
        $check = $pdo->prepare('SELECT id FROM test_drives WHERE id = :id LIMIT 1');
        $check->bindValue(':id', $requestId, PDO::PARAM_INT);
        $check->execute();

        if (!$check->fetch()) {
            $errorMessage = 'That test-drive request no longer exists.';
        } else {
            $update = $pdo->prepare('UPDATE test_drives SET `status` = :status WHERE id = :id');
            $update->execute(array(
                ':status' => $newStatus,
                ':id' => $requestId,
            ));
            $noticeMessage = 'Request status updated.';
        }
    }
}

$requests = $pdo->query(
    'SELECT td.id, td.customer_name, td.email, td.phone, td.preferred_date, td.preferred_time,
        td.status, td.created_at, c.brand, c.model
    FROM test_drives td
    LEFT JOIN cars c ON c.id = td.car_id
    ORDER BY td.created_at DESC'
)->fetchAll();

include __DIR__ . '/includes/header.php';
?>

<?php if ($errorMessage !== ''): ?>
    <div class="admin-alert admin-alert-error" role="alert"><?= admin_escape($errorMessage) ?></div>
<?php endif; ?>
<?php if ($noticeMessage !== ''): ?>
    <div class="admin-alert admin-alert-success" role="status"><?= admin_escape($noticeMessage) ?></div>
<?php endif; ?>

<section class="admin-card">
    <div class="admin-card-heading">
        <div>
            <h2>Test-drive bookings</h2>
            <p><?= count($requests) ?> request<?= count($requests) === 1 ? '' : 's' ?> received</p>
        </div>
    </div>

    <?php if ($requests): ?>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr><th>Customer</th><th>Vehicle</th><th>Preferred time</th><th>Status</th><th>Update</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($requests as $request): ?>
                        <tr>
                            <td>
                                <strong><?= admin_escape($request['customer_name']) ?></strong>
                                <a class="admin-table-link" href="mailto:<?= admin_escape($request['email']) ?>"><?= admin_escape($request['email']) ?></a>
                                <a class="admin-table-link" href="tel:<?= admin_escape($request['phone']) ?>"><?= admin_escape($request['phone']) ?></a>
                            </td>
                            <td><?= $request['brand'] ? admin_escape($request['brand'] . ' ' . $request['model']) : 'Vehicle removed' ?></td>
                            <td><?= admin_escape($request['preferred_date']) ?><br><?= admin_escape(substr($request['preferred_time'], 0, 5)) ?></td>
                            <td><span class="admin-status"><?= admin_escape(ucfirst($request['status'])) ?></span></td>
                            <td>
                                <form class="admin-status-form" method="post" action="test-drives.php">
                                    <input type="hidden" name="csrf_token" value="<?= admin_escape(admin_csrf_token()) ?>">
                                    <input type="hidden" name="request_id" value="<?= (int) $request['id'] ?>">
                                    <select name="status" aria-label="Update status for <?= admin_escape($request['customer_name']) ?>">
                                        <?php foreach ($allowedStatuses as $status): ?>
                                            <option value="<?= admin_escape($status) ?>" <?= $request['status'] === $status ? 'selected' : '' ?>><?= admin_escape(ucfirst($status)) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button class="button button-small button-outline" type="submit">Save</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="admin-empty">
            <h3>No test-drive requests have been received.</h3>
            <p>Bookings submitted through the website will appear here.</p>
        </div>
    <?php endif; ?>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
