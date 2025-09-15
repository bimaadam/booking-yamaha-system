<?php
session_start();
include "../koneksi.php";

$error = '';
$sukses = '';

if($_SERVER['REQUEST_METHOD'] == "POST"){
    $nama     = $_POST['nama'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $email    = $_POST['email'];
    $no_hp    = $_POST['no_hp'];
    $alamat   = $_POST['alamat'];

    // Validasi Sederhana
    if (empty($nama) || empty($username) || empty($password)) {
        $error = "❌ Nama, Username, dan Password wajib diisi!";
    } else {
        // 1. Cek username dengan prepared statement
        $stmt_check = mysqli_prepare($conn, "SELECT id_customer FROM customer WHERE username = ?");
        mysqli_stmt_bind_param($stmt_check, "s", $username);
        mysqli_stmt_execute($stmt_check);
        mysqli_stmt_store_result($stmt_check);

        if(mysqli_stmt_num_rows($stmt_check) > 0){
            $error = "❌ Username sudah dipakai, coba yang lain!";
        } else {
            // 2. Hash password dengan bcrypt
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // 3. Insert data dengan prepared statement
            $stmt_insert = mysqli_prepare($conn, 
                "INSERT INTO customer (nama_customer, username, password, email, no_hp, alamat, tanggal_dibuat) 
                 VALUES (?, ?, ?, ?, ?, ?, NOW())"
            );
            mysqli_stmt_bind_param($stmt_insert, "ssssss", $nama, $username, $hashed_password, $email, $no_hp, $alamat);
            
            if(mysqli_stmt_execute($stmt_insert)){
                $_SESSION['sukses'] = "✅ Registrasi berhasil, silakan login!";
                header("Location: login.php");
                exit;
            } else {
                $error = "❌ Gagal registrasi: " . mysqli_stmt_error($stmt_insert);
            }
            mysqli_stmt_close($stmt_insert);
        }
        mysqli_stmt_close($stmt_check);
    }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Register Customer - Yamaha</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      /* Menggunakan path relatif yang benar untuk aset */
      background: url("../assets/yamaha1.jpg") no-repeat center center fixed;
      background-size: cover;
    }
    .register-card {
      border-radius: 15px;
      background-color: rgba(255, 255, 255, 0.95) !important;
      backdrop-filter: blur(10px);
    }
  </style>
</head>
<body class="d-flex align-items-center justify-content-center" style="min-height:100vh;">

<div class="container">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card shadow p-4 register-card">
        <h3 class="text-center mb-4">📝 Register Customer</h3>
        
        <?php if(!empty($error)):
          echo "<div class='alert alert-danger'>". $error ."</div>";
        endif; ?>

        <form method="post">
          <div class="mb-3">
            <label class="form-label">Nama Lengkap</label>
            <input type="text" name="nama" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control">
          </div>
          <div class="mb-3">
            <label class="form-label">No. HP</label>
            <input type="text" name="no_hp" class="form-control">
          </div>
          <div class="mb-3">
            <label class="form-label">Alamat</label>
            <textarea name="alamat" class="form-control"></textarea>
          </div>
          <button type="submit" class="btn btn-success w-100">Daftar</button>
        </form>

        <div class="mt-3 text-center">
          Sudah punya akun? <a href="login.php" class="text-decoration-none">Login di sini</a>
        </div>
      </div>
    </div>
  </div>
</div>

</body>
</html>