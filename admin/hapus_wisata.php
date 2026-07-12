<?php

include 'auth.php';
include '../config/koneksi.php';

$id = $_GET['id'];

$data = mysqli_query(
$koneksi,
"SELECT * FROM wisata
WHERE id_wisata='$id'"
);

$d = mysqli_fetch_assoc($data);

if(file_exists("../upload/".$d['foto_utama'])){

unlink("../upload/".$d['foto_utama']);

}

mysqli_query(
$koneksi,
"DELETE FROM wisata
WHERE id_wisata='$id'"
);

header("Location: wisata.php");
exit;