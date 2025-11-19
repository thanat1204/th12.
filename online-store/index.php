<?php
include "inc/db.php";
include "inc/functions.php";
include "inc/header.php";

$sql = "SELECT * FROM products WHERE approved = 1 ORDER BY id DESC";
$result = $conn->query($sql);
?>

<h2 class="text-2xl font-bold mb-4">สินค้าแนะนำ</h2>

<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">

<?php while($p = $result->fetch_assoc()): ?>
<div class="bg-white p-3 rounded shadow">
    <img src="assets/img/<?= $p['image'] ?>" class="h-40 w-full object-cover rounded">
    <div class="mt-2">
        <div class="font-bold"><?= $p['name'] ?></div>
        <div class="text-red-600 font-bold"><?= number_format($p['price'],2) ?> ฿</div>
        <button onclick="openModal(<?= $p['id'] ?>)" class="mt-2 bg-[#800000] text-white px-3 py-1 rounded">
            ดูรายละเอียด
        </button>
    </div>
</div>
<?php endwhile; ?>

</div>

<div id="modalBox" class="hidden">
    <div id="modalContent" class="bg-white p-6 rounded shadow-lg"></div>
</div>

<?php include "inc/footer.php"; ?>
