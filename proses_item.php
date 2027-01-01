<?php
// proses_item.php - Validasi data form, lalu simpan ke tabel item_servis
require_once "auth_petugas.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: form_item.php");
    exit;
}

// 1. Ambil data dan bersihkan spasi
$nama_item = isset($_POST["nama_item"]) ? trim($_POST["nama_item"]) : "";
$jenis     = isset($_POST["jenis"])     ? trim($_POST["jenis"])     : "";
$harga     = isset($_POST["harga"])     ? trim($_POST["harga"])     : "";
$stok      = isset($_POST["stok"])      ? trim($_POST["stok"])      : "";

// 2. Validasi di sisi server
$daftar_jenis = array("Jasa", "Sparepart");
$errors = array();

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
    $stok = "0"; // jasa tidak memiliki stok
}

// 3. Bila valid, simpan ke database dengan prepared statement
$pesan_db = "";

if (empty($errors)) {
    require_once "koneksi.php";

    $harga_angka = (int) $harga;
    $stok_angka  = (int) $stok;

    $sql = "INSERT INTO item_servis (nama_item, jenis, harga, stok) VALUES (?, ?, ?, ?)";
    $stmt = mysqli_prepare($koneksi, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "ssii", $nama_item, $jenis, $harga_angka, $stok_angka);

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            mysqli_close($koneksi);
            header("Location: data_item.php?status=sukses");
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
