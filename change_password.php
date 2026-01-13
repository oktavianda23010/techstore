<?php
session_start();
include 'koneksi.php';

$id = $_SESSION['user']['id'];
$old = $_POST['old_password'];
$new = $_POST['new_password'];
$confirm = $_POST['confirm_password'];

$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT password FROM users WHERE id='$id'"));

if (!password_verify($old, $data['password'])) {
    die("Password lama salah");
}

if ($new !== $confirm) {
    die("Konfirmasi password tidak cocok");
}

$newHash = password_hash($new, PASSWORD_DEFAULT);

mysqli_query($conn, "UPDATE users SET password='$newHash' WHERE id='$id'");

session_destroy();
header("Location: login.php");
