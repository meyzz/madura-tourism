<?php
include 'auth.php';
include '../config/koneksi.php';

$totalWisata = mysqli_fetch_assoc(
mysqli_query(
$koneksi,
"SELECT COUNT(*) as total FROM wisata"
));

$totalKategori = mysqli_fetch_assoc(
mysqli_query(
$koneksi,
"SELECT COUNT(*) as total FROM kategori"
));
?>

<!DOCTYPE html>
<html>

<head>

<title>Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

</head>

<body>

<nav class="navbar navbar-dark bg-primary">

<div class="container">

<span class="navbar-brand">
Dashboard Admin
</span>

<a
href="logout.php"
class="btn btn-light">

Logout

</a>

</div>

</nav>

<div class="container mt-4">

<div class="row">

<div class="col-md-4">

<div class="card text-bg-primary shadow">

<div class="card-body">

<h1>
<?= $totalWisata['total']; ?>
</h1>

Total Wisata

</div>

</div>

</div>

<div class="col-md-4">

<div class="card text-bg-success shadow">

<div class="card-body">

<h1>
<?= $totalKategori['total']; ?>
</h1>

Total Kategori

</div>

</div>

</div>

<div class="col-md-4">

<div class="card text-bg-warning shadow">

<div class="card-body">

<h1>
4
</h1>

Kabupaten

</div>

</div>

</div>

</div>

<div class="mt-4">

<a
href="wisata.php"
class="btn btn-primary">

Kelola Wisata

</a>

<a
href="../peta.php"
class="btn btn-success">

Lihat Peta

</a>

<a
href="../wisata.php"
class="btn btn-info">

Daftar Wisata

</a>

</div>

</div>

</body>
</html>