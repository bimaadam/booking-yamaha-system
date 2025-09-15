<?php
include "../db.php";
$id = $_GET['id'];

// teknisi update selesai
mysqli_query($conn, "UPDATE booking_servis SET status='Selesai' WHERE id_booking='$id'");

header("Location: dashbord_teknisi.php");
exit;
?>
