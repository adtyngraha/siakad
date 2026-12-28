<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$pesan = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nisn = mysqli_real_escape_string($koneksi, $_POST['nisn']);
    $nis = mysqli_real_escape_string($koneksi, $_POST['nis']);
    $nama_lengkap = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
    $jenis_kelamin = mysqli_real_escape_string($koneksi, $_POST['jenis_kelamin']);
    $tempat_lahir = mysqli_real_escape_string($koneksi, $_POST['tempat_lahir']);
    $tgl_lahir = mysqli_real_escape_string($koneksi, $_POST['tgl_lahir']);
    $alamat_jalan = mysqli_real_escape_string($koneksi, $_POST['alamat_jalan']);
    $nama_ayah = mysqli_real_escape_string($koneksi, $_POST['nama_ayah']);
    $nama_ibu = mysqli_real_escape_string($koneksi, $_POST['nama_ibu']);
    $no_hp_ortu = mysqli_real_escape_string($koneksi, $_POST['no_hp_ortu']);
    $alat_transportasi = mysqli_real_escape_string($koneksi, $_POST['alat_transportasi']);

    $query = "INSERT INTO m_siswa (nisn, nis, nama_lengkap, jenis_kelamin, tempat_lahir, tgl_lahir, alamat_jalan, nama_ayah, nama_ibu, no_hp_ortu, alat_transportasi)
              VALUES ('$nisn', '$nis', '$nama_lengkap', '$jenis_kelamin', '$tempat_lahir', '$tgl_lahir', '$alamat_jalan', '$nama_ayah', '$nama_ibu', '$no_hp_ortu', '$alat_transportasi')";

    if (mysqli_query($koneksi, $query)) {
        header("Location: siswa.php");
        exit();
    } else {
        $pesan = "Gagal menambah data: " . mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Data Mahasiswa</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f7f6; margin: 0; padding: 20px; color: #333; }
        .container { max-width: 800px; margin: 0 auto; background: #fff; padding: 20px; border-radius: 5px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); border: 1px solid #ddd; }
        h2 { color: #7c53c9; border-bottom: 2px solid #eee; padding-bottom: 10px; margin-bottom: 20px; }
        .form-group { margin-bottom: 15px; display: flex; flex-direction: column; }
        label { font-weight: bold; margin-bottom: 5px; font-size: 14px; }
        input, select, textarea { padding: 10px; border: 1px solid #ccc; border-radius: 4px; font-size: 14px; }
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
        .btn { padding: 10px 15px; color: white; border: none; border-radius: 4px; cursor: pointer; text-decoration: none; display: inline-block; }
        .btn-save { background-color: #18ec3b; }
        .btn-save:hover { background-color: #2fe821; }
        .btn-back { background-color: #6c757d; }
        .pesan-error { background: #fee2e2; color: #dc2626; padding: 10px; margin-bottom: 15px; border-radius: 4px; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Tambah Data Siswa / Mahasiswa</h2>

        <?php if($pesan != '') echo "<div class='pesan-error'>$pesan</div>"; ?>

        <form method="POST" action="">
            <div class="grid-2">
                <div class="form-group">
                    <label>NISN</label>
                    <input type="text" name="nisn" maxlength="10" required>
                </div>
                <div class="form-group">
                    <label>NIS</label>
                    <input type="text" name="nis" required>
                </div>
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" required>
                </div>
                <div class="form-group">
                    <label>Jenis Kelamin</label>
                    <select name="jenis_kelamin" required>
                        <option value="">-- Pilih --</option>
                        <option value="L">Laki-Laki</option>
                        <option value="P">Perempuan</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Tempat Lahir</label>
                    <input type="text" name="tempat_lahir">
                </div>
                <div class="form-group">
                    <label>Tanggal Lahir</label>
                    <input type="date" name="tgl_lahir">
                </div>
            </div>

            <div class="form-group">
                <label>Alamat Jalan</label>
                <textarea name="alamat_jalan" rows="3"></textarea>
            </div>

            <h3 style="margin-top: 20px; color: #555;">Data Orang Tua & Lainnya</h3>
            <div class="grid-2">
                <div class="form-group">
                    <label>Nama Ayah</label>
                    <input type="text" name="nama_ayah">
                </div>
                <div class="form-group">
                    <label>Nama Ibu</label>
                    <input type="text" name="nama_ibu">
                </div>
                <div class="form-group">
                    <label>No HP Orang Tua</label>
                    <input type="text" name="no_hp_ortu">
                </div>
                <div class="form-group">
                    <label>Alat Transportasi</label>
                    <select name="alat_transportasi">
                        <option value="">-- Pilih --</option>
                        <option value="Jalan Kaki">Jalan Kaki</option>
                        <option value="Motor">Motor</option>
                        <option value="Mobil">Mobil</option>
                        <option value="Angkutan Umum">Angkutan Umum</option>
                        <option value="Jemputan">Jemputan</option>
                    </select>
                </div>
            </div>

            <div style="margin-top: 20px;">
                <button type="submit" class="btn btn-save">Simpan Data</button>
                <a href="siswa.php" class="btn btn-back">Batal</a>
            </div>
        </form>
    </div>
</body>
</html>