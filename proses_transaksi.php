<?php
// proses_transaksi.php - Validasi, lalu simpan data utama transaksi (tabel transaksi)

require_once "auth_petugas.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: form_transaksi.php");
    exit;
}

$id_pelanggan = isset($_POST["id_pelanggan"]) ? trim($_POST["id_pelanggan"]) : "";
$merk_laptop  = isset($_POST["merk_laptop"])  ? trim($_POST["merk_laptop"])  : "";
$keluhan      = isset($_POST["keluhan"])      ? trim($_POST["keluhan"])      : "";

$errors = array();

if ($id_pelanggan === "" || !ctype_digit($id_pelanggan)) {
    $errors[] = "Pelanggan wajib dipilih.";
}

if ($merk_laptop === "") {
    $errors[] = "Merk/tipe laptop tidak boleh kosong.";

} elseif (strlen($merk_laptop) > 100) {
    $errors[] = "Merk/tipe laptop maksimal 100 karakter.";
}

if ($keluhan === "") {
    $errors[] = "Keluhan tidak boleh kosong.";
}

$pesan_db = "";

if (empty($errors)) {
    require_once "koneksi.php";

    $id_pel  = (int) $id_pelanggan;
    $id_user = (int) $_SESSION["user_id"];

    $sql = "INSERT INTO transaksi (id_pelanggan, id_user, merk_laptop, keluhan, total)
            VALUES (?, ?, ?, ?, 0)";

    $stmt = mysqli_prepare($koneksi, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "iiss", $id_pel, $id_user, $merk_laptop, $keluhan);

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);

            // Mengambil ID transaksi yang baru dibuat
            $r = mysqli_query($koneksi, "SELECT LAST_INSERT_ID() AS id");
            $id_baru = (int) mysqli_fetch_assoc($r)["id"];

            mysqli_close($koneksi);

            header("Location: detail_transaksi.php?id=" . $id_baru . "&status=dibuat");
            exit;
        }

        $pesan_db = mysqli_stmt_error($stmt);
        mysqli_stmt_close($stmt);

    } else {
        $pesan_db = mysqli_error($koneksi);
    }

    mysqli_close($koneksi);
}

require_once "halaman_error.php";
