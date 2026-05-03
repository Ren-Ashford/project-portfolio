# Laporan Perbaikan & Peningkatan Sistem (Changelog)

Dokumen ini berisi rangkuman seluruh perbaikan *bug*, penutupan celah keamanan, dan peningkatan antarmuka (UI/UX) yang telah diterapkan ke dalam Sistem Manajemen Inventaris Lab SIJA. Dokumen ini sangat berguna sebagai panduan saat menjelaskan proses *development* kepada penguji.

---

## 1.Keamanan: Menutup Celah *Mass Assignment*
**Masalah Sebelumnya:** 
Pengguna yang usil (*hacker* amatir) bisa memanipulasi *request* saat mengubah status peminjaman (misal menggunakan aplikasi seperti Postman) untuk mengganti `item_id` atau `quantity` barang yang dipinjam secara paksa. Ini bisa mengacaukan stok gudang.

**Solusi yang Diterapkan:**
- Memperketat validasi di `UpdateLoanRequest.php`.
- Menghapus izin pengubahan data sensitif (`item_id` dan `quantity`) pada proses `update()`. Kini sistem hanya mengizinkan pengubahan `status` dan `notes` saja saat proses pengembalian.

---

## 2.Otomatisasi Waktu (Anti-Manipulasi Jam)
**Masalah Sebelumnya:**
Peminjam harus mengisi sendiri jam berapa mereka meminjam dan mengembalikan barang. Hal ini sangat rentan dimanipulasi (berbohong soal waktu pengembalian agar tidak dianggap terlambat).

**Solusi yang Diterapkan:**
- Membuat *migration* baru untuk mengubah tipe data di *database* dari `date` menjadi `datetime` agar bisa menyimpan jam dan menit.
- Menghapus input tanggal/jam peminjaman di tampilan layar (`create.blade.php` dan `edit.blade.php`).
- Mengubah logika di `LoanController.php` agar sistem secara paksa mengambil waktu server saat itu juga (`now()`) secara otomatis ketika tombol simpan ditekan.

---

## 3.Bug Fix: Jam Menjadi 00:00 (Model Casting)
**Masalah Sebelumnya:**
Meskipun *database* sudah mendukung jam dan menit, saat ditampilkan di tabel, jamnya selalu terpotong menjadi `00:00`.

**Solusi yang Diterapkan:**
- Memperbaiki fitur *casting* bawaan Eloquent di file `app/Models/Loan.php`. Mengubah aturan dari `'date'` menjadi `'datetime'` agar kerangka kerja Laravel tidak memotong komponen waktu saat membaca data dari *database*.

---

## 4.Bug Fix: Zona Waktu Meleset 7 Jam (Timezone)
**Masalah Sebelumnya:**
Waktu yang tercatat di sistem (misal jam 11:00) berbeda persis 7 jam lebih lambat dari waktu nyata di Indonesia (jam 18:00). 

**Solusi yang Diterapkan:**
- Mengubah konfigurasi utama *framework* di `config/app.php`. Mengganti zona waktu dari standar dunia (`'UTC'`) menjadi zona waktu Waktu Indonesia Barat (`'Asia/Jakarta'`).

---

## 5.Peningkatan UI/UX: *Pop-up* Konfirmasi Modern
**Masalah Sebelumnya:**
Saat Admin menekan tombol "Hapus" pada data barang atau kategori, *pop-up* yang muncul adalah dialog bawaan *browser* yang kaku dan terkesan kuno.

**Solusi yang Diterapkan:**
- Mengintegrasikan *library* animasi **SweetAlert2** ke dalam *layout* utama aplikasi (`app.blade.php`).
- Mengubah logika seluruh tombol "Hapus" di semua halaman (Barang, Kategori, User, Peminjaman, dll) untuk memicu animasi *pop-up* peringatan berwarna merah yang elegan dan profesional sebelum data benar-benar dihapus.

---

## 6.Bug Fix: Race Condition & Integritas Data Transaksi
**Masalah Sebelumnya:**
Ketika dua orang meminjam barang yang sama di detik yang sama, sistem bisa mengurangi stok secara ganda tanpa terkontrol (*race condition*), membuat stok barang menjadi minus. Selain itu, jika terjadi *error* mendadak saat sistem sedang mengurangi stok barang namun belum sempat mencatat riwayat transaksi, data menjadi tidak konsisten (*corrupt*).

**Solusi yang Diterapkan:**
- Menambahkan **Database Transaction (`DB::transaction()`)** pada `LoanController` dan `ItemController`. Semua proses (meminjam, memotong stok, merekam transaksi) kini diikat menjadi satu kesatuan aksi. Jika salah satu gagal, semuanya dibatalkan secara otomatis (fitur *rollback*).
- Menambahkan fitur **Pessimistic Locking (`lockForUpdate()`)** pada saat sistem membaca dan mengubah kuantitas stok barang, mencegah *user* lain memodifikasi barang yang sama dalam satu waktu yang bersamaan.

---

## 7.Peningkatan Keamanan: Role-Based Access Control (RBAC) 
**Masalah Sebelumnya:**
User biasa yang sudah *login* bisa saja secara iseng mengetikkan rute rahasia di URL *browser* (misalnya `/categories` atau `/users`) untuk mengakses dan memodifikasi data kategori barang atau bahkan menghapus data user lain karena batasan keamanan baru sebatas tampilan antar-muka saja.

**Solusi yang Diterapkan:**
- Mengamankan level server/*routing* dengan menerapkan *middleware* dari Spatie Laravel Permission (`role:admin`) secara tegas pada `routes/web.php`. Kini, menu Kategori, Lokasi, Transaksi, dan Manajemen User benar-benar di-blok di tingkat server jika diakses oleh user biasa/Siswa.
- Menambahkan arahan `@hasrole('admin')` dan `@hasanyrole` pada menu navigasi versi *mobile* (responsif) di `navigation.blade.php` sehingga susunan menu di layar ponsel mengikuti aturan keamanan yang sama dengan layar *desktop*.

---
*Catatan untuk Presentasi: Fokuskan penjelasan pada **Poin 1, 2, dan 6**, karena ketiga poin tersebut menunjukkan pemahaman yang mendalam mengenai arsitektur keamanan backend, integritas database, dan penanganan lalu lintas data pada aplikasi dunia nyata.*
