<?php
$conn=new mysqli("localhost","root","","project");

// echo "<pre>";
// print_r($_POST);
// print_r($_FILES);


$img_name=$_FILES['image']['name'];
$img_temp=$_FILES['image']['tmp_name'];
$img_size=$_FILES['image']['size'];

$img_exp=explode(".",$img_name);
$img_ext=end($img_exp);
$extens=["jpg","png","jpeg"];
if(!in_array($img_ext,$extens)){
    echo "imge type eroree";
    exit();
}
if($img_size>3000000){
    echo "file is to large";
    exit();
}
$new_name= time().rand().$img_name;
move_uploaded_file($img_temp,"../img/$new_name");

$name=$_POST['name'];
$pass=$_POST['pass'];
$email=$_POST['email'];
$image=$_POST['image'];
$gender=$_POST['gender'];
$pr=$_POST['pr'];





$insert="INSERT INTO employee( username, password, email, gender, pr, img) VALUES ('$name','$pass','$email','$gender','$pr','$new_name')";

$conn->query($insert);
header("location:../employee.php");