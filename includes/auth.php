<?php
// Start the session to check for existing user data
session_start();

// If the user_id session variable is NOT set, they aren't logged in!
if (!isset($_SESSION['user_id'])) {
    // Redirect them back to the login page
    // Note: Using relative path from the current script's directory
    header("Location: auth/login.php"); 
    exit();
}
?>