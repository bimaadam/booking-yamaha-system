<?php
session_start();
// Pastikan hanya admin yang bisa mengakses
if (!isset($_SESSION['admin'])) {
   header('location:login.php');
   exit;
}

include '../koneksi.php';

// Validasi input dari URL
if (!isset($_GET['id']) || !is_numeric($_GET['id']) || !isset($_GET['status'])) {
    header("Location: dashboard.php?status=input_tidak_valid");
    exit;
}

$id_booking = $_GET['id'];
$status_baru = $_GET['status'];

// Daftar status yang diizinkan untuk mencegah input sembarangan
$allowed_statuses = ['Diterima', 'Selesai', 'Batal'];

if (!in_array($status_baru, $allowed_statuses)) {
    header("Location: dashboard.php?status=status_tidak_valid");
    exit;
}

// Gunakan prepared statement untuk update status
$stmt = mysqli_prepare($conn, "UPDATE booking_servis SET status = ? WHERE id_booking = ?");
mysqli_stmt_bind_param($stmt, "si", $status_baru, $id_booking);

if (mysqli_stmt_execute($stmt)) {
    // Cek apakah ada baris yang ter-update
    if (mysqli_stmt_affected_rows($stmt) > 0) {
        header("Location: dashboard.php?status=update_sukses");
    } else {
        header("Location: dashboard.php?status=booking_tidak_ditemukan");
    }
} else {
    header("Location: dashboard.php?status=update_gagal");
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
?>