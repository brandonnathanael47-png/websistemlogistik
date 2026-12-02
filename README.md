# SPK AHP-TOPSIS - BPBD Kabupaten Minahasa

Sistem Pendukung Keputusan (SPK) berbasis web untuk menentukan prioritas lokasi terdampak bencana menggunakan metode **AHP-TOPSIS** terintegrasi. Sistem ini membantu BPBD dalam proses penilaian dan ranking lokasi berdasarkan 5 kriteria penelitian, sebelum memutuskan distribusi logistik.

---

## Daftar Isi

1. [Persiapan](#1-persiapan)
2. [Instalasi di XAMPP (Localhost)](#2-instalasi-di-xampp-localhost)
3. [Instalasi di Hosting](#3-instalasi-di-hosting)
4. [Login & Akun Default](#4-login--akun-default)
5. [Struktur Menu & Penggunaan](#5-struktur-menu--penggunaan)
6. [Alur Kerja yang Benar](#6-alur-kerja-yang-benar)
7. [Cara Menjalankan di Localhost](#7-cara-menjalankan-di-localhost)
8. [Export Excel & Cetak PDF](#8-export-excel--cetak-pdf)
9. [Troubleshooting](#9-troubleshooting)
10. [Catatan Teknis](#10-catatan-teknis)

---

## 1. Persiapan

Pastikan server/hosting Anda memenuhi syarat berikut:

- **PHP** 8.0 atau lebih tinggi
- **MySQL** 5.7+ / MariaDB 10.2+
- Apache dengan **mod_rewrite** aktif
- Ekstensi PHP yang aktif: `pdo_mysql`, `mbstring`

---

## 2. Instalasi di XAMPP (Localhost)

### Langkah 1: Salin Proyek ke XAMPP

Letakkan folder `Web_Sistem` ke dalam direktori XAMPP:
```
C:\xampp\htdocs\Web_Sistem\
```
Pastikan struktur file terlihat seperti ini:
```
C:\xampp\htdocs\Web_Sistem\
├── database.sql
├── README.md
├── index.php
├── router.php
├── .htaccess
├── config/
├── classes/
├── includes/
├── pages/
└── assets/
```

### Langkah 2: Import Database

1. Buka **XAMPP Control Panel**, pastikan module **Apache** dan **MySQL** dalam keadaan **Running**
2. Buka browser dan akses:
   ```
   http://localhost/phpmyadmin
   ```
3. Klik tab **"Databases"** → Buat database baru dengan nama:
   ```
   spk_ahp_topsis
   ```
4. Pilih database `spk_ahp_topsis` yang baru dibuat
5. Klik tab **"Import"**
6. Pilih file `database.sql` dari folder proyek `C:\xampp\htdocs\Web_Sistem\database.sql`
7. Klik **"Go"** untuk mengimpor

Atau lewat MySQL CLI:
```bash
mysql -u root spk_ahp_topsis < database.sql
```

### Langkah 3: Akses Aplikasi

Buka browser dan akses:
```
http://localhost/Web_Sistem/
```

Aplikasi akan otomatis redirect ke halaman login.

---

## 3. Instalasi di Hosting

### Opsi A: Subfolder (Rekomendasi)

1. Upload seluruh folder proyek `Web_Sistem` ke folder `public_html` atau `www`
2. Pastikan `.htaccess` ikut terupload. Jika tidak terlihat karena sistem menyembunyikan file hidden, pastikan `.htaccess` berhasil diupload.
3. Pastikan mod_rewrite aktif di server (biasanya default aktif)
4. Import database lewat phpMyAdmin di hosting:
   - Buat database baru atau gunakan database yang tersedia
   - Import `database.sql`
   - Catat nama database, username database, dan password database
5. Buka file `config/database.php` dan sesuaikan konfigurasi:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'nama_database_anda');
   define('DB_USER', 'username_database_anda');
   define('DB_PASS', 'password_database_anda');
   ```
6. Akses:
   ```
   https://domain-anda.com/Web_Sistem/
   ```

### Opsi B: Domain Utama (tanpa subfolder)

1. Upload seluruh isi folder `Web_Sistem` ke folder `public_html` atau `www` (jadi file utama bukan subfolder)
2. Sesuaikan base path di `includes/base.php` jika perlu menjadi `/`
3. Import database dan konfigurasi seperti Opsi A
4. Akses:
   ```
   https://domain-anda.com/
   ```

---

## 4. Login & Akun Default

Setelah import database, akun admin sudah tersedia:

| Role | Username | Password |
|------|----------|----------|
| Admin | `admin` | `admin123` |

### Registrasi User Baru

User baru dapat mendaftar sendiri melalui halaman register:

```
http://localhost/Web_Sistem/register
```

Atau klik link **"Daftar di sini"** pada halaman login.

---

## 5. Struktur Menu & Penggunaan

### 5.1 Dashboard

Ringkasan data sistem:
- Total Kriteria
- Total Lokasi
- Total Penilaian
- Total Perhitungan
- Cek progres Completed/Warning/Pending
- Navigasi cepat ke menu lain

### 5.2 Data Kriteria

Menu untuk mengelola **5 kriteria penilaian** penelitian:

| Kode | Nama Kriteria | Jenis | Satuan |
|------|---------------|-------|---------|
| C1 | Jumlah Korban Terdampak | Benefit | Jiwa (1-1000+) |
| C2 | Tingkat Kerusakan | Benefit | Skala 1-5 |
| C3 | Aksesibilitas Wilayah | Cost | Skala 1-5 |
| C4 | Tingkat Urgensi | Benefit | Skala 1-5 |
| C5 | Ketersediaan Logistik | Cost | Skala 1-5 |

**Cara pakai:**
1. Buka menu **Data Kriteria**
2. Isi form di bagian atas:
   - **Kode Kriteria**: contoh `C1`
   - **Nama Kriteria**: contoh `Jumlah Korban Terdampak`
   - **Jenis Kriteria**: pilih `Benefit` atau `Cost`
   - **Satuan**: contoh `Jiwa (1-1000+)` atau `Skala 1-5`
3. Klik **Tambah**
4. Ulangi untuk 5 kriteria, atau gunakan menu **Setup Kriteria** untuk generate otomatis

**Edit:** Klik tombol **Edit** pada tabel, modal akan muncul, ubah data, klik **Simpan Perubahan**

**Hapus:** Klik tombol **Hapus**, konfirmasi akan muncul, klik **Ya** untuk menghapus

### 5.3 Lokasi Terdampak (Alternatif)

Menu untuk mengelola daftar lokasi bencana:

1. Klik menu **Lokasi Terdampak**
2. Isi form **Nama Lokasi** (contoh: `Kelurahan A`, `Desa B`)
3. Klik **Tambah**
4. Ulangi untuk semua lokasi yang ingin dievaluasi

**Edit/Hapus:** Sama seperti menu Data Kriteria, menggunakan modal dan konfirmasi

### 5.4 Perbandingan Berpasangan (AHP)

Menu untuk menghitung **bobot prioritas kriteria**:

1. Klik menu **Perbandingan Berpasangan (AHP)**
2. Isi matriks perbandingan berpasangan dengan skala Saaty 1-9:
   - `1` = Sama penting
   - `3` = Sedikit lebih penting
   - `5` = Lebih penting
   - `7` = Sangat lebih penting
   - `9` = Paling penting
3. Sistem otomatis mengisi nilai reciprocal (1/nilai) di sisi sebaliknya
4. Klik **Simpan & Hitung Prioritas**
5. Periksa hasil:
   - **Bobot Prioritas**: nilai bobot setiap kriteria
   - **Consistency Ratio (CR)**: harus **< 0.1** agar konsisten
   - Jika CR >= 0.1, perbaiki matriks perbandingan

### 5.5 Penilaian Alternatif

Menu untuk input **nilai penilaian setiap lokasi terhadap 5 kriteria**:

1. Klik menu **Penilaian Alternatif**
2. Isi form **Tambah Lokasi** jika belum ada
3. Isi matriks penilaian:
   - Setiap baris adalah lokasi
   - Setiap kolom adalah kriteria
   - Contoh: `Jumlah Korban` bisa diisi angka riil, kriteria lain skala 1-5
4. Klik **Simpan Penilaian**

**Edit/Hapus Lokasi:** Gunakan tombol Edit/Hapus di tabel Data Lokasi

### 5.6 Hasil & Ranking (TOPSIS)

Menu untuk melihat **hasil ranking lokasi**:

1. Klik menu **Hasil & Ranking (TOPSIS)**
2. Sistem menampilkan:
   - **Perhitungan Bobot (AHP)**: matriks perbandingan, bobot prioritas, dan CR
   - **Perhitungan TOPSIS**: matriks normalisasi, matriks terbobot, solusi ideal A+/A-, jarak D+/D-, nilai preferensi, dan ranking akhir
   - **Grafik Ranking**: visualisasi bar chart
3. Klik **Save Excel** untuk mengunduh hasil
4. Klik **Cetak PDF** untuk mencetak laporan

### 5.7 Data Logistik

Menu **katalog inventaris bantuan** (tidak ada perhitungan AHP/TOPSIS di sini):

1. Klik menu **Data Logistik**
2. Isi form:
   - **Nama Logistik**: contoh `Beras`, `Minyak`, `Obat`
   - **Satuan**: contoh `Karung`, `Liter`, `Box`
   - **Stok**: jumlah persediaan
3. Klik **Tambah**
4. Data logistik ini digunakan sebagai referensi saat distribusi ke lokasi prioritas

**Edit/Hapus:** Sama seperti menu lain, menggunakan modal

### 5.8 Manajemen User (Khusus Admin)

Menu untuk mengelola akun pengguna:

1. Hanya bisa diakses oleh **Admin**
2. Tambah User Baru:
   - Isi Username, Password, dan Role
   - Klik **Tambah**
3. Edit User: Klik **Edit** untuk mengubah role user
4. Hapus User: Klik **Hapus** untuk menghapus user (tidak bisa menghapus akun sendiri)

---

## 6. Alur Kerja yang Benar

Urutan penggunaan sistem sesuai metode AHP-TOPSIS:

```
1. Data Kriteria     → Tambah 5 kriteria penelitian
         ↓
2. Lokasi Terdampak  → Tambah daftar lokasi/desa
         ↓
3. Penilaian Alternatif → Input nilai setiap lokasi per kriteria
         ↓
4. Perbandingan Berpasangan (AHP) → Input matriks, hitung bobot, periksa CR < 0.1
         ↓
5. Hasil & Ranking (TOPSIS) → Lihat ranking lokasi prioritas
         ↓
6. Data Logistik → Cek inventaris bantuan untuk distribusi
```

---

## 7. Cara Menjalankan di Localhost

Jika ingin menjalankan aplikasi dengan **PHP built-in server** (bukan Apache XAMPP):

1. Buka Command Prompt / Terminal
2. Masuk ke direktori proyek:
   ```bash
   cd C:\xampp\htdocs\Web_Sistem
   ```
3. Jalankan perintah:
   ```bash
   php -S localhost:8000 router.php
   ```
4. Akses di browser:
   ```
   http://localhost:8000/kriteria
   ```
5. Untuk mematikan server, tekan `Ctrl + C` di terminal

> Catatan: Built-in server PHP tidak membaca `.htaccess`. Gunakan `router.php` untuk routing yang benar.

---

## 8. Export Excel & Cetak PDF

### Save Excel

1. Buka menu **Hasil & Ranking (TOPSIS)**
2. Klik tombol **Save Excel** (ikon Excel warna hijau)
3. File CSV akan terunduh dengan nama:
   ```
   hasil_topsis_YYYYMMDD_HHMMSS.csv
   ```
4. Buka file dengan Microsoft Excel atau Google Sheets

Isi file Excel:
- **Bobot Kriteria (AHP)**: Kode, Nama, Jenis, Satuan, Bobot, CR
- **Ranking Hasil TOPSIS**: Ranking, Lokasi, Nilai Preferensi
- **Data Lokasi**: ID, Nama Lokasi

### Cetak PDF

1. Klik tombol **Cetak PDF** (ikon printer)
2. Dialog print browser akan muncul
3. Pilih **"Save as PDF"** sebagai printer
4. Klik **Save**
5. Pilih lokasi penyimpanan

Tips cetak:
- Aktifkan opsi **"Background graphics"** agar warna tabel tetap terlihat
- Atur margin ke **Minimum** untuk hasil maksimal
- Pilih orientasi **Landscape** jika tabel terlalu lebar

---

## 9. Troubleshooting

### 404 Not Found saat mengakses menu

**Penyebab:** `.htaccess` tidak aktif atau mod_rewrite belum diaktifkan.

**Solusi:**
1. Pastikan Apache sudah berjalan
2. Buka file `httpd.conf` (C:\xampp\apache\conf\httpd.conf)
3. Cari baris:
   ```
   #LoadModule rewrite_module modules/mod_rewrite.so
   ```
4. Hapus tanda `#` di depannya:
   ```
   LoadModule rewrite_module modules/mod_rewrite.so
   ```
5. Restart Apache di XAMPP Control Panel

### Login tidak bisa / Invalid credentials

**Solusi:**
1. Pastikan database berhasil diimport
2. Pastikan file `config/database.php` memiliki kredensial yang benar
3. Pastikan tabel `users` memiliki akun admin:
   ```sql
   SELECT * FROM users;
   ```
4. Jika tidak ada, ulangi import `database.sql`

### Tombol Edit/Hapus tidak bekerja

**Solusi:**
1. Pastikan menggunakan Apache XAMPP atau `php -S localhost:8000 router.php`
2. Jangan akses file langsung seperti `localhost/Web_Sistem/pages/kriteria.php`
3. Gunakan URL clean: `localhost/Web_Sistem/kriteria`
4. Hard refresh browser dengan `Ctrl + F5`

### CSS/Assets tidak muncul

**Solusi:**
1. Pastikan folder `assets/` berisi file `css/modern.css` dan `img/LOGO-BPBD.png`
2. Pastikan file `includes/base.php` mengatur base href yang benar untuk folder proyek Anda
3. Cek Console browser untuk error 404 pada file CSS/JS
4. Kosongkan cache browser

### Export Excel / Print PDF tidak muncul tombolnya

**Solusi:**
1. Pastikan data kriteria dan lokasi sudah diisi
2. Pastikan perhitungan AHP dan TOPSIS sudah dijalankan
3. Tombol akan muncul otomatis jika data hasil ranking sudah tersedia

### Error "Column not found: satuan"

**Solusi:**
1. Import ulang file `database.sql` untuk memperbarui struktur tabel `kriteria`
2. Atau jalankan perintah SQL:
   ```sql
   ALTER TABLE kriteria ADD COLUMN satuan VARCHAR(50) NOT NULL DEFAULT '-';
   ```

---

## 10. Catatan Teknis

### URL Rewrite

Sistem menggunakan `.htaccess` untuk clean URL:
- `/dashboard` → `/pages/dashboard.php`
- `/kriteria` → `/pages/kriteria.php`
- `/input_ahp` → `/pages/input_ahp.php`
- `/hasil` → `/pages/hasil.php`
- dll

### Routing Built-in Server PHP

Jika menggunakan `php -S localhost:8000 router.php`, routing ditangani oleh `router.php`:
- Root `/` → `pages/dashboard.php`
- `/foo` → `pages/foo.php`

### Base href

Semua aset (CSS, JS, images) menggunakan base href yang didefinisikan di `includes/base.php`:
```php
$baseHref = '/Web_Sistem/';
```

Sesuaikan dengan nama folder proyek Anda.

### Multi-User

Setiap user hanya dapat melihat dan mengelola data miliknya sendiri. Data terpisah berdasarkan `user_id` di setiap tabel:
- `kriteria`
- `alternatif`
- `nilai_alternatif`
- `ahp_kriteria`
- `bobot_kriteria`
- `hasil_ranking`
- `logistik`

### Security

- Password di-hash menggunakan **bcrypt** (`password_hash()`)
- SQL injection dicegah dengan **prepared statements** (PDO)
- XSS dicegah dengan `htmlspecialchars()` pada output
- Session digunakan untuk autentikasi dengan `session_regenerate_id()`
- Admin hanya dapat mengelola user lain, tidak akun sendiri

### Kompatibilitas

| Environment | Status | Catatan |
|-------------|--------|---------|
| XAMPP (Apache + MySQL) | ✅ Direkomendasikan | Pastikan mod_rewrite aktif |
| PHP Built-in Server | ✅ Didukung | Jalankan dengan `php -S localhost:8000 router.php` |
| Nginx | ✅ Didukung | Konfigurasi rewrite rule manual |
| Hosting Shared | ✅ Didukung | Pastikan PHP 8+ dan MySQL tersedia |

---

## Kontak

Proyek ini dikembangkan untuk **BPBD Kabupaten Minahasa**.

Untuk pertanyaan atau support, hubungi tim pengembang.

---

## License

Proyek ini adalah sistem proprietary untuk BPBD Kabupaten Minahasa.
