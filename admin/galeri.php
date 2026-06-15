<?php

session_start();

include '../config/koneksi.php';

if($_SESSION['role'] != 'admin'){

    header("Location: ../auth/login.php");
    exit;

}

$data = mysqli_query($conn,"
SELECT * FROM galeri
ORDER BY id DESC
");

?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Upload Galeri HIMPASS</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>

body{

    background:
    radial-gradient(circle at top left,#ff980030,#000000),
    radial-gradient(circle at bottom right,#ffb30020,#111111);

    min-height:100vh;

    padding:30px;

    color:white;

    font-family:Arial;

}

.container-box{

    background:rgba(0,0,0,0.75);

    padding:35px;

    border-radius:30px;

    border:1px solid rgba(255,255,255,0.08);

}

.top-header{

    display:flex;

    justify-content:space-between;

    align-items:center;

    margin-bottom:30px;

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

.galeri-img{

    width:100%;

    height:250px;

    object-fit:cover;

    border-radius:20px;

    border:2px solid #ff9800;

}

.card-galeri{

    background:#111;

    border-radius:25px;

    padding:20px;

    height:100%;

    border:1px solid rgba(255,255,255,0.05);

}

</style>

</head>
<body>

<div class="container-box">

<div class="top-header">

    <h2>UPLOAD GALERI HIMPASS</h2>

    <div>

        <a href="dashboard.php"
        class="btn btn-modern">

            Kembali Dashboard

        </a>

        <a href="tambah_galeri.php"
        class="btn btn-modern">

            + Upload Foto

        </a>

    </div>

</div>

<div class="row g-4">

<?php while($d = mysqli_fetch_array($data)){ ?>

<div class="col-md-4">

    <div class="card-galeri">

        <img
        src="../assets/img/<?php echo $d['gambar']; ?>"
        class="galeri-img">

        <h5 class="mt-3 text-warning">

            <?php echo $d['judul']; ?>

        </h5>

        <p style="text-align:justify;">

            <?php echo $d['deskripsi']; ?>

        </p>

        <div class="mt-3">

            <a href="edit_galeri.php?id=<?php echo $d['id']; ?>"
            class="btn btn-warning">

                Edit

            </a>

            <a href="hapus_galeri.php?id=<?php echo $d['id']; ?>"
            class="btn btn-danger"
            onclick="return confirm('Yakin ingin menghapus foto ini?')">

                Hapus

            </a>

        </div>

    </div>

</div>

<?php } ?>

</div>

</div>

</body>
</html>