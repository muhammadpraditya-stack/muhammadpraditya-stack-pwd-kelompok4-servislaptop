
<?php
// proses_terima.php - Petugas menerima pesanan pelanggan (Menunggu -> Diterima)
require_once "auth_petugas.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: data_transaksi.php");
    exit;
}

$id = isset($_POST["id"]) ? trim($_POST["id"]) : "";

if ($id === "" || !ctype_digit($id)) {
    header("Location: data_transaksi.php?status=tidak_valid");
    exit;
}

$id_trx = (int) $id;
$id_user = (int) $_SESSION["user_id"];

require_once "koneksi.php";

// Hanya pesanan yang masih Menunggu yang dapat diterima
$sql = "UPDATE transaksi SET status_servis = 'Diterima', id_user = ? WHERE id = ? AND status_servis = 'Menunggu'";

$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "ii", $id_user, $id_trx);

$berhasil = mysqli_stmt_execute($stmt);
$berubah = mysqli_stmt_affected_rows($stmt);

mysqli_stmt_close($stmt);
mysqli_close($koneksi);

if ($berhasil && $berubah > 0) {
    header("Location: detail_transaksi.php?id=" . $id_trx . "&status=diterima");
} else {
    header("Location: detail_transaksi.php?id=" . $id_trx . "&status=gagal");
}

exit;
