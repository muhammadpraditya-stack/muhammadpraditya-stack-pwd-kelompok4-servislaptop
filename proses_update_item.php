<?php
// proses_update_item.php - Validasi, lalu ubah data item servis (UPDATE)
require_once "auth_petugas.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: data_item.php");
    exit;
}

$id        = isset($_POST["id"])        ? trim($_POST["id"])        : "";
$nama_item = isset($_POST["nama_item"]) ? trim($_POST["nama_item"]) : "";
$jenis     = isset($_POST["jenis"])     ? trim($_POST["jenis"])     : "";
$harga     = isset($_POST["harga"])     ? trim($_POST["harga"])     : "";
$stok      = isset($_POST["stok"])      ? trim($_POST["stok"])      : "";

$daftar_jenis = array("Jasa", "Sparepart");
$errors = array();

if ($id === "" || !ctype_digit($id)) {
    $errors[] = "ID item tidak valid.";
}
if ($nama_item === "") {
    $errors[] = "Nama item tidak boleh kosong.";
} elseif (strlen($nama_item) > 100) {
    $errors[] = "Nama item maksimal 100 karakter.";
}
if ($jenis === "") {
    $errors[] = "Jenis wajib dipilih.";
} elseif (!in_array($jenis, $daftar_jenis, true)) {
    $errors[] = "Jenis tidak valid.";
}
if ($harga === "") {
    $errors[] = "Harga tidak boleh kosong.";
} elseif (!ctype_digit($harga)) {
    $errors[] = "Harga hanya boleh berisi angka.";
} elseif ((int) $harga < 1) {
    $errors[] = "Harga harus lebih dari nol.";
}
if ($jenis === "Sparepart") {
    if ($stok === "") {
        $errors[] = "Stok sparepart tidak boleh kosong.";
    } elseif (!ctype_digit($stok)) {
        $errors[] = "Stok hanya boleh berisi angka.";
    }
} else {
    $stok = "0";
}

$pesan_db = "";

if (empty($errors)) {
    require_once "koneksi.php";

    $id_angka    = (int) $id;
    $harga_angka = (int) $harga;
    $stok_angka  = (int) $stok;

    $query = "UPDATE item_servis SET nama_item = ?, jenis = ?, harga = ?, stok = ? WHERE id = ?";
    $stmt = mysqli_prepare($koneksi, $query);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "ssiii", $nama_item, $jenis, $harga_angka, $stok_angka, $id_angka);

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            mysqli_close($koneksi);
            header("Location: data_item.php?status=diubah");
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
