<?php
session_start();
include "../inc/db.php";
include "../inc/functions.php";

if (!isAdmin()) redirect("../index.php");

// อนุมัติสินค้า
if (isset($_GET['approve'])) {
    $pid = intval($_GET['approve']);
    $conn->query("UPDATE products SET approved = 1 WHERE id = $pid");
    redirect("products.php");
}

// ปฏิเสธ -> ลบสินค้า
if (isset($_GET['reject'])) {
    $pid = intval($_GET['reject']);
    $conn->query("DELETE FROM products WHERE id = $pid");
    redirect("products.php");
}

include "../inc/header.php";
?>

<h2 class="text-2xl font-bold mb-4">จัดการสินค้า</h2>

<table class="w-full bg-white rounded shadow">

<tr class="bg-gray-200">
    <th class="p-2">รูป</th>
    <th class="p-2">ชื่อสินค้า</th>
    <th class="p-2">ผู้ขาย</th>
    <th class="p-2">ราคา</th>
    <th class="p-2">สต็อก</th>
    <th class="p-2">สถานะ</th>
    <th class="p-2">จัดการ</th>
</tr>

<?php
$sql = "
    SELECT products.*, sellers.shop_name
    FROM products
    LEFT JOIN sellers ON sellers.id = products.seller_id
    ORDER BY products.id DESC
";

$q = $conn->query($sql);

while ($p = $q->fetch_assoc()):
?>
<tr>
    <td class="p-2">
        <img src="../assets/img/<?= $p['image'] ?>" class="w-16 h-16 object-cover rounded">
    </td>
    <td class="p-2"><?= $p['name'] ?></td>
    <td class="p-2"><?= $p['shop_name'] ?></td>
    <td class="p-2 text-red-600 font-bold"><?= number_format($p['price'],2) ?></td>
    <td class="p-2"><?= $p['stock'] ?></td>
    <td class="p-2">
        <?php if ($p['approved'] == 1): ?>
            <span class="text-green-600 font-bold">อนุมัติแล้ว</span>
        <?php else: ?>
            <span class="text-yellow-600 font-bold">รออนุมัติ</span>
        <?php endif; ?>
    </td>
    <td class="p-2">
        <?php if ($p['approved'] == 0): ?>
            <a href="?approve=<?= $p['id'] ?>" class="text-green-600">อนุมัติ</a> |
            <a href="?reject=<?= $p['id'] ?>" class="text-red-600">ปฏิเสธ</a>
        <?php else: ?>
            <a href="?reject=<?= $p['id'] ?>" class="text-red-600">ลบสินค้า</a>
        <?php endif; ?>
    </td>
</tr>
<?php endwhile; ?>

</table>

<?php include "../inc/footer.php"; ?>
