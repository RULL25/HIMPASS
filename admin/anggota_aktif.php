<?php
session_start();
include '../config/koneksi.php';

$data = mysqli_query($conn,
"SELECT * FROM anggota_aktif WHERE status='aktif' ORDER BY id DESC"
);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Anggota Aktif</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:
    radial-gradient(circle at top left,#ff980030,#000000),
    radial-gradient(circle at bottom right,#ffb30020,#111111);
    color:white;
    font-family:Arial;
}

.card-modern{
    background:rgba(255,255,255,0.05);
    border:1px solid rgba(255,255,255,0.1);
    backdrop-filter:blur(12px);
    border-radius:25px;
    padding:20px;
    box-shadow:0 10px 30px rgba(0,0,0,0.3);
    transition:0.3s;
}

.card-modern:hover{
    transform:translateY(-8px);
}

.section-title{
    color:#ffb300;
    font-weight:bold;
    margin-bottom:20px;
}

.btn-modern{
    background:linear-gradient(45deg,#ff9800,#ffb300);
    border:none;
    color:black;
    font-weight:bold;
    border-radius:12px;
    padding:10px 20px;
    text-decoration:none;
}
</style>
</head>

<body>

<div class="container py-4">

<h3 class="section-title">Anggota Aktif</h3>

<a href="tambah_anggota.php" class="btn btn-modern mb-4">
    + Tambah Anggota
</a>

<div class="row g-4">

<?php while($a = mysqli_fetch_array($data)) { 
$foto = "../assets/anggota/".$a['foto'];
?>

<div class="col-6 col-md-3">

    <div class="card-modern text-center">

        <div style="position:relative;overflow:hidden;border-radius:15px;">

            <img src="<?php echo $foto; ?>"
            style="width:100%;height:180px;object-fit:cover;">

            <div style="
                position:absolute;
                bottom:0;
                left:0;
                right:0;
                background:linear-gradient(to top,rgba(0,0,0,0.8),transparent);
                padding:10px;
                font-size:12px;
                color:white;
                text-align:left;
            ">
                Angkatan <?php echo $a['angkatan']; ?>
            </div>

        </div>

        <h5 style="color:#ffb300;margin-top:12px;font-weight:bold;">
            <?php echo $a['nama']; ?>
        </h5>

        <span style="
            background:linear-gradient(45deg,#ff9800,#ffb300);
            color:black;
            padding:6px 14px;
            border-radius:12px;
            font-size:12px;
            font-weight:bold;
            display:inline-block;
        ">
            Anggota Aktif
        </span>

        <div class="mt-2">
            <a href="edit_anggota.php?id=<?php echo $a['id']; ?>" class="btn btn-primary btn-sm">Edit</a>
            <a href="hapus_anggota.php?id=<?php echo $a['id']; ?>" class="btn btn-danger btn-sm"
            onclick="return confirm('Hapus data?')">Hapus</a>
        </div>

    </div>

</div>

<?php } ?>

</div>

</div>

</body>
</html>