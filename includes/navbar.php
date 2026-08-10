<?php
$page_titles = [
    'index.php' => 'Dashboard',
    'siswa.php' => 'Data Siswa',
    'beasiswa.php' => 'Data Beasiswa',
    'laporan.php' => 'Laporan'
];
$current_page = basename($_SERVER['PHP_SELF']);
$page_title = $page_titles[$current_page] ?? 'Dashboard';
?>
<div class="navbar">
    <div class="navbar-left">
        <button class="sidebar-toggle" id="sidebarToggle">
            <i class="fas fa-bars"></i>
        </button>
        <h2><?php echo $page_title; ?></h2>
    </div>
    <div class="navbar-right">
        <div class="user-info">
            <i class="fas fa-user-circle"></i>
            <span><?php echo htmlspecialchars($_SESSION['admin_nama']); ?></span>
        </div>
    </div>
</div>

