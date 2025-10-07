<?php
session_start();
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE username=? OR email=? LIMIT 1");
    $stmt->bind_param("ss", $username, $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        // Send user data to JavaScript via JSON
        echo "<script>
            localStorage.setItem('currentUser', JSON.stringify({
                id: '". $user['id'] ."',
                fullname: '". addslashes($user['fullname']) ."',
                username: '". addslashes($user['username']) ."',
                role: '". ($user['role'] ?? 'user') ."'
            }));
            alert('Login successful!');
            window.location.href='index.html';
        </script>";
        exit();
    } else {
        echo "<script>alert('Invalid username/email or password'); window.location.href='login.html';</script>";
        exit();
    }
} else {
    header("Location: signup.html");
    exit();
}
?>
