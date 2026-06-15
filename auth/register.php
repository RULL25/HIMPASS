<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Register HIMPASS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            background:linear-gradient(135deg,#000000,#ff9800);
            font-family:Arial;
        }

        .register-box{
            width:420px;
            background:#111;
            padding:40px;
            border-radius:25px;
            box-shadow:0 10px 40px rgba(255,152,0,0.4);
            color:white;
        }

        .logo{
            width:100px;
            display:block;
            margin:auto;
            margin-bottom:20px;
        }

        h2{
            text-align:center;
            color:#ff9800;
            margin-bottom:25px;
        }

        .form-control,
        .form-select{
            background:#222;
            border:none;
            color:white;
            border-radius:12px;
            padding:12px;
        }

        .btn-register{
            width:100%;
            padding:12px;
            border:none;
            border-radius:12px;
            background:linear-gradient(45deg,#ff9800,#ffb300);
            color:black;
            font-weight:bold;
        }

    </style>

</head>
<body>

<div class="register-box">

    <img src="../assets/img/logo.png" class="logo">

    <h2>REGISTER HIMPASS</h2>

    <form action="proses_register.php" method="POST">

        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="nama" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Email Gmail</label>

<input 
type="email" 
name="email" 
class="form-control"
placeholder="contoh@gmail.com"
required>
        </div>

       <div class="mb-3">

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

            👁

        </button>

    </div>

</div>

        <div class="mb-4">
            <label>Pilih Role</label>

            <select name="role" class="form-select">

                <option value="user">User</option>
                <option value="admin">Admin</option>

            </select>
        </div>

        <button type="submit" class="btn-register">
            REGISTER
        </button>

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