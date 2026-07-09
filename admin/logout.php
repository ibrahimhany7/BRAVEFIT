<?php
include "includes/coon.php";
session_start();
if(isset( $_SESSION['Use_id'])){
    $id= $_SESSION['Use_id'];
    $conn->query("UPDATE employee SET is_online=0 Where id=$id");
}
session_unset();
session_destroy();

header("location:index.php");
