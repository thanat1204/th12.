<?php
session_start();
include "inc/db.php";
include "inc/functions.php";
include "inc/header.php";

if (!isLoggedIn()) redirect("login.php");

$uid = $_SESSION['user_id'];

$sql = "SELECT * FROM orders WHERE user_id=$uid ORDER BY id DESC";
$res = $conn->query($sql);
?>

<h2 class="text-2xl font-bold mb-4">ประวัติคำสั่งซื้อ</h2>

<table class="w-full bg-white p-4 rounded shadow">
<tr class="bg-gray-200">
    <th class="p-2">หมายเลข</th>
    <th class="p-2">ยอดรวม</th>
    <th class="p-2">สถานะ</th>
    <th class="p-2">วันที่</th>
    <th></th>
</tr>

<?php while ($o = $res->fetch_assoc()): ?>
<tr>
    <td class="p-2"><?= $o['id'] ?></td>
    <td class="p-2 text-green-600"><?= number_format($o['total'],2) ?> ฿</td>
    <td class="p-2"><?= $o['status'] ?></td>
    <td class="p-2"><?= $o['created_at'] ?></td>
    <td class="p-2">
        <a href="order_view.php?id=<?= $o['id'] ?>" class="text-blue-600">ดูรายละเอียด</a>
    </td>
</tr>
<?php endwhile; ?>
</table>

<?php include "inc/footer.php"; ?>
