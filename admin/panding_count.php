<?php
include "../koneksi.php";
$pending = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as jml FROM booking_servis WHERE status='Pending'"))['jml'];
echo json_encode(["pending"=>$pending]);
?>
