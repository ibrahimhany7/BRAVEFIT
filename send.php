<?php

include "inc/coon.php";

if ($conn->connect_error) {
    die("فشل الاتصال: " . $conn->connect_error);
}

$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$subject = $_POST['subject'];
$massage = $_POST['massage'];   

$sql = "INSERT INTO conects (name, email, phone, subject, massage) 
        VALUES ('$name', '$email', '$phone', '$subject', '$massage')";

if ($conn->query($sql) === TRUE) {
    echo json_encode(["status" => "success"]);
} else {
    echo json_encode(["status" => "error", "msg" => $conn->error]);
}

$conn->close();
?>
