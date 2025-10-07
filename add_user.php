<?php
include 'db_connect.php';

$username = $_POST['username'];
$fullname = $_POST['fullname'];
$email = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

// Check if username/email exists
$stmt = $conn->prepare("SELECT id FROM users WHERE username=? OR email=?");
$stmt->bind_param("ss",$username,$email);
$stmt->execute();
$result = $stmt->get_result();
if($result->num_rows > 0){
    echo json_encode(['status'=>'error','message'=>'Username or Email already exists']);
    exit();
}

// Insert new user
$stmt = $conn->prepare("INSERT INTO users (username, fullname, email, password) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss",$username,$fullname,$email,$password);
if($stmt->execute()){
    echo json_encode(['status'=>'success','message'=>'User added successfully']);
}else{
    echo json_encode(['status'=>'error','message'=>'Error adding user']);
}
?>
