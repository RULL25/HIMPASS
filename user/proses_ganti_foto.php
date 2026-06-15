<?php

session_start();
include '../config/koneksi.php';

$id = $_SESSION['id'];

$nama_file = time().'.png';

$path = "../assets/profile/".$nama_file;

move_uploaded_file($_FILES['foto']['tmp_name'], $path);

mysqli_query($conn,"
UPDATE users 
SET foto='$nama_file'
WHERE id='$id'
");

echo "success";

?>