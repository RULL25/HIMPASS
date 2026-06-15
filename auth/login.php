<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login HIMPASS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            margin:0;
            padding:0;
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            background:linear-gradient(135deg,#000000,#1a1a1a,#ff9800);
            font-family:Arial;
        }

        .login-box{
            width:400px;
            background:#111;
            padding:40px;
            border-radius:25px;
            box-shadow:0 10px 40px rgba(255,152,0,0.4);
            text-align:center;
            color:white;
        }

        .logo{
            width:100px;
            margin-bottom:20px;
        }

        h2{
            color:#ff9800;
            font-weight:bold;
        }

        .form-control{
            background:#222;
            border:none;
            color:white;
            padding:12px;
            border-radius:12px;
        }

        .form-control:focus{
            background:#222;
            color:white;
            border:1px solid #ff9800;
            box-shadow:none;
        }

        .btn-login{
            width:100%;
            padding:12px;
            border:none;
            border-radius:12px;
            background:linear-gradient(45deg,#ff9800,#ffb300);
            color:black;
            font-weight:bold;
        }

        .btn-login:hover{
            opacity:0.9;
        }

    </style>

</head>
<body>

<div class="login-box">

    <img src="../assets/img/logo.png" class="logo">

    <h2>HIMPASS</h2>

    <p>Sistem Informasi Organisasi Mahasiswa</p>

    <form action="proses_login.php" method="POST">

        <div class="mb-3 text-start">
            <label>Email Gmail</label>

<input 
type="email" 
name="email" 
class="form-control"
required>
        </div>

      <div class="mb-3 text-start">

    <label>Password</label>

    <div class="input-group">

        <input 
        type="password" 
        name="password" 
        class="form-control"
        id="password"
        required>

        <button 
        type="button"
        class="btn btn-warning"
        onclick="togglePassword()">

        </button>

    </div>

</div>

        <button type="submit" class="btn-login">
            LOGIN
        </button>
        <p class="mt-3">
    Belum punya akun?
    <a href="register.php" style="color:#ff9800;">
        Register
    </a>
</p>

    </form>

</div>
<script>

function togglePassword(){

    var password = document.getElementById("password");

    if(password.type === "password"){

        password.type = "text";

    }else{

        password.type = "password";

    }

}

</script>
</body>
</html>