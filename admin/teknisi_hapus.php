<?php
session_start();
if (!isset($_SESSION['admin'])) {
   header('location:login.php');
   exit;
}

include '../koneksi.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: teknisi_kelola.php?status=id_tidak_valid");
    exit;
}

$id_teknisi = $_GET['id'];

// Mulai transaksi
mysqli_begin_transaction($conn);

try {
    // 1. Set id_teknisi menjadi NULL di tabel booking_servis
    $stmt_update = mysqli_prepare($conn, "UPDATE booking_servis SET id_teknisi = NULL WHERE id_teknisi = ?");
    mysqli_stmt_bind_param($stmt_update, "i", $id_teknisi);
    mysqli_stmt_execute($stmt_update);
    mysqli_stmt_close($stmt_update);

    // 2. Hapus teknisi dari tabel teknisi
    $stmt_delete = mysqli_prepare($conn, "DELETE FROM teknisi WHERE id_teknisi = ?");
    mysqli_stmt_bind_param($stmt_delete, "i", $id_teknisi);
    mysqli_stmt_execute($stmt_delete);
    
    // Cek apakah teknisi benar-benar terhapus
    if (mysqli_stmt_affected_rows($stmt_delete) > 0) {
        // Jika berhasil, commit transaksi
        mysqli_commit($conn);
        header("Location: teknisi_kelola.php?status=sukses_hapus");
    } else {
        // Jika teknisi tidak ditemukan, rollback
        mysqli_rollback($conn);
        header("Location: teknisi_kelola.php?status=data_tidak_ditemukan");
    }
    mysqli_stmt_close($stmt_delete);

} catch (mysqli_sql_exception $exception) {
    // Jika terjadi error, rollback transaksi
    mysqli_rollback($conn);
    header("Location: teknisi_kelola.php?status=gagal_hapus");
}

mysqli_close($conn);
?>
