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
        $kategori = ''; 

        // Hapus semua data dalam tabel tbl_testing sebelum memasukkan data baru
        $delete_query = "DELETE FROM tbl_testing";
        if (mysqli_query($koneksi, $delete_query)) {
            echo "Semua data lama berhasil dihapus.<br>";
        } else {
            echo "Error menghapus data lama: " . mysqli_error($koneksi) . "<br>";
        }

        // Masukkan data baru
        $insert_query = "INSERT INTO tbl_testing (nama_lengkap, usia, jenis_kelamin, frekuensi_makan, durasi_tidur, tingkat_stres, riwayat_maag, kafein, merokok, olahraga, kategori) 
                  VALUES ('$nama_lengkap', '$usia', '$jenis_kelamin', '$frekuensi_makan', '$durasi_tidur', '$tingkat_stres', '$riwayat_maag', '$kafein', '$merokok', '$olahraga', '$kategori')";
        if (mysqli_query($koneksi, $insert_query)) {
            echo "Data baru berhasil disimpan.<br>"; 
            header("Location: metode.php");
        } else {
            echo "Error menyimpan data: " . mysqli_error($koneksi);
        }
    }
}
?>
