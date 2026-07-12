<?php
include 'auth.php';
include '../config/koneksi.php';

if(isset($_POST['simpan'])){

$nama       = $_POST['nama'];
$kategori   = $_POST['kategori'];
$kabupaten  = $_POST['kabupaten'];
$alamat     = $_POST['alamat'];
$deskripsi  = $_POST['deskripsi'];
$latitude   = $_POST['latitude'];
$longitude  = $_POST['longitude'];

$foto = $_FILES['foto']['name'];

move_uploaded_file(
$_FILES['foto']['tmp_name'],
"../upload/".$foto
);

mysqli_query($koneksi,"
INSERT INTO wisata
(
id_kategori,
nama_wisata,
kabupaten,
alamat,
deskripsi,
latitude,
longitude,
foto_utama
)

VALUES
(
'$kategori',
'$nama',
'$kabupaten',
'$alamat',
'$deskripsi',
'$latitude',
'$longitude',
'$foto'
)
");

header("Location: wisata.php");
exit;
}
?>


<!DOCTYPE html>
<html>

<head>

<title>Tambah Wisata</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

</head>

<body>

<div class="container mt-4">

<h2>Tambah Wisata</h2>

<form
method="POST"
enctype="multipart/form-data">

<div class="mb-3">

<label>Nama Wisata</label>

<input
type="text"
name="nama"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Kategori</label>

<select
name="kategori"
class="form-control">

<?php

$kat = mysqli_query(
$koneksi,
"SELECT * FROM kategori"
);

while($k=mysqli_fetch_assoc($kat)){

?>

<option
value="<?= $k['id_kategori']; ?>">

<?= $k['nama_kategori']; ?>

</option>

<?php } ?>

</select>

</div>

<div class="mb-3">

<label>Kabupaten</label>

<select
name="kabupaten"
class="form-control">

<option>Bangkalan</option>
<option>Sampang</option>
<option>Pamekasan</option>
<option>Sumenep</option>

</select>

</div>

<div class="mb-3">

<label>Alamat</label>

<textarea
name="alamat"
class="form-control"></textarea>

</div>

<div class="mb-3">

<label>Deskripsi</label>

<textarea
name="deskripsi"
class="form-control"></textarea>

</div>

<div class="mb-3">

<label>Latitude</label>

<input
type="text"
name="latitude"
class="form-control">

</div>

<div class="mb-3">

<label>Longitude</label>

<input
type="text"
name="longitude"
class="form-control">

</div>

<div class="mb-3">

<label>Foto</label>

<input
type="file"
name="foto"
class="form-control">

</div>

<button
type="submit"
name="simpan"
class="btn btn-primary">

Simpan

</button>

</form>

</div>

</body>
</html>