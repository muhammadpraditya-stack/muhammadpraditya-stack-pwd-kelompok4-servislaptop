Nama : 
1. Ifat Febriansyah (250102079)
2. Muhammad Praditya Maulana Arkananta (250302085)
3. Satria Ardiansyah (250302093)

#Deskripsi Aplikasi
Aplikasi web untuk mengelola usaha servis laptop. Petugas mencatat laptop pelanggan yang masuk,
menambahkan jasa dan sparepart yang dipakai dalam satu nota, lalu memantau status servis
(Diterima → Diproses → Selesai → Diambil) dan riwayat transaksinya.

#Fitur Aplikasi
1. Login dan logout dengan session; password disimpan dengan `password_hash()`. Semua halaman selain login wajib login.
2. CRUD data master: Pelanggan dan Item Servis (jasa & sparepart), dengan konfirmasi sebelum hapus.
3. Transaksi servis: satu nota dapat berisi lebih dari satu item. Subtotal dan total dihitung otomatis.
4. Riwayat transaksi dan halaman detail nota (memakai `JOIN`).
5. Validasi form di sisi browser (JavaScript) dan di sisi server (PHP).
6. Fitur tambahan: pencarian pelanggan, filter riwayat berdasarkan tanggal, stok sparepart berkurang otomatis (dan kembali bila item dihapus), cetak struk, ubah status servis, dashboard ringkasan.

#Pembagian Tugas
