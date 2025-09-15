<?php
session_start();
if (!isset($_SESSION['admin'])) {
   header('location:login.php');
   exit;
}

include '../koneksi.php';

$pesan = '';
// Cek jika form telah disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_layanan = $_POST['nama_layanan'];
    $deskripsi = $_POST['deskripsi'];
    $harga = $_POST['harga'];

    // Validasi sederhana
    if (empty($nama_layanan) || empty($deskripsi) || empty($harga)) {
        $pesan = "<div class='alert alert-danger'>Semua kolom harus diisi.</div>";
    } else {
        // Gunakan prepared statement untuk keamanan
        $stmt = mysqli_prepare($conn, "INSERT INTO layanan_servis (nama_layanan, deskripsi, harga, tanggal_dibuat) VALUES (?, ?, ?, NOW())");
        mysqli_stmt_bind_param($stmt, "ssd", $nama_layanan, $deskripsi, $harga);

        if (mysqli_stmt_execute($stmt)) {
            // Jika berhasil, redirect ke halaman kelola
            header("Location: layanan_kelola.php?status=sukses_tambah");
            exit;
        } else {
            $pesan = "<div class='alert alert-danger'>Error: " . mysqli_stmt_error($stmt) . "</div>";
        }
        mysqli_stmt_close($stmt);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Layanan Servis - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <h1>Tambah Layanan Servis Baru</h1>

        <?php echo $pesan; ?>

        <form action="layanan_tambah.php" method="post">
            <div class="mb-3">
                <label for="nama_layanan" class="form-label">Nama Layanan</label>
                <input type="text" class="form-control" id="nama_layanan" name="nama_layanan" required>
            </div>
            <div class="mb-3">
                <label for="deskripsi" class="form-label">Deskripsi</label>
                <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3" required></textarea>
            </div>
            <div class="mb-3">
                <label for="harga" class="form-label">Harga</label>
                <input type="number" class="form-control" id="harga" name="harga" step="1000" required>
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="layanan_kelola.php" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</body>
</html>
