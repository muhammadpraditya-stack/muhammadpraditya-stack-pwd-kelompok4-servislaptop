<?php
// proses_update_pelanggan.php - Validasi, lalu ubah data pelanggan (UPDATE)
require_once "auth_petugas.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: data_pelanggan.php");
    exit;
}

$id     = isset($_POST["id"])     ? trim($_POST["id"])     : "";
$nama   = isset($_POST["nama"])   ? trim($_POST["nama"])   : "";
$no_hp  = isset($_POST["no_hp"])  ? trim($_POST["no_hp"])  : "";
$alamat = isset($_POST["alamat"]) ? trim($_POST["alamat"]) : "";

$errors = array();

if ($id === "" || !ctype_digit($id)) {
    $errors[] = "ID pelanggan tidak valid.";
}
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

$pesan_db = "";

if (empty($errors)) {
    require_once "koneksi.php";

    $id_angka = (int) $id;
    $query = "UPDATE pelanggan SET nama = ?, no_hp = ?, alamat = ? WHERE id = ?";
    $stmt = mysqli_prepare($koneksi, $query);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "sssi", $nama, $no_hp, $alamat, $id_angka);

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            mysqli_close($koneksi);
            header("Location: data_pelanggan.php?status=diubah");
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
