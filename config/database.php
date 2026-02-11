<?php
// Konfigurasi Database Puskesmas
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'puskesmas_db';

// Koneksi ke MySQL
$conn = mysqli_connect($host, $username, $password, $database);

// Cek koneksi
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Set charset
mysqli_set_charset($conn, "utf8");

// Mulai session jika belum dimulai
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
