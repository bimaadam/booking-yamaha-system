<?php
session_start();
include "../koneksi.php";

$error_message = ''; // Variabel untuk menyimpan pesan error

// Cek jika ada data yang dikirim dari form login
if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    // 1. Gunakan prepared statement untuk keamanan
    $stmt = mysqli_prepare($conn, "SELECT * FROM teknisi WHERE username = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    // 2. Cek apakah username ditemukan
    if(mysqli_num_rows($result) == 1){
        $row = mysqli_fetch_assoc($result);

        // 3. Verifikasi password dengan password_verify()
        if(password_verify($password, $row['password'])){
            // Jika password benar, set session dan arahkan ke dashboard
            $_SESSION['teknisi'] = $row['nama_teknisi'];
            $_SESSION['id_teknisi'] = $row['id_teknisi'];
            header("Location: dashbord_teknisi.php");
            exit;
        }
    }
    
    // Jika username tidak ada atau password salah
    $error_message = "Username atau Password salah!";
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Login Teknisi - Yamaha</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark bg-gradient">
<div class="container d-flex justify-content-center align-items-center min-vh-100">
  <div class="card shadow-lg p-4" style="max-width:420px; width:100%;">
    <h3 class="text-center mb-3">Login Teknisi</h3>
    
    <?php 
    // Tampilkan pesan error jika ada
    if(!empty($error_message)){
        echo "<div class='alert alert-danger'>$error_message</div>";
    }
    ?>

    <form method="post" action="teknisi_login.php">
      <div class="mb-3">
        <label class="form-label">Username</label>
        <input type="text" name="username" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" required>
      </div>
      <button type="submit" class="btn btn-success w-100" name="login">Login</button>
    </form>
  </div>
</div>
</body>
</html>