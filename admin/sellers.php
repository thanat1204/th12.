<?php
session_start();
include "../inc/db.php";
include "../inc/functions.php";

if (!isAdmin()) redirect("../index.php");

include "../inc/header.php";
?>

<h2 class="text-2xl font-bold mb-4">จัดการผู้ขาย</h2>

<table class="w-full bg-white rounded shadow">
<tr class="bg-gray-200">
    <th class="p-2">ID</th>
    <th class="p-2">ชื่อร้าน</th>
    <th class="p-2">ผู้ใช้</th>
    <th class="p-2">อีเมล</th>
</tr>

<?php
$sql = "
    SELECT sellers.*, users.username, users.email
    FROM sellers
    JOIN users ON users.id = sellers.user_id
    ORDER BY sellers.id DESC
";

$q = $conn->query($sql);

while ($s = $q->fetch_assoc()):
?>
<tr>
    <td class="p-2"><?= $s['id'] ?></td>
    <td class="p-2 font-bold"><?= $s['shop_name'] ?></td>
    <td class="p-2"><?= $s['username'] ?></td>
    <td class="p-2"><?= $s['email'] ?></td>
</tr>
<?php endwhile; ?>

</table>

<?php include "../inc/footer.php"; ?>
