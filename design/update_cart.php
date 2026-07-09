<?php
include("../inc/coon.php");
session_start();

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["error" => "User not logged in"]);
    exit;
}

$user_id      = intval($_SESSION['user_id']);
$product_id   = intval($_POST['product_id']);
$new_quantity = intval($_POST['quantity']);

// الكمية لازم تكون >= 0
if ($new_quantity < 0) $new_quantity = 0;

// هات بيانات الكارت
$cart_q = $conn->query("SELECT Quantity FROM cart WHERE user_id='$user_id' AND productid='$product_id'");
if ($cart_q->num_rows == 0) {
    echo json_encode(["error" => "Product not found in cart"]);
    exit;
}
$old_quantity = intval($cart_q->fetch_assoc()['Quantity']);

// هات بيانات المنتج
$prod_q = $conn->query("SELECT count, price FROM product WHERE id='$product_id'");
if ($prod_q->num_rows == 0) {
    echo json_encode(["error" => "Product not found"]);
    exit;
}
$prod   = $prod_q->fetch_assoc();
$stock  = intval($prod['count']);
$price  = floatval($prod['price']);

// ✅ الكمية الجديدة ما تتعداش المخزون المتاح + الكمية القديمة
$max_allowed = $old_quantity + $stock;
if ($new_quantity > $max_allowed) {
    $new_quantity = $max_allowed;
}

// فرق الكمية
$diff = $new_quantity - $old_quantity;

// لو الكمية صفر → امسح من الكارت وارجع المخزون القديم
if ($new_quantity == 0) {
    $conn->query("DELETE FROM cart WHERE user_id='$user_id' AND productid='$product_id'");
    $conn->query("UPDATE product SET count = count + $old_quantity WHERE id='$product_id'");

    // بعد الحذف احسب الإجمالي
    $cart_total = 0;
    $res2 = $conn->query("SELECT c.Quantity, p.price 
                          FROM cart c 
                          JOIN product p ON c.productid = p.id 
                          WHERE c.user_id='$user_id'");
    while ($r = $res2->fetch_assoc()) {
        $cart_total += $r['Quantity'] * $r['price'];
    }

    echo json_encode([
        "new_quantity" => 0,
        "item_total"   => 0,
        "cart_total"   => number_format($cart_total, 2)
    ]);
    exit;
}

// ✅ حدث الكمية في الكارت
$conn->query("UPDATE cart SET Quantity='$new_quantity' WHERE user_id='$user_id' AND productid='$product_id'");

// ✅ حدث المخزون بناءً على الفرق بس
if ($diff > 0) {
    $conn->query("UPDATE product SET count = count - $diff WHERE id='$product_id'");
} elseif ($diff < 0) {
    $conn->query("UPDATE product SET count = count + " . abs($diff) . " WHERE id='$product_id'");
}

// احسب إجمالي سعر المنتج
$item_total = $new_quantity * $price;

// احسب إجمالي السلة
$cart_total = 0;
$res = $conn->query("SELECT c.Quantity, p.price 
                     FROM cart c 
                     JOIN product p ON c.productid = p.id 
                     WHERE c.user_id='$user_id'");
while ($r = $res->fetch_assoc()) {
    $cart_total += $r['Quantity'] * $r['price'];
}

// ✨ رجّع النتيجة JSON
echo json_encode([
    "new_quantity" => $new_quantity,
    "item_total"   => number_format($item_total, 2),
    "cart_total"   => number_format($cart_total, 2)
]);
