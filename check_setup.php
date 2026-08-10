<?php
/**
 * Script untuk mengecek setup aplikasi
 * Akses: http://localhost/beasiswa_app/check_setup.php
 */

echo "<!DOCTYPE html>
<html lang='id'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Check Setup - Aplikasi Beasiswa</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background: #f5f5f5;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #4A90E2;
            border-bottom: 2px solid #4A90E2;
            padding-bottom: 10px;
        }
        .check-item {
            padding: 10px;
            margin: 10px 0;
            border-left: 4px solid #ddd;
            background: #f9f9f9;
        }
        .success {
            border-left-color: #4CAF50;
            background: #E8F5E9;
        }
        .error {
            border-left-color: #F44336;
            background: #FFEBEE;
        }
        .warning {
            border-left-color: #FF9800;
            background: #FFF3E0;
        }
        .icon {
            margin-right: 10px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class='container'>
        <h1>🔍 Pengecekan Setup Aplikasi Beasiswa</h1>";

$checks = [];
$allPassed = true;

// Check PHP version
$phpVersion = phpversion();
$phpMinVersion = '7.4.0';
if (version_compare($phpVersion, $phpMinVersion, '>=')) {
    $checks[] = ['status' => 'success', 'message' => "PHP Version: $phpVersion (✓ Memenuhi syarat)"];
} else {
    $checks[] = ['status' => 'error', 'message' => "PHP Version: $phpVersion (✗ Minimal PHP 7.4.0)"];
    $allPassed = false;
}

// Check required PHP extensions
$requiredExtensions = ['mysqli', 'session', 'mbstring'];
foreach ($requiredExtensions as $ext) {
    if (extension_loaded($ext)) {
        $checks[] = ['status' => 'success', 'message' => "Extension $ext: Terinstall (✓)"];
    } else {
        $checks[] = ['status' => 'error', 'message' => "Extension $ext: Tidak terinstall (✗)"];
        $allPassed = false;
    }
}

// Check database connection
require_once 'config/database.php';
try {
    $conn = getConnection();
    $checks[] = ['status' => 'success', 'message' => "Koneksi Database: Berhasil (✓)"];
    
    // Check tables
    $tables = ['admin', 'beasiswa', 'siswa'];
    foreach ($tables as $table) {
        $result = $conn->query("SHOW TABLES LIKE '$table'");
        if ($result->num_rows > 0) {
            $checks[] = ['status' => 'success', 'message' => "Tabel $table: Ada (✓)"];
        } else {
            $checks[] = ['status' => 'error', 'message' => "Tabel $table: Tidak ada (✗) - Import database.sql"];
            $allPassed = false;
        }
    }
    
    // Check admin user
    $result = $conn->query("SELECT COUNT(*) as count FROM admin");
    $adminCount = $result->fetch_assoc()['count'];
    if ($adminCount > 0) {
        $checks[] = ['status' => 'success', 'message' => "Admin User: Ada ($adminCount user) (✓)"];
    } else {
        $checks[] = ['status' => 'warning', 'message' => "Admin User: Tidak ada (⚠) - Import database.sql"];
    }
    
    $conn->close();
} catch (Exception $e) {
    $checks[] = ['status' => 'error', 'message' => "Koneksi Database: Gagal - " . $e->getMessage() . " (✗)"];
    $allPassed = false;
}

// Check file permissions
$writableDirs = ['assets', 'config'];
foreach ($writableDirs as $dir) {
    if (is_dir($dir)) {
        $checks[] = ['status' => 'success', 'message' => "Direktori $dir: Ada (✓)"];
    } else {
        $checks[] = ['status' => 'warning', 'message' => "Direktori $dir: Tidak ada (⚠)"];
    }
}

// Display results
foreach ($checks as $check) {
    $icon = $check['status'] == 'success' ? '✓' : ($check['status'] == 'error' ? '✗' : '⚠');
    echo "<div class='check-item {$check['status']}'>
            <span class='icon'>{$icon}</span>
            {$check['message']}
          </div>";
}

// Final message
echo "<hr style='margin: 30px 0;'>";
if ($allPassed) {
    echo "<div class='check-item success'>
            <h2>✅ Setup Berhasil!</h2>
            <p>Aplikasi siap digunakan. <a href='login.php'>Klik di sini untuk login</a></p>
            <p><strong>Default Login:</strong><br>
            Username: <code>admin</code><br>
            Password: <code>admin123</code></p>
          </div>";
} else {
    echo "<div class='check-item error'>
            <h2>❌ Ada Masalah dengan Setup</h2>
            <p>Silakan perbaiki masalah di atas sebelum menggunakan aplikasi.</p>
            <p><strong>Langkah-langkah:</strong></p>
            <ol>
                <li>Pastikan XAMPP sudah dijalankan (Apache & MySQL)</li>
                <li>Import file <code>database.sql</code> ke phpMyAdmin</li>
                <li>Periksa konfigurasi di <code>config/database.php</code></li>
                <li>Refresh halaman ini untuk mengecek ulang</li>
            </ol>
          </div>";
}

echo "    </div>
</body>
</html>";
?>

