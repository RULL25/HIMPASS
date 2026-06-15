<?php

session_start();

include '../config/koneksi.php';

$id = $_SESSION['id'];

$nama_file = $_FILES['foto']['name'];

$tmp = $_FILES['foto']['tmp_name'];

$nama_baru = time().'_'.$nama_file;

/*
|--------------------------------------------------------------------------
| PATH ABSOLUTE
|--------------------------------------------------------------------------
*/

$folder = "C:/xampp/htdocs/himpass/assets/profile/";

$tujuan = $folder.$nama_baru;

/*
|--------------------------------------------------------------------------
| CEK FOLDER
|--------------------------------------------------------------------------
*/

if(!is_dir($folder)){

    mkdir($folder,0777,true);

}

/*
|--------------------------------------------------------------------------
| UPLOAD FOTO
|--------------------------------------------------------------------------
*/

if(move_uploaded_file($tmp,$tujuan)){

    mysqli_query($conn,"
    UPDATE users
    SET foto='$nama_baru'
    WHERE id='$id'
    ");

    $_SESSION['foto'] = $nama_baru;

    header("Location: dashboard.php");

}else{

    echo "Upload gagal";

}

?>