<?php

include '../config/koneksi.php';

header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Database_Anggota_HIMPASS.xls");

?>

<table border="1">

<?php

/*
|--------------------------------------------------------------------------
| AMBIL ANGKATAN DARI 2 DIGIT TERAKHIR
|--------------------------------------------------------------------------
*/

$angkatan = mysqli_query($conn,"
SELECT DISTINCT RIGHT(angkatan,2) as tahun
FROM anggota
ORDER BY tahun ASC
");

while($a = mysqli_fetch_array($angkatan)){

?>

<tr>

    <th colspan="5" style="background:orange;">

        ANGKATAN 20<?php echo $a['tahun']; ?>

    </th>

</tr>

<tr>

    <th>No</th>
    <th>Nama</th>
    <th>Alamat</th>
    <th>Perguruan Tinggi</th>
    <th>Angkatan</th>

</tr>

<?php

$no = 1;

/*
|--------------------------------------------------------------------------
| URUTKAN BERDASARKAN ANGKA DEPAN NIM
|--------------------------------------------------------------------------
*/

$data = mysqli_query($conn,"
SELECT * FROM anggota
WHERE RIGHT(angkatan,2) = '$a[tahun]'
ORDER BY CAST(SUBSTRING_INDEX(angkatan,'.',1) AS UNSIGNED) ASC
");

while($d = mysqli_fetch_array($data)){

?>

<tr>

    <td><?php echo $no++; ?></td>

    <td><?php echo $d['nama']; ?></td>

    <td><?php echo $d['alamat']; ?></td>

    <td><?php echo $d['kampus']; ?></td>

    <td><?php echo $d['angkatan']; ?></td>

</tr>

<?php } ?>

<tr>
    <td colspan="5"></td>
</tr>

<?php } ?>

</table>