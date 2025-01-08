<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "web_metode_knn";

$koneksi = mysqli_connect($host, $user, $password, $database);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

include 'header.php';

if (isset($_GET['aksi'])) {
    if ($_GET['aksi'] == 'tambah') { ?>
        <div class="container">
            <div class="row">
                <ol class="breadcrumb">
                    <h4>DATA TRAINING / TAMBAH DATA</h4>
                </ol>
            </div>
            <div class="panel panel-container">
                <div class="bootstrap-table">
                    <form action="trainingproses.php?proses=prosestambah" method="post">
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
                        <div class="form-group">
                            <label>Kategori</label>
                            <select name="kategori" class="form-control">
                                <option value="Risiko Maag" selected>Resiko Maag</option>
                                <option value="Tidak Beresiko">Tidak Beresiko</option>
                            </select>
                        </div>
                        <div class="modal-footer">
                            <a href="training.php" class="btn btn-primary">Kembali</a>
                            <input type="submit" class="btn btn-success" value="Simpan">
                        </div>
                    </form>
                </div>
            </div>
        </div>
    <?php
    } elseif ($_GET['aksi'] == 'ubah') {
    ?>
        <div class="container">
            <div class="row">
                <ol class="breadcrumb">
                    <h4>TRAINING / UBAH DATA</h4>
                </ol>
            </div>
            <div class="panel panel-container">
                <div class="bootstrap-table">
                    <?php
                    $data = mysqli_query($koneksi, "SELECT * FROM tbl_training WHERE kode_training='$_GET[kode_training]'");
                    while ($a = mysqli_fetch_array($data)) {
                    ?>
                        <form action="trainingproses.php?proses=prosesubah&kode_training=<?php echo $a['kode_training']; ?>" method="post">
                            <div class="form-group">
                                <label>Nama Lengkap</label>
                                <input type="text" name="nama_lengkap" class="form-control" value="<?php echo $a['nama_lengkap']; ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Usia</label>
                                <input type="number" name="usia" class="form-control" value="<?php echo $a['usia']; ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Jenis Kelamin</label>
                                <select name="jenis_kelamin" class="form-control">
                                    <option value="0" <?php echo $a['jenis_kelamin'] == '0' ? 'selected' : ''; ?>>0</option>
                                    <option value="1" <?php echo $a['jenis_kelamin'] == '1' ? 'selected' : ''; ?>>1</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Frekuensi Makan</label>
                                <input type="number" name="frekuensi_makan" class="form-control" value="<?php echo $a['frekuensi_makan']; ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Durasi Tidur</label>
                                <input type="number" name="durasi_tidur" class="form-control" value="<?php echo $a['durasi_tidur']; ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Tingkat Stres</label>
                                <select name="tingkat_stres" class="form-control">
                                    <option value="1" <?php echo $a['tingkat_stres'] == '1' ? 'selected' : ''; ?>>1</option>
                                    <option value="2" <?php echo $a['tingkat_stres'] == '2' ? 'selected' : ''; ?>>2</option>
                                    <option value="3" <?php echo $a['tingkat_stres'] == '3' ? 'selected' : ''; ?>>3</option>
                                    <option value="4" <?php echo $a['tingkat_stres'] == '4' ? 'selected' : ''; ?>>4</option>
                                    <option value="5" <?php echo $a['tingkat_stres'] == '5' ? 'selected' : ''; ?>>5</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Riwayat Maag</label>
                                <select name="riwayat_maag" class="form-control">
                                    <option value="0" <?php echo $a['riwayat_maag'] == '0' ? 'selected' : ''; ?>>0</option>
                                    <option value="1" <?php echo $a['riwayat_maag'] == '1' ? 'selected' : ''; ?>>1</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Konsumsi Kafein</label>
                                <input type="number" name="kafein" class="form-control" value="<?php echo $a['kafein']; ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Status Merokok</label>
                                <select name="merokok" class="form-control">
                                    <option value="0" <?php echo $a['merokok'] == '0' ? 'selected' : ''; ?>>0</option>
                                    <option value="1" <?php echo $a['merokok'] == '1' ? 'selected' : ''; ?>>1</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Frekuensi Olahraga</label>
                                <input type="number" name="olahraga" class="form-control" value="<?php echo $a['olahraga']; ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Kategori</label>
                                <select name="kategori" class="form-control">
                                    <option value="Risiko Maag" <?php echo $a['kategori'] == 'Risiko Maag' ? 'selected' : ''; ?>>Risiko Maag</option>
                                    <option value="Tidak Beresiko" <?php echo $a['kategori'] == 'Tidak Beresiko' ? 'selected' : ''; ?>>Tidak Beresiko</option>
                                </select>
                            </div>
                            <div class="modal-footer">
                                <a href="training.php" class="btn btn-primary">Kembali</a>
                                <input type="submit" class="btn btn-success" value="Ubah">
                            </div>
                        </form>
                    <?php
                    }
                    ?>
                </div>
            </div>
        </div>
<?php
    }
}
?>