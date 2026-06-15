<?php

session_start();

include '../config/koneksi.php';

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

<title>Tambah Galeri</title>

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
    box-shadow:none;
    border:1px solid #ff9800;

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

<h2>Tambah Foto Galeri</h2>

<form action="proses_tambah_galeri.php"
method="POST"
enctype="multipart/form-data">

<div class="mb-3">

<label>Judul Foto</label>

<input type="text"
name="judul"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Deskripsi</label>

<textarea
name="deskripsi"
class="form-control"
rows="4"
required></textarea>

</div>

<div class="mb-3">
<label>Pilih Album</label>

<select name="album_id" class="form-control" required>
    <option value="">-- Pilih Album --</option>

    <?php
    $album = mysqli_query($conn,"SELECT * FROM album ORDER BY nama_album ASC");
    while($a = mysqli_fetch_array($album)){
    ?>
        <option value="<?php echo $a['id']; ?>">
            <?php echo $a['nama_album']; ?>
        </option>
    <?php } ?>
</select>
</div>

<div class="mb-3">

<label>Upload Foto</label>

<input type="file"
name="gambar"
class="form-control"
required>

</div>

<button type="submit"
class="btn btn-modern">

Simpan Galeri

</button>

</form>

</div>

</body>
</html>

