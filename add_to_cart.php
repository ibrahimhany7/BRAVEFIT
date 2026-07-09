<?php
session_start();
include("inc/coon.php");
// التحقق من الاتصال
if ($conn->connect_error) {
    die("فشل الاتصال: " . $conn->connect_error);
}

// التحقق من تسجيل الدخول
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// 🛠 استقبال product_id و quantity سواء من GET أو POST
$product_id = 0;
$quantity = 1;

if (isset($_POST['product_id'])) {
    $product_id = intval($_POST['product_id']);
    if (isset($_POST['quantity'])) {
        $quantity = max(1, intval($_POST['quantity']));
    }
} elseif (isset($_GET['product_id'])) {
    $product_id = intval($_GET['product_id']);
    // لو عايز تضيف دعم للكمية من GET ممكن تضيف:
    if (isset($_GET['quantity'])) {
        $quantity = max(1, intval($_GET['quantity']));
    }
}

// ✅ التأكد من أن product_id صالح
if ($product_id > 0) {
    // تحقق هل المنتج موجود بالفعل في السلة
    $check_sql = "SELECT quantity FROM cart WHERE user_id = ? AND productid = ?";
    $stmt = $conn->prepare($check_sql);
    $stmt->bind_param("ii", $user_id, $product_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // تحديث الكمية
        $update_sql = "UPDATE cart SET quantity = quantity + ? WHERE user_id = ? AND productid = ?";
        $update_stmt = $conn->prepare($update_sql);
        $update_stmt->bind_param("iii", $quantity, $user_id, $product_id);
        $update_stmt->execute();
    } else {
        // إضافة جديدة
        $insert_sql = "INSERT INTO cart (user_id, productid, quantity) VALUES (?, ?, ?)";
        $insert_stmt = $conn->prepare($insert_sql);
        $insert_stmt->bind_param("iii", $user_id, $product_id, $quantity);
        $insert_stmt->execute();
    }

    // ✅ إعادة التوجيه للسلة
    header("Location: shop.php");
    // exit();
} else {
    echo "<h4 style='color: red; text-align:center;'>❌ لم يتم استقبال معرف المنتج بشكل صحيح.</h4>";
}
?>