<?php
include 'config/koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Tentang Aplikasi</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<style>

.hero{
    background: linear-gradient(
        rgba(0,0,0,0.6),
        rgba(0,0,0,0.6)
    ),
    url('https://images.unsplash.com/photo-1507525428034-b723cf961d3e');

    background-size: cover;
    background-position: center;

    color:white;

    padding:100px 0;

    text-align:center;
}

.card{
    border:none;
}

</style>

</head>

<body>

<?php include 'includes/navbar.php'; ?>

<section class="hero">

<div class="container">

<h1 class="display-4 fw-bold">
Sistem Informasi Geografis Wisata Pulau Madura
</h1>

<p class="lead">

Menampilkan lokasi dan informasi destinasi wisata
yang ada di Pulau Madura secara interaktif.

</p>

</div>

</section>

<div class="container mt-5">

<div class="row">

<div class="col-md-6">

<div class="card shadow">

<div class="card-body">

<h3>Tentang Aplikasi</h3>

<hr>

<p align="justify">

Aplikasi Sistem Informasi Geografis Wisata Pulau Madura
merupakan aplikasi berbasis web yang dirancang untuk
memberikan informasi lokasi wisata yang terdapat
di Kabupaten Bangkalan, Sampang, Pamekasan,
dan Sumenep.

</p>

<p align="justify">

Aplikasi ini memanfaatkan teknologi peta digital
menggunakan Leaflet dan OpenStreetMap sehingga
pengguna dapat melihat lokasi wisata secara
interaktif dan memperoleh informasi lengkap
mengenai destinasi yang dipilih.

</p>

</div>

</div>

</div>

<div class="col-md-6">

<div class="card shadow">

<div class="card-body">

<h3>Fitur Utama</h3>

<hr>

<ul>

<li>Peta Interaktif Wisata Madura</li>

<li>Pencarian Wisata</li>

<li>Detail Informasi Wisata</li>

<li>Marker Lokasi Otomatis</li>

<li>Manajemen Data Wisata</li>

<li>Upload Foto Wisata</li>

<li>Dashboard Admin</li>

<li>CRUD Data Wisata</li>

</ul>

</div>

</div>

</div>

</div>

<div class="row mt-4">

<div class="col-md-12">

<div class="card shadow">

<div class="card-body">

<h3>Teknologi yang Digunakan</h3>

<hr>

<div class="row text-center">

<div class="col-md-3">

<h5>PHP Native</h5>

<p>Backend</p>

</div>

<div class="col-md-3">

<h5>MySQL</h5>

<p>Database</p>

</div>

<div class="col-md-3">

<h5>Bootstrap 5</h5>

<p>User Interface</p>

</div>

<div class="col-md-3">

<h5>Leaflet JS</h5>

<p>Peta Digital</p>

</div>

</div>

</div>

</div>

</div>

</div>

<div class="row mt-4 mb-5">

<div class="col-md-12">

<div class="card shadow">

<div class="card-body">

<h3>Tim Pengembang</h3>

<hr>

<div class="row text-center">

<div class="col-md-4">

<h5>Anggota 1</h5>

<p>Database & Backend</p>

</div>

<div class="col-md-4">

<h5>Anggota 2</h5>

<p>Frontend & UI/UX</p>

</div>

<div class="col-md-4">

<h5>Anggota 3</h5>

<p>SIG & Pengujian Sistem</p>

</div>

</div>

</div>

</div>

</div>

</div>

<?php include 'includes/footer.php'; ?>

</body>
</html>