<?php
include 'config/koneksi.php';

$data = mysqli_query($koneksi,"
SELECT wisata.*, kategori.nama_kategori
FROM wisata
LEFT JOIN kategori
ON wisata.id_kategori = kategori.id_kategori
ORDER BY nama_wisata ASC
");
?>

<!DOCTYPE html>
<html>

<head>

<title>Daftar Wisata Madura</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<style>

.card-img-top{
height:220px;
object-fit:cover;
}

</style>

</head>

<body>

<?php include 'includes/navbar.php'; ?>

<div class="container mt-4">

<h2 class="mb-4">
Daftar Wisata Pulau Madura
</h2>

<div class="row">

<?php while($d=mysqli_fetch_assoc($data)){ ?>

<div class="col-md-4 mb-4">

<div class="card shadow h-100">

<?php
$gambar = !empty($d['foto_utama'])
? "upload/".$d['foto_utama']
: "https://via.placeholder.com/500x300?text=No+Image";
?>

<img
src="<?= $gambar; ?>"
class="card-img-top">

<div class="card-body">

<h5>
<?= $d['nama_wisata']; ?>
</h5>

<p>
<?= $d['kabupaten']; ?>
</p>

<span class="badge bg-primary">
<?= $d['nama_kategori']; ?>
</span>

</div>

<div class="card-footer">

<a
href="detail.php?id=<?= $d['id_wisata']; ?>"
class="btn btn-primary w-100">

Lihat Detail

</a>

</div>

</div>

</div>

<?php } ?>

</div>

</div>

<?php include 'includes/footer.php'; ?>

</body>
</html>