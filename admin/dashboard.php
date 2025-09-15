<?php
session_start();
if(!isset($_SESSION['admin'])){
  header("Location: login.php"); exit;
}
include "../koneksi.php";

// --- Ambil daftar teknisi untuk dropdown --- (OPTIMASI)
$teknisi_result = mysqli_query($conn, "SELECT id_teknisi, nama_teknisi FROM teknisi ORDER BY nama_teknisi ASC");
$teknisi_list = [];
while($t_row = mysqli_fetch_assoc($teknisi_result)){
    $teknisi_list[] = $t_row;
}

// --- Hitung Statistik Harian ---
$q_counts = mysqli_query($conn, "
    SELECT 
        COUNT(*) AS total,
        SUM(CASE WHEN status = 'Pending' THEN 1 ELSE 0 END) AS pending,
        SUM(CASE WHEN status = 'Diterima' THEN 1 ELSE 0 END) AS diterima,
        SUM(CASE WHEN status = 'Selesai' THEN 1 ELSE 0 END) AS selesai,
        SUM(CASE WHEN status = 'Batal' THEN 1 ELSE 0 END) AS batal
    FROM booking_servis 
    WHERE DATE(tanggal_booking) = CURDATE()
");
$counts = mysqli_fetch_assoc($q_counts);
$total = $counts['total'] ?? 0;
$pending = $counts['pending'] ?? 0;
$diterima = $counts['diterima'] ?? 0;
$selesai = $counts['selesai'] ?? 0;
$batal = $counts['batal'] ?? 0;

// --- Data Booking untuk Tabel ---
$bookings = mysqli_query($conn, "
    SELECT b.*, c.nama_customer, m.merk, m.tipe, m.plat_nomor, l.nama_layanan, t.nama_teknisi
    FROM booking_servis b
    JOIN customer c ON b.id_customer = c.id_customer
    JOIN motor m ON b.id_motor = m.id_motor
    JOIN layanan_servis l ON b.id_layanan = l.id_layanan
    LEFT JOIN teknisi t ON b.id_teknisi = t.id_teknisi
    ORDER BY b.tanggal_booking DESC, b.jam_booking ASC
");

?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Dashboard Admin - Yamaha Service</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
<style>
  body { background: #f8f9fa; font-family:'Segoe UI',sans-serif; }
  .navbar { background: #343a40; }
  .card { border: none; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
  .badge { font-size: 0.9em; }
</style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark px-3">
  <div class="container-fluid">
    <a class="navbar-brand" href="#"><i class="fa fa-gear"></i> Dashboard Admin</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
      <div class="navbar-nav ms-auto">
        <div class="btn-group me-2">
            <button type="button" class="btn btn-secondary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="fa fa-database"></i> Kelola Data
            </button>
            <ul class="dropdown-menu dropdown-menu-dark">
                <li><a class="dropdown-item" href="layanan_kelola.php">Kelola Layanan</a></li>
                <li><a class="dropdown-item" href="teknisi_kelola.php">Kelola Teknisi</a></li>
            </ul>
        </div>
        <a href="logout.php" class="btn btn-danger"><i class="fa fa-sign-out-alt"></i> Logout</a>
      </div>
    </div>
  </div>
</nav>

<div class="container py-4">

  <?php if (isset($_SESSION['msg'])): ?>
  <div class="alert alert-<?= $_SESSION['msg_type'] ?? 'info' ?> alert-dismissible fade show" role="alert">
      <?= $_SESSION['msg'] ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
  <?php 
      unset($_SESSION['msg']);
      unset($_SESSION['msg_type']);
  endif; 
  ?>

  <div class="row mb-4">
    <div class="col-12">
        <h4>Selamat Datang, <?= htmlspecialchars($_SESSION['admin']) ?>!</h4>
        <p class="text-muted">Ini adalah ringkasan dan manajemen aktivitas booking servis.</p>
    </div>
  </div>

  <div class="row g-4">
    <div class="col-md-6 col-lg-3"><div class="card p-3"><h5>Total Booking (Hari ini)</h5><h2><?= $total ?></h2></div></div>
    <div class="col-md-6 col-lg-3"><div class="card p-3"><h5>Pending</h5><h2><?= $pending ?></h2></div></div>
    <div class="col-md-6 col-lg-3"><div class="card p-3"><h5>Diterima</h5><h2><?= $diterima ?></h2></div></div>
    <div class="col-md-6 col-lg-3"><div class="card p-3"><h5>Selesai</h5><h2><?= $selesai ?></h2></div></div>
  </div>

  <div class="row mt-4">
    <div class="col-12">
      <div class="card p-3">
        <h5>Semua Data Booking</h5>
        <div class="table-responsive">
          <table class="table table-striped table-hover">
            <thead class="table-dark">
              <tr>
                <th>Customer</th>
                <th>Motor</th>
                <th>Layanan</th>
                <th>Jadwal</th>
                <th>Teknisi</th>
                <th>Status</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php while($row=mysqli_fetch_assoc($bookings)):
              if ($row): // Tambahan keamanan jika row null
              ?>
              <tr>
                <td><?= htmlspecialchars($row['nama_customer']) ?></td>
                <td><?= htmlspecialchars($row['merk'] . ' ' . $row['tipe'] . ' (' . $row['plat_nomor'] . ')') ?></td>
                <td><?= htmlspecialchars($row['nama_layanan']) ?></td>
                <td><?= date('d M Y', strtotime($row['tanggal_booking'])) ?>, <?= date('H:i', strtotime($row['jam_booking'])) ?></td>
                <td>
                  <?php if ($row['id_teknisi']): ?>
                    <?= htmlspecialchars($row['nama_teknisi']) ?>
                  <?php else: ?>
                    <form method="post" action="assign_teknisi.php" class="d-flex" style="min-width: 200px;">
                      <input type="hidden" name="id_booking" value="<?= $row['id_booking'] ?>">
                      <select name="id_teknisi" class="form-select form-select-sm me-1" required>
                        <option value="">Pilih Teknisi</option>
                        <?php foreach ($teknisi_list as $t): ?>
                          <option value="<?= $t['id_teknisi'] ?>"><?= htmlspecialchars($t['nama_teknisi']) ?></option>
                        <?php endforeach; ?>
                      </select>
                      <button type="submit" class="btn btn-sm btn-success">Assign</button>
                    </form>
                  <?php endif; ?>
                </td>
                <td>
                  <span class="badge bg-<?= $row['status']=='Selesai'?'success':($row['status']=='Diterima'?'info':($row['status']=='Pending'?'warning':'danger')) ?>">
                    <?= htmlspecialchars($row['status']) ?>
                  </span>
                </td>
                <td class="text-nowrap">
                    <div class="btn-group" role="group">
                    <?php if ($row['status'] == 'Pending'): ?>
                        <a href="aksi_status.php?id=<?= $row['id_booking'] ?>&status=Diterima" class="btn btn-sm btn-info" title="Terima Booking">Terima</a>
                        <a href="aksi_status.php?id=<?= $row['id_booking'] ?>&status=Batal" class="btn btn-sm btn-warning" title="Batalkan Booking" onclick="return confirm('Yakin ingin membatalkan booking ini?')">Batal</a>
                    <?php elseif ($row['status'] == 'Diterima' && $row['id_teknisi']): ?>
                        <a href="aksi_status.php?id=<?= $row['id_booking'] ?>&status=Selesai" class="btn btn-sm btn-success" title="Selesaikan Servis">Selesai</a>
                    <?php endif; ?>
                    <a href="delete_booking.php?id=<?= $row['id_booking'] ?>" class="btn btn-sm btn-danger" title="Hapus Booking" onclick="return confirm('ANDA YAKIN INGIN MENGHAPUS BOOKING INI SECARA PERMANEN?')"><i class="fa fa-trash"></i></a>
                    </div>
                </td>
              </tr>
              <?php endif; endwhile; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>