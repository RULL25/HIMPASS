<?php
session_start();
include '../config/koneksi.php';

if(!isset($_SESSION['role'])){
    header("Location: ../auth/login.php");
    exit;
}

$data = mysqli_query($conn,"SELECT * FROM anggota ORDER BY angkatan ASC");
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Database Anggota</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:
    radial-gradient(circle at top left,#ff980030,#000000),
    radial-gradient(circle at bottom right,#ffb30020,#111111);
    color:white;
    font-family:Arial;
}

.card-box{
    background:rgba(255,255,255,0.05);
    border:1px solid rgba(255,255,255,0.1);
    backdrop-filter:blur(12px);
    border-radius:25px;
    padding:25px;
}

.section-title{
    color:#ffb300;
    font-weight:bold;
}

.btn-modern{
    background:linear-gradient(45deg,#ff9800,#ffb300);
    border:none;
    color:black;
    font-weight:bold;
    border-radius:12px;
    padding:10px 20px;
}

.table-modern{
    background:rgba(255,255,255,0.05);
    border-radius:15px;
    overflow:hidden;
}

.table-modern th{
    background:#ff9800;
    color:black;
}
</style>

</head>

<body>

<div class="container py-4">

<div class="card-box">

<h3 class="section-title">Database Anggota</h3>

<a href="export_excel.php" class="btn btn-success mb-3">Export Excel</a>

<form method="POST">
<div class="row g-2 mb-3">

<input class="col form-control" name="nama" placeholder="Nama">
<input class="col form-control" name="alamat" placeholder="Alamat">
<input class="col form-control" name="kampus" placeholder="Kampus">
<input class="col form-control" name="angkatan" placeholder="Angkatan">

<button class="btn btn-modern col-1">+</button>

</div>
</form>

<div class="table-responsive">

<table class="table table-dark table-hover table-modern align-middle">

<thead>
<tr>
<th>No</th>
<th>Nama</th>
<th>Alamat</th>
<th>Kampus</th>
<th>Angkatan</th>
<th>Aksi</th>
</tr>
</thead>

<tbody>

<?php $no=1; while($d = mysqli_fetch_array($data)){ ?>

<tr>

<form method="POST">

<td><?php echo $no++; ?></td>

<td>
<input type="hidden" name="id" value="<?php echo $d['id']; ?>">
<input class="form-control" name="nama" value="<?php echo $d['nama']; ?>">
</td>

<td>
<input class="form-control" name="alamat" value="<?php echo $d['alamat']; ?>">
</td>

<td>
<input class="form-control" name="kampus" value="<?php echo $d['kampus']; ?>">
</td>

<td>
<input class="form-control" name="angkatan" value="<?php echo $d['angkatan']; ?>">
</td>

<td>
<button name="edit" class="btn btn-warning btn-sm">Edit</button>
<a href="?hapus=<?php echo $d['id']; ?>" class="btn btn-danger btn-sm">Hapus</a>
</td>

</form>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</div>

</body>
</html>