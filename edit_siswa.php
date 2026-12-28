<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header("Location: siswa.php");
    exit();
}

$pesan = '';

// Ambil data siswa
$query_get = "SELECT * FROM m_siswa WHERE id_siswa = $id";
$result    = mysqli_query($koneksi, $query_get);
if (!$result || mysqli_num_rows($result) == 0) {
    header("Location: siswa.php");
    exit();
}
$siswa = mysqli_fetch_assoc($result);

// Proses simpan
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nisn             = mysqli_real_escape_string($koneksi, trim($_POST['nisn']));
    $nis              = mysqli_real_escape_string($koneksi, trim($_POST['nis']));
    $nama_lengkap     = mysqli_real_escape_string($koneksi, trim($_POST['nama_lengkap']));
    $jenis_kelamin    = mysqli_real_escape_string($koneksi, $_POST['jenis_kelamin']);
    $tempat_lahir     = mysqli_real_escape_string($koneksi, trim($_POST['tempat_lahir']));
    $tgl_lahir        = mysqli_real_escape_string($koneksi, $_POST['tgl_lahir']);
    $alamat_jalan     = mysqli_real_escape_string($koneksi, trim($_POST['alamat_jalan']));
    $nama_ayah        = mysqli_real_escape_string($koneksi, trim($_POST['nama_ayah']));
    $nama_ibu         = mysqli_real_escape_string($koneksi, trim($_POST['nama_ibu']));
    $no_hp_ortu       = mysqli_real_escape_string($koneksi, trim($_POST['no_hp_ortu']));
    $alat_transportasi = mysqli_real_escape_string($koneksi, $_POST['alat_transportasi']);

    if (empty($nisn) || empty($nis) || empty($nama_lengkap) || empty($jenis_kelamin)) {
        $pesan = "Kolom NISN, NIS, Nama Lengkap, dan Jenis Kelamin wajib diisi.";
    } else {
        $query_update = "UPDATE m_siswa SET
            nisn='$nisn', nis='$nis', nama_lengkap='$nama_lengkap',
            jenis_kelamin='$jenis_kelamin', tempat_lahir='$tempat_lahir',
            tgl_lahir='$tgl_lahir', alamat_jalan='$alamat_jalan',
            nama_ayah='$nama_ayah', nama_ibu='$nama_ibu',
            no_hp_ortu='$no_hp_ortu', alat_transportasi='$alat_transportasi'
            WHERE id_siswa=$id";

        if (mysqli_query($koneksi, $query_update)) {
            header("Location: siswa.php?pesan=edit_ok");
            exit();
        } else {
            $pesan = "Gagal mengupdate data: " . mysqli_error($koneksi);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Siswa - SIAKAD</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; background-color: #f4f7f6; color: #333; }
        .navbar { background-color: #007BFF; color: white; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; }
        .navbar h2 { margin: 0; font-size: 20px; }
        .btn-logout { background-color: #dc3545; color: white; text-decoration: none; padding: 8px 15px; border-radius: 3px; font-size: 14px; }
        .container { max-width: 800px; margin: 30px auto; background: #fff; padding: 20px; border-radius: 5px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); border: 1px solid #ddd; }
        h2 { color: #f59e0b; border-bottom: 2px solid #eee; padding-bottom: 10px; margin-bottom: 20px; }
        .form-group { margin-bottom: 15px; display: flex; flex-direction: column; }
        label { font-weight: bold; margin-bottom: 5px; font-size: 14px; }
        input, select, textarea { padding: 10px; border: 1px solid #ccc; border-radius: 4px; font-size: 14px; }
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
        .btn { padding: 10px 15px; color: white; border: none; border-radius: 4px; cursor: pointer; text-decoration: none; display: inline-block; }
        .btn-save { background-color: #f59e0b; }
        .btn-save:hover { background-color: #d97706; }
        .btn-back { background-color: #6c757d; }
        .pesan-error { background: #fee2e2; color: #dc2626; padding: 10px; margin-bottom: 15px; border-radius: 4px; }
    </style>
</head>
<body>
    <div class="navbar">
        <h2>Sistem Informasi Akademik</h2>
        <a href="keluar.php" class="btn-logout">Keluar</a>
    </div>

    <div class="container">
        <h2>Edit Data Siswa</h2>

        <?php if ($pesan != '') echo "<div class='pesan-error'>$pesan</div>"; ?>

        <form method="POST" action="">
            <div class="grid-2">
                <div class="form-group">
                    <label>NISN</label>
                    <input type="text" name="nisn" maxlength="10" required value="<?php echo htmlspecialchars($siswa['nisn']); ?>">
                </div>
                <div class="form-group">
                    <label>NIS</label>
                    <input type="text" name="nis" required value="<?php echo htmlspecialchars($siswa['nis']); ?>">
                </div>
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" required value="<?php echo htmlspecialchars($siswa['nama_lengkap']); ?>">
                </div>
                <div class="form-group">
                    <label>Jenis Kelamin</label>
                    <select name="jenis_kelamin" required>
                        <option value="">-- Pilih --</option>
                        <option value="L" <?php echo ($siswa['jenis_kelamin'] == 'L') ? 'selected' : ''; ?>>Laki-Laki</option>
                        <option value="P" <?php echo ($siswa['jenis_kelamin'] == 'P') ? 'selected' : ''; ?>>Perempuan</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Tempat Lahir</label>
                    <input type="text" name="tempat_lahir" value="<?php echo htmlspecialchars($siswa['tempat_lahir'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label>Tanggal Lahir</label>
                    <input type="date" name="tgl_lahir" value="<?php echo htmlspecialchars($siswa['tgl_lahir'] ?? ''); ?>">
                </div>
            </div>

            <div class="form-group">
                <label>Alamat Jalan</label>
                <textarea name="alamat_jalan" rows="3"><?php echo htmlspecialchars($siswa['alamat_jalan'] ?? ''); ?></textarea>
            </div>

            <h3 style="margin-top: 20px; color: #555;">Data Orang Tua &amp; Lainnya</h3>

            <div class="grid-2">
                <div class="form-group">
                    <label>Nama Ayah</label>
                    <input type="text" name="nama_ayah" value="<?php echo htmlspecialchars($siswa['nama_ayah'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label>Nama Ibu</label>
                    <input type="text" name="nama_ibu" value="<?php echo htmlspecialchars($siswa['nama_ibu'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label>No HP Orang Tua</label>
                    <input type="text" name="no_hp_ortu" value="<?php echo htmlspecialchars($siswa['no_hp_ortu'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label>Alat Transportasi</label>
                    <select name="alat_transportasi">
                        <option value="">-- Pilih --</option>
                        <?php
                        $transport_opts = ['Jalan Kaki', 'Motor', 'Mobil', 'Angkutan Umum', 'Jemputan'];
                        foreach ($transport_opts as $opt) {
                            $sel = ($siswa['alat_transportasi'] == $opt) ? 'selected' : '';
                            echo "<option value=\"$opt\" $sel>$opt</option>";
                        }
                        ?>
                    </select>
                </div>
            </div>

            <div style="margin-top: 20px;">
                <button type="submit" class="btn btn-save">Simpan Perubahan</button>
                <a href="siswa.php" class="btn btn-back">Batal</a>
            </div>
        </form>
    </div>
</body>
</html>