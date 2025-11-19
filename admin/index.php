<?php
session_start();
include "../inc/db.php";
include "../inc/functions.php";
if (!isAdmin()) redirect("../index.php");
include "../inc/header.php";
?>

<h2 class="text-2xl font-bold">Admin Dashboard</h2>

<ul class="mt-4">
    <li><a href="users.php" class="text-blue-600">จัดการผู้ใช้</a></li>
    <li><a href="sellers.php" class="text-blue-600">ร้านค้า</a></li>
    <li><a href="products.php" class="text-blue-600">ตรวจสอบสินค้า</a></li>
    <li><a href="orders.php" class="text-blue-600">คำสั่งซื้อ</a></li>
</ul>

<?php include "../inc/footer.php"; ?>
