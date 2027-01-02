<?php
// hapus_detail.php - Menghapus satu item dari transaksi
require_once "auth_petugas.php";
require_once "koneksi.php";

// 1. Pastikan request menggunakan POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: data_transaksi.php");
    exit;
}

// 2. Ambil data dari form
$id = isset($_POST["id"]) ? trim($_POST["id"]) : "";
$id_transaksi = isset($_POST["id_transaksi"])
    ? trim($_POST["id_transaksi"])
    : "";

// 3. Validasi ID transaksi
if ($id_transaksi === "" || !ctype_digit($id_transaksi)) {
    header("Location: data_transaksi.php?status=tidak_valid");
    exit;
}

$id_trx = (int) $id_transaksi;

// 4. Validasi ID detail
if ($id === "" || !ctype_digit($id)) {
    header("Location: detail_transaksi.php?id=" . $id_trx . "&status=input_tidak_valid");
    exit;
}

$id_detail = (int) $id;

// 5. Ambil data detail yang akan dihapus
$sql = "SELECT d.id_item, d.jumlah, i.jenis, t.status_servis "
     . "FROM detail_transaksi d "
     . "JOIN item_servis i ON d.id_item = i.id "
     . "JOIN transaksi t ON d.id_transaksi = t.id "
     . "WHERE d.id = ? AND d.id_transaksi = ?";

$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "ii", $id_detail, $id_trx);
mysqli_stmt_execute($stmt);
$detail = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

if (!$detail) {
    header("Location: detail_transaksi.php?id=" . $id_trx . "&status=input_tidak_valid");
    exit;
}

if ($detail["status_servis"] === "Diambil" || $detail["status_servis"] === "Dibatalkan") {
    header("Location: detail_transaksi.php?id=" . $id_trx . "&status=terkunci");
    exit;
}

// 6. Hapus detail
$stmt = mysqli_prepare($koneksi, "DELETE FROM detail_transaksi WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id_detail);
$berhasil = mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

if (!$berhasil) {
    header("Location: detail_transaksi.php?id=" . $id_trx . "&status=gagal");
    exit;
}

if ($detail["jenis"] === "Sparepart") {
    $id_itm = (int) $detail["id_item"];
    $jumlah = (int) $detail["jumlah"];

    $stmt = mysqli_prepare($koneksi, "UPDATE item_servis SET stok = stok + ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "ii", $jumlah, $id_itm);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}

// 7. Hitung ulang total transaksi
$sql = "UPDATE transaksi SET total = "
     . "(SELECT COALESCE(SUM(subtotal), 0) FROM detail_transaksi "
     . "WHERE id_transaksi = ?) "
     . "WHERE id = ?";

$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "ii", $id_trx, $id_trx);
mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

mysqli_close($koneksi);
header("Location: detail_transaksi.php?id=" . $id_trx . "&status=item_dihapus");
exit;