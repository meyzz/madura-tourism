<?php
include 'config/koneksi.php';
?>

<!DOCTYPE html>
<html>

<head>

<meta charset="utf-8">

<title>Peta Wisata Madura</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link rel="stylesheet"
href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>

<style>

#map{
height:750px;
width:100%;
border-radius:10px;
}

</style>

</head>

<body>

<?php include 'includes/navbar.php'; ?>

<div class="container-fluid mt-3">

<div class="row">

<div class="col-md-3">

<div class="card shadow">

<div class="card-header bg-primary text-white">

Daftar Wisata

</div>

<div class="card-body">

<input
type="text"
id="searchInput"
class="form-control mb-3"
placeholder="Cari Wisata...">

<div
id="listWisata"
style="max-height:600px;overflow-y:auto;">

<?php

$data =
mysqli_query(
$koneksi,
"SELECT * FROM wisata
ORDER BY nama_wisata ASC"
);

while($d=mysqli_fetch_array($data)){

?>

<div
class="card mb-2 wisata-item wisata-card"
data-id="<?= $d['id_wisata']; ?>"
data-lat="<?= $d['latitude']; ?>"
data-lng="<?= $d['longitude']; ?>">

<div class="card-body p-2">

<b>
<?= $d['nama_wisata']; ?>
</b>

<br>

<small>
<?= $d['kabupaten']; ?>
</small>

</div>

</div>

<?php
}
?>

</div>

</div>

</div>

</div>

<div class="col-md-9">

<div id="map"></div>

</div>

</div>

</div>

<?php include 'includes/footer.php'; ?>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>

var map = L.map('map').setView(
[-7.05,113.65],
9
);

L.tileLayer(
'https://tile.openstreetmap.org/{z}/{x}/{y}.png',
{
maxZoom:19
}
).addTo(map);

var markers = {};

<?php

$data = mysqli_query(
$koneksi,
"SELECT * FROM wisata"
);

while($d=mysqli_fetch_array($data)){

?>

var marker = L.marker([
<?= $d['latitude']; ?>,
<?= $d['longitude']; ?>
])
.addTo(map)
.bindPopup(`
<b><?= $d['nama_wisata']; ?></b>
<br>
<?= $d['kabupaten']; ?>
<br><br>

<a
href="detail.php?id=<?= $d['id_wisata']; ?>"
class="btn btn-primary btn-sm">

Lihat Detail

</a>
`);

markers["<?= $d['id_wisata']; ?>"] = marker;

<?php
}
?>

</script>

<script>

document
.querySelectorAll(".wisata-card")
.forEach(function(card){

card.addEventListener("click",function(){

let lat = this.dataset.lat;
let lng = this.dataset.lng;
let id  = this.dataset.id;

map.setView(
[lat,lng],
15
);

markers[id]
.openPopup();

});

});

</script>

<script>

const searchInput =
document.getElementById("searchInput");

searchInput.addEventListener("keyup", function(){

    const keyword =
    this.value.toLowerCase();

    const items =
    document.querySelectorAll(".wisata-item");

    items.forEach(function(item){

        const text =
        item.textContent.toLowerCase();

        if(text.includes(keyword)){

            item.style.display = "";

        }else{

            item.style.display = "none";

        }

    });

});

</script>

</body>
</html>