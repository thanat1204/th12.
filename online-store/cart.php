<?php
session_start();
include "inc/db.php";
include "inc/functions.php";
include "inc/header.php";

if (!isLoggedIn()) redirect("login.php");

// เพิ่มสินค้าใน cart
if (isset($_GET['add'])) {
    $pid = intval($_GET['add']);
    $uid = $_SESSION['user_id'];

    // เช็คว่ามีในตะกร้าแล้วหรือไม่
    $check = $conn->query("SELECT * FROM cart WHERE user_id=$uid AND product_id=$pid");
    if ($check->num_rows > 0) {
        $conn->query("UPDATE cart SET quantity = quantity + 1 WHERE user_id=$uid AND product_id=$pid");
    } else {
        $conn->query("INSERT INTO cart(user_id, product_id, quantity) VALUES($uid, $pid, 1)");
    }
    redirect("cart.php");
}

// อัปเดตจำนวน
if ($_POST && isset($_POST['update_cart'])) {
    foreach ($_POST['qty'] as $cid => $qty) {
        $qty = max(1, intval($qty));
        $conn->query("UPDATE cart SET quantity=$qty WHERE id=$cid");
    }
}

// ลบสินค้า
if (isset($_GET['delete'])) {
    $cid = intval($_GET['delete']);
    $conn->query("DELETE FROM cart WHERE id=$cid");
    redirect("cart.php");
}

$uid = $_SESSION['user_id'];
$sql = "
    SELECT cart.*, products.name, products.price, products.image
    FROM cart 
    JOIN products ON products.id = cart.product_id
    WHERE cart.user_id = $uid
";
$res = $conn->query($sql);
?>

<h2 class="text-2xl font-bold mb-4">ตะกร้าสินค้า</h2>

<form method="post">
<table class="w-full bg-white shadow rounded">
    <thead>
        <tr class="bg-gray-200">
            <th class="p-2">สินค้า</th>
            <th class="p-2">ราคา</th>
            <th class="p-2">จำนวน</th>
            <th class="p-2">รวม</th>
            <th></th>
        </tr>
    </thead>
    <tbody>

<?php
$total = 0;
while ($c = $res->fetch_assoc()):
    $sum = $c['quantity'] * $c['price'];
    $total += $sum;
?>
<tr>
    <td class="p-2 flex gap-3">
        <img src="assets/img/<?= $c['image'] ?>" class="w-16 h-16 object-cover rounded">
        <span><?= $c['name'] ?></span>
    </td>
    <td class="p-2 text-red-600 font-bold"><?= number_format($c['price'],2) ?> ฿</td>
    <td class="p-2">
        <input type="number" name="qty[<?= $c['id'] ?>]" value="<?= $c['quantity'] ?>" 
               class="border w-16 text-center p-1">
    </td>
    <td class="p-2 text-green-600 font-bold"><?= number_format($sum,2) ?> ฿</td>
    <td class="p-2">
        <a href="?delete=<?= $c['id'] ?>" class="text-red-600">ลบ</a>
    </td>
</tr>
<?php endwhile; ?>

    </tbody>
</table>

<div class="text-right mt-4 text-xl">
    ยอดรวมทั้งหมด: 
    <span class="font-bold text-green-600"><?= number_format($total,2) ?> ฿</span>
</div>

<div class="flex justify-between mt-4">
    <button name="update_cart"
        class="bg-gray-800 text-white px-4 py-2 rounded">อัปเดตตะกร้า</button>
    <a href="checkout.php" 
        class="bg-[#800000] text-white px-4 py-2 rounded">ดำเนินการสั่งซื้อ</a>
</div>
</form>

<?php include "inc/footer.php"; ?>
