<?php

error_reporting(E_ALL);
ini_set('display_errors',1);

/* ================= KONEKSI DATABASE ================= */

$host     = "localhost";
$user     = "root";
$password = "";
$database = "rs_dashboard";

$koneksi = mysqli_connect($host,$user,$password,$database);

if(!$koneksi){
    die("Koneksi database gagal : ".mysqli_connect_error());
}

/* ================= SIMPAN DATA ================= */

if(isset($_POST['simpan'])){

    $no_rm   = mysqli_real_escape_string($koneksi,$_POST['no_rm']);
    $nama    = mysqli_real_escape_string($koneksi,$_POST['nama']);
    $layanan = mysqli_real_escape_string($koneksi,$_POST['layanan']);
    $poli    = mysqli_real_escape_string($koneksi,$_POST['poli']);
    $dokter  = mysqli_real_escape_string($koneksi,$_POST['dokter']);
    $tanggal = mysqli_real_escape_string($koneksi,$_POST['tanggal']);

    $query = mysqli_query($koneksi,"
        INSERT INTO pasien
        (
            no_rm,
            nama,
            layanan,
            poli,
            dokter,
            tanggal
        )
        VALUES
        (
            '$no_rm',
            '$nama',
            '$layanan',
            '$poli',
            '$dokter',
            '$tanggal'
        )
    ");

    if($query){

        echo "
        <script>
        alert('Data berhasil disimpan');
        location='input_pasien.php';
        </script>";

    }else{

        echo "
        <script>
        alert('Gagal menyimpan data');
        </script>";

        echo mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Input Data Pasien</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:Arial, sans-serif;
    background:#f0f2f5;
}

.box{
    width:500px;
    margin:40px auto;
    background:white;
    padding:30px;
    border-radius:20px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

h2{
    text-align:center;
    margin-bottom:20px;
    color:#0b8457;
}

input,
select{
    width:100%;
    padding:14px;
    margin-top:12px;
    border:1px solid #ccc;
    border-radius:10px;
    font-size:16px;
}

button{
    width:100%;
    padding:14px;
    background:#0b8457;
    color:white;
    border:none;
    margin-top:20px;
    border-radius:10px;
    font-size:18px;
    cursor:pointer;
}

button:hover{
    background:#066645;
}

@media(max-width:600px){

.box{
    width:95%;
}

}

</style>

</head>

<body>

<div class="box">

<h2>Input Data Pasien</h2>

<form method="POST">

<input 
type="text" 
name="no_rm" 
placeholder="No RM"
required
>

<input 
type="text" 
name="nama" 
placeholder="Nama Pasien"
required
>

<select name="layanan" required>

<option value="">Pilih Layanan</option>

<option value="Rajal">Rajal</option>

<option value="Ranap">Ranap</option>

</select>

<input 
type="text" 
name="poli" 
placeholder="Poli"
>

<input 
type="text" 
name="dokter" 
placeholder="Dokter"
>

<input 
type="date" 
name="tanggal"
required
>

<button type="submit" name="simpan">

SIMPAN DATA

</button>

</form>

</div>

</body>
</html>
