<?php

include '../config/koneksi.php';

$id = $_POST['id'];

$judul = $_POST['judul'];

$tanggal = $_POST['tanggal'];

$lokasi = $_POST['lokasi'];

$deskripsi = $_POST['deskripsi'];

$gambar_lama = $_POST['gambar_lama'];

$gambar = $_FILES['gambar']['name'];

$tmp = $_FILES['gambar']['tmp_name'];

if($gambar != ''){

    move_uploaded_file($tmp,
    "../assets/img/".$gambar);

}else{

    $gambar = $gambar_lama;

}

mysqli_query($conn,"
UPDATE kegiatan SET

judul='$judul',
tanggal='$tanggal',
lokasi='$lokasi',
deskripsi='$deskripsi',
gambar='$gambar'

WHERE id='$id'
");

header("Location: kegiatan.php");

?>