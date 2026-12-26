<?php

require __DIR__ . '/includes/auth.php';
admin_require_login();

$adminTitle = 'Manage Cars';
$activeAdminPage = 'cars';
$errorMessage = '';
$noticeMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    admin_verify_csrf_token();
    $carId = isset($_POST['car_id']) && is_string($_POST['car_id']) && ctype_digit($_POST['car_id'])
        ? (int) $_POST['car_id']
        : 0;

    if ($carId < 1) {
        $errorMessage = 'Select a valid vehicle to delete.';
    } else {
        $statement = $pdo->prepare('DELETE FROM cars WHERE id = :id');
        $statement->bindValue(':id', $carId, PDO::PARAM_INT);
        $statement->execute();

        if ($statement->rowCount() > 0) {
            header('Location: cars.php?notice=deleted');
            exit;
        }

        $errorMessage = 'That vehicle no longer exists.';
    }
}

if (isset($_GET['notice']) && is_string($_GET['notice'])) {
    $notices = array(
        'added' => 'Vehicle added.',
        'updated' => 'Vehicle updated.',
        'deleted' => 'Vehicle deleted.',
    );
    if (isset($notices[$_GET['notice']])) {
        $noticeMessage = $notices[$_GET['notice']];
    }
}

$cars = $pdo->query(
    'SELECT id, brand, model, `year`, price, mileage, `condition`, `status`, image
    FROM cars
    ORDER BY created_at DESC'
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
            <h2>Vehicle listings</h2>
            <p>Add listings or update their details and availability.</p>
        </div>
        <a class="button button-primary" href="add-car.php">Add a Car</a>
    </div>

    <?php if ($cars): ?>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Vehicle</th>
                        <th>Year</th>
                        <th>Price</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cars as $car): ?>
                        <tr>
                            <td>
                                <div class="admin-vehicle-cell">
                                    <?php if (!empty($car['image'])): ?>
                                        <img src="../<?= admin_escape($car['image']) ?>" alt="">
                                    <?php else: ?>
                                        <span class="admin-vehicle-placeholder" aria-hidden="true">—</span>
                                    <?php endif; ?>
                                    <div>
                                        <strong><?= admin_escape($car['brand'] . ' ' . $car['model']) ?></strong>
                                        <small><?= admin_escape(ucfirst($car['condition'])) ?> · <?= number_format((int) $car['mileage']) ?> km</small>
                                    </div>
                                </div>
                            </td>
                            <td><?= (int) $car['year'] ?></td>
                            <td><?= number_format((float) $car['price'], 0) ?> DT</td>
                            <td><span class="admin-status"><?= admin_escape(ucfirst($car['status'])) ?></span></td>
                            <td>
                                <div class="admin-row-actions">
                                    <a class="button button-small button-outline" href="edit-car.php?id=<?= (int) $car['id'] ?>">Edit</a>
                                    <form method="post" action="cars.php" onsubmit="return confirm('Delete this vehicle?');">
                                        <input type="hidden" name="csrf_token" value="<?= admin_escape(admin_csrf_token()) ?>">
                                        <input type="hidden" name="car_id" value="<?= (int) $car['id'] ?>">
                                        <button class="button button-small admin-delete-button" type="submit">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="admin-empty">
            <h3>No cars have been added yet.</h3>
            <p>Use the form to add the showroom’s first vehicle.</p>
            <a class="button button-primary" href="add-car.php">Add the First Car</a>
        </div>
    <?php endif; ?>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
