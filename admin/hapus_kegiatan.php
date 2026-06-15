<?php

include '../config/koneksi.php';

$id = $_GET['id'];

mysqli_query($conn,"
DELETE FROM kegiatan
WHERE id='$id'
");

header("Location: kegiatan.php");

?>