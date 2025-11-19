<?php
session_start();

// ลบ session ทั้งหมด (user_id, role, ฯลฯ)
session_unset();
session_destroy();

// กลับสู่หน้าแรกของเว็บไซต์
header("Location: index.php");
exit;
?>
