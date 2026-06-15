<?php

session_start();

include '../config/koneksi.php';
mysqli_query($conn,"
UPDATE pendaftaran_anggota
SET status_baca='sudah'
WHERE status_baca='belum'
");

if(!isset($_SESSION['role'])){

    header("Location: ../auth/login.php");
    exit;

}

if($_SESSION['role'] != 'admin'){

    header("Location: ../auth/login.php");
    exit;

}

/*
|--------------------------------------------------------------------------
| TOTAL DATA DASHBOARD
|--------------------------------------------------------------------------
*/

$total_kegiatan = mysqli_num_rows(
mysqli_query($conn,"
SELECT * FROM kegiatan
")
);

$total_berita = mysqli_num_rows(
mysqli_query($conn,"
SELECT * FROM berita
")
);

$total_user = mysqli_num_rows(
mysqli_query($conn,"
SELECT * FROM users
WHERE role='user'
")
);

$total_admin = mysqli_num_rows(
mysqli_query($conn,"
SELECT * FROM users
WHERE role='admin'
")
);
$notif_pendaftaran = mysqli_fetch_assoc(
mysqli_query($conn,"
SELECT COUNT(*) as total
FROM pendaftaran_anggota
WHERE status_baca='belum'
")
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin HIMPASS</title>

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
            overflow-x:hidden;
        }

.sidebar{

    width:260px;
    height:100vh;

    background:rgba(0,0,0,0.7);

    backdrop-filter:blur(15px);

    border-right:1px solid rgba(255,255,255,0.1);

    position:fixed;

    padding:30px 20px;

    overflow-y:auto;

}

        .sidebar img{
            width:90px;
            display:block;
            margin:auto;
            margin-bottom:15px;
        }

        .sidebar h3{
            text-align:center;
            color:#ffb300;
            margin-bottom:40px;
            font-weight:bold;
        }

        .menu a{

            display:flex;
            align-items:center;
            gap:12px;

            text-decoration:none;
            color:white;

            padding:15px;

            border-radius:15px;

            margin-bottom:15px;

            transition:0.3s;

            background:rgba(255,255,255,0.05);

        }

        .menu a:hover{

            background:linear-gradient(45deg,#ff9800,#ffb300);

            color:black;

            transform:translateX(5px);

        }

        .main-content{
            margin-left:260px;
            padding:30px;
        }

        .topbar{

            background:rgba(255,255,255,0.05);

            border:1px solid rgba(255,255,255,0.1);

            backdrop-filter:blur(10px);

            padding:20px 30px;

            border-radius:20px;

            display:flex;

            justify-content:space-between;

            align-items:center;

            margin-bottom:30px;

        }

        .profile{
            display:flex;
            align-items:center;
            gap:15px;
        }

        .profile img{
            width:50px;
            height:50px;
            border-radius:50%;
            object-fit:cover;
            border:2px solid #ff9800;
        }

        .dashboard-title h2{
            color:#ffb300;
            font-weight:bold;
        }

        .card-modern{

            background:rgba(255,255,255,0.05);

            border:1px solid rgba(255,255,255,0.1);

            backdrop-filter:blur(12px);

            border-radius:25px;

            padding:25px;

            transition:0.3s;

            height:100%;

            box-shadow:0 10px 30px rgba(0,0,0,0.3);

        }

        .card-modern:hover{
            transform:translateY(-8px);
        }

        .card-modern i{
            font-size:40px;
            color:#ff9800;
        }

        .card-modern h1{
            font-size:45px;
            margin-top:10px;
            color:#ffb300;
        }

        .section-title{
            margin:40px 0 20px;
            color:#ffb300;
            font-weight:bold;
        }

        .table-modern{

            background:rgba(255,255,255,0.05);

            border-radius:20px;

            overflow:hidden;

            border:1px solid rgba(255,255,255,0.1);

        }

        .table-modern th{
            background:#ff9800;
            color:black;
        }

        .calendar-box{

            background:rgba(255,255,255,0.05);

            border-radius:25px;

            padding:25px;

            border:1px solid rgba(255,255,255,0.1);

        }

        .btn-modern{
            background:linear-gradient(45deg,#ff9800,#ffb300);
            border:none;
            color:black;
            font-weight:bold;
            border-radius:12px;
            padding:10px 20px;
        }

    </style>

</head>
<body>

<div class="sidebar">

<?php

$id_admin = $_SESSION['id'];

$query_admin = mysqli_query($conn,"
SELECT * FROM users
WHERE id='$id_admin'
");

$data_admin = mysqli_fetch_array($query_admin);

if($data_admin['foto'] == ''){

    $foto_admin = "../assets/img/logo.png";

}else{

    $foto_admin = "../assets/profile/".$data_admin['foto'];

}

?>
<img src="../assets/img/logo.png">

    <h3>HIMPASS</h3>

    <div class="menu">

       <a href="dashboard.php">
    <i class="bi bi-grid-fill"></i>
    Dashboard
</a>

        <a href="data_user.php">
    <i class="bi bi-people-fill"></i>
    Data User
</a>
<a href="anggota.php">
    <i class="bi bi-person-vcard-fill"></i>
    Database Anggota
</a>
<a href="anggota_aktif.php">
    <i class="bi bi-people-fill"></i>
    Anggota Aktif
</a>
<a href="struktur.php">
    <i class="bi bi-diagram-3-fill"></i>
    Struktur Pengurus
</a>
        <a href="kegiatan.php">
    <i class="bi bi-calendar-event-fill"></i>
    CRUD Kegiatan
</a>
        </a>

       <a href="berita.php">
    <i class="bi bi-newspaper"></i>
    CRUD Berita
</a>

       <a href="galeri.php">
    <i class="bi bi-image-fill"></i>
    Upload Galeri
</a>
<a href="pengumuman.php" class="menu-card">

    <i class="bi bi-megaphone-fill"></i>

    <h5>Pengumuman</h5>

</a>
<a href="sosial_media.php">
    <i class="bi bi-share-fill"></i>
    Sosial Media
</a>
<a href="pendaftaran.php">
    <i class="bi bi-person-plus-fill"></i>
    Pendaftaran Anggota

    <?php if($notif_pendaftaran['total'] > 0){ ?>
        <span class="badge bg-danger ms-auto">
            <?php echo $notif_pendaftaran['total']; ?>
        </span>
    <?php } ?>

</a>
<a href="identitas_himpass.php">
    <i class="bi bi-book-half"></i>
    Identitas HIMPASS
</a>
        <a href="../auth/logout.php">
            <i class="bi bi-box-arrow-right"></i>
            Logout
        </a>

    </div>

</div>

<div class="main-content">

    <div class="topbar">

        <div class="dashboard-title">

            <h2>Dashboard Admin</h2>

            <p>Selamat datang di Sistem HIMPASS</p>

        </div>

        <div class="profile">

            <div>

                <h5>
                    <?php echo $_SESSION['nama']; ?>
                </h5>

                <small>Administrator</small>
                <br>

<a href="ganti_foto.php"
style="
color:#ffb300;
text-decoration:none;
font-size:14px;
">

Ganti Foto Profil

</a>

            </div>

<img 
src="<?php echo $foto_admin; ?>?v=<?php echo time(); ?>"
style="
width:50px;
height:50px;
border-radius:50%;
object-fit:cover;
border:2px solid #ff9800;
">

        </div>

    </div>

    <div class="row g-4">

        <div class="col-md-3">

            <div class="card-modern">

                <i class="bi bi-people-fill"></i>

                <h1>

<?php

echo mysqli_num_rows(
mysqli_query($conn,"
SELECT * FROM users
WHERE role='user'
")
);

?>

</h1>

                <p>Total User</p>

            </div>

        </div>

        <div class="col-md-3">

            <div class="card-modern">

                <i class="bi bi-calendar-event-fill"></i>

             <h1>
    <?php echo $total_kegiatan; ?>
</h1>
                <p>Total Kegiatan</p>

            </div>

        </div>

        <div class="col-md-3">

            <div class="card-modern">

                <i class="bi bi-newspaper"></i>

               <h1>
    <?php echo $total_berita; ?>
</h1>

                <p>Total Berita</p>

            </div>

        </div>

        <div class="col-md-3">

            <div class="card-modern">

                <i class="bi bi-person-badge-fill"></i>

                <h1>

<?php

echo mysqli_num_rows(
mysqli_query($conn,"
SELECT * FROM users
WHERE role='admin'
")
);

?>

</h1>

                <p>Total Admin</p>

            </div>

        </div>

    </div>

    <h3 class="section-title">
        Data Kegiatan HIMPASS
    </h3>

    <div class="table-responsive table-modern">

        <table class="table table-dark table-hover align-middle mb-0">

            <thead>

                <tr>

                    <th>No</th>
                    <th>Judul</th>
                    <th>Tanggal</th>
                    <th>Lokasi</th>
                    <th>Status</th>

                </tr>

            </thead>

          <tbody>

<?php

$no = 1;

$data_kegiatan = mysqli_query($conn,"
SELECT * FROM kegiatan
ORDER BY id DESC
");

while($d = mysqli_fetch_array($data_kegiatan)){

?>

<tr>

    <td>
        <?php echo $no++; ?>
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

        <span class="badge bg-success">

            Aktif

        </span>

    </td>

</tr>

<?php } ?>

</tbody>
        </table>

    </div>

    <div class="row mt-4 g-4">

        <div class="col-md-7">

            <div class="calendar-box">

                <h4 class="mb-4">
                    <i class="bi bi-calendar3"></i>
                    Kalender Kegiatan
                </h4>

                <ul class="list-group">

<?php

$kalender = mysqli_query($conn,"
SELECT * FROM kegiatan
ORDER BY tanggal ASC
LIMIT 5
");

while($k = mysqli_fetch_array($kalender)){

?>

<li class="list-group-item bg-dark text-light border-secondary d-flex justify-content-between align-items-center">

    <div>

        <i class="bi bi-calendar-event-fill text-warning"></i>

        <?php echo $k['judul']; ?>

    </div>

    <span class="badge bg-warning text-dark">

        <?php echo date('d M Y', strtotime($k['tanggal'])); ?>

    </span>

</li>

<?php } ?>

</ul>

            </div>

        </div>

       <div class="col-md-5">

    <div class="calendar-box">

        <h4 class="mb-4">
            <i class="bi bi-megaphone-fill"></i>
            Pengumuman
        </h4>

<?php

$pengumuman = mysqli_query($conn,"
SELECT * FROM pengumuman
ORDER BY id DESC
LIMIT 3
");

while($p = mysqli_fetch_array($pengumuman)){

?>

        <div class="mb-3 p-3 rounded"
        style="background:rgba(255,255,255,0.05);">

            <h5 style="color:#ffb300;">

                <?php echo $p['judul']; ?>

            </h5>

            <small class="text-warning">

                <i class="bi bi-calendar-fill"></i>

                <?php echo date('d M Y', strtotime($p['tanggal'])); ?>

            </small>

            <p class="mt-2" style="text-align:justify;">

                <?php echo $p['isi']; ?>

            </p>

        </div>

<?php } ?>

        <a href="pengumuman.php"
        class="btn btn-modern">

            Lihat Selengkapnya

        </a>

    </div>

</div>

    </div>

<h3 class="section-title">
    Struktur Organisasi HIMPASS
</h3>

<div class="mb-4">

    <a href="?jenis=BPH"
    class="btn btn-warning me-2">

        BPH / Pengurus

    </a>

    <a href="?jenis=DPO"
    class="btn btn-info me-2">

        DPO

    </a>

    <a href="?jenis=Pendiri"
    class="btn btn-success me-2">

        Pendiri

    </a>

    <a href="dashboard.php"
    class="btn btn-light">

        Semua

    </a>

</div>

<div class="row g-4 mt-2">

<?php

/*
|--------------------------------------------------------------------------
| FILTER STRUKTUR
|--------------------------------------------------------------------------
*/

$filter = "";

if(isset($_GET['jenis'])){

    $filter = $_GET['jenis'];

}

/*
|--------------------------------------------------------------------------
| QUERY STRUKTUR
|--------------------------------------------------------------------------
*/

if($filter == 'BPH'){

    $struktur = mysqli_query($conn,"
    SELECT * FROM struktur
    WHERE jenis='BPH'
    OR jenis='ANGGOTA BIDANG'
    ORDER BY id DESC
    ");

}else{

    $struktur = mysqli_query($conn,"
    SELECT * FROM struktur
    WHERE jenis='$filter'
    ORDER BY id DESC
    ");

}

while($s = mysqli_fetch_array($struktur)){

?>

<div class="col-md-4">

    <div class="card-modern text-center">

        <img 
        src="../assets/struktur/<?php echo $s['foto']; ?>"
        style="
            width:100%;
            height:260px;
            object-fit:cover;
            border-radius:20px;
            margin-bottom:20px;
            border:3px solid #ff9800;
        ">

        <h3 style="
            color:#ffb300;
            font-weight:bold;
            margin-bottom:10px;
        ">

            <?php echo $s['nama']; ?>

        </h3>

        <h5 style="
            color:white;
            margin-bottom:15px;
        ">

            <?php echo $s['jabatan']; ?>

        </h5>
<?php if($s['jenis'] != 'Pendiri'){ ?>

<p style="color:#ccc;">

    Angkatan:
    <?php echo $s['angkatan']; ?>

</p>

<?php }else{ ?>

<p style="color:#ffb300; font-weight:bold;">

    Pendiri HIMPASS

</p>

<?php } ?>

        <span style="
            background:linear-gradient(45deg,#ff9800,#ffb300);
            color:black;
            padding:8px 18px;
            border-radius:12px;
            font-size:14px;
            font-weight:bold;
            display:inline-block;
        ">

           <?php

if($s['jenis'] == 'BPH'){

    echo "BPH";

}else if($s['jenis'] == 'ANGGOTA BIDANG'){

    echo "ANGGOTA BIDANG";

}else{

    echo $s['jenis'];

}

?>

        </span>

    </div>

</div>

<?php } ?>

</div>

</body>
</html>