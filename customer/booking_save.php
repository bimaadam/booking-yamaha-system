<?php
session_start();
if(!isset($_SESSION['customer'])) { header("Location: login.php"); exit; }
include "../koneksi.php";
$id_customer = intval($_SESSION['customer']);
$plat = mysqli_real_escape_string($conn, $_POST['plat_nomor']);
$tipe = mysqli_real_escape_string($conn, $_POST['tipe']);
$id_layanan = intval($_POST['id_layanan']);
$tanggal = mysqli_real_escape_string($conn, $_POST['tanggal_booking']);
$jam = mysqli_real_escape_string($conn, $_POST['jam_booking']);

/* cek apakah plat sudah ada untuk customer ini; jika belum, insert motor */
$check = mysqli_query($conn, "SELECT * FROM motor WHERE plat_nomor='$plat' LIMIT 1");
if(mysqli_num_rows($check) == 0){
    mysqli_query($conn, "INSERT INTO motor (id_customer, merk, tipe, plat_nomor) VALUES ($id_customer,'Yamaha','$tipe','$plat')");
    $id_motor = mysqli_insert_id($conn);
} else {
    $m = mysqli_fetch_assoc($check);
    $id_motor = $m['id_motor'];
}

/* Insert booking */
mysqli_query($conn, "INSERT INTO booking_servis (id_customer, id_motor, id_layanan, tanggal_booking, jam_booking) VALUES ($id_customer, $id_motor, $id_layanan, '$tanggal', '$jam')");
echo "<script>alert('Booking berhasil. Silakan cek riwayat.'); window.location='riwayat.php';</script>";
exit;
?>
