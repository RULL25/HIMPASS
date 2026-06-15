<?php

include '../config/koneksi.php';

$judul = $_POST['judul'];
$deskripsi = $_POST['deskripsi'];
$album_id = $_POST['album_id'];

$gambar = $_FILES['gambar']['name'];
$tmp = $_FILES['gambar']['tmp_name'];

/* folder upload */
$folder = "../assets/img/";

/* upload file */
move_uploaded_file($tmp, $folder.$gambar);

/* simpan database */
mysqli_query($conn,"
INSERT INTO galeri
(album_id, judul, deskripsi, gambar)
VALUES
('$album_id','$judul','$deskripsi','$gambar')
");

header("Location: galeri.php");

?>