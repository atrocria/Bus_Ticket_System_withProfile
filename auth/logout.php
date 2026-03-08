<?php
// 1. Start the session so we know which session to destroy
session_start();

// 2. Clear all the session variables (user_id, role, name)
session_unset();

// 3. Destroy the actual session completely
session_destroy();

// 4. Redirect the user back to the login page
header("Location: login.php");
exit();
?>