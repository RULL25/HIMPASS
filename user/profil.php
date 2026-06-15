<?php

session_start();

include '../config/koneksi.php';

if(!isset($_SESSION['role'])){

    header("Location: ../auth/login.php");
    exit;

}

$id_user = $_SESSION['id'];

$query = mysqli_query($conn,"
SELECT * FROM users
WHERE id='$id_user'
");

$data = mysqli_fetch_array($query);

if($data['foto'] == ''){

    $foto = "../assets/img/logo.png";

}else{

    $foto = "../assets/profile/".$data['foto'];

}

?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Profil User</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{

    background:#111;
    color:white;
    font-family:Arial;
    padding:40px;

}

.box{

    max-width:500px;
    margin:auto;
    background:#1a1a1a;
    padding:30px;
    border-radius:20px;
    text-align:center;

}

img{

    width:120px;
    height:120px;
    border-radius:50%;
    object-fit:cover;
    border:3px solid orange;
    margin-bottom:20px;

}

h3{
    color:#ffb300;
}

.btn-modern{

    background:linear-gradient(45deg,#ff9800,#ffb300);
    border:none;
    color:black;
    font-weight:bold;
    padding:10px 20px;
    border-radius:10px;
    text-decoration:none;

}

</style>

</head>
<body>

<div class="box">

<img src="<?php echo $foto; ?>?v=<?php echo time(); ?>">

<h3>
    <?php echo $data['nama']; ?>
</h3>

<p>
    Username :
    <?php echo $data['username']; ?>
</p>

<p>
    Anggota
    <?php echo $data['role']; ?>
</p>

<br>

<a href="ganti_foto.php" class="btn-modern">

    Ganti Foto

</a>

</div>

</body>
</html>