<?php
include 'db_connect.php'; // Make sure this file exists and connects to ivory DB

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $fullname = isset($_POST['fullname']) ? trim($_POST['fullname']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    $confirm_password = isset($_POST['confirm_password']) ? $_POST['confirm_password'] : '';

    // Check empty fields
    if (empty($fullname) || empty($email) || empty($username) || empty($password) || empty($confirm_password)) {
        die("All fields are required.");
    }

    // Check if passwords match
    if ($password !== $confirm_password) {
        die("Passwords do not match. Please go back and try again.");
    }

    // Hash the password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Check if email or username already exists
    $check_stmt = $conn->prepare("SELECT id FROM users WHERE email=? OR username=?");
    $check_stmt->bind_param("ss", $email, $username);
    $check_stmt->execute();
    $check_stmt->store_result();

    if ($check_stmt->num_rows > 0) {
        echo "<script>alert('Email or Username already exists!'); window.history.back();</script>";
        exit;
    }
    $check_stmt->close();

    // Insert into database
    $stmt = $conn->prepare("INSERT INTO users (fullname, email, username, password) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $fullname, $email, $username, $hashed_password);

    if ($stmt->execute()) {
        echo "<script>alert('Registration successful! You can now login.'); window.location.href='login.html';</script>";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>
