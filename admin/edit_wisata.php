<?php
include 'auth.php';
include '../config/koneksi.php';

if(!isset($_GET['id'])){
    header("Location: wisata.php");
    exit;
}

$id = $_GET['id'];

$data = mysqli_query(
    $koneksi,
    "SELECT * FROM wisata WHERE id_wisata='$id'"
);

$d = mysqli_fetch_assoc($data);

if(!$d){
    header("Location: wisata.php");
    exit;
}

if(isset($_POST['update'])){

    $nama       = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $kategori   = $_POST['kategori'];
    $kabupaten  = $_POST['kabupaten'];
    $alamat     = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $deskripsi  = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);
    $latitude   = $_POST['latitude'];
    $longitude  = $_POST['longitude'];

    // Jika upload foto baru
    if($_FILES['foto']['name'] != ''){

        $foto = time().'_'.$_FILES['foto']['name'];

        move_uploaded_file(
            $_FILES['foto']['tmp_name'],
            "../upload/".$foto
        );

        // Hapus foto lama
        if(
            !empty($d['foto_utama']) &&
            file_exists("../upload/".$d['foto_utama'])
        ){
            unlink("../upload/".$d['foto_utama']);
        }

        mysqli_query(
            $koneksi,
            "UPDATE wisata SET

            id_kategori='$kategori',
            nama_wisata='$nama',
            kabupaten='$kabupaten',
            alamat='$alamat',
            deskripsi='$deskripsi',
            latitude='$latitude',
            longitude='$longitude',
            foto_utama='$foto'

            WHERE id_wisata='$id'"
        );

    }else{

        mysqli_query(
            $koneksi,
            "UPDATE wisata SET

            id_kategori='$kategori',
            nama_wisata='$nama',
            kabupaten='$kabupaten',
            alamat='$alamat',
            deskripsi='$deskripsi',
            latitude='$latitude',
            longitude='$longitude'

            WHERE id_wisata='$id'"
        );
    }

    header("Location: wisata.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Edit Wisata</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

</head>

<body>

<nav class="navbar navbar-dark bg-primary">

<div class="container">

<a href="dashboard.php"
class="navbar-brand">

Dashboard Admin

</a>

<a href="wisata.php"
class="btn btn-light">

Kembali

</a>

</div>

</nav>

<div class="container mt-4">

<div class="card shadow">

<div class="card-header bg-warning">

<h4 class="mb-0">
Edit Wisata
</h4>

</div>

<div class="card-body">

<form
method="POST"
enctype="multipart/form-data">

<div class="mb-3">

<label class="form-label">
Nama Wisata
</label>

<input
type="text"
name="nama"
class="form-control"
value="<?= $d['nama_wisata']; ?>"
required>

</div>

<div class="mb-3">

<label class="form-label">
Kategori
</label>

<select
name="kategori"
class="form-control"
required>

<?php

$kategori = mysqli_query(
$koneksi,
"SELECT * FROM kategori"
);

while($k = mysqli_fetch_assoc($kategori)){

$selected = "";

if($k['id_kategori'] == $d['id_kategori']){
    $selected = "selected";
}

?>

<option
value="<?= $k['id_kategori']; ?>"
<?= $selected; ?>>

<?= $k['nama_kategori']; ?>

</option>

<?php } ?>

</select>

</div>

<div class="mb-3">

<label class="form-label">
Kabupaten
</label>

<select
name="kabupaten"
class="form-control"
required>

<option value="Bangkalan"
<?= ($d['kabupaten']=="Bangkalan") ? "selected" : ""; ?>>
Bangkalan
</option>

<option value="Sampang"
<?= ($d['kabupaten']=="Sampang") ? "selected" : ""; ?>>
Sampang
</option>

<option value="Pamekasan"
<?= ($d['kabupaten']=="Pamekasan") ? "selected" : ""; ?>>
Pamekasan
</option>

<option value="Sumenep"
<?= ($d['kabupaten']=="Sumenep") ? "selected" : ""; ?>>
Sumenep
</option>

</select>

</div>

<div class="mb-3">

<label class="form-label">
Alamat
</label>

<textarea
name="alamat"
class="form-control"
rows="3"><?= $d['alamat']; ?></textarea>

</div>

<div class="mb-3">

<label class="form-label">
Deskripsi
</label>

<textarea
name="deskripsi"
class="form-control"
rows="5"><?= $d['deskripsi']; ?></textarea>

</div>

<div class="row">

<div class="col-md-6">

<div class="mb-3">

<label class="form-label">
Latitude
</label>

<input
type="text"
name="latitude"
class="form-control"
value="<?= $d['latitude']; ?>"
required>

</div>

</div>

<div class="col-md-6">

<div class="mb-3">

<label class="form-label">
Longitude
</label>

<input
type="text"
name="longitude"
class="form-control"
value="<?= $d['longitude']; ?>"
required>

</div>

</div>

</div>

<div class="mb-3">

<label class="form-label">
Foto Saat Ini
</label>

<br>

<?php if(!empty($d['foto_utama'])){ ?>

<img
src="../upload/<?= $d['foto_utama']; ?>"
width="250"
class="img-thumbnail">

<?php }else{ ?>

<p class="text-danger">
Belum ada foto
</p>

<?php } ?>

</div>

<div class="mb-3">

<label class="form-label">
Ganti Foto (Opsional)
</label>

<input
type="file"
name="foto"
class="form-control">

</div>

<button
type="submit"
name="update"
class="btn btn-warning">

Update Data

</button>

<a
href="wisata.php"
class="btn btn-secondary">

Batal

</a>

</form>

</div>

</div>

</div>

</body>
</html>