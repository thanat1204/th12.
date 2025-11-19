<?php include "config.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8" />
    <title>Online Store</title>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;600&display=swap" rel="stylesheet">
    <link href="<?= $BASE_URL ?>assets/css/tailwind.css" rel="stylesheet">
    <script src="<?= $BASE_URL ?>assets/js/modal.js"></script>
</head>
<body class="font-[Kanit] bg-gray-100">
<nav class="bg-[#800000] text-white p-4 flex justify-between">
    <div class="text-xl font-bold">ONLINE STORE</div>
    <div>
        <?php if(isLoggedIn()): ?>
            <a href="cart.php" class="px-2">ตะกร้า</a>
            <a href="order_history.php" class="px-2">คำสั่งซื้อ</a>
            <a href="logout.php" class="px-2">ออกจากระบบ</a>
        <?php else: ?>
            <a href="login.php" class="px-2">เข้าสู่ระบบ</a>
            <a href="register.php" class="px-2">สมัครสมาชิก</a>
        <?php endif; ?>
    </div>
</nav>
<div class="container mx-auto py-6">
