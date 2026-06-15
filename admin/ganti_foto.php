<?php

session_start();

include '../config/koneksi.php';

if($_SESSION['role'] != 'admin'){

    header("Location: ../auth/login.php");
    exit;

}

?>

<!DOCTYPE html>
<html>
<head>

<title>Ganti Foto Profil</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{

    background:#111;
    color:white;
    font-family:Arial;
    padding:40px;

}

.box{

    max-width:500px;
    margin:auto;
    background:#1a1a1a;
    padding:30px;
    border-radius:20px;

}

.btn-modern{

    background:linear-gradient(45deg,#ff9800,#ffb300);
    border:none;
    color:black;
    font-weight:bold;
    width:100%;

}

</style>

</head>
<body>

<div class="box">

<h3 class="mb-4 text-warning">
Ganti Foto Profil
</h3>

<form action="proses_ganti_foto.php"
method="POST"
enctype="multipart/form-data">

<input type="file"
name="foto"
class="form-control mb-3"
required>

<button type="submit"
class="btn btn-modern">

Upload Foto

</button>

</form>

</div>

</body>
</html>