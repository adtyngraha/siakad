-- Skema minimal SIAKAD, disusun dari query yang dipakai kode PHP.
-- Hanya berisi struktur dan data contoh dummy, bukan data sekolah asli.

CREATE DATABASE IF NOT EXISTS `siakad`
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `siakad`;

CREATE TABLE IF NOT EXISTS `m_siswa` (
  `id_siswa` INT AUTO_INCREMENT PRIMARY KEY,
  `nisn` VARCHAR(10) NOT NULL,
  `nis` VARCHAR(30) NOT NULL,
  `nama_lengkap` VARCHAR(150) NOT NULL,
  `jenis_kelamin` ENUM('Laki-Laki', 'Perempuan') NOT NULL,
  `tempat_lahir` VARCHAR(100) NULL,
  `tgl_lahir` DATE NULL,
  `alamat_jalan` TEXT NULL,
  `nama_ayah` VARCHAR(150) NULL,
  `nama_ibu` VARCHAR(150) NULL,
  `no_hp_ortu` VARCHAR(30) NULL,
  `alat_transportasi` VARCHAR(50) NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `m_pegawai` (
  `id_pegawai` INT AUTO_INCREMENT PRIMARY KEY,
  `nip` VARCHAR(30) NULL,
  `nik` VARCHAR(16) NULL,
  `nama_lengkap` VARCHAR(150) NOT NULL,
  `jenis_kelamin` ENUM('Laki-Laki', 'Perempuan') NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `t_jadwal` (
  `id_jadwal` INT AUTO_INCREMENT PRIMARY KEY,
  `id_kelas` INT NULL,
  `id_mapel` INT NULL,
  `id_guru` INT NULL,
  `hari` VARCHAR(20) NULL,
  `jam_mulai` TIME NULL,
  `jam_selesai` TIME NULL
) ENGINE=InnoDB;

-- Data contoh dummy untuk memastikan halaman daftar tampil.
INSERT INTO `m_siswa`
  (`nisn`, `nis`, `nama_lengkap`, `jenis_kelamin`, `tempat_lahir`, `tgl_lahir`)
VALUES
  ('0000000001', 'CONTOH-001', 'Siswa Contoh', 'Laki-Laki', 'Jakarta', '2010-01-01');

INSERT INTO `m_pegawai` (`nip`, `nik`, `nama_lengkap`, `jenis_kelamin`)
VALUES ('CONTOH-NIP', '0000000000000001', 'Guru Contoh', 'Perempuan');

INSERT INTO `t_jadwal` (`id_kelas`, `id_mapel`, `id_guru`, `hari`, `jam_mulai`, `jam_selesai`)
VALUES (1, 1, 1, 'Senin', '07:00:00', '08:30:00');
