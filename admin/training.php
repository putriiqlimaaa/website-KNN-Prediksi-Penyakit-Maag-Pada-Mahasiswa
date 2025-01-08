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

<div class="container">
    <div class="row">
        <ol class="breadcrumb">
            <h4>Data Training </h4>
        </ol>
    </div>

    <div class="panel panel-container">
        <div class="bootstrap-table">

            <a href="trainingaksi.php?aksi=tambah" class="btn btn-primary">+ Tambah Data</a>
            <hr>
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
                            <th class="text-center">Opsi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php

                        $data = mysqli_query($koneksi, "SELECT * FROM tbl_training");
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
                                <td><?php echo htmlspecialchars($a['kategori']); ?></td>
                            
                                <td class="text-center" style="display: flex; flex-direction: column; gap: 10px;">
                                    <a href="trainingaksi.php?kode_training=<?php echo urlencode($a['kode_training']); ?>&aksi=ubah" class="btn btn-success">Ubah</a>
                                    <a href="trainingproses.php?kode_training=<?php echo urlencode($a['kode_training']); ?>&proses=proseshapus" class="btn btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?');">Hapus</a>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>

                    
                </table>
            </div>
        </div>
    </div>
</div>
