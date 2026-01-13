<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

$id = $_SESSION['user']['id'];

/* ======================
   VALIDASI FILE
====================== */
if (!isset($_FILES['photo']) || $_FILES['photo']['error'] !== 0) {
    die("Upload gagal");
}

$allowed = ['jpg','jpeg','png','webp'];
$ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));

if (!in_array($ext, $allowed)) {
    die("Format file tidak didukung");
}

/* ======================
   PATH & FILENAME
====================== */
$filename = uniqid() . '.' . $ext;
$targetDir = "uploads/profile/";
$targetFile = $targetDir . $filename;

/* ======================
   MOVE FILE
====================== */
if (!move_uploaded_file($_FILES['photo']['tmp_name'], $targetFile)) {
    die("Gagal memindahkan file");
}

/* ======================
   UPDATE DATABASE
====================== */
$query = mysqli_query($conn, 
    "UPDATE users SET photo='$filename' WHERE id='$id'"
);

if (!$query) {
    die("DB Error: " . mysqli_error($conn));
}

/* ======================
   UPDATE SESSION
====================== */
$_SESSION['user']['photo'] = $filename;

header("Location: profile.php");
exit;
