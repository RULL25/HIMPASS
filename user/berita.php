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

<title>Berita HIMPASS</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    .top-bar{
    display:flex;
    align-items:center;
    justify-content:space-between;
    padding:12px 15px;
    background:#111;
    border-bottom:1px solid #222;
    position:sticky;
    top:0;
    z-index:999;
}

.top-bar h2{
    margin:0;
    font-size:18px;
    color:#ffb300;
    font-weight:bold;
    flex:1;
    text-align:center;
}

.btn-kembali{
    background:linear-gradient(45deg,#ff9800,#ffb300);
    color:black;
    text-decoration:none;
    padding:6px 14px;
    border-radius:10px;
    font-weight:bold;
    font-size:12px;
    white-space:nowrap;
}
.btn-kembali:hover{
    transform:scale(1.05);
}
    .top-bar{
    display:flex;
    align-items:center;
    justify-content:space-between;
    padding:15px 20px;
    background:#111;
    border-bottom:1px solid #222;
    position:sticky;
    top:0;
    z-index:999;
}

.top-bar h2{
    margin:0;
    font-size:18px;
    color:#ffb300;
}

.btn-kembali{
    background:linear-gradient(45deg,#ff9800,#ffb300);
    color:black;
    text-decoration:none;
    padding:8px 18px;
    border-radius:12px;
    font-weight:bold;
    display:inline-flex;
    align-items:center;
    gap:6px;
    transition:0.3s;
}

.btn-kembali:hover{
    transform:scale(1.05);
}
.berita-slider{
    display:block;
    overflow-y:auto;
    scroll-snap-type:y mandatory;
    height:100vh;
}
.berita-slider::-webkit-scrollbar{
    display:none;
}

.berita-item{
    width:100%;
    scroll-snap-align:start;
}

body{
    background:#0f0f0f;
    color:white;
    font-family:Arial, sans-serif;
}

.berita-feed{
    width:100%;
    margin:0;
    padding:0;
}

.card-berita{
    margin:0 0 15px 0;
    border-radius:0;
}

.card-berita > img{
    width:100%;
    height:240px;
    object-fit:cover;
}  

.content{
    padding:20px;
}

.judul{
    color:#ffb300;
    font-size:22px;
    font-weight:bold;
    margin-bottom:10px;
    word-wrap:break-word;
    overflow-wrap:break-word;
}

.tanggal{
    color:#aaa;
    font-size:13px;
}

.isi{
    margin-top:15px;
    color:#ddd;
    text-align:justify;
    line-height:1.7;
}

.btn-baca{
    display:inline-block;
    margin-top:15px;
    background:linear-gradient(45deg,#ff9800,#ffb300);
    color:black;
    text-decoration:none;
    padding:10px 18px;
    border-radius:12px;
    font-weight:bold;
}

.btn-kembali{
    background:linear-gradient(45deg,#ff9800,#ffb300);
    color:black;
    text-decoration:none;
    padding:10px 22px;
    border-radius:12px;
    font-weight:bold;
}

@media(max-width:768px){

    body{
    padding:0;
}

    .container-fluid{
        padding:0;
    }

    .berita-feed{
        max-width:100%;
    }

    .card-berita{
        border-radius:15px;
        margin-bottom:18px;
    }

    .card-berita > img{
        height:220px;
    }

    .content{
        padding:15px;
    }

    .judul{
        font-size:16px;
        line-height:1.4;
        margin-bottom:8px;
    }

    .tanggal{
        font-size:11px;
    }

    .isi{
        font-size:13px;
        line-height:1.6;
    }

    .btn-baca{
        width:100%;
        text-align:center;
        padding:10px;
        font-size:13px;
    }

    .btn-kembali{
        padding:8px 14px;
        font-size:12px;
    }

    h2{
        font-size:20px;
        margin-bottom:0;
    }
    .card-berita{
    margin:0;
    border-radius:0;
}

    .top-bar{
        padding:10px 12px;
    }

    .top-bar h2{
        font-size:16px;
        text-align:center;
        flex:1;
    }

    .btn-kembali{
        padding:6px 12px;
        font-size:12px;
        border-radius:8px;
    }
}

/* FULL SCROLL APP STYLE */

/* SCROLL HANYA DI BERITA */
.berita-slider{
    height:100vh;
    overflow-y:auto;
    scroll-behavior:smooth;
    -webkit-overflow-scrolling:touch;
}

</style>

</head>
<body>

<div class="container-fluid">

<div class="top-bar">
    <a href="dashboard.php" class="btn-kembali">
        ← Kembali
    </a>

    <h2>Berita HIMPASS</h2>
</div>

</div>
<div style="padding:10px 12px; background:#0f0f0f;">
    <input type="text" id="searchBerita" class="form-control"
        placeholder="Cari berita..."
        style="
        border-radius:12px;
        padding:10px 15px;
        background:#1a1a1a;
        color:white;
        border:1px solid #333;
    ">
</div>

<div class="berita-slider">

<?php

$data = mysqli_query($conn,"
SELECT * FROM berita
ORDER BY id DESC
");

while($d = mysqli_fetch_array($data)){

?>

<div class="card-berita berita-item"
     data-judul="<?php echo strtolower($d['judul']); ?>"
     data-isi="<?php echo strtolower($d['isi']); ?>">
    <p class="isi-pendek">
    <?php echo mb_strimwidth($d['isi'],0,200,'...'); ?>
</p>

    <div style="
display:flex;
align-items:center;
gap:10px;
padding:12px 15px;
">

        <img
src="../assets/img/logo.png"
style="
width:38px;
height:38px;
border-radius:50%;
object-fit:cover;
">

        <div>

            <b>HIMPASS DANAKAN</b><br>

            <small style="color:#aaa;">
                <?php echo date('d M Y', strtotime($d['tanggal'])); ?>
            </small>

        </div>

    </div>

    <img src="../assets/img/<?php echo $d['gambar']; ?>">

    <div class="content">

        <h3 class="judul">
            <?php echo $d['judul']; ?>
        </h3>

        <p class="isi">
    <?php echo mb_strimwidth($d['isi'],0,200,'...'); ?>
</p>

<div class="isi-lengkap" style="display:none;">
    <?php echo $d['isi']; ?>
</div>

<button class="btn-baca" onclick="toggleBerita(this)">
    Baca Selengkapnya
</button>

    </div>

</div>

<?php } ?>

</div> <!-- berita-feed -->

</div> <!-- container-fluid -->
<script>
function toggleBerita(btn){

    let card = btn.closest('.card-berita');
    let isiLengkap = card.querySelector('.isi-lengkap');
    let isiPendek = card.querySelector('.isi-pendek');

    if(isiLengkap.style.display === "none" || isiLengkap.style.display === ""){

        isiLengkap.style.display = "block";
        isiPendek.style.display = "none";
        btn.innerText = "Tutup";

    }else{

        isiLengkap.style.display = "none";
        isiPendek.style.display = "block";
        btn.innerText = "Baca Selengkapnya";

    }
}
</script>
<script>
const inputSearch = document.getElementById('searchBerita');
const items = document.querySelectorAll('.berita-item');

inputSearch.addEventListener('keyup', function () {

    let keyword = this.value.toLowerCase();

    items.forEach(function (item) {

        let judul = item.getAttribute('data-judul');
        let isi = item.getAttribute('data-isi');

        if (judul.includes(keyword) || isi.includes(keyword)) {
            item.style.display = "block";
        } else {
            item.style.display = "none";
        }

    });

});
</script>
</body>
</html>