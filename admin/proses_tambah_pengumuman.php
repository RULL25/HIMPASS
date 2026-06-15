<?php

include '../config/koneksi.php';

$judul = $_POST['judul'];

$isi = $_POST['isi'];

$tanggal = $_POST['tanggal'];

mysqli_query($conn,"
INSERT INTO pengumuman
(
judul,
isi,
tanggal
)

VALUES
(
'$judul',
'$isi',
'$tanggal'
)
");

header("Location: pengumuman.php");

?>