<?php
// koneksi.php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "yamaha_service_db";

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
// jangan echo apa-apa di sini
?>
