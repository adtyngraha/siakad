<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
$username = $_SESSION['username'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - SIAKAD</title>
    <style>
        body {
            font-family: sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .navbar {
            background-color: #007BFF;
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .navbar h2 {
            margin: 0;
            font-size: 20px;
        }
        .btn-logout {
            background-color: #dc3545;
            color: white;
            text-decoration: none;
            padding: 8px 15px;
            border-radius: 3px;
            font-size: 14px;
        }
        .btn-logout:hover {
            background-color: #c82333;
        }
        .container {
            max-width: 800px;
            margin: 30px auto;
            background: #fff;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        .menu-list {
            list-style: none;
            padding: 0;
        }
        .menu-list li {
            margin-bottom: 10px;
        }
        .menu-list a {
            text-decoration: none;
            color: #007BFF;
        }
        .menu-list a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h2>Sistem Informasi Akademik</h2>
        <a href="keluar.php" class="btn-logout">Keluar</a>
    </div>
    <div class="container">
        <h3>Selamat datang, <?php echo htmlspecialchars($username); ?>!</h3>
        <p>Ini adalah halaman dashboard utama. Anda telah berhasil masuk ke dalam sistem.</p>
        
        <hr style="border: 0; border-top: 1px solid #eee; margin: 20px 0;">
        
        <h4>Menu Pintasan:</h4>
        <ul class="menu-list">
            <li><a href="siswa.php">Data Master Siswa</a></li>
            <li><a href="guru.php">Data Master Pegawai (Guru)</a></li>
            <li><a href="jadwal.php">Jadwal Pelajaran</a></li>
            <li><a href="#">Input Nilai Akademik</a></li>
        </ul>
    </div>
</body>
</html>