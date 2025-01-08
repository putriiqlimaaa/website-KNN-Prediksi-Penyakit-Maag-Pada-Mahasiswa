<?php
include 'header.php';
// Koneksi ke database
$koneksi = mysqli_connect("localhost", "root", "", "web_metode_knn");

// Mengecek koneksi
if (mysqli_connect_errno()) {
    echo "Koneksi gagal: " . mysqli_connect_error();
}

// Ambil data dari tabel training
$training_data = [];
$data_training = mysqli_query($koneksi, "SELECT usia, jenis_kelamin, frekuensi_makan, durasi_tidur, tingkat_stres, riwayat_maag, kafein, merokok, olahraga FROM tbl_training");
if (!$data_training) {
    die("Query gagal: " . mysqli_error($koneksi));
}
while ($row = mysqli_fetch_assoc($data_training)) {
    $training_data[] = $row;
}

// Ambil data dari tabel testing
$testing_data = [];
$data_testing = mysqli_query($koneksi, "SELECT usia, jenis_kelamin, frekuensi_makan, durasi_tidur, tingkat_stres, riwayat_maag, kafein, merokok, olahraga FROM tbl_testing");
if (!$data_testing) {
    die("Query gagal: " . mysqli_error($koneksi));
}
while ($row = mysqli_fetch_assoc($data_testing)) {
    $testing_data[] = $row;
}
?>

<div class="container">
    <div class="row">
        <ol class="breadcrumb">
            <h4>Grafik</h4>
        </ol>
    </div>

    <div class="panel panel-container">
        <div class="bootstrap-table">
            <center>
                <h3>Grafik Penyebaran Data Training dan Testing</h3>
            <!-- Tempat untuk menampilkan grafik -->
            <div style="width: 80%; height: 400px; margin: auto;">
                <canvas id="myChart"></canvas>
            </div>
            </center>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    // Data untuk grafik
    var trainingData = <?php echo json_encode($training_data); ?>;
    var testingData = <?php echo json_encode($testing_data); ?>;

    // Membuat data untuk scatter plot
    var trainingScatterData = trainingData.map(function(data, index) {
        return {
            x: index + 1,
            y: data.usia,
            jenis_kelamin: data.jenis_kelamin,
            frekuensi_makan: data.frekuensi_makan,
            durasi_tidur: data.durasi_tidur,
            tingkat_stres: data.tingkat_stres,
            riwayat_maag: data.riwayat_maag,
            kafein: data.kafein,
            merokok: data.merokok,
            olahraga: data.olahraga
        };
    });

    var testingScatterData = testingData.map(function(data, index) {
        return {
            x: index + 1,
            y: data.usia,
            jenis_kelamin: data.jenis_kelamin,
            frekuensi_makan: data.frekuensi_makan,
            durasi_tidur: data.durasi_tidur,
            tingkat_stres: data.tingkat_stres,
            riwayat_maag: data.riwayat_maag,
            kafein: data.kafein,
            merokok: data.merokok,
            olahraga: data.olahraga
        };
    });

    // Membuat grafik scatter plot
    var ctx = document.getElementById('myChart').getContext('2d');
    var myChart = new Chart(ctx, {
        type: 'scatter', // Menggunakan scatter plot
        data: {
            datasets: [{
                    label: 'Data Training',
                    data: trainingScatterData,
                    backgroundColor: 'rgba(255, 99, 132, 1)', // Warna titik data training
                    borderColor: 'rgba(255, 99, 132, 1)',
                    borderWidth: 1,
                    pointRadius: 5 // Ukuran titik data training
                },
                {
                    label: 'Data Testing',
                    data: testingScatterData,
                    backgroundColor: 'rgba(54, 162, 235, 1)', // Warna titik data testing
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1,
                    pointRadius: 5 // Ukuran titik data testing
                }
            ]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'top',
                },
                tooltip: {
                    callbacks: {
                        // Menampilkan data tambahan di tooltip
                        label: function(tooltipItem) {
                            var dataPoint = tooltipItem.raw;
                            return 'Usia: ' + dataPoint.y +
                                '\nJenis Kelamin: ' + dataPoint.jenis_kelamin +
                                '\nFrekuensi Makan: ' + dataPoint.frekuensi_makan +
                                '\nDurasi Tidur: ' + dataPoint.durasi_tidur +
                                '\nTingkat Stres: ' + dataPoint.tingkat_stres +
                                '\nRiwayat Maag: ' + dataPoint.riwayat_maag +
                                '\nKafein: ' + dataPoint.kafein +
                                '\nMerokok: ' + dataPoint.merokok +
                                '\nOlahraga: ' + dataPoint.olahraga;
                        }
                    }
                }
            },
            scales: {
                x: {
                    title: {
                        display: true,
                        text: 'Indeks Data'
                    }
                },
                y: {
                    title: {
                        display: true,
                        text: 'Usia'
                    }
                }
            }
        }
    });
</script>