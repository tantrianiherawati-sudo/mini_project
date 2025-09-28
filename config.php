<?php
// Konfigurasi database
$host     = "localhost";
$user     = "root";   // ganti kalau user MySQL kamu beda
$password = "";       // ganti kalau ada password
$database = "mini_project";

// Buat koneksi
$mysqli = new mysqli($host, $user, $password, $database);

// Cek koneksi
if ($mysqli->connect_errno) {
    die("Koneksi database gagal: " . $mysqli->connect_error);
}

// Start session kalau belum
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
