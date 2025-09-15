<?php
session_start();
if (!isset($_SESSION['admin'])) {
   header('location:login.php');
   exit;
}

include '../koneksi.php';

$pesan = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_teknisi = $_POST['nama_teknisi'];
    $username = $_POST['username'];
    $password = $_POST['password'];

    if (empty($nama_teknisi) || empty($username) || empty($password)) {
        $pesan = "<div class='alert alert-danger'>Semua kolom harus diisi.</div>";
    } else {
        // Cek apakah username sudah ada
        $stmt_check = mysqli_prepare($conn, "SELECT id_teknisi FROM teknisi WHERE username = ?");
        mysqli_stmt_bind_param($stmt_check, "s", $username);
        mysqli_stmt_execute($stmt_check);
        mysqli_stmt_store_result($stmt_check);

        if (mysqli_stmt_num_rows($stmt_check) > 0) {
            $pesan = "<div class='alert alert-danger'>Username sudah digunakan. Silakan pilih username lain.</div>";
        } else {
            // Hash password sebelum disimpan
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $stmt_insert = mysqli_prepare($conn, "INSERT INTO teknisi (nama_teknisi, username, password, created_at) VALUES (?, ?, ?, NOW())");
            mysqli_stmt_bind_param($stmt_insert, "sss", $nama_teknisi, $username, $hashed_password);

            if (mysqli_stmt_execute($stmt_insert)) {
                header("Location: teknisi_kelola.php?status=sukses_tambah");
                exit;
            } else {
                $pesan = "<div class='alert alert-danger'>Error: " . mysqli_stmt_error($stmt_insert) . "</div>";
            }
            mysqli_stmt_close($stmt_insert);
        }
        mysqli_stmt_close($stmt_check);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Teknisi - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <h1>Tambah Teknisi Baru</h1>

        <?php echo $pesan; ?>

        <form action="teknisi_tambah.php" method="post">
            <div class="mb-3">
                <label for="nama_teknisi" class="form-label">Nama Lengkap Teknisi</label>
                <input type="text" class="form-control" id="nama_teknisi" name="nama_teknisi" required>
            </div>
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" class="form-control" id="username" name="username" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="teknisi_kelola.php" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</body>
</html>
