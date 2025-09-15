<?php
session_start();
if(!isset($_SESSION['id_customer'])){
    header("Location: login.php"); exit;
}
include "../db.php";

$id_customer = $_SESSION['id_customer'];
$result = mysqli_query($conn, "SELECT b.*, l.nama_layanan, l.harga, m.merk, m.tipe, m.plat_nomor 
                               FROM booking_servis b
                               JOIN motor m ON b.id_motor=m.id_motor
                               JOIN layanan_servis l ON b.id_layanan=l.id_layanan
                               WHERE b.id_customer='$id_customer'
                               ORDER BY b.tanggal_booking DESC, b.jam_booking DESC");
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Riwayat Booking - Yamaha</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet"/>
<style>
body,html {margin:0;padding:0;height:100%;overflow-x:hidden;font-family:'Segoe UI',sans-serif;}
.bg-image {
  position:fixed;top:0;left:0;width:100%;height:100%;
  background:url('../assets/bg_yamaha.jpg') center/cover no-repeat;
  filter:brightness(0.4);
  z-index:-2;
}
canvas#particles {
  position:fixed;top:0;left:0;width:100%;height:100%;
  z-index:-1;
}
.container-box {
  background:rgba(255,255,255,0.12);
  backdrop-filter:blur(15px);
  border-radius:20px;
  padding:25px;
  margin-top:40px;
  box-shadow:0 10px 30px rgba(0,0,0,.5);
  color:#fff;
}
.table {
  color:#fff;
}
.table thead {background:rgba(255,255,255,0.15);}
.badge {padding:6px 12px;border-radius:12px;font-size:0.85rem;}
.status-Pending{background:#ffc107;color:#000;}
.status-Diterima{background:#0dcaf0;color:#000;}
.status-Selesai{background:#198754;}
.status-Batal{background:#dc3545;}
.btn-back {
  background:linear-gradient(135deg,#0d6efd,#6610f2);
  border:none;font-weight:bold;padding:10px 20px;color:#fff;
  border-radius:8px;transition:.3s;
}
.btn-back:hover {transform:scale(1.05);}
</style>
</head>
<body>
<div class="bg-image"></div>
<canvas id="particles"></canvas>
<div class="container">
  <div class="container-box animate__animated animate__fadeInUp">
    <h3 class="text-center mb-4">📋 Riwayat Booking Servis</h3>
    <div class="table-responsive">
      <table class="table table-bordered align-middle text-center">
        <thead>
          <tr>
            <th>Tanggal</th>
            <th>Jam</th>
            <th>Motor</th>
            <th>Layanan</th>
            <th>Harga</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
        <?php if(mysqli_num_rows($result)>0): ?>
          <?php while($row=mysqli_fetch_assoc($result)): ?>
            <tr>
              <td><?= date("d-m-Y",strtotime($row['tanggal_booking'])) ?></td>
              <td><?= date("H:i",strtotime($row['jam_booking'])) ?></td>
              <td><?= $row['merk']." ".$row['tipe']." (".$row['plat_nomor'].")" ?></td>
              <td><?= $row['nama_layanan'] ?></td>
              <td>Rp <?= number_format($row['harga'],0,',','.') ?></td>
              <td><span class="badge status-<?= $row['status'] ?>"><?= $row['status'] ?></span></td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr><td colspan="6" class="text-center">Belum ada booking</td></tr>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
    <div class="text-center mt-3">
      <a href="Boooking.php" class="btn-back">⬅ Booking Lagi</a>
    </div>
  </div>
</div>

<script>
// Particle background
const canvas=document.getElementById("particles");
const ctx=canvas.getContext("2d");
canvas.width=window.innerWidth;canvas.height=window.innerHeight;
let particles=[];
class Particle{
  constructor(){this.x=Math.random()*canvas.width;this.y=Math.random()*canvas.height;
    this.r=Math.random()*2+1;this.dx=(Math.random()-0.5)*0.5;this.dy=(Math.random()-0.5)*0.5;}
  draw(){ctx.beginPath();ctx.arc(this.x,this.y,this.r,0,Math.PI*2);ctx.fillStyle="rgba(255,255,255,0.8)";ctx.fill();}
  update(){this.x+=this.dx;this.y+=this.dy;
    if(this.x<0||this.x>canvas.width)this.dx*=-1;
    if(this.y<0||this.y>canvas.height)this.dy*=-1;
    this.draw();}
}
function init(){particles=[];for(let i=0;i<120;i++){particles.push(new Particle());}}
function animate(){ctx.clearRect(0,0,canvas.width,canvas.height);particles.forEach(p=>p.update());requestAnimationFrame(animate);}
init();animate();
window.addEventListener("resize",()=>{canvas.width=window.innerWidth;canvas.height=window.innerHeight;init();});
</script>
</body>
</html>
