<?php

require __DIR__ . '/config/database.php';
require __DIR__ . '/includes/form-security.php';

$pageTitle = 'Book a Test Drive | Premier Auto Motors';
$activePage = 'contact';
$escape = function ($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};
$errors = array();
$values = array(
    'customer_name' => '',
    'email' => '',
    'phone' => '',
    'car_id' => '',
    'preferred_date' => '',
    'preferred_time' => '',
);
$successMessage = public_form_take_flash('test_drive');
$readPost = function ($name) {
    return isset($_POST[$name]) && is_string($_POST[$name]) ? trim($_POST[$name]) : '';
};
$cars = $pdo->query(
    "SELECT id, brand, model, `year`
    FROM cars
    WHERE `status` = 'available'
    ORDER BY brand, model, `year` DESC"
)->fetchAll();
$carsById = array();

foreach ($cars as $car) {
    $carsById[(int) $car['id']] = $car;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' && isset($_GET['car_id'])) {
    if (is_string($_GET['car_id']) && ctype_digit($_GET['car_id']) && (int) $_GET['car_id'] > 0) {
        $requestedCarId = (int) $_GET['car_id'];
        if (isset($carsById[$requestedCarId])) {
            $values['car_id'] = (string) $requestedCarId;
        } else {
            $errors[] = 'That vehicle is not currently available. Choose another vehicle.';
        }
    } else {
        $errors[] = 'Choose a valid available vehicle.';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (array('customer_name', 'email', 'phone', 'car_id', 'preferred_date', 'preferred_time') as $name) {
        $values[$name] = $readPost($name);
    }

    foreach (array('car_id', 'preferred_date', 'preferred_time') as $name) {
        if (isset($_POST[$name]) && !is_string($_POST[$name])) {
            $errors[] = 'Choose a valid vehicle, date, and time.';
            break;
        }
    }

    if (!public_form_verify_csrf_token('test_drive')) {
        http_response_code(400);
        $errors[] = 'The form expired. Reload the page and try again.';
    }

    if ($values['customer_name'] === '' || strlen($values['customer_name']) > 120) {
        $errors[] = 'Customer name is required and must be 120 characters or fewer.';
    }

    if (strlen($values['email']) > 120 || !filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Enter a valid email address (maximum 120 characters).';
    }

    if ($values['phone'] === '' || strlen($values['phone']) > 30 || !preg_match('/^[0-9+(). -]+$/D', $values['phone'])) {
        $errors[] = 'A valid phone number is required (maximum 30 characters).';
    }

    $carId = ctype_digit($values['car_id']) ? (int) $values['car_id'] : 0;
    if ($carId < 1) {
        $errors[] = 'Select a vehicle that is currently available.';
    } elseif (!isset($carsById[$carId])) {
        $errors[] = 'That vehicle is no longer available. Please choose another vehicle.';
    }

    $dateIsValid = preg_match('/^\d{4}-\d{2}-\d{2}$/D', $values['preferred_date'])
        && checkdate(
            (int) substr($values['preferred_date'], 5, 2),
            (int) substr($values['preferred_date'], 8, 2),
            (int) substr($values['preferred_date'], 0, 4)
        );
    if (!$dateIsValid || $values['preferred_date'] < date('Y-m-d')) {
        $errors[] = 'Choose a valid date that is today or later.';
    }

    if (!preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d$/D', $values['preferred_time'])) {
        $errors[] = 'Choose a valid preferred time.';
    }

    if (!$errors) {
        $statement = $pdo->prepare(
            'INSERT INTO test_drives
                (customer_name, email, phone, car_id, preferred_date, preferred_time)
            SELECT
                :customer_name, :email, :phone, c.id, :preferred_date, :preferred_time
            FROM cars c
            WHERE c.id = :car_id AND c.`status` = \'available\''
        );
        $statement->execute(array(
            ':customer_name' => $values['customer_name'],
            ':email' => $values['email'],
            ':phone' => $values['phone'],
            ':car_id' => $carId,
            ':preferred_date' => $values['preferred_date'],
            ':preferred_time' => $values['preferred_time'] . ':00',
        ));

        if ($statement->rowCount() !== 1) {
            $errors[] = 'That vehicle is no longer available. Please choose another vehicle.';
        } else {
            public_form_set_flash('test_drive', 'Your test-drive request has been received. The showroom will contact you to confirm.');
            header('Location: book-test-drive.php');
            exit;
        }
    }
}

$csrfToken = public_form_csrf_token('test_drive');
include __DIR__ . '/includes/header.php';
?>

<main class="public-form-page">
    <section class="page-top">
        <div class="container">
            <nav class="page-breadcrumb" aria-label="Breadcrumb">
                <a href="index.php">Home</a>
                <span aria-hidden="true">/</span>
                <span aria-current="page">Book a Test Drive</span>
            </nav>
            <p class="eyebrow"><span></span> Get behind the wheel</p>
            <h1>Book a <span>Test Drive</span></h1>
            <p class="page-top-copy">Choose an available vehicle and tell us when you would like to visit.</p>
        </div>
    </section>

    <div class="container public-form-content">
        <div class="public-form-layout">
            <aside class="public-form-note">
                <p class="eyebrow"><span></span> Your next drive</p>
                <h2>Experience it for yourself.</h2>
                <p>Send us your preferred date and time. A showroom team member will follow up to confirm your appointment.</p>
                <a class="public-contact-phone" href="tel:+216 73 456 780">+216 73 456 780</a>
                <p class="public-form-note-help">Submitting this form is a request; your appointment is confirmed by the showroom.</p>
            </aside>

            <section class="public-form-card" aria-label="Test-drive booking form">
                <?php if ($successMessage !== ''): ?>
                    <div class="public-form-feedback public-form-success" role="status"><?= $escape($successMessage) ?></div>
                <?php endif; ?>

                <?php if ($errors): ?>
                    <div class="public-form-feedback public-form-errors" role="alert">
                        <strong>Please review your request:</strong>
                        <ul>
                            <?php foreach ($errors as $error): ?>
                                <li><?= $escape($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <?php if (!$cars): ?>
                    <div class="public-form-feedback public-form-errors" role="status">
                        No vehicles are currently available for test drives. Please check back soon or contact the showroom.
                    </div>
                <?php endif; ?>

                <form class="public-form" action="book-test-drive.php" method="post">
                    <input type="hidden" name="csrf_token" value="<?= $escape($csrfToken) ?>">
                    <div class="public-form-grid">
                        <label class="public-form-field">
                            <span>Customer Name *</span>
                            <input type="text" name="customer_name" required maxlength="120" autocomplete="name" value="<?= $escape($values['customer_name']) ?>">
                        </label>
                        <label class="public-form-field">
                            <span>Email *</span>
                            <input type="email" name="email" required maxlength="120" autocomplete="email" value="<?= $escape($values['email']) ?>">
                        </label>
                        <label class="public-form-field">
                            <span>Phone *</span>
                            <input type="tel" name="phone" required maxlength="30" autocomplete="tel" value="<?= $escape($values['phone']) ?>">
                        </label>
                        <label class="public-form-field">
                            <span>Selected Car *</span>
                            <select name="car_id" required <?= !$cars ? 'disabled' : '' ?>>
                                <option value="">Choose an available vehicle</option>
                                <?php foreach ($cars as $car): ?>
                                    <option value="<?= (int) $car['id'] ?>" <?= $values['car_id'] === (string) $car['id'] ? 'selected' : '' ?>>
                                        <?= $escape($car['brand'] . ' ' . $car['model'] . ' (' . $car['year'] . ')') ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </label>
                        <label class="public-form-field">
                            <span>Preferred Date *</span>
                            <input type="date" name="preferred_date" required min="<?= date('Y-m-d') ?>" value="<?= $escape($values['preferred_date']) ?>">
                        </label>
                        <label class="public-form-field">
                            <span>Preferred Time *</span>
                            <input type="time" name="preferred_time" required step="900" value="<?= $escape($values['preferred_time']) ?>">
                        </label>
                    </div>
                    <div class="public-form-actions">
                        <button class="button button-primary" type="submit" <?= !$cars ? 'disabled' : '' ?>>Request a Test Drive</button>
                    </div>
                </form>
            </section>
        </div>
    </div>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
