<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>

<title>Ganti Foto</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css">

<style>

body{
    background:#111;
    color:white;
    padding:40px;
    font-family:Arial;
}

.box{
    max-width:700px;
    margin:auto;
    background:#1b1b1b;
    padding:30px;
    border-radius:25px;
}

#image{
    max-width:100%;
    display:none;
    border-radius:15px;
}

.btn-modern{
    background:linear-gradient(45deg,#ff9800,#ffb300);
    border:none;
    color:black;
    font-weight:bold;
    padding:12px 20px;
    border-radius:12px;
}

</style>

</head>
<body>

<div class="box">

    <h2 style="color:#ffb300;">
        Ganti Foto Profil
    </h2>

    <input type="file"
    id="inputImage"
    class="form-control mb-3"
    accept="image/*">

    <div class="mb-3">
        <img id="image">
    </div>

    <button id="cropBtn"
    class="btn btn-modern">

        Simpan Foto

    </button>

</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>

<script>

let image = document.getElementById('image');
let input = document.getElementById('inputImage');
let cropper;

input.addEventListener('change', function(e){

    let file = e.target.files[0];

    let reader = new FileReader();

    reader.onload = function(event){

        image.src = event.target.result;

        image.style.display = 'block';

        if(cropper){
            cropper.destroy();
        }

        cropper = new Cropper(image, {

            aspectRatio: 1,
            viewMode: 1,
            dragMode: 'move',
            autoCropArea: 1,

        });

    }

    reader.readAsDataURL(file);

});

document.getElementById('cropBtn')
.addEventListener('click', function(){

    if(!cropper){
        alert('Pilih gambar dulu');
        return;
    }

    let canvas = cropper.getCroppedCanvas({

        width:300,
        height:300

    });

    canvas.toBlob(function(blob){

        let formData = new FormData();

        formData.append('foto', blob, 'profile.png');

        fetch('proses_ganti_foto.php', {

            method:'POST',
            body:formData

        })

        .then(res => res.text())

        .then(data => {

            alert('Foto berhasil diupdate');

            window.location.href='dashboard.php';

        });

    });

});

</script>

</body>
</html>