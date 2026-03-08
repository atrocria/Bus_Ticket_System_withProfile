<?php
// Get uploaded file info
function get_file($key) {
    $f = $_FILES[$key] ?? null;
    if ($f && $f['error'] == 0) {
        return (object)$f; // cast to object
    }
    return null;
}

// Save photo (crop, resize, unique filename)
function save_photo($f, $folder, $width = 200, $height = 200) {
    $photo = uniqid() . '.jpg';

    require_once __DIR__ . '/../lib/SimpleImage.php'; // safer path
    $img = new SimpleImage();
    $img->fromFile($f->tmp_name)
        ->thumbnail($width, $height)
        ->toFile("$folder/$photo", 'image/jpeg');

    return $photo;
}