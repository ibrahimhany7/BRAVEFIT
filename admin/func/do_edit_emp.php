<?php
$conn=new mysqli("localhost","root","","project");
  
$id=$_GET['id'];

$name=$_POST['name'];
$pass=$_POST['pass'];
$email=$_POST['email'];
$image=$_POST['image'];
$gender=$_POST['gender'];
$pr=$_POST['pr'];

 if($_FILES['name']['erroro']==0){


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



$edit="UPDATE employee SET username='$name',password='$pass',email='$email',gender='$gender',pr='$pr',img='$new_name' WHERE id='$id'";

 }else{
    $edit="UPDATE employee SET username='$name',password='$pass',email='$email',gender='$gender',pr='$pr' WHERE id='$id'";
 }


$conn->query($edit);
header("location:../employee.php");