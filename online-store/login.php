<?php
session_start();
include "inc/db.php";
include "inc/functions.php";

if ($_POST) {
    $email = $_POST['email'];
    $pass = $_POST['password'];

    $sql = $conn->query("SELECT * FROM users WHERE email='$email'");
    if ($sql->num_rows == 1) {
        $user = $sql->fetch_assoc();
        if (password_verify($pass, $user['password'])) {
            $_SESSION["user_id"] = $user["id"];
            $_SESSION["role"] = $user["role"];
            redirect("index.php");
        }
    }
    $error = "อีเมลหรือรหัสผ่านไม่ถูกต้อง";
}
include "inc/header.php";
?>

<div class="max-w-md mx-auto bg-white p-6 rounded shadow">
    <h2 class="text-xl font-bold mb-4">เข้าสู่ระบบ</h2>
    <?php if(isset($error)) echo "<div class='text-red-600'>$error</div>" ?>
    <form method="post">
        <input type="email" name="email" placeholder="อีเมล" class="border p-2 w-full mb-3">
        <input type="password" name="password" placeholder="รหัสผ่าน" class="border p-2 w-full mb-3">
        <button class="bg-[#800000] text-white px-4 py-2 rounded w-full">เข้าสู่ระบบ</button>
    </form>
</div>

<?php include "inc/footer.php"; ?>
