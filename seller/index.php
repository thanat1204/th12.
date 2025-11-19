<?php
session_start();
include "../inc/db.php";
include "../inc/functions.php";
if (!isSeller()) redirect("../index.php");
include "../inc/header.php";
?>

<h2 class="text-2xl font-bold">Seller Dashboard</h2>
<p class="mt-2">จัดการสินค้าและคำสั่งซื้อของร้านคุณ</p>

<ul class="mt-4">
    <li><a href="products.php" class="text-blue-600">สินค้า</a></li>
    <li><a href="orders.php" class="text-blue-600">คำสั่งซื้อ</a></li>
</ul>

<?php include "../inc/footer.php"; ?>
