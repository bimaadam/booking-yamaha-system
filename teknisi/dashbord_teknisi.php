<?php
session_start();
if(!isset($_SESSION['id_teknisi'])) {
    header("Location: teknisi_login.php"); exit; // Redirect ke halaman login yang benar
}
include "../koneksi.php";

$id_teknisi = $_SESSION['id_teknisi'];
$nama_teknisi = $_SESSION['teknisi']; // Mengambil dari session yang di-set saat login

// --- PROSES UPDATE STATUS JIKA ADA POST REQUEST ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['tandai_selesai'])) {
    $id_booking_to_update = $_POST['id_booking'];

    if (is_numeric($id_booking_to_update)) {
        // Update status dengan prepared statement untuk keamanan
        $stmt_update = mysqli_prepare($conn, "UPDATE booking_servis SET status='Selesai' WHERE id_booking = ? AND id_teknisi = ?");
        mysqli_stmt_bind_param($stmt_update, "ii", $id_booking_to_update, $id_teknisi);
        mysqli_stmt_execute($stmt_update);
        mysqli_stmt_close($stmt_update);
        
        // Redirect ke halaman ini lagi untuk refresh data
        header("Location: dashbord_teknisi.php?status=update_sukses");
        exit;
    }
}

// --- AMBIL DATA TUGAS UNTUK TEKNISI INI ---
$stmt_select = mysqli_prepare($conn, "
    SELECT b.*, c.nama_customer, c.no_hp, m.merk, m.tipe, m.plat_nomor, l.nama_layanan
    FROM booking_servis b
    JOIN customer c ON b.id_customer = c.id_customer
    JOIN motor m ON b.id_motor = m.id_motor
    JOIN layanan_servis l ON b.id_layanan = l.id_layanan
    WHERE b.id_teknisi = ? AND b.status = 'Diterima'
    ORDER BY b.tanggal_booking ASC, b.jam_booking ASC
");
mysqli_stmt_bind_param($stmt_select, "i", $id_teknisi);
mysqli_stmt_execute($stmt_select);
$result = mysqli_stmt_get_result($stmt_select);

?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard Teknisi</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
<style>
  body { background-color: #f4f7f6; }
  .navbar { background-color: #343a40; }
  .card-header { background-color: #343a40; color: white; }
</style>
</head>
<body>
<nav class="navbar navbar-dark px-3 mb-4">
  <div class="container-fluid">
    <span class="navbar-brand">🔧 Dashboard Teknisi</span>
    <span class="text-white">Hai, <?= htmlspecialchars($nama_teknisi) ?> | <a href="logout_teknisi.php" class="btn btn-sm btn-danger">Logout</a></span>
  </div>
</nav>

<div class="container">
  <div class="card">
    <div class="card-header">
      <h4 class="mb-0">Daftar Tugas Anda</h4>
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-hover align-middle">
          <thead class="table-dark">
            <tr>
              <th>Customer</th>
              <th>Kontak</th>
              <th>Motor</th>
              <th>Layanan</th>
              <th>Jadwal</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php while($row = mysqli_fetch_assoc($result)):
            ?>
            <tr>
              <td><?= htmlspecialchars($row['nama_customer']) ?></td>
              <td><?= htmlspecialchars($row['no_hp']) ?></td>
              <td><?= htmlspecialchars($row['merk'] . ' ' . $row['tipe'] . ' (' . $row['plat_nomor'] . ')') ?></td>
              <td><?= htmlspecialchars($row['nama_layanan']) ?></td>
              <td><?= date('d M Y', strtotime($row['tanggal_booking'])) ?>, <?= date('H:i', strtotime($row['jam_booking'])) ?></td>
              <td>
                <form method="post" onsubmit="return confirm('Anda yakin ingin menyelesaikan servis ini?');">
                  <input type="hidden" name="id_booking" value="<?= $row['id_booking'] ?>">
                  <button type="submit" name="tandai_selesai" class="btn btn-sm btn-success">Selesaikan</button>
                </form>
              </td>
            </tr>
            <?php endwhile; ?>
            <?php if(mysqli_num_rows($result) == 0): ?>
              <tr><td colspan="6" class="text-center text-muted">Belum ada tugas yang diberikan kepada Anda.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>