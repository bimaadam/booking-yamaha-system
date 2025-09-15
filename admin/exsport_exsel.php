<?php
include "../koneksi.php";

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=booking_yamaha.xls");

$result = mysqli_query($conn, "
  SELECT b.id_booking, c.nama_customer, m.plat_nomor, l.nama_layanan,
         b.tanggal_booking, b.jam_booking, b.status
  FROM booking_servis b
  JOIN customer c ON b.id_customer=c.id_customer
  JOIN motor m ON b.id_motor=m.id_motor
  JOIN layanan_servis l ON b.id_layanan=l.id_layanan
  ORDER BY b.tanggal_booking DESC
");

echo "ID\tCustomer\tPlat\tLayanan\tTanggal\tJam\tStatus\n";
while($row = mysqli_fetch_assoc($result)){
    echo $row['id_booking']."\t".$row['nama_customer']."\t".$row['plat_nomor']."\t".$row['nama_layanan']."\t".$row['tanggal_booking']."\t".$row['jam_booking']."\t".$row['status']."\n";
}
?>
