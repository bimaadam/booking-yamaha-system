<?php
session_start();
// Memastikan hanya admin yang bisa mengakses
if (!isset($_SESSION['admin'])) {
   header('location:login.php');
   exit;
}

include '../koneksi.php';

// Memastikan ada ID yang dikirim
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: layanan_kelola.php?status=id_tidak_valid");
    exit;
}

$id_layanan = $_GET['id'];

// Gunakan prepared statement untuk menghapus data demi keamanan
$stmt = mysqli_prepare($conn, "DELETE FROM layanan_servis WHERE id_layanan = ?");
mysqli_stmt_bind_param($stmt, "i", $id_layanan);

if (mysqli_stmt_execute($stmt)) {
    // Cek apakah ada baris yang terhapus
    if (mysqli_stmt_affected_rows($stmt) > 0) {
        header("Location: layanan_kelola.php?status=sukses_hapus");
    } else {
        header("Location: layanan_kelola.php?status=data_tidak_ditemukan");
    }
} else {
    header("Location: layanan_kelola.php?status=gagal_hapus");
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
?>
