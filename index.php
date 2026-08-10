<?php
require_once 'config/database.php';
requireLogin();

$conn = getConnection();

// Statistik
$total_siswa = $conn->query("SELECT COUNT(*) as total FROM siswa")->fetch_assoc()['total'];
$total_beasiswa = $conn->query("SELECT COUNT(*) as total FROM beasiswa")->fetch_assoc()['total'];
$total_penerima = $conn->query("SELECT COUNT(*) as total FROM siswa WHERE beasiswa_id IS NOT NULL")->fetch_assoc()['total'];

// Top 5 Siswa Terbaik
$top_siswa = $conn->query("
    SELECT s.*, b.nama_beasiswa 
    FROM siswa s 
    LEFT JOIN beasiswa b ON s.beasiswa_id = b.id 
    ORDER BY s.nilai_rata_rata DESC 
    LIMIT 5
")->fetch_all(MYSQLI_ASSOC);

// Beasiswa dengan kuota
$beasiswa_list = $conn->query("
    SELECT b.*, 
           COUNT(s.id) as terpakai,
           (b.kuota - COUNT(s.id)) as sisa
    FROM beasiswa b
    LEFT JOIN siswa s ON b.id = s.beasiswa_id
    GROUP BY b.id
")->fetch_all(MYSQLI_ASSOC);

$conn->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Aplikasi Manajemen Beasiswa</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include 'includes/sidebar.php'; ?>
    
    <div class="main-content">
        <?php include 'includes/navbar.php'; ?>
        
        <div class="content-wrapper">
            <div class="page-header">
                <h1><i class="fas fa-home"></i> Dashboard</h1>
                <p>Selamat datang, <?php echo htmlspecialchars($_SESSION['admin_nama']); ?>!</p>
            </div>
            
            <!-- Statistik Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon blue">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo number_format($total_siswa); ?></h3>
                        <p>Total Siswa</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon green">
                        <i class="fas fa-award"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo number_format($total_beasiswa); ?></h3>
                        <p>Jenis Beasiswa</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon orange">
                        <i class="fas fa-user-check"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo number_format($total_penerima); ?></h3>
                        <p>Penerima Beasiswa</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon purple">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $total_siswa > 0 ? number_format(($total_penerima / $total_siswa) * 100, 1) : 0; ?>%</h3>
                        <p>Persentase Penerima</p>
                    </div>
                </div>
            </div>
            
            <!-- Top 5 Siswa Terbaik -->
            <div class="card">
                <div class="card-header">
                    <h2><i class="fas fa-trophy"></i> Top 5 Siswa Terbaik</h2>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Rank</th>
                                    <th>NIS</th>
                                    <th>Nama</th>
                                    <th>Kelas</th>
                                    <th>Jurusan</th>
                                    <th>Nilai Rata-rata</th>
                                    <th>Beasiswa</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($top_siswa)): ?>
                                    <tr>
                                        <td colspan="7" class="text-center">Belum ada data siswa</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($top_siswa as $index => $siswa): ?>
                                        <tr>
                                            <td>
                                                <span class="badge badge-<?php 
                                                    echo $index == 0 ? 'gold' : ($index == 1 ? 'silver' : ($index == 2 ? 'bronze' : 'default')); 
                                                ?>">
                                                    #<?php echo $index + 1; ?>
                                                </span>
                                            </td>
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
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <!-- Daftar Beasiswa -->
            <div class="card">
                <div class="card-header">
                    <h2><i class="fas fa-list"></i> Daftar Beasiswa</h2>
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
                                    <th>Syarat Nilai</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($beasiswa_list)): ?>
                                    <tr>
                                        <td colspan="6" class="text-center">Belum ada data beasiswa</td>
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
                                            <td><?php echo number_format($b['syarat_minimal_nilai'], 2); ?></td>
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
</body>
</html>

