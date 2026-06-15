<?php

session_start();

include '../config/koneksi.php';

if($_SESSION['role'] != 'admin'){

    header("Location: ../auth/login.php");
    exit;

}

$data = mysqli_query($conn,"
SELECT * FROM kegiatan
ORDER BY id DESC
");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD Kegiatan HIMPASS</title>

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

            background:rgba(0,0,0,0.7);

            backdrop-filter:blur(12px);

            border:1px solid rgba(255,255,255,0.08);

            padding:35px;

            border-radius:30px;

            box-shadow:0 15px 40px rgba(0,0,0,0.4);

        }

        h2{

            color:#ffb300;

            font-weight:bold;

            margin:0;

        }

        .top-header{

            display:flex;

            justify-content:space-between;

            align-items:center;

            margin-bottom:30px;

        }

        .btn-back{

            text-decoration:none;

            background:linear-gradient(45deg,#ff9800,#ffb300);

            color:black;

            padding:12px 24px;

            border-radius:14px;

            font-weight:bold;

            transition:0.3s;

            box-shadow:0 5px 20px rgba(255,152,0,0.3);

        }

        .btn-back:hover{

            transform:translateY(-3px);

            color:black;

            box-shadow:0 10px 25px rgba(255,152,0,0.5);

        }

        .btn-modern{

            background:linear-gradient(45deg,#ff9800,#ffb300);

            border:none;

            color:black;

            font-weight:bold;

            padding:12px 20px;

            border-radius:14px;

            transition:0.3s;

        }

        .btn-modern:hover{

            transform:translateY(-3px);

        }

        .table{

            margin-top:25px;

            overflow:hidden;

            border-radius:20px;

        }

        .table th{

            background:#ff9800 !important;

            color:black;

            text-align:center;

            vertical-align:middle;

        }

        .table td{

            vertical-align:middle;

            text-align:center;

        }

        .poster-img{

            width:120px;

            height:150px;

            object-fit:cover;

            border-radius:15px;

            border:2px solid #ff9800;

            box-shadow:0 5px 15px rgba(255,152,0,0.3);

        }

        .btn-action{

            border:none;

            padding:8px 16px;

            border-radius:10px;

            font-weight:bold;

            transition:0.3s;

        }

        .btn-edit{

            background:#ffb300;

            color:black;

        }

        .btn-delete{

            background:#dc3545;

            color:white;

        }

        .btn-action:hover{

            transform:scale(1.05);

        }

    </style>

</head>
<body>

<div class="container-box">

    <div class="top-header">

        <h2>
            CRUD KEGIATAN HIMPASS
        </h2>

        <a href="dashboard.php" class="btn-back">

            <i class="bi bi-arrow-left-circle-fill"></i>

            Kembali Dashboard

        </a>

    </div>

    <a href="tambah_kegiatan.php"
    class="btn btn-modern mb-3">

        <i class="bi bi-plus-circle-fill"></i>

        Tambah Kegiatan

    </a>

    <div class="table-responsive">

        <table class="table table-dark table-hover align-middle">

            <thead>

                <tr>

                    <th>No</th>
                    <th>Poster</th>
                    <th>Judul</th>
                    <th>Tanggal</th>
                    <th>Lokasi</th>
                    <th>Deskripsi</th>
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

                        <img
                        src="../assets/img/<?php echo $d['gambar']; ?>"
                        class="poster-img">

                    </td>

                    <td>
                        <?php echo $d['judul']; ?>
                    </td>

                    <td>
                        <?php echo $d['tanggal']; ?>
                    </td>

                    <td>
                        <?php echo $d['lokasi']; ?>
                    </td>

                    <td>
                        <?php echo $d['deskripsi']; ?>
                    </td>

                    <td>

                        <a href="edit_kegiatan.php?id=<?php echo $d['id']; ?>"

                        class="btn btn-action btn-edit">

                            <i class="bi bi-pencil-fill"></i>

                            Edit

                        </a>

                        <a href="hapus_kegiatan.php?id=<?php echo $d['id']; ?>"

                        class="btn btn-action btn-delete"

                        onclick="return confirm('Yakin ingin menghapus kegiatan ini?')">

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