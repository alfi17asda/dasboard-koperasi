<?php
include 'config.php';
cek_login();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Anggota - Sistem Koperasi</title>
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
                <li><a href="anggota.php" class="active">Data Anggota</a></li>
                <li><a href="simpanan.php">Simpanan</a></li>
                <li><a href="pinjaman.php">Pinjaman</a></li>
                <li><a href="laporan.php">Laporan</a></li>
            </ul>
        </div>
        
        <h2>Data Anggota Koperasi</h2>
        
        <!-- Tombol Tambah Anggota -->
        <div class="mb-3">
            <button class="btn btn-success" onclick="toggleFormAnggota()">+ Tambah Anggota</button>
        </div>
        
        <!-- Form Tambah Anggota -->
        <div id="formAnggotaContainer" class="form-container hidden">
            <h3>Tambah Anggota Baru</h3>
            <form onsubmit="handleAddAnggota(event)">
                <div class="form-group">
                    <label for="no_anggota">Nomor Anggota</label>
                    <input type="text" name="no_anggota" required placeholder="cth: KOOP-001">
                </div>
                
                <div class="form-group">
                    <label for="nama_lengkap">Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" required placeholder="Nama lengkap anggota">
                </div>
                
                <div class="form-group">
                    <label for="jenis_kelamin">Jenis Kelamin</label>
                    <select name="jenis_kelamin" required>
                        <option value="">- Pilih -</option>
                        <option value="Laki-laki">Laki-laki</option>
                        <option value="Perempuan">Perempuan</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="no_identitas">Nomor Identitas</label>
                    <input type="text" name="no_identitas" required placeholder="Nomor KTP/SIM/Paspor">
                </div>
                
                <div class="form-group">
                    <label for="alamat">Alamat</label>
                    <textarea name="alamat" required placeholder="Alamat lengkap"></textarea>
                </div>
                
                <div class="form-group">
                    <label for="no_telepon">Nomor Telepon</label>
                    <input type="tel" name="no_telepon" placeholder="cth: 081234567890">
                </div>
                
                <div class="form-group">
                    <label for="tanggal_bergabung">Tanggal Bergabung</label>
                    <input type="date" name="tanggal_bergabung" required>
                </div>
                
                <div class="btn-group">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <button type="button" class="btn btn-danger" onclick="toggleFormAnggota()">Batal</button>
                </div>
            </form>
        </div>
        
        <!-- Tabel Daftar Anggota -->
        <div class="table-container">
            <h3>Daftar Anggota</h3>
            <table>
                <thead>
                    <tr>
                        <th>No. Anggota</th>
                        <th>Nama Lengkap</th>
                        <th>No. Telepon</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td colspan="5" class="text-center">Loading...</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
    
    <script src="assets/js/main.js"></script>
    <script>
        function toggleFormAnggota() {
            const form = document.getElementById('formAnggotaContainer');
            form.classList.toggle('hidden');
        }
        
        // Load data anggota saat halaman dimuat
        document.addEventListener('DOMContentLoaded', loadAnggota);
    </script>
</body>
</html>
