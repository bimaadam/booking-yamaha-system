<?php
session_start();
// Pastikan hanya admin yang bisa mengakses
if (!isset($_SESSION['admin'])) {
   header('location:login.php');
   exit;
}

include '../koneksi.php';

// Bagian ini untuk MEMPROSES form saat disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id_booking'], $_POST['id_teknisi'])) {
    
    $id_booking = $_POST['id_booking'];
    $id_teknisi = $_POST['id_teknisi'];

    // Validasi input untuk memastikan keduanya adalah angka
    if (is_numeric($id_booking) && is_numeric($id_teknisi)) {
        
        // Gunakan prepared statement untuk update data, ini SANGAT PENTING untuk keamanan
        $stmt = mysqli_prepare($conn, "UPDATE booking_servis SET id_teknisi = ? WHERE id_booking = ?");
        mysqli_stmt_bind_param($stmt, "ii", $id_teknisi, $id_booking);

        // Eksekusi query
        if (mysqli_stmt_execute($stmt)) {
            // Jika berhasil, kembali ke halaman dashboard dengan pesan sukses
            header("Location: dashboard.php?status=assign_sukses");
            exit;
        } else {
            // Jika gagal, kembali dengan pesan error
            header("Location: dashboard.php?status=assign_gagal");
            exit;
        }
        mysqli_stmt_close($stmt);
    } else {
        // Kembali jika ID booking atau teknisi tidak valid
        header("Location: dashboard.php?status=id_tidak_valid");
        exit;
    }
} else {
    // Jika file ini diakses langsung tanpa melalui form, kembalikan ke dashboard
    // Ini mencegah error karena file ini sebenarnya adalah file pemrosesan
    header("Location: dashboard.php");
    exit;
}
?>