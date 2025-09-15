<?php
include "../koneksi.php";

$id_booking = $_POST['id_booking'];
$id_teknisi = $_POST['id_teknisi'];

// assign teknisi + otomatis status jadi Diterima
mysqli_query($conn, "UPDATE booking_servis 
                     SET id_teknisi='$id_teknisi', status='Diterima' 
                     WHERE id_booking='$id_booking'");

header("Location: assign_teknisi.php");
exit;
?>
