<?php
session_start();
include '../config/koneksi.php';

if(isset($_POST['simpan'])){

    $nama = $_POST['nama'];
    $angkatan = $_POST['angkatan'];

    $foto = $_FILES['foto']['name'];
    $tmp = $_FILES['foto']['tmp_name'];

    move_uploaded_file($tmp,"../assets/anggota/".$foto);

    mysqli_query($conn,"
        INSERT INTO anggota_aktif(nama,angkatan,foto)
        VALUES('$nama','$angkatan','$foto')
    ");

    header("Location: anggota_aktif.php");
}
?>

<form method="POST" enctype="multipart/form-data">

    <input name="nama" placeholder="Nama" class="form-control mb-2">

    <input name="angkatan" placeholder="Angkatan (contoh: 2022)" class="form-control mb-2">

    <input type="file" name="foto" class="form-control mb-2">

    <button name="simpan" class="btn btn-warning">Simpan</button>

</form>