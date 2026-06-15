<?php

include '../config/koneksi.php';

if(isset($_POST['daftar'])){

    mysqli_query($conn,"
INSERT INTO pendaftaran_anggota
(
    nama,
    alamat,
    gender,
    hobi,
    minat_bakat,
    asal_sekolah,
    universitas,
    status_baca
)
VALUES
(
    '$_POST[nama]',
    '$_POST[alamat]',
    '$_POST[gender]',
    '$_POST[hobi]',
    '$_POST[minat_bakat]',
    '$_POST[asal_sekolah]',
    '$_POST[universitas]',
    'belum'
)
");

    echo "
    <script>
    alert('Pendaftaran berhasil');
    window.location='form_pendaftaran.php';
    </script>
    ";
}

?>

<!DOCTYPE html>
<html>
<head>

<title>Pendaftaran Anggota HIMPASS</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{

    background:#111;
    color:white;
    font-family:Arial;

}

.box{

    max-width:700px;
    margin:auto;
    margin-top:40px;
    background:#1a1a1a;
    padding:30px;
    border-radius:20px;

}

.btn-orange{

    background:linear-gradient(45deg,#ff9800,#ffb300);
    border:none;
    color:black;
    font-weight:bold;

}

</style>

</head>
<body>

<div class="box">

<h2 class="mb-4" style="color:#ffb300;">
    Form Pendaftaran Anggota Baru
</h2>

<form method="POST">

<div class="mb-3">
<input type="text" name="nama" class="form-control" placeholder="Nama Lengkap" required>
</div>

<div class="mb-3">
<textarea name="alamat" class="form-control" placeholder="Alamat" required></textarea>
</div>

<div class="mb-3">
<select name="gender" class="form-control" required>
<option value="">Pilih Gender</option>
<option>Laki-laki</option>
<option>Perempuan</option>
</select>
</div>

<div class="mb-3">
<input type="text" name="hobi" class="form-control" placeholder="Hobi">
</div>

<div class="mb-3">
<input type="text" name="minat_bakat" class="form-control" placeholder="Minat Bakat">
</div>

<div class="mb-3">
<input type="text" name="asal_sekolah" class="form-control" placeholder="Asal Sekolah">
</div>

<div class="mb-3">
<input type="text" name="universitas" class="form-control" placeholder="Universitas">
</div>

<button type="submit" name="daftar" class="btn btn-orange w-100">
    DAFTAR
</button>

</form>

</div>

</body>
</html>