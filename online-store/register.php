<?php
session_start();
include "inc/db.php";

if ($_POST) {
    $username = $_POST['username'];
    $email    = $_POST['email'];
    $pass     = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $conn->query("INSERT INTO users(username, email, password) VALUES('$username','$email','$pass')");
    header("Location: login.php");
}
?>
