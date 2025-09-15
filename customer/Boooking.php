<?php
session_start();
if(!isset($_SESSION['id_customer'])){
    header("Location: login.php"); exit;
}
include "../koneksi.php";

$id_customer = $_SESSION['id_customer'];

// Ambil daftar motor milik customer
$stmt_my_motors = mysqli_prepare($conn, "SELECT id_motor, merk, tipe, plat_nomor FROM motor WHERE id_customer = ? ORDER BY tanggal_dibuat DESC");
mysqli_stmt_bind_param($stmt_my_motors, "i", $id_customer);
mysqli_stmt_execute($stmt_my_motors);
$my_motors = mysqli_stmt_get_result($stmt_my_motors);

// Ambil daftar layanan servis
$layanans = mysqli_query($conn, "SELECT * FROM layanan_servis ORDER BY nama_layanan ASC");

$msg = "";
if(isset($_POST['submit'])){
    
    $id_motor_selected = $_POST['id_motor'];
    $id_layanan = $_POST['id_layanan'];
    $tanggal    = $_POST['tanggal'];
    $jam        = $_POST['jam'];
    $id_motor_to_book = 0;

    mysqli_begin_transaction($conn);

    try {
        // Cek apakah customer memilih untuk menambah motor baru
        if ($id_motor_selected === 'new_motor') {
            $merk       = $_POST['merk'];
            $tipe       = $_POST['tipe'];
            $plat       = $_POST['plat_nomor'];
            $tahun      = $_POST['tahun'];

            if(empty($merk) || empty($tipe) || empty($plat) || empty($tahun)){
                throw new Exception("Saat menambah motor baru, semua field motor wajib diisi.");
            }

            // 1A. Simpan motor baru
            $stmt_motor = mysqli_prepare($conn, "INSERT INTO motor (id_customer, merk, tipe, plat_nomor, tahun, tanggal_dibuat) VALUES (?, ?, ?, ?, ?, NOW())");
            mysqli_stmt_bind_param($stmt_motor, "isssi", $id_customer, $merk, $tipe, $plat, $tahun);
            mysqli_stmt_execute($stmt_motor);
            $id_motor_to_book = mysqli_insert_id($conn);

        } else {
            // 1B. Gunakan motor yang sudah ada
            $id_motor_to_book = (int)$id_motor_selected;
        }

        if ($id_motor_to_book > 0) {
            // 2. Simpan booking
            $stmt_booking = mysqli_prepare($conn, "INSERT INTO booking_servis (id_customer, id_motor, id_layanan, tanggal_booking, jam_booking, status, tanggal_dibuat) VALUES (?, ?, ?, ?, ?, 'Pending', NOW())");
            mysqli_stmt_bind_param($stmt_booking, "iiiss", $id_customer, $id_motor_to_book, $id_layanan, $tanggal, $jam);
            mysqli_stmt_execute($stmt_booking);

            mysqli_commit($conn);
            
            $_SESSION['msg'] = "✅ Booking berhasil, silakan tunggu konfirmasi dari admin.";
            header("Location: dashbord_customer.php");
            exit;
        } else {
            throw new Exception("Motor tidak valid atau gagal ditambahkan.");
        }

    } catch (Exception $e) {
        mysqli_rollback($conn);
        $msg = "<div class='alert alert-danger text-center'>❌ Gagal booking: " . $e->getMessage() . "</div>";
    }
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Booking Servis - Yamaha</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet"/>
<style>
body,html {margin:0;padding:0;height:100%;font-family:'Segoe UI',sans-serif;}
.bg-image { position:fixed;top:0;left:0;width:100%;height:100%;background:url('../assets/yamaha1.jpg') center/cover no-repeat;filter:brightness(0.5);z-index:-1;}
.booking-card { background:rgba(255,255,255,0.12); backdrop-filter:blur(15px); border-radius:20px; padding:30px; width:100%;max-width:500px; color:#fff; box-shadow:0 10px 30px rgba(0,0,0,.6);}
.form-control,.form-select { background:rgba(255,255,255,0.2);border:none;color:#fff;}
.form-control::placeholder {color:#ddd;}
.form-select option {color:#000;}
.btn-book { background:linear-gradient(270deg,#0d6efd,#6610f2,#20e3b2); background-size:400% 400%; border:none;font-weight:bold;width:100%;padding:12px; color:#fff;transition:.4s;animation: gradientAnim 6s ease infinite;}
.btn-book:hover {transform:scale(1.05);box-shadow:0 8px 20px rgba(0,0,0,.4);}
@keyframes gradientAnim { 0%{background-position:0% 50%} 50%{background-position:100% 50%} 100%{background-position:0% 50%}}
#new-motor-form { display: none; }
</style>
</head>
<body>
<div class="bg-image"></div>
<div class="d-flex justify-content-center align-items-center min-vh-100 p-3">
  <div class="booking-card animate__animated animate__fadeInUp">
    <h3 class="text-center mb-3">Form Booking Servis</h3>
    <?php if(!empty($msg)) echo $msg; ?>
    <form method="post">
      <div class="mb-3">
        <label class="form-label">Pilih Motor Anda</label>
        <select name="id_motor" id="motor-select" class="form-select" required>
          <option value="">-- Pilih Motor yang Sudah Terdaftar --</option>
          <?php while($m = mysqli_fetch_assoc($my_motors)): ?>
            <option value="<?= $m['id_motor'] ?>"><?= htmlspecialchars($m['merk'] . ' ' . $m['tipe'] . ' (' . $m['plat_nomor'] . ')') ?></option>
          <?php endwhile; ?>
          <option value="new_motor">-- Tambah Motor Baru --</option>
        </select>
      </div>

      <!-- Form untuk motor baru, awalnya disembunyikan -->
      <div id="new-motor-form">
          <p class="text-center"><strong>Data Motor Baru</strong></p>
          <div class="mb-2">
            <label class="form-label">Merk Motor</label>
            <input type="text" name="merk" class="form-control" placeholder="Yamaha">
          </div>
          <div class="mb-2">
            <label class="form-label">Tipe Motor</label>
            <input type="text" name="tipe" class="form-control" placeholder="NMAX, Aerox...">
          </div>
          <div class="mb-2">
            <label class="form-label">Plat Nomor</label>
            <input type="text" name="plat_nomor" class="form-control" placeholder="Z 1234 XY">
          </div>
          <div class="mb-2">
            <label class="form-label">Tahun</label>
            <input type="number" name="tahun" class="form-control" placeholder="2020">
          </div>
          <hr>
      </div>

      <div class="mb-2">
        <label class="form-label">Pilih Layanan</label>
        <select name="id_layanan" class="form-select" required>
          <option value="">-- Pilih Layanan --</option>
          <?php while($l=mysqli_fetch_assoc($layanans)): ?>
            <option value="<?= $l['id_layanan'] ?>"><?= htmlspecialchars($l['nama_layanan'])." - Rp".number_format($l['harga'],0,',','.') ?></option>
          <?php endwhile; ?>
        </select>
      </div>
      <div class="mb-2">
        <label class="form-label">Tanggal Booking</label>
        <input type="date" name="tanggal" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Jam Booking</label>
        <input type="time" name="jam" class="form-control" required>
      </div>
      <button type="submit" name="submit" class="btn btn-book">🚀 Booking Sekarang</button>
    </form>
  </div>
</div>

<script>
document.getElementById('motor-select').addEventListener('change', function() {
    var newMotorForm = document.getElementById('new-motor-form');
    if (this.value === 'new_motor') {
        newMotorForm.style.display = 'block';
    } else {
        newMotorForm.style.display = 'none';
    }
});
</script>
</body>
</html>
