<?php

session_start();

include '../config/koneksi.php';

$email = $_POST['email'];
$password = $_POST['password'];

$query = mysqli_query($conn, "
SELECT * FROM users 
WHERE email='$email' 
AND password='$password'
");

$data = mysqli_fetch_assoc($query);

if($data){

    $_SESSION['id'] = $data['id'];
    $_SESSION['nama'] = $data['nama'];
    $_SESSION['role'] = $data['role'];
    $_SESSION['foto'] = $data['foto'];

$_SESSION['id'] = $data['id'];
$_SESSION['login_success'] = true;

    if($data['role'] == 'admin'){

        header("Location: ../admin/dashboard.php");
        exit;

    }elseif($data['role'] == 'user'){

        header("Location: ../user/dashboard.php");
        exit;

    }

}else{

    echo "
    <script>
        alert('Username atau Password Salah!');
        window.location='login.php';
    </script>
    ";

}

?>