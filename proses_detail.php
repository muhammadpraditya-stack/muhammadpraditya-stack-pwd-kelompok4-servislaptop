<?php
// proses_detail.php - Proses tambah jasa / sparepart ke transaksi
require_once "auth_petugas.php";
require_once "koneksi.php";

// 1. Ambil data dari form
$id_transaksi = filter_input(INPUT_POST, "id_transaksi", FILTER_VALIDATE_INT);
$id_item = filter_input(INPUT_POST, "id_item", FILTER_VALIDATE_INT);
$jumlah = filter_input(INPUT_POST, "jumlah", FILTER_VALIDATE_INT);

// 2. Validasi data
if (
    $id_transaksi === false || $id_transaksi === null || $id_transaksi < 1 ||
    $id_item === false || $id_item === null || $id_item < 1 ||
    $jumlah === false || $jumlah === null || $jumlah < 1
) {
    header("Location: data_transaksi.php?status=data_tidak_valid");
    exit;
}

// 3. Periksa status transaksi
$sql = "SELECT status_servis FROM transaksi WHERE id = ?";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "i", $id_transaksi);
mysqli_stmt_execute($stmt);

$transaksi = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

if (!$transaksi) {
    header("Location: data_transaksi.php?status=transaksi_tidak_ditemukan");
    exit;
}

if ($transaksi["status_servis"] === "Diambil" || $transaksi["status_servis"] === "Dibatalkan") {
    header("Location: detail_transaksi.php?id=" . $id_transaksi . "&status=terkunci");
    exit;
}

// 4. Ambil harga item dari database
$sql = "SELECT harga, jenis, stok FROM item_servis WHERE id = ?";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "i", $id_item);
mysqli_stmt_execute($stmt);

$item = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

if (!$item) {
    header("Location: data_transaksi.php?status=item_tidak_ditemukan");
    exit;
}

if ($item["jenis"] === "Sparepart" && (int) $item["stok"] < $jumlah) {
    header("Location: detail_transaksi.php?id=" . $id_transaksi . "&status=stok_kurang");
    exit;
}

// 5. Hitung subtotal otomatis
$harga = (int) $item["harga"];
$subtotal = $harga * $jumlah;
$jenis = $item["jenis"];

// 6. Simpan detail transaksi
$sql = "INSERT INTO detail_transaksi
        (id_transaksi, id_item, jumlah, harga_satuan, subtotal)
        VALUES (?, ?, ?, ?, ?)";

$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param( $stmt, "iiiii", $id_transaksi, $id_item, $jumlah, $harga, $subtotal);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);

    // 7. Hitung total transaksi
    $sql = "UPDATE transaksi SET total = "
         . "(SELECT COALESCE(SUM(subtotal), 0) FROM detail_transaksi "
         . "WHERE id_transaksi = ?) "
         . "WHERE id = ?";

    $stmt = mysqli_prepare($koneksi, $sql);
    mysqli_stmt_bind_param($stmt, "ii", $id_transaksi, $id_transaksi);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    // 8. Kurangi stok jika item merupakan sparepart
    if ($jenis === "Sparepart") {
        $sql = "UPDATE item_servis SET stok = stok - ? WHERE id = ?";
        $stmt = mysqli_prepare($koneksi, $sql);
        mysqli_stmt_bind_param($stmt, "ii", $jumlah, $id_item);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }
    
    header("Location: detail_transaksi.php?id=" . $id_transaksi . "&status=item_ditambahkan");
    exit;
}

mysqli_stmt_close($stmt);
header("Location: detail_transaksi.php?id=" . $id_transaksi . "&status=gagal_tambah_item");
exit;
