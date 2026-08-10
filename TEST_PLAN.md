# Test Plan - Aplikasi Manajemen Beasiswa

## 1. Informasi Umum

### 1.1 Tujuan Testing
Menguji fungsionalitas, keamanan, dan kegunaan aplikasi manajemen beasiswa untuk memastikan semua fitur bekerja dengan baik sebelum deployment.

### 1.2 Lingkup Testing
- **Fitur yang Diuji:**
  - Autentikasi (Login/Logout)
  - Dashboard dan Statistik
  - Manajemen Data Siswa (CRUD)
  - Manajemen Data Beasiswa (CRUD)
  - Laporan dan Ekspor Data
  - Navigasi dan UI/UX

### 1.3 Asumsi dan Prasyarat
- Aplikasi berjalan di `http://localhost/beasiswa_app`
- Database sudah di-setup dengan data default
- Kredensial default: username `admin`, password `admin123`
- Browser: Chrome/Firefox/Edge (untuk Selenium IDE)
- Selenium IDE extension sudah terinstall

### 1.4 Kriteria Kelulusan
- Semua test case kritis (Critical) harus PASS
- Minimal 90% test case harus PASS
- Tidak ada bug critical atau blocker

---

## 2. Test Cases

### 2.1 Modul Autentikasi

#### TC-001: Login dengan Kredensial Valid
- **Priority:** Critical
- **Precondition:** User belum login
- **Steps:**
  1. Buka halaman login (`login.php`)
  2. Input username: `admin`
  3. Input password: `admin123`
  4. Klik tombol "Masuk"
- **Expected Result:** 
  - Redirect ke dashboard (`index.php`)
  - Menampilkan nama admin di navbar
  - Sidebar navigasi muncul

#### TC-002: Login dengan Username Salah
- **Priority:** High
- **Precondition:** User belum login
- **Steps:**
  1. Buka halaman login
  2. Input username: `wrong_user`
  3. Input password: `admin123`
  4. Klik tombol "Masuk"
- **Expected Result:** 
  - Menampilkan error: "Username atau password salah!"
  - Tetap di halaman login

#### TC-003: Login dengan Password Salah
- **Priority:** High
- **Precondition:** User belum login
- **Steps:**
  1. Buka halaman login
  2. Input username: `admin`
  3. Input password: `wrong_pass`
  4. Klik tombol "Masuk"
- **Expected Result:** 
  - Menampilkan error: "Username atau password salah!"
  - Tetap di halaman login

#### TC-004: Login dengan Field Kosong
- **Priority:** Medium
- **Precondition:** User belum login
- **Steps:**
  1. Buka halaman login
  2. Biarkan username dan password kosong
  3. Klik tombol "Masuk"
- **Expected Result:** 
  - Browser validation mencegah submit
  - Atau menampilkan error: "Username dan password harus diisi!"

#### TC-005: Logout
- **Priority:** Critical
- **Precondition:** User sudah login
- **Steps:**
  1. Klik menu "Logout" di sidebar
- **Expected Result:** 
  - Redirect ke halaman login
  - Session dihapus
  - Tidak bisa akses halaman yang memerlukan login

---

### 2.2 Modul Dashboard

#### TC-006: Tampilan Dashboard
- **Priority:** Critical
- **Precondition:** User sudah login
- **Steps:**
  1. Akses dashboard (`index.php`)
- **Expected Result:** 
  - Menampilkan 4 statistik cards (Total Siswa, Jenis Beasiswa, Penerima Beasiswa, Persentase)
  - Menampilkan Top 5 Siswa Terbaik dengan badge ranking
  - Menampilkan Daftar Beasiswa dengan informasi kuota
  - Semua data ter-render dengan benar

#### TC-007: Navigasi dari Dashboard
- **Priority:** Medium
- **Precondition:** User sudah login, berada di dashboard
- **Steps:**
  1. Klik menu "Data Siswa" di sidebar
  2. Klik menu "Data Beasiswa" di sidebar
  3. Klik menu "Laporan" di sidebar
  4. Klik menu "Dashboard" di sidebar
- **Expected Result:** 
  - Setiap klik menu mengarah ke halaman yang benar
  - Sidebar tetap terlihat
  - Active state menu berubah sesuai halaman aktif

---

### 2.3 Modul Manajemen Data Siswa

#### TC-008: Tambah Data Siswa Baru
- **Priority:** Critical
- **Precondition:** User sudah login, berada di halaman Data Siswa
- **Steps:**
  1. Klik tombol "Tambah Siswa"
  2. Isi form:
     - NIS: `12345`
     - Nama: `Budi Santoso`
     - Kelas: `XII IPA 1`
     - Jurusan: `IPA`
     - Nilai Rata-rata: `85.5`
     - Semester: `Ganjil 2024`
     - Beasiswa: (pilih dari dropdown jika ada)
     - Prestasi: `Juara 1 Olimpiade Matematika`
  3. Klik tombol "Simpan"
- **Expected Result:** 
  - Menampilkan success message: "Data siswa berhasil ditambahkan!"
  - Data siswa muncul di tabel
  - Form tersembunyi setelah simpan

#### TC-009: Tambah Data Siswa dengan Field Wajib Kosong
- **Priority:** High
- **Precondition:** User sudah login, berada di halaman Data Siswa
- **Steps:**
  1. Klik tombol "Tambah Siswa"
  2. Biarkan NIS atau Nama kosong
  3. Klik tombol "Simpan"
- **Expected Result:** 
  - Browser validation mencegah submit
  - Atau menampilkan error: "NIS dan Nama harus diisi!"

#### TC-010: Edit Data Siswa
- **Priority:** Critical
- **Precondition:** User sudah login, ada minimal 1 data siswa
- **Steps:**
  1. Klik tombol "Edit" (ikon pensil) pada salah satu siswa
  2. Ubah nilai rata-rata menjadi `90.0`
  3. Klik tombol "Simpan"
- **Expected Result:** 
  - Menampilkan success message: "Data siswa berhasil diperbarui!"
  - Data di tabel ter-update
  - Nilai rata-rata berubah menjadi 90.0

#### TC-011: Hapus Data Siswa
- **Priority:** Critical
- **Precondition:** User sudah login, ada minimal 1 data siswa
- **Steps:**
  1. Klik tombol "Hapus" (ikon trash) pada salah satu siswa
  2. Konfirmasi di dialog
- **Expected Result:** 
  - Menampilkan success message: "Data siswa berhasil dihapus!"
  - Data siswa hilang dari tabel

#### TC-012: Hapus Data Siswa (Cancel)
- **Priority:** Low
- **Precondition:** User sudah login, ada minimal 1 data siswa
- **Steps:**
  1. Klik tombol "Hapus" pada salah satu siswa
  2. Cancel di dialog konfirmasi
- **Expected Result:** 
  - Dialog tertutup
  - Data siswa tetap ada di tabel

#### TC-013: Tampilan Daftar Siswa
- **Priority:** Medium
- **Precondition:** User sudah login, berada di halaman Data Siswa
- **Steps:**
  1. Lihat tabel daftar siswa
- **Expected Result:** 
  - Tabel menampilkan kolom: NIS, Nama, Kelas, Jurusan, Nilai Rata-rata, Beasiswa, Semester, Aksi
  - Data terurut berdasarkan nilai tertinggi
  - Badge warna untuk nilai dan beasiswa terlihat jelas

---

### 2.4 Modul Manajemen Data Beasiswa

#### TC-014: Tambah Data Beasiswa Baru
- **Priority:** Critical
- **Precondition:** User sudah login, berada di halaman Data Beasiswa
- **Steps:**
  1. Klik tombol "Tambah Beasiswa"
  2. Isi form:
     - Nama Beasiswa: `Beasiswa Prestasi`
     - Kuota: `10`
     - Jumlah Dana: `5000000`
     - Syarat Minimal Nilai: `80.0`
     - Deskripsi: `Beasiswa untuk siswa berprestasi`
  3. Klik tombol "Simpan"
- **Expected Result:** 
  - Menampilkan success message: "Data beasiswa berhasil ditambahkan!"
  - Data beasiswa muncul di tabel
  - Form tersembunyi setelah simpan

#### TC-015: Tambah Data Beasiswa dengan Field Wajib Kosong
- **Priority:** High
- **Precondition:** User sudah login, berada di halaman Data Beasiswa
- **Steps:**
  1. Klik tombol "Tambah Beasiswa"
  2. Biarkan Nama Beasiswa kosong
  3. Klik tombol "Simpan"
- **Expected Result:** 
  - Browser validation mencegah submit
  - Atau menampilkan error: "Nama beasiswa harus diisi!"

#### TC-016: Edit Data Beasiswa
- **Priority:** Critical
- **Precondition:** User sudah login, ada minimal 1 data beasiswa
- **Steps:**
  1. Klik tombol "Edit" pada salah satu beasiswa
  2. Ubah kuota menjadi `15`
  3. Klik tombol "Simpan"
- **Expected Result:** 
  - Menampilkan success message: "Data beasiswa berhasil diperbarui!"
  - Data di tabel ter-update
  - Kuota berubah menjadi 15

#### TC-017: Hapus Data Beasiswa
- **Priority:** Critical
- **Precondition:** User sudah login, ada minimal 1 data beasiswa yang TIDAK digunakan siswa
- **Steps:**
  1. Klik tombol "Hapus" pada beasiswa yang tidak digunakan
  2. Konfirmasi di dialog
- **Expected Result:** 
  - Menampilkan success message: "Data beasiswa berhasil dihapus!"
  - Data beasiswa hilang dari tabel

#### TC-018: Hapus Data Beasiswa yang Sedang Digunakan
- **Priority:** High
- **Precondition:** User sudah login, ada beasiswa yang digunakan oleh siswa
- **Steps:**
  1. Klik tombol "Hapus" pada beasiswa yang digunakan siswa
  2. Konfirmasi di dialog
- **Expected Result:** 
  - Menampilkan error: "Beasiswa ini sedang digunakan oleh siswa dan tidak dapat dihapus!"
  - Data beasiswa tetap ada di tabel

#### TC-019: Tampilan Daftar Beasiswa
- **Priority:** Medium
- **Precondition:** User sudah login, berada di halaman Data Beasiswa
- **Steps:**
  1. Lihat tabel daftar beasiswa
- **Expected Result:** 
  - Tabel menampilkan kolom: Nama Beasiswa, Kuota, Terpakai, Sisa, Jumlah Dana, Syarat Minimal Nilai, Deskripsi, Aksi
  - Badge warna untuk status kuota (hijau jika sisa > 0, merah jika sisa = 0)

---

### 2.5 Modul Laporan

#### TC-020: Tampilan Laporan Semua Semester
- **Priority:** Critical
- **Precondition:** User sudah login, berada di halaman Laporan
- **Steps:**
  1. Akses halaman laporan (`laporan.php`)
- **Expected Result:** 
  - Menampilkan statistik: Total Penerima dan Total Dana
  - Menampilkan tabel penerima beasiswa dengan semua kolom
  - Dropdown semester menampilkan "Semua Semester" (selected)

#### TC-021: Filter Laporan per Semester
- **Priority:** High
- **Precondition:** User sudah login, ada data penerima beasiswa dengan semester berbeda
- **Steps:**
  1. Pilih semester tertentu dari dropdown (contoh: "Ganjil 2024")
  2. Halaman otomatis reload
- **Expected Result:** 
  - Tabel hanya menampilkan penerima beasiswa dari semester yang dipilih
  - Statistik (Total Penerima, Total Dana) ter-update sesuai filter
  - Header tabel menampilkan semester yang dipilih

#### TC-022: Ekspor Laporan ke PDF
- **Priority:** High
- **Precondition:** User sudah login, ada data penerima beasiswa
- **Steps:**
  1. Klik tombol "Ekspor PDF"
- **Expected Result:** 
  - File PDF ter-download dengan nama `laporan_beasiswa_YYYY-MM-DD.pdf`
  - PDF berisi tabel lengkap dengan data penerima beasiswa
  - PDF memiliki header dan footer

#### TC-023: Ekspor Laporan ke CSV
- **Priority:** High
- **Precondition:** User sudah login, ada data penerima beasiswa
- **Steps:**
  1. Klik tombol "Ekspor CSV"
- **Expected Result:** 
  - File CSV ter-download dengan nama `laporan_beasiswa_YYYY-MM-DD.csv`
  - CSV berisi data lengkap dengan header
  - Data dapat dibuka di Excel/LibreOffice

#### TC-024: Ekspor Laporan dengan Filter Semester
- **Priority:** Medium
- **Precondition:** User sudah login, filter semester aktif
- **Steps:**
  1. Pilih semester tertentu
  2. Klik tombol "Ekspor PDF" atau "Ekspor CSV"
- **Expected Result:** 
  - File yang di-export hanya berisi data dari semester yang dipilih

---

### 2.6 Modul UI/UX dan Navigasi

#### TC-025: Responsive Sidebar Toggle
- **Priority:** Low
- **Precondition:** User sudah login
- **Steps:**
  1. Klik tombol hamburger menu di navbar
- **Expected Result:** 
  - Sidebar toggle (muncul/sembunyi)
  - Animasi smooth

#### TC-026: Validasi Form Real-time
- **Priority:** Medium
- **Precondition:** User sudah login, membuka form tambah/edit
- **Steps:**
  1. Coba submit form dengan field wajib kosong
- **Expected Result:** 
  - Browser menampilkan validation message
  - Form tidak ter-submit

#### TC-027: Alert Message Display
- **Priority:** Medium
- **Precondition:** User sudah login
- **Steps:**
  1. Lakukan aksi yang menghasilkan success/error message
- **Expected Result:** 
  - Alert message muncul dengan icon yang sesuai
  - Alert message dapat dilihat dengan jelas
  - Alert message hilang setelah beberapa detik atau saat refresh

---

## 3. Test Execution Strategy

### 3.1 Test Environment
- **Base URL:** `http://localhost/beasiswa_app`
- **Browser:** Chrome, Firefox, Edge (latest versions)
- **OS:** Windows 10/11
- **Tool:** Selenium IDE

### 3.2 Test Data
- **Admin Credentials:**
  - Username: `admin`
  - Password: `admin123`

- **Test Data Siswa:**
  - NIS: `12345`, `12346`, `12347`
  - Nama: `Budi Santoso`, `Siti Nurhaliza`, `Ahmad Dahlan`
  - Kelas: `XII IPA 1`, `XII IPS 1`
  - Jurusan: `IPA`, `IPS`
  - Nilai: `85.5`, `90.0`, `88.0`

- **Test Data Beasiswa:**
  - Nama: `Beasiswa Prestasi`, `Beasiswa KIP`
  - Kuota: `10`, `20`
  - Dana: `5000000`, `3000000`
  - Syarat Nilai: `80.0`, `75.0`

### 3.3 Test Execution Order
1. **Setup:** Login dengan kredensial valid
2. **Functional Tests:** 
   - Autentikasi
   - Dashboard
   - CRUD Siswa
   - CRUD Beasiswa
   - Laporan
3. **UI/UX Tests:** Navigasi, responsive, alerts
4. **Cleanup:** Logout

### 3.4 Regression Testing
- Jalankan semua test cases setelah setiap perubahan kode
- Fokus pada test cases Critical dan High priority

---

## 4. Bug Reporting Template

### Format Bug Report:
```
**Bug ID:** BUG-001
**Title:** [Ringkasan bug]
**Priority:** Critical/High/Medium/Low
**Module:** [Nama modul]
**Steps to Reproduce:**
1. [Step 1]
2. [Step 2]
3. [Step 3]
**Expected Result:** [Hasil yang diharapkan]
**Actual Result:** [Hasil yang terjadi]
**Screenshot:** [Jika ada]
**Browser/OS:** [Browser dan OS yang digunakan]
```

---

## 5. Test Metrics

### 5.1 Coverage
- **Total Test Cases:** 27
- **Critical:** 8
- **High:** 8
- **Medium:** 9
- **Low:** 2

### 5.2 Success Criteria
- **Pass Rate:** ≥ 90%
- **Critical Bugs:** 0
- **Blocker Bugs:** 0

---

## 6. Maintenance

### 6.1 Test Plan Review
- Review test plan setiap kali ada perubahan requirement
- Update test cases sesuai dengan fitur baru

### 6.2 Test Script Maintenance
- Update Selenium IDE script jika ada perubahan UI/selector
- Backup test script secara berkala

---

## 7. Appendix

### 7.1 Referensi
- README.md - Dokumentasi aplikasi
- Database schema - Struktur database

### 7.2 Tools
- **Selenium IDE:** Extension browser untuk recording/playback
- **Browser DevTools:** Untuk inspect element dan debug

---

**Dokumen ini dibuat untuk:** Aplikasi Manajemen Beasiswa  
**Versi:** 1.0  
**Tanggal:** 2024  
**Dibuat oleh:** QA Team


