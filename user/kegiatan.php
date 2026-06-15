<?php

session_start();

include '../config/koneksi.php';

if(!isset($_SESSION['role'])){

    header("Location: ../auth/login.php");
    exit;

}

?>

<!DOCTYPE html>
<html>
<head>

<title>Kegiatan</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{

    background:#111;
    color:white;
    font-family:Arial;
    padding:30px;

}

h2{

    color:#ffb300;
    font-weight:bold;

}

.card-kegiatan{

    background:#1a1a1a;
    border-radius:25px;
    overflow:hidden;
    transition:0.3s;
    height:100%;
    display:flex;
    flex-direction:column;
    box-shadow:0 5px 20px rgba(0,0,0,0.4);

}

.card-kegiatan:hover{

    transform:translateY(-8px);

}

.card-kegiatan img{

    width:100%;
    height:250px;
    object-fit:cover;

}

.content{

    padding:20px;
    display:flex;
    flex-direction:column;
    height:100%;

}

.judul{

    color:#ffb300;
    font-size:22px;
    font-weight:bold;
    margin-bottom:15px;
    min-height:60px;

}

.info{

    color:#ffb300;
    margin-bottom:15px;
    font-size:14px;

}

.deskripsi{

    color:#ddd;
    text-align:justify;
    line-height:1.6;
    overflow:hidden;

}

.btn-kembali{

    background:linear-gradient(45deg,#ff9800,#ffb300);
    color:black;
    text-decoration:none;
    padding:10px 22px;
    border-radius:12px;
    font-weight:bold;

}
.info{

    margin-top:10px;
    margin-bottom:10px;
    color:#ffb300;

}

</style>

</head>
<body>

<div class="container-fluid">

<div class="d-flex justify-content-between align-items-center mb-5">

    <h2>
        KEGIATAN HIMPASS
    </h2>

    <a href="dashboard.php" class="btn-kembali">
        Kembali
    </a>

</div>

<div class="row g-4">

<?php

$data = mysqli_query($conn,"
SELECT * FROM kegiatan
ORDER BY id DESC
");

while($d = mysqli_fetch_array($data)){

?>

<div class="col-md-4 col-sm-6">

    <div class="card-kegiatan">

        <img src="../assets/img/<?php echo $d['gambar']; ?>">

        <div class="content">

            <h3 class="judul">

                <?php echo $d['judul']; ?>

            </h3>

            <div class="info">

                <div class="mb-2">

                    <b>Tanggal :</b>

                    <?php echo date('d M Y', strtotime($d['tanggal'])); ?>

                </div>

                <div>

                    <b>Lokasi :</b>

                    <?php echo $d['lokasi']; ?>

                </div>

            </div>

            <p class="deskripsi">

                <?php echo $d['deskripsi']; ?>

            </p>

        </div>

    </div>

</div>

<?php } ?>

</div>

</div>

</body>
</html>