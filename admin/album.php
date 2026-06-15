<?php

session_start();
include '../config/koneksi.php';

$data = mysqli_query($conn,"
SELECT * FROM album
ORDER BY id DESC
");

?>

<!DOCTYPE html>
<html>
<head>

<title>Album Galeri</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#111;
    color:white;
    font-family:Arial;
    padding:30px;
}

.album-card{
    background:#1a1a1a;
    border-radius:20px;
    overflow:hidden;
    height:100%;
}

.album-card img{
    width:100%;
    height:250px;
    object-fit:cover;
}

</style>

</head>
<body>

<div class="container">

<div class="d-flex justify-content-between mb-4">

    <h2 class="text-warning">
        Album Galeri
    </h2>

    <a href="tambah_album.php"
    class="btn btn-warning">

        + Tambah Album

    </a>

</div>

<div class="row g-4">

<?php while($a = mysqli_fetch_array($data)){ ?>

<div class="col-md-4">

    <div class="album-card">

       <?php
$cover = !empty($a['cover'])
? "../assets/album/".$a['cover']
: "../assets/noimage.png";
?>

<img src="<?= $cover; ?>">

        <div class="p-3">

            <h4 class="text-warning">

                <?php echo $a['nama_album']; ?>

            </h4>

            <p>

                <?php echo $a['deskripsi']; ?>

            </p>

            <a href="foto_album.php?id=<?php echo $a['id']; ?>"
            class="btn btn-warning">

                Lihat Foto

            </a>

        </div>

    </div>

</div>

<?php } ?>

</div>

</div>

</body>
</html>