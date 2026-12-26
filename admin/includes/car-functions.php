<?php

function admin_validate_car_input($input, &$errors)
{
    $read = function ($name) use ($input) {
        return isset($input[$name]) && is_string($input[$name]) ? trim($input[$name]) : '';
    };

    $car = array(
        'brand' => $read('brand'),
        'model' => $read('model'),
        'year' => $read('year'),
        'price' => $read('price'),
        'mileage' => $read('mileage'),
        'fuel_type' => $read('fuel_type'),
        'transmission' => $read('transmission'),
        'description' => $read('description'),
        'condition' => $read('condition'),
        'status' => $read('status'),
    );

    if ($car['brand'] === '' || strlen($car['brand']) > 80) {
        $errors[] = 'Brand is required and must be 80 characters or fewer.';
    }

    if ($car['model'] === '' || strlen($car['model']) > 100) {
        $errors[] = 'Model is required and must be 100 characters or fewer.';
    }

    if (!preg_match('/^\d{4}$/D', $car['year']) || (int) $car['year'] < 1900 || (int) $car['year'] > (int) date('Y') + 1) {
        $errors[] = 'Enter a valid model year.';
    } else {
        $car['year'] = (int) $car['year'];
    }

    if (!preg_match('/^\d{1,10}(?:\.\d{1,2})?$/D', $car['price'])) {
        $errors[] = 'Enter a non-negative price with up to two decimal places.';
    }

    if (!preg_match('/^\d{1,10}$/D', $car['mileage']) || (float) $car['mileage'] > 9999999) {
        $errors[] = 'Enter a valid non-negative mileage.';
    }

    if ($car['fuel_type'] === '' || strlen($car['fuel_type']) > 40) {
        $errors[] = 'Fuel type is required and must be 40 characters or fewer.';
    }

    if ($car['transmission'] === '' || strlen($car['transmission']) > 40) {
        $errors[] = 'Transmission is required and must be 40 characters or fewer.';
    }

    if ($car['description'] === '' || strlen($car['description']) > 60000) {
        $errors[] = 'Description is required and must be 60,000 characters or fewer.';
    }

    if (!in_array($car['condition'], array('new', 'used'), true)) {
        $errors[] = 'Choose whether the vehicle is new or used.';
    }

    if (!in_array($car['status'], array('available', 'reserved', 'sold'), true)) {
        $errors[] = 'Choose a valid availability status.';
    }

    return $car;
}

function admin_store_car_image($file, &$errors)
{
    if (!is_array($file) || !isset($file['error']) || (int) $file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if ((int) $file['error'] !== UPLOAD_ERR_OK || !isset($file['tmp_name']) || !is_string($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
        $errors[] = 'The image upload did not complete. Please choose the image again.';
        return false;
    }

    $fileSize = filesize($file['tmp_name']);
    if ($fileSize === false || $fileSize > 2 * 1024 * 1024) {
        $errors[] = 'Images must be 2 MB or smaller.';
        return false;
    }

    $imageInfo = @getimagesize($file['tmp_name']);
    $extensions = array(
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
    );

    if ($imageInfo === false || !isset($imageInfo['mime']) || !isset($extensions[$imageInfo['mime']])) {
        $errors[] = 'Choose a valid JPEG or PNG image.';
        return false;
    }

    $fileName = sha1(uniqid((string) mt_rand(), true)) . '.' . $extensions[$imageInfo['mime']];
    $uploadDirectory = dirname(dirname(__DIR__)) . DIRECTORY_SEPARATOR . 'uploads';
    $destination = $uploadDirectory . DIRECTORY_SEPARATOR . $fileName;

    if (!is_dir($uploadDirectory) || !move_uploaded_file($file['tmp_name'], $destination)) {
        $errors[] = 'The image could not be saved in the uploads folder.';
        return false;
    }

    return 'uploads/' . $fileName;
}
