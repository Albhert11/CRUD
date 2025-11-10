<?php
// Konfigurasi koneksi ke database
$host = "localhost";      // Ganti sesuai host database kamu
$user = "root";           // Username database
$pass = "";               // Password database
$dbname = "api";          // Nama database kamu

try {
    // Membuat koneksi PDO
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    // Atur mode error supaya mudah debug
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // Jika gagal koneksi, tampilkan pesan error
    die("Koneksi gagal: " . $e->getMessage());
}
?>
