<?php
session_start();
include 'koneksi.php';

$id = $_SESSION['user']['id'];
$phone = $_POST['phone'];
$address = $_POST['address'];

mysqli_query($conn,
    "UPDATE users SET phone='$phone', address='$address' WHERE id='$id'"
);

$_SESSION['user']['phone'] = $phone;
$_SESSION['user']['address'] = $address;

header("Location: profile.php");
