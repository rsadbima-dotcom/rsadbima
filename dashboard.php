<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

include "koneksi_khanza.php";

/* ================= RAJAL ================= */

$rajal = mysqli_fetch_assoc(mysqli_query($khanza,"
SELECT COUNT(*) as total
FROM reg_periksa
WHERE tgl_registrasi = CURDATE()
"));

/* ================= RANAP ================= */

$ranap = mysqli_fetch_assoc(mysqli_query($khanza,"
SELECT COUNT(*) as total
FROM kamar_inap
WHERE tgl_keluar='0000-00-00'
"));

$total = $rajal['total'] + $ranap['total'];

/* ================= DATA PASIEN ================= */

$data = mysqli_query($khanza,"
SELECT
reg_periksa.no_rawat,
pasien.nm_pasien,
poliklinik.nm_poli,
dokter.nm_dokter,
reg_periksa.tgl_registrasi

FROM reg_periksa

INNER JOIN pasien
ON reg_periksa.no_rkm_medis = pasien.no_rkm_medis

INNER JOIN poliklinik
ON reg_periksa.kd_poli = poliklinik.kd_poli

INNER JOIN dokter
ON reg_periksa.kd_dokter = dokter.kd_dokter

ORDER BY reg_periksa.tgl_registrasi DESC
LIMIT 20
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard SIMRS Khanza</title>

<meta charset="utf-8">

<style>

body{
    margin:0;
    font-family:Arial;
    background:#edf2f7;
}

.header{
    background:#0b8457;
    color:white;
    padding:20px;
    text-align:center;
    font-size:32px;
    font-weight:bold;
}

.menu{
    background:white;
    padding:15px;
    text-align:right;
}

.logout{
    background:red;
    color:white;
    padding:10px 20px;
    text-decoration:none;
    border-radius:10px;
}

.container{
    width:95%;
    margin:auto;
}

.flex{
    display:flex;
    gap:20px;
    margin-top:20px;
}

.card{
    flex:1;
    color:white;
    padding:30px;
    border-radius:20px;
    text-align:center;
    box-shadow:0 0 10px rgba(0,0,0,0.1);
}

.rajal{
    background:#3498db;
}

.ranap{
    background:#e67e22;
}

.total{
    background:#27ae60;
}

.card h1{
    font-size:55px;
    margin:10px 0;
}

.table-box{
    margin-top:30px;
    background:white;
    padding:20px;
    border-radius:20px;
    overflow:auto;
}

table{
    width:100%;
    border-collapse:collapse;
}

table th{
    background:#0b8457;
    color:white;
    padding:12px;
}

table td{
    padding:10px;
    border-bottom:1px solid #ddd;
}

.judul{
    font-size:24px;
    margin-bottom:15px;
    font-weight:bold;
}

</style>

</head>
<body>

<div class="header">
DASHBOARD SIMRS KHANZA
</div>

<div class="menu">
<a href="logout.php" class="logout">
Logout
</a>
</div>

<div class="container">

<div class="flex">

<div class="card rajal">
<h2>RAWAT JALAN</h2>
<h1><?= $rajal['total']; ?></h1>
</div>

<div class="card ranap">
<h2>RAWAT INAP</h2>
<h1><?= $ranap['total']; ?></h1>
</div>

<div class="card total">
<h2>TOTAL PASIEN</h2>
<h1><?= $total; ?></h1>
</div>

</div>

<div class="table-box">

<div class="judul">
20 Pasien Terbaru
</div>

<table>

<tr>
<th>No Rawat</th>
<th>Nama Pasien</th>
<th>Poli</th>
<th>Dokter</th>
<th>Tanggal</th>
</tr>

<?php while($d=mysqli_fetch_assoc($data)){ ?>

<tr>
<td><?= $d['no_rawat']; ?></td>
<td><?= $d['nm_pasien']; ?></td>
<td><?= $d['nm_poli']; ?></td>
<td><?= $d['nm_dokter']; ?></td>
<td><?= $d['tgl_registrasi']; ?></td>
</tr>

<?php } ?>

</table>

</div>

</div>

<script>

/* AUTO REFRESH 10 DETIK */

setTimeout(function(){
    location.reload();
},10000);

</script>

</body>
</html>
