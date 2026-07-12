<?php
include 'config/koneksi.php';

if(!isset($_GET['id'])){
    header("Location: wisata.php");
    exit;
}

$id = intval($_GET['id']);

$query = mysqli_query($koneksi,"
SELECT wisata.*, kategori.nama_kategori
FROM wisata
LEFT JOIN kategori
ON wisata.id_kategori = kategori.id_kategori
WHERE wisata.id_wisata='$id'
");

$data = mysqli_fetch_assoc($query);

if(!$data){
    header("Location: wisata.php");
    exit;
}
?>

<!DOCTYPE html>
<html>

<head>

<meta charset="utf-8">

<title><?= $data['nama_wisata']; ?></title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link rel="stylesheet"
href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>

<style>

#map{
height:350px;
border-radius:10px;
}

.detail-img{
height:400px;
object-fit:cover;
width:100%;
border-radius:10px;
}

</style>

</head>

<body>

<?php include 'includes/navbar.php'; ?>

<div class="container mt-4">

<div class="row">

<div class="col-md-7">

<?php
$gambar = !empty($data['foto_utama'])
? "upload/".$data['foto_utama']
: "https://via.placeholder.com/800x400?text=No+Image";
?>

<img
src="<?= $gambar; ?>"
class="detail-img">

</div>

<div class="col-md-5">

<div class="card shadow">

<div class="card-body">

<h2>
<?= $data['nama_wisata']; ?>
</h2>

<hr>

<p>
<b>Kategori :</b>
<?= $data['nama_kategori']; ?>
</p>

<p>
<b>Kabupaten :</b>
<?= $data['kabupaten']; ?>
</p>

<p>
<b>Alamat :</b><br>
<?= $data['alamat']; ?>
</p>

<p>
<b>Deskripsi :</b><br>
<?= $data['deskripsi']; ?>
</p>

<p>
<b>Latitude :</b>
<?= $data['latitude']; ?>
</p>

<p>
<b>Longitude :</b>
<?= $data['longitude']; ?>
</p>

</div>

</div>

</div>

</div>

<div class="row mt-4">

<div class="col-md-12">

<h4>Lokasi Wisata</h4>

<div id="map"></div>

</div>

</div>

</div>

<?php include 'includes/footer.php'; ?>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>

var map = L.map('map').setView(
[
<?= $data['latitude']; ?>,
<?= $data['longitude']; ?>
],
15
);

L.tileLayer(
'https://tile.openstreetmap.org/{z}/{x}/{y}.png',
{
maxZoom:19
}
).addTo(map);

L.marker(
[
<?= $data['latitude']; ?>,
<?= $data['longitude']; ?>
]
)
.addTo(map)
.bindPopup(
"<?= addslashes($data['nama_wisata']); ?>"
)
.openPopup();

</script>

</body>
</html>