<?php
include '../config/koneksi.php';

$id = $_GET['id'];

mysqli_query($conn,"DELETE FROM anggota_aktif WHERE id='$id'");

header("Location: anggota_aktif.php");
?>