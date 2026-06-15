<?php

session_start();
include '../config/koneksi.php';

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
| TAMBAH DATA
|--------------------------------------------------------------------------
*/

if(isset($_POST['tambah'])){

    $nama      = $_POST['nama'];
    $jabatan   = $_POST['jabatan'];
    $angkatan  = $_POST['angkatan'];
    $jenis = $_POST['jenis'];

    $foto = $_FILES['foto']['name'];
    $tmp  = $_FILES['foto']['tmp_name'];

    $nama_foto = time().'_'.$foto;

    $folder = "../assets/struktur/";

    if(!file_exists($folder)){
        mkdir($folder,0777,true);
    }

    move_uploaded_file($tmp,$folder.$nama_foto);

    mysqli_query($conn,"
    INSERT INTO struktur
(nama,jabatan,angkatan,jenis,foto)
VALUES
('$nama','$jabatan','$angkatan','$jenis','$nama_foto')
    ");

    header("Location: struktur.php");
}

/*
|--------------------------------------------------------------------------
| HAPUS DATA
|--------------------------------------------------------------------------
*/

if(isset($_GET['hapus'])){

    $id = $_GET['hapus'];

    $data = mysqli_fetch_array(mysqli_query($conn,"
    SELECT * FROM struktur
    WHERE id='$id'
    "));

    unlink("../assets/struktur/".$data['foto']);

    mysqli_query($conn,"
    DELETE FROM struktur
    WHERE id='$id'
    ");

    header("Location: struktur.php");
}

?>

<!DOCTYPE html>
<html>
<head>

    <title>Struktur Pengurus</title>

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
            padding:25px;
            box-shadow:0 5px 20px rgba(0,0,0,0.4);

        }

        .btn-orange{

            background:linear-gradient(45deg,#ff9800,#ffb300);
            border:none;
            color:black;
            font-weight:bold;

        }

        .foto{

            width:100%;
            height:250px;
            object-fit:cover;
            border-radius:15px;

        }

    </style>

</head>
<body>

<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2 style="color:#ffb300;">
            Struktur Pengurus HIMPASS
        </h2>

        <a href="dashboard.php" class="btn btn-orange">
            Kembali Dashboard
        </a>

    </div>

    <div class="card-box mb-5">

        <form method="POST" enctype="multipart/form-data">

            <div class="row">

                <div class="col-md-3 mb-3">

                    <input type="text"
                    name="nama"
                    class="form-control"
                    placeholder="Nama"
                    required>

                </div>
<div class="col-md-3 mb-3">

    <select name="jenis" class="form-control" required>

        <option value="">
            -- Pilih Jenis --
        </option>

        <option value="pengurus">
            Pengurus
        </option>

        <option value="dpo">
            DPO
        </option>

        <option value="pendiri">
            Pendiri
        </option>

    </select>

</div>
                <div class="col-md-3 mb-3">

                    <input type="text"
                    name="jabatan"
                    class="form-control"
                    placeholder="Jabatan"
                    required>

                </div>

                <div class="col-md-3 mb-3">

                    <input type="text"
                    name="angkatan"
                    class="form-control"
                    placeholder="Angkatan"
                    required>

                </div>
<div class="col-md-3 mb-3">

    <select name="jenis" class="form-control" required>

        <option value="">
            Pilih Jenis
        </option>

        <option value="Pendiri">
            Pendiri
        </option>

        <option value="DPO">
            DPO
        </option>

<option value="BPH">
    BPH
</option>

<option value="ANGGOTA BIDANG">
    Anggota Bidang
</option>

    </select>

</div>
                <div class="col-md-3 mb-3">

                    <input type="file"
                    name="foto"
                    class="form-control"
                    required>

                </div>

            </div>

            <button type="submit"
            name="tambah"
            class="btn btn-orange">

                Tambah Struktur

            </button>

        </form>

    </div>

    <div class="row g-4">

<?php

$data = mysqli_query($conn,"
SELECT * FROM struktur
ORDER BY id DESC
");

while($d = mysqli_fetch_array($data)){

?>

        <div class="col-md-4">

            <div class="card-box text-center">

                <img 
                src="../assets/struktur/<?php echo $d['foto']; ?>"
                class="foto">

                <h3 class="mt-3"
                style="color:#ffb300;">

                    <?php echo $d['nama']; ?>

                </h3>

                <h5>
                    <?php echo $d['jabatan']; ?>
                </h5>

                <span class="badge bg-warning text-dark p-2">

                    Angkatan <?php echo $d['angkatan']; ?>

                </span>

                <br><br>

                <a href="?hapus=<?php echo $d['id']; ?>"
                onclick="return confirm('Yakin hapus data?')"
                class="btn btn-danger">

                    Hapus

                </a>

            </div>

        </div>

<?php } ?>

    </div>

</div>

</body>
</html>