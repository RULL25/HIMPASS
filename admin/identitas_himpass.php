<?php
session_start();
include '../config/koneksi.php';

if($_SESSION['role'] != 'admin'){
    header("Location: ../auth/login.php");
    exit;
}

$data = mysqli_query($conn,"
SELECT * FROM identitas_himpass
ORDER BY id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Identitas HIMPASS</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body style="background:#111;color:white;padding:30px;">

<div class="container">

<h2 class="text-warning mb-4">Identitas HIMPASS</h2>

<a href="tambah_identitas.php" class="btn btn-warning mb-3">
    + Tambah Data
</a>

<table class="table table-dark table-bordered">
    <tr>
        <th>No</th>
        <th>Judul</th>
        <th>Tipe</th>
        <th>Aksi</th>
    </tr>

<?php $no=1; while($d=mysqli_fetch_array($data)){ ?>

<tr>
    <td><?= $no++; ?></td>
    <td><?= $d['judul']; ?></td>
    <td><?= $d['tipe']; ?></td>
    <td>
        <a href="hapus_identitas.php?id=<?= $d['id']; ?>"
           onclick="return confirm('Hapus data ini?')"
           class="btn btn-danger btn-sm">
           Hapus
        </a>
    </td>
</tr>

<?php } ?>

</table>

</div>

</body>
</html>