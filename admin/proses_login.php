<?php
session_start();
include "../koneksi.php";

// Pastikan ada input username dan password
if(isset($_POST['username'], $_POST['password'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    // 1. Gunakan prepared statement untuk mencegah SQL Injection
    $stmt = mysqli_prepare($conn, "SELECT * FROM admin WHERE username = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    // 2. Cek apakah username ditemukan
    if(mysqli_num_rows($result) == 1){
        $row = mysqli_fetch_assoc($result);

        // 3. Verifikasi password menggunakan password_verify()
        if(password_verify($password, $row['password'])){
            // Jika password cocok, buat session
            $_SESSION['admin'] = $row['nama_admin'];
            // Arahkan ke dashboard, bukan ke proses_login.php lagi untuk menghindari loop
            header("Location: dashboard.php");
            exit;
        }
    }

    // Jika username tidak ditemukan atau password salah
    $_SESSION['msg'] = "❌ Username atau Password salah!";
    header("Location: login.php");
    exit;

} else {
    // Jika tidak ada input, kembali ke halaman login
    header("Location: login.php");
    exit;
}