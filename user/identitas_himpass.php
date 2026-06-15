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
<title>Identitas HIMPASS</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#111;
    color:white;
    font-family:Arial;
}

.container{
    margin-top:40px;
}

.card-box{

    background:rgba(255,255,255,0.05);
    border-radius:25px;
    padding:30px;
    margin-bottom:30px;

    border:1px solid rgba(255,255,255,0.08);

    backdrop-filter:blur(10px);
}

.title{
    color:#ffb300;
    font-weight:bold;
    margin-bottom:20px;
}

.poster{
    width:100%;
    max-height:500px;

    border-radius:20px;

    object-fit:contain;

    background:#222;

    padding:10px;
}

audio{
    width:100%;
    margin-top:20px;
}

.desc{
    margin-top:25px;
    line-height:1.9;
    text-align:justify;
    color:#ddd;
}

.badge-type{

    background:linear-gradient(45deg,#ff9800,#ffb300);
    color:black;

    padding:8px 18px;

    border-radius:12px;

    font-weight:bold;

    display:inline-block;

    margin-bottom:20px;
}

</style>

</head>
<body>

<div class="container">

<h2 class="text-warning mb-5">
    Identitas HIMPASS
</h2>

<?php

$data = mysqli_query($conn,"
SELECT * FROM identitas_himpass
ORDER BY id DESC
");

while($d = mysqli_fetch_array($data)){

?>

<div class="card-box">

    <div class="badge-type">

        <?php echo strtoupper($d['tipe']); ?>

    </div>

    <h3 class="title">

        <?php echo $d['judul']; ?>

    </h3>

    <!-- POSTER -->
    <?php if(!empty($d['gambar']) && file_exists("../assets/identitas/".$d['gambar'])){ ?>

    <img 
    src="../assets/identitas/<?php echo $d['gambar']; ?>"
    class="poster">

<?php } else { ?>

    <p class="text-muted">Poster belum tersedia</p>

<?php } ?>

    <!-- AUDIO -->
   <?php if(!empty($d['audio']) && file_exists("../assets/audio/".$d['audio'])){ ?>

    <audio controls>
        <source src="../assets/audio/<?php echo $d['audio']; ?>" type="audio/mpeg">
    </audio>

<?php } ?>

    <!-- DESKRIPSI -->
    <div class="desc">

        <?php echo nl2br($d['deskripsi']); ?>

    </div>

</div>

<?php } ?>

</div>

</body>
</html>