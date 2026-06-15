<?php

include '../config/koneksi.php';

$id = $_POST['id'];

$judul = $_POST['judul'];

$isi = $_POST['isi'];

$tanggal = $_POST['tanggal'];

mysqli_query($conn,"
UPDATE pengumuman SET

judul='$judul',
isi='$isi',
tanggal='$tanggal'

WHERE id='$id'
");

header("Location: pengumuman.php");

?>