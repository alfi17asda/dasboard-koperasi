<?php
include 'config.php';
cek_login();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistem Koperasi</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header>
        <div class="header-container">
            <div class="logo">🏢 Sistem Koperasi</div>
            <div class="user-info">
                <span>Selamat datang, <strong><?php echo $_SESSION['nama_lengkap']; ?></strong></span>
                <button onclick="handleLogout()">Logout</button>
            </div>
        </div>
    </header>
    
    <div class="container">
        <!-- Menu Navigasi -->
        <div class="sidebar">
            <ul class="nav-list">
                <li><a href="dashboard.php" class="active">Dashboard</a></li>
                <li><a href="anggota.php">Data Anggota</a></li>
                <li><a href="simpanan.php">Simpanan</a></li>
                <li><a href="pinjaman.php">Pinjaman</a></li>
                <li><a href="laporan.php">Laporan</a></li>
            </ul>
        </div>
        
        <!-- Statistik Dashboard -->
        <h2>Dashboard Utama</h2>
        <div class="dashboard">
            <div class="card success">
                <div class="card-title">Total Anggota</div>
                <div class="card-value" data-stat="anggota">0</div>
            </div>
            
            <div class="card">
                <div class="card-title">Total Simpanan</div>
                <div class="card-value" data-stat="simpanan">Rp 0</div>
            </div>
            
            <div class="card danger">
                <div class="card-title">Pinjaman Aktif</div>
                <div class="card-value" data-stat="pinjaman">Rp 0</div>
            </div>
            
            <div class="card warning">
                <div class="card-title">Pinjaman Lunas</div>
                <div class="card-value" data-stat="lunas">Rp 0</div>
            </div>
        </div>
        
        <!-- Informasi Sistem -->
        <div class="table-container mt-4">
            <h3>Informasi Sistem</h3>
            <table>
                <tr>
                    <td><strong>Nama Pengguna:</strong></td>
                    <td><?php echo $_SESSION['username']; ?></td>
                </tr>
                <tr>
                    <td><strong>Nama Lengkap:</strong></td>
                    <td><?php echo $_SESSION['nama_lengkap']; ?></td>
                </tr>
                <tr>
                    <td><strong>Role:</strong></td>
                    <td><?php echo ucfirst($_SESSION['role']); ?></td>
                </tr>
                <tr>
                    <td><strong>Tanggal Login:</strong></td>
                    <td><?php echo date('d-m-Y H:i:s'); ?></td>
                </tr>
            </table>
        </div>
        
        <!-- Panduan Sistem -->
        <div class="table-container mt-4">
            <h3>Panduan Singkat</h3>
            <ul style="padding-left: 2rem; line-height: 2;">
                <li><strong>Data Anggota:</strong> Kelola data anggota koperasi</li>
                <li><strong>Simpanan:</strong> Catat simpanan anggota (pokok, wajib, sukarela)</li>
                <li><strong>Pinjaman:</strong> Kelola pinjaman anggota</li>
                <li><strong>Laporan:</strong> Lihat laporan keuangan bulanan</li>
            </ul>
        </div>
    </div>
    
    <script src="assets/js/main.js"></script>
    <script>
        // Load statistik saat halaman dimuat
        loadStatistik();
    </script>
</body>
</html>
