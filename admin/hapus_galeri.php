<?php

include '../config/koneksi.php';

$id = $_GET['id'];

mysqli_query($conn,"
DELETE FROM galeri
WHERE id='$id'
");

header("Location: galeri.php");

?>