<?php

include '../config/koneksi.php';

$judul = $_POST['judul'];
$tanggal = $_POST['tanggal'];
$lokasi = $_POST['lokasi'];
$deskripsi = $_POST['deskripsi'];

$gambar = $_FILES['gambar']['name'];

$tmp = $_FILES['gambar']['tmp_name'];

move_uploaded_file($tmp,
"../assets/img/".$gambar);

mysqli_query($conn,"
INSERT INTO kegiatan
VALUES(
NULL,
'$judul',
'$tanggal',
'$lokasi',
'$deskripsi',
'$gambar'
)
");

header("Location: kegiatan.php");

?>