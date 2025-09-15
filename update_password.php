<?php
include "koneksi.php"; // Menggunakan koneksi database yang sudah ada

// --- KONFIGURASI ---
$username_to_update = 'admin';
$new_password_plain = 'admin123'; // Password baru yang akan di-set
// -------------------

echo "<h1>Alat Update Password Admin</h1>";

// Buat hash yang aman dari password baru
$new_password_hashed = password_hash($new_password_plain, PASSWORD_DEFAULT);

if ($new_password_hashed === false) {
    die("Gagal membuat hash password. Periksa versi PHP Anda.");
}

// Siapkan prepared statement untuk update
$stmt = mysqli_prepare($conn, "UPDATE admin SET password = ? WHERE username = ?");

if ($stmt === false) {
    die("Gagal mempersiapkan statement SQL: " . mysqli_error($conn));
}

mysqli_stmt_bind_param($stmt, "ss", $new_password_hashed, $username_to_update);

// Eksekusi statement
if (mysqli_stmt_execute($stmt)) {
    $affected_rows = mysqli_stmt_affected_rows($stmt);
    if ($affected_rows > 0) {
        echo "<p style='color:green;'>BERHASIL!</p>";
        echo "<p>Password untuk username '<strong>" . htmlspecialchars($username_to_update) . "</strong>' telah diubah menjadi '<strong>" . htmlspecialchars($new_password_plain) . "</strong>'.</p>";
        echo "<p><strong>SEKARANG COBA LOGIN KEMBALI dengan password baru tersebut.</strong></p>";
        echo "<p style='color:red; font-weight:bold;'>PENTING: Hapus file ini (update_password.php) dari server Anda setelah selesai.</p>";
    } else {
        echo "<p style='color:orange;'>PERINGATAN: Tidak ada baris yang diubah. Apakah username '<strong>" . htmlspecialchars($username_to_update) . "</strong>' ada di tabel 'admin'?</p>";
    }
} else {
    echo "<p style='color:red;'>ERROR: Gagal mengeksekusi update. " . mysqli_stmt_error($stmt) . "</p>";
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
?>
