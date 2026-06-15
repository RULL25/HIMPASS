<!DOCTYPE html>
<html>
<head>
<title>Tambah Identitas</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background:#111;color:white;padding:30px;">

<div class="container">

<h2 class="text-warning mb-4">Tambah Identitas</h2>

<form action="proses_tambah_identitas.php" method="POST" enctype="multipart/form-data">

<div class="mb-3">
    <label>Judul</label>
    <input type="text" name="judul" class="form-control" required>
</div>

<div class="mb-3">
    <label>Tipe</label>
    <select name="tipe" class="form-control">
        <option value="logo">Makna Logo</option>
        <option value="hymne">Hymne</option>
        <option value="sejarah">Sejarah</option>
    </select>
</div>

<div class="mb-3">
    <label>Deskripsi</label>
    <textarea name="deskripsi" class="form-control" rows="5"></textarea>
</div>

<div class="mb-3">
    <label>Gambar</label>
    <input type="file" name="gambar" class="form-control">
</div>

<div class="mb-3">
    <label>Audio</label>
    <input type="file" name="audio" class="form-control">
</div>

<button class="btn btn-warning">Simpan</button>

</form>

</div>

</body>
</html>