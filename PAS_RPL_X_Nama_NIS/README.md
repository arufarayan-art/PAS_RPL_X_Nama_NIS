# PAS Praktik RPL — Kelas X (Paket 6)

- **Nama:** Isi nama Anda
- **NIS:** Isi NIS Anda
- **Kelas:** X RPL

## Judul Proyek

Database dan Halaman Daftar Kitab Toko Pondok

## Fungsi Proyek

Aplikasi web sederhana untuk menampilkan daftar kitab beserta kode, judul, harga, dan bidang ilmu kitab. Data ditampilkan dari database MySQL `db_tokokitab_x` melalui relasi tabel `kitab` dan `bidang`.

## Teknologi

- PHP
- MySQL
- PDO
- HTML semantik
- CSS
- XAMPP

## Struktur Folder

```text
PAS_RPL_X_Nama_NIS/
├── database.sql
├── koneksi.php
├── index.php
├── style.css
└── README.md
```

## Cara Menjalankan

1. Salin folder proyek ini ke `C:\xampp\htdocs\`.
2. Jalankan **Apache** dan **MySQL** pada XAMPP Control Panel.
3. Impor database menggunakan petunjuk di bagian berikut.
4. Buka browser dan akses `http://localhost/PAS_RPL_X_Nama_NIS/`.

> Sesuaikan nama folder dan URL dengan nama folder proyek yang Anda gunakan.

## Cara Mengimpor Database

1. Buka `http://localhost/phpmyadmin`.
2. Masuk ke menu **Import**.
3. Pilih file `database.sql` dari folder proyek.
4. Klik **Import** atau **Go**.
5. Database `db_tokokitab_x`, tabel `bidang`, tabel `kitab`, data awal, dan foreign key akan dibuat.

## Penjelasan Struktur Database

Database terdiri dari dua tabel:

- **bidang**: tabel induk yang menyimpan ID bidang dan nama bidang.
- **kitab**: tabel anak yang menyimpan kode, judul kitab, harga, dan ID bidang.

Relasi kedua tabel adalah **one-to-many**: satu bidang dapat memiliki banyak kitab. Kolom `kitab.id_bidang` merupakan foreign key yang merujuk ke `bidang.id_bidang`.

Tabel `bidang` dibuat terlebih dahulu agar dapat menjadi referensi foreign key saat tabel `kitab` dibuat. Data bidang juga diisi sebelum data kitab supaya referensi relasi tersedia.

## Penjelasan JOIN

Query pada `index.php` menggunakan `INNER JOIN` untuk menggabungkan data dari tabel `kitab` dan `bidang` berdasarkan kecocokan `id_bidang`. Dengan demikian, kolom bidang pada tabel tampilan berisi nama bidang (misalnya Fiqih atau Akhlak), bukan hanya ID.

Data diurutkan berdasarkan nama bidang secara alfabetis, kemudian judul kitab secara alfabetis. PHP mengambil seluruh hasil query menggunakan `fetchAll()` dan menampilkan data dengan perulangan `foreach`.

## Keamanan dan Format Tampilan

- Koneksi database menggunakan PDO.
- PDO menggunakan mode error exception.
- Teks yang ditampilkan di HTML diproses dengan `htmlspecialchars()`.
- Harga ditampilkan dalam format Rupiah, contohnya `Rp15.000`.
- CSS menggunakan `box-sizing: border-box`, kartu konten dengan lebar maksimal 740px, dan tabel dengan garis setiap sel.

## Data Contoh

| Kode | Judul Kitab | Bidang | Harga |
|---|---|---|---:|
| AKH-01 | Akhlaq lil Banin | Akhlak | Rp14.000 |
| BAR-01 | Al-Ajurumiyah | Bahasa Arab | Rp12.000 |
| BAR-02 | Al-Amtsilah At-Tashrifiyah | Bahasa Arab | Rp18.000 |
| FQH-02 | Fathul Qarib | Fiqih | Rp35.000 |
| FQH-01 | Safinatun Najah | Fiqih | Rp15.000 |

## Catatan

Konfigurasi koneksi mengikuti soal praktik: host `localhost`, username `root`, dan password kosong (konfigurasi umum XAMPP). Jika MySQL lokal menggunakan password, sesuaikan `koneksi.php` sebelum menjalankan proyek.
