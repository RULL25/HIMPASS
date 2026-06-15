<?php
session_start();
include '../config/koneksi.php';

if(isset($_POST['simpan'])){

    $nama_album = $_POST['nama_album'];
    $deskripsi = $_POST['deskripsi'];

    // upload cover
    $cover = $_FILES['cover']['name'];
    $tmp = $_FILES['cover']['tmp_name'];

    // folder tujuan
    $folder = "../assets/album/";

    // upload file
    move_uploaded_file($tmp, $folder.$cover);

    // simpan ke database
    mysqli_query($conn,"
    INSERT INTO album(nama_album, deskripsi, cover)
    VALUES('$nama_album','$deskripsi','$cover')
    ");

    header("Location: album.php");
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Tambah Album</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#111;
    color:white;
    font-family:Arial;
}

.container{
    max-width:600px;
    margin-top:50px;
}

.card{
    background:#1a1a1a;
    border:none;
    border-radius:20px;
}

</style>

</head>
<body>

<div class="container">

<div class="card p-4">

    <h3 class="text-warning mb-4">
        Tambah Album
    </h3>

    <form method="POST" enctype="multipart/form-data">

        <div class="mb-3">

            <label>Nama Album</label>

            <input
            type="text"
            name="nama_album"
            class="form-control"
            required>

        </div>

        <div class="mb-3">

            <label>Deskripsi</label>

            <textarea
            name="deskripsi"
            class="form-control"
            required></textarea>

        </div>

        <div class="mb-3">

            <label>Cover Album</label>

            <input
            type="file"
            name="cover"
            class="form-control"
            accept="image/*"
            required>

        </div>

        <button
        type="submit"
        name="simpan"
        class="btn btn-warning">

            Simpan Album

        </button>

    </form>

</div>

</div>

</body>
</html>