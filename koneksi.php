<?php

error_reporting(E_ALL);
ini_set('display_errors',1);

$host     = "localhost";
$user     = "root";
$password = "";
$database = "sik_kompare_new";

$koneksi = mysqli_connect($host,$user,$password,$database);

if(!$koneksi){
    die("Koneksi database gagal : ".mysqli_connect_error());
}

mysqli_set_charset($koneksi,"utf8");
?>
