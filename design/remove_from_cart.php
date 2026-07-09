<?php 
include("../inc/coon.php");
session_start();

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["success" => false, "error" => "User not logged in"]);
    exit;
}

$user_id    = intval($_SESSION['user_id']);
$product_id = intval($_POST['product_id']);

// هات الكمية عشان نرجعها للمخزون
$res = $conn->query("SELECT Quantity FROM cart WHERE user_id='$user_id' AND productid='$product_id'");
if ($res && $res->num_rows > 0) {
    $row = $res->fetch_assoc();
    $qty = intval($row['Quantity']);

    // رجّع الكمية للمخزون
    $conn->query("UPDATE product SET count = count + $qty WHERE id='$product_id'");

    // امسح من الكارت
    $conn->query("DELETE FROM cart WHERE user_id='$user_id' AND productid='$product_id'");
}

// احسب الإجمالي الجديد
$cart_total = 0;
$res2 = $conn->query("SELECT c.Quantity, p.price 
                      FROM cart c 
                      JOIN product p ON c.productid = p.id 
                      WHERE c.user_id='$user_id'");
while ($r = $res2->fetch_assoc()) {
    $cart_total += $r['Quantity'] * $r['price'];
}

echo json_encode([
    "success"    => true,
    "cart_total" => number_format($cart_total, 2) // ✅ تنسيق عشان يطلع 0.00
]);
