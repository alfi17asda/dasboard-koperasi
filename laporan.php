<?php
include 'config.php';
cek_login();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan - Sistem Koperasi</title>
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
                <li><a href="pinjaman.php">Pinjaman</a></li>
                <li><a href="laporan.php" class="active">Laporan</a></li>
            </ul>
        </div>
        
        <h2>Laporan Keuangan</h2>
        
        <div class="form-container">
            <h3>Filter Laporan</h3>
            <form>
                <div class="form-group">
                    <label for="bulan">Pilih Bulan</label>
                    <select id="bulan">
                        <option value="">- Semua Bulan -</option>
                        <option value="1">Januari</option>
                        <option value="2">Februari</option>
                        <option value="3">Maret</option>
                        <option value="4">April</option>
                        <option value="5">Mei</option>
                        <option value="6">Juni</option>
                        <option value="7">Juli</option>
                        <option value="8">Agustus</option>
                        <option value="9">September</option>
                        <option value="10">Oktober</option>
                        <option value="11">November</option>
                        <option value="12">Desember</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="tahun">Pilih Tahun</label>
                    <input type="number" id="tahun" value="<?php echo date('Y'); ?>" min="2020">
                </div>
                
                <button type="button" id="btnLihat" class="btn btn-primary">Lihat Laporan</button>
                <button type="button" id="btnPDF" class="btn btn-success">Cetak PDF</button>
                <button type="button" id="btnWord" class="btn btn-secondary">Export Word</button>
            </form>
        </div>
        
        <div class="table-container mt-4">
            <h3>Ringkasan Keuangan</h3>
            <div id="reportContent">
                <table>
                    <tr>
                        <td><strong>Total Simpanan:</strong></td>
                        <td id="total_simpanan">Rp 0</td>
                    </tr>
                    <tr>
                        <td><strong>Total Pinjaman:</strong></td>
                        <td id="total_pinjaman">Rp 0</td>
                    </tr>
                    <tr>
                        <td><strong>Total Pendapatan:</strong></td>
                        <td id="total_pendapatan">Rp 0</td>
                    </tr>
                    <tr>
                        <td><strong>Total Beban:</strong></td>
                        <td id="total_beban">Rp 0</td>
                    </tr>
                    <tr>
                        <td><strong>Saldo Akhir:</strong></td>
                        <td id="saldo_akhir"><strong>Rp 0</strong></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
    
    <script src="assets/js/main.js"></script>
</body>
</html>
