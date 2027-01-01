<?php
// proses_pelanggan.php - Validasi data form, lalu simpan ke tabel pelanggan
require_once "auth_petugas.php";

// Hanya boleh dibuka melalui POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: form_pelanggan.php");
    exit;
}

// 1. Ambil data dan bersihkan spasi
$nama   = isset($_POST["nama"])   ? trim($_POST["nama"])   : "";
$no_hp  = isset($_POST["no_hp"])  ? trim($_POST["no_hp"])  : "";
$alamat = isset($_POST["alamat"]) ? trim($_POST["alamat"]) : "";

// 2. Validasi di sisi server
$errors = array();

if ($nama === "") {
    $errors[] = "Nama pelanggan tidak boleh kosong.";
} elseif (strlen($nama) > 100) {
    $errors[] = "Nama pelanggan maksimal 100 karakter.";
}

if ($no_hp === "") {
    $errors[] = "Nomor HP tidak boleh kosong.";
} elseif (!ctype_digit($no_hp)) {
    $errors[] = "Nomor HP hanya boleh berisi angka.";
} elseif (strlen($no_hp) < 10 || strlen($no_hp) > 13) {
    $errors[] = "Nomor HP harus 10 sampai 13 digit.";
}

if ($alamat === "") {
    $errors[] = "Alamat tidak boleh kosong.";
}

// 3. Bila valid, simpan ke database dengan prepared statement
$pesan_db = "";

if (empty($errors)) {
    require_once "koneksi.php";

    $sql = "INSERT INTO pelanggan (nama, no_hp, alamat) VALUES (?, ?, ?)";
    $stmt = mysqli_prepare($koneksi, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "sss", $nama, $no_hp, $alamat);

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            mysqli_close($koneksi);
            header("Location: data_pelanggan.php?status=sukses");
            exit;
        }
        $pesan_db = mysqli_stmt_error($stmt);
        mysqli_stmt_close($stmt);
    } else {
        $pesan_db = mysqli_error($koneksi);
    }
    mysqli_close($koneksi);
}

// 4. Gagal -> tampilkan pesan kesalahan
require_once "halaman_error.php";