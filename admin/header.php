<?php
session_start();
error_reporting(0);
include '../assets/conn/cek.php';
include '../assets/conn/config.php';
?>

<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Penerapan Metode KNN</title>
        <link rel="stylesheet" href="../assets/css/main.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    </head>
    <body>
        <header>
            <h1>Penerapan Metode KNN</h1>
            <h3>Prediksi Tingkat Resiko Terkena Penyakit Maag pada Mahasiswa Berdasarkan Pola Kehidupan</h3>
        </header>
        <nav class="navbar">
                <ul class="nav">
                    <li><a href="index.php"><i class="fas fa-home"></i> Home</a></li>
                    <li><a href="fitur.php"><i class="fas fa-list"></i> Fitur</a></li>
                    <li><a href="training.php"><i class="fas fa-tasks"></i> Data Training</a></li>
                    <li><a href="metode.php"><i class="fas fa-cogs"></i> Metode KNN</a></li>
                    <li><a href="hasil.php"><i class="fas fa-chart-bar"></i> Hasil Analisa</a></li>
                    <li><a href="grafik.php"><i class="fas fa-chart-line"></i> Hasil Grafik</a></li>
                    <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                </ul>
        </nav>
    </body>
</html>
