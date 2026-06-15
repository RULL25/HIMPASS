<?php

session_start();

if($_SESSION['role'] != 'admin'){

    header("Location: ../auth/login.php");
    exit;

}

?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Tambah Pengumuman</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{

    background:#111;
    color:white;
    padding:40px;
    font-family:Arial;

}

.form-box{

    max-width:600px;
    margin:auto;
    background:#1a1a1a;
    padding:35px;
    border-radius:25px;

}

h2{

    color:#ffb300;
    margin-bottom:25px;

}

.form-control{

    background:#222;
    border:none;
    color:white;

}

.form-control:focus{

    background:#222;
    color:white;
    border:1px solid #ff9800;
    box-shadow:none;

}

.btn-modern{

    background:linear-gradient(45deg,#ff9800,#ffb300);
    border:none;
    color:black;
    font-weight:bold;
    width:100%;
    padding:12px;
    border-radius:12px;

}

</style>

</head>
<body>

<div class="form-box">

<h2>Tambah Pengumuman</h2>

<form action="proses_tambah_pengumuman.php"
method="POST">

<div class="mb-3">

<label>Judul Pengumuman</label>

<input type="text"
name="judul"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Isi Pengumuman</label>

<textarea
name="isi"
class="form-control"
rows="5"
required></textarea>

</div>

<div class="mb-3">

<label>Tanggal</label>

<input type="date"
name="tanggal"
class="form-control"
required>

</div>

<button type="submit"
class="btn btn-modern">

Simpan Pengumuman

</button>

</form>

</div>

</body>
</html>