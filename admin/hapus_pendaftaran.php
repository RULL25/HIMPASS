<?php

include '../config/koneksi.php';

$id = $_GET['id'];

mysqli_query($conn,"
DELETE FROM pendaftaran_anggota
WHERE id='$id'
");

header("Location: pendaftaran.php");