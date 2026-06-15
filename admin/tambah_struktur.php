<?php
session_start();
include '../config/koneksi.php';
?>

<!DOCTYPE html>
<html>
<head>

<title>Tambah Pengurus</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body style="background:#111;color:white;padding:30px;">

<div class="container">

<h2 class="text-warning mb-4">
Tambah Pengurus
</h2>
<a href="struktur.php"
class="btn btn-secondary mb-3">

← Kembali

</a>

<form action="proses_struktur.php"
method="POST"
enctype="multipart/form-data">

<input type="text"
name="nama"
placeholder="Nama"
class="form-control mb-3"
required>

<input type="text"
name="jabatan"
placeholder="Jabatan"
class="form-control mb-3"
required>

<input type="text"
name="angkatan"
placeholder="Angkatan"
class="form-control mb-3"
required>

<input type="file"
name="foto"
class="form-control mb-3"
required>

<button type="submit"
class="btn btn-warning">

Simpan

</button>

</form>

</div>

</body>
</html>