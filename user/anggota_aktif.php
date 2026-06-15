<?php
include '../config/koneksi.php';

/* AMBIL FILTER ANGKATAN */
$angkatan = isset($_GET['angkatan']) ? $_GET['angkatan'] : '';

/* QUERY DINAMIS */
if($angkatan != ''){
    $data = mysqli_query($conn,
    "SELECT * FROM anggota_aktif 
     WHERE status='aktif' AND angkatan='$angkatan'
     ORDER BY id DESC"
    );
}else{
    $data = mysqli_query($conn,
    "SELECT * FROM anggota_aktif 
     WHERE status='aktif'
     ORDER BY angkatan DESC, id DESC"
    );
}

/* AMBIL LIST ANGKATAN UNTUK DROPDOWN */
$list_angkatan = mysqli_query($conn,
"SELECT DISTINCT angkatan FROM anggota_aktif ORDER BY angkatan DESC"
);
?>

<!DOCTYPE html>
<html>
<head>
<title>Anggota Aktif</title>

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#0f0f0f;
    color:white;
    font-family:Arial;
}

.section-title{
    color:#ffb300;
    font-weight:bold;
    margin:0;
    font-size:18px;
}

/* TOP BAR */
.top-bar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    flex-wrap:wrap;
    gap:10px;
    margin-bottom:15px;
}

/* FILTER */
.filter-box{
    display:flex;
    gap:10px;
    align-items:center;
}

select{
    background:#1a1a1a;
    color:white;
    border:1px solid #444;
    padding:8px 10px;
    border-radius:10px;
}

/* CARD */
.card-anggota{
    background:rgba(255,255,255,0.05);
    border:1px solid rgba(255,255,255,0.1);
    border-radius:16px;
    overflow:hidden;
    transition:0.3s;
    box-shadow:0 6px 15px rgba(0,0,0,0.3);
}

.card-anggota:hover{
    transform:translateY(-4px);
}

.card-anggota img{
    width:100%;
    height:160px;
    object-fit:cover;
}

.card-body-custom{
    padding:10px;
    text-align:center;
}

.nama{
    font-weight:bold;
    color:#ffb300;
    font-size:14px;
    white-space:nowrap;
    overflow:hidden;
    text-overflow:ellipsis;
}

.badge-angkatan{
    display:inline-block;
    padding:4px 10px;
    border-radius:10px;
    background:linear-gradient(45deg,#ff9800,#ffb300);
    color:black;
    font-weight:bold;
    font-size:11px;
    margin-top:5px;
}

.status{
    margin-top:5px;
    font-size:11px;
    color:#00ff99;
}

/* RESPONSIVE HP */
@media(max-width:768px){
    .card-anggota img{
        height:140px;
    }
    .nama{
        font-size:12px;
    }
    .top-bar{
        flex-direction:column;
        align-items:flex-start;
    }
}

</style>
</head>

<body>

<div class="container py-3">

<!-- 🔝 TOP BAR -->
<div class="top-bar">

    <h3 class="section-title">Anggota Aktif</h3>

    <div class="filter-box">

        <!-- 🔙 TOMBOL KEMBALI -->
        <a href="dashboard.php" 
           class="btn btn-secondary btn-sm"
           style="border-radius:10px;">
           Kembali
        </a>

        <!-- 🔍 FILTER -->
        <form method="GET" class="m-0">

            <select name="angkatan" onchange="this.form.submit()">

                <option value="">Semua Angkatan</option>

                <?php while($l = mysqli_fetch_array($list_angkatan)) { ?>

                <option value="<?php echo $l['angkatan']; ?>"
                    <?php if($angkatan == $l['angkatan']) echo "selected"; ?>>
                    Angkatan <?php echo $l['angkatan']; ?>
                </option>

                <?php } ?>

            </select>

        </form>

    </div>

</div>

<!-- GRID -->
<div class="row g-2">

<?php while($a = mysqli_fetch_array($data)) { ?>

<div class="col-6 col-md-3">

    <div class="card-anggota">

        <img src="../assets/anggota/<?php echo $a['foto']; ?>">

        <div class="card-body-custom">

            <div class="nama">
                <?php echo $a['nama']; ?>
            </div>

            <div class="badge-angkatan">
                Angkatan <?php echo $a['angkatan']; ?>
            </div>

            <div class="status">
                ● Aktif
            </div>

        </div>

    </div>

</div>

<?php } ?>

</div>

</div>

</body>
</html>