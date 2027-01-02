<?php
// proses_catatan.php - Petugas menyimpan catatan yang dapat dibaca pelanggan
require_once "auth_petugas.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: data_transaksi.php");
    exit;
}

$id = isset($_POST["id"]) ? trim($_POST["id"]) : "";
$catatan = isset($_POST["catatan_petugas"]) ? trim($_POST["catatan_petugas"]) : "";

if ($id === "" || !ctype_digit($id)) {
    header("Location: data_transaksi.php?status=tidak_valid");
    exit;
}

$id_trx = (int) $id;

if (strlen($catatan) > 500) {
    header("Location: detail_transaksi.php?id=" . $id_trx . "&status=input_tidak_valid");
    exit;
}

require_once "koneksi.php";

$stmt = mysqli_prepare($koneksi, "UPDATE transaksi SET catatan_petugas = ? WHERE id = ?");
mysqli_stmt_bind_param($stmt, "si", $catatan, $id_trx);
$berhasil = mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);
mysqli_close($koneksi);

if ($berhasil) {
    header("Location: detail_transaksi.php?id=" . $id_trx . "&status=catatan_disimpan");
} else {
    header("Location: detail_transaksi.php?id=" . $id_trx . "&status=gagal");
}
exit;
