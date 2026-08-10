<?php
require_once 'config/database.php';
requireLogin();

$conn = getConnection();
$success = '';
$error = '';

// Handle delete
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM siswa WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $success = 'Data siswa berhasil dihapus!';
    } else {
        $error = 'Gagal menghapus data siswa!';
    }
    $stmt->close();
}

// Handle form submit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'] ?? null;
    $nis = $_POST['nis'] ?? '';
    $nama = $_POST['nama'] ?? '';
    $kelas = $_POST['kelas'] ?? '';
    $jurusan = $_POST['jurusan'] ?? '';
    $nilai_rata_rata = $_POST['nilai_rata_rata'] ?? 0;
    $prestasi = $_POST['prestasi'] ?? '';
    $beasiswa_id = $_POST['beasiswa_id'] ?? null;
    $semester = $_POST['semester'] ?? 'Ganjil 2024';
    
    if (!empty($nis) && !empty($nama)) {
        if ($id) {
            // Update
            $stmt = $conn->prepare("UPDATE siswa SET nis=?, nama=?, kelas=?, jurusan=?, nilai_rata_rata=?, prestasi=?, beasiswa_id=?, semester=? WHERE id=?");
            $stmt->bind_param("ssssdsisi", $nis, $nama, $kelas, $jurusan, $nilai_rata_rata, $prestasi, $beasiswa_id, $semester, $id);
        } else {
            // Insert
            $stmt = $conn->prepare("INSERT INTO siswa (nis, nama, kelas, jurusan, nilai_rata_rata, prestasi, beasiswa_id, semester) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssdsis", $nis, $nama, $kelas, $jurusan, $nilai_rata_rata, $prestasi, $beasiswa_id, $semester);
        }
        
        if ($stmt->execute()) {
            $success = $id ? 'Data siswa berhasil diperbarui!' : 'Data siswa berhasil ditambahkan!';
        } else {
            $error = 'Gagal menyimpan data siswa!';
        }
        $stmt->close();
    } else {
        $error = 'NIS dan Nama harus diisi!';
    }
}

// Get siswa data for edit
$edit_id = null;
$edit_data = null;
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $edit_id = $_GET['edit'];
    $stmt = $conn->prepare("SELECT * FROM siswa WHERE id = ?");
    $stmt->bind_param("i", $edit_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $edit_data = $result->fetch_assoc();
    $stmt->close();
}

// Get all siswa
$siswa_list = $conn->query("
    SELECT s.*, b.nama_beasiswa 
    FROM siswa s 
    LEFT JOIN beasiswa b ON s.beasiswa_id = b.id 
    ORDER BY s.nilai_rata_rata DESC, s.nama ASC
")->fetch_all(MYSQLI_ASSOC);

// Get beasiswa list for dropdown
$beasiswa_list = $conn->query("SELECT * FROM beasiswa ORDER BY nama_beasiswa")->fetch_all(MYSQLI_ASSOC);

$conn->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Siswa - Aplikasi Manajemen Beasiswa</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include 'includes/sidebar.php'; ?>
    
    <div class="main-content">
        <?php include 'includes/navbar.php'; ?>
        
        <div class="content-wrapper">
            <div class="page-header">
                <h1><i class="fas fa-users"></i> Data Siswa</h1>
                <button class="btn btn-primary" onclick="toggleForm()">
                    <i class="fas fa-plus"></i> Tambah Siswa
                </button>
            </div>
            
            <?php if ($success): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>
            
            <!-- Form Tambah/Edit -->
            <div class="card" id="formCard" style="display: <?php echo $edit_data ? 'block' : 'none'; ?>;">
                <div class="card-header">
                    <h2><?php echo $edit_data ? 'Edit' : 'Tambah'; ?> Data Siswa</h2>
                </div>
                <div class="card-body">
                    <form method="POST" action="">
                        <input type="hidden" name="id" value="<?php echo $edit_data['id'] ?? ''; ?>">
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="nis">NIS <span class="required">*</span></label>
                                <input type="text" id="nis" name="nis" value="<?php echo htmlspecialchars($edit_data['nis'] ?? ''); ?>" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="nama">Nama <span class="required">*</span></label>
                                <input type="text" id="nama" name="nama" value="<?php echo htmlspecialchars($edit_data['nama'] ?? ''); ?>" required>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="kelas">Kelas <span class="required">*</span></label>
                                <input type="text" id="kelas" name="kelas" value="<?php echo htmlspecialchars($edit_data['kelas'] ?? ''); ?>" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="jurusan">Jurusan <span class="required">*</span></label>
                                <input type="text" id="jurusan" name="jurusan" value="<?php echo htmlspecialchars($edit_data['jurusan'] ?? ''); ?>" required>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="nilai_rata_rata">Nilai Rata-rata <span class="required">*</span></label>
                                <input type="number" id="nilai_rata_rata" name="nilai_rata_rata" step="0.01" min="0" max="100" value="<?php echo htmlspecialchars($edit_data['nilai_rata_rata'] ?? ''); ?>" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="semester">Semester</label>
                                <select id="semester" name="semester" required>
                                    <option value="Ganjil 2024" <?php echo (isset($edit_data['semester']) && $edit_data['semester'] == 'Ganjil 2024') ? 'selected' : ''; ?>>Ganjil 2024</option>
                                    <option value="Genap 2024" <?php echo (isset($edit_data['semester']) && $edit_data['semester'] == 'Genap 2024') ? 'selected' : ''; ?>>Genap 2024</option>
                                    <option value="Ganjil 2025" <?php echo (isset($edit_data['semester']) && $edit_data['semester'] == 'Ganjil 2025') ? 'selected' : ''; ?>>Ganjil 2025</option>
                                    <option value="Genap 2025" <?php echo (isset($edit_data['semester']) && $edit_data['semester'] == 'Genap 2025') ? 'selected' : ''; ?>>Genap 2025</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="beasiswa_id">Beasiswa</label>
                            <select id="beasiswa_id" name="beasiswa_id">
                                <option value="">-- Pilih Beasiswa --</option>
                                <?php foreach ($beasiswa_list as $b): ?>
                                    <option value="<?php echo $b['id']; ?>" 
                                        <?php echo (isset($edit_data['beasiswa_id']) && $edit_data['beasiswa_id'] == $b['id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($b['nama_beasiswa']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="prestasi">Prestasi</label>
                            <textarea id="prestasi" name="prestasi" rows="3"><?php echo htmlspecialchars($edit_data['prestasi'] ?? ''); ?></textarea>
                        </div>
                        
                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Simpan
                            </button>
                            <button type="button" class="btn btn-secondary" onclick="toggleForm()">
                                <i class="fas fa-times"></i> Batal
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Data Table -->
            <div class="card">
                <div class="card-header">
                    <h2>Daftar Siswa</h2>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>NIS</th>
                                    <th>Nama</th>
                                    <th>Kelas</th>
                                    <th>Jurusan</th>
                                    <th>Nilai Rata-rata</th>
                                    <th>Beasiswa</th>
                                    <th>Semester</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($siswa_list)): ?>
                                    <tr>
                                        <td colspan="8" class="text-center">Belum ada data siswa</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($siswa_list as $siswa): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($siswa['nis']); ?></td>
                                            <td><strong><?php echo htmlspecialchars($siswa['nama']); ?></strong></td>
                                            <td><?php echo htmlspecialchars($siswa['kelas']); ?></td>
                                            <td><?php echo htmlspecialchars($siswa['jurusan']); ?></td>
                                            <td>
                                                <span class="badge badge-success">
                                                    <?php echo number_format($siswa['nilai_rata_rata'], 2); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php if ($siswa['nama_beasiswa']): ?>
                                                    <span class="badge badge-info">
                                                        <?php echo htmlspecialchars($siswa['nama_beasiswa']); ?>
                                                    </span>
                                                <?php else: ?>
                                                    <span class="text-muted">-</span>
                                                <?php endif; ?>
                                            </td>
                                            <td><?php echo htmlspecialchars($siswa['semester']); ?></td>
                                            <td>
                                                <a href="?edit=<?php echo $siswa['id']; ?>" class="btn btn-sm btn-warning">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <a href="?delete=<?php echo $siswa['id']; ?>" class="btn btn-sm btn-danger" 
                                                   onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="assets/js/script.js"></script>
    <script>
        function toggleForm() {
            const formCard = document.getElementById('formCard');
            formCard.style.display = formCard.style.display === 'none' ? 'block' : 'none';
            if (formCard.style.display === 'block') {
                formCard.scrollIntoView({ behavior: 'smooth' });
            }
        }
        
        // Auto show form if editing
        <?php if ($edit_data): ?>
            document.getElementById('formCard').scrollIntoView({ behavior: 'smooth' });
        <?php endif; ?>
    </script>
</body>
</html>

