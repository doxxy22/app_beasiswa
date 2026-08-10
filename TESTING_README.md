# Testing Documentation - Aplikasi Manajemen Beasiswa

## 📋 File yang Tersedia

### 1. **TEST_PLAN.md**
Dokumen Test Plan lengkap dengan 27 test cases yang mencakup:
- ✅ Autentikasi (Login/Logout)
- ✅ Dashboard dan Statistik
- ✅ CRUD Data Siswa
- ✅ CRUD Data Beasiswa
- ✅ Laporan dan Ekspor
- ✅ UI/UX dan Navigasi

**Format:** Setiap test case memiliki:
- Priority (Critical/High/Medium/Low)
- Precondition
- Steps detail
- Expected Result

### 2. **beasiswa_app_test.side**
Script Selenium IDE siap pakai dengan:
- ✅ 11 test cases otomatis
- ✅ 5 test suites (All Tests, Authentication, CRUD, Dashboard, Laporan)
- ✅ Commands lengkap dengan selectors
- ✅ Wait commands untuk stabilitas

**Cara Pakai:**
1. Install Selenium IDE extension di browser
2. Buka Selenium IDE
3. Import file `beasiswa_app_test.side`
4. Pilih test suite dan klik Play

### 3. **TESTING_GUIDE.md**
Panduan lengkap penggunaan:
- ✅ Instalasi Selenium IDE
- ✅ Persiapan testing
- ✅ Cara menjalankan test
- ✅ Troubleshooting
- ✅ Best practices

---

## 🚀 Quick Start

### Opsi 1: Testing Manual (Mengikuti Test Plan)
1. Buka `TEST_PLAN.md`
2. Pilih test case (contoh: TC-001)
3. Ikuti steps yang tertera
4. Verifikasi hasil dengan expected result

### Opsi 2: Testing Otomatis (Menggunakan Selenium IDE)
1. Install Selenium IDE di browser (Chrome/Firefox/Edge)
2. Buka Selenium IDE (icon di toolbar)
3. Import file `beasiswa_app_test.side`
4. Pilih test suite (misal: "All Tests")
5. Klik tombol Play (▶)
6. Lihat hasil di panel Log

---

## 📊 Test Coverage

| Modul | Test Cases | Status |
|-------|-----------|--------|
| Autentikasi | 5 | ✅ Ready |
| Dashboard | 2 | ✅ Ready |
| CRUD Siswa | 6 | ✅ Ready |
| CRUD Beasiswa | 6 | ✅ Ready |
| Laporan | 5 | ✅ Ready |
| UI/UX | 3 | ✅ Ready |
| **TOTAL** | **27** | ✅ Ready |

---

## 🎯 Test Suites di Selenium IDE

1. **All Tests** - Semua test cases (11 test otomatis)
2. **Authentication Tests** - Login/Logout (4 tests)
3. **CRUD Operations Tests** - Tambah/Edit data (4 tests)
4. **Dashboard & Navigation Tests** - Dashboard dan navigasi (3 tests)
5. **Laporan Tests** - Fitur laporan (3 tests)

---

## ⚙️ Prasyarat

Sebelum testing, pastikan:
- ✅ XAMPP running (Apache + MySQL)
- ✅ Aplikasi accessible di `http://localhost/beasiswa_app`
- ✅ Database sudah di-import (`database.sql`)
- ✅ Kredensial default: `admin` / `admin123`
- ✅ Selenium IDE extension terinstall (untuk testing otomatis)

---

## 📝 Test Cases Priority

- **Critical (8):** Login, Logout, Dashboard, CRUD utama
- **High (8):** Validasi, Error handling, Filter
- **Medium (9):** UI/UX, Display, Navigation
- **Low (2):** Optional features

---

## 🔧 Konfigurasi

### Base URL
Default: `http://localhost/beasiswa_app`

Jika berbeda, edit di:
- Selenium IDE Settings, atau
- File `beasiswa_app_test.side` (baris "url")

### Kredensial Login
Default: `admin` / `admin123`

Jika berbeda, edit test case "test-login-valid" di Selenium IDE

---

## 📖 Dokumentasi Lengkap

- **Test Plan Detail:** Baca `TEST_PLAN.md`
- **Panduan Penggunaan:** Baca `TESTING_GUIDE.md`
- **Aplikasi Documentation:** Baca `README.md`

---

## 🐛 Troubleshooting Cepat

| Problem | Solusi |
|---------|--------|
| Element not found | Check selector, tambah wait command |
| Test timeout | Increase timeout di settings |
| Login gagal | Check kredensial, logout dulu |
| Import gagal | Update Selenium IDE, check file format |

Lihat `TESTING_GUIDE.md` untuk troubleshooting lengkap.

---

## 📞 Next Steps

1. **Review Test Plan** - Pahami semua test cases
2. **Setup Environment** - Pastikan aplikasi running
3. **Jalankan Test** - Pilih manual atau otomatis
4. **Document Results** - Catat hasil dan bug (jika ada)
5. **Fix Issues** - Perbaiki bug yang ditemukan
6. **Re-test** - Jalankan test lagi setelah fix

---

**Happy Testing!** 🧪✨


