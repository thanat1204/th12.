<?php
session_start();
include "inc/db.php";
include "inc/functions.php";
include "inc/header.php";

if (!isset($_GET['id'])) {
    redirect("index.php");
}

$pid = intval($_GET['id']);

// ดึงข้อมูลสินค้า + ชื่อร้านจากตาราง sellers
$sql = "
    SELECT products.*, sellers.shop_name 
    FROM products
    LEFT JOIN sellers ON sellers.id = products.seller_id
    WHERE products.id = $pid AND products.approved = 1
";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    echo "<div class='text-red-600 text-center text-xl'>ไม่พบสินค้า</div>";
    include "inc/footer.php";
    exit;
}

$product = $result->fetch_assoc();
?>

<div class="bg-white p-6 rounded shadow max-w-4xl mx-auto">

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        <!-- รูปสินค้า -->
        <div>
            <img src="assets/img/<?= htmlspecialchars($product['image']) ?>" 
                 class="w-full h-80 object-cover rounded shadow">
        </div>

        <!-- รายละเอียดสินค้า -->
        <div>
            <h1 class="text-3xl font-bold"><?= htmlspecialchars($product['name']) ?></h1>

            <div class="text-2xl text-red-600 font-bold mt-2">
                <?= number_format($product['price'], 2) ?> ฿
            </div>

            <div class="mt-3 text-gray-700 leading-relaxed">
                <?= nl2br(htmlspecialchars($product['description'])) ?>
            </div>

            <div class="mt-4 text-gray-700">
                ร้านค้า: <span class="font-bold"><?= htmlspecialchars($product['shop_name']) ?></span>
            </div>

            <div class="mt-2 text-gray-700">
                สต็อก: <span class="font-bold"><?= $product['stock'] ?></span> ชิ้น
            </div>

            <!-- ปุ่มเพิ่มลงตะกร้า -->
            <?php if ($product['stock'] > 0): ?>
                <a href="cart.php?add=<?= $product['id'] ?>"
                   class="mt-6 inline-block bg-[#800000] text-white px-6 py-3 rounded text-lg">
                   เพิ่มลงตะกร้า
                </a>
            <?php else: ?>
                <div class="mt-6 text-xl font-bold text-red-600">สินค้าหมด</div>
            <?php endif; ?>

        </div>

    </div>

</div>

<?php include "inc/footer.php"; ?>
