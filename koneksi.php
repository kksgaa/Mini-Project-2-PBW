<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'portofolio');

$koneksi = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if (!$koneksi) {
    die('<p style="color:red;font-family:sans-serif;padding:2rem;">
        ❌ Koneksi database gagal: ' . mysqli_connect_error() . '
    </p>');
}

mysqli_set_charset($koneksi, 'utf8mb4');
?>
