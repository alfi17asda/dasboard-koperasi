<?php
include 'config.php';
cek_login();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simpanan - Sistem Koperasi</title>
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
                <li><a href="simpanan.php" class="active">Simpanan</a></li>
                <li><a href="pinjaman.php">Pinjaman</a></li>
                <li><a href="laporan.php">Laporan</a></li>
            </ul>
        </div>
        
        <h2>Simpanan Anggota</h2>
        
        <!-- Tombol Tambah Simpanan -->
        <div class="mb-3">
            <button class="btn btn-success" onclick="toggleFormSimpanan()">+ Tambah Simpanan</button>
        </div>
        
        <!-- Form Tambah Simpanan -->
        <div id="formSimpananContainer" class="form-container hidden">
            <h3>Tambah Simpanan Anggota</h3>
            <form onsubmit="handleAddSimpanan(event)">
                <div class="form-group">
                    <label for="id_anggota">Pilih Anggota</label>
                    <select name="id_anggota" required id="id_anggota">
                        <option value="">- Loading -</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="jenis_simpanan">Jenis Simpanan</label>
                    <select name="jenis_simpanan" required>
                        <option value="">- Pilih -</option>
                        <option value="pokok">Simpanan Pokok</option>
                        <option value="wajib">Simpanan Wajib</option>
                        <option value="sukarela">Simpanan Sukarela</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="jumlah">Jumlah Simpanan</label>
                    <input type="number" name="jumlah" required placeholder="Masukkan jumlah (Rp)">
                </div>
                
                <div class="form-group">
                    <label for="tanggal_simpan">Tanggal Simpan</label>
                    <input type="date" name="tanggal_simpan" required>
                </div>
                
                <div class="form-group">
                    <label for="keterangan">Keterangan</label>
                    <textarea name="keterangan" placeholder="Keterangan tambahan (opsional)"></textarea>
                </div>
                
                <div class="btn-group">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <button type="button" class="btn btn-danger" onclick="toggleFormSimpanan()">Batal</button>
                </div>
            </form>
        </div>
        
        <!-- Tabel Daftar Simpanan -->
        <div class="table-container">
            <h3>Daftar Simpanan</h3>
            <table>
                <thead>
                    <tr>
                        <th>No. Anggota</th>
                        <th>Nama Anggota</th>
                        <th>Jenis Simpanan</th>
                        <th>Jumlah</th>
                        <th>Tanggal</th>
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
        function toggleFormSimpanan() {
            const form = document.getElementById('formSimpananContainer');
            form.classList.toggle('hidden');
        }
        
        // Load data anggota untuk dropdown
        async function loadAnggotaDropdown() {
            const result = await fetchAPI('api/anggota.php?action=get_all');
            
            if (result.success) {
                const select = document.getElementById('id_anggota');
                select.innerHTML = '<option value="">- Pilih Anggota -</option>';
                
                result.data.forEach(anggota => {
                    const option = document.createElement('option');
                    option.value = anggota.id;
                    option.textContent = `${anggota.no_anggota} - ${anggota.nama_lengkap}`;
                    select.appendChild(option);
                });
            }
        }
        
        // Load data saat halaman dimuat
        document.addEventListener('DOMContentLoaded', function() {
            loadAnggotaDropdown();
            loadSimpanan();
        });
    </script>
</body>
</html>
