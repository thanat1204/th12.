<?php
session_start();
include "../inc/db.php";
include "../inc/functions.php";

if (!isSeller()) redirect("../index.php");

$uid = $_SESSION['user_id'];
$seller = $conn->query("SELECT * FROM sellers WHERE user_id = $uid")->fetch_assoc();
$seller_id = $seller['id'];

$pid = intval($_GET['id']);

// ดึงข้อมูลสินค้าที่เป็นของผู้ขายเท่านั้น
$p = $conn->query("
    SELECT * FROM products 
    WHERE id=$pid AND seller_id=$seller_id
")->fetch_assoc();

if (!$p) redirect("products.php");

if ($_POST) {

    $name = $_POST['name'];
    $price = floatval($_POST['price']);
    $stock = intval($_POST['stock']);
    $desc = $_POST['description'];

    // อัปโหลดรูปใหม่ (ถ้ามี)
    $img = $p['image'];
    if (!empty($_FILES['image']['name'])) {
        $img = time() . "_" . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], "../assets/img/" . $img);
    }

    $conn->query("
        UPDATE products
        SET name='$name', price=$price, stock=$stock, description='$desc', image='$img'
        WHERE id=$pid AND seller_id=$seller_id
    ");

    redirect("products.php");
}

include "../inc/header.php";
?>

<h2 class="text-2xl font-bold mb-4">แก้ไขสินค้า</h2>

<form method="post" enctype="multipart/form-data" class="bg-white p-6 rounded shadow max-w-xl">

    <label>ชื่อสินค้า</label>
    <input type="text" name="name" value="<?= $p['name'] ?>" class="border p-2 w-full mb-3" required>

    <label>ราคา</label>
    <input type="number" name="price" step="0.01" value="<?= $p['price'] ?>" class="border p-2 w-full mb-3" required>

    <label>สต็อก</label>
    <input type="number" name="stock" value="<?= $p['stock'] ?>" class="border p-2 w-full mb-3" required>

    <label>รายละเอียด</label>
    <textarea name="description" class="border p-2 w-full mb-3" rows="4"><?= $p['description'] ?></textarea>

    <label>รูปสินค้า (อัปโหลดเพื่อเปลี่ยน)</label><br>
    <img src="../assets/img/<?= $p['image'] ?>" class="w-28 h-28 object-cover rounded mb-3">
    <input type="file" name="image" class="border p-2 w-full mb-3">

    <button class="bg-blue-600 text-white px-4 py-2 rounded">อัปเดตสินค้า</button>

</form>

<?php include "../inc/footer.php"; ?>
