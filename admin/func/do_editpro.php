<?php

$conn=new mysqli("localhost","root","","project");
$id=$_GET['id'];

$extens = ["jpg", "jpeg", "png"];
$uploaded_images = [];

if (isset($_FILES['image'])) {
    foreach ($_FILES['image']['name'] as $key => $img_name) {
        $img_temp = $_FILES['image']['tmp_name'][$key];
        $img_size = $_FILES['image']['size'][$key];

        $img_exp = explode(".", $img_name);
        $img_ext = strtolower(end($img_exp));

        if (!in_array($img_ext, $extens)) {
            echo "نوع الصورة غير مدعوم: $img_name<br>";
            continue;
        }

        if ($img_size > 3000000) {
            echo "الصورة كبيرة جداً: $img_name<br>";
            continue;
        }

        $new_name = time() . rand(1000, 9999) . "_" . $img_name;
        move_uploaded_file($img_temp, "../img/$new_name");

        $uploaded_images[] = $new_name;
    }
} else {
    echo "لم يتم رفع أي صورة<br>";
}

$image_names_string = implode(",", array_map(function($img) use ($conn) {
    return mysqli_real_escape_string($conn, $img);
}, $uploaded_images));

// تأكد من وجود بيانات POST
if (isset($_POST['name'], $_POST['price'], $_POST['count'], $_POST['descr'], $_POST['category'], $_POST['brand'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $price = (int)$_POST['price'];
    $count = (int)$_POST['count'];
    $descr = mysqli_real_escape_string($conn, $_POST['descr']);
    $category = (int)$_POST['category'];
    $brand = (int)$_POST['brand'];



    // التحديث مع الصور
    $edit = "UPDATE `product` SET 
             name='$name',
             count='$count',
             img='$image_names_string',
             price='$price',
             category='$category',
             brand='$brand',
             dsc='$descr' 
             WHERE id='$id'";

} else {
    // التحديث بدون صور
    $edit = "UPDATE `product` SET 
             name='$name',
             count='$count',
             price='$price',
             category='$category',
             brand='$brand',
             dsc='$descr' 
             WHERE id='$id'";
}

$conn->query($edit);

header("location:../product.php");

?>


