<?php

session_start();

if($_SESSION['role'] != 'admin'){

    header("Location: ../auth/login.php");

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kegiatan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{

            background:#0d0d0d;

            color:white;

            font-family:Arial;

            display:flex;

            justify-content:center;

            align-items:center;

            min-height:100vh;

        }

        .form-box{

            width:600px;

            background:#1a1a1a;

            padding:40px;

            border-radius:25px;

            box-shadow:0 10px 30px rgba(255,152,0,0.2);

        }

        h2{

            color:#ff9800;

            margin-bottom:25px;

            text-align:center;

        }

        .form-control{

            background:#111;

            border:none;

            color:white;

            padding:12px;

            border-radius:12px;

        }

        .btn-modern{

            width:100%;

            padding:12px;

            border:none;

            border-radius:12px;

            background:linear-gradient(45deg,#ff9800,#ffb300);

            color:black;

            font-weight:bold;

        }

    </style>

</head>
<body>

<div class="form-box">

    <h2>Tambah Kegiatan</h2>

    <form action="proses_tambah_kegiatan.php"
    method="POST"
    enctype="multipart/form-data">

        <div class="mb-3">

            <label>Judul Kegiatan</label>

            <input type="text"
            name="judul"
            class="form-control"
            required>

        </div>

        <div class="mb-3">

            <label>Tanggal</label>

            <input type="date"
            name="tanggal"
            class="form-control"
            required>

        </div>

        <div class="mb-3">

            <label>Lokasi</label>

            <input type="text"
            name="lokasi"
            class="form-control"
            required>

        </div>

        <div class="mb-3">

            <label>Deskripsi</label>

            <textarea
            name="deskripsi"
            class="form-control"
            rows="5"></textarea>

        </div>

        <div class="mb-4">

            <label>Upload Poster</label>

            <input type="file"
            name="gambar"
            class="form-control">

        </div>

        <button type="submit"
        class="btn-modern">

            Simpan Kegiatan

        </button>

    </form>

</div>

</body>
</html>