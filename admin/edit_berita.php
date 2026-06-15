<?php

include '../config/koneksi.php';

$id = $_GET['id'];

$data = mysqli_query($conn,"
SELECT * FROM berita
WHERE id='$id'
");

$d = mysqli_fetch_array($data);

?>

<!DOCTYPE html>
<html>
<head>

<title>Edit Berita</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#111;
    color:white;
    padding:40px;
    font-family:Arial;
}

.form-box{
    max-width:650px;
    margin:auto;
    background:#1a1a1a;
    padding:35px;
    border-radius:25px;
}

.btn-modern{
    background:linear-gradient(45deg,#ff9800,#ffb300);
    border:none;
    color:black;
    font-weight:bold;
}

img{
    width:150px;
    height:200px;
    object-fit:cover;
    border-radius:15px;
    margin-top:10px;
}

</style>

</head>
<body>

<div class="form-box">

<h2 class="text-warning mb-4">
Edit Berita
</h2>

<form action="proses_edit_berita.php"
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
value="<?php echo $d['judul']; ?>"
required>

</div>

<div class="mb-3">

<label>Isi</label>

<textarea
name="isi"
class="form-control"
rows="5"
required><?php echo $d['isi']; ?></textarea>

</div>

<div class="mb-3">

<label>Tanggal</label>

<input type="date"
name="tanggal"
class="form-control"
value="<?php echo $d['tanggal']; ?>"
required>

</div>

<div class="mb-3">

<label>Poster Lama</label>

<br>

<img src="../assets/img/<?php echo $d['gambar']; ?>">

</div>

<div class="mb-4">

<label>Ganti Poster</label>

<input type="file"
name="gambar"
class="form-control">

</div>

<button type="submit"
class="btn btn-modern w-100">

Update Berita

</button>

</form>

</div>

</body>
</html>