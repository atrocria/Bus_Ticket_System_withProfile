<?php
// First, require the standard auth file to make sure they are logged in at all
require_once 'auth.php';

// Next, check if their role is NOT 'admin'
if ($_SESSION['role'] !== 'admin') {
    // Stop the page from loading and show an error
    die("<h2 style='color: red;'>Access denied. You do not have admin privileges.</h2>");
}
?>