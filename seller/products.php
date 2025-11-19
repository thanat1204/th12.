<?php
session_start();
include "../inc/db.php";
include "../inc/functions.php";

if (!isSeller()) redirect("../index.php");

// ดึงข้อมูลร้านจาก user_id
$uid = $_SESSION['user_id'];
$seller = $conn->query("SELECT * FROM sellers WHERE user_id = $uid")->fetch_assoc();
$seller_id = $seller['id'];

include "../inc/header.php";
?>

<h2 class="text-2xl font-bold mb-4">สินค้าของฉัน</h2>

<a href="product_add.php" class="bg-green-600 text-white px-4 py-2 rounded">+ เพิ่มสินค้า</a>

<table class="w-full bg-white mt-4 rounded shadow">
    <tr class="bg-gray-200">
        <th class="p-2">รูป</th>
        <th class="p-2">ชื่อสินค้า</th>
        <th class="p-2">ราคา</th>
        <th class="p-2">สต็อก</th>
        <th class="p-2">สถานะ</th>
        <th class="p-2"></th>
    </tr>

<?php
$q = $conn->query("SELECT * FROM products WHERE seller_id = $seller_id ORDER BY id DESC");

while ($p = $q->fetch_assoc()):
?>
    <tr>
        <td class="p-2">
            <img src="../assets/img/<?= $p['image'] ?>" class="w-16 h-16 object-cover rounded">
        </td>
        <td class="p-2"><?= $p['name'] ?></td>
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
            <a href="product_edit.php?id=<?= $p['id'] ?>" class=_
