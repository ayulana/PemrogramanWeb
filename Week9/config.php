<?php
// Koneksi database (mysqli) + helper dasar. Di-include oleh semua halaman.
session_start();

$db_host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "pendaftaran_siswa";

$db = mysqli_connect($db_host, $db_user, $db_pass, $db_name);
if (!$db) {
    die("Gagal terhubung ke database: " . mysqli_connect_error());
}
mysqli_set_charset($db, "utf8mb4");

// Escape output agar aman dari XSS
function e($str) {
    return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8');
}

// Hanya admin yang sudah login boleh lewat
function wajib_login() {
    if (empty($_SESSION['admin'])) {
        header("Location: login.php");
        exit;
    }
}
