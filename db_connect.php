<?php
$servername = "localhost";
$db_username = "root"; // your DB username
$db_password = ""; // your DB password
$dbname = "ivory";

$conn = new mysqli($servername, $db_username, $db_password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
