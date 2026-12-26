<?php

require __DIR__ . '/config/database.php';

$pageTitle = 'Vehicle Inventory | Premier Auto Motors';
$activePage = 'inventory';
$escape = function ($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};
$errors = array();
$readFilter = function ($name) use (&$errors) {
    if (!isset($_GET[$name])) {
        return '';
    }

    if (!is_string($_GET[$name])) {
        $errors[] = 'Please provide one value for the ' . str_replace('_', ' ', $name) . ' filter.';
        return '';
    }

    return trim($_GET[$name]);
};

$make = $readFilter('make');
$model = $readFilter('model');
$condition = $readFilter('condition');
$minimumYearValue = $readFilter('min_year');
$maximumYearValue = $readFilter('max_year');
$minimumPriceValue = $readFilter('min_price');
$maximumPriceValue = $readFilter('max_price');
$maximumYearAllowed = (int) date('Y') + 1;

if (strlen($make) > 80) {
    $errors[] = 'Make must be 80 characters or fewer.';
    $make = '';
}

if (strlen($model) > 100) {
    $errors[] = 'Model must be 100 characters or fewer.';
    $model = '';
}

if ($condition !== '' && !in_array($condition, array('new', 'used'), true)) {
    $errors[] = 'Choose a valid vehicle condition.';
    $condition = '';
}

$parseYear = function ($value, $label) use (&$errors, $maximumYearAllowed) {
    if ($value === '') {
        return null;
    }

    if (!preg_match('/^\d{4}$/D', $value) || (int) $value < 1900 || (int) $value > $maximumYearAllowed) {
        $errors[] = $label . ' must be a year between 1900 and ' . $maximumYearAllowed . '.';
        return null;
    }

    return (int) $value;
};

$parsePrice = function ($value, $label) use (&$errors) {
    if ($value === '') {
        return null;
    }

    if (!preg_match('/^\d{1,10}(?:\.\d{1,2})?$/D', $value)) {
        $errors[] = $label . ' must be a non-negative amount with up to two decimal places.';
        return null;
    }

    return $value;
};

$minimumYear = $parseYear($minimumYearValue, 'Minimum year');
$maximumYear = $parseYear($maximumYearValue, 'Maximum year');
$minimumPrice = $parsePrice($minimumPriceValue, 'Minimum price');
$maximumPrice = $parsePrice($maximumPriceValue, 'Maximum price');

if ($minimumYear !== null && $maximumYear !== null && $minimumYear > $maximumYear) {
    $errors[] = 'Minimum year cannot be greater than maximum year.';
    $minimumYear = null;
    $maximumYear = null;
}

if ($minimumPrice !== null && $maximumPrice !== null && (float) $minimumPrice > (float) $maximumPrice) {
    $errors[] = 'Minimum price cannot be greater than maximum price.';
    $minimumPrice = null;
    $maximumPrice = null;
}

$makes = $pdo->query(
    "SELECT DISTINCT brand
    FROM cars
    WHERE `status` = 'available' AND brand <> ''
    ORDER BY brand"
)->fetchAll(PDO::FETCH_COLUMN);

$conditions = array("`status` = :status");
$parameters = array(':status' => 'available');

if ($make !== '') {
    $conditions[] = 'brand = :make';
    $parameters[':make'] = $make;
}

if ($model !== '') {
    $conditions[] = 'model LIKE :model';
    $parameters[':model'] = '%' . $model . '%';
}

if ($condition !== '') {
    $conditions[] = '`condition` = :condition';
    $parameters[':condition'] = $condition;
}

if ($minimumYear !== null) {
    $conditions[] = '`year` >= :minimum_year';
    $parameters[':minimum_year'] = $minimumYear;
}

if ($maximumYear !== null) {
    $conditions[] = '`year` <= :maximum_year';
    $parameters[':maximum_year'] = $maximumYear;
}

if ($minimumPrice !== null) {
    $conditions[] = 'price >= :minimum_price';
    $parameters[':minimum_price'] = $minimumPrice;
}

if ($maximumPrice !== null) {
    $conditions[] = 'price <= :maximum_price';
    $parameters[':maximum_price'] = $maximumPrice;
}

$sql = "SELECT id, brand, model, `year`, mileage, fuel_type, transmission, price, image, `condition`
    FROM cars
    WHERE " . implode(' AND ', $conditions) . "
    ORDER BY created_at DESC";
$statement = $pdo->prepare($sql);

foreach ($parameters as $name => $value) {
    $type = is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR;
    $statement->bindValue($name, $value, $type);
}

$statement->execute();
$cars = $statement->fetchAll();

include __DIR__ . '/includes/header.php';
?>

<main class="inventory-page">
    <section class="page-top">
        <div class="container">
            <nav class="page-breadcrumb" aria-label="Breadcrumb">
                <a href="index.php">Home</a>
                <span aria-hidden="true">/</span>
                <span aria-current="page">Inventory</span>
            </nav>
            <p class="eyebrow"><span></span> Find your perfect drive</p>
            <h1>Our <span>Inventory</span></h1>
            <p class="page-top-copy">Explore our selection and narrow it down to the vehicle that fits you.</p>
        </div>
    </section>

    <div class="container inventory-content">
        <section class="inventory-search finder-panel" aria-label="Filter available vehicles">
            <div class="finder-tabs" role="group" aria-label="Vehicle condition">
                <button class="finder-tab <?= $condition === '' ? 'is-active' : '' ?>" type="button" data-condition="">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 14.5 5 9h14l2 5.5V19h-2v-2H5v2H3v-4.5ZM5 14h14M7 11h.01M17 11h.01M7 6l1-2h8l1 2"/></svg>
                    All Vehicles
                </button>
                <button class="finder-tab <?= $condition === 'new' ? 'is-active' : '' ?>" type="button" data-condition="new">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m12 3 2.2 5.1 5.5.5-4.2 3.6 1.3 5.4-4.8-2.9-4.8 2.9 1.3-5.4-4.2-3.6 5.5-.5L12 3Z"/></svg>
                    New Cars
                </button>
                <button class="finder-tab <?= $condition === 'used' ? 'is-active' : '' ?>" type="button" data-condition="used">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m14 4 6 6-9.5 9.5H4.5v-6L14 4ZM12 6l6 6M4.5 19.5l4-4"/></svg>
                    Used Cars
                </button>
            </div>

            <form class="vehicle-search" action="inventory.php" method="get">
                <input type="hidden" name="condition" id="vehicle-condition" value="<?= $escape($condition) ?>">
                <label class="search-field">
                    <span>Make</span>
                    <select name="make">
                        <option value="">All Makes</option>
                        <?php foreach ($makes as $availableMake): ?>
                            <option value="<?= $escape($availableMake) ?>" <?= $make === $availableMake ? 'selected' : '' ?>><?= $escape($availableMake) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label class="search-field">
                    <span>Model</span>
                    <input type="text" name="model" value="<?= $escape($model) ?>" maxlength="100" placeholder="Any model">
                </label>
                <label class="search-field search-year">
                    <span>Min Year</span>
                    <input type="number" name="min_year" min="1900" max="<?= $maximumYearAllowed ?>" value="<?= $escape($minimumYearValue) ?>" placeholder="From">
                </label>
                <label class="search-field search-year">
                    <span>Max Year</span>
                    <input type="number" name="max_year" min="1900" max="<?= $maximumYearAllowed ?>" value="<?= $escape($maximumYearValue) ?>" placeholder="To">
                </label>
                <label class="search-field search-price">
                    <span>Min Price (DT)</span>
                    <input type="number" name="min_price" min="0" step="1000" value="<?= $escape($minimumPriceValue) ?>" placeholder="Min price">
                </label>
                <label class="search-field search-price">
                    <span>Max Price (DT)</span>
                    <input type="number" name="max_price" min="0" step="1000" value="<?= $escape($maximumPriceValue) ?>" placeholder="Max price">
                </label>
                <button class="button button-primary search-submit" type="submit">
                    <svg viewBox="0 0 20 20" aria-hidden="true"><circle cx="8.5" cy="8.5" r="5.5"/><path d="m13 13 4 4"/></svg>
                    Search Vehicles
                </button>
            </form>
        </section>

        <?php if ($errors): ?>
            <div class="filter-errors" role="alert">
                <strong>Please review your filters:</strong>
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?= $escape($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <div class="inventory-results-heading">
            <div>
                <p class="eyebrow"><span></span> Available now</p>
                <h2>Showing <?= count($cars) ?> vehicle<?= count($cars) === 1 ? '' : 's' ?></h2>
            </div>
            <a class="text-link" href="inventory.php">Clear filters</a>
        </div>

        <?php if ($cars): ?>
            <div class="vehicle-grid">
                <?php foreach ($cars as $car): ?>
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
                                <span><?= $escape($car['fuel_type']) ?></span>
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
            <div class="inventory-empty">
                <span class="empty-icon" aria-hidden="true">
                    <svg viewBox="0 0 32 32"><path d="m4 20 2-7h20l2 7v7h-3v-3H7v3H4v-7ZM7 19h18M10 13l1.5-4h9l1.5 4M9 16h.01M23 16h.01"/></svg>
                </span>
                <h3><?= $make !== '' || $model !== '' || $condition !== '' || $minimumYear !== null || $maximumYear !== null || $minimumPrice !== null || $maximumPrice !== null ? 'No vehicles match these filters.' : 'No vehicles are listed yet.' ?></h3>
                <p>Check back soon for available vehicles, or contact the showroom and we’ll be happy to help.</p>
                <a class="button button-primary" href="contact.php">Contact the Showroom</a>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
