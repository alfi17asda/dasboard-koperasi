<?php
include 'config.php';
cek_login();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pinjaman - Sistem Koperasi</title>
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
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="anggota.php">Data Anggota</a></li>
                <li><a href="simpanan.php">Simpanan</a></li>
                <li><a href="pinjaman.php" class="active">Pinjaman</a></li>
                <li><a href="laporan.php">Laporan</a></li>
            </ul>
        </div>
        
        <h2>Manajemen Pinjaman</h2>
        
        <div class="alert alert-info">
            <strong>ℹ️ Informasi:</strong> Fitur pinjaman sedang dalam pengembangan. 
            Silakan gunakan fitur lain seperti Data Anggota dan Simpanan terlebih dahulu.
        </div>
        
        <div class="table-container">
            <h3>Daftar Pinjaman</h3>
            <p class="text-center" style="padding: 2rem; color: #999;">Fitur pinjaman akan segera tersedia...</p>
        </div>
    </div>
    
    <script src="assets/js/main.js"></script>
</body>
</html>
