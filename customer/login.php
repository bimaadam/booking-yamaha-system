<?php
session_start();
include "../koneksi.php";

$error = '';
$sukses = '';

// Cek jika ada pesan sukses dari halaman registrasi
if(isset($_SESSION['sukses'])){
    $sukses = $_SESSION['sukses'];
    unset($_SESSION['sukses']); // Hapus session setelah ditampilkan
}

if($_SERVER['REQUEST_METHOD'] == "POST"){
    $username = $_POST['username'];
    $password = $_POST['password'];

    if(empty($username) || empty($password)){
        $error = "❌ Username dan Password wajib diisi!";
    } else {
        // 1. Gunakan prepared statement
        $stmt = mysqli_prepare($conn, "SELECT id_customer, nama_customer, password FROM customer WHERE username = ?");
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if(mysqli_num_rows($result) == 1){
            $d = mysqli_fetch_assoc($result);

            // 2. Verifikasi password dengan password_verify
            if(password_verify($password, $d['password'])){
                // Set session
                $_SESSION['id_customer']   = $d['id_customer'];
                $_SESSION['nama_customer'] = $d['nama_customer'];

                header("Location: dashbord_customer.php");
                exit;
            }
        }
        // Jika username tidak ditemukan atau password salah
        $error = "❌ Username atau Password salah!";
    }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Login Customer - Yamaha</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      /* Path gambar diperbaiki */
      background: url('../assets/GS7Pux.jpg') no-repeat center center fixed;
      background-size: cover;
    }
    .login-card {
      border-radius: 15px;
      background-color: rgba(255, 255, 255, 0.95) !important;
      backdrop-filter: blur(10px);
    }
  </style>
</head>
<body class="d-flex align-items-center justify-content-center" style="min-height:100vh;">

<div class="container">
  <div class="row justify-content-center">
    <div class="col-md-4">
      <div class="card shadow p-4 login-card">
        <h3 class="text-center mb-4">🏍️ Login Customer</h3>
        
        <?php if(!empty($error)):
          echo "<div class='alert alert-danger'>". $error ."</div>";
        endif; ?>
        
        <?php if(!empty($sukses)):
          echo "<div class='alert alert-success'>". $sukses ."</div>";
        endif; ?>

        <form method="post">
          <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
          </div>
          <button type="submit" class="btn btn-primary w-100">Login</button>
        </form>

        <div class="mt-3 text-center">
          <a href="../index.php" class="text-decoration-none d-block mb-2">⬅️ Kembali ke Home</a>
          <a href="register.php" class="btn btn-success w-100">Daftar Akun Baru</a>
        </div>
      </div>
    </div>
  </div>
</div>

</body>
</html>