<?php
// proses_status.php - Mengubah status servis oleh petugas
// Bila transaksi belum punya petugas (pesanan pelanggan), petugas yang mengubah status dicatat.
require_once "auth_petugas.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: data_transaksi.php");
    exit;
}

$id = isset($_POST["id"]) ? trim($_POST["id"]) : "";
$status = isset($_POST["status_servis"]) ? trim($_POST["status_servis"]) : "";

if ($id === "" || !ctype_digit($id)) {
    header("Location: data_transaksi.php?status=tidak_valid");
    exit;
}

$id_trx = (int) $id;

// Status hanya boleh salah satu dari enam pilihan
$daftar_status = array("Menunggu", "Diterima", "Diproses", "Selesai", "Diambil", "Dibatalkan");

if (!in_array($status, $daftar_status, true)) {
    header("Location: detail_transaksi.php?id=" . $id_trx . "&status=gagal");
    exit;
}

require_once "koneksi.php";

$id_user = (int) $_SESSION["user_id"];

// COALESCE: id_user lama dipertahankan, bila kosong diisi petugas ini
$stmt = mysqli_prepare(
    $koneksi,
    "UPDATE transaksi SET status_servis = ?, id_user = COALESCE(id_user, ?) WHERE id = ?"
);

mysqli_stmt_bind_param($stmt, "sii", $status, $id_user, $id_trx);
$berhasil = mysqli_stmt_execute($stmt);

mysqli_stmt_close($stmt);
mysqli_close($koneksi);

if ($berhasil) {
    header("Location: detail_transaksi.php?id=" . $id_trx . "&status=status_diubah");
} else {
    header("Location: detail_transaksi.php?id=" . $id_trx . "&status=gagal");
}

exit;