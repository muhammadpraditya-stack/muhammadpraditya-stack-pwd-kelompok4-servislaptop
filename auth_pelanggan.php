<?php
// auth_pelanggan.php - Penjaga halaman KHUSUS PELANGGAN
// Pasang di BARIS PERTAMA halaman pelanggan: <?php require_once 
"auth_pelanggan.php";
require_once "auth.php";
$role = $_SESSION["role"] ?? "";
if ($role === "petugas") {
    header("Location: data_transaksi.php");
    exit;
}
if ($role !== "pelanggan" || (int) ($_SESSION["id_pelanggan"] ?? 0) < 1) {
    header("Location: login.php");
    exit;
}