<?php
$koneksi = mysqli_connect("localhost", "root","", "db_kasir");
if(!$koneksi) {
    die("koneksi gagal");
}
?>