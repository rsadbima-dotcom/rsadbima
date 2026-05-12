<?php
include "koneksi.php";

$query = mysqli_query($koneksi,"
    SELECT 
        kd_dokter,
        nm_dokter,
        jk,
        no_telp
    FROM dokter
    WHERE status='1'
    ORDER BY nm_dokter ASC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Dokter</title>

    <style>
        body{
            font-family:Arial;
            background:#f4f6f9;
            padding:20px;
        }

        table{
            width:100%;
            border-collapse:collapse;
            background:white;
        }

        th{
            background:#0d6efd;
            color:white;
            padding:12px;
        }

        td{
            padding:10px;
            border-bottom:1px solid #ddd;
        }
    </style>
</head>
<body>

<h2>Data Dokter SIMRS Khanza</h2>

<table>
    <tr>
        <th>Kode</th>
        <th>Nama Dokter</th>
        <th>JK</th>
        <th>No Telepon</th>
    </tr>

    <?php while($d=mysqli_fetch_assoc($query)){ ?>

    <tr>
        <td><?= $d['kd_dokter']; ?></td>
        <td><?= $d['nm_dokter']; ?></td>
        <td><?= $d['jk']; ?></td>
        <td><?= $d['no_telp']; ?></td>
    </tr>

    <?php } ?>

</table>

</body>
</html>
