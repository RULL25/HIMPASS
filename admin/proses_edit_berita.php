<?php

include '../config/koneksi.php';

$id = $_POST['id'];

$judul = $_POST['judul'];

$isi = $_POST['isi'];

$tanggal = $_POST['tanggal'];

$gambar = $_FILES['gambar']['name'];

$tmp = $_FILES['gambar']['tmp_name'];

if($gambar != ''){

    move_uploaded_file($tmp,
    "../assets/img/".$gambar);

    mysqli_query($conn,"
    UPDATE berita SET

    judul='$judul',
    isi='$isi',
    gambar='$gambar',
    tanggal='$tanggal'

    WHERE id='$id'
    ");

}else{

    mysqli_query($conn,"
    UPDATE berita SET

    judul='$judul',
    isi='$isi',
    tanggal='$tanggal'

    WHERE id='$id'
    ");

}

header("Location: berita.php");

?>