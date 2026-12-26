<?php

require __DIR__ . '/config/database.php';

$pageTitle = 'Premier Auto Motors | Premium Cars';
$escape = function ($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};

$makes = $pdo->query(
    "SELECT DISTINCT brand
    FROM cars
    WHERE `status` = 'available' AND brand <> ''
    ORDER BY brand"
)->fetchAll(PDO::FETCH_COLUMN);

$featuredCars = $pdo->query(
    "SELECT id, brand, model, `year`, mileage, fuel_type, transmission, price, image, `condition`
    FROM cars
    WHERE `status` = 'available'
    ORDER BY created_at DESC
    LIMIT 3"
)->fetchAll();

$showroomModels = array(
    array('brand' => 'Audi', 'model' => 'A5', 'image' => 'assets/images/A5.jpg'),
    array('brand' => 'Mercedes-Benz', 'model' => 'CLA 250 AMG', 'image' => 'assets/images/CLA250 amg.jpg'),
    array('brand' => 'Mercedes-Benz', 'model' => 'GLE 63 AMG', 'image' => 'assets/images/GLE63 AMG.jpg'),
    array('brand' => 'BMW', 'model' => 'M4', 'image' => 'assets/images/M4.jpg'),
    array('brand' => 'Audi', 'model' => 'Q8', 'image' => 'assets/images/Q8.jpg'),
    array('brand' => 'Audi', 'model' => 'RS6', 'image' => 'assets/images/RS6.jpg'),
    array('brand' => 'BMW', 'model' => 'X6 M', 'image' => 'assets/images/X6M.jpg'),
);

$brandLinks = $makes;
if (!$brandLinks) {
    foreach ($showroomModels as $model) {
        if (!in_array($model['brand'], $brandLinks, true)) {
            $brandLinks[] = $model['brand'];
        }
    }
}

$brandIcons = array(
    'audi' => 'assets/images/brands/icons8-audi-50.png',
    'bmw' => 'assets/images/brands/icons8-bmw-50.png',
    'jeep' => 'assets/images/brands/icons8-jeep-50.png',
    'mercedesbenz' => 'assets/images/brands/icons8-mercedes-benz-100.png',
    'porsche' => 'assets/images/brands/porsche.png',
    'toyota' => 'assets/images/brands/icons8-toyota-50.png',
);

include __DIR__ . '/includes/header.php';
?>

<main>
    <section class="hero" id="home">
        <div class="hero-image" aria-hidden="true">
            <img src="assets/images/M4.jpg" alt="">
        </div>
        <div class="hero-shade" aria-hidden="true"></div>
        <div class="container hero-content">
            <p class="eyebrow"><span></span> Premium car dealership</p>
            <h1>DRIVE YOUR<br><span>DREAM</span> CAR</h1>
            <p class="hero-copy">
                Explore our premium collection of vehicles and<br class="desktop-break">
                find the perfect car that matches your lifestyle.
            </p>
            <div class="hero-actions">
                <a class="button button-primary" href="inventory.php">
                    View Inventory
                    <svg viewBox="0 0 20 20" aria-hidden="true"><path d="M3 10h13M10 4l6 6-6 6"/></svg>
                </a>
                <a class="button button-outline" href="book-test-drive.php">
                    Book a Test Drive
                    <svg viewBox="0 0 20 20" aria-hidden="true"><rect x="3.5" y="5" width="13" height="12" rx="1.5"/><path d="M6.5 3v4M13.5 3v4M3.5 9h13"/></svg>
                </a>
            </div>
        </div>
    </section>

    <section class="container finder-wrap" aria-label="Find a vehicle">
        <div class="finder-panel">
            <div class="finder-tabs" role="group" aria-label="Vehicle condition">
                <button class="finder-tab is-active" type="button" data-condition="">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 14.5 5 9h14l2 5.5V19h-2v-2H5v2H3v-4.5ZM5 14h14M7 11h.01M17 11h.01M7 6l1-2h8l1 2"/></svg>
                    All Vehicles
                </button>
                <button class="finder-tab" type="button" data-condition="new">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m12 3 2.2 5.1 5.5.5-4.2 3.6 1.3 5.4-4.8-2.9-4.8 2.9 1.3-5.4-4.2-3.6 5.5-.5L12 3Z"/></svg>
                    New Cars
                </button>
                <button class="finder-tab" type="button" data-condition="used">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m14 4 6 6-9.5 9.5H4.5v-6L14 4ZM12 6l6 6M4.5 19.5l4-4"/></svg>
                    Used Cars
                </button>
            </div>

            <form class="vehicle-search" action="inventory.php" method="get">
                <input type="hidden" name="condition" id="vehicle-condition" value="">
                <label class="search-field">
                    <span>Make</span>
                    <select name="make">
                        <option value="">Select Make</option>
                        <?php foreach ($makes as $make): ?>
                            <option value="<?= $escape($make) ?>"><?= $escape($make) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label class="search-field">
                    <span>Model</span>
                    <input type="text" name="model" placeholder="Select Model">
                </label>
                <label class="search-field search-year">
                    <span>Min Year</span>
                    <input type="number" name="min_year" min="1900" max="<?= (int) date('Y') + 1 ?>" placeholder="From">
                </label>
                <label class="search-field search-year">
                    <span>Max Year</span>
                    <input type="number" name="max_year" min="1900" max="<?= (int) date('Y') + 1 ?>" placeholder="To">
                </label>
                <label class="search-field search-price">
                    <span>Min Price (DT)</span>
                    <input type="number" name="min_price" min="0" step="1000" placeholder="Min price">
                </label>
                <label class="search-field search-price">
                    <span>Max Price (DT)</span>
                    <input type="number" name="max_price" min="0" step="1000" placeholder="Max price">
                </label>
                <button class="button button-primary search-submit" type="submit">
                    <svg viewBox="0 0 20 20" aria-hidden="true"><circle cx="8.5" cy="8.5" r="5.5"/><path d="m13 13 4 4"/></svg>
                    Search Vehicles
                </button>
            </form>

            <div class="advantages" aria-label="Why choose Premier Auto Motors">
                <article class="advantage">
                    <svg viewBox="0 0 32 32" aria-hidden="true"><path d="m4 19 2.5-7h19L28 19v7h-3v-3H7v3H4v-7ZM7 18h18M10 12l1.5-4h9l1.5 4M9 15h.01M23 15h.01"/></svg>
                    <div><strong>200+</strong><span>Premium Vehicles</span></div>
                </article>
                <article class="advantage">
                    <svg viewBox="0 0 32 32" aria-hidden="true"><path d="M16 3 27 7v8c0 7-4.7 11.6-11 14-6.3-2.4-11-7-11-14V7l11-4Z"/><path d="m11 16 3.2 3.2L21 12"/></svg>
                    <div><strong>100%</strong><span>Quality Guaranteed</span></div>
                </article>
                <article class="advantage">
                    <svg viewBox="0 0 32 32" aria-hidden="true"><path d="M5 18v-3a11 11 0 0 1 22 0v3M5 17H3v7h5v-7H5ZM27 17h2v7h-5v-7h3ZM24 25c-1.6 2-4 3-7 3"/><path d="M15 28h3"/></svg>
                    <div><strong>24/7</strong><span>Customer Support</span></div>
                </article>
                <article class="advantage">
                    <svg viewBox="0 0 32 32" aria-hidden="true"><rect x="4" y="9" width="17" height="19" rx="2"/><path d="M9 14h7M9 19h7M9 24h4M23 6h5v5M19 15l9-9M23 20a5 5 0 1 1-4-4"/></svg>
                    <div><strong>Easy Finance</strong><span>Flexible Options</span></div>
                </article>
            </div>
        </div>
    </section>

    <section class="container brands-section" aria-label="<?= $makes ? 'Browse available vehicle brands' : 'Browse brands in the showroom gallery' ?>">
        <a class="brand-arrow" href="inventory.php" aria-label="View all brands">
            <svg viewBox="0 0 20 20" aria-hidden="true"><path d="m12 4-6 6 6 6"/></svg>
        </a>
        <div class="brand-list">
            <?php foreach ($brandLinks as $brand): ?>
                <?php
                $brandKey = strtolower(preg_replace('/[^A-Za-z0-9]/', '', $brand));
                $brandIcon = isset($brandIcons[$brandKey]) ? $brandIcons[$brandKey] : null;
                ?>
                <a class="brand-item" href="inventory.php?make=<?= rawurlencode($brand) ?>">
                    <span class="brand-mark" aria-hidden="true">
                        <?php if ($brandIcon): ?>
                            <img class="brand-logo" src="<?= $escape($brandIcon) ?>" alt="">
                        <?php else: ?>
                            <?= strtoupper(substr($brand, 0, 1)) ?>
                        <?php endif; ?>
                    </span>
                    <span><?= $escape($brand) ?></span>
                </a>
            <?php endforeach; ?>
        </div>
        <a class="brand-arrow" href="inventory.php" aria-label="View all brands">
            <svg viewBox="0 0 20 20" aria-hidden="true"><path d="m8 4 6 6-6 6"/></svg>
        </a>
    </section>

    <section class="featured-section" id="featured">
        <div class="container">
            <div class="section-heading">
                <div>
                    <p class="eyebrow"><span></span><?= $featuredCars ? 'Handpicked for you' : 'Explore our showroom' ?></p>
                    <h2><?= $featuredCars ? 'Featured' : 'Showroom' ?> <span><?= $featuredCars ? 'Vehicles' : 'Models' ?></span></h2>
                </div>
                <a class="text-link" href="inventory.php">
                    Explore all vehicles
                    <svg viewBox="0 0 20 20" aria-hidden="true"><path d="M3 10h13M10 4l6 6-6 6"/></svg>
                </a>
            </div>

            <?php if ($featuredCars): ?>
                <div class="vehicle-grid">
                    <?php foreach ($featuredCars as $car): ?>
                        <article class="vehicle-card">
                            <a class="vehicle-photo" href="car-details.php?id=<?= (int) $car['id'] ?>">
                                <?php if (!empty($car['image'])): ?>
                                    <img src="<?= $escape($car['image']) ?>" alt="<?= $escape($car['brand'] . ' ' . $car['model']) ?>" loading="lazy">
                                <?php else: ?>
                                    <span class="vehicle-photo-placeholder">Image coming soon</span>
                                <?php endif; ?>
                                <span class="condition-badge"><?= $escape(ucfirst($car['condition'])) ?></span>
                            </a>
                            <div class="vehicle-info">
                                <p class="vehicle-make"><?= $escape($car['brand']) ?></p>
                                <h3><?= $escape($car['model']) ?></h3>
                                <div class="vehicle-specs">
                                    <span><?= (int) $car['year'] ?></span>
                                    <span><?= number_format((int) $car['mileage']) ?> km</span>
                                    <span><?= $escape($car['transmission']) ?></span>
                                </div>
                                <div class="vehicle-card-bottom">
                                    <strong><?= number_format((float) $car['price'], 0) ?> DT</strong>
                                    <a class="button button-small button-outline" href="car-details.php?id=<?= (int) $car['id'] ?>">View Details</a>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="showroom-model-intro">Browse models featured in our showroom. Contact us for current availability, pricing, and vehicle specifications.</p>
                <div class="vehicle-grid showroom-model-grid">
                    <?php foreach ($showroomModels as $model): ?>
                        <?php
                        $modelName = $model['brand'] . ' ' . $model['model'];
                        $contactUrl = 'contact.php?subject=' . rawurlencode('Question about ' . $modelName);
                        ?>
                        <article class="vehicle-card">
                            <a class="vehicle-photo" href="<?= $escape($contactUrl) ?>">
                                <img src="<?= $escape($model['image']) ?>" alt="<?= $escape($modelName) ?>" loading="lazy">
                            </a>
                            <div class="vehicle-info">
                                <p class="vehicle-make"><?= $escape($model['brand']) ?></p>
                                <h3><?= $escape($model['model']) ?></h3>
                                <p class="showroom-model-note">Contact us for current availability and details.</p>
                                <div class="vehicle-card-bottom">
                                    <a class="button button-small button-outline" href="<?= $escape($contactUrl) ?>">Ask about this model</a>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
