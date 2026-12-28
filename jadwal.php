<?php
session_start();
include 'koneksi.php';
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
$query = "SELECT id_jadwal, id_kelas, id_mapel, id_guru, hari, jam_mulai, jam_selesai FROM t_jadwal ORDER BY id_jadwal DESC";
$result = mysqli_query($koneksi, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Jadwal - SIAKAD</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f7f6;
            color: #333;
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
            max-width: 900px;
            margin: 30px auto;
            background: #fff;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        .header-title {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        .header-title h2 {
            font-size: 24px;
        }
        .btn {
            text-decoration: none;
            padding: 8px 12px;
            border-radius: 4px;
            color: white;
            font-size: 14px;
            display: inline-block;
        }
        .btn-add {
            background-color: #7c53c9;
        }
        .btn-add:hover {
            background-color: #6b46c1;
        }
        .btn-edit {
            background-color: #f59e0b;
        }
        .btn-delete {
            background-color: #ef4444;
        }
        .btn-delete:hover {
            background-color: #ef4444;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th, td {
            padding: 12px;
            text-align: left;
        }
        th {
            background-color: #f8f9fa;
            color: #555;
        }
        tr:hover {
            background-color: #f1f1f1;
        }
        .text-center {
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h2>Sistem Informasi Akademik</h2>
        <a href="keluar.php" class="btn-logout">Keluar</a>
    </div>
    <main class="container">
        <div class="header-title">
            <h2>Data Jadwal</h2>
            <a href="tambah_jadwal.php" class="btn btn-add">Tambah Jadwal</a>
        </div>
        <table>
            <thead>
                <tr>
                    <th class="text-center" style="width: 50px;">No</th>
                    <th class="text-center">Hari</th>
                    <th class="text-center">Jam</th>
                    <th class="text-center">ID Kelas</th>
                    <th class="text-center">ID Mapel</th>
                    <th class="text-center">ID Guru</th>
                    <th class="text-center" style="width: 150px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                ?>
                <tr>
                    <td class="text-center"><?php echo $no++; ?></td>
                    <td class="text-center"><?php echo htmlspecialchars($row['hari']); ?></td>
                    <td class="text-center"><?php echo htmlspecialchars($row['jam_mulai']) . ' - ' . htmlspecialchars($row['jam_selesai']); ?></td>
                    <td class="text-center"><?php echo htmlspecialchars($row['id_kelas']); ?></td>
                    <td class="text-center"><?php echo htmlspecialchars($row['id_mapel']); ?></td>
                    <td class="text-center"><?php echo htmlspecialchars($row['id_guru']); ?></td>
                    <td class="text-center">
                        <a href="edit_jadwal.php?id=<?php echo $row['id_jadwal']; ?>" class="btn btn-edit">Edit</a>
                        <a href="hapus_jadwal.php?id=<?php echo $row['id_jadwal']; ?>" onclick="return confirm('Yakin ingin hapus?')" class="btn btn-delete">Hapus</a>
                    </td>
                </tr>
                <?php
                    }
                } else {
                ?>
                <tr>
                    <td colspan="7" class="text-center" style="padding: 20px; color: #888;">Belum ada data jadwal.</td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </main>
</body>
</html>