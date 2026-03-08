<?php
// Protect the page
require_once 'includes/auth.php';
require_once 'config/database.php';

// Include the top design!
require_once 'includes/header.php';
?>

<h2>Dashboard</h2>
<br>
<p>Welcome back, <strong><?= htmlspecialchars($_SESSION['name']) ?></strong>!</p>
<p>Your role is: <span style="color: blue; font-weight: bold;"><?= htmlspecialchars($_SESSION['role']) ?></span></p>

<?php 
// Include the bottom closing tags!
require_once 'includes/footer.php'; 
?>