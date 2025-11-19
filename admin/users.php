<?php
session_start();
include "../inc/db.php";
include "../inc/functions.php";

if (!isAdmin()) redirect("../index.php");

include "../inc/header.php";
?>

<h2 class="text-2xl font-bold mb-4">จัดการผู้ใช้</h2>

<table class="w-full bg-white rounded shadow">
<tr class="bg-gray-200">
    <th class="p-2">ID</th>
    <th class="p-2">ชื่อผู้ใช้</th>
    <th class="p-2">อีเมล</th>
    <th class="p-2">สิทธิ์</th>
    <th class="p-2">วันที่สร้าง</th>
</tr>

<?php
$q = $conn->query("SELECT * FROM users ORDER BY id DESC");

while ($u = $q->fetch_assoc()):
?>
<tr>
    <td class="p-2"><?= $u['id'] ?></td>
    <td class="p-2"><?= $u['username'] ?></td>
    <td class="p-2"><?= $u['email'] ?></td>
    <td class="p-2 text-blue-600 font-bold"><?= $u['role'] ?></td>
    <td class="p-2"><?= $u['created_at'] ?></td>
</tr>
<?php endwhile; ?>

</table>

<?php include "../inc/footer.php"; ?>
