# Website Prediksi Risiko Penyakit Maag pada Mahasiswa Menggunakan Metode KNN

Aplikasi berbasis web yang menerapkan metode **K-Nearest Neighbor (KNN)** untuk memprediksi tingkat risiko terkena penyakit maag pada mahasiswa berdasarkan pola kehidupan sehari-hari.

## Deskripsi

Website ini dikembangkan untuk membantu proses klasifikasi tingkat risiko penyakit maag pada mahasiswa menggunakan algoritma K-Nearest Neighbor (KNN). Sistem menyediakan fitur pengelolaan data training, penerapan metode KNN, analisis hasil prediksi, serta visualisasi hasil klasifikasi.

## Fitur Utama

- **Login dan Registrasi**: Autentikasi pengguna untuk mengakses sistem.
- **Dashboard**: Halaman utama sistem.
- **Fitur**: Informasi dan fitur yang tersedia pada aplikasi.
- **Data Training**: Pengelolaan data yang digunakan dalam proses klasifikasi.
- **Metode KNN**: Penerapan algoritma K-Nearest Neighbor untuk klasifikasi.
- **Hasil Analisa**: Menampilkan hasil analisis klasifikasi risiko penyakit maag.
- **Hasil Grafik**: Visualisasi hasil analisis dalam bentuk grafik.

## Metode

**K-Nearest Neighbor (KNN)**

Metode KNN digunakan untuk mengklasifikasikan tingkat risiko penyakit maag berdasarkan kedekatan data yang diuji dengan sejumlah tetangga terdekat pada data training.

## Teknologi

- PHP
- HTML
- CSS
- JavaScript
- MySQL
- Bootstrap
- XAMPP

## Screenshots

### Halaman Login
<img src="https://github.com/putriiqlimaaa/website-KNN-Prediksi-Penyakit-Maag-Pada-Mahasiswa/blob/b86b97193246b11c202de4722d44201d61bee571/Halaman%20Login.png?raw=true" width="600">

### Dashboard Admin
<img src="https://github.com/putriiqlimaaa/website-KNN-Prediksi-Penyakit-Maag-Pada-Mahasiswa/blob/b86b97193246b11c202de4722d44201d61bee571/Home.png?raw=true" width="600">

## Instalasi dan Menjalankan Website

1. Clone repository:

   ```bash
   git clone https://github.com/putriiqlimaaa/website-KNN-Prediksi-Penyakit-Maag-Pada-Mahasiswa.git
   ```

2. Pindahkan folder project ke direktori `htdocs` pada XAMPP.

3. Jalankan Apache dan MySQL melalui XAMPP Control Panel.

4. Buka phpMyAdmin:

   ```text
   http://localhost/phpmyadmin
   ```

5. Buat database baru dan import file `web_metode_knn.sql`.

6. Sesuaikan konfigurasi database pada file `connection.php`.

7. Buka aplikasi melalui browser:

   ```text
   http://localhost/website-KNN-Prediksi-Penyakit-Maag-Pada-Mahasiswa/
   ```

## Struktur Project

```text
website-KNN-Prediksi-Penyakit-Maag-Pada-Mahasiswa/
├── admin/
├── assets/
│   └── css/
├── add.php
├── connection.php
├── index.php
├── login.php
├── login.jpg
├── register.php
├── register.png
├── web_metode_knn.sql
└── README.md
```


*Struktur direktori dapat berkembang sesuai penambahan fitur aplikasi.*

## Developer

**Putri Iqlima**

GitHub: https://github.com/putriiqlimaaa
