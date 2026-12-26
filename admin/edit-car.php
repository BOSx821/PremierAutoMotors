<?php

require __DIR__ . '/includes/auth.php';
require __DIR__ . '/includes/car-functions.php';
admin_require_login();

$adminTitle = 'Edit Car';
$activeAdminPage = 'cars';
$errors = array();
$car = null;
$submitLabel = 'Save Changes';
$validId = isset($_GET['id']) && is_string($_GET['id']) && ctype_digit($_GET['id']) && (int) $_GET['id'] > 0;

if ($validId) {
    $statement = $pdo->prepare(
        'SELECT id, brand, model, `year`, price, mileage, fuel_type, transmission, description, image, `condition`, `status`
        FROM cars
        WHERE id = :id
        LIMIT 1'
    );
    $statement->bindValue(':id', (int) $_GET['id'], PDO::PARAM_INT);
    $statement->execute();
    $car = $statement->fetch();
}

if (!$validId) {
    http_response_code(400);
} elseif (!$car) {
    http_response_code(404);
}

if ($car && $_SERVER['REQUEST_METHOD'] === 'POST') {
    admin_verify_csrf_token();
    $updatedCar = admin_validate_car_input($_POST, $errors);

    if (!$errors) {
        $imagePath = admin_store_car_image(isset($_FILES['image']) ? $_FILES['image'] : array(), $errors);
        if ($imagePath === false) {
            $updatedCar['image'] = $car['image'];
        } elseif ($imagePath === null) {
            $updatedCar['image'] = $car['image'];
        } else {
            $updatedCar['image'] = $imagePath;
        }
    }

    if (!$errors) {
        $statement = $pdo->prepare(
            'UPDATE cars
            SET brand = :brand,
                model = :model,
                `year` = :year,
                price = :price,
                mileage = :mileage,
                fuel_type = :fuel_type,
                transmission = :transmission,
                description = :description,
                image = :image,
                `condition` = :condition,
                `status` = :status
            WHERE id = :id'
        );
        $updatedCar['id'] = (int) $car['id'];
        $statement->execute($updatedCar);
        header('Location: cars.php?notice=updated');
        exit;
    }

    $updatedCar['id'] = $car['id'];
    $car = $updatedCar;
}

$adminTitle = $car ? 'Edit ' . $car['brand'] . ' ' . $car['model'] : 'Edit Car';
include __DIR__ . '/includes/header.php';
?>

<?php if (!$car): ?>
    <div class="admin-alert admin-alert-error" role="alert">
        <?= $validId ? 'This vehicle could not be found.' : 'A valid vehicle ID is required.' ?>
        <a href="cars.php">Return to the car list.</a>
    </div>
<?php else: ?>
    <p class="admin-page-intro">Update this listing or change its availability.</p>
    <?php include __DIR__ . '/includes/car-form.php'; ?>
<?php endif; ?>

<?php include __DIR__ . '/includes/footer.php'; ?>
