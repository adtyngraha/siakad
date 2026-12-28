# SIAKAD

Sistem Informasi Akademik sederhana berbasis PHP native dan MySQL/MariaDB.

> **Status: dalam pengembangan / belum selesai.** Project ini masih berupa
> fondasi awal untuk belajar dan pengembangan lanjutan, belum siap dipakai
> mengelola data sekolah sungguhan.

## Fitur yang Sudah Ada

Berdasarkan kode saat ini:

- Login admin sederhana dengan session, dan logout.
- Dashboard dengan menu pintasan ke data siswa, pegawai/guru, dan jadwal.
- Data siswa: daftar, tambah, edit, dan hapus data pada tabel `m_siswa`.
- Data pegawai/guru: halaman daftar dari tabel `m_pegawai`.
- Jadwal pelajaran: halaman daftar dari tabel `t_jadwal`.

## Yang Belum Selesai

- Menu input nilai di dashboard masih tautan placeholder (`#`).
- Tombol tambah/edit/hapus pada halaman pegawai dan jadwal masih mengarah ke
  file yang belum dibuat (`tambah_mahasiswa.php`, `edit_pegawai.php`,
  `hapus_pegawai.php`, `tambah_jadwal.php`, `edit_jadwal.php`,
  `hapus_jadwal.php`), jadi CRUD pegawai dan jadwal belum berfungsi.
- Belum ada tabel user dan pengelolaan akun; login masih memakai satu akun
  admin untuk demo lokal.
- Belum ada master kelas/mata pelajaran, relasi jadwal ke nama kelas/mapel/guru,
  pencarian, pagination, dan validasi data yang lengkap.
- Sebagian query masih perlu dirapikan ke prepared statement sebelum dipakai
  di server publik.

## Teknologi

- PHP native dengan MySQLi
- MySQL / MariaDB
- HTML dan CSS inline sederhana
- Apache (Laragon/XAMPP)

## Cara Menjalankan di Lokal

1. Jalankan Apache dan MySQL dari Laragon atau XAMPP.
2. Salin folder project ke `www` (Laragon) atau `htdocs` (XAMPP), misalnya
   sebagai `siakad`.
3. Import `database/schema.sql` melalui phpMyAdmin. File ini membuat database
   `siakad`, tabel `m_siswa`, `m_pegawai`, dan `t_jadwal`, plus data contoh
   dummy.
4. Buka `http://localhost/siakad/login.php` di browser.

Konfigurasi lokal bawaan ada di `koneksi.php`
(`localhost`, user `root`, password kosong, database `siakad`).
Di server, atur koneksi lewat environment variable `DB_HOST`, `DB_USER`,
`DB_PASS`, dan `DB_NAME`.

## Akun Demo Lokal

| Username | Password |
| --- | --- |
| `admin` | `admin` |

Akun ini hanya untuk menjalankan demo di komputer lokal. Untuk penggunaan
nyata, atur `SIAKAD_ADMIN_USER` dan `SIAKAD_ADMIN_PASS`, atau ganti login
menjadi tabel user dengan `password_hash()`. Jangan gunakan akun demo di
server publik.

## Struktur File

```text
login.php         Halaman login admin demo
dashboard.php     Dashboard dan menu pintasan
siswa.php         Daftar siswa
tambah_siswa.php  Tambah data siswa
edit_siswa.php    Edit data siswa
hapus_siswa.php   Hapus data siswa
guru.php          Daftar pegawai/guru
jadwal.php        Daftar jadwal pelajaran
keluar.php        Logout
koneksi.php       Koneksi MySQLi
database/         Skema SQL minimal dan data contoh dummy
```

## Catatan Data dan Keamanan

- Repo ini tidak berisi data siswa, guru, atau sekolah asli; data pada
  `database/schema.sql` adalah contoh dummy.
- Form siswa memang memiliki field identitas seperti NIS/NISN dan data orang
  tua, dan daftar pegawai menampilkan field NIP/NIK. Jika nanti dipakai untuk
  data sungguhan, batasi aksesnya, gunakan akun per pengguna, HTTPS, dan
  jangan commit dump database berisi data asli.
- Dump SQL lokal selain `database/schema.sql` sudah masuk `.gitignore`.
