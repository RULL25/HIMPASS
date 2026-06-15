<?php

session_start();
include '../config/koneksi.php';

if(!isset($_SESSION['role'])){
    header("Location: ../auth/login.php");
    exit;
}

$filter = "";

if(isset($_GET['jenis'])){
    $filter = $_GET['jenis'];
}

?>

<!DOCTYPE html>
<html>
<head>

    <title>Struktur HIMPASS</title>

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
        background:#1b1b1b;
        border-radius:20px;
        padding:20px;
        text-align:center;
        height:100%;
        box-shadow:0 5px 20px rgba(0,0,0,0.4);
    }

    .foto{
        width:100%;
        height:260px;
        object-fit:cover;
        border-radius:15px;
    }

    .btn-orange{
        background:linear-gradient(45deg,#ff9800,#ffb300);
        border:none;
        color:black;
        font-weight:bold;
    }

    /* KHUSUS HP */
    @media(max-width:768px){

    .container{
        margin-top:15px;
        padding-left:12px;
        padding-right:12px;
    }

    .foto{
        height:300px;
        border-radius:15px;
    }

    .card-box{
        padding:15px;
        border-radius:20px;
    }

    .card-box h3{
        font-size:18px;
        margin-top:15px !important;
    }

    .card-box h5{
        font-size:14px;
        min-height:auto;
    }

    .card-box p{
        font-size:13px;
    }

    .badge{
        font-size:12px !important;
        padding:8px 12px !important;
    }

    .btn-orange,
    .btn-light{
        font-size:12px;
        padding:8px 12px;
    }

}

    </style>

</head>
<body>

<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">

    <h2 style="color:#ffb300;margin:0;">
        STRUKTURAL ORGANISASI
    </h2>

    <a href="dashboard.php" class="btn btn-orange btn-sm">
        ← Kembali
    </a>

</div>

    <div class="filter-menu">

        <a href="?jenis=Pendiri" class="btn btn-orange me-2">
            Pendiri
        </a>

        <a href="?jenis=DPO" class="btn btn-orange me-2">
            DPO
        </a>

        <a href="?jenis=BPH" class="btn btn-orange me-2">
            BPH DAN ANGGOTA BIDANG
        </a>

        <a href="struktur_user.php" class="btn btn-light">
            Semua
        </a>

    </div>

    <div class="row g-4">

<?php

if($filter == 'BPH'){

   $query = mysqli_query($conn,"
SELECT * FROM struktur
WHERE jenis='BPH'
OR jenis='ANGGOTA BIDANG'
ORDER BY 
CASE 
    WHEN jenis='BPH' THEN 1
    WHEN jenis='ANGGOTA BIDANG' THEN 2
END,
id DESC
");

}else if($filter != ''){

    $query = mysqli_query($conn,"
    SELECT * FROM struktur
    WHERE jenis='$filter'
    ORDER BY id DESC
    ");

}else{

   $query = mysqli_query($conn,"
SELECT * FROM struktur
ORDER BY 
CASE 
    WHEN jenis='Pendiri' THEN 1
    WHEN jenis='DPO' THEN 2
    WHEN jenis='BPH' THEN 3
    WHEN jenis='ANGGOTA BIDANG' THEN 4
END,
id DESC
");

}

while($d = mysqli_fetch_array($query)){
?>

<div class="col-12 col-md-4">

    <div class="card-box">

                <img 
                src="../assets/struktur/<?php echo $d['foto']; ?>"
                class="foto">

                <h3 class="mt-3" style="color:#ffb300;">

                    <?php echo $d['nama']; ?>

                </h3>

                <h5>

                    <?php echo $d['jabatan']; ?>

                </h5>

                <?php if($d['jenis'] != 'Pendiri'){ ?>

<?php if($d['jenis'] != 'Pendiri'){ ?>

<p>

    Angkatan:
    <?php echo $d['angkatan']; ?>

</p>

<?php } ?>
<?php } ?>
                <span class="badge bg-warning text-dark p-2">

  <?php

if($d['jenis'] == 'BPH'){

    echo "BPH";

}else if($d['jenis'] == 'ANGGOTA BIDANG'){

    echo "ANGGOTA BIDANG";

}else{

    echo $d['jenis'];

}

?>

                </span>

            </div>

        </div>

<?php } ?>

    </div>

</div>

</body>
</html>