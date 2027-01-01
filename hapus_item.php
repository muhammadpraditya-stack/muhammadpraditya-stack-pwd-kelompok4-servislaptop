<?php
require_once "auth_petugas.php";
require_once "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: data_item.php");
    exit;
}

$id = isset($_POST["id"]) ? trim($_POST["id"]) : "";

if ($id === "" || !ctype_digit($id)) {
    header("Location: data_item.php?status=tidak_valid");
    exit;
}
$id_angka = (int) $id;

// Membuat query delete
$query = "DELETE FROM item_servis WHERE id = ?";

// Menyiapkan prepared statement
$stmt = mysqli_prepare($koneksi, $query);

// Mengikat parameter
mysqli_stmt_bind_param($stmt, "i", $id_angka);

// Menjalankan query delete.
// Bila item sudah dipakai di transaksi, foreign key membuat query gagal.
if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    header("Location: data_item.php?status=terhapus");
} else {
    mysqli_stmt_close($stmt);
    header("Location: data_item.php?status=dipakai");
}
exit;
