<?php
require_once 'includes/auth.php';
require_once 'config/database.php';
require_once 'includes/header.php';
?>

<!-- Profile (locked name + email) -->
<section>
    <h2>Profile</h2>
    <h2>--------------------------------</h2>
    <p><strong>Name:</strong> <?= htmlspecialchars($_SESSION['name'] ?? 'N/a') ?></p>
    <p><strong>Email:</strong> <?= htmlspecialchars($_SESSION['email'] ?? 'N/a') ?></p>
</section>

<!-- Profile Photo Upload -->
<section>
    <h3>Profile Photo Upload</h3>
    <form method="POST" action="profile_update.php" enctype="multipart/form-data">
        <!-- Empty box preview -->
        <div style="width:200px; height:200px; border:2px dashed #ccc; display:flex; align-items:center; justify-content:center;">
            <img id="photoPreview" 
                 src="photos/<?= htmlspecialchars($_SESSION['photo'] ?? '') ?>" 
                 alt="Profile Photo" style="max-width:100%; max-height:100%; display:block;">
        </div><br>
        <input type="file" name="photo" accept="image/*" onchange="previewPhoto(event)"><br><br>
        <button type="submit">Update Photo</button>
    </form>
</section>

<!-- Password Update -->
<section>
    <h3>Password Update</h3>
    <form method="POST" action="password_update.php">
        <label>Current Password:</label>
        <input type="password" name="current_password" required><br><br>

        <label>New Password:</label>
        <input type="password" name="new_password" required><br><br>

        <button type="submit">Update Password</button>
    </form>
</section>

<script>
function previewPhoto(event) {
    const file = event.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = e => {
            const preview = document.getElementById('photoPreview');
            preview.src = e.target.result;
            preview.style.display = 'block';
        };
        reader.readAsDataURL(file);
    }
}
</script>

<?php require_once 'includes/footer.php'; ?>