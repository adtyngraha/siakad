<?php
// Nilai default hanya untuk pengembangan lokal (Laragon/XAMPP).
// Di server, atur lewat environment variable.
$host = getenv('DB_HOST') ?: "localhost";
$username = getenv('DB_USER') ?: "root";
$password = getenv('DB_PASS') ?: "";
$database = getenv('DB_NAME') ?: "siakad";
$koneksi = mysqli_connect ($host, $username, $password, $database);

// if(!$koneksi){
//     echo "Koneksi Gagal";
//     exit;
// }

// else{
//     echo "Koneksi Berhasil";
// }
// echo "<br> membuka database ... ";
?>