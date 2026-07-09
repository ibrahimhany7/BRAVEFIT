<?php
session_start();
if(!isset($_SESSION['log'])){
   header("location:login.php");
}
include("inc/header.php");
?>

<div class="container">
  <section class="py-5 bg-light">
    <div class="container">
      <div class="row px-4 px-lg-5 py-lg-4 align-items-center">
        <div class="col-lg-6">
          <h1 class="h2 text-uppercase mb-0">Cart</h1>
        </div>
        <div class="col-lg-6 text-lg-right">
          <nav aria-label="breadcrumb">
            <ol class="breadcrumb justify-content-lg-end mb-0 px-0">
              <li class="breadcrumb-item"><a href="index.php">Home</a></li>
              <li class="breadcrumb-item active" aria-current="page">Cart</li>
            </ol>
          </nav>
        </div>
      </div>
    </div>
  </section>

  <section class="py-5">
    <h2 class="h5 text-uppercase mb-4">Shopping cart</h2>
    <div class="row">
      <div class="col-lg-8 mb-4 mb-lg-0">

<?php
$user_id = $_SESSION['user_id'];
$sql = "SELECT c.productid, c.quantity, p.name, p.price, p.img 
        FROM cart c
        JOIN product p ON c.productid = p.id
        WHERE c.user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$total = 0;
?>

<div class="table-responsive mb-4">
  <table class="table">
    <thead class="bg-light">
      <tr>
        <th>Product</th>
        <th>Price</th>
        <th>Quantity</th>
        <th>Total</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($row = $result->fetch_assoc()): 
        $img_array = explode(",", $row['img']);
        $first_img = $img_array[0];
        $subtotal = $row['price'] * $row['quantity'];
        $total += $subtotal;
      ?>
      <tr>
        <td class="pl-0">
          <div class="media align-items-center">
            <img src="admin/img/<?= $first_img ?>" alt="<?= $row['name'] ?>" width="70" />
            <div class="media-body ml-3">
              <strong class="h6"><?= $row['name'] ?></strong>
            </div>
          </div>
        </td>

        <!-- السعر -->
        <td class="price-cell"><?= $row['price'] ?></td>

        <!-- الكمية -->
        <td class="align-middle border-light">
          <div class="border d-flex align-items-center justify-content-between px-3">
            <span class="small text-uppercase text-gray headings-font-family">Quantity</span>
            <div class="quantity" data-id="<?= $row['productid'] ?>">
              <button class="dec-btn p-0"><i class="fas fa-caret-left"></i></button>
              <input class="form-control form-control-sm border-0 shadow-0 p-0 qty-input"
                     type="text"
                     value="<?= $row['quantity'] ?>"
                     readonly/>
              <button class="inc-btn p-0"><i class="fas fa-caret-right"></i></button>
            </div>
          </div>
        </td>

        <!-- الإجمالي -->
        <td class="total-cell"><?= $subtotal ?></td>

<td>
  <a href="#" class="remove-item text-danger" data-id="<?= $row['productid'] ?>">
    <i class="fas fa-trash-alt small"></i>
  </a>
</td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>

        <!-- CART NAV -->
        <div class="bg-light px-4 py-3">
          <div class="row align-items-center text-center">
            <div class="col-md-6 mb-3 mb-md-0 text-md-left">
              <a class="btn btn-link p-0 text-dark btn-sm" href="shop.php"><i class="fas fa-long-arrow-alt-left mr-2"></i>Continue shopping</a>
            </div>
            <div class="col-md-6 text-md-right">
              <a class="btn btn-outline-dark btn-sm" href="checkout.php">Proceed to checkout<i class="fas fa-long-arrow-alt-right ml-2"></i></a>
            </div>
          </div>
        </div>
      </div>

      <!-- ORDER TOTAL -->
<!-- ORDER TOTAL-->
          <!-- ORDER TOTAL-->
<div class="col-lg-4">
  <div class="card border-0 rounded-0 p-lg-4 bg-light">
    <div class="card-body">
      <h5 class="text-uppercase mb-4">Cart total</h5>
      <ul class="list-unstyled mb-0">
        <?php if ($total > 0) { ?>
          <li class="d-flex align-items-center justify-content-between">
            <strong class="text-uppercase small font-weight-bold">Subtotal</strong>
            <span id="subtotal" class="text-muted small">
              $<?= number_format($total, 2) ?>
            </span>
          </li>
          <li class="border-bottom my-2"></li>
          <li class="d-flex align-items-center justify-content-between mb-4">
            <strong class="text-uppercase small font-weight-bold">Total</strong>
            <span id="total">
              $<?= number_format($total, 2) ?>
            </span>
          </li>
        <?php } else { ?>
          <li class="d-flex align-items-center justify-content-between">
            <strong class="text-uppercase small font-weight-bold">Subtotal</strong>
            <span id="subtotal" class="text-muted small">0</span>
          </li>
          <li class="border-bottom my-2"></li>
          <li class="d-flex align-items-center justify-content-between mb-4">
            <strong class="text-uppercase small font-weight-bold">Total</strong>
            <span id="total">0</span>
          </li>
        <?php } ?>
        <li>
          <form action="#">
            <div class="form-group mb-0">
              <input class="form-control" type="text" placeholder="Enter your coupon">
              <button class="btn btn-dark btn-sm btn-block" type="submit">
                <i class="fas fa-gift mr-2"></i>Apply coupon
              </button>
            </div>
          </form>
        </li>
      </ul>
    </div>
  </div>
  </section>
</div>


<script src="js/jquery-3.7.1.min.js"></script>

<script>
$(document).ready(function () {
  // منع تكرار الأحداث
  $(document).off("click", ".inc-btn");
  $(document).off("click", ".dec-btn");
  $(document).off("change", ".qty-input");

  // زر الزيادة
  $(document).on("click", ".inc-btn", function (e) {
    e.preventDefault();
    const parent = $(this).closest(".quantity");
    const input = parent.find(".qty-input");
    let currentQty = parseInt(input.val()) || 1; // لو فاضي أو مش رقم = 1
    let id = parent.data("id");

    updateQuantity(id, currentQty + 1, input);
  });

  // زر الإنقاص
  $(document).on("click", ".dec-btn", function (e) {
    e.preventDefault();
    const parent = $(this).closest(".quantity");
    const input = parent.find(".qty-input");
    let currentQty = parseInt(input.val()) || 1;
    let id = parent.data("id");

    // ماينقصش عن 1
    if (currentQty > 1) {
      updateQuantity(id, currentQty - 1, input);
    } else {
      updateQuantity(id, 1, input);
    }
  });

  // لما المستخدم يكتب يدوي
  $(document).on("change", ".qty-input", function () {
    const input = $(this);
    const parent = input.closest(".quantity");
    let id = parent.data("id");
    let newQty = parseInt(input.val());

    // أي قيمة أقل من 1 تتحول لـ 1
    if (isNaN(newQty) || newQty < 1) {
      newQty = 1;
    }

    updateQuantity(id, newQty, input);
  });

  // دالة تحديث الكمية
  function updateQuantity(productId, quantity, input) {
    $.ajax({
      url: "design/update_cart.php",
      method: "POST",
      data: {
        product_id: productId,
        quantity: quantity
      },
      success: function (response) {
        try {
          const data = JSON.parse(response);

          // تحديث قيمة input باللي راجع من السيرفر
          input.val(data.new_quantity);

          // تحديث الإجمالي للصف
          const row = $('.quantity[data-id="' + productId + '"]').closest("tr");
          row.find(".total-cell").text(data.item_total);

          // تحديث الإجمالي الكلي
          $("#subtotal").text(data.cart_total);
          $("#total").text(data.cart_total);
        } catch (e) {
          console.error("خطأ في الاستجابة:", response);
          input.val(1); // fallback = 1
        }
      },
      error: function () {
        // لو حصل خطأ نخلي الكمية 1
        input.val(1);
      }
    });
  }

  // تخلي أي input يبدأ 1
  $(".qty-input").each(function () {
    if (!$(this).val() || $(this).val() < 1) {
      $(this).val(1);
    }
  });
});

  // زر الحذف
  $(document).on("click", ".remove-item", function (e) {
    e.preventDefault();
    const productId = $(this).data("id");
    const row = $(this).closest("tr");

    $.ajax({
      url: "design/remove_from_cart.php",
      method: "POST",
      data: { product_id: productId },
      success: function (response) {
        try {
          const data = JSON.parse(response);
          if (data.success) {
            // حذف الصف من الجدول
            row.remove();

            // تحديث الإجمالي
            $("#subtotal").text(data.cart_total);
            $("#total").text(data.cart_total);
          }
        } catch (e) {
          console.error("خطأ في الاستجابة:", response);
        }
      }
    });
  });
  

</script>

<?php include("inc/foot.php"); ?>
