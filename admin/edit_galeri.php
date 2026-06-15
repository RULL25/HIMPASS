<?php

include '../config/koneksi.php';

$id = $_GET['id'];

$data = mysqli_query($conn,"
SELECT * FROM galeri
WHERE id='$id'
");

$d = mysqli_fetch_array($data);

?>

<!DOCTYPE html>
<html>
<head>

<title>Edit Galeri</title>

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

img{
    width:200px;
    border-radius:15px;
    margin-top:10px;
}

</style>

</head>
<body>

<div class="form-box">

<h2 class="text-warning mb-4">
Edit Galeri
</h2>

<form action="proses_edit_galeri.php"
method="POST"
enctype="multipart/form-data">

<input type="hidden"
name="id"
value="<?php echo $d['id']; ?>">

<div class="mb-3">

<label>Judul</label>

<input type="text"
name="judul"
class="form-control"
value="<?php echo $d['judul']; ?>">

</div>

<div class="mb-3">

<label>Deskripsi</label>

<textarea
name="deskripsi"
class="form-control"
rows="4"><?php echo $d['deskripsi']; ?></textarea>

</div>

<div class="mb-3">

<label>Foto Lama</label>

<br>

<img src="../assets/img/<?php echo $d['gambar']; ?>">

</div>

<div class="mb-3">

<label>Ganti Foto</label>

<input type="file"
name="gambar"
class="form-control">

</div>

<button type="submit"
class="btn btn-warning w-100">

Update Galeri

</button>

</form>

</div>

</body>
</html>