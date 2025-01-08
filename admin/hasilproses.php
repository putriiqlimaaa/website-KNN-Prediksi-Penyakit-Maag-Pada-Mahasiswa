<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "web_metode_knn";

$koneksi = mysqli_connect($host, $user, $password, $database);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

$kode_hasil = $_GET['kode_hasil'];

$query = "DELETE FROM tbl_hasil WHERE kode_hasil='$kode_hasil'";
mysqli_query($koneksi, $query);
header("Location: hasil.php");
