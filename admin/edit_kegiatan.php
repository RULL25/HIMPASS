<?php

session_start();

include '../config/koneksi.php';

if($_SESSION['role'] != 'admin'){

    header("Location: ../auth/login.php");
    exit;

}

$id = $_GET['id'];

$data = mysqli_query($conn,"
SELECT * FROM kegiatan
WHERE id='$id'
");

$d = mysqli_fetch_array($data);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kegiatan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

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

            display:flex;

            justify-content:center;

            align-items:center;

            padding:40px;

            color:white;

        }

        .form-box{

            width:700px;

            background:rgba(0,0,0,0.75);

            backdrop-filter:blur(12px);

            border:1px solid rgba(255,255,255,0.08);

            padding:40px;

            border-radius:30px;

            box-shadow:0 15px 40px rgba(0,0,0,0.4);

        }

        h2{

            text-align:center;

            color:#ffb300;

            margin-bottom:30px;

            font-weight:bold;

        }

        .form-control{

            background:#111;

            border:none;

            color:white;

            padding:14px;

            border-radius:14px;

        }

        .form-control:focus{

            background:#111;

            color:white;

            box-shadow:none;

            border:1px solid #ff9800;

        }

        label{

            margin-bottom:8px;

            color:#ffb300;

        }

        .poster-preview{

            width:220px;

            height:280px;

            object-fit:cover;

            border-radius:20px;

            display:block;

            margin:auto;

            margin-bottom:20px;

            border:3px solid #ff9800;

            box-shadow:0 10px 25px rgba(255,152,0,0.3);

        }

        .btn-modern{

            width:100%;

            padding:14px;

            border:none;

            border-radius:14px;

            background:linear-gradient(45deg,#ff9800,#ffb300);

            color:black;

            font-weight:bold;

            transition:0.3s;

        }

        .btn-modern:hover{

            transform:translateY(-3px);

        }

    </style>

</head>
<body>

<div class="form-box">

    <h2>Edit Kegiatan HIMPAS</h2>

    <form action="proses_edit_kegiatan.php"
    method="POST"
    enctype="multipart/form-data">

        <input type="hidden"
        name="id"
        value="<?php echo $d['id']; ?>">

        <input type="hidden"
        name="gambar_lama"
        value="<?php echo $d['gambar']; ?>">

        <img
        src="../assets/img/<?php echo $d['gambar']; ?>"
        class="poster-preview">

        <div class="mb-3">

            <label>Judul Kegiatan</label>

            <input type="text"
            name="judul"
            class="form-control"
            value="<?php echo $d['judul']; ?>"
            required>

        </div>

        <div class="mb-3">

            <label>Tanggal</label>

            <input type="date"
            name="tanggal"
            class="form-control"
            value="<?php echo $d['tanggal']; ?>"
            required>

        </div>

        <div class="mb-3">

            <label>Lokasi</label>

            <input type="text"
            name="lokasi"
            class="form-control"
            value="<?php echo $d['lokasi']; ?>"
            required>

        </div>

        <div class="mb-3">

            <label>Deskripsi</label>

            <textarea
            name="deskripsi"
            class="form-control"
            rows="5"><?php echo $d['deskripsi']; ?></textarea>

        </div>

        <div class="mb-4">

            <label>Ganti Poster</label>

            <input type="file"
            name="gambar"
            class="form-control">

        </div>

        <button type="submit"
        class="btn-modern">

            Update Kegiatan

        </button>

    </form>

</div>

</body>
</html>