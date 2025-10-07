<?php
session_start();
include 'db_connect.php'; // Your DB connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $remember = isset($_POST['remember']);

    // Fetch user
    $stmt = $conn->prepare("SELECT * FROM users WHERE username=? OR email=? LIMIT 1");
    $stmt->bind_param("ss", $username, $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        // Start session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['fullname'] = $user['fullname'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role']; // optional: admin/user
        $_SESSION['last_activity'] = time(); // for session timeout

        // Remember Me cookie (7 days)
        if ($remember) {
            setcookie("remember_user", json_encode([
                'id'=>$user['id'],
                'fullname'=>$user['fullname'],
                'username'=>$user['username'],
                'role'=>$user['role']
            ]), time() + (7*24*60*60), "/");
        }

        header("Location: index.php");
        exit();
    } else {
        echo "<script>alert('Invalid username/email or password'); window.location.href='login.html';</script>";
        exit();
    }
} else {
    header("Location: login.html");
    exit();
}
?>
