<?php
include '../config/koneksi.php';

$id = (int)$_GET['id'];

$data = mysqli_query($conn,"
SELECT * FROM berita
WHERE id='$id'
");

$b = mysqli_fetch_array($data);
?>

<!DOCTYPE html>
<html>
<head>
<title><?php echo $b['judul']; ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background:#111;color:white;">

<div class="container mt-4">

    <h2 class="text-warning">
        <?php echo $b['judul']; ?>
    </h2>

    <img
    src="../assets/img/<?php echo $b['gambar']; ?>"
    class="img-fluid rounded my-3">

    <p>
        <?php echo date('d M Y', strtotime($b['tanggal'])); ?>
    </p>

    <div style="line-height:1.8;">
        <?php echo nl2br($b['isi']); ?>
    </div>

    <a href="dashboard.php"
    class="btn btn-warning mt-4">
        Kembali
    </a>

</div>

</body>
</html>