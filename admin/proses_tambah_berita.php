<?php

include '../config/koneksi.php';

$judul = $_POST['judul'];

$isi = $_POST['isi'];

$tanggal = $_POST['tanggal'];

$gambar = $_FILES['gambar']['name'];

$tmp = $_FILES['gambar']['tmp_name'];

move_uploaded_file($tmp, "../assets/img/".$gambar);

mysqli_query($conn, "

INSERT INTO berita
(
judul,
isi,
gambar,
tanggal
)

VALUES
(
'$judul',
'$isi',
'$gambar',
'$tanggal'
)

");

header("Location: berita.php");

?>