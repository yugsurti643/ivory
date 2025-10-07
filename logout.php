<?php
session_start();

// Clear session
session_unset();
session_destroy();

// Optional: clear remember cookie
setcookie("remember_user", "", time() - 3600, "/");

// Redirect to login page
header("Location: login.html");
exit();
?>
