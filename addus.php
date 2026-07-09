<?php
include "inc/coon.php";

$user=$_POST['user'];
$email=$_POST['email'];
$pass=$_POST['pass'];
$gender=$_POST['gender'];

$insert="INSERT INTO users( name, email, password, gender) VALUES ('$user','$email','$pass','$gender')";

$conn->query($insert);
header("location:regest.php");



