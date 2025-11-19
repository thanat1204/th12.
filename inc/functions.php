<?php

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return (isset($_SESSION['role']) && $_SESSION['role'] === 'admin');
}

function isSeller() {
    return (isset($_SESSION['role']) && $_SESSION['role'] === 'seller');
}

function redirect($url) {
    header("Location: $url");
    exit;
}

?>
