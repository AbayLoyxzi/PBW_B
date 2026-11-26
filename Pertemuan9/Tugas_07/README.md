# Sistem Informasi Akademik (CodeIgniter 4 & MySQL)
**Tugas 07 - Praktikum Pemrograman Berbasis Web (PBW)**

---

### Identitas Mahasiswa
- **Nama:** Akbar rais fadilla
- **NPM:** 4524210007
- **Mata Kuliah:** Praktikum Pemrograman Berbasis Web
- **Pertemuan:** Pertemuan 9 (Tugas 07)

---

## Daftar Isi
1. [Tentang Proyek](#tentang-proyek)
2. [Teknologi yang Digunakan](#teknologi-yang-digunakan)
3. [Basis Data & Struktur Tabel](#basis-data--struktur-tabel)
4. [Tampilan Halaman Aplikasi](#tampilan-halaman-aplikasi)
5. [Alur dan Pemakaian Fitur](#alur-dan-pemakaian-fitur)
6. [Instalasi dan Cara Menjalankan](#instalasi-dan-cara-menjalankan)

---

## Tentang Proyek
Aplikasi ini merupakan sistem informasi akademik sederhana yang dibangun menggunakan framework **CodeIgniter 4** dengan arsitektur MVC (Model-View-Controller) dan basis data **MySQL**. Sistem ini menyediakan fungsionalitas manajemen data mahasiswa, dashboard monitoring statistik akademik, serta integrasi formulir input data secara langsung ke database.

---

## Teknologi yang Digunakan
- **Backend:** PHP 8.2 (CodeIgniter 4)
- **Frontend:** HTML5, CSS3
- **Database:** MySQL / MariaDB (XAMPP)
- **Database Management Tool:** phpMyAdmin
- **Local Server:** Apache / PHP Spark

---

## Basis Data & Struktur Tabel

Database yang digunakan bernama `akademik`, memiliki tabel utama `mahasiswa` serta tabel penunjang seperti `dosen` dan `mata_kuliah`.

### 1. Struktur Database `akademik`
Tabel yang ada di dalam database `akademik`:
- `mahasiswa`: Menyimpan identitas mahasiswa (NIM, Nama, Email, Prodi, Angkatan, IPK).
- `dosen`: Menyimpan data pengajar/dosen.
- `mata_kuliah`: Menyimpan data mata kuliah.

![Struktur Database akademik](screenshots/06_database_akademik_structure.png)

### 2. Struktur Kolom Tabel `mahasiswa`
Tabel `mahasiswa` dirancang dengan skema atribut sebagai berikut:
- `id` (bigint(20), Primary Key, Auto Increment)
- `nim` (varchar(15), Unique, Not Null)
- `nama` (varchar(100), Not Null)
- `email` (varchar(120), Unique, Not Null)
- `prodi` (varchar(80), Not Null)
- `angkatan` (year(4), Not Null)
- `ipk` (decimal(3,2), Default 0.00)

![Struktur Kolom Tabel mahasiswa](screenshots/07_database_tabel_mahasiswa_structure.png)

### 3. Data Tersimpan pada Database (phpMyAdmin)
Tampilan data record mahasiswa yang tersimpan secara langsung di tabel `mahasiswa`:

![Data Mahasiswa di phpMyAdmin](screenshots/08_database_tabel_mahasiswa_data.png)

---

## Tampilan Halaman Aplikasi

### 1. Halaman Dashboard Akademik (`/dashboard`)
Halaman ini menyajikan kartu ringkasan (KPI cards) dari metrik utama akademik seperti jumlah Mahasiswa, Dosen, Mata Kuliah, dan KRS.

![Halaman Dashboard](screenshots/01_halaman_dashboard.png)

### 2. Halaman Data Mahasiswa (`/mahasiswa`)
Halaman utama yang menampilkan daftar seluruh data mahasiswa yang diambil secara dinamis dari database MySQL menggunakan `MahasiswaModel`.

![Halaman Data Mahasiswa](screenshots/02_halaman_data_mahasiswa.png)

### 3. Halaman Form Tambah Mahasiswa (`/mahasiswa/tambah`)
Formulir input data untuk menambahkan mahasiswa baru ke dalam sistem akademik.

![Form Tambah Mahasiswa](screenshots/03_form_tambah_mahasiswa_kosong.png)

---

## Alur dan Pemakaian Fitur

### Fitur 1: Melihat Dashboard & Statistik Akademik
- Akses URL: `http://localhost:8080/index.php/dashboard`
- Pengguna dapat melihat statistik jumlah total mahasiswa, dosen, mata kuliah, dan KRS yang terdata di institusi.

### Fitur 2: Menampilkan dan Memonitor Data Mahasiswa
- Akses URL: `http://localhost:8080/index.php/mahasiswa`
- Sistem membaca tabel `mahasiswa` melalui controller `MahasiswaController::index` dan mem-parsing hasilnya ke dalam tabel HTML yang rapi lengkap dengan NIM, Nama, Email, Prodi, Angkatan, dan IPK.

### Fitur 3: Input Data Mahasiswa Baru (Create)
1. Pada halaman daftar mahasiswa, klik tombol **"Tambah Mahasiswa"** atau buka URL `/mahasiswa/tambah`.
2. Masukkan data identitas mahasiswa secara lengkap pada form input:
   - **NIM:** `4524210007`
   - **Nama:** `Akbar rais fadilla`
   - **Email:** `akbar.rais@gmail.com`
   - **Prodi:** `Teknik Informatika`
   - **Angkatan:** `2024`
   - **IPK:** `3.95`

![Pengisian Form Tambah Mahasiswa](screenshots/04_form_input_data_mahasiswa.png)

3. Klik tombol **"Simpan"**. Data akan dikirimkan melalui metode HTTP `POST` menuju endpoint `/mahasiswa/simpan`.
4. `MahasiswaController::store` menangkap data request dan menyimpannya ke database melalui method `$model->insert($data)`.
5. Setelah penyimpanan berhasil, pengguna diarahkan kembali (`redirect`) ke halaman data mahasiswa, di mana data yang baru dimasukkan langsung tampil pada baris tabel:

![Data Mahasiswa Setelah Ditambahkan](screenshots/05_data_mahasiswa_setelah_ditambah.png)

### Fitur 4: Verifikasi Penyimpanan Data di Database
Data yang dimasukkan melalui web form otomatis tersinkronisasi dan tercatat ke database MySQL secara permanen. Hal ini dapat diverifikasi langsung melalui phpMyAdmin pada tabel `mahasiswa`.

![Verifikasi Data di phpMyAdmin](screenshots/08_database_tabel_mahasiswa_data.png)

---

## Instalasi dan Cara Menjalankan

### 1. Prasyarat
- XAMPP (Apache & MySQL)
- PHP versi 8.2 atau lebih tinggi
- Web Browser (Google Chrome, Microsoft Edge, dll.)

### 2. Pengaturan Basis Data
1. Buka control panel XAMPP dan aktifkan modul **Apache** dan **MySQL**.
2. Masuk ke phpMyAdmin melalui browser: `http://localhost/phpmyadmin/`.
3. Buat database baru dengan nama `akademik`.
4. Buat tabel `mahasiswa` dengan query SQL berikut:
```sql
CREATE TABLE `mahasiswa` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nim` varchar(15) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(120) NOT NULL,
  `prodi` varchar(80) NOT NULL,
  `angkatan` year(4) NOT NULL,
  `ipk` decimal(3,2) DEFAULT 0.00,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nim` (`nim`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
```

### 3. Konfigurasi Aplikasi
Pastikan file konfigurasi `.env` memiliki pengaturan database yang sesuai:
```ini
database.default.hostname = localhost
database.default.database = akademik
database.default.username = root
database.default.password = 
database.default.DBDriver = MySQLi
database.default.port = 3306
```

### 4. Menjalankan Server
Jalankan server pengembangan bawaan CodeIgniter:
```bash
php spark serve
```
Atau akses langsung melalui root web server Apache XAMPP:
```
http://localhost/Kuliah/Semester_5/PBW_Praktek/Pertemuan9/Tugas_07/public/
```

### 5. Mengakses Halaman
- Dashboard: `http://localhost:8080/index.php/dashboard`
- Data Mahasiswa: `http://localhost:8080/index.php/mahasiswa`
- Tambah Mahasiswa: `http://localhost:8080/index.php/mahasiswa/tambah`
