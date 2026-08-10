<?php
require_once 'config/database.php';
requireLogin();

$conn = getConnection();

// Get filter
$semester_filter = $_GET['semester'] ?? '';

// Build query
$where_clause = '';
if (!empty($semester_filter)) {
    $where_clause = "WHERE s.semester = '" . $conn->real_escape_string($semester_filter) . "'";
}

// Get penerima beasiswa
$penerima_query = "
    SELECT s.*, b.nama_beasiswa, b.jumlah_dana 
    FROM siswa s 
    INNER JOIN beasiswa b ON s.beasiswa_id = b.id 
    $where_clause
    ORDER BY s.nilai_rata_rata DESC, s.nama ASC
";
$penerima_list = $conn->query($penerima_query)->fetch_all(MYSQLI_ASSOC);

// Get unique semesters
$semesters = $conn->query("SELECT DISTINCT semester FROM siswa ORDER BY semester DESC")->fetch_all(MYSQLI_ASSOC);

// Get statistics
$total_dana = array_sum(array_column($penerima_list, 'jumlah_dana'));
$total_penerima = count($penerima_list);

// Handle export
if (isset($_GET['export'])) {
    $export_type = $_GET['export'];
    
    if ($export_type == 'csv') {
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="laporan_beasiswa_' . date('Y-m-d') . '.csv"');
        
        $output = fopen('php://output', 'w');
        
        // Add BOM for UTF-8
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
        
        // Header
        fputcsv($output, ['NIS', 'Nama', 'Kelas', 'Jurusan', 'Nilai Rata-rata', 'Beasiswa', 'Jumlah Dana', 'Semester']);
        
        // Data
        foreach ($penerima_list as $row) {
            fputcsv($output, [
                $row['nis'],
                $row['nama'],
                $row['kelas'],
                $row['jurusan'],
                $row['nilai_rata_rata'],
                $row['nama_beasiswa'],
                $row['jumlah_dana'],
                $row['semester']
            ]);
        }
        
        fclose($output);
        exit();
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan - Aplikasi Manajemen Beasiswa</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.31/jspdf.plugin.autotable.min.js"></script>
</head>
<body>
    <?php include 'includes/sidebar.php'; ?>
    
    <div class="main-content">
        <?php include 'includes/navbar.php'; ?>
        
        <div class="content-wrapper">
            <div class="page-header">
                <h1><i class="fas fa-file-alt"></i> Laporan Penerima Beasiswa</h1>
                <div class="header-actions">
                    <form method="GET" action="" class="filter-form">
                        <select name="semester" onchange="this.form.submit()">
                            <option value="">Semua Semester</option>
                            <?php foreach ($semesters as $sem): ?>
                                <option value="<?php echo htmlspecialchars($sem['semester']); ?>" 
                                    <?php echo $semester_filter == $sem['semester'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($sem['semester']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </form>
                    <button class="btn btn-success" onclick="exportPDF()">
                        <i class="fas fa-file-pdf"></i> Ekspor PDF
                    </button>
                    <a href="?export=csv<?php echo $semester_filter ? '&semester=' . urlencode($semester_filter) : ''; ?>" class="btn btn-info">
                        <i class="fas fa-file-csv"></i> Ekspor CSV
                    </a>
                </div>
            </div>
            
            <!-- Statistics -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon blue">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo number_format($total_penerima); ?></h3>
                        <p>Total Penerima</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon green">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                    <div class="stat-info">
                        <h3>Rp <?php echo number_format($total_dana, 0, ',', '.'); ?></h3>
                        <p>Total Dana</p>
                    </div>
                </div>
            </div>
            
            <!-- Data Table -->
            <div class="card">
                <div class="card-header">
                    <h2>Daftar Penerima Beasiswa <?php echo $semester_filter ? '- ' . htmlspecialchars($semester_filter) : ''; ?></h2>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table" id="reportTable">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>NIS</th>
                                    <th>Nama</th>
                                    <th>Kelas</th>
                                    <th>Jurusan</th>
                                    <th>Nilai Rata-rata</th>
                                    <th>Beasiswa</th>
                                    <th>Jumlah Dana</th>
                                    <th>Semester</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($penerima_list)): ?>
                                    <tr>
                                        <td colspan="9" class="text-center">Tidak ada data penerima beasiswa</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($penerima_list as $index => $penerima): ?>
                                        <tr>
                                            <td><?php echo $index + 1; ?></td>
                                            <td><?php echo htmlspecialchars($penerima['nis']); ?></td>
                                            <td><strong><?php echo htmlspecialchars($penerima['nama']); ?></strong></td>
                                            <td><?php echo htmlspecialchars($penerima['kelas']); ?></td>
                                            <td><?php echo htmlspecialchars($penerima['jurusan']); ?></td>
                                            <td>
                                                <span class="badge badge-success">
                                                    <?php echo number_format($penerima['nilai_rata_rata'], 2); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge badge-info">
                                                    <?php echo htmlspecialchars($penerima['nama_beasiswa']); ?>
                                                </span>
                                            </td>
                                            <td>Rp <?php echo number_format($penerima['jumlah_dana'], 0, ',', '.'); ?></td>
                                            <td><?php echo htmlspecialchars($penerima['semester']); ?></td>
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
        function exportPDF() {
            const { jsPDF } = window.jspdf;
            const doc = new jsPDF();
            
            // Title
            doc.setFontSize(16);
            doc.text('Laporan Penerima Beasiswa', 14, 15);
            
            <?php if ($semester_filter): ?>
                doc.setFontSize(12);
                doc.text('<?php echo htmlspecialchars($semester_filter); ?>', 14, 22);
            <?php endif; ?>
            
            // Table data
            const tableData = [
                ['No', 'NIS', 'Nama', 'Kelas', 'Jurusan', 'Nilai', 'Beasiswa', 'Dana', 'Semester']
            ];
            
            <?php foreach ($penerima_list as $index => $penerima): ?>
                tableData.push([
                    '<?php echo $index + 1; ?>',
                    '<?php echo htmlspecialchars($penerima['nis']); ?>',
                    '<?php echo htmlspecialchars($penerima['nama']); ?>',
                    '<?php echo htmlspecialchars($penerima['kelas']); ?>',
                    '<?php echo htmlspecialchars($penerima['jurusan']); ?>',
                    '<?php echo number_format($penerima['nilai_rata_rata'], 2); ?>',
                    '<?php echo htmlspecialchars($penerima['nama_beasiswa']); ?>',
                    'Rp <?php echo number_format($penerima['jumlah_dana'], 0, ',', '.'); ?>',
                    '<?php echo htmlspecialchars($penerima['semester']); ?>'
                ]);
            <?php endforeach; ?>
            
            doc.autoTable({
                startY: <?php echo $semester_filter ? 28 : 20; ?>,
                head: [tableData[0]],
                body: tableData.slice(1),
                styles: { fontSize: 8 },
                headStyles: { fillColor: [66, 139, 202] }
            });
            
            // Footer
            const pageCount = doc.internal.getNumberOfPages();
            for (let i = 1; i <= pageCount; i++) {
                doc.setPage(i);
                doc.text(`Halaman ${i} dari ${pageCount}`, doc.internal.pageSize.width / 2, doc.internal.pageSize.height - 10, { align: 'center' });
            }
            
            doc.save('laporan_beasiswa_<?php echo date('Y-m-d'); ?>.pdf');
        }
    </script>
</body>
</html>

