<?php
include 'header.php';
?>

<?php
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
            <h4>HASIL ANALISA</h4>
        </ol>
    </div>

    <div class="panel panel-container">
        <div class="bootstrap-table">
            <br>
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th class="text-center">No</th>
                            <th class="text-center">Nama Testing</th>
                            <th class="text-center">Kategori</th>
                            <th class="text-center">Opsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php

                        $data = mysqli_query($koneksi, "SELECT * FROM tbl_hasil ORDER BY kode_hasil ASC");
                        $no = 1;
                        while ($a = mysqli_fetch_array($data)) {
                        ?>
                            <tr>
                                <td class="text-center"><?php echo $no++; ?></td>
                                <td class="text-center"><?php echo htmlspecialchars($a['nama_lengkap']); ?></td>
                                <td class="text-center"><?php echo htmlspecialchars($a['kategori']); ?></td>

                                <td class="text-center">
                                    <a href="hasilproses.php?kode_hasil=<?php echo urlencode($a['kode_hasil']); ?>" class="btn btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?');">Hapus</a>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>

                </table>

            </div>

        </div>
    </div>

</div>