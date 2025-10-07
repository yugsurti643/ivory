<?php
include 'db_connect.php';

$search = isset($_GET['search']) ? $_GET['search'] : '';
$stmt = $conn->prepare("SELECT id, username, fullname, email FROM users WHERE username LIKE ? OR email LIKE ? ORDER BY id DESC");
$like = "%$search%";
$stmt->bind_param("ss",$like,$like);
$stmt->execute();
$result = $stmt->get_result();
$users = [];
while($row = $result->fetch_assoc()){
    $users[] = $row;
}
echo json_encode($users);
?>
