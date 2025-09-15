<?php
session_start();
if (!isset($_SESSION['admin'])) {
   header('location:login.php');
   exit;
}

include '../koneksi.php';

$pesan = '';
$id_layanan = $_GET['id'];

// Cek jika ID valid
if (!isset($id_layanan) || !is_numeric($id_layanan)) {
    header("Location: layanan_kelola.php?status=id_tidak_valid");
    exit;
}

// Ambil data layanan yang akan diedit
$stmt_select = mysqli_prepare($conn, "SELECT * FROM layanan_servis WHERE id_layanan = ?");
mysqli_stmt_bind_param($stmt_select, "i", $id_layanan);
mysqli_stmt_execute($stmt_select);
$result = mysqli_stmt_get_result($stmt_select);
$layanan = mysqli_fetch_assoc($result);

if (!$layanan) {
    header("Location: layanan_kelola.php?status=data_tidak_ditemukan");
    exit;
}

// Cek jika form telah disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_layanan = $_POST['nama_layanan'];
    $deskripsi = $_POST['deskripsi'];
    $harga = $_POST['harga'];

    if (empty($nama_layanan) || empty($deskripsi) || empty($harga)) {
        $pesan = "<div class='alert alert-danger'>Semua kolom harus diisi.</div>";
    } else {
        // Gunakan prepared statement untuk update
        $stmt_update = mysqli_prepare($conn, "UPDATE layanan_servis SET nama_layanan = ?, deskripsi = ?, harga = ? WHERE id_layanan = ?");
        mysqli_stmt_bind_param($stmt_update, "ssdi", $nama_layanan, $deskripsi, $harga, $id_layanan);

        if (mysqli_stmt_execute($stmt_update)) {
            header("Location: layanan_kelola.php?status=sukses_edit");
            exit;
        } else {
            $pesan = "<div class='alert alert-danger'>Error: " . mysqli_stmt_error($stmt_update) . "</div>";
        }
        mysqli_stmt_close($stmt_update);
    }
}

mysqli_stmt_close($stmt_select);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Layanan Servis - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <h1>Edit Layanan Servis</h1>

        <?php echo $pesan; ?>

        <form action="layanan_edit.php?id=<?php echo $id_layanan; ?>" method="post">
            <div class="mb-3">
                <label for="nama_layanan" class="form-label">Nama Layanan</label>
                <input type="text" class="form-control" id="nama_layanan" name="nama_layanan" value="<?php echo htmlspecialchars($layanan['nama_layanan']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="deskripsi" class="form-label">Deskripsi</label>
                <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3" required><?php echo htmlspecialchars($layanan['deskripsi']); ?></textarea>
            </div>
            <div class="mb-3">
                <label for="harga" class="form-label">Harga</label>
                <input type="number" class="form-control" id="harga" name="harga" step="1000" value="<?php echo htmlspecialchars($layanan['harga']); ?>" required>
            </div>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="layanan_kelola.php" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</body>
</html>
