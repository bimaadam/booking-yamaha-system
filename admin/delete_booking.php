<?php
session_start();
// Pastikan hanya admin yang bisa mengakses
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

include "../koneksi.php";

// Set pesan default
$_SESSION['msg_type'] = 'danger';
$_SESSION['msg'] = '⚠️ Aksi tidak valid atau ID booking tidak ditemukan.';

// Validasi input dari URL
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id_booking = $_GET['id'];

    // Gunakan prepared statement untuk menghapus data
    $stmt = mysqli_prepare($conn, "DELETE FROM booking_servis WHERE id_booking = ?");
    mysqli_stmt_bind_param($stmt, "i", $id_booking);

    if (mysqli_stmt_execute($stmt)) {
        // Cek apakah ada baris yang benar-benar terhapus
        if (mysqli_stmt_affected_rows($stmt) > 0) {
            $_SESSION['msg_type'] = 'success';
            $_SESSION['msg'] = "✅ Booking ID #{$id_booking} berhasil dihapus.";
        } else {
            $_SESSION['msg'] = "⚠️ Booking ID #{$id_booking} tidak ditemukan di database.";
        }
    } else {
        $_SESSION['msg'] = "❌ Gagal menghapus booking: Terjadi kesalahan pada server.";
    }
    mysqli_stmt_close($stmt);
}

mysqli_close($conn);

// Kembali ke dashboard admin
header("Location: dashboard.php");
exit;
?>