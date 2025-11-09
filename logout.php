<?php
session_start();

// Destroy all session data
session_unset();
session_destroy();

// ✅ Delete "Remember Me" cookies
setcookie("remember_email", "", time() - 3600, "/");
setcookie("remember_token", "", time() - 3600, "/");

// Redirect to homepage or login page
header("Location: index.php");
exit();

