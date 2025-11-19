<?php
session_start();
include "../inc/db.php";
include "../inc/functions.php";

if (!isAdmin()) redirect("../index.php");

include "../inc/header.php";
?>

<h2 class="text-2xl font-bold mb-4">คำสั่งซื้อทั้งหมด</h2>

<table class="w-full bg-white rounded shadow">
<tr class="bg-gray-200">
    <th class="p-2">คำสั่งซื้อ</th>
    <th class="p-2">ลูกค้า</th>
    <th class="p-2">ยอดรวม</th>
    <th class="p-2">สถานะ</th>
    <th class="p-2">วันที่</th>
</tr>

<?php
$sql = "
    SELECT orders.*, users.username
    FROM orders
    JOIN users ON users.id = orders.user_id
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
