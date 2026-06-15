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

<title>Pendaftaran Anggota</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{

    background:#111;
    color:white;
    font-family:Arial;
    padding:30px;

}

.card-box{

    background:#1a1a1a;
    border-radius:20px;
    padding:25px;

}

table{

    color:white !important;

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

<div class="d-flex justify-content-between align-items-center mb-4">

    <h2 style="color:#ffb300;">
        Data Pendaftaran Anggota
    </h2>

    <a href="dashboard.php" class="btn btn-orange">
        Kembali
    </a>

</div>

<div class="card-box">

<h4 class="mb-4">
    QR CODE PENDAFTARAN
</h4>

<img 
src="https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=http://localhost/himpass/user/form_pendaftaran.php">

<hr class="my-4">

<table class="table table-dark table-hover">

<tr>

    <th>No</th>
    <th>Nama</th>
    <th>Alamat</th>
    <th>Gender</th>
    <th>Hobi</th>
    <th>Minat Bakat</th>
    <th>Asal Sekolah</th>
    <th>Universitas</th>
    <th>Aksi</th>

</tr>

<?php

$no = 1;

$data = mysqli_query($conn,"
SELECT * FROM pendaftaran_anggota
ORDER BY id DESC
");

while($d = mysqli_fetch_array($data)){

?>

<tr>

<td><?php echo $no++; ?></td>
<td><?php echo $d['nama']; ?></td>
<td><?php echo $d['alamat']; ?></td>
<td><?php echo $d['gender']; ?></td>
<td><?php echo $d['hobi']; ?></td>
<td><?php echo $d['minat_bakat']; ?></td>
<td><?php echo $d['asal_sekolah']; ?></td>
<td><?php echo $d['universitas']; ?></td>

<td>

<a href="hapus_pendaftaran.php?id=<?php echo $d['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Hapus data?')">

Hapus

</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>