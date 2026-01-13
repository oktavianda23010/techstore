<?php
session_start();
include 'koneksi.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['login']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: home.php");
    exit;
}

$user_id = $_GET['id'] ?? 0;
$current_user_id = $_SESSION['user']['id'];

// Prevent admin from deleting themselves
if ($user_id > 0 && $user_id != $current_user_id) {
    mysqli_query($conn, "DELETE FROM users WHERE id = $user_id");
}

header("Location: admin.php?section=users&deleted=1");
exit;
?>