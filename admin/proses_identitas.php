<?php

include '../config/koneksi.php';

$judul = $_POST['judul'];
$deskripsi = $_POST['deskripsi'];
$tipe = $_POST['tipe'];

/*
|--------------------------------------------------------------------------
| UPLOAD GAMBAR
|--------------------------------------------------------------------------
*/

$gambar = '';

if(!empty($_FILES['gambar']['name'])){

    $gambar = time().'_'.$_FILES['gambar']['name'];

    move_uploaded_file(
        $_FILES['gambar']['tmp_name'],
        "../assets/identitas/".$gambar
    );
}

/*
|--------------------------------------------------------------------------
| UPLOAD AUDIO
|--------------------------------------------------------------------------
*/

$audio = '';

if(!empty($_FILES['audio']['name'])){

    $audio = time().'_'.$_FILES['audio']['name'];

    move_uploaded_file(
        $_FILES['audio']['tmp_name'],
        "../assets/audio/".$audio
    );
}

/*
|--------------------------------------------------------------------------
| SIMPAN DATABASE
|--------------------------------------------------------------------------
*/

mysqli_query($conn,"
INSERT INTO identitas_himpass
(judul,deskripsi,gambar,audio,tipe)

VALUES
('$judul','$deskripsi','$gambar','$audio','$tipe')
");

header("Location: identitas_himpass.php");

?>