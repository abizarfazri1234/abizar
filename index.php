<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
<title>Data Produk - Kasir Sederhana</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4">

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Data Produk</h3>

    <div>
        <a href="kasir.php" class="btn btn-success">Halaman Kasir</a>
        <a href="tambah_produk.php" class="btn btn-primary">+ Tambah Produk</a>
        <a href="logout.php" class="btn btn-danger"
           onclick="return confirm('Yakin ingin logout?')">
            Logout
        </a>
    </div>
</div>

<table class="table table-bordered bg-white">
<thead class="table-dark">
<tr>
<th>No</th>
<th>Nama Produk</th>
<th>Kategori</th>
<th>Harga</th>
<th>Stok</th>
<th>Aksi</th>
</tr>
</thead>

<tbody>
<?php
$query = mysqli_query($koneksi, "SELECT * FROM produk ORDER BY id_produk DESC");
$no = 1;

while ($row = mysqli_fetch_assoc($query)) {
?>

<tr>
<td><?= $no++ ?></td>
<td><?= htmlspecialchars($row['nama_produk']) ?></td>
<td><?= htmlspecialchars($row['kategori']) ?></td>
<td>Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
<td><?= $row['stok'] ?></td>

<td>
    <a href="edit_produk.php?id=<?= $row['id_produk'] ?>"
       class="btn btn-sm btn-warning">
        Edit
    </a>

    <a href="hapus_produk.php?id=<?= $row['id_produk'] ?>"
       class="btn btn-sm btn-danger"
       onclick="return confirm('Yakin hapus produk ini?')">
        Hapus
    </a>
</td>
</tr>

<?php } ?>
</tbody>
</table>

</div>
</body>
</html>