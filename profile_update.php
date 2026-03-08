<?php
require_once 'includes/auth.php';
require_once 'config/database.php';
require_once 'includes/base.php'; // contains get_file, save_photo

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $f = get_file('photo');

    $photo = $_SESSION['photo'] ?? null;

    if ($f) {
        if (!str_starts_with($f->type, 'image/')) {
            die("File must be an image");
        } else if ($f->size > 1 * 1024 * 1024) {
            die("File too large (max 1MB)");
        }
        $photo = save_photo($f, 'photos');
    }

    $stm = $_db->prepare("UPDATE users SET name=?, email=?, photo=? WHERE id=?");
    $stm->execute([$name, $email, $photo, $_SESSION['id']]);

    $_SESSION['name'] = $name;
    $_SESSION['email'] = $email;
    $_SESSION['photo'] = $photo;

    header("Location: profile.php");
    exit;
}
?>