<?php

include '../config/koneksi.php';

$id = $_POST['id'];

$judul = $_POST['judul'];

$deskripsi = $_POST['deskripsi'];

$gambar = $_FILES['gambar']['name'];

$tmp = $_FILES['gambar']['tmp_name'];

if($gambar != ''){

    move_uploaded_file(
    $tmp,
    "../assets/img/".$gambar
    );

    mysqli_query($conn,"
    UPDATE galeri SET

    judul='$judul',
    deskripsi='$deskripsi',
    gambar='$gambar'

    WHERE id='$id'
    ");

}else{

    mysqli_query($conn,"
    UPDATE galeri SET

    judul='$judul',
    deskripsi='$deskripsi'

    WHERE id='$id'
    ");

}

header("Location: galeri.php");

?>