<?php
error_reporting(E_ALL);
ini_set('display_errors',1);

/* ================= KONEKSI ================= */

$koneksi = mysqli_connect("localhost","root","","rs_dashboard");

if(!$koneksi){
    die("Koneksi gagal: ".mysqli_connect_error());
}

mysqli_set_charset($koneksi,"utf8");

/* ================= DATA ================= */

$pasien = mysqli_query($koneksi,"SELECT * FROM pasien ORDER BY id DESC LIMIT 10");

$jadwal = mysqli_query($koneksi,"SELECT * FROM jadwal_dokter ORDER BY id DESC LIMIT 10");

?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>RS Dashboard</title>

<style>

body{
    margin:0;
    font-family:Arial;
    background:#f4f6f9;
}

/* HEADER */
header{
    background:#0b8457;
    color:white;
    padding:20px;
    text-align:center;
}

/* MENU */
nav{
    background:#066645;
    text-align:center;
    padding:12px;
    position:sticky;
    top:0;
}

nav a{
    color:white;
    text-decoration:none;
    margin:15px;
    font-weight:bold;
}

nav a:hover{
    color:yellow;
}

/* SECTION */
section{
    width:95%;
    margin:auto;
    padding:25px 0;
}

.box{
    background:white;
    padding:20px;
    margin-top:20px;
    border-radius:10px;
    box-shadow:0 2px 10px rgba(0,0,0,0.1);
}

/* TABLE */
table{
    width:100%;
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

tr:hover{
    background:#f2f2f2;
}

/* HERO */
.hero{
    background:#0b8457;
    color:white;
    padding:60px;
    text-align:center;
}

</style>

</head>
<body>

<header>
<h1>🏥 RUMAH SAKIT DASHBOARD</h1>
<p>Sistem Informasi Rumah Sakit Sederhana</p>
</header>

<!-- MENU -->
<nav>

<a href="#beranda">Beranda</a>
<a href="#profil">Profil</a>
<a href="#layanan">Layanan</a>
<a href="#jadwal">Jadwal Dokter</a>
<a href="#pasien">Data Pasien</a>
<a href="#kontak">Kontak</a>

</nav>

<!-- BERANDA -->
<section id="beranda">

<div class="hero">
<h2>Selamat Datang</h2>
<p>Dashboard Rumah Sakit Terintegrasi</p>
</div>

</section>

<!-- PROFIL -->
<section id="profil">

<div class="box">
<h2>Profil Rumah Sakit</h2>
<p>
Rumah sakit kami memberikan pelayanan kesehatan terbaik
dengan tenaga medis profesional dan fasilitas lengkap.
</p>
</div>

</section>

<!-- LAYANAN -->
<section id="layanan">

<div class="box">
<h2>Layanan</h2>
<ul>
<li>UGD 24 Jam</li>
<li>Poli Umum</li>
<li>Poli Anak</li>
<li>Rawat Inap</li>
<li>Laboratorium</li>
<li>Farmasi</li>
</ul>
</div>

</section>

<!-- JADWAL DOKTER -->
<section id="jadwal">

<div class="box">
<h2>Jadwal Dokter</h2>

<table>

<tr>
<th>Dokter</th>
<th>Poli</th>
<th>Hari</th>
<th>Jam</th>
</tr>

<?php while($d=mysqli_fetch_assoc($jadwal)){ ?>

<tr>
<td><?= $d['nm_dokter']; ?></td>
<td><?= $d['nm_poli']; ?></td>
<td><?= $d['hari_kerja']; ?></td>
<td><?= $d['jam_mulai']; ?> - <?= $d['jam_selesai']; ?></td>
</tr>

<?php } ?>

</table>

</div>

</section>

<!-- DATA PASIEN -->
<section id="pasien">

<div class="box">
<h2>Data Pasien</h2>

<table>

<tr>
<th>No RM</th>
<th>Nama</th>
<th>Layanan</th>
<th>Poli</th>
<th>Dokter</th>
<th>Tanggal</th>
</tr>

<?php while($p=mysqli_fetch_assoc($pasien)){ ?>

<tr>
<td><?= $p['no_rm']; ?></td>
<td><?= $p['nama']; ?></td>
<td><?= $p['layanan']; ?></td>
<td><?= $p['poli']; ?></td>
<td><?= $p['dokter']; ?></td>
<td><?= $p['tanggal']; ?></td>
</tr>

<?php } ?>

</table>

</div>

</section>

<!-- KONTAK -->
<section id="kontak">

<div class="box">
<h2>Kontak</h2>

<p>📍 Alamat: Rumah Sakit Anda</p>
<p>📞 Telepon: 08xxxxxxxxxx</p>
<p>✉️ Email: rs@gmail.com</p>

</div>

</section>

</body>
</html>
