# Walkthrough: Sistem Manajemen Inventaris Lab SIJA

Selamat! Sistem dasar untuk Manajemen Inventaris Lab SIJA SMKN 1 Kalikajar telah berhasil dibangun. Ini adalah pondasi yang sangat kuat untuk tugas PJBL dan presentasi ujian akhir Anda.

## Apa yang telah diselesaikan?

1. **Instalasi & Konfigurasi Dasar:** Laravel 11 dengan SQLite telah disiapkan. Tidak perlu repot menyalakan MySQL XAMPP, langsung bisa jalan.
2. **Autentikasi & Tampilan Premium:** Sistem login bawaan menggunakan **Laravel Breeze**. Saya telah mengonfigurasi layout UI/UX menggunakan **Tailwind CSS (via CDN)** agar Anda bisa leluasa memodifikasi *styling* tanpa harus selalu menjalankan proses compile node.js/npm.
3. **Database & Relasi (Migration & Model):** 
   - Tabel `categories` & `locations`
   - Tabel `items` (Barang) terelasi ke kategori dan lokasi.
   - Tabel `transactions` untuk barang masuk/keluar.
   - Tabel `loans` untuk fitur peminjaman barang lab.
4. **Role Management (Hak Akses):** Saya telah memasang *Spatie Laravel Permission*. Terdapat 3 role:
   - **Admin:** Akses penuh ke master data dan transaksi.
   - **Guru:** Akses ke peminjaman barang dan melihat data barang.
   - **Pimpinan:** Hanya bisa memantau (Viewer).
5. **Dashboard Premium:** Telah dibuat halaman dashboard yang dinamis dengan visualisasi "Cards" yang menampilkan total barang, kategori, lokasi, dan jumlah barang dipinjam. Terdapat juga tabel *Barang Masuk Terbaru* bergaya modern di halaman depan.
6. **Data Dummy (Seeder):** Terdapat 3 akun default yang bisa Anda gunakan untuk presentasi.

## Cara Menguji / Menjalankan Proyek

> [!TIP]
> Proyek ini dapat dikonfigurasi secara manual lewat VSCode. Buka folder `PJBL` di VSCode Anda.

1. Buka terminal di VSCode (Ctrl + `).
2. Jalankan perintah ini untuk menyalakan server lokal:
   ```bash
   php artisan serve
   ```
3. Buka browser dan pergi ke `http://localhost:8000`.

### Akun Login Default:
- **Admin:** `admin@sija.smkn1kalikajar.sch.id` (Password: `password`)
- **Guru:** `guru@sija.smkn1kalikajar.sch.id` (Password: `password`)
- **Pimpinan:** `pimpinan@sija.smkn1kalikajar.sch.id` (Password: `password`)

## Cara Melanjutkan Proyek (Untuk PJBL Anda)

Saya sengaja tidak membuat *seluruh* halaman agar Anda bisa belajar dan memodifikasi sendiri di VSCode. Berikut langkah selanjutnya:

> [!IMPORTANT]
> **Penting untuk Presentasi:** Anda perlu melengkapi halaman Master Data (CRUD).
> 
> - Anda bisa membuka file `app/Http/Controllers/ItemController.php` dan `resources/views/items/index.blade.php` untuk melihat contoh halaman Data Barang.
> - Buatlah *view* serupa untuk Kategori dan Lokasi di folder `resources/views/categories` dan `resources/views/locations`.
> - Tambahkan fungsi *Create, Store, Edit, Update, Destroy* di dalam controller yang sudah saya buatkan (`CategoryController`, `LocationController`, dll).
> - Menu navigasi di sebelah kiri (atau atas) akan secara otomatis menyesuaikan sesuai hak akses pengguna karena saya sudah membungkus link navigasi dengan `@hasrole` di `resources/views/layouts/navigation.blade.php`.

### Tips Tambahan:
Jika Anda ingin mengubah warna, cukup cari *class* Tailwind di file Blade (misalnya: `bg-blue-600` diubah menjadi `bg-emerald-600`). Tailwind via CDN sudah menangani semuanya secara dinamis.

Semoga sukses dengan tugas PJBL dan ujian akhirnya! Hubungi saya lagi jika Anda ingin saya membuatkan halaman tertentu.
