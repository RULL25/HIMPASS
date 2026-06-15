<?php

session_start();

include '../config/koneksi.php';

$nama = $_POST['nama'];
$jabatan = $_POST['jabatan'];
$angkatan = $_POST['angkatan'];

$foto = $_FILES['foto']['name'];
$tmp = $_FILES['foto']['tmp_name'];

$nama_baru = time().'_'.$foto;

$folder = "../assets/struktur/";

if(!file_exists($folder)){

    mkdir($folder,0777,true);

}

move_uploaded_file($tmp,$folder.$nama_baru);

mysqli_query($conn,"
INSERT INTO struktur
(nama,jabatan,angkatan,foto)
VALUES
('$nama','$jabatan','$angkatan','$nama_baru')
");

header("Location: struktur.php");

?>