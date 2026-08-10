# Panduan Testing Aplikasi Beasiswa dengan Selenium IDE

## Daftar Isi
1. [Instalasi Selenium IDE](#instalasi-selenium-ide)
2. [Persiapan Testing](#persiapan-testing)
3. [Menggunakan Test Plan](#menggunakan-test-plan)
4. [Menggunakan Script Selenium IDE](#menggunakan-script-selenium-ide)
5. [Menjalankan Test Cases](#menjalankan-test-cases)
6. [Troubleshooting](#troubleshooting)

---

## Instalasi Selenium IDE

### Untuk Chrome/Edge:
1. Buka Chrome Web Store atau Edge Add-ons
2. Cari "Selenium IDE"
3. Klik "Add to Chrome" atau "Get"
4. Tunggu instalasi selesai
5. Icon Selenium IDE akan muncul di toolbar browser

### Untuk Firefox:
1. Buka Firefox Add-ons (https://addons.mozilla.org)
2. Cari "Selenium IDE"
3. Klik "Add to Firefox"
4. Restart browser jika diperlukan

### Verifikasi Instalasi:
- Klik icon Selenium IDE di toolbar
- Window Selenium IDE akan terbuka
- Jika berhasil, Anda akan melihat interface Selenium IDE

---

## Persiapan Testing

### 1. Pastikan Aplikasi Berjalan
```bash
# Pastikan XAMPP sudah running
# Apache: Running
# MySQL: Running

# Akses aplikasi di browser:
http://localhost/beasiswa_app
```

### 2. Setup Database
- Pastikan database sudah di-import (`database.sql`)
- Pastikan ada data default admin:
  - Username: `admin`
  - Password: `admin123`

### 3. Persiapan Test Data
Sebelum menjalankan test, pastikan:
- Database dalam kondisi bersih atau memiliki data test yang konsisten
- Jika perlu, reset database sebelum menjalankan test suite

---

## Menggunakan Test Plan

### File: `TEST_PLAN.md`

Test Plan berisi:
- **27 Test Cases** yang mencakup semua fitur aplikasi
- **Prioritas:** Critical, High, Medium, Low
- **Detail steps** untuk setiap test case
- **Expected results** untuk validasi

### Cara Menggunakan:
1. Buka file `TEST_PLAN.md`
2. Pilih test case yang ingin diuji
3. Ikuti steps yang tertera
4. Bandingkan hasil dengan expected result
5. Catat jika ada perbedaan (bug)

### Contoh Test Case:
```
TC-001: Login dengan Kredensial Valid
Priority: Critical
Steps:
  1. Buka halaman login
  2. Input username: admin
  3. Input password: admin123
  4. Klik tombol "Masuk"
Expected Result:
  - Redirect ke dashboard
  - Menampilkan nama admin di navbar
```

---

## Menggunakan Script Selenium IDE

### File: `beasiswa_app_test.side`

File ini berisi script Selenium IDE dalam format JSON yang dapat di-import langsung.

### Cara Import Script:

1. **Buka Selenium IDE**
   - Klik icon Selenium IDE di browser
   - Atau tekan `Ctrl+Shift+S` (Chrome) / `Ctrl+Alt+S` (Firefox)

2. **Import Test Suite**
   - Klik menu "..." (three dots) di pojok kanan atas
   - Pilih "Open Project"
   - Pilih file `beasiswa_app_test.side`
   - Test suite akan dimuat

3. **Verifikasi Import**
   - Anda akan melihat daftar test cases di panel kiri
   - Ada beberapa test suites yang sudah dikonfigurasi

### Test Suites yang Tersedia:

1. **All Tests** - Menjalankan semua test cases
2. **Authentication Tests** - Test login/logout
3. **CRUD Operations Tests** - Test tambah/edit data
4. **Dashboard & Navigation Tests** - Test dashboard dan navigasi
5. **Laporan Tests** - Test fitur laporan

---

## Menjalankan Test Cases

### Cara 1: Menjalankan Test Suite Lengkap

1. Buka Selenium IDE
2. Pilih test suite "All Tests" dari dropdown
3. Klik tombol "Play" (▶) atau tekan `Ctrl+R`
4. Selenium IDE akan menjalankan semua test secara berurutan
5. Lihat hasil di panel "Log" dan "Output"

### Cara 2: Menjalankan Test Case Individual

1. Buka Selenium IDE
2. Pilih test case tertentu (contoh: "TC-001: Login dengan Kredensial Valid")
3. Klik tombol "Play" untuk test case tersebut
4. Test akan berjalan dan hasil ditampilkan

### Cara 3: Menjalankan Test Suite Tertentu

1. Buka Selenium IDE
2. Pilih test suite dari dropdown (contoh: "Authentication Tests")
3. Klik tombol "Play"
4. Hanya test cases dalam suite tersebut yang akan dijalankan

### Memahami Hasil Test:

- **✅ PASS (Green)** - Test berhasil, sesuai expected result
- **❌ FAIL (Red)** - Test gagal, tidak sesuai expected result
- **⏸️ SKIP** - Test dilewati (jika ada error sebelumnya)

### Screenshot dan Logs:

- Selenium IDE otomatis mengambil screenshot saat test fail
- Lihat log detail di panel "Log" untuk debugging
- Check "Output" panel untuk informasi eksekusi

---

## Konfigurasi Test

### Mengubah Base URL

Jika aplikasi berjalan di URL berbeda:

1. Buka Selenium IDE
2. Klik menu "..." → "Settings"
3. Ubah "Base URL" menjadi URL aplikasi Anda
4. Atau edit langsung di file `.side`:
   ```json
   "url": "http://localhost/beasiswa_app"
   ```

### Mengubah Timeout

Jika test sering timeout:

1. Buka test suite settings
2. Ubah "Timeout" dari 300 menjadi nilai lebih besar (misal: 600)
3. Atau edit di file `.side`:
   ```json
   "timeout": 600
   ```

### Mengubah Kredensial Login

Jika kredensial berbeda:

1. Edit test case "test-login-valid"
2. Ubah value pada command "type" untuk username dan password
3. Atau buat variabel di Selenium IDE:
   - Klik "Variables" tab
   - Tambah variabel: `username` = `admin`
   - Tambah variabel: `password` = `admin123`
   - Gunakan `${username}` dan `${password}` di commands

---

## Menjalankan Test Secara Manual (Tanpa Selenium IDE)

Jika Anda ingin menjalankan test secara manual mengikuti Test Plan:

### 1. Login Test
```
1. Buka: http://localhost/beasiswa_app/login.php
2. Input username: admin
3. Input password: admin123
4. Klik "Masuk"
5. Verifikasi: Redirect ke dashboard, sidebar muncul
```

### 2. Dashboard Test
```
1. Setelah login, verifikasi:
   - 4 statistik cards muncul
   - Top 5 Siswa Terbaik muncul
   - Daftar Beasiswa muncul
```

### 3. CRUD Siswa Test
```
1. Klik menu "Data Siswa"
2. Klik "Tambah Siswa"
3. Isi form lengkap
4. Klik "Simpan"
5. Verifikasi: Success message muncul, data ada di tabel
```

### 4. CRUD Beasiswa Test
```
1. Klik menu "Data Beasiswa"
2. Klik "Tambah Beasiswa"
3. Isi form lengkap
4. Klik "Simpan"
5. Verifikasi: Success message muncul, data ada di tabel
```

### 5. Laporan Test
```
1. Klik menu "Laporan"
2. Verifikasi: Statistik dan tabel muncul
3. Pilih semester dari dropdown
4. Verifikasi: Data ter-filter
5. Klik "Ekspor PDF" atau "Ekspor CSV"
6. Verifikasi: File ter-download
```

---

## Troubleshooting

### Problem: Test Gagal - Element Not Found

**Solusi:**
- Pastikan aplikasi sudah running
- Check selector di Selenium IDE (mungkin perlu update)
- Pastikan halaman sudah fully loaded (tambah wait command)

### Problem: Test Timeout

**Solusi:**
- Increase timeout di test suite settings
- Pastikan aplikasi tidak lambat
- Check koneksi database

### Problem: Login Test Gagal

**Solusi:**
- Pastikan kredensial benar (admin/admin123)
- Check apakah session masih aktif (logout dulu)
- Pastikan database sudah di-setup dengan benar

### Problem: Data Tidak Muncul Setelah Add

**Solusi:**
- Check apakah data benar-benar tersimpan di database
- Pastikan tidak ada error di PHP
- Check browser console untuk JavaScript errors

### Problem: Export PDF/CSV Tidak Bekerja

**Solusi:**
- Pastikan jsPDF library ter-load
- Check browser console untuk errors
- Pastikan ada data penerima beasiswa

### Problem: Selenium IDE Tidak Bisa Import File

**Solusi:**
- Pastikan file `.side` valid JSON
- Update Selenium IDE ke versi terbaru
- Coba import ulang atau buat project baru dan copy-paste commands

---

## Best Practices

### 1. Test Execution
- **Jalankan test suite lengkap** setelah perubahan besar
- **Jalankan test suite tertentu** untuk fitur yang diubah
- **Jalankan test individual** untuk debugging

### 2. Maintenance
- **Update selector** jika UI berubah
- **Backup test script** sebelum perubahan besar
- **Document custom test cases** yang ditambahkan

### 3. Reporting
- **Screenshot** saat test fail untuk dokumentasi bug
- **Catat hasil test** dalam format yang mudah dibaca
- **Prioritaskan** bug critical dan high priority

### 4. Data Management
- **Reset database** sebelum test suite lengkap
- **Gunakan test data** yang konsisten
- **Cleanup** data test setelah selesai (opsional)

---

## Tips & Trik

### 1. Recording Test Baru
- Gunakan Selenium IDE recorder untuk test case baru
- Edit commands yang di-record untuk lebih robust
- Tambahkan wait commands untuk elemen yang load lambat

### 2. Debugging
- Gunakan "Pause" command untuk debug step-by-step
- Check "Log" panel untuk detail error
- Gunakan "Execute Script" untuk custom JavaScript

### 3. Reusability
- Buat test case "login" terpisah dan gunakan "run" command
- Gunakan variables untuk data yang sering digunakan
- Buat test suite modular (authentication, CRUD, dll)

### 4. Performance
- Jangan jalankan semua test setiap kali (gunakan test suite tertentu)
- Gunakan "persistSession: true" untuk menghindari login berulang
- Optimize wait times (jangan terlalu lama atau terlalu pendek)

---

## Referensi

- **Selenium IDE Documentation:** https://www.selenium.dev/selenium-ide/
- **Test Plan:** `TEST_PLAN.md`
- **Test Script:** `beasiswa_app_test.side`
- **Aplikasi README:** `README.md`

---

## Kontak & Support

Jika ada pertanyaan atau masalah dengan testing:
1. Check dokumentasi di atas
2. Review Test Plan untuk detail test cases
3. Check troubleshooting section
4. Hubungi developer atau QA team

---

**Selamat Testing!** 🧪✨


