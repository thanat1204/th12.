<?php
session_start();
include "../inc/db.php";
include "../inc/functions.php";

if (!isSeller()) redirect("../index.php");

$uid = $_SESSION['user_id'];
$seller = $conn->query("SELECT * FROM sellers WHERE user_id=$uid")->fetch_assoc();
$seller_id = $seller['id'];

include "../inc/header.php";
?>

<h2 class="text-2xl font-bold mb-4">คำสั่งซื้อของร้านฉัน</h2>

<table class="w-full bg-white rounded shadow">
<tr class="bg-gray-200">
    <th class="p-2">คำสั่งซื้อ</th>
    <th class="p-2">ลูกค้า</th>
    <th class="p-2">ยอดรวม</th>
    <th class="p-2">สถานะ</th>
    <th class="p-2">วันที่</th>
</tr>

<?php
// ดึงเฉพาะ order_items ที่สินค้าเป็นของ seller นี้
$sql = "
    SELECT DISTINCT orders.id, orders.user_id, orders.total, orders.status, orders.created_at, users.username
    FROM order_items
    JOIN orders ON orders.id = order_items.order_id
    JOIN products ON products.id = order_items.product_id
    JOIN users ON users.id = orders.user_id
    WHERE products.seller_id = $seller_id
    ORDER BY orders.id DESC
";

$q = $conn->query($sql);

while ($o = $q->fetch_assoc()):
?>
<tr>
    <td class="p-2">#<?= $o['id'] ?></td>
    <td class="p-2"><?= $o['username'] ?></td>
    <td class="p-2 text-green-600 font-bold"><?= number_format($o['total'],2) ?> ฿</td>
    <td class="p-2"><?= $o['status'] ?></td>
    <td class="p-2"><?= $o['created_at'] ?></td>
</tr>
<?php endwhile; ?>

</table>

<?php include "../inc/footer.php"; ?>
