<?php

$carFormValues = array(
    'brand' => isset($car['brand']) ? $car['brand'] : '',
    'model' => isset($car['model']) ? $car['model'] : '',
    'year' => isset($car['year']) ? $car['year'] : '',
    'price' => isset($car['price']) ? $car['price'] : '',
    'mileage' => isset($car['mileage']) ? $car['mileage'] : '',
    'fuel_type' => isset($car['fuel_type']) ? $car['fuel_type'] : '',
    'transmission' => isset($car['transmission']) ? $car['transmission'] : '',
    'description' => isset($car['description']) ? $car['description'] : '',
    'condition' => isset($car['condition']) ? $car['condition'] : '',
    'status' => isset($car['status']) ? $car['status'] : 'available',
    'image' => isset($car['image']) ? $car['image'] : '',
);
?>
<?php if (!empty($errors)): ?>
    <div class="admin-alert admin-alert-error" role="alert">
        <strong>Please correct the following:</strong>
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?= admin_escape($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<section class="admin-card">
    <form class="admin-form" method="post" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?= admin_escape(admin_csrf_token()) ?>">
        <div class="admin-form-grid">
            <label>
                <span>Brand</span>
                <input type="text" name="brand" required maxlength="80" value="<?= admin_escape($carFormValues['brand']) ?>">
            </label>
            <label>
                <span>Model</span>
                <input type="text" name="model" required maxlength="100" value="<?= admin_escape($carFormValues['model']) ?>">
            </label>
            <label>
                <span>Year</span>
                <input type="number" name="year" required min="1900" max="<?= (int) date('Y') + 1 ?>" value="<?= admin_escape($carFormValues['year']) ?>">
            </label>
            <label>
                <span>Price (DT)</span>
                <input type="number" name="price" required min="0" step="0.01" value="<?= admin_escape($carFormValues['price']) ?>">
            </label>
            <label>
                <span>Mileage (km)</span>
                <input type="number" name="mileage" required min="0" step="1" value="<?= admin_escape($carFormValues['mileage']) ?>">
            </label>
            <label>
                <span>Fuel type</span>
                <input type="text" name="fuel_type" required maxlength="40" value="<?= admin_escape($carFormValues['fuel_type']) ?>" placeholder="Petrol, Diesel, Hybrid...">
            </label>
            <label>
                <span>Transmission</span>
                <input type="text" name="transmission" required maxlength="40" value="<?= admin_escape($carFormValues['transmission']) ?>" placeholder="Automatic or Manual">
            </label>
            <label>
                <span>Condition</span>
                <select name="condition" required>
                    <option value="">Choose condition</option>
                    <option value="new" <?= $carFormValues['condition'] === 'new' ? 'selected' : '' ?>>New</option>
                    <option value="used" <?= $carFormValues['condition'] === 'used' ? 'selected' : '' ?>>Used</option>
                </select>
            </label>
            <label>
                <span>Availability</span>
                <select name="status" required>
                    <option value="available" <?= $carFormValues['status'] === 'available' ? 'selected' : '' ?>>Available</option>
                    <option value="reserved" <?= $carFormValues['status'] === 'reserved' ? 'selected' : '' ?>>Reserved</option>
                    <option value="sold" <?= $carFormValues['status'] === 'sold' ? 'selected' : '' ?>>Sold</option>
                </select>
            </label>
            <label class="admin-form-wide">
                <span>Description</span>
                <textarea name="description" rows="5" required maxlength="60000"><?= admin_escape($carFormValues['description']) ?></textarea>
            </label>
            <label class="admin-form-wide">
                <span>Vehicle image</span>
                <input type="file" name="image" accept="image/jpeg,image/png">
                <small class="admin-help">JPEG or PNG, up to 2 MB. Leave empty to keep the current image.</small>
                <?php if ($carFormValues['image'] !== ''): ?>
                    <span class="admin-current-image">
                        <img src="../<?= admin_escape($carFormValues['image']) ?>" alt="Current vehicle image">
                        Current image
                    </span>
                <?php endif; ?>
            </label>
        </div>
        <div class="admin-form-actions">
            <a class="button button-outline" href="cars.php">Cancel</a>
            <button class="button button-primary" type="submit"><?= admin_escape($submitLabel) ?></button>
        </div>
    </form>
</section>
