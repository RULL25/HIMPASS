<?php
session_start();
include '../config/koneksi.php';

if(!isset($_SESSION['role'])){
    header("Location: ../auth/login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Galeri HIMPASS</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.css">

<style>
body{
    background:#111;
    color:white;
    font-family:Arial;
}

.container{
    margin-top:40px;
}

h3{
    color:#ffb300;
    margin-top:40px;
}

p{
    color:#ccc;
}

.swiper{
    width:100%;
    padding-bottom:40px;
}

.swiper-slide img{
    width:100%;
    height:400px;
    object-fit:cover;
    border-radius:15px;
    cursor:pointer;
}
</style>
</head>

<body>

<div class="container">

<?php
$album = mysqli_query($conn,"SELECT * FROM album ORDER BY id DESC");

while($a = mysqli_fetch_array($album)){

    $id_album = $a['id'];
?>

    <h3><?= $a['nama_album']; ?></h3>
    <p><?= $a['deskripsi']; ?></p>

    <div class="swiper mySwiper">

        <div class="swiper-wrapper">

        <?php
        $foto = mysqli_query($conn,"
        SELECT * FROM galeri
        WHERE album_id='$id_album'
        ORDER BY id DESC
        ");

        while($g = mysqli_fetch_array($foto)){

            $gambar = "../assets/img/".$g['gambar'];
            $cekFile = __DIR__."/../assets/img/".$g['gambar'];
        ?>

            <div class="swiper-slide">

            <?php if(file_exists($cekFile)){ ?>

                <div style="
                    position:relative;
                    overflow:hidden;
                    border-radius:15px;
                ">

                    <img
                    src="<?= $gambar; ?>"
                    onclick="openModal(this.src)"
                    >

                    <a
                    href="<?= $gambar; ?>"
                    download
                    style="
                        position:absolute;
                        bottom:15px;
                        right:15px;
                        background:#ffb300;
                        color:black;
                        padding:10px 15px;
                        border-radius:10px;
                        text-decoration:none;
                        font-weight:bold;
                    "
                    >
                        Download
                    </a>

                </div>

            <?php } else { ?>

                <div style="
                    height:400px;
                    background:#222;
                    display:flex;
                    justify-content:center;
                    align-items:center;
                    border-radius:15px;
                    color:#ffb300;
                ">
                    Foto tidak ditemukan
                </div>

            <?php } ?>

            </div>

        <?php } ?>

        </div>

        <div class="swiper-pagination"></div>

    </div>

<?php } ?>

</div>

<!-- MODAL -->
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
    max-width:90%;
    max-height:90%;
    border-radius:15px;
    ">

</div>

<script src="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.js"></script>

<script>

function openModal(src){
    document.getElementById('imgModal').style.display='flex';
    document.getElementById('modalImg').src = src;
}

document.getElementById('imgModal').onclick = function(){
    this.style.display='none';
}

document.querySelectorAll('.mySwiper').forEach(function(swiperEl){

    new Swiper(swiperEl,{

        loop:true,
        spaceBetween:15,

        pagination:{
            el: swiperEl.querySelector('.swiper-pagination'),
            clickable:true,
        },

        autoplay:{
            delay:3000,
            disableOnInteraction:false,
        }

    });

});

</script>

</body>
</html>