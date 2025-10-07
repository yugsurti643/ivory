<?php
include 'db_connect.php';

$id = $_GET['id'];

$stmt = $conn->prepare("DELETE FROM users WHERE id=?");
$stmt->bind_param("i",$id);
if($stmt->execute()){
    echo json_encode(['status'=>'success','message'=>'User deleted']);
}else{
    echo json_encode(['status'=>'error','message'=>'Error deleting user']);
}
?>
