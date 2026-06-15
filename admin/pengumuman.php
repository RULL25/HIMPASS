<?php

session_start();

include '../config/koneksi.php';

if($_SESSION['role'] != 'admin'){

    header("Location: ../auth/login.php");
    exit;

}

$data = mysqli_query($conn,"
SELECT * FROM pengumuman
ORDER BY id DESC
");

?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Pengumuman HIMPASS</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{

    background:#111;
    color:white;
    padding:30px;
    font-family:Arial;

}

.container-box{

    background:#1a1a1a;
    padding:30px;
    border-radius:25px;

}

h2{
    color:#ffb300;
    margin-bottom:25px;
}

.btn-modern{

    background:linear-gradient(45deg,#ff9800,#ffb300);
    border:none;
    color:black;
    font-weight:bold;
    border-radius:12px;
    padding:10px 20px;
    text-decoration:none;

}

.table{

    margin-top:20px;

}

.table th{

    background:#ff9800 !important;
    color:black;

}

.table td{
    vertical-align:middle;
}

.btn-edit{

    background:#ffc107;
    color:black;
    padding:8px 15px;
    border-radius:10px;
    text-decoration:none;
    font-weight:bold;

}

.btn-hapus{

    background:#dc3545;
    color:white;
    padding:8px 15px;
    border-radius:10px;
    text-decoration:none;
    font-weight:bold;

}

</style>

</head>
<body>

<div class="container-box">

<div class="d-flex justify-content-between align-items-center">

    <h2>CRUD PENGUMUMAN HIMPASS</h2>

    <div>

        <a href="dashboard.php" class="btn-modern">
            Kembali Dashboard
        </a>

       <a href="tambah_pengumuman.php" class="btn-modern">
    + Tambah Pengumuman
</a>
    </div>

</div>

<div class="table-responsive">

<table class="table table-dark table-hover">

<thead>

<tr>

<th>No</th>
<th>Judul</th>
<th>Isi Pengumuman</th>
<th>Tanggal</th>
<th>Aksi</th>

</tr>

</thead>

<tbody>

<?php

$no = 1;

while($d = mysqli_fetch_array($data)){

?>

<tr>

<td>
    <?php echo $no++; ?>
</td>

<td>
    <?php echo $d['judul']; ?>
</td>

<td style="max-width:400px; text-align:justify;">
    <?php echo $d['isi']; ?>
</td>

<td>
    <?php echo date('d M Y', strtotime($d['tanggal'])); ?>
</td>

<td>

    <a href="edit_pengumuman.php?id=<?php echo $d['id']; ?>"
    class="btn-edit">

        Edit

    </a>

    <a href="hapus_pengumuman.php?id=<?php echo $d['id']; ?>"
    class="btn-hapus"
    onclick="return confirm('Yakin ingin menghapus?')">

        Hapus

    </a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</body>
</html>