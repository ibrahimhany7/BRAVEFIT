<?php
$conn=new mysqli("localhost","root","","project");

$id=$_GET['id'];
$delete="DELETE FROM employee WHERE id='$id' ";
$conn->query($delete);
header("location:../employee.php");