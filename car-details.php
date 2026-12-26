<?php

require __DIR__ . '/config/database.php';

$escape = function ($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};
$brandIcons = array(
    'audi' => 'assets/images/brands/icons8-audi-50.png',
    'bmw' => 'assets/images/brands/icons8-bmw-50.png',
    'jeep' => 'assets/images/brands/icons8-jeep-50.png',
    'mercedesbenz' => 'assets/images/brands/icons8-mercedes-benz-100.png',
    'porsche' => 'assets/images/brands/porsche.png',
    'toyota' => 'assets/images/brands/icons8-toyota-50.png',
);
$car = null;
$pageTitle = 'Vehicle Details | Premier Auto Motors';
$activePage = 'inventory';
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

    if ($car) {
        $pageTitle = $car['brand'] . ' ' . $car['model'] . ' | Premier Auto Motors';
    } else {
        http_response_code(404);
    }
} else {
    http_response_code(400);
}

include __DIR__ . '/includes/header.php';
?>

<main class="detail-page">
    <div class="container">
        <nav class="page-breadcrumb" aria-label="Breadcrumb">
            <a href="index.php">Home</a>
            <span aria-hidden="true">/</span>
            <a href="inventory.php">Inventory</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">Vehicle details</span>
        </nav>

        <?php if (!$car): ?>
            <section class="inventory-empty detail-not-found">
                <span class="empty-icon" aria-hidden="true">
                    <svg viewBox="0 0 32 32"><circle cx="16" cy="16" r="12"/><path d="M16 10v7M16 22h.01"/></svg>
                </span>
                <h1><?= $validId ? 'Vehicle not found' : 'A valid vehicle is required' ?></h1>
                <p><?= $validId ? 'This vehicle may have been removed from the inventory.' : 'Open a vehicle from the inventory to see its details.' ?></p>
                <a class="button button-primary" href="inventory.php">Browse Inventory</a>
            </section>
        <?php else: ?>
            <?php
            $isAvailable = strtolower($car['status']) === 'available';
            $statusLabel = ucfirst(str_replace('_', ' ', $car['status']));
            $contactSubject = 'Question about ' . $car['brand'] . ' ' . $car['model'];
            $brandKey = strtolower(preg_replace('/[^A-Za-z0-9]/', '', $car['brand']));
            $brandIcon = isset($brandIcons[$brandKey]) ? $brandIcons[$brandKey] : null;
            ?>
            <section class="detail-layout">
                <div class="detail-photo">
                    <?php if (!empty($car['image'])): ?>
                        <img src="<?= $escape($car['image']) ?>" alt="<?= $escape($car['brand'] . ' ' . $car['model']) ?>">
                    <?php else: ?>
                        <div class="detail-photo-placeholder">
                            <span class="empty-icon" aria-hidden="true">
                                <svg viewBox="0 0 32 32"><path d="m4 20 2-7h20l2 7v7h-3v-3H7v3H4v-7ZM7 19h18M10 13l1.5-4h9l1.5 4"/></svg>
                            </span>
                            <span>Image coming soon</span>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="detail-summary">
                    <p class="eyebrow"><span></span> <?= $escape(ucfirst($car['condition'])) ?> vehicle</p>
                    <?php if ($brandIcon): ?>
                        <img class="detail-brand-icon" src="<?= $escape($brandIcon) ?>" alt="<?= $escape($car['brand']) ?> logo">
                    <?php endif; ?>
                    <h1><?= $escape($car['brand']) ?><br><?= $escape($car['model']) ?></h1>
                    <p class="detail-price"><?= number_format((float) $car['price'], 0) ?> DT</p>
                    <p class="detail-availability">
                        <span class="availability-dot <?= $isAvailable ? 'is-available' : '' ?>"></span>
                        <?= $escape($statusLabel) ?>
                    </p>

                    <div class="detail-spec-grid">
                        <div class="detail-spec">
                            <span>Year</span>
                            <strong><?= (int) $car['year'] ?></strong>
                        </div>
                        <div class="detail-spec">
                            <span>Mileage</span>
                            <strong><?= number_format((int) $car['mileage']) ?> km</strong>
                        </div>
                        <div class="detail-spec">
                            <span>Fuel type</span>
                            <strong><?= $escape($car['fuel_type']) ?></strong>
                        </div>
                        <div class="detail-spec">
                            <span>Transmission</span>
                            <strong><?= $escape($car['transmission']) ?></strong>
                        </div>
                    </div>

                    <div class="detail-actions">
                        <a class="button button-primary" href="contact.php?subject=<?= rawurlencode($contactSubject) ?>">Contact Showroom</a>
                        <?php if ($isAvailable): ?>
                            <a class="button button-outline" href="book-test-drive.php?car_id=<?= (int) $car['id'] ?>">Book a Test Drive</a>
                        <?php endif; ?>
                    </div>
                </div>
            </section>

            <section class="detail-description">
                <p class="eyebrow"><span></span> About this vehicle</p>
                <h2>Vehicle <span>Overview</span></h2>
                <p><?= $car['description'] !== '' ? nl2br($escape($car['description'])) : 'No description has been provided for this vehicle yet.' ?></p>
            </section>
        <?php endif; ?>
    </div>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
