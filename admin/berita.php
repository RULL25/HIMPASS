<?php

session_start();

include '../config/koneksi.php';

if($_SESSION['role'] != 'admin'){

    header("Location: ../auth/login.php");
    exit;

}

$data = mysqli_query($conn,"
SELECT * FROM berita
ORDER BY id DESC
");

?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>CRUD BERITA HIMPASS</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial;
}

body{

    background:
    radial-gradient(circle at top left,#ff980030,#000000),
    radial-gradient(circle at bottom right,#ffb30020,#111111);

    min-height:100vh;

    color:white;

    padding:30px;

}

.container-box{

    background:rgba(0,0,0,0.75);

    backdrop-filter:blur(12px);

    border:1px solid rgba(255,255,255,0.08);

    padding:35px;

    border-radius:30px;

}

.top-header{

    display:flex;

    justify-content:space-between;

    align-items:center;

    margin-bottom:25px;

}

h2{
    color:#ffb300;
}

.btn-modern{

    background:linear-gradient(45deg,#ff9800,#ffb300);

    border:none;

    color:black;

    font-weight:bold;

    border-radius:12px;

    padding:12px 20px;

}

.btn-modern:hover{
    opacity:0.9;
}

.table{

    border-radius:20px;

    overflow:hidden;

    width:100%;

}

.table th{

    background:#ff9800 !important;

    color:black;

    text-align:justify;

    vertical-align:middle;

    padding:16px;

}

.table td{

    vertical-align:middle;

    padding:18px;

}

.poster{

    width:120px;

    height:150px;

    object-fit:cover;

    border-radius:15px;

    border:2px solid #ff9800;

}

.kolom-no{

    width:60px;

    text-align:center;

}

.kolom-gambar{

    width:170px;

    text-align:center;

}

.kolom-judul{

    width:250px;

    text-align:left;

}

.kolom-isi{

    width:450px;

    text-align:justify;

    line-height:32px;

}

.kolom-tanggal{

    width:180px;

    text-align:center;

}

.kolom-aksi{

    width:220px;

    text-align:center;

}

.btn-edit{

    background:#ffc107;

    border:none;

    color:black;

    padding:8px 14px;

    border-radius:10px;

    font-weight:bold;

    text-decoration:none;

    margin-right:5px;

}

.btn-hapus{

    background:#dc3545;

    border:none;

    color:white;

    padding:8px 14px;

    border-radius:10px;

    font-weight:bold;

    text-decoration:none;

}

.btn-edit:hover,
.btn-hapus:hover{

    opacity:0.9;

    color:white;

}

</style>

</head>
<body>

<div class="container-box">

<div class="top-header">

    <h2>
        CRUD BERITA HIMPASS
    </h2>

    <div>

        <a href="dashboard.php"
        class="btn btn-modern">

            Kembali Dashboard

        </a>

        <a href="tambah_berita.php"
        class="btn btn-modern">

            + Tambah Berita

        </a>

    </div>

</div>

<div class="table-responsive">

<table class="table table-dark table-hover align-middle">

<thead>

<tr>

<th>No</th>
<th>Gambar</th>
<th>Judul</th>
<th>Isi</th>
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

<td class="kolom-no">

    <?php echo $no++; ?>

</td>

<td class="kolom-gambar">

    <img
    src="../assets/img/<?php echo $d['gambar']; ?>"
    class="poster">

</td>

<td class="kolom-judul">

    <?php echo $d['judul']; ?>

</td>

<td class="kolom-isi">

    <?php echo $d['isi']; ?>

</td>

<td class="kolom-tanggal">

    <?php echo date('d M Y', strtotime($d['tanggal'])); ?>

</td>

<td class="kolom-aksi">

    <a href="edit_berita.php?id=<?php echo $d['id']; ?>"
    class="btn-edit">

        <i class="bi bi-pencil-fill"></i>

        Edit

    </a>

    <a href="hapus_berita.php?id=<?php echo $d['id']; ?>"
    class="btn-hapus"
    onclick="return confirm('Yakin ingin menghapus berita ini?')">

        <i class="bi bi-trash-fill"></i>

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
```
