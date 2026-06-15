<?php

include '../config/koneksi.php';

$nama_album = $_POST['nama_album'];
$deskripsi = $_POST['deskripsi'];

$cover = $_FILES['cover']['name'];
$tmp = $_FILES['cover']['tmp_name'];

move_uploaded_file(
    $tmp,
    "../assets/album/".$cover
);

mysqli_query($conn,"
INSERT INTO album
(
    nama_album,
    deskripsi,
    cover
)

VALUES
(
    '$nama_album',
    '$deskripsi',
    '$cover'
)
");

header("Location: album.php");

?>