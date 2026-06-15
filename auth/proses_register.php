<?php

include '../config/koneksi.php';

$nama     = $_POST['nama'];
$email    = $_POST['email'];
$password = $_POST['password'];
$role     = $_POST['role'];

/*
|--------------------------------------------------------------------------
| VALIDASI GMAIL
|--------------------------------------------------------------------------
*/

if(!str_ends_with($email, '@gmail.com')){

    echo "
    <script>
        alert('Harus menggunakan akun Gmail!');
        window.location='register.php';
    </script>
    ";

    exit;
}

/*
|--------------------------------------------------------------------------
| CEK EMAIL SUDAH ADA
|--------------------------------------------------------------------------
*/

$cek = mysqli_query($conn,"
SELECT * FROM users
WHERE email='$email'
");

if(mysqli_num_rows($cek) > 0){

    echo "
    <script>
        alert('Email sudah digunakan!');
        window.location='register.php';
    </script>
    ";

    exit;
}

/*
|--------------------------------------------------------------------------
| SIMPAN DATA
|--------------------------------------------------------------------------
*/

mysqli_query($conn,"
INSERT INTO users
(nama,email,password,role)

VALUES
('$nama','$email','$password','$role')
");

echo "
<script>
    alert('Register berhasil!');
    window.location='login.php';
</script>
";
?>