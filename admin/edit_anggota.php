<?php
session_start();
include '../config/koneksi.php';

if(!isset($_SESSION['role'])){
    header("Location: ../auth/login.php");
    exit;
}

$id = $_GET['id'];

$data = mysqli_query($conn,"SELECT * FROM anggota_aktif WHERE id='$id'");
$a = mysqli_fetch_array($data);

if(isset($_POST['update'])){

    $nama = $_POST['nama'];
    $angkatan = $_POST['angkatan'];
    $status = $_POST['status'];

    if($_FILES['foto']['name'] != ''){

        $foto = $_FILES['foto']['name'];
        $tmp  = $_FILES['foto']['tmp_name'];

        move_uploaded_file(
            $tmp,
            "../assets/anggota/".$foto
        );

        mysqli_query($conn,"
        UPDATE anggota_aktif
        SET
        nama='$nama',
        angkatan='$angkatan',
        status='$status',
        foto='$foto'
        WHERE id='$id'
        ");

    }else{

        mysqli_query($conn,"
        UPDATE anggota_aktif
        SET
        nama='$nama',
        angkatan='$angkatan',
        status='$status'
        WHERE id='$id'
        ");

    }

    echo "
    <script>
    alert('Data berhasil diperbarui');
    window.location='anggota_aktif.php';
    </script>
    ";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Anggota</title>

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#111;
    color:white;
}

.card-box{
    background:#1b1b1b;
    padding:25px;
    border-radius:20px;
    margin-top:30px;
}

.btn-orange{
    background:linear-gradient(45deg,#ff9800,#ffb300);
    border:none;
    color:black;
    font-weight:bold;
}

img.preview{
    width:150px;
    height:150px;
    object-fit:cover;
    border-radius:15px;
    margin-bottom:15px;
}

</style>
</head>
<body>

<div class="container">

<div class="card-box">

<h3 class="mb-4 text-warning">
Edit Anggota Aktif
</h3>

<form method="POST" enctype="multipart/form-data">

<div class="mb-3 text-center">

<img
src="../assets/anggota/<?php echo $a['foto']; ?>"
class="preview">

</div>

<div class="mb-3">
<label>Nama</label>
<input type="text"
name="nama"
class="form-control"
value="<?php echo $a['nama']; ?>"
required>
</div>

<div class="mb-3">
<label>Angkatan</label>
<input type="text"
name="angkatan"
class="form-control"
value="<?php echo $a['angkatan']; ?>"
required>
</div>

<div class="mb-3">
<label>Foto Baru (opsional)</label>
<input type="file"
name="foto"
class="form-control">
</div>

<div class="mb-3">
<label>Status</label>
<select name="status" class="form-control">

<option value="aktif"
<?php if($a['status']=='aktif') echo "selected"; ?>>
Aktif
</option>

<option value="nonaktif"
<?php if($a['status']=='nonaktif') echo "selected"; ?>>
Nonaktif
</option>

</select>
</div>

<button type="submit"
name="update"
class="btn btn-orange">
Simpan Perubahan
</button>

<a href="anggota_aktif.php"
class="btn btn-secondary">
Kembali
</a>

</form>

</div>

</div>

</body>
</html>