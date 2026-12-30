<?php
// auth_petugas.php - Penjaga halaman KHUSUS PETUGAS
// Pasang di BARIS PERTAMA halaman petugas: <?php require_once "auth_petugas.php";
require_once "auth.php";
$role = $_SESSION["role"] ?? "";
if ($role === "pelanggan") {
header("Location: beranda_pelanggan.php");
exit;
}
if ($role !== "petugas") {
// Session tanpa role yang dikenal dianggap tidak sah
header("Location: login.php");
exit;
}