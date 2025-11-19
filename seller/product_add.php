<?php
session_start();
include "../inc/db.php";
include "../inc/functions.php";

if (!isSeller()) redirect("../index.php");

$uid = $_SESSION['user_id'];
$seller = $conn->query("SELECT * FROM sellers WHERE user_id=$uid")->fetch_assoc();
$seller_id = $seller['id'];

if ($_POST) {
    $name = $_POST['name'];
    $price = floatval($_POST['price']);
    $stock = intval($_POST['stock']);
    $desc = $_POST['description'];

    // อัปโหลดรูป
    $img = "";
    if (!empty($_FILES['image']['name'])) {
        $img = time() . "_" . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], "../assets/img/" . $img);
    }

    $conn->query("
        INSERT INTO products(seller_id, name, description, price, stock, image, approved)
        VALUES($seller_id, '$name', '$desc', $price, $stock, '$img', 0)
    ");

    redirect("products.php");
}

include "../inc/header.php";
?>

<h2 class="text-2xl font-bold mb-4">เพิ่มสินค้าใหม่</h2>

<form method="post" enctype="multipart/form-data" class="bg-white p-6 rounded shadow max-w-xl">

    <label>ชื่อสินค้า</label>
    <input type="text" name="name" class="border p-2 w-full mb-3" required>

    <label>ราคา</label>
    <input type="number" name="price" step="0.01" class="border p-2 w-full mb-3" required>

    <label>สต็อก</label>
    <input type="number" name="stock" class="border p-2 w-full mb-3" required>

    <label>รายละเอียด</label>
    <textarea name="description" class="border p-2 w-full mb-3" rows="4"></textarea>

    <label>รูปสินค้า</label>
    <input type="file" name="image" class="border p-2 w-full mb-3" required>

    <button class="bg-[#800000] text-white px-4 py-2 rounded">บันทึกสินค้า</button>

</form>

<?php include "../inc/footer.php"; ?>
