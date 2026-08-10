<?php
require_once 'config/database.php';
requireLogin();

$conn = getConnection();
$success = '';
$error = '';

// Handle delete
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = $_GET['delete'];
    // Check if beasiswa is being used
    $check = $conn->prepare("SELECT COUNT(*) as count FROM siswa WHERE beasiswa_id = ?");
    $check->bind_param("i", $id);
    $check->execute();
    $result = $check->get_result()->fetch_assoc();
    $check->close();
    
    if ($result['count'] > 0) {
        $error = 'Beasiswa ini sedang digunakan oleh siswa dan tidak dapat dihapus!';
    } else {
        $stmt = $conn->prepare("DELETE FROM beasiswa WHERE id = ?");
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            $success = 'Data beasiswa berhasil dihapus!';
        } else {
            $error = 'Gagal menghapus data beasiswa!';
        }
        $stmt->close();
    }
}

// Handle form submit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'] ?? null;
    $nama_beasiswa = $_POST['nama_beasiswa'] ?? '';
    $kuota = $_POST['kuota'] ?? 0;
    $jumlah_dana = $_POST['jumlah_dana'] ?? 0;
    $syarat_minimal_nilai = $_POST['syarat_minimal_nilai'] ?? 0;
    $deskripsi = $_POST['deskripsi'] ?? '';
    
    if (!empty($nama_beasiswa)) {
        if ($id) {
            // Update
            $stmt = $conn->prepare("UPDATE beasiswa SET nama_beasiswa=?, kuota=?, jumlah_dana=?, syarat_minimal_nilai=?, deskripsi=? WHERE id=?");
            $stmt->bind_param("siddsi", $nama_beasiswa, $kuota, $jumlah_dana, $syarat_minimal_nilai, $deskripsi, $id);
        } else {
            // Insert
            $stmt = $conn->prepare("INSERT INTO beasiswa (nama_beasiswa, kuota, jumlah_dana, syarat_minimal_nilai, deskripsi) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sidds", $nama_beasiswa, $kuota, $jumlah_dana, $syarat_minimal_nilai, $deskripsi);
        }
        
        if ($stmt->execute()) {
            $success = $id ? 'Data beasiswa berhasil diperbarui!' : 'Data beasiswa berhasil ditambahkan!';
        } else {
            $error = 'Gagal menyimpan data beasiswa!';
        }
        $stmt->close();
    } else {
        $error = 'Nama beasiswa harus diisi!';
    }
}

// Get beasiswa data for edit
$edit_id = null;
$edit_data = null;
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $edit_id = $_GET['edit'];
    $stmt = $conn->prepare("SELECT * FROM beasiswa WHERE id = ?");
    $stmt->bind_param("i", $edit_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $edit_data = $result->fetch_assoc();
    $stmt->close();
}

// Get all beasiswa with count
$beasiswa_list = $conn->query("
    SELECT b.*, 
           COUNT(s.id) as terpakai,
           (b.kuota - COUNT(s.id)) as sisa
    FROM beasiswa b
    LEFT JOIN siswa s ON b.id = s.beasiswa_id
    GROUP BY b.id
    ORDER BY b.nama_beasiswa
")->fetch_all(MYSQLI_ASSOC);

$conn->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Beasiswa - Aplikasi Manajemen Beasiswa</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include 'includes/sidebar.php'; ?>
    
    <div class="main-content">
        <?php include 'includes/navbar.php'; ?>
        
        <div class="content-wrapper">
            <div class="page-header">
                <h1><i class="fas fa-award"></i> Data Beasiswa</h1>
                <button class="btn btn-primary" onclick="toggleForm()">
                    <i class="fas fa-plus"></i> Tambah Beasiswa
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
                    <h2><?php echo $edit_data ? 'Edit' : 'Tambah'; ?> Data Beasiswa</h2>
                </div>
                <div class="card-body">
                    <form method="POST" action="">
                        <input type="hidden" name="id" value="<?php echo $edit_data['id'] ?? ''; ?>">
                        
                        <div class="form-group">
                            <label for="nama_beasiswa">Nama Beasiswa <span class="required">*</span></label>
                            <input type="text" id="nama_beasiswa" name="nama_beasiswa" value="<?php echo htmlspecialchars($edit_data['nama_beasiswa'] ?? ''); ?>" required>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="kuota">Kuota <span class="required">*</span></label>
                                <input type="number" id="kuota" name="kuota" min="1" value="<?php echo htmlspecialchars($edit_data['kuota'] ?? ''); ?>" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="jumlah_dana">Jumlah Dana (Rp) <span class="required">*</span></label>
                                <input type="number" id="jumlah_dana" name="jumlah_dana" min="0" step="1000" value="<?php echo htmlspecialchars($edit_data['jumlah_dana'] ?? ''); ?>" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="syarat_minimal_nilai">Syarat Minimal Nilai <span class="required">*</span></label>
                                <input type="number" id="syarat_minimal_nilai" name="syarat_minimal_nilai" step="0.01" min="0" max="100" value="<?php echo htmlspecialchars($edit_data['syarat_minimal_nilai'] ?? ''); ?>" required>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="deskripsi">Deskripsi</label>
                            <textarea id="deskripsi" name="deskripsi" rows="3"><?php echo htmlspecialchars($edit_data['deskripsi'] ?? ''); ?></textarea>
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
                    <h2>Daftar Beasiswa</h2>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Nama Beasiswa</th>
                                    <th>Kuota</th>
                                    <th>Terpakai</th>
                                    <th>Sisa</th>
                                    <th>Jumlah Dana</th>
                                    <th>Syarat Minimal Nilai</th>
                                    <th>Deskripsi</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($beasiswa_list)): ?>
                                    <tr>
                                        <td colspan="8" class="text-center">Belum ada data beasiswa</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($beasiswa_list as $b): ?>
                                        <tr>
                                            <td><strong><?php echo htmlspecialchars($b['nama_beasiswa']); ?></strong></td>
                                            <td><?php echo $b['kuota']; ?></td>
                                            <td>
                                                <span class="badge badge-warning"><?php echo $b['terpakai']; ?></span>
                                            </td>
                                            <td>
                                                <span class="badge badge-<?php echo $b['sisa'] > 0 ? 'success' : 'danger'; ?>">
                                                    <?php echo $b['sisa']; ?>
                                                </span>
                                            </td>
                                            <td>Rp <?php echo number_format($b['jumlah_dana'], 0, ',', '.'); ?></td>
                                            <td>
                                                <span class="badge badge-info">
                                                    <?php echo number_format($b['syarat_minimal_nilai'], 2); ?>
                                                </span>
                                            </td>
                                            <td><?php echo htmlspecialchars($b['deskripsi'] ?? '-'); ?></td>
                                            <td>
                                                <a href="?edit=<?php echo $b['id']; ?>" class="btn btn-sm btn-warning">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <a href="?delete=<?php echo $b['id']; ?>" class="btn btn-sm btn-danger" 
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

