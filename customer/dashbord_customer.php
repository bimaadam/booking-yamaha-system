<?php
session_start();
if(!isset($_SESSION['id_customer'])) { header("Location: login.php"); exit; }
include "../koneksi.php";

$id_customer = $_SESSION['id_customer'];

// Data customer
$customer = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM customer WHERE id_customer=$id_customer"));

// Booking + Motor + Layanan + Teknisi
$bookings = mysqli_query($conn,"
  SELECT b.*, m.tipe, m.plat_nomor, l.nama_layanan, l.harga, t.nama_teknisi
  FROM booking_servis b
  JOIN motor m ON b.id_motor=m.id_motor
  JOIN layanan_servis l ON b.id_layanan=l.id_layanan
  LEFT JOIN teknisi t ON b.id_teknisi=t.id_teknisi
  WHERE b.id_customer=$id_customer
  ORDER BY b.tanggal_booking DESC
");
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Dashboard Customer - Yamaha</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
  <style>
    body {
      background: linear-gradient(135deg,#1e3c72,#2a5298);
      min-height: 100vh;
      font-family: 'Segoe UI', sans-serif;
      color: #fff;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 30px;
    }
    .card {
      border-radius: 18px;
      background: #fff;
      color: #333;
      box-shadow: 0 10px 25px rgba(0,0,0,0.25);
      animation: fadeIn 0.8s ease-in-out;
    }
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(30px); }
      to { opacity: 1; transform: translateY(0); }
    }
    .navbar {
      background: rgba(0,0,0,0.6);
      border-radius: 12px;
      padding: 10px 20px;
      margin-bottom: 20px;
    }
    .btn-primary {
      background: linear-gradient(45deg,#00c6ff,#0072ff);
      border: none;
      font-weight: bold;
      transition: .3s;
    }
    .btn-primary:hover { transform: scale(1.05); box-shadow: 0 4px 15px rgba(0,114,255,0.4);}
    .btn-danger {
      background: linear-gradient(45deg,#ff416c,#ff4b2b);
      border: none;
      font-weight: bold;
    }
    .btn-danger:hover { transform: scale(1.05); box-shadow: 0 4px 15px rgba(255,65,108,0.4);}
    table th {
      background: #2a5298;
      color: #fff;
    }
  </style>
</head>
<body>
<div class="container">
  <!-- Navbar -->
  <nav class="navbar d-flex justify-content-between align-items-center">
    <span class="navbar-brand text-white">🏍️ Halo, <?=htmlspecialchars($customer['nama_customer'])?></span>
    <div>
      <a href="../customer/Boooking.php" class="btn btn-primary btn-sm"><i class="bi bi-plus-circle"></i> Booking Baru</a>
      <a href="logout.php" class="btn btn-danger btn-sm"><i class="bi bi-box-arrow-right"></i> Logout</a>
    </div>
  </nav>

  <!-- Notifikasi -->
  <?php if(isset($_SESSION['msg'])): ?>
    <div class="alert alert-success shadow"><?=$_SESSION['msg']?></div>
    <?php unset($_SESSION['msg']); ?>
  <?php endif; ?>

  <!-- Riwayat Booking -->
  <div class="card p-4">
    <h4 class="mb-3">📅 Riwayat Booking Servis</h4>
    <div class="table-responsive">
      <table class="table table-hover align-middle text-center">
        <thead>
          <tr>
            <th>ID</th>
            <th>Motor</th>
            <th>Plat</th>
            <th>Layanan</th>
            <th>Tanggal</th>
            <th>Jam</th>
            <th>Teknisi</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php if(mysqli_num_rows($bookings)>0): ?>
            <?php while($b=mysqli_fetch_assoc($bookings)): ?>
              <tr>
                <td><?=$b['id_booking']?></td>
                <td><?=$b['tipe']?></td>
                <td><?=$b['plat_nomor']?></td>
                <td><?=$b['nama_layanan']?></td>
                <td><?=$b['tanggal_booking']?></td>
                <td><?=$b['jam_booking']?></td>
                <td>
                  <?=$b['nama_teknisi'] ? '<i class="bi bi-person-badge"></i> '.$b['nama_teknisi'] : '<span class="text-muted">Belum ditugaskan</span>'?>
                </td>
                <td>
                  <?php
                  if($b['status']=='Pending') echo '<span class="badge bg-warning text-dark">⏳ Pending</span>';
                  elseif($b['status']=='Diterima') echo '<span class="badge bg-info">✅ Diterima</span>';
                  elseif($b['status']=='Selesai') echo '<span class="badge bg-success">🎉 Selesai</span>';
                  else echo '<span class="badge bg-danger">❌ Batal</span>';
                  ?>
                </td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr><td colspan="8" class="text-muted">Belum ada booking.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
</body>
</html>
