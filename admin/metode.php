<?php
include 'header.php';
$host = "localhost";
$user = "root";
$password = "";
$database = "web_metode_knn";

$koneksi = mysqli_connect($host, $user, $password, $database);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

?>

<?php

if (isset($_GET['aksi'])) {
    if ($_GET['aksi'] == 'simpanhasil') {
        $nama_lengkap = $_POST['nama_lengkap'];
        $kategori = $_POST['kategori'];

        $query1 = "INSERT INTO tbl_hasil(nama_lengkap, kategori) VALUES
                ('" . $nama_lengkap . "', '" . $kategori . "')";

        $result1 = mysqli_query($koneksi, $query1);

        header("Location:hasil.php");
    }
}
?>

<div class="container">
    <div class="row">
        <ol class="breadcrumb">
            <h4>METODE</h4>
        </ol>
    </div>
    <div class="panel panel-container">
        <div class="bootstrap-table">
            <form action="metodeproses.php?proses=prosestambah" method="post">
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" class="form-control" placeholder="Nama Lengkap" required>
                </div>
                <div class="form-group">
                    <label>Usia</label>
                    <input type="number" name="usia" class="form-control" placeholder="Usia" required>
                </div>
                <div class="form-group">
                    <label>Jenis Kelamin</label>
                    <select name="jenis_kelamin" class="form-control">
                        <option value="0" selected>0</option>
                        <option value="1">1</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Frekuensi Makan</label>
                    <input type="number" name="frekuensi_makan" class="form-control" placeholder="Frekuensi Makan" required>
                </div>
                <div class="form-group">
                    <label>Durasi Tidur</label>
                    <input type="number" name="durasi_tidur" class="form-control" placeholder="Durasi Tidur" required>
                </div>
                <div class="form-group">
                    <label>Tingkat Stres</label>
                    <select name="tingkat_stres" class="form-control">
                        <option value="1" selected>1</option>
                        <option value="2">2</option>
                        <option value="3">3</option>
                        <option value="4">4</option>
                        <option value="5">5</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Riwayat Maag</label>
                    <select name="riwayat_maag" class="form-control">
                        <option value="0" selected>0</option>
                        <option value="1">1</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Konsumsi Kafein</label>
                    <input type="number" name="kafein" class="form-control" placeholder="Konsumsi Kafein" required>
                </div>
                <div class="form-group">
                    <label>Status Merokok</label>
                    <select name="merokok" class="form-control">
                        <option value="0" selected>0</option>
                        <option value="1">1</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Frekuensi Olahraga</label>
                    <input type="number" name="olahraga" class="form-control" placeholder="Frekuensi Olahraga" required>
                </div>
                <div class="modal-footer">
                    <input type="submit" class="btn btn-primary" name="proses" value="Proses Metode">
                </div>
            </form>
        </div>
    </div>
</div>
</form>
<hr>
<br>

<h4>Data Testing</h4>

<div class="table-responsive">
    <table class="table table-bordered">
        <thead>
            <tr>
                <th class="text-center">No</th>
                <th class="text-center">Nama Lengkap</th>
                <th class="text-center">Usia</th>
                <th class="text-center">Jenis Kelamin</th>
                <th class="text-center">Frekuensi Makan</th>
                <th class="text-center">Durasi Tidur</th>
                <th class="text-center">Tingkat Stres</th>
                <th class="text-center">Riwayat Maag</th>
                <th class="text-center">Konsumsi Kafein</th>
                <th class="text-center">Status Merokok</th>
                <th class="text-center">Frekuensi Olahraga</th>
                <th class="text-center">Kategori</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Mengambil data dari tabel tbl_testing
            $data = mysqli_query($koneksi, "SELECT * FROM tbl_testing");
            $no = 1;
            while ($a = mysqli_fetch_array($data)) {
            ?>
                <tr>
                    <td class="text-center"><?php echo $no++; ?></td>
                    <td><?php echo htmlspecialchars($a['nama_lengkap']); ?></td>
                    <td><?php echo htmlspecialchars($a['usia']); ?></td>
                    <td><?php echo htmlspecialchars($a['jenis_kelamin']); ?></td>
                    <td><?php echo htmlspecialchars($a['frekuensi_makan']); ?></td>
                    <td><?php echo htmlspecialchars($a['durasi_tidur']); ?></td>
                    <td><?php echo htmlspecialchars($a['tingkat_stres']); ?></td>
                    <td><?php echo htmlspecialchars($a['riwayat_maag']); ?></td>
                    <td><?php echo htmlspecialchars($a['kafein']); ?></td>
                    <td><?php echo htmlspecialchars($a['merokok']); ?></td>
                    <td><?php echo htmlspecialchars($a['olahraga']); ?></td>
                    <td class="text-center">
                        <?php
                        // Memeriksa apakah nilai kategori NULL atau kosong, jika ya tampilkan tanda tanya
                        echo htmlspecialchars($a['kategori'] !== NULL && $a['kategori'] !== '' ? $a['kategori'] : '?');
                        ?>
                    </td>

                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>
</div>
</div>
</div>
<br>




<h4>Euclidean Distance</h4>

<div class="table-responsive">
    <table class="table table-bordered">
        <thead>
            <tr>
                <th class="text-center">No</th>
                <th class="text-center">Nama Lengkap</th>
                <th class="text-center">Usia</th>
                <th class="text-center">Jenis Kelamin</th>
                <th class="text-center">Frekuensi Makan</th>
                <th class="text-center">Durasi Tidur</th>
                <th class="text-center">Tingkat Stres</th>
                <th class="text-center">Riwayat Maag</th>
                <th class="text-center">Konsumsi Kafein</th>
                <th class="text-center">Status Merokok</th>
                <th class="text-center">Frekuensi Olahraga</th>
                <th class="text-center">Distance</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Mengambil data testing
            $data_testing = mysqli_query($koneksi, "SELECT * FROM tbl_testing LIMIT 1");
            $testing = mysqli_fetch_array($data_testing);

            // Menghapus data lama di tabel tbl_alternatif
            mysqli_query($koneksi, "TRUNCATE TABLE tbl_alternatif");

            // Mengambil data training
            $data = mysqli_query($koneksi, "SELECT * FROM tbl_training ORDER BY kode_training ASC");
            $no = 1;

            while ($a = mysqli_fetch_array($data)) {
                $sum = 0.0;
                $nomor = $no++;
                $nama_lengkap = $a['nama_lengkap'];
                $usia = $a['usia'];
                $jenis_kelamin = $a['jenis_kelamin'];
                $frekuensi_makan = $a['frekuensi_makan'];
                $durasi_tidur = $a['durasi_tidur'];
                $tingkat_stres = $a['tingkat_stres'];
                $riwayat_maag = $a['riwayat_maag'];
                $kafein = $a['kafein'];
                $merokok = $a['merokok'];
                $olahraga = $a['olahraga'];
                $kategori = $a['kategori'];

                // Menghitung Euclidean Distance
                $sum += pow(($a['usia'] - $testing['usia']), 2);
                $sum += pow(($a['jenis_kelamin'] - $testing['jenis_kelamin']), 2);
                $sum += pow(($a['frekuensi_makan'] - $testing['frekuensi_makan']), 2);
                $sum += pow(($a['durasi_tidur'] - $testing['durasi_tidur']), 2);
                $sum += pow(($a['tingkat_stres'] - $testing['tingkat_stres']), 2);
                $sum += pow(($a['riwayat_maag'] - $testing['riwayat_maag']), 2);
                $sum += pow(($a['kafein'] - $testing['kafein']), 2);
                $sum += pow(($a['merokok'] - $testing['merokok']), 2);
                $sum += pow(($a['olahraga'] - $testing['olahraga']), 2);

                $distance = sqrt($sum);

                // Menyimpan hasil perhitungan ke tabel tbl_alternatif
                $kode_training = $a['kode_training'];
                $query_insert = "INSERT INTO tbl_alternatif (kode_training, nama_lengkap, distance, kategori) 
                VALUES ('$kode_training', '$nama_lengkap', '$distance', '$kategori')";
                mysqli_query($koneksi, $query_insert);

                echo "<tr>
                <td class='text-center'>$nomor</td>";
                echo "<td>$nama_lengkap</td>";
                echo "<td class='text-center'>$usia</td>";
                echo "<td class='text-center'>$jenis_kelamin</td>";
                echo "<td class='text-center'>$frekuensi_makan</td>";
                echo "<td class='text-center'>$durasi_tidur</td>";
                echo "<td class='text-center'>$tingkat_stres</td>";
                echo "<td class='text-center'>$riwayat_maag</td>";
                echo "<td class='text-center'>$kafein</td>";
                echo "<td class='text-center'>$merokok</td>";
                echo "<td class='text-center'>$olahraga</td>";
                echo "<td class='text-center'>" . number_format($distance, 4) . "</td>";
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>
</div>
<br>


<h4>Klasifikasi Nearest Neighbor</h4>

<div class="table-responsive">
    <table class="table table-bordered">
        <thead>
            <tr>
                <th class="text-center">No</th>
                <th class="text-center">Kode Training</th>
                <th class="text-center">Nama Lengkap</th>
                <th class="text-center">Distance</th>
                <th class="text-center">Ranking</th>
                <th class="text-center">Kategori</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Mengambil semua data dari tabel tbl_alternatif, urutkan berdasarkan distance ASC
            $data = mysqli_query($koneksi, "SELECT * FROM tbl_alternatif ORDER BY distance ASC");
            $no = 1;
            $ranking = 1;
            $counter = 0; // Inisialisasi penghitung untuk membatasi tampilan

            // Loop untuk menampilkan hanya 5 baris data
            while ($a = mysqli_fetch_array($data)) {
                if ($counter >= 5) break; // Hentikan loop setelah menampilkan 5 baris

                // Update ranking hanya sekali untuk setiap entri sesuai dengan urutan distance
                $update_query = "UPDATE tbl_alternatif SET ranking = '$ranking' WHERE kode_alternatif = '" . $a['kode_alternatif'] . "'";
                mysqli_query($koneksi, $update_query);

            ?>
                <tr>
                    <td class="text-center"><?php echo $no++; ?></td>
                    <td class="text-center"><?php echo htmlspecialchars($a['kode_training']); ?></td>
                    <td class="text-center"><?php echo htmlspecialchars($a['nama_lengkap']); ?></td>
                    <td class="text-center"><?php echo htmlspecialchars(number_format($a['distance'], 4)); ?></td>
                    <td class="text-center"><?php echo $ranking++; ?></td>
                    <td class="text-center"><?php echo htmlspecialchars($a['kategori']); ?></td>
                </tr>
            <?php
                $counter++;
            }
            ?>
        </tbody>
    </table>
</div>
<br>

<?php
$data = mysqli_query($koneksi, "SELECT * FROM tbl_testing ORDER BY nama_lengkap ASC");
$a = mysqli_fetch_assoc($data);
$nama_lengkap = $a['nama_lengkap'];

$query_kategori = mysqli_query($koneksi, "SELECT kategori, COUNT(*) as count 
                        FROM tbl_alternatif 
                        WHERE ranking BETWEEN 1 AND 7
                            AND kategori IN ('Risiko Maag', 'Tidak Beresiko')
                        GROUP BY kategori 
                        ORDER BY count DESC LIMIT 1");

$kategori_data = mysqli_fetch_assoc($query_kategori);
$hasil = $kategori_data['kategori'];

$query_counts = mysqli_query($koneksi, "SELECT kategori, COUNT(*) as count
                        FROM tbl_alternatif
                        WHERE ranking BETWEEN 1 AND 7
                            AND kategori IN ('Risiko Maag', 'Tidak Beresiko')
                        GROUP BY kategori");

$counts = [];
while ($row = mysqli_fetch_assoc($query_counts)) {
    $counts[$row['kategori']] = $row['count'];
}

$risiko_maag_count = isset($counts['Risiko Maag']) ? $counts['Risiko Maag'] : 0;
$tidak_beresiko_count = isset($counts['Tidak Beresiko']) ? $counts['Tidak Beresiko'] : 0;

if ($risiko_maag_count > $tidak_beresiko_count) {
    $hasil = 'RISIKO MAAG';
    $hasil1 = 'Kategori mayoritas (RISIKO MAAG) lebih banyak daripada mayoritas (TIDAK BERISIKO)';
} else {
    $hasil = 'TIDAK BERISIKO';
    $hasil1 = 'Kategori mayoritas (TIDAK BERISIKO) lebih banyak daripada mayoritas (RISIKO MAAG)';
}
?>

<h4>Kesimpulan</h4>
<div class="text-justify" style="padding: 20px; border: 1px solid;">
    <p>Hasil perhitungan ini mengambil 5 data terbaik secara ascending (K=5)
        yang menggunakan <b>Klasifikasi Nearest Neighbor (KNN)</b>.</p>
    <p>Adapun kesimpulan dari metode Klasifikasi Nearest Neighbor (KNN) adalah: <b><?php echo htmlspecialchars($hasil1); ?></b>, yakni
        RISIKO MAAG berjumlah <b><?php echo htmlspecialchars($risiko_maag_count); ?></b> dan
        TIDAK BERISIKO berjumlah <b><?php echo htmlspecialchars($tidak_beresiko_count); ?></b>.</p>
    <p>Sehingga dapat disimpulkan atas nama <b><?php echo htmlspecialchars($nama_lengkap); ?></b>
        keputusan hasilnya adalah:
        <b><?php echo htmlspecialchars($hasil); ?></b>, 
        yang menunjukkan bahwa <?php echo htmlspecialchars($hasil1); ?></p>
</div>
<br>

<?php
$query = "SELECT nama_lengkap FROM tbl_testing ORDER BY nama_lengkap";
$result = mysqli_query($koneksi, $query);

$row = mysqli_fetch_assoc($result);
$nama_lengkap = $row['nama_lengkap']; 
?>
<div style="text-align: right; margin-top: 20px; margin-right: 10px;">
    <form action="metode.php?aksi=simpanhasil" method="post" enctype="multipart/form-data">
        <input type="hidden" class="form-control" name="nama_lengkap" value="<?php echo $nama_lengkap; ?>"> <!-- Gunakan nama yang sudah diambil -->
        <input type="hidden" class="form-control" name="kategori" value="<?php echo $hasil; ?>">
        <input type="submit" class="btn btn-primary" name="proses" value="Simpan Hasil Analisa">
    </form>
</div>


<br>



</div>
</div>

</div>