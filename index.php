<?php
include 'config/koneksi.php';

$total = mysqli_query($koneksi,
"SELECT COUNT(*) as jumlah FROM wisata");

$data = mysqli_fetch_assoc($total);
?>

<!DOCTYPE html>
<html>

<head>

<title>Madura Tourism Map</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link rel="stylesheet"
href="assets/css/style.css">

</head>

<body>

<?php include 'includes/navbar.php'; ?>

<div class="hero">

<div>

<h1 class="display-4 fw-bold">
Madura Tourism Map
</h1>

<p class="lead">
Sistem Informasi Geografis Pariwisata Pulau Madura
</p>

<a href="peta.php"
class="btn btn-warning btn-lg">

Lihat Peta Wisata

</a>

</div>

</div>

<div class="container mt-5">

<div class="row text-center">

<div class="col-md-4">

<div class="card shadow">

<div class="card-body">

<h2>
<?= $data['jumlah']; ?>
</h2>

<p>Total Wisata</p>

</div>

</div>

</div>

<div class="col-md-4">

<div class="card shadow">

<div class="card-body">

<h2>4</h2>

<p>Kabupaten</p>

</div>

</div>

</div>

<div class="col-md-4">

<div class="card shadow">

<div class="card-body">

<h2>6</h2>

<p>Kategori</p>

</div>

</div>

</div>

</div>

</div>

<?php include 'includes/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>