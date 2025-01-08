<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "web_metode_knn";

$koneksi = mysqli_connect($host, $user, $password, $database);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

if (isset($_GET['proses'])) {
    if ($_GET['proses'] == 'prosestambah') {
        
        $nama_lengkap = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
        $usia = mysqli_real_escape_string($koneksi, $_POST['usia']);
        $jenis_kelamin = mysqli_real_escape_string($koneksi, $_POST['jenis_kelamin']);
        $frekuensi_makan = mysqli_real_escape_string($koneksi, $_POST['frekuensi_makan']);
        $durasi_tidur = mysqli_real_escape_string($koneksi, $_POST['durasi_tidur']);
        $tingkat_stres = mysqli_real_escape_string($koneksi, $_POST['tingkat_stres']);
        $riwayat_maag = mysqli_real_escape_string($koneksi, $_POST['riwayat_maag']);
        $kafein = mysqli_real_escape_string($koneksi, $_POST['kafein']);
        $merokok = mysqli_real_escape_string($koneksi, $_POST['merokok']);
        $olahraga = mysqli_real_escape_string($koneksi, $_POST['olahraga']);
        $kategori = mysqli_real_escape_string($koneksi, $_POST['kategori']);
        
        $query = "INSERT INTO tbl_training (nama_lengkap, usia, jenis_kelamin, frekuensi_makan, durasi_tidur, tingkat_stres, riwayat_maag, kafein, merokok, olahraga, kategori) 
                  VALUES ('$nama_lengkap', '$usia', '$jenis_kelamin', '$frekuensi_makan', '$durasi_tidur', '$tingkat_stres', '$riwayat_maag', '$kafein', '$merokok', '$olahraga', '$kategori')";
        
        if (mysqli_query($koneksi, $query)) {
            header("Location: training.php");
        } 
    }
    
    elseif ($_GET['proses'] == 'prosesubah' && isset($_GET['kode_training'])) {
        $kode_training = mysqli_real_escape_string($koneksi, $_GET['kode_training']);
        $nama_lengkap = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
        $usia = mysqli_real_escape_string($koneksi, $_POST['usia']);
        $jenis_kelamin = mysqli_real_escape_string($koneksi, $_POST['jenis_kelamin']);
        $frekuensi_makan = mysqli_real_escape_string($koneksi, $_POST['frekuensi_makan']);
        $durasi_tidur = mysqli_real_escape_string($koneksi, $_POST['durasi_tidur']);
        $tingkat_stres = mysqli_real_escape_string($koneksi, $_POST['tingkat_stres']);
        $riwayat_maag = mysqli_real_escape_string($koneksi, $_POST['riwayat_maag']);
        $kafein = mysqli_real_escape_string($koneksi, $_POST['kafein']);
        $merokok = mysqli_real_escape_string($koneksi, $_POST['merokok']);
        $olahraga = mysqli_real_escape_string($koneksi, $_POST['olahraga']);
        $kategori = mysqli_real_escape_string($koneksi, $_POST['kategori']);
        
        $query = "UPDATE tbl_training 
                  SET nama_lengkap = '$nama_lengkap', usia = '$usia', jenis_kelamin = '$jenis_kelamin', 
                  frekuensi_makan = '$frekuensi_makan', durasi_tidur = '$durasi_tidur', tingkat_stres = '$tingkat_stres',
                  riwayat_maag = '$riwayat_maag', kafein = '$kafein', merokok = '$merokok', 
                  olahraga = '$olahraga', kategori = '$kategori'
                  WHERE kode_training = '$kode_training'";
        
        if (mysqli_query($koneksi, $query)) {
            header("Location: training.php");
        }
    } 
    
    elseif ($_GET['proses'] == 'proseshapus' && isset($_GET['kode_training'])) {
        $kode_training = mysqli_real_escape_string($koneksi, $_GET['kode_training']);
        
        $query = "DELETE FROM tbl_training WHERE kode_training = '$kode_training'";
        
        if (mysqli_query($koneksi, $query)) {
            header("Location: training.php");
        }
    }
}
?>
