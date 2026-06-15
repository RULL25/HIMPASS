<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Tambah Berita HIMPAS</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial;
}

body{

    background:
    radial-gradient(circle at top left,#ff980030,#000000),
    radial-gradient(circle at bottom right,#ffb30020,#111111);

    min-height:100vh;

    display:flex;

    justify-content:center;

    align-items:center;

    padding:40px;

    color:white;

}

.form-box{

    width:650px;

    background:rgba(0,0,0,0.75);

    backdrop-filter:blur(12px);

    border:1px solid rgba(255,255,255,0.08);

    padding:40px;

    border-radius:30px;

    box-shadow:0 15px 40px rgba(0,0,0,0.4);

}

h2{

    text-align:center;

    color:#ffb300;

    margin-bottom:30px;

    font-weight:bold;

}

.form-control{

    background:#111;

    border:none;

    color:white;

    padding:14px;

    border-radius:14px;

}

.form-control:focus{

    background:#111;

    color:white;

    box-shadow:none;

    border:1px solid #ff9800;

}

label{

    margin-bottom:8px;

    color:#ffb300;

}

.btn-modern{

    width:100%;

    padding:14px;

    border:none;

    border-radius:14px;

    background:linear-gradient(45deg,#ff9800,#ffb300);

    color:black;

    font-weight:bold;

    transition:0.3s;

}

.btn-modern:hover{

    transform:translateY(-3px);

}

.btn-back{

    text-decoration:none;

    color:#ffb300;

    display:inline-block;

    margin-bottom:20px;

}

</style>

</head>
<body>

<div class="form-box">

<a href="berita.php" class="btn-back">

    <i class="bi bi-arrow-left-circle-fill"></i>

    Kembali

</a>

<h2>Tambah Berita HIMPAS</h2>

<form action="proses_tambah_berita.php"
method="POST"
enctype="multipart/form-data">

    <div class="mb-3">

        <label>Judul Berita</label>

        <input type="text"
        name="judul"
        class="form-control"
        required>

    </div>

    <div class="mb-3">

        <label>Isi Berita</label>

        <textarea
        name="isi"
        class="form-control"
        rows="5"
        required></textarea>

    </div>

    <div class="mb-3">

        <label>Tanggal</label>

        <input type="date"
        name="tanggal"
        class="form-control"
        required>

    </div>

    <div class="mb-4">

        <label>Upload Gambar</label>

        <input type="file"
        name="gambar"
        class="form-control"
        required>

    </div>

    <button type="submit"
    class="btn-modern">

        <i class="bi bi-save-fill"></i>

        Simpan Berita

    </button>

</form>

</div>

</body>
</html>