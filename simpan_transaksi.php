<?php
include 'koneksi.php';
$id_produk_list = $_POST['id_produk'];
$harga_list = $_POST['harga'];
$jumlah_list = $_POST['jumlah'];
$total_bayar = (int) $_POST['total_bayar'];
$uang_diberikan = (int) $_POST['uang_diberikan'];
$kembalian = $uang_diberikan - $total_bayar;
if ($total_bayar <= 0) {
die("Transaksi kosong, pilih minimal 1 produk.");
}
if ($uang_diberikan < $total_bayar) {
die("Uang yang diberikan kurang dari total belanja.");
}
$kode_transaksi = "TRX-" . date("YmdHis");
// 1. Simpan header transaksi
$query = "INSERT INTO transaksi (kode_transaksi, total_bayar, uang_diberikan, kembalian)
VALUES ('$kode_transaksi', '$total_bayar', '$uang_diberikan', '$kembalian')";
mysqli_query($koneksi, $query);
$id_transaksi = mysqli_insert_id($koneksi);
// 2. Simpan detail per produk yang jumlahnya > 0
for ($i = 0; $i < count($id_produk_list); $i++) {
$jumlah = (int) $jumlah_list[$i];
if ($jumlah <= 0) continue;
$id_produk = (int) $id_produk_list[$i];
$harga = (int) $harga_list[$i];
$subtotal = $harga * $jumlah;
$dataProduk = mysqli_fetch_assoc(
mysqli_query($koneksi, "SELECT nama_produk FROM produk WHERE id_produk = '$id_produk'")
);
$nama_produk = $dataProduk['nama_produk'];
mysqli_query($koneksi, "INSERT INTO detail_transaksi
(id_transaksi, id_produk, nama_produk, harga_satuan, jumlah, subtotal)
VALUES ('$id_transaksi', '$id_produk', '$nama_produk', '$harga', '$jumlah', '$subtotal')");
// 3. Kurangi stok produk
mysqli_query($koneksi, "UPDATE produk SET stok = stok - $jumlah WHERE id_produk = '$id_produk'");
}
header("Location: struk.php?id=$id_transaksi");
?>