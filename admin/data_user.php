<?php

session_start();

include '../config/koneksi.php';

if($_SESSION['role'] != 'admin'){

    header("Location: ../auth/login.php");
    exit;

}

$data = mysqli_query($conn,"
SELECT * FROM users
ORDER BY id DESC
");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data User HIMPASS</title>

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

        .top-header{

            display:flex;

            justify-content:space-between;

            align-items:center;

            margin-bottom:30px;

        }

        h2{

            color:#ffb300;

            font-weight:bold;

        }

        .btn-back{

            text-decoration:none;

            background:linear-gradient(45deg,#ff9800,#ffb300);

            color:black;

            padding:12px 24px;

            border-radius:14px;

            font-weight:bold;

            transition:0.3s;

        }

        .btn-back:hover{

            transform:translateY(-3px);

            color:black;

        }

        .table{

            border-radius:20px;

            overflow:hidden;

        }

        .table th{

            background:#ff9800 !important;

            color:black;

            text-align:center;

        }

        .table td{

            vertical-align:middle;

            text-align:center;

        }

        .badge-admin{

            background:#ff9800;

            color:black;

            padding:8px 15px;

            border-radius:20px;

            font-weight:bold;

        }

        .badge-user{

            background:#0dcaf0;

            color:black;

            padding:8px 15px;

            border-radius:20px;

            font-weight:bold;

        }

        .btn-delete{

            background:#dc3545;

            border:none;

            color:white;

            padding:8px 15px;

            border-radius:10px;

            font-weight:bold;

        }

    </style>

</head>
<body>

<div class="container-box">

    <div class="top-header">

        <h2>
            Data User HIMPASS
        </h2>

        <a href="dashboard.php" class="btn-back">

            <i class="bi bi-arrow-left-circle-fill"></i>

            Kembali Dashboard

        </a>

    </div>

    <div class="table-responsive">

        <table class="table table-dark table-hover">

            <thead>

                <tr>

                    <th>No</th>
                    <th>Nama</th>
                    <th>Username</th>
                    <th>Role</th>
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
                        <?php echo $d['nama']; ?>
                    </td>

                    <td>
                        <?php echo $d['username']; ?>
                    </td>

                    <td>

                        <?php if($d['role'] == 'admin'){ ?>

                            <span class="badge-admin">
                                Admin
                            </span>

                        <?php }else{ ?>

                            <span class="badge-user">
                                User
                            </span>

                        <?php } ?>

                    </td>

                    <td>

                        <a href="hapus_user.php?id=<?php echo $d['id']; ?>"

                        class="btn btn-delete"

                        onclick="return confirm('Yakin ingin menghapus user ini?')">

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