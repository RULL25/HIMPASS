<?php
include '../config/koneksi.php';

$id = $_GET['id'];

/*
AMBIL DATA FILE DULU
*/
$data = mysqli_query($conn,"SELECT * FROM identitas_himpass WHERE id='$id'");
$d = mysqli_fetch_array($data);

/*
HAPUS FILE GAMBAR
*/
if(!empty($d['gambar'])){
    unlink("../assets/identitas/".$d['gambar']);
}

/*
HAPUS FILE AUDIO
*/
if(!empty($d['audio'])){
    unlink("../assets/audio/".$d['audio']);
}

/*
HAPUS DATABASE
*/
mysqli_query($conn,"DELETE FROM identitas_himpass WHERE id='$id'");

header("Location: identitas_himpass.php");
?>