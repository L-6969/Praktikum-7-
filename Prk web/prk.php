<?php 
require_once 'konfigurasi.php'?>
<html>
<head>
    <title><?php echo NAMA_SITUS; ?> - halaman utama </title>
</head>
<body>
    <h1>Selamat datang di <?php echo NAMA_SITUS ?></h1>
    <?php include 'menu.php' ;?>
    <h2>Konten Halaman Utama</h2>
    <p>ini adalah latihan untuk menggabungkan file menggunakan require dan include</p>
    <br>
    <footer>
        <hr>
        <p>hak cipta &copy; <?php echo TAHUN_COPYRIGHT; ?> - <?php echo NAMA_SITUS; ?></p>
    </footer>
</body>
</html>