<?php

include '../config/koneksi.php';

$id = $_GET['id'];

$data = mysqli_query($conn,"
SELECT * FROM berita
WHERE id='$id'
");

$d = mysqli_fetch_array($data);

if($d['gambar'] != ''){

    unlink("../assets/img/".$d['gambar']);

}

mysqli_query($conn,"
DELETE FROM berita
WHERE id='$id'
");

header("Location: berita.php");

?>