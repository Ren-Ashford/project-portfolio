# 🎤 Skrip Presentasi PJBL: Sistem Manajemen Inventaris Lab SIJA

Berikut adalah kerangka skrip presentasi yang bisa Anda dan tim gunakan. Skrip ini dirancang agar terlihat profesional, terstruktur, dan menyoroti fitur-fitur unggulan yang telah kita bangun.

---

## 1. Pembukaan (Opening)
*(Sambil menampilkan halaman awal / Login Screen)*

**Pembicara 1 (Anda / Ketua Tim):**
"Assalamualaikum Wr. Wb. / Selamat Pagi Bapak/Ibu penguji dan teman-teman sekalian.
Kami dari kelompok [Sebutkan Nama Kelompok] akan mempresentasikan hasil *Project Based Learning* (PJBL) kami, yaitu **Sistem Manajemen Inventaris Laboratorium Komputer Jurusan SIJA SMK Negeri 1 Kalikajar**.

Proyek ini kami rancang menggunakan *Framework* Laravel dengan tampilan *modern* dari Tailwind CSS. Alasan utama kami membuat sistem ini adalah karena kami melihat pengelolaan aset lab—seperti komputer, kabel, dan router—seringkali masih dicatat secara manual, yang rentan hilang datanya dan sulit dilacak siapa yang meminjam. Oleh karena itu, kami membangun sistem *real-time* ini."

---

## 2. Penjelasan Hak Akses (Role-Based Access)
*(Sambil mempraktikkan Login ke dalam sistem)*

**Pembicara 2:**
"Sistem kami memiliki keamanan berlapis dengan 3 tingkat hak akses (Role) yang berbeda:
1. **Pimpinan (Viewer):** Diperuntukkan bagi Kepala Sekolah atau Kepala Jurusan yang hanya butuh memantau jumlah aset dan laporan secara *real-time* tanpa bisa mengubah data.
2. **Guru/Staff:** Diperuntukkan bagi guru yang ingin melihat ketersediaan barang dan melakukan peminjaman.
3. **Administrator:** Diperuntukkan bagi pengelola lab (seperti laboran) yang memiliki kontrol penuh atas sistem.

Sekarang, kami akan mendemostrasikan sistem ini menggunakan akun **Administrator**."

*(Login sebagai Admin dan tunjukkan halaman Dashboard)*

---

## 3. Demo Dashboard & Master Data
*(Menunjukkan menu Dashboard, lalu masuk ke Data Barang)*

**Pembicara 3:**
"Ini adalah tampilan Dashboard kami. Desainnya kami buat premium dan *user-friendly* agar informasi penting—seperti total aset, jumlah barang rusak, dan barang yang sedang dipinjam—langsung terlihat.

Sekarang kita masuk ke **Master Data Barang**.
Di sini Admin dapat menambahkan data barang baru beserta spesifikasi dan kondisinya. Sistem kami sudah saling terhubung (Relasional); jadi saat menambah barang, kita tinggal memilih *Kategori* dan *Lokasi* dari data yang sudah ada. 

*(Coba demokan menambah 1 barang fiktif, misal: "Router Mikrotik RB750", stok 10)*
Begitu barang ditambahkan, data langsung tersimpan dengan aman."

---

## 4. Fitur Otomatisasi (Nilai Jual Utama!)
*(Menunjukkan halaman Peminjaman & Transaksi)*

**Pembicara 1 (Anda):**
"Salah satu keunggulan utama dari aplikasi kami adalah **Otomatisasi Logika Bisnis**. Aplikasi ini tidak sekadar menyimpan data, tapi *bekerja* secara cerdas.

*(Demokan proses peminjaman)*
Misalnya, ada seorang guru meminjam 2 buah *Router* hari ini. Begitu peminjaman di-klik 'Simpan'...
*(Buka kembali menu Data Barang)*
...seperti yang Bapak/Ibu lihat, stok *Router* di Data Barang otomatis berkurang menjadi 8. 

Lalu, bagaimana dengan laporannya? 
*(Buka menu Transaksi Keluar/Masuk)*
Kami tidak perlu mencatat transaksinya secara manual. Sistem kami secara otomatis langsung merekam di latar belakang bahwa ada 'Transaksi Keluar' sebanyak 2 unit karena dipinjam. Otomatisasi ini mencegah manipulasi data dan meminimalisir *human error*. Saat barang dikembalikan nanti, stok akan otomatis bertambah kembali dan log 'Transaksi Masuk' akan tercipta."

---

## 5. Manajemen User
*(Masuk ke menu Manajemen User)*

**Pembicara 2:**
"Sebagai tambahan, kami juga membuat halaman **Manajemen User**. Jadi jika ada guru baru atau pergantian laboran, Admin tidak perlu membongkar kode program atau *database*. Admin cukup membuat akun baru di sini dan menetapkan *Role* atau hak aksesnya. Admin juga bisa me-*reset* password guru jika ada yang lupa sandi."

---

## 6. Penutup & Kesimpulan
**Pembicara 1 (Anda):**
"Sebagai penutup, Sistem Manajemen Inventaris Lab SIJA ini siap digunakan karena:
1. Ringan, cepat, dan menggunakan *database* terintegrasi.
2. Pencatatan keluar-masuk barang 100% otomatis.
3. Desain UI/UX yang responsif dan memanjakan mata.

Kami dari tim *developer* berharap aplikasi ini tidak hanya berakhir sebagai tugas PJBL, tetapi benar-benar bisa diimplementasikan untuk kemajuan lab SIJA SMKN 1 Kalikajar.

Sekian presentasi dari kami. Mohon maaf atas segala kekurangan. Kami persilakan jika ada pertanyaan atau masukan. Wassalamualaikum Wr. Wb."

---

### 💡 Tips Tambahan Saat Presentasi:
1. **Latihan:** Pastikan orang yang memegang mouse (yang mendemokan aplikasi) seirama dengan orang yang berbicara.
2. **Siapkan Data Fiktif:** Sebelum presentasi dimulai, pastikan sudah ada beberapa data barang, lokasi, dan kategori di dalam aplikasi agar *dashboard* tidak terlihat kosong.
3. **Jangan Panik Jika Error:** Jika tiba-tiba ada *error* (misal typo saat demo), cukup tersenyum dan katakan: *"Ini adalah bagian dari uji coba langsung, kami akan memperbaikinya nanti."* Jangan panik.
