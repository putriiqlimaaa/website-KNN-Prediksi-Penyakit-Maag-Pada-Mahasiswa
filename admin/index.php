<?php
include 'header.php';
?>

<div class="container">
    <div class="row">
        <ol class="breadcrumb">
            <h4>HOME</h4>
        </ol>
    </div>

    <div class="panel panel-container">
        <div class="bootstrap-table">
            <center>
                <h3>SELAMAT DATANG DI WEBSITE PENERAPAN METODE KNN</h3>
                <br>
                <img src="knn.jpg" alt="Euclidean Distance Formula" style="max-width: 50%; height: auto;">
            </center>
            <p>
                <strong>Apa itu Metode KNN?</strong><br><br>
                Metode KNN merupakan metode klasifikasi yang bekerja dengan mengambil sejumlah K data terdekat (tetangganya) sebagai acuan untuk menentukan kelas dari data baru.
                Metode ini mengklasifikasikan data berdasarkan similarity atau kemiripan atau kedekatannya terhadap data lainnya.<br><br>
                Dalam K-Nearest Neighbor, data point yang berada berdekatan disebut “neighbor” atau “tetangga”.
            </p>
            <p>
                <strong>Cara Kerja Metode KNN:</strong><br><br>
                Secara umum, cara kerja algoritma KNN adalah sebagai berikut:
            <ol>
                <li>Tentukan jumlah tetangga (K) yang akan digunakan untuk pertimbangan penentuan kelas.</li>
                <li>Hitung jarak dari data baru ke masing-masing data point di dataset.</li>
                <li>Ambil sejumlah K data dengan jarak terdekat, kemudian tentukan kelas dari data baru tersebut.</li>
            </ol>
            </p>
            <p>
                <strong>Rumus KNN:</strong><br><br>
                Rumus untuk menghitung jarak antara dua titik data menggunakan <b> Euclidean Distance</b> adalah sebagai berikut :<br><br>
                <center><code>Euclidean Distance = √(∑(xi - yi)²)</code></center><br><br>
                Di mana:<br>
            <ul>
                <li><strong>xi</strong> dan <strong>yi</strong> adalah nilai dari titik data yang dibandingkan pada setiap dimensi (misalnya, fitur dari dataset),</li>
                <li><strong>∑</strong> adalah simbol untuk penjumlahan dari semua dimensi,</li>
                <li>Dan <strong>√</strong> adalah simbol untuk akar kuadrat.</li>
            </ul>

            </p>
        </div>
    </div>
</div>