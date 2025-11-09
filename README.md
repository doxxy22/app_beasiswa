# Aplikasi Manajemen Beasiswa Siswa Terbaik

Aplikasi web untuk manajemen pencatatan beasiswa siswa terbaik yang dibangun dengan PHP, MySQL, dan CSS modern.

## Fitur Utama

### 1. Manajemen Data Siswa
- ✅ Tambah, edit, hapus, dan lihat data siswa
- Kolom: NIS, Nama, Kelas, Jurusan, Nilai Rata-Rata, Prestasi, Beasiswa yang diterima, Semester

### 2. Manajemen Data Beasiswa
- ✅ Tambah, edit, dan hapus jenis beasiswa
- Kolom: Nama Beasiswa, Kuota, Jumlah Dana, Syarat Minimal Nilai, Deskripsi

### 3. Pemilihan Otomatis Siswa Terbaik
- ✅ Urutkan siswa berdasarkan nilai tertinggi
- ✅ Tampilkan top 5 siswa terbaik di dashboard
- ✅ Badge khusus untuk peringkat 1, 2, dan 3

### 4. Laporan & Analisis
- ✅ Tampilkan daftar penerima beasiswa per semester
- ✅ Ekspor ke format PDF (menggunakan jsPDF)
- ✅ Ekspor ke format CSV
- ✅ Statistik total penerima dan total dana

### 5. Dashboard Utama
- ✅ Statistik singkat (jumlah siswa, jumlah beasiswa, penerima beasiswa, persentase)
- ✅ Top 5 siswa terbaik
- ✅ Daftar beasiswa dengan informasi kuota
- ✅ Desain modern dengan animasi ringan

### 6. Autentikasi Admin
- ✅ Login dan logout admin
- ✅ Hanya admin yang bisa menambah atau menghapus data
- ✅ Password di-hash menggunakan bcrypt

## Teknologi yang Digunakan

- **Backend**: PHP 7.4+
- **Database**: MySQL
- **Frontend**: HTML5, CSS3, JavaScript
- **Icons**: Font Awesome 6.4.0
- **PDF Export**: jsPDF dengan AutoTable plugin
- **Styling**: Custom CSS dengan desain biru lembut

## Instalasi

### Prasyarat
- XAMPP (PHP 7.4+ dan MySQL)
- Web browser modern

### Langkah Instalasi

1. **Clone atau download project ini**
   ```bash
   # Jika menggunakan git
   git clone <repository-url>
   # Atau extract file ZIP ke folder htdocs
   ```

2. **Pindahkan folder ke htdocs**
   ```
   C:\xampp\htdocs\beasiswa_app
   ```

3. **Buat database**
   - Buka phpMyAdmin: `http://localhost/phpmyadmin`
   - Import file `database.sql` atau
   - Jalankan perintah SQL berikut:
   ```sql
   CREATE DATABASE beasiswa_db;
   ```
   - Kemudian import file `database.sql`

4. **Konfigurasi Database**
   - Buka file `config/database.php`
   - Sesuaikan konfigurasi jika perlu:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   define('DB_NAME', 'beasiswa_db');
   ```

5. **Start XAMPP**
   - Start Apache
   - Start MySQL

6. **Akses Aplikasi**
   - Buka browser
   - Akses: `http://localhost/beasiswa_app`

## Login Default

- **Username**: `admin`
- **Password**: `admin123`

> **PENTING**: Ubah password default setelah login pertama kali untuk keamanan!

## Struktur Folder

```
beasiswa_app/
│
├── assets/
│   ├── css/
│   │   └── style.css          # Styling utama
│   └── js/
│       └── script.js          # JavaScript untuk interaktivitas
│
├── config/
│   └── database.php           # Konfigurasi database
│
├── includes/
│   ├── navbar.php             # Navbar component
│   └── sidebar.php            # Sidebar component
│
├── database.sql               # File SQL untuk database
│
├── index.php                  # Dashboard utama
├── login.php                  # Halaman login
├── logout.php                 # Logout handler
├── siswa.php                  # Manajemen data siswa
├── beasiswa.php               # Manajemen data beasiswa
├── laporan.php                # Laporan penerima beasiswa
│
└── README.md                  # Dokumentasi
```

## Fitur Desain

- ✅ Desain biru lembut dengan gradient
- ✅ Sidebar navigasi interaktif
- ✅ Responsive design (mobile-friendly)
- ✅ Animasi ringan dan smooth transitions
- ✅ Icons Font Awesome yang menarik
- ✅ Card-based layout
- ✅ Modern UI/UX

## Penggunaan

### Menambah Data Siswa
1. Klik menu "Data Siswa"
2. Klik tombol "Tambah Siswa"
3. Isi formulir dengan data siswa
4. Pilih beasiswa (opsional)
5. Klik "Simpan"

### Menambah Data Beasiswa
1. Klik menu "Data Beasiswa"
2. Klik tombol "Tambah Beasiswa"
3. Isi formulir dengan data beasiswa
4. Klik "Simpan"

### Melihat Laporan
1. Klik menu "Laporan"
2. Pilih semester (opsional)
3. Klik "Ekspor PDF" atau "Ekspor CSV" untuk download

### Dashboard
- Menampilkan statistik keseluruhan
- Top 5 siswa terbaik
- Daftar beasiswa dengan informasi kuota

## Keamanan

- ✅ Password di-hash menggunakan `password_hash()` (bcrypt)
- ✅ Session management untuk autentikasi
- ✅ Prepared statements untuk mencegah SQL injection
- ✅ Input validation dan sanitization
- ✅ XSS protection dengan `htmlspecialchars()`

## Perbaikan dan Pengembangan

### Fitur yang Dapat Ditambahkan
- [ ] Reset password admin
- [ ] Upload foto siswa
- [ ] Notifikasi email
- [ ] Grafik dan chart statistik
- [ ] Multi-user dengan role berbeda
- [ ] Backup database otomatis
- [ ] Pencarian dan filter advanced

### Bug Fixes
Jika menemukan bug, silakan buat issue di repository atau hubungi developer.

## Lisensi

Aplikasi ini dibuat untuk keperluan edukasi dan dapat digunakan secara bebas.

## Kontak

Untuk pertanyaan atau dukungan, silakan hubungi developer.

---

**Selamat menggunakan Aplikasi Manajemen Beasiswa!** 🎓

