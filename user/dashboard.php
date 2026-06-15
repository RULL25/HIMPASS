<?php

session_start();

include '../config/koneksi.php';

if(!isset($_SESSION['role'])){

    header("Location: ../auth/login.php");
    exit;

}

if($_SESSION['role'] != 'user'){

    header("Location: ../auth/login.php");
    exit;

}
$id_user = $_SESSION['id'];

$id_user = (int)$_SESSION['id'];

$query_user = mysqli_query(
    $conn,
    "SELECT * FROM users WHERE id='$id_user'"
);

$data_user = mysqli_fetch_array($query_user);

if($data_user['foto'] == ''){

    $foto_user = "../assets/img/logo.png";

}else{

    $foto_user = "../assets/profile/".$data_user['foto'];

}
/*
|--------------------------------------------------------------------------
| TOTAL DATA
|--------------------------------------------------------------------------
*/

$total_kegiatan = mysqli_num_rows(
mysqli_query($conn,"SELECT * FROM kegiatan")
);

$total_berita = mysqli_num_rows(
mysqli_query($conn,"SELECT * FROM berita")
);

?>
<?php
$url = "https://xxxx.ngrok-free.app/user/form_pendaftaran.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard User HIMPAS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.css">
    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        .galeriSwiper{
    padding-bottom:40px;
}

.galeriSwiper .swiper-pagination{
    position:relative;
    margin-top:15px;
}
.galeriSwiper .swiper-pagination-bullet{
    width:12px;
    height:12px;
    background:#ffb300 !important;
    opacity:0.5;
}

.galeriSwiper .swiper-pagination-bullet-active{
    opacity:1;
}
        .judul-section{
    color:#ffb300;
    font-weight:bold;
    margin-bottom:15px;
    font-size:20px;
}

        .dot-berita{
    width:10px;
    height:10px;
    border-radius:50%;
    background:#666;
    display:inline-block;
    margin:0 5px;
    cursor:pointer;
    transition:0.3s;
}

.dot-berita.active{
    background:#ff9800;
    transform:scale(1.3);
}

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

    position:fixed;
    top:0;
    left:-260px;

    background:rgba(0,0,0,0.75);

    backdrop-filter:blur(15px);

    border-right:1px solid rgba(255,255,255,0.1);

    padding:30px 20px;

    overflow-y:auto;
    overflow-x:hidden;

    scrollbar-width:thin;
    scrollbar-color:#ff9800 #111;

    transition:0.4s ease;

    z-index:999;
}

.sidebar.active{
    left:0;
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
        }

        .menu a{

            display:flex;
            align-items:center;
            gap:12px;

            padding:15px;

            border-radius:15px;

            text-decoration:none;

            color:white;

            margin-bottom:15px;

            background:rgba(255,255,255,0.05);

            transition:0.3s;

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

        .berita-wrapper{
    width:100%;
    overflow:hidden;
}

.berita-slider{
    display:flex;
    overflow-x:auto;
    scroll-snap-type:x mandatory;
    scroll-behavior:smooth;
    -webkit-overflow-scrolling:touch;
    gap:0;
}

/* sembunyikan scrollbar */
.berita-slider::-webkit-scrollbar{
    display:none;
}

.berita-item{
    flex:0 0 100%; /* FULL LEBAR HP */
    scroll-snap-align:start;
}

.berita-card{
    background:#1a1a1a;
    border-radius:20px;
    overflow:hidden;
    margin:10px;
    box-shadow:0 5px 20px rgba(0,0,0,0.4);
}

.berita-card img{
    width:100%;
    height:220px;
    object-fit:cover;
}

.berita-content{
    padding:15px;
}

.judul-berita{
    color:#ffb300;
    font-size:18px;
    font-weight:bold;
    word-wrap:break-word;
    overflow-wrap:break-word;
}

.tanggal{
    font-size:12px;
    color:#aaa;
    margin-bottom:10px;
}

.isi{
    font-size:13px;
    color:#ddd;
    text-align:justify;
    line-height:1.6;
}

/* DESKTOP */
@media(min-width:768px){
    .berita-item{
        flex:0 0 50%;
    }

    .berita-card img{
        height:260px;
    }
}

        .topbar{

            background:rgba(255,255,255,0.05);

            backdrop-filter:blur(10px);

            border:1px solid rgba(255,255,255,0.1);

            border-radius:20px;

            padding:30px 40px;

            display:flex;

            justify-content:space-between;

            align-items:center;

            margin-bottom:30px;

        }

        .profile{

    display:flex;
    align-items:center;
    gap:25px;

}

.profile img{

    width:90px;
    height:90px;

    border-radius:50%;

    object-fit:cover;

    border:5px solid #ff9800;

    box-shadow:0 8px 25px rgba(255,152,0,0.6);

    transition:0.3s;

}

.profile img:hover{

    transform:scale(1.05);

}

        .card-modern{

            background:rgba(255,255,255,0.05);

            border:1px solid rgba(255,255,255,0.1);

            backdrop-filter:blur(10px);

            border-radius:25px;

            padding:25px;

            height:100%;

            transition:0.3s;

            box-shadow:0 10px 30px rgba(0,0,0,0.3);

        }

        .card-modern:hover{
            transform:translateY(-8px);
        }

        .card-modern i{
            font-size:40px;
            color:#ff9800;
        }

        .section-title{
            color:#ffb300;
            margin:35px 0 20px;
            font-weight:bold;
        }

        .btn-modern{

            background:linear-gradient(45deg,#ff9800,#ffb300);

            border:none;

            color:black;

            font-weight:bold;

            border-radius:12px;

            padding:10px 20px;

        }

        .activity-card{

            background:#111;

            border-radius:20px;

            overflow:hidden;

            transition:0.3s;

            height:100%;

            border:1px solid rgba(255,255,255,0.05);

        }

        .activity-card:hover{
            transform:translateY(-5px);
        }

        .activity-card img{

            width:100%;
            height:250px;

            object-fit:cover;

        }

        .activity-content{
            padding:20px;
        }

        .activity-content h4{
            color:#ffb300;
        }

        .berita-card{

            background:#111;

            border-radius:20px;

            overflow:hidden;

            transition:0.3s;

            height:100%;

            border:1px solid rgba(255,255,255,0.05);

        }
        .berita-slider{

    display:flex;
    overflow-x:auto;

    gap:15px;

    scroll-snap-type:x mandatory;

    padding-bottom:10px;

    scrollbar-width:none;

}
.berita-slider{
    display:flex;
    overflow-x:auto;
    gap:15px;
    scroll-snap-type:x mandatory;
    scroll-behavior:smooth;
    scrollbar-width:none;
}

.berita-slider::-webkit-scrollbar{
    display:none;
}

.berita-item{
    flex:0 0 90%;
    scroll-snap-align:start;
}

@media(min-width:768px){
    .berita-item{
        flex:0 0 45%;
    }
}
.berita-slider::-webkit-scrollbar{
    display:none;
}

.berita-item{

    flex:0 0 90%;

    scroll-snap-align:start;

}

@media(min-width:768px){

    .berita-item{
        flex:0 0 45%;
    }

}

.berita-card{

    background:#111;
    border-radius:25px;
    overflow:hidden;

}

.berita-card img{

    width:100%;
    height:220px;
    object-fit:cover;

}

        .berita-card:hover{
            transform:translateY(-5px);
        }

        .berita-card img{

            width:100%;
            height:250px;

            object-fit:cover;

        }

        .berita-content{
            padding:20px;
        }

        .berita-content h4{
            color:#ffb300;
        }

        .toast-custom{

            position:fixed;

            top:20px;

            right:20px;

            background:linear-gradient(45deg,#ff9800,#ffb300);

            color:black;

            padding:15px 25px;

            border-radius:15px;

            font-weight:bold;

            z-index:999;

            box-shadow:0 10px 30px rgba(0,0,0,0.4);

        }
.galeri-card{

    background:#111;
    border-radius:20px;
    overflow:hidden;
    border:1px solid rgba(255,255,255,0.05);
    transition:0.3s;
    height:100%;

}

.galeri-card:hover{
    transform:translateY(-5px);
}

.galeri-card img{

    width:100%;
    height:250px;
    object-fit:cover;
    display:block;

}

.galeri-content{
    padding:20px;
}

.galeri-content h4{
    color:#ffb300;
}
.footer-himpass{

    margin-top:80px;

    background:rgba(255,255,255,0.03);

    border-top:2px solid #ff9800;

    padding:40px 30px 20px;

    border-radius:30px 30px 0 0;

    backdrop-filter:blur(10px);

}

.footer-box{

    background:rgba(255,255,255,0.03);

    border:1px solid rgba(255,255,255,0.08);

    border-radius:25px;

    padding:30px;

    height:100%;

}

.footer-logo{

    color:#ffb300;

    font-size:38px;

    font-weight:bold;

    margin-bottom:15px;

}

.footer-text{

    color:#ddd;

    line-height:1.8;

    font-size:15px;

}

.footer-title{

    color:#ffb300;

    font-size:30px;

    font-weight:bold;

    margin-bottom:20px;

}

.footer-social{

    display:flex;

    gap:15px;

    margin-top:25px;

}

.footer-social a{

    width:50px;
    height:50px;

    border-radius:15px;

    display:flex;

    align-items:center;

    justify-content:center;

    font-size:24px;

    color:white;

    transition:0.3s;

    text-decoration:none;

}

/* WARNA ICON */

.instagram{
    background:linear-gradient(45deg,#feda75,#d62976,#962fbf);
}

.facebook{
    background:#1877F2;
}

.youtube{
    background:#ff0000;
}

.tiktok{
    background:#000;
    border:2px solid #25F4EE;
    color:#25F4EE !important;
}

.footer-social a:hover{

    transform:translateY(-5px) scale(1.1);

}

.footer-bottom{

    margin-top:30px;

    text-align:center;

    border-top:1px solid rgba(255,255,255,0.08);

    padding-top:20px;

    color:#ccc;

}    
/* HAMBURGER MENU */
.menu-toggle{
    position:fixed;
    top:15px;
    right:15px;   /* pindah ke kanan */
    left:auto;    /* nonaktifkan posisi kiri */
    z-index:9999;
    width:50px;
    height:50px;
    border:none;
    border-radius:12px;
    background:#ff9800;
    color:white;
    font-size:28px;
    cursor:pointer;
}

/* RESPONSIVE */
@media(max-width:768px){
    #myChart{
    max-height:250px;
}

    .qr-code{
    width:150px !important;
    height:150px !important;
}

    .sidebar{
        left:-260px;
    }

    .sidebar.active{
        left:0;
    }

    .main-content{
        margin-left:0;
        padding-top:80px;
    }

    .menu-toggle{
        display:block;
    }
}

@media(min-width:769px){

    .sidebar{
        left:-260px;
    }

    .sidebar.active{
        left:0;
    }

    .main-content{
        margin-left:0;
    }

    .menu-toggle{
        display:block;
    }
}
/* OVERLAY SIDEBAR */

.overlay{
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background:rgba(0,0,0,0.5);
    z-index:998;
    display:none;
}

.overlay.active{
    display:block;
}
/* ===========================
   RESPONSIVE HP
=========================== */
@media (max-width:768px){

    .main-content{
        padding:80px 10px 20px;
    }

    .row{
        --bs-gutter-x:10px;
        --bs-gutter-y:10px;
    }

    /* TOPBAR */
    .topbar{
        padding:12px;
        border-radius:15px;
        gap:10px;
    }

    .topbar h2{
        font-size:18px !important;
        margin-bottom:5px;
    }

    .topbar p{
        font-size:11px !important;
        line-height:1.4;
        margin:0;
    }

    .profile{
        gap:8px;
    }

    .profile img{
        width:50px !important;
        height:50px !important;
        border-width:2px !important;
    }

    .profile h3{
        font-size:12px !important;
        max-width:80px;
        white-space:nowrap;
        overflow:hidden;
        text-overflow:ellipsis;
        margin:0 !important;
    }

    .profile small{
        font-size:8px !important;
        letter-spacing:0;
    }

    /* CARD UMUM */
    .card-modern{
        padding:12px;
        border-radius:15px;
    }

    .card-modern i{
        font-size:28px;
    }

    .card-modern h2{
        font-size:24px;
    }

    .card-modern h3{
        font-size:16px;
    }

    .card-modern h4{
        font-size:15px;
    }

    .card-modern p{
        font-size:12px;
    }

   /* QR */
.qr-code{
    width:120px !important;
    height:120px !important;
}

/* TOMBOL DAFTAR */
.btn-modern{
    width:auto !important;
    display:inline-flex;
    align-items:center;
    justify-content:center;
    gap:8px;
    font-size:13px;
    padding:8px 16px;
    border-radius:10px;
}

.btn-modern h2{
    font-size:14px !important;
    margin:0;
    display:inline;
}

.btn-modern i{
    font-size:16px !important;
}

    /* BERITA */
    .berita-card img{
        height:150px;
    }

    .berita-content{
        padding:12px;
    }

    .berita-content h4{
        font-size:15px;
    }

    .berita-content p{
        font-size:12px;
    }

    /* GALERI */
    .galeri-card img{
        height:120px;
    }

    .container-fluid .row .col-6 img{
        height:100px !important;
        border-radius:10px !important;
    }

    /* STRUKTUR */
    .card-modern.text-center{
        padding:10px;
    }

    .card-modern.text-center img{
        height:140px !important;
        border-radius:12px !important;
    }

    .card-modern.text-center h3{
        font-size:14px !important;
    }

    .card-modern.text-center h5{
        font-size:11px !important;
    }

    .card-modern.text-center span{
        font-size:10px !important;
        padding:5px 10px !important;
    }

    /* CHART */
    #myChart{
        max-height:220px;
    }

    /* FOOTER */
    .footer-himpass{
        padding:20px 10px;
        margin-top:30px;
    }

    .footer-box{
        padding:15px;
        text-align:center;
    }

    .footer-logo{
        font-size:24px;
    }

    .footer-title{
        font-size:20px;
    }

    .footer-text{
        font-size:12px;
    }

    .footer-social{
        justify-content:center;
    }

    .footer-social a{
        width:40px;
        height:40px;
        font-size:18px;
    }

    .section-title{
        font-size:18px;
        margin:20px 0 10px;
    }

    .card-modern{
        padding:18px;
    }

    .card-modern h2{
        font-size:28px;
    }

    .card-modern h3{
        font-size:22px;
    }

    .berita-card img,
    .galeri-card img{
        height:180px;
    }

    .footer-box{
        text-align:center;
    }

    .footer-social{
        justify-content:center;
    }

    /* FOTO STRUKTUR ORGANISASI */
    .card-modern.text-center img{
        height:220px !important;
    }
    
}
/* ==========================
   PENDAFTARAN RESPONSIVE HP
========================== */
@media (max-width:768px){

    .pendaftaran-row{
        display:flex;
        flex-direction:row;
        align-items:center;
    }

    .pendaftaran-row .col-lg-8{
        width:60%;
    }

    .pendaftaran-row .col-lg-4{
        width:40%;
        text-align:center;
    }

    .pendaftaran-row h3{
        font-size:18px !important;
    }

    .pendaftaran-row p{
        font-size:12px !important;
        line-height:1.5;
    }

    .pendaftaran-row .btn-modern{
        width:100%;
        padding:10px;
        margin-top:10px !important;
    }

    .pendaftaran-row .btn-modern h2{
        font-size:16px !important;
    }

    .qr-code{
        width:110px !important;
        height:110px !important;
    }

    .pendaftaran-row .text-warning{
        font-size:11px;
        margin-top:8px !important;
    }

}
/* FOOTER HP KIRI KANAN */
@media (max-width:768px){

    .footer-himpass .row{
        display:flex;
        flex-wrap:nowrap !important;
        align-items:stretch;
        gap:8px;
    }

    .footer-himpass .col-md-6{
        width:50% !important;
        flex:0 0 50% !important;
        max-width:50% !important;
    }

    .footer-box{
        height:100%;
        padding:12px;
    }

    .footer-logo{
        font-size:18px;
    }

    .footer-title{
        font-size:18px;
    }

    .footer-text{
        font-size:10px;
        line-height:1.5;
    }

    .footer-social{
        justify-content:center;
        gap:6px;
    }

    .footer-social a{
        width:30px;
        height:30px;
        font-size:13px;
    }

}
</style>

</head>

<body>

<button class="menu-toggle" onclick="toggleSidebar()">
    <i class="bi bi-list"></i>
</button>

<div class="overlay" onclick="toggleSidebar()"></div>

<?php if(isset($_SESSION['login_success'])){ ?>

<div class="toast-custom">
    Login Berhasil 🎉
</div>

<?php 
unset($_SESSION['login_success']);
} 
?>

<div class="sidebar">

  <img 
src="../assets/img/logo.png"
style="
width:90px;
height:90px;
object-fit:contain;
display:block;
margin:auto;
margin-bottom:15px;
">

    <h3>HIMPASS DANAKAN</h3>

    <div class="menu">

       <a href="dashboard.php">
    <i class="bi bi-grid-fill"></i>
    Dashboard
</a>
  <a href="profil.php">
    <i class="bi bi-person-fill"></i>
    Profil
</a>
<a href="struktur_user.php">
    <i class="bi bi-diagram-3-fill"></i>
    Struktural Organisasi
</a>
  <a href="anggota_aktif.php">
        <i class="bi bi-people-fill"></i>
        Anggota Aktif
    </a>

<a href="galeri_user.php">

    <i class="bi bi-images"></i>

    Galeri HIMPASS

</a>

       <a href="kegiatan.php">
    <i class="bi bi-calendar-event-fill"></i>
    Kegiatan
</a>

        <a href="berita.php">
    <i class="bi bi-newspaper"></i>
    Berita
</a>
<a href="form_pendaftaran.php">
    <i class="bi bi-person-plus-fill"></i>
    Pendaftaran Anggota
</a>

<a href="identitas_himpass.php">
    <i class="bi bi-award-fill"></i>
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

        <div>

            <h2 style="color:#ffb300;">
                Dashboard User
            </h2>

           <p>
Selamat Datang di Himpunan Mahasiswa Kepulauan Sapeken Sumenep
</p>

        </div>

        <div class="profile">
            

            <div>

               <h3 style="
color:#ffb300;
font-weight:bold;
margin-bottom:5px;
white-space:nowrap;
overflow:hidden;
text-overflow:ellipsis;
max-width:120px;
">
<?php echo $_SESSION['nama']; ?>
</h3>

<a href="ganti_foto.php"
style="
color:#ffb300;
text-decoration:none;
font-size:14px;
">



</a>

                <small style="
    font-size:15px;
    color:#ddd;
    letter-spacing:1px;
">
    ANGGOTA HIMPASS
</small>

            </div>
            

            <img 
src="<?php echo $foto_user; ?>?v=<?php echo time(); ?>"
onclick="openModal(this.src)"
style="
width:115px;
height:115px;
border-radius:50%;
object-fit:cover;
border:5px solid #ff9800;
box-shadow:0 8px 25px rgba(0,0,0,0.3);
cursor:pointer;
transition:0.3s;
">

        </div>

    </div>

    <div class="row g-4">
        

        <div class="row g-3">

    <div class="col-6">
        <div class="card-modern text-center">
            <i class="bi bi-calendar-event-fill"></i>

            <h2 class="mt-3">
                <?php echo $total_kegiatan; ?>
            </h2>

            <p>Total Kegiatan</p>
        </div>
    </div>

    <div class="col-6">
        <div class="card-modern text-center">
            <i class="bi bi-newspaper"></i>

            <h2 class="mt-3">
                <?php echo $total_berita; ?>
            </h2>

            <p>Total Berita</p>
        </div>
    </div>

</div>
        <?php

$total_pendaftar = mysqli_num_rows(
mysqli_query($conn,"SELECT * FROM pendaftaran_anggota")
);

?>

<div class="col-md-12">

    <div class="card-modern">

        <div class="row align-items-center pendaftaran-row">

            <!-- KIRI -->
            <div class="col-lg-8">

                <h3 style="color:#ffb300;">
                    Informasi Pendaftaran Anggota
                </h3>

                <p style="font-size:16px;">

                    Total anggota yang sudah mendaftar:
                    <b style="color:#ffb300;">
                        <?php echo $total_pendaftar; ?>
                    </b>

                </p>

                <p style="line-height:1.8;">

                    Silahkan lakukan pendaftaran anggota baru
                    untuk bergabung bersama HIMPASS DANAKAN.

                    Scan QR Code di samping untuk menuju
                    halaman pendaftaran anggota.

                </p>

                <a href="form_pendaftaran.php"
class="btn btn-modern mt-3">

    <i class="bi bi-person-plus-fill"></i>
    <span>Daftar Sekarang</span>

</a>

            </div>

            <!-- KANAN -->
            <div class="col-lg-4 text-center">

                <div style="
                    background:white;
                    padding:15px;
                    border-radius:20px;
                    display:inline-block;
                    box-shadow:0 5px 20px rgba(0,0,0,0.4);
                ">

                   <img
class="qr-code"
src="https://api.qrserver.com/v1/create-qr-code/?size=220x220&data=<?php echo urlencode($url); ?>"
style="
width:220px;
height:220px;
border-radius:15px;
">

                </div>

                <p class="mt-3 text-warning">
                    Scan QR Untuk Daftar
                </p>

            </div>

        </div>

    </div>

</div>

    <?php ?>

    </div>

    <h3 class="section-title">Berita Terbaru</h3>

<div class="berita-wrapper">
    <div class="berita-slider" id="beritaSlider">

        <?php
        $berita = mysqli_query($conn,"SELECT * FROM berita ORDER BY id DESC");
        while($b = mysqli_fetch_array($berita)){
        ?>

        <div class="berita-item">

            <div class="berita-card">

                <img src="../assets/img/<?php echo htmlspecialchars($b['gambar']); ?>" alt="Berita">

                <div class="berita-content">

                    <h4 class="judul-berita">
                        <?php echo $b['judul']; ?>
                    </h4>

                    <p class="tanggal">
                        <?php echo date('d M Y', strtotime($b['tanggal'])); ?>
                    </p>

                   <p class="isi-lengkap" style="display:none;">
    <?= htmlspecialchars($b['isi']); ?>
</p>

<button onclick="toggleIsi(this)" class="btn-modern">
    Baca Selengkapnya
</button>

                </div>
            </div>

        </div>

        <?php } ?>

    </div>

</div>

<div id="dotsBerita" class="text-center mt-3"></div>

<!-- GALERI -->
<h4 class="judul-section">Galeri Kegiatan</h4>

<div class="swiper galeriSwiper">

    <div class="swiper-wrapper">

    <?php
    $galeri = mysqli_query($conn,"
    SELECT * FROM galeri
    ORDER BY id DESC
    LIMIT 10
    ");

    while($g = mysqli_fetch_array($galeri)){
    ?>

        <div class="swiper-slide">

            <img
            src="../assets/img/<?php echo $g['gambar']; ?>"
            style="
                width:100%;
                height:220px;
                object-fit:cover;
                border-radius:15px;
            ">

        </div>

    <?php } ?>

    </div>

    <div class="swiper-pagination"></div>

</div>

</div>
<h3 class="section-title">
    Pengumuman
</h3>

<div class="row g-4">

<?php

$pengumuman = mysqli_query($conn,"
SELECT * FROM pengumuman
ORDER BY id DESC
");

while($p = mysqli_fetch_array($pengumuman)){

?>

<div class="col-md-6">

    <div class="card-modern">

        <h4 style="color:#ffb300;">
            <?php echo $p['judul']; ?>
        </h4>

        <p>
            <?php echo $p['isi']; ?>
        </p>

        <small class="text-warning">

            <?php echo date('d M Y', strtotime($p['tanggal'])); ?>

        </small>

    </div>

</div>

<?php } ?>

</div>
<h3 class="section-title" id="struktur">
    STRUKTURAL HIMPASS
</h3>

<div class="row g-4 mt-2 justify-content-start">

<?php

$struktur = mysqli_query($conn,"
SELECT * FROM struktur
ORDER BY 
CASE 
    WHEN jenis='Pendiri' THEN 1
    WHEN jenis='DPO' THEN 2
    WHEN jenis='BPH' THEN 3
    WHEN jenis='ANGGOTA BIDANG' THEN 4
END,
id DESC");

while($s = mysqli_fetch_array($struktur)){

?>

<div class="col-lg-4 col-md-6 col-6">

   <div class="card-modern text-center">

    <img 
    src="../assets/struktur/<?php echo $s['foto']; ?>"
    style="
        width:100%;
        height:120px;
        object-fit:cover;
        border-radius:20px;
        margin-bottom:20px;
        border:3px solid #ff9800;
        box-shadow:0 5px 20px rgba(255,152,0,0.4);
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

    <span style="
        background:linear-gradient(45deg,#ff9800,#ffb300);
        color:black;
        padding:8px 18px;
        border-radius:12px;
        font-size:14px;
        font-weight:bold;
        display:inline-block;
    ">
        Angkatan <?php echo $s['angkatan']; ?>
    </span>

</div>

</div>
<?php } ?>

</div>

<!-- 👆 SAMPAI SINI -->

</div>
    <h3 class="section-title">
        Statistik Kehadiran
    </h3>

    <div class="cAard-modern">

        <canvas id="myChart"></canvas>

    </div>

</div>

<script>

const ctx = document.getElementById('myChart');

new Chart(ctx, {

    type: 'line',

    data: {

        labels: ['Jan','Feb','Mar','Apr','Mei','Jun'],

       datasets: [{
    label: 'Kehadiran',
    data: [0,0,0,0,0,0],
    borderColor: '#ff9800',
    backgroundColor: 'rgba(255,152,0,0.2)',
    tension: 0.4
}]

    }

});

const toast = document.querySelector('.toast-custom');

if(toast){
    setTimeout(()=>{
        toast.style.display='none';
    },3000);
}
</script>

<footer class="footer-himpass">

    <div class="row g-2 align-items-stretch">

        <!-- KIRI -->

        <div class="col-md-6">

            <div class="footer-box">

                <div class="footer-logo">
                    HIMPASS
                </div>

                <p class="footer-text">

                    Website resmi Himpunan Mahasiswa Kepulauan Sapeken Sumenep.

                </p>

                <div class="footer-social">

                    <a href="https://www.instagram.com/himpass.danakan?igsh=djNmaWpjNXRxOGk2"target="_blank" class="instagram">
                        <i class="bi bi-instagram"></i>
                    </a>

                    <a href="https://facebook.com/username_himpass" target="_blank" class="facebook">
                        <i class="bi bi-facebook"></i>
                    </a>

                    <a href="https://youtube.com/@himpassdanakan1937" target="_blank" class="youtube">
                        <i class="bi bi-youtube"></i>
                    </a>

                    <a href="https://www.tiktok.com/@himpass_danakan?_r=1&_t=ZS-96j1i2gX6fs" target="_blank" class="tiktok">
                        <i class="bi bi-tiktok"></i>
                    </a>

                </div>

            </div>

        </div>

        <!-- KANAN -->

        <div class="col-md-6">

            <div class="footer-box">

                <h3 class="footer-title">
                    Informasi
                </h3>

                <p class="footer-text">

                    Dapatkan informasi terbaru mengenai kegiatan,
                    berita, pengumuman, dan aktivitas resmi HIMPASS DANAKAN.

                </p>

            </div>

        </div>

    </div>

    <div class="footer-bottom">

        © 2026 HIMPASS DANAKAN

    </div>

</footer>
<!-- MODAL PROFIL / GAMBAR -->
<div id="imgModal" style="
display:none;
position:fixed;
top:0;
left:0;
width:100%;
height:100%;
background:rgba(0,0,0,0.95);
justify-content:center;
align-items:center;
z-index:9999;
">

<img id="modalImg" style="
max-width:80%;
max-height:80%;
border-radius:20px;
box-shadow:0 10px 30px rgba(0,0,0,0.5);
">

</div>
<script>
function openModal(src){
    document.getElementById('imgModal').style.display='flex';
    document.getElementById('modalImg').src = src;
}

document.getElementById('imgModal').onclick = function(){
    this.style.display='none';
}
</script>
<script>

function toggleSidebar() {
    document.querySelector('.sidebar').classList.toggle('active');
    document.querySelector('.overlay').classList.toggle('active');
}

/* Tutup sidebar hanya jika overlay diklik */
document.querySelectorAll('.menu a').forEach(link => {
    link.addEventListener('click', function(){
        if(window.innerWidth <= 768){
            document.querySelector('.sidebar').classList.remove('active');
            document.querySelector('.overlay').classList.remove('active');
        }
    });
});

</script>
<script>

const slider = document.getElementById("beritaSlider");
const items = document.querySelectorAll(".berita-item");
const dotsContainer = document.getElementById("dotsBerita");

let currentIndex = 0;

/* Buat Dot */
items.forEach((item,index)=>{

    let dot = document.createElement("span");
    dot.classList.add("dot-berita");

    if(index===0){
        dot.classList.add("active");
    }

    dot.onclick = function(){

        currentIndex = index;

        slider.scrollTo({
            left:item.offsetLeft,
            behavior:"smooth"
        });

        updateDots();
    };

    dotsContainer.appendChild(dot);

});

function updateDots(){

    document.querySelectorAll(".dot-berita")
    .forEach((dot,i)=>{

        dot.classList.toggle(
            "active",
            i===currentIndex
        );

    });

}

function autoSlideBerita(){

    currentIndex++;

    if(currentIndex >= items.length){
        currentIndex = 0;
    }

    slider.scrollTo({
        left:items[currentIndex].offsetLeft,
        behavior:"smooth"
    });

    updateDots();

}

setInterval(autoSlideBerita,4000);

</script>
<script>
function toggleIsi(btn){
    let card = btn.closest('.berita-content');
    let isi = card.querySelector('.isi-lengkap');

    if(isi.style.display === "none" || isi.style.display === ""){
        isi.style.display = "block";
        btn.innerText = "Tutup";
    } else {
        isi.style.display = "none";
        btn.innerText = "Baca Selengkapnya";
    }
}
</script>
<script src="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.js"></script>

<script>
new Swiper(".galeriSwiper",{

    loop:true,
    spaceBetween:15,
    speed:1200,

    autoplay:{
        delay:5000,
        disableOnInteraction:false
    },

    pagination:{
        el:".swiper-pagination",
        clickable:true
    }

});
</script>
</body>
</html>
