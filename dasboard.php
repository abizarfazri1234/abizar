<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
}
include "koneksi.php";

$total = mysqli_query($koneksi, "SELECT * FROM siswa");
$jumlah = mysqli_num_rows($total);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Dasboard</title>
</head>
<body>
helo word 
