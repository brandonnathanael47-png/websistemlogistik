# Panduan Penggunaan Sistem SPK AHP-TOPSIS BPBD Kabupaten Minahasa

---

## 1. Deskripsi Sistem

Sistem ini adalah aplikasi web Sistem Pendukung Keputusan (SPK) yang dikembangkan untuk BPBD Kabupaten Minahasa. Sistem menggunakan metode AHP-TOPSIS terintegrasi untuk menentukan prioritas lokasi terdampak bencana sebelum pengambilan keputusan distribusi logistik.

Metode AHP digunakan untuk menentukan bobot prioritas kriteria, sedangkan metode TOPSIS digunakan untuk mengrankingkan lokasi berdasarkan nilai preferensi.

---

## 2. Fungsi Setiap Menu

Berikut adalah penjelasan fungsi setiap menu yang tersedia di sistem:

### 2.1 Dashboard
Halaman utama yang menampilkan ringkasan kondisi data:
- Jumlah lokasi terdampak yang sudah tercatat
- Jumlah kriteria penilaian yang sudah ditambahkan
- Status kelengkapan data penilaian
- Status kelengkapan perhitungan TOPSIS
- Menu cepat untuk navigasi ke halaman lain
- Ringkasan progres langkah-langkah yang sudah atau belum diselesaikan
- Grafik ranking (jika data sudah ada)

### 2.2 Data Kriteria
Fungsi: Mengelola daftar kriteria penilaian yang digunakan dalam penelitian. Setiap kriteria terdiri dari kode, nama, jenis (benefit/cost), dan satuan.

### 2.3 Perbandingan Berpasangan (AHP)
Fungsi: Menentukan bobot prioritas kriteria dengan mengisi matriks perbandingan berpasangan menggunakan skala Saaty 1-9. Sistem akan menghitung bobot dan Consistency Ratio (CR) secara otomatis.

### 2.4 Penilaian Alternatif
Fungsi: Menginput nilai penilaian untuk setiap lokasi terhadap semua kriteria yang ada. Data ini menjadi dasar perhitungan TOPSIS.

### 2.5 Hasil & Ranking (TOPSIS)
Fungsi: Menampilkan seluruh langkah perhitungan TOPSIS dan ranking akhir lokasi. Menampilkan matriks normalisasi, matriks terbobot, solusi ideal, jarak ke solusi ideal, nilai preferensi, dan grafik ranking.

### 2.6 Data Logistik
Fungsi: Menyimpan data inventaris bantuan (logistik) untuk referensi distribusi ke lokasi prioritas.

### 2.7 Manajemen User (Khusus Admin)
Fungsi: Mengelola akun pengguna sistem, termasuk menambah, mengubah role, dan menghapus user.

---

## 3. Tata Cara Login dan Penggunaan Dashboard

### 3.1 Cara Login

Langkah-langkah:
1. Buka browser dan akses URL sistem (contoh: `http://localhost/Web_Sistem/`)
2. Sistem akan otomatis redirect ke halaman login
3. Masukkan **username** dan **password** yang sudah terdaftar
4. Klik tombol **Masuk**
5. Jika berhasil, akan diarahkan ke Dashboard

Akun default:
- Username: `admin`
- Password: `admin123`

Jika belum punya akun, klik tautan **Daftar di sini** untuk membuat akun baru dengan username minimal 3 karakter dan password minimal 6 karakter.

### 3.2 Penggunaan Dashboard

Setelah login, Dashboard menampilkan:

1. **Kartu Statistik** - Empat kartu di bagian atas menampilkan ringkasan data:
   - **Lokasi**: Jumlah lokasi terdampak yang sudah tercatat
   - **Kriteria**: Jumlah kriteria penilaian yang sudah ditambahkan
   - **Penilaian**: Status kelengkapan data penilaian (Siap/Belum)
   - **TOPSIS**: Status kelengkapan perhitungan prioritas (Siap/Belum)

2. **Menu Cepat** - Tombol navigasi untuk akses cepat ke halaman-halaman utama

3. **Ringkasan Proses** - Checklist yang menunjukkan langkah-langkah yang sudah atau belum diselesaikan:
   - Lokasi terdampak sudah ditambahkan
   - Kriteria penilaian sudah ditentukan
   - Penilaian lokasi sudah diinput
   - Perhitungan prioritas lokasi sudah dijalankan

4. **Grafik Ranking** - Muncul jika data ranking sudah tersedia, menampilkan peringkat lokasi dalam bentuk batang

Cara membaca Dashboard:
- Jika semua kartu menampilkan "Siap", berarti data sudah lengkap dan siap dihitung
- Jika ada yang menampilkan "Belum", ikuti langkah yang sesuai di menu cepat untuk melengkapinya

---

## 4. Tata Cara Menambahkan, Mengubah, dan Menghapus Data

### 4.1 Menambahkan Data

Umumnya, cara menambahkan data di setiap halaman adalah:

1. Temukan form yang terletak di bagian atas halaman
2. Isi semua field yang tersedia
3. Klik tombol **Tambah** atau **Simpan**
4. Data akan muncul di tabel di bawah form

### 4.2 Mengubah Data

1. Cari data yang ingin diubah di tabel
2. Klik tombol **Edit** pada baris data tersebut
3. Modal edit akan muncul dengan form terisi data lama
4. Ubah data sesuai kebutuhan
5. Klik **Simpan Perubahan**
6. Data di tabel akan terupdate secara otomatis

### 4.3 Menghapus Data

1. Cari data yang ingin dihapus di tabel
2. Klik tombol **Hapus**
3. Konfirmasi akan muncul (dialog konfirmasi browser)
4. Klik **Ya** atau **OK** untuk mengkonfirmasi penghapusan
5. Data akan dihapus dari tabel dan database

Catatan: Setiap pengguna hanya dapat mengelola data miliknya sendiri. Data terpisah berdasarkan ID pengguna (user_id) di setiap tabel.

---

## 5. Tata Cara Input Data Kriteria, Alternatif/Lokasi, dan Penilaian

### 5.1 Input Data Kriteria

Langkah-langkah:

1. Buka menu **Data Kriteria** di sidebar
2. Di form bagian atas, isi empat field:
   - **Kode Kriteria**: contoh `C1`, `C2`, dst.
   - **Nama Kriteria**: contoh `Jumlah Korban Terdampak`, `Tingkat Kerusakan`
   - **Jenis Kriteria**: pilih `Benefit` (semakin besar semakin baik) atau `Cost` (semakin kecil semakin baik)
   - **Satuan**: contoh `Jiwa`, `Skala 1-5`
3. Klik **Tambah**
4. Data kriteria akan muncul di tabel di bawah
5. Ulangi untuk 5 kriteria yang dibutuhkan

Alternatif: Gunakan halaman **Setup Kriteria** untuk generate otomatis 5 kriteria penelitian yang sudah disesuaikan:
- C1: Jumlah Korban Terdampak (Benefit) - Jiwa (1-1000+)
- C2: Tingkat Kerusakan (Benefit) - Skala 1-5
- C3: Aksesibilitas Wilayah (Cost) - Skala 1-5
- C4: Tingkat Urgensi (Benefit) - Skala 1-5
- C5: Ketersediaan Logistik (Cost) - Skala 1-5

Cara mengubah: Klik **Edit** pada baris data, ubah di modal, klik **Simpan Perubahan**
Cara menghapus: Klik **Hapus**, konfirmasi, klik **Ya**

### 5.2 Input Data Alternatif/Lokasi

Langkah-langkah:

1. Buka menu **Lokasi Terdampak** di sidebar
2. Isi form **Nama Lokasi** dengan nama lokasi bencana (contoh: `Kelurahan A`, `Desa B`, `RW 01`)
3. Klik **Tambah**
4. Lokasi akan muncul di tabel di bawah
5. Ulangi untuk semua lokasi yang ingin dievaluasi

Cara mengubah: Klik **Edit**, ubah nama lokasi di modal, klik **Update**
Cara menghapus: Klik **Hapus**, konfirmasi, klik **Ya**

Data lokasi ini nantinya akan menjadi baris pada matriks penilaian dan perhitungan TOPSIS.

### 5.3 Input Penilaian Alternatif

Langkah-langkah:

1. Buka menu **Penilaian Alternatif** di sidebar
2. Pastikan minimal 1 kriteria dan 1 lokasi sudah ditambahkan
3. Sistem menampilkan matriks penilaian:
   - Setiap **baris** adalah lokasi
   - Setiap **kolom** adalah kriteria
4. Isi setiap sel dengan nilai yang sesuai:
   - Untuk kriteria dengan satuan angka riil (misal: Jumlah Korban), isi angka sesuai data sebenarnya
   - Untuk kriteria dengan skala, isi angka sesuai skala yang ditentukan (1-5)
5. Klik **Simpan Penilaian**
6. Semua nilai akan disimpan di database dan siap untuk perhitungan TOPSIS

Catatan: Jika ada perubahan data lokasi, tambah atau edit lokasi terlebih dahulu sebelum mengisi ulang penilaian.

---

## 6. Tata Cara Proses Perhitungan AHP

### 6.1 Membuka Halaman AHP

1. Buka menu **Perbandingan Berpasangan (AHP)** di sidebar
2. Pastikan minimal 2 kriteria sudah ditambahkan di menu Data Kriteria
3. Sistem menampilkan matriks perbandingan berpasangan dengan ukuran sesuai jumlah kriteria

### 6.2 Cara Mengisi Matriks Perbandingan

Gunakan **skala Saaty 1 sampai 9**:

| Nilai | Makna |
|-------|-------|
| 1 | Sama penting |
| 3 | Sedikit lebih penting |
| 5 | Lebih penting |
| 7 | Sangat lebih penting |
| 9 | Paling penting |

Nilai genap (2, 4, 6, 8) dapat digunakan untuk kompromi antar nilai.

**Contoh pengisian:**
- Jika mengisi nilai **3** pada posisi C1 vs C2, artinya Jumlah Korban Terdampak sedikit lebih penting daripada Tingkat Kerusakan
- Sistem otomatis mengisi nilai reciprocal (1/nilai) di sisi sebaliknya, jadi C2 vs C1 akan terisi 0,333

### 6.3 Cara Menghitung

1. Isi seluruh matriks perbandingan (hanya setengah matriks yang diisi, sisanya otomatis)
2. Klik **Simpan & Hitung Prioritas**
3. Sistem akan melakukan:
   - Normalisasi matriks perbandingan
   - Menghitung bobot prioritas setiap kriteria
   - Menghitung Consistency Ratio (CR)

### 6.4 Penjelasan Bobot, Matriks Perbandingan, CI, dan CR

**Bobot Prioritas:**
- Hasil akhir dari perhitungan AHP
- Nilai bobot menunjukkan tingkat kepentingan relatif setiap kriteria
- Jumlah seluruh bobot = 1 (atau 100%)
- Contoh: C1 = 0,35 (35%), C2 = 0,25 (25%), dst.
- Semakin tinggi bobot, semakin penting kriteria tersebut

**Matriks Perbandingan:**
- Matriks n x n (n = jumlah kriteria)
- Elemen a_ij menunjukkan perbandingan importance kriteria i terhadap kriteria j
- Diagonal utama bernilai 1 (kriteria sama penting dengan dirinya sendiri)
- Properti reciprocal: a_ij = 1 / a_ji

**CI (Consistency Index):**
- Mengukur tingkat inkonsistensi dalam penilaian
- Rumus: CI = (λ_max - n) / (n - 1)
- λ_max (lambda max) = eigenvalue utama matriks
- n = jumlah kriteria
- CI = 0 berarti penilaian sepenuhnya konsisten

**CR (Consistency Ratio):**
- Membandingkan CI dengan nilai indeks acak (RI - Random Index)
- Rumus: CR = CI / RI
- Nilai RI didapat dari tabel Random Index berdasarkan jumlah kriteria
- Aturan penerimaan:
  - CR < 0,1 → Matriks konsisten, hasil valid
  - CR >= 0,1 → Matriks tidak konsisten, perlu diperbaiki

Jika CR tidak valid, perbaiki nilai matriks perbandingan dan hitung ulang.

---

## 7. Tata Cara Proses Perhitungan TOPSIS

### 7.1 Pra-syarat

Sebelum melakukan perhitungan TOPSIS, pastikan:
1. Data kriteria sudah ditambahkan
2. Data lokasi sudah ditambahkan
3. Data penilaian sudah diinput
4. Perhitungan AHP sudah dijalankan dan CR < 0,1

### 7.2 Membuka Halaman Hasil & Ranking

1. Buka menu **Hasil & Ranking (TOPSIS)** di sidebar
2. Sistem otomatis melakukan perhitungan TOPSIS dan menampilkan hasilnya

### 7.3 Tahapan Perhitungan TOPSIS

#### Tahap 1: Matriks Normalisasi

Rumus: r_ij = x_ij / √(Σ x_ij²)

Penjelasan:
- Setiap nilai penilaian (x_ij) dibagi dengan akar kuadrat jumlah kuadrat kolom
- Tujuan: menyamakan skala antar kriteria yang memiliki satuan berbeda
- Hasil: nilai ternormalisasi antara 0 sampai 1

Contoh:
- Jika kolom C1 memiliki nilai: 100, 200, 300
- Jumlah kuadrat = 100² + 200² + 300² = 140.000
- Akar kuadrat = √140.000 = 374,17
- Nilai ternormalisasi: 100/374,17 = 0,267; 200/374,17 = 0,534; 300/374,17 = 0,801

#### Tahap 2: Matriks Terbobot

Rumus: y_ij = r_ij × w_j

Penjelasan:
- Matriks normalisasi dikalikan dengan bobot kriteria (w_j) yang sudah didapat dari AHP
- Di sinilah pengaruh bobot AHP masuk ke perhitungan TOPSIS
- Hasil: matriks terbobot yang sudah mempertimbangkan tingkat kepentingan kriteria

Contoh:
- Nilai ternormalisasi C1 untuk lokasi A = 0,267
- Bobot C1 = 0,35
- Hasil: 0,267 × 0,35 = 0,093

#### Tahap 3: Solusi Ideal Positif (A+)

Penjelasan:
- A+ adalah solusi ideal terbaik yang ingin dicapai
- Untuk kriteria **Benefit**: ambil nilai **maksimum** dari setiap kolom matriks terbobot
- Untuk kriteria **Cost**: ambil nilai **minimum** dari setiap kolom matriks terbobot
- A+ merupakan gabungan nilai terbaik per kriteria

Contoh:
- Jika kriteria C1 (Benefit) memiliki nilai maksimum 0,15, maka A+ untuk C1 = 0,15
- Jika kriteria C3 (Cost) memiliki nilai minimum 0,05, maka A+ untuk C3 = 0,05

#### Tahap 4: Solusi Ideal Negatif (A-)

Penjelasan:
- A- adalah solusi ideal terburuk yang ingin dihindari
- Untuk kriteria **Benefit**: ambil nilai **minimum** dari setiap kolom matriks terbobot
- Untuk kriteria **Cost**: ambil nilai **maksimum** dari setiap kolom matriks terbobot
- A- merupakan gabungan nilai terburuk per kriteria

Contoh:
- Jika kriteria C1 (Benefit) memiliki nilai minimum 0,02, maka A- untuk C1 = 0,02
- Jika kriteria C3 (Cost) memiliki nilai maksimum 0,25, maka A- untuk C3 = 0,25

#### Tahap 5: Jarak ke Solusi Ideal

Rumus:
- D+ = √(Σ (y_ij - A+_j)²) - Jarak ke solusi ideal positif
- D- = √(Σ (y_ij - A-_j)²) - Jarak ke solusi ideal negatif

Penjelasan:
- D+ mengukur seberapa jauh lokasi dari solusi ideal terbaik (semakin kecil semakin baik)
- D- mengukur seberapa jauh lokasi dari solusi ideal terburuk (semakin besar semakin baik)
- Menggunakan rumus jarak Euclidean

#### Tahap 6: Nilai Preferensi dan Ranking

Rumus: V = D- / (D+ + D-)

Penjelasan:
- Nilai V (nilai preferensi) berkisar antara 0 sampai 1
- Semakin dekat ke 1, semakin baik lokasi tersebut
- Jika D- besar dan D+ kecil, nilai V akan tinggi (lokasi dekat dengan solusi ideal dan jauh dari solusi buruk)
- Ranking dibuat dengan mengurutkan nilai V dari terbesar ke terkecil
- Ranking 1 = lokasi paling prioritas

### 7.4 Export Hasil

Setelah perhitungan selesai, hasil dapat diekspor dalam dua format:

**Cetak PDF:**
1. Klik tombol **Cetak PDF** (ikon printer)
2. Dialog print browser akan muncul
3. Pilih **"Save as PDF"** sebagai printer
4. Klik **Save**
5. Pilih lokasi penyimpanan

Tips: Aktifkan opsi "Background graphics" agar warna tabel tetap terlihat, atur margin ke Minimum, dan pilih orientasi Landscape jika tabel terlalu lebar.

**Save Excel:**
1. Klik tombol **Save Excel** (ikon Excel)
2. File CSV akan terunduh
3. Buka dengan Microsoft Excel atau Google Sheets

Isi file Excel:
- Bobot Kriteria (AHP): Kode, Nama, Jenis, Satuan, Bobot, CR
- Ranking Hasil TOPSIS: Ranking, Lokasi, Nilai Preferensi
- Data Lokasi: ID, Nama Lokasi

---

## 8. Penjelasan Asal Nilai Setiap Hasil Perhitungan

Berikut adalah penjelasan asal setiap nilai yang muncul di halaman Hasil & Ranking:

### 8.1 Bobot Prioritas
- **Asal**: Dihitung dari matriks perbandingan AHP yang diinput pengguna
- **Penjelasan**: Semakin tinggi nilai perbandingan antar kriteria, semakin besar bobotnya. Bobot menunjukkan tingkat kepentingan relatif setiap kriteria.

### 8.2 Matriks Normalisasi
- **Asal**: Nilai asli penilaian dibagi dengan akar kuadrat jumlah kuadrat tiap kolom
- **Penjelasan**: Tujuan normalisasi adalah menyamakan skala antar kriteria yang memiliki satuan berbeda. Hasilnya adalah nilai antara 0 sampai 1.

### 8.3 Matriks Terbobot
- **Asal**: Hasil perkalian matriks normalisasi dengan bobot kriteria dari AHP
- **Penjelasan**: Di sinilah pengaruh bobot AHP masuk ke perhitungan TOPSIS. Setiap kriteria sudah dimekankan sesuai tingkat kepentingannya.

### 8.4 Solusi Ideal Positif (A+)
- **Asal**: Ditentukan dari nilai terbaik per kriteria di matriks terbobot
- **Penjelasan**: Untuk kriteria Benefit, ambil nilai maksimum. Untuk kriteria Cost, ambil nilai minimum. A+ adalah target yang ingin dicapai.

### 8.5 Solusi Ideal Negatif (A-)
- **Asal**: Ditentukan dari nilai terburuk per kriteria di matriks terbobot
- **Penjelasan**: Untuk kriteria Benefit, ambil nilai minimum. Untuk kriteria Cost, ambil nilai maksimum. A- adalah kondisi yang ingin dihindari.

### 8.6 Jarak D+ dan D-
- **Asal**: Dihitung dari selisih matriks terbobot dengan A+ dan A- menggunakan rumus jarak Euclidean
- **Penjelasan**: D+ mengukur kedekatan dengan solusi ideal (semakin kecil semakin baik). D- mengukur kedekatan dengan solusi buruk (semakin besar semakin baik).

### 8.7 Nilai Preferensi
- **Asal**: Dihitung dengan rumus V = D- / (D+ + D-)
- **Penjelasan**: Jika D- besar dan D+ kecil, nilai V akan tinggi, artinya lokasi tersebut dekat dengan solusi ideal dan jauh dari solusi buruk.

### 8.8 Ranking
- **Asal**: Diurutkan berdasarkan nilai preferensi dari terbesar ke terkecil
- **Penjelasan**: Ranking 1 adalah lokasi dengan nilai preferensi tertinggi, artinya lokasi tersebut paling layak mendapatkan prioritas distribusi bantuan.

---

## 9. Cara Membaca Hasil Akhir dan Alasan Peringkat

### 9.1 Membaca Hasil Ranking

Setelah perhitungan TOPSIS selesai, hasil ranking ditampilkan dalam tabel dan grafik:

1. **Lihat tabel Ranking Hasil TOPSIS:**
   - Kolom **Ranking**: Peringkat lokasi (1, 2, 3, dst.)
   - Kolom **Lokasi**: Nama lokasi terdampak
   - Kolom **Nilai Preferensi**: Nilai V antara 0 sampai 1

2. **Interpretasi:**
   - Semakin tinggi nilai preferensi (mendekati 1), semakin tinggi prioritas lokasi tersebut
   - Ranking 1 = Lokasi paling prioritas untuk mendapatkan bantuan pertama kali
   - Ranking 2 = Lokasi prioritas kedua, dan seterusnya

### 9.2 Alasan Mengapa Suatu Lokasi Memperoleh Peringkat Tertentu

Lokasi mendapatkan peringkat tertentu karena kombinasi beberapa faktor:

1. **Nilai penilaian pada kriteria Benefit:**
   - Jika lokasi memiliki nilai tinggi pada kriteria benefit (misal: banyak korban, tingkat kerusakan tinggi, tingkat urgensi tinggi), maka akan mendapatkan nilai preferensi yang lebih tinggi
   - Kriteria benefit: semakin besar nilainya semakin baik

2. **Nilai penilaian pada kriteria Cost:**
   - Jika lokasi memiliki nilai rendah pada kriteria cost (misal: aksesibilitas sulit, ketersediaan logistik sedikit), maka akan mendapatkan nilai preferensi yang lebih tinggi
   - Kriteria cost: semakin kecil nilainya semakin baik

3. **Bobot kriteria dari AHP:**
   - Bobot kriteria menentukan seberapa besar pengaruh masing-masing kriteria
   - Contoh: Jika kriteria "Jumlah Korban" memiliki bobot 0,35 (35%), maka lokasi dengan jumlah korban banyak akan mendapat pengaruh lebih besar
   - Jika bobot pada kriteria "Aksesibilitas" tinggi, maka lokasi dengan aksesibilitas buruk akan didahulukan

4. **Kombinasi semua kriteria:**
   - TOPSIS melihat keseluruhan nilai lokasi terhadap semua kriteria secara bersamaan
   - Lokasi yang konsisten baik di sebagian besar kriteria (terutama yang bobotnya tinggi) akan mendapat ranking lebih tinggi

**Contoh:**
Jika Lokasi A mendapatkan ranking 1 dengan nilai preferensi 0,85, artinya:
- Lokasi A memiliki nilai tinggi pada kriteria benefit (misal: 400 korban, kerusakan parah, urgensi tinggi)
- Lokasi A memiliki nilai rendah pada kriteria cost (misal: aksesibilitas sangat sulit)
- Kombinasi nilai-nilai tersebut, sesuai dengan bobot kriteria, membuat Lokasi A menjadi paling prioritas

---

## 10. Struktur Database (Singkat)

### 10.1 Tabel-tabel Utama

**users**
- id (primary key)
- username
- password (di-hash dengan bcrypt)
- role (admin/user)
- Fungsi: Menyimpan data akun pengguna. Setiap user hanya bisa melihat data miliknya sendiri.

**kriteria**
- id_kriteria (primary key)
- user_id (foreign key ke users)
- kode_kriteria (contoh: C1, C2)
- nama_kriteria (contoh: Jumlah Korban)
- jenis (benefit/cost)
- satuan (contoh: Jiwa, Skala 1-5)
- Fungsi: Menyimpan daftar kriteria penilaian

**alternatif**
- id_alternatif (primary key)
- user_id (foreign key ke users)
- nama_alternatif (nama lokasi)
- Fungsi: Menyimpan daftar lokasi terdampak yang akan dievaluasi

**nilai_alternatif**
- id (primary key)
- user_id (foreign key ke users)
- id_alternatif (foreign key ke alternatif)
- id_kriteria (foreign key ke kriteria)
- nilai (nilai penilaian)
- Fungsi: Menyimpan nilai penilaian setiap lokasi terhadap setiap kriteria. Ini adalah matriks penilaian.

**ahp_kriteria**
- id (primary key)
- user_id (foreign key ke users)
- id_kriteria_1 (foreign key ke kriteria)
- id_kriteria_2 (foreign key ke kriteria)
- nilai_perbandingan (nilai perbandingan berpasangan)
- Fungsi: Menyimpan matriks perbandingan AHP yang diinput pengguna

**bobot_kriteria**
- id (primary key)
- user_id (foreign key ke users)
- id_kriteria (foreign key ke kriteria)
- nilai_bobot (bobot prioritas hasil AHP)
- consistency_ratio (nilai CR)
- Fungsi: Menyimpan hasil perhitungan bobot AHP yang digunakan pada tahap TOPSIS

**hasil_ranking**
- id (primary key)
- user_id (foreign key ke users)
- id_alternatif (foreign key ke alternatif)
- nilai_preferensi (nilai V hasil TOPSIS)
- ranking (peringkat 1, 2, 3, dst.)
- Fungsi: Menyimpan hasil akhir ranking dari perhitungan TOPSIS

**logistik**
- id_logistik (primary key)
- user_id (foreign key ke users)
- nama_logistik (contoh: Beras, Minyak, Obat)
- satuan (contoh: Karung, Liter, Box)
- stok (jumlah stok)
- Fungsi: Menyimpan data inventaris bantuan untuk referensi distribusi

**ri_values**
- n (jumlah kriteria)
- ri (nilai Random Index)
- Fungsi: Menyimpan nilai indeks acak untuk perhitungan Consistency Ratio

### 10.2 Hubungan Antar Tabel

```
users (1) ----< (n) kriteria
users (1) ----< (n) alternatif
users (1) ----< (n) nilai_alternatif
users (1) ----< (n) ahp_kriteria
users (1) ----< (n) bobot_kriteria
users (1) ----< (n) hasil_ranking
users (1) ----< (n) logistik

kriteria (1) ----< (n) nilai_alternatif
kriteria (1) ----< (n) ahp_kriteria
kriteria (1) ----< (n) bobot_kriteria

alternatif (1) ----< (n) nilai_alternatif
alternatif (1) ----< (n) hasil_ranking
```

Hubungan utama:
- Setiap user memiliki banyak kriteria, alternatif, nilai penilaian, dan data perhitungan
- Setiap kriteria dapat digunakan di banyak nilai penilaian dan perhitungan AHP
- Setiap alternatif (lokasi) dapat memiliki banyak nilai penilaian dan hasil ranking
- Bobot kriteria menghubungkan hasil AHP dengan TOPSIS

---

## 11. Penjelasan Bagian Coding AHP dan TOPSIS

### 11.1 File AHP: classes/ahp_calculator.php

Kelas **AHPCalculator** menangani seluruh proses perhitungan AHP.

**Metode utama: calculate()**
Metode ini mengembalikan array berisi:
- matrix: matriks perbandingan asli
- normalized_matrix: matriks setelah normalisasi
- eigen_values: nilai eigen
- weights: bobot prioritas
- ci: Consistency Index
- cr: Consistency Ratio

**Alur perhitungan di dalam kelas:**

1. **normalizeMatrix()**
   - Menjumlahkan setiap kolom matriks perbandingan
   - Membagi setiap elemen dengan jumlah kolomnya
   - Hasil: matriks ternormalisasi

2. **calculateEigenValues()**
   - Menjumlahkan setiap baris matriks ternormalisasi
   - Menormalisasi dengan jumlah total seluruh baris
   - Hasil: eigen value yang akan menjadi bobot

3. **calculateWeights()**
   - Menghitung bobot dari eigen value
   - Menghitung lambda_max untuk mendapatkan CI
   - Mengambil nilai RI dari tabel ri_values di database
   - Menghitung CR = CI / RI
   - Memeriksa konsistensi (CR < 0,1)

4. **isConsistent()**
   - Mengembalikan true jika CR < 0,1
   - Mengembalikan false jika CR >= 0,1

**Lokasi file:** `C:\xampp\htdocs\Web_Sistem\classes\ahp_calculator.php`

### 11.2 File TOPSIS: classes/topsis_calculator.php

Kelas **TOPSISCalculator** menangani seluruh proses perhitungan TOPSIS.

**Metode utama: calculate()**
Metode ini mengembalikan array berisi:
- normalized_matrix: matriks ternormalisasi
- weighted_matrix: matriks terbobot
- ideal_positive: solusi ideal positif (A+)
- ideal_negative: solusi ideal negatif (A-)
- distances_positive: jarak D+ ke A+
- distances_negative: jarak D- ke A-
- preference_scores: nilai preferensi V yang sudah diurutkan

**Alur perhitungan di dalam kelas:**

1. **normalizeDecisionMatrix()**
   - Menghitung akar kuadrat jumlah kuadrat setiap kolom
   - Membagi setiap nilai dengan akar kuadrat tersebut
   - Hasil: matriks ternormalisasi (r_ij)

2. **calculateWeightedMatrix()**
   - Mengalikan matriks ternormalisasi dengan bobot kriteria
   - Rumus: y_ij = r_ij × w_j
   - Hasil: matriks terbobot (y_ij)

3. **calculateIdealSolutions()**
   - Menentukan solusi ideal positif A+ dan negatif A-
   - Untuk kriteria benefit: A+ = max, A- = min
   - Untuk kriteria cost: A+ = min, A- = max
   - Hasil: array A+ dan A-

4. **calculateDistances()**
   - Menghitung jarak Euclidean setiap alternatif ke A+ (D+)
   - Menghitung jarak Euclidean setiap alternatif ke A- (D-)
   - Rumus D+ = √(Σ(y_ij - A+_j)²)
   - Rumus D- = √(Σ(y_ij - A-_j)²)

5. **calculatePreferenceScores()**
   - Menghitung nilai preferensi V = D- / (D+ + D-)
   - Mengurutkan hasil dari terbesar ke terkecil (arsort)
   - Hasil: ranking akhir lokasi

**Lokasi file:** `C:\xampp\htdocs\Web_Sistem\classes\topsis_calculator.php`

### 11.3 Integrasi dengan Halaman: pages/input_ahp.php

Halaman ini bertindak sebagai controller untuk AHP:
1. Menerima input matriks perbandingan dari form
2. Menyimpan matriks ke tabel ahp_kriteria
3. Memanggil kelas AHPCalculator untuk menghitung bobot
4. Menyimpan hasil bobot ke tabel bobot_kriteria
5. Menampilkan hasil CR dan status konsistensi

### 11.4 Integrasi dengan Halaman: pages/hasil.php

Halaman ini bertindak sebagai controller untuk TOPSIS:
1. Mengambil data matriks AHP dari tabel ahp_kriteria
2. Menghitung ulang AHP untuk mendapatkan matriks dan CR
3. Mengambil data penilaian dari tabel nilai_alternatif
4. Mengambil bobot kriteria dari tabel bobot_kriteria
5. Memanggil kelas TOPSISCalculator dengan data yang sudah dikumpulkan
6. Menyimpan hasil ranking ke tabel hasil_ranking
7. Menampilkan seluruh hasil perhitungan dalam bentuk tabel dan grafik

### 11.5 Catatan untuk Presentasi ke Dosen

Jika ditanya tentang implementasi coding:
- AHP diimplementasikan dalam kelas AHPCalculator dengan metode calculate() yang mengembalikan matriks, bobot, CI, dan CR
- TOPSIS diimplementasikan dalam kelas TOPSISCalculator dengan metode calculate() yang mengembalikan matriks normalisasi, matriks terbobot, solusi ideal, jarak, dan nilai preferensi
- Kedua kelas menggunakan prepared statements untuk keamanan dan mencegah SQL injection
- Perhitungan dilakukan secara otomatis setelah data diinput, tidak perlu rumus manual di Excel
- Database digunakan untuk menyimpan seluruh data dan hasil perhitungan

---

## 12. Alur Kerja yang Benar

Untuk mendapatkan hasil perhitungan yang akurat, ikuti urutan berikut:

```
1. Data Kriteria → Tambah 5 kriteria penilaian
          ↓
2. Lokasi Terdampak → Tambah daftar lokasi/desa
          ↓
3. Penilaian Alternatif → Input nilai setiap lokasi per kriteria
          ↓
4. Perbandingan Berpasangan (AHP) → Input matriks, hitung bobot, pastikan CR < 0,1
          ↓
5. Hasil & Ranking (TOPSIS) → Lihat ranking lokasi prioritas
          ↓
6. Data Logistik → Cek inventaris bantuan untuk distribusi
```

Catatan: Langkah 1-4 harus dilakukan secara berurutan. Setelah data penilaian diinput, langkah AHP dan TOPSIS dapat dijalankan kapan saja tanpa perlu input ulang.

---

## 13. Tips untuk Presentasi

- Pastikan data kriteria dan lokasi sudah terisi sebelum masuk ke perhitungan AHP dan TOPSIS
- Perhatikan nilai Consistency Ratio, harus di bawah 0,1 agar hasil valid
- Tunjukkan grafik ranking di halaman hasil untuk visual yang lebih menarik
- Jelaskan alasan peringkat berdasarkan bobot kriteria dan nilai penilaian
- Coba tombol Cetak PDF dan Save Excel untuk menunjukkan fitur export
- Jika ingin reset kriteria, gunakan halaman Setup Kriteria untuk generate otomatis

---

## 14. Kontak

Proyek ini dikembangkan untuk **BPBD Kabupaten Minahasa**.

Untuk pertanyaan atau support, hubungi tim pengembang.

---

## License

Proyek ini adalah sistem proprietary untuk BPBD Kabupaten Minahasa.
