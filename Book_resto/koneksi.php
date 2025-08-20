<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "booking_resto";

$koneksi = new mysqli($host, $user, $pass, $db);
if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}
?>
