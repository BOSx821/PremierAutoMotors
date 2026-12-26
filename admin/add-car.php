<?php

require __DIR__ . '/includes/auth.php';
require __DIR__ . '/includes/car-functions.php';
admin_require_login();

$adminTitle = 'Add a Car';
$activeAdminPage = 'cars';
$errors = array();
$car = array(
    'brand' => '',
    'model' => '',
    'year' => '',
    'price' => '',
    'mileage' => '',
    'fuel_type' => '',
    'transmission' => '',
    'description' => '',
    'condition' => '',
    'status' => 'available',
    'image' => '',
);
$submitLabel = 'Save Vehicle';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    admin_verify_csrf_token();
    $car = admin_validate_car_input($_POST, $errors);

    if (!$errors) {
        $imagePath = admin_store_car_image(isset($_FILES['image']) ? $_FILES['image'] : array(), $errors);
        if ($imagePath !== false) {
            $car['image'] = $imagePath;
        }
    }

    if (!$errors) {
        $statement = $pdo->prepare(
            'INSERT INTO cars (brand, model, `year`, price, mileage, fuel_type, transmission, description, image, `condition`, `status`)
            VALUES (:brand, :model, :year, :price, :mileage, :fuel_type, :transmission, :description, :image, :condition, :status)'
        );
        $statement->execute($car);
        header('Location: cars.php?notice=added');
        exit;
    }
}

include __DIR__ . '/includes/header.php';
?>

<p class="admin-page-intro">Enter the vehicle details. Only JPEG and PNG images are accepted.</p>
<?php include __DIR__ . '/includes/car-form.php'; ?>

<?php include __DIR__ . '/includes/footer.php'; ?>
