<?php

session_start();
include '../config/koneksi.php';

if($_SESSION['role'] != 'admin'){
    header("Location: ../auth/login.php");
    exit;
}

$data = mysqli_fetch_array(mysqli_query($conn,"
SELECT * FROM sosial_media
LIMIT 1
"));

if(isset($_POST['simpan'])){

    $instagram = $_POST['instagram'];
    $facebook  = $_POST['facebook'];
    $youtube   = $_POST['youtube'];
    $tiktok    = $_POST['tiktok'];

    mysqli_query($conn,"
    UPDATE sosial_media SET

    instagram='$instagram',
    facebook='$facebook',
    youtube='$youtube',
    tiktok='$tiktok'

    WHERE id='".$data['id']."'
    ");

    echo "
    <script>
    alert('Sosial media berhasil diupdate');
    window.location='sosial_media.php';
    </script>
    ";
}

?>

<!DOCTYPE html>
<html>
<head>

<title>Sosial Media HIMPASS</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#111;
    color:white;
    font-family:Arial;
}

.container{
    margin-top:50px;
}

.card-box{

    background:#1b1b1b;
    padding:30px;
    border-radius:20px;

}

.btn-orange{

    background:linear-gradient(45deg,#ff9800,#ffb300);
    border:none;
    color:black;
    font-weight:bold;

}

</style>

</head>
<body>

<div class="container">

    <div class="card-box">

        <h2 style="color:#ffb300;">
            Sosial Media HIMPASS
        </h2>

        <br>

        <form method="POST">

            <div class="mb-3">

                <label>Instagram</label>

                <input type="text"
                name="instagram"
                class="form-control"
                value="<?php echo $data['instagram']; ?>">

            </div>

            <div class="mb-3">

                <label>Facebook</label>

                <input type="text"
                name="facebook"
                class="form-control"
                value="<?php echo $data['facebook']; ?>">

            </div>

            <div class="mb-3">

                <label>Youtube</label>

                <input type="text"
                name="youtube"
                class="form-control"
                value="<?php echo $data['youtube']; ?>">

            </div>

            <div class="mb-3">

                <label>TikTok</label>

                <input type="text"
                name="tiktok"
                class="form-control"
                value="<?php echo $data['tiktok']; ?>">

            </div>

            <button type="submit"
            name="simpan"
            class="btn btn-orange">

                Simpan

            </button>

        </form>

    </div>

</div>

</body>
</html>