<?php
include('message.php');

$id = $_GET['id'] ?? 0;
$conn->query("UPDATE conects SET seen = 1 WHERE id = $id");

$res = $conn->query("SELECT * FROM conects WHERE id = $id");
$data = $res->fetch_assoc();
?>

