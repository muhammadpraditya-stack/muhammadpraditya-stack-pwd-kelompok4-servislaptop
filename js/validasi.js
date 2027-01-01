// validasi.js - Validasi form dengan JavaScript + perhitungan otomatis
// Cara pakai: beri class "form-validasi" pada <form>, lalu pada input:
//   data-wajib="pesan"        -> wajib diisi
//   data-angka                -> hanya boleh angka
//   data-min="1"              -> nilai minimal (pesan di data-min-pesan)
//   data-panjang-min="6"      -> panjang teks minimal
//   data-sama="id_input"      -> isi harus sama dengan input lain (konfirmasi password)
// Pada pembungkus checkbox: data-pilih-minimal="pesan" -> minimal satu harus dicentang

document.addEventListener("DOMContentLoaded", function () {

    // Menampilkan pesan kesalahan tepat setelah elemen
    var tampilkanPesan = function (elemen, pesan) {
        var span = document.createElement("span");
        span.className = "error pesan-js";
        span.textContent = pesan;
        elemen.insertAdjacentElement("afterend", span);
    };

    // ---------- Validasi form ----------
    var daftarForm = document.querySelectorAll("form.form-validasi");

    daftarForm.forEach(function (form) {
        form.addEventListener("submit", function (e) {
            var valid = true;

            // Hapus pesan lama
            form.querySelectorAll(".pesan-js").forEach(function (el) {
                el.remove();
            });

            form.querySelectorAll("[data-wajib]").forEach(function (input) {
                // Input yang disembunyikan tidak diperiksa
                if (input.disabled || input.closest(".sembunyi")) {
                    return;
                }

                var nilai = input.value.trim();
                var pesan = "";

                if (nilai === "") {
                    pesan = input.getAttribute("data-wajib");
                } else if (input.hasAttribute("data-angka") && !/^[0-9]+$/.test(nilai)) {
                    pesan = "Hanya boleh berisi angka.";
                } else if (input.hasAttribute("data-min") && Number(nilai) < Number(input.getAttribute("data-min"))) {
                    pesan = input.getAttribute("data-min-pesan") || "Nilai terlalu kecil.";
                } else if (input.hasAttribute("data-panjang-min") && input.value.length < Number(input.getAttribute("data-panjang-min"))) {
                    pesan = "Minimal " + input.getAttribute("data-panjang-min") + " karakter.";
                } else if (input.hasAttribute("data-sama")) {
                    var pembanding = document.getElementById(input.getAttribute("data-sama"));
                    if (pembanding && pembanding.value !== input.value) {
                        pesan = "Isian tidak sama.";
                    }
                }

                if (pesan !== "") {
                    valid = false;
                    tampilkanPesan(input, pesan);
                }
            });

            // Pilihan checkbox: minimal satu harus dicentang
            form.querySelectorAll("[data-pilih-minimal]").forEach(function (kotak) {
                if (kotak.querySelectorAll("input[type='checkbox']:checked").length === 0) {
                    valid = false;
                    tampilkanPesan(kotak, kotak.getAttribute("data-pilih-minimal"));
                }
            });

            if (!valid) {
                e.preventDefault();
            }
        });
    });

    // ---------- Form item servis: stok hanya untuk Sparepart ----------
    var pilihJenis = document.getElementById("jenis");
    var kotakStok  = document.getElementById("kotak_stok");
    if (pilihJenis && kotakStok) {
        var aturStok = function () {
            if (pilihJenis.value === "Sparepart") {
                kotakStok.classList.remove("sembunyi");
                kotakStok.style.display = "block";
            } else {
                kotakStok.classList.add("sembunyi");
                kotakStok.style.display = "none";
            }
        };
        pilihJenis.addEventListener("change", aturStok);
        aturStok();
    }

    // ---------- Form tambah item transaksi (petugas): subtotal otomatis ----------
    var pilihItem   = document.getElementById("id_item");
    var inputJumlah = document.getElementById("jumlah");
    var previewSub  = document.getElementById("preview_subtotal");
    var infoStok    = document.getElementById("info_stok");

    if (pilihItem && inputJumlah && previewSub) {
        var hitung = function () {
            var opsi   = pilihItem.options[pilihItem.selectedIndex];
            var harga  = Number(opsi.getAttribute("data-harga")) || 0;
            var jumlah = Number(inputJumlah.value) || 0;
            previewSub.textContent = "Rp " + (harga * jumlah).toLocaleString("id-ID");

            if (infoStok) {
                if (opsi.getAttribute("data-jenis") === "Sparepart") {
                    infoStok.textContent = "Stok tersedia: " + opsi.getAttribute("data-stok");
                } else {
                    infoStok.textContent = "";
                }
            }
        };
        pilihItem.addEventListener("change", hitung);
        inputJumlah.addEventListener("input", hitung);
        hitung();
    }

    // ---------- Form pesan servis (pelanggan): estimasi biaya otomatis ----------
    var daftarCek = document.querySelectorAll("input[name='layanan[]']");
    var estimasi  = document.getElementById("estimasi_total");

    if (daftarCek.length > 0 && estimasi) {
        var hitungEstimasi = function () {
            var total = 0;
            daftarCek.forEach(function (cek) {
                if (cek.checked) {
                    total += Number(cek.getAttribute("data-harga")) || 0;
                }
            });
            estimasi.textContent = "Rp " + total.toLocaleString("id-ID");
        };
        daftarCek.forEach(function (cek) {
            cek.addEventListener("change", hitungEstimasi);
        });
        hitungEstimasi();
    }
});
