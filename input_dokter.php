<?php

error_reporting(E_ALL);
ini_set('display_errors',1);

/* ================= KONEKSI ================= */

$koneksi = mysqli_connect("localhost","root","","rs_dashboard");

if(!$koneksi){
    die("Koneksi gagal : ".mysqli_connect_error());
}

mysqli_set_charset($koneksi,"utf8");

/* ================= CREATE TABLE ================= */

mysqli_query($koneksi,"
CREATE TABLE IF NOT EXISTS jadwal_dokter (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nm_dokter VARCHAR(100),
    nm_poli VARCHAR(100),
    hari_kerja VARCHAR(20),
    jam_mulai TIME,
    jam_selesai TIME
)
");

/* ================= SIMPAN ================= */

if(isset($_POST['simpan'])){

    $nm_dokter   = $_POST['nm_dokter'];
    $nm_poli     = $_POST['nm_poli'];
    $hari_kerja  = $_POST['hari_kerja'];
    $jam_mulai   = $_POST['jam_mulai'];
    $jam_selesai = $_POST['jam_selesai'];

    $simpan = mysqli_query($koneksi,"
        INSERT INTO jadwal_dokter
        (nm_dokter,nm_poli,hari_kerja,jam_mulai,jam_selesai)
        VALUES
        ('$nm_dokter','$nm_poli','$hari_kerja','$jam_mulai','$jam_selesai')
    ");

    if($simpan){

        echo "<script>
        alert('Jadwal berhasil disimpan');
        window.location=window.location.href;
        </script>";
        exit;

    } else {
        echo "Error: ".mysqli_error($koneksi);
    }
}

/* ================= DATA ================= */

$data = mysqli_query($koneksi,"
SELECT * FROM jadwal_dokter ORDER BY id DESC
");

?>

<!DOCTYPE html>
<html>
<head>
<title>Jadwal Dokter</title>

<style>

body{
    font-family:Arial;
    background:#f0f2f5;
}

.box{
    width:700px;
    margin:30px auto;
    background:white;
    padding:25px;
    border-radius:15px;
    box-shadow:0 0 10px rgba(0,0,0,0.1);
}

input,select{
    width:100%;
    padding:12px;
    margin-top:10px;
    border:1px solid #ccc;
    border-radius:8px;
}

button{
    width:100%;
    padding:12px;
    margin-top:15px;
    background:#0b8457;
    color:white;
    border:none;
    border-radius:8px;
    font-size:16px;
    cursor:pointer;
}

table{
    width:100%;
    margin-top:20px;
    border-collapse:collapse;
}

th{
    background:#0b8457;
    color:white;
    padding:10px;
}

td{
    padding:10px;
    border-bottom:1px solid #ddd;
}

</style>

</head>
<body>

<div class="box">

<h2>INPUT JADWAL DOKTER</h2>

<form method="POST">

<input type="text" name="nm_dokter" placeholder="Nama Dokter" required>

<input type="text" name="nm_poli" placeholder="Poli" required>

<select name="hari_kerja" required>
<option value="">Pilih Hari</option>
<option>Senin</option>
<option>Selasa</option>
<option>Rabu</option>
<option>Kamis</option>
<option>Jumat</option>
<option>Sabtu</option>
</select>

<input type="time" name="jam_mulai" required>

<input type="time" name="jam_selesai" required>

<button name="simpan">SIMPAN JADWAL</button>

</form>

<h3 style="margin-top:30px;">DATA JADWAL</h3>

<table>

<tr>
<th>Dokter</th>
<th>Poli</th>
<th>Hari</th>
<th>Jam</th>
</tr>

<?php while($d=mysqli_fetch_assoc($data)){ ?>

<tr>
<td><?= $d['nm_dokter']; ?></td>
<td><?= $d['nm_poli']; ?></td>
<td><?= $d['hari_kerja']; ?></td>
<td><?= $d['jam_mulai']; ?> - <?= $d['jam_selesai']; ?></td>
</tr>

<?php } ?>

</table>

</div>

</body>
</html>
