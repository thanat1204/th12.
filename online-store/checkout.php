<?php
session_start();
include "inc/db.php";
include "inc/functions.php";

if (!isLoggedIn()) redirect("login.php");

$uid = $_SESSION['user_id'];

// ดึงตะกร้า
$sql = "
    SELECT cart.*, products.name, products.price, products.stock 
    FROM cart 
    JOIN products ON products.id = cart.product_id
    WHERE cart.user_id = $uid
";
$cart = $conn->query($sql);

if ($cart->num_rows == 0) {
    redirect("cart.php");
}

// เมื่อกดสั่งซื้อ
if ($_POST) {

    // คำนวณราคารวม
    $total = 0;
    while ($c = $cart->fetch_assoc()) {
        $total += $c['quantity'] * $c['price'];
    }

    // บันทึก orders
    $conn->query("INSERT INTO orders(user_id, total) VALUES($uid, $total)");
    $order_id = $conn->insert_id;

    // บันทึกรายการสินค้าทั้งหมด
    $cart->data_seek(0); // reset cursor
    while ($c = $cart->fetch_assoc()) {
        $pid = $c['product_id'];
        $qty = $c['quantity'];
        $price = $c['price'];

        $conn->query("
            INSERT INTO order_items(order_id, product_id, quantity, price)
            VALUES($order_id, $pid, $qty, $price)
        ");

        // ตัดสต็อกสินค้า
        $conn->query("
            UPDATE products SET stock = stock - $qty WHERE id = $pid
        ");
    }

    // ล้างตะกร้า
    $conn->query("DELETE FROM cart WHERE user_id=$uid");

    redirect("order_success.php?id=$order_id");
}

include "inc/header.php";
?>

<h2 class="text-2xl font-bold mb-4">ยืนยันการสั่งซื้อ</h2>

<div class="bg-white p-4 rounded shadow">

<table class="w-full">
    <thead>
        <tr class="bg-gray-200">
            <th class="p-2">สินค้า</th>
            <th class="p-2">จำนวน</th>
            <th class="p-2">ราคา</th>
        </tr>
    </thead>
    <tbody>
    <?php
    $cart->data_seek(0);
    $total = 0;

    while ($c = $cart->fetch_assoc()):
        $sum = $c['quantity'] * $c['price'];
        $total += $sum;
    ?>
        <tr>
            <td class="p-2"><?= $c['name'] ?></td>
            <td class="p-2"><?= $c['quantity'] ?></td>
            <td class="p-2"><?= number_format($sum,2) ?> ฿</td>
        </tr>
    <?php endwhile; ?>
    </tbody>
</table>

<div class="text-right text-xl font-bold mt-4">
    รวมทั้งหมด: <?= number_format($total,2) ?> ฿
</div>

<form method="post" class="text-right mt-6">
    <button class="bg-[#800000] text-white px-6 py-2 rounded">
        ยืนยันสั่งซื้อ
    </button>
</form>

</div>

<?php include "inc/footer.php"; ?>
