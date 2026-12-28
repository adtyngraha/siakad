<?php 
session_start();
include("koneksi.php");

if(!isset($_SESSION["username"])) {
    header("Location: Login.php");
    exit();
}

$id = isset($_GET["id"]) ? (int) $_GET["id"] : 0;

if($id <= 0) {
    header("Location: siswa.php");
    exit();
}

$stmt = mysqli_prepare($koneksi, "DELETE FROM m_siswa WHERE id_siswa = ?");
mysqli_stmt_bind_param($stmt, "i", $id);

if(mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    header("Location: siswa.php");
    exit();
} else {
    echo("Gagal menghapus data: ". mysqli_error($koneksi));
}
?>