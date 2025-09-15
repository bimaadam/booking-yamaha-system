<?php
session_start();
if (!isset($_SESSION['admin'])) {
   header('location:login.php');
   exit;
}

include '../koneksi.php';

$pesan = '';
$id_teknisi = $_GET['id'];

if (!isset($id_teknisi) || !is_numeric($id_teknisi)) {
    header("Location: teknisi_kelola.php?status=id_tidak_valid");
    exit;
}

// Ambil data teknisi yang akan diedit
$stmt_select = mysqli_prepare($conn, "SELECT nama_teknisi, username FROM teknisi WHERE id_teknisi = ?");
mysqli_stmt_bind_param($stmt_select, "i", $id_teknisi);
mysqli_stmt_execute($stmt_select);
$result = mysqli_stmt_get_result($stmt_select);
$teknisi = mysqli_fetch_assoc($result);

if (!$teknisi) {
    header("Location: teknisi_kelola.php?status=data_tidak_ditemukan");
    exit;
}

// Proses form jika disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_teknisi = $_POST['nama_teknisi'];
    $username = $_POST['username'];
    $password = $_POST['password'];

    if (empty($nama_teknisi) || empty($username)) {
        $pesan = "<div class='alert alert-danger'>Nama dan Username harus diisi.</div>";
    } else {
        // Cek jika username baru sudah digunakan oleh teknisi lain
        $stmt_check = mysqli_prepare($conn, "SELECT id_teknisi FROM teknisi WHERE username = ? AND id_teknisi != ?");
        mysqli_stmt_bind_param($stmt_check, "si", $username, $id_teknisi);
        mysqli_stmt_execute($stmt_check);
        mysqli_stmt_store_result($stmt_check);

        if (mysqli_stmt_num_rows($stmt_check) > 0) {
            $pesan = "<div class='alert alert-danger'>Username sudah digunakan.</div>";
        } else {
            // Cek apakah password diisi atau tidak
            if (!empty($password)) {
                // Jika diisi, update semua termasuk password
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $stmt_update = mysqli_prepare($conn, "UPDATE teknisi SET nama_teknisi = ?, username = ?, password = ? WHERE id_teknisi = ?");
                mysqli_stmt_bind_param($stmt_update, "sssi", $nama_teknisi, $username, $hashed_password, $id_teknisi);
            } else {
                // Jika password kosong, update nama dan username saja
                $stmt_update = mysqli_prepare($conn, "UPDATE teknisi SET nama_teknisi = ?, username = ? WHERE id_teknisi = ?");
                mysqli_stmt_bind_param($stmt_update, "ssi", $nama_teknisi, $username, $id_teknisi);
            }

            if (mysqli_stmt_execute($stmt_update)) {
                header("Location: teknisi_kelola.php?status=sukses_edit");
                exit;
            } else {
                $pesan = "<div class='alert alert-danger'>Error: " . mysqli_stmt_error($stmt_update) . "</div>";
            }
            mysqli_stmt_close($stmt_update);
        }
        mysqli_stmt_close($stmt_check);
    }
}

mysqli_stmt_close($stmt_select);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Teknisi - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <h1>Edit Teknisi</h1>

        <?php echo $pesan; ?>

        <form action="teknisi_edit.php?id=<?php echo $id_teknisi; ?>" method="post">
            <div class="mb-3">
                <label for="nama_teknisi" class="form-label">Nama Lengkap Teknisi</label>
                <input type="text" class="form-control" id="nama_teknisi" name="nama_teknisi" value="<?php echo htmlspecialchars($teknisi['nama_teknisi']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" class="form-control" id="username" name="username" value="<?php echo htmlspecialchars($teknisi['username']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password Baru (Opsional)</label>
                <input type="password" class="form-control" id="password" name="password">
                <div class="form-text">Kosongkan jika tidak ingin mengubah password.</div>
            </div>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="teknisi_kelola.php" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</body>
</html>
