<?php
header('Content-Type: application/json'); // Return JSON
$host = "localhost"; // usually localhost
$user = "root";      // your DB username
$pass = "";          // your DB password
$db = "ivory";       // your DB name

$conn = new mysqli($host, $user, $pass, $db);
if($conn->connect_error){
    echo json_encode([]);
    exit;
}

// Fetch latest 5 events
$sql = "SELECT * FROM events ORDER BY event_date DESC LIMIT 5";
$result = $conn->query($sql);

$events = [];
if($result->num_rows > 0){
    while($row = $result->fetch_assoc()){
        $events[] = $row;
    }
}
echo json_encode($events);
$conn->close();
?>
