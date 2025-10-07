<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Welcome - Ivory Bakery</title>
</head>
<body style="font-family:Arial;background:#FFF8E7;text-align:center;padding:40px;">
<h1>Welcome, <?php echo $_SESSION['fullname']; ?>!</h1>
<p>You have successfully logged in to Ivory Bakery ☕🍰</p>
<a href="logout.php" style="color:#6B4226;font-weight:bold;">Logout</a>
</body>
</html>
