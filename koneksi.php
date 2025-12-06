<?php
$koneksi = mysqli_connect("localhost", "root", "", "absensi");

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>