<?php
header('Content-Type: application/json');

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $name = htmlspecialchars(strip_tags(trim($_POST['name'])));
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $message = htmlspecialchars(strip_tags(trim($_POST['message'])));

    if(empty($name) || empty($email) || empty($message)){
        echo json_encode(["status"=>"error","message"=>"All fields are required."]);
        exit;
    }

    if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        echo json_encode(["status"=>"error","message"=>"Invalid email address."]);
        exit;
    }

    // CSV file
    $csvFile = 'contact_submissions.csv';
    $csvLine = [$name, $email, $message, date("Y-m-d H:i:s")];
    $file = fopen($csvFile, 'a');
    fputcsv($file, $csvLine);
    fclose($file);

    // JSON file
    $jsonFile = 'contact_submissions.json';
    if(file_exists($jsonFile)){
        $jsonData = json_decode(file_get_contents($jsonFile), true);
    } else {
        $jsonData = [];
    }
    $jsonData[] = ["name"=>$name,"email"=>$email,"message"=>$message,"datetime"=>date("Y-m-d H:i:s")];
    file_put_contents($jsonFile, json_encode($jsonData, JSON_PRETTY_PRINT));

    echo json_encode(["status"=>"success","message"=>"Thank you! Your message has been submitted."]);
}
?>
