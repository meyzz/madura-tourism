<?php
include 'auth.php';
include '../config/koneksi.php';

$data = mysqli_query($koneksi,"
SELECT wisata.*, kategori.nama_kategori
FROM wisata
LEFT JOIN kategori
ON wisata.id_kategori = kategori.id_kategori
ORDER BY id_wisata DESC
");
?>

<!DOCTYPE html>
<html>

<head>

<title>Kelola Wisata</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

</head>

<body>

<nav class="navbar navbar-dark bg-primary">

<div class="container">

<a
href="dashboard.php"
class="navbar-brand">

Dashboard Admin

</a>

</div>

</nav>

<div class="container mt-4">

<div class="d-flex justify-content-between">

<h2>Data Wisata</h2>

<a
href="tambah_wisata.php"
class="btn btn-success">

Tambah Wisata

</a>

</div>

<hr>

<table
class="table table-hover table-striped align-middle">

<thead>

<tr>

<th>No</th>

<th>Nama Wisata</th>

<th>Kategori</th>

<th>Kabupaten</th>

<th>Aksi</th>

</tr>

</thead>

<tbody>

<?php
$no=1;

while($d=mysqli_fetch_assoc($data)){
?>

<tr>

<td>
<?= $no++; ?>
</td>

<td>
<?= $d['nama_wisata']; ?>
</td>

<td>
<?= $d['nama_kategori']; ?>
</td>

<td>
<?= $d['kabupaten']; ?>
</td>

<td>

<a
href="edit_wisata.php?id=<?= $d['id_wisata']; ?>"
class="btn btn-warning btn-sm">

Edit

</a>

<a
href="hapus_wisata.php?id=<?= $d['id_wisata']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Hapus data?')">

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