<?php
include '../config.php';
cek_login();

header('Content-Type: application/json');

$action = isset($_GET['action']) ? sanitize($_GET['action']) : '';

switch ($action) {
    case 'get_all':
        $query = "SELECT * FROM anggota WHERE status_anggota = 'aktif' ORDER BY no_anggota ASC";
        $result = $conn->query($query);
        $data = [];
        
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        
        api_response(true, 'Data anggota berhasil diambil', $data);
        break;
        
    case 'get_stats':
        $total_anggota = $conn->query("SELECT COUNT(*) as count FROM anggota WHERE status_anggota = 'aktif'")->fetch_assoc()['count'];
        $total_simpanan = $conn->query("SELECT SUM(jumlah) as total FROM simpanan")->fetch_assoc()['total'] ?? 0;
        $total_pinjaman = $conn->query("SELECT SUM(jumlah_pinjam) as total FROM pinjaman WHERE status IN ('aktif', 'disetujui')")->fetch_assoc()['total'] ?? 0;
        $total_pinjaman_lunas = $conn->query("SELECT SUM(jumlah_pinjam) as total FROM pinjaman WHERE status = 'lunas'")->fetch_assoc()['total'] ?? 0;
        
        $stats = [
            'total_anggota' => $total_anggota,
            'total_simpanan' => $total_simpanan,
            'total_pinjaman_aktif' => $total_pinjaman,
            'total_pinjaman_lunas' => $total_pinjaman_lunas
        ];
        
        api_response(true, 'Statistik berhasil diambil', $stats);
        break;
        
    case 'add':
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $no_anggota = sanitize($_POST['no_anggota']);
            $nama_lengkap = sanitize($_POST['nama_lengkap']);
            $jenis_kelamin = sanitize($_POST['jenis_kelamin']);
            $no_identitas = sanitize($_POST['no_identitas']);
            $alamat = sanitize($_POST['alamat']);
            $no_telepon = sanitize($_POST['no_telepon']);
            $tanggal_bergabung = sanitize($_POST['tanggal_bergabung']);
            
            $query = "INSERT INTO anggota (no_anggota, nama_lengkap, jenis_kelamin, no_identitas, alamat, no_telepon, tanggal_bergabung) 
                     VALUES ('$no_anggota', '$nama_lengkap', '$jenis_kelamin', '$no_identitas', '$alamat', '$no_telepon', '$tanggal_bergabung')";
            
            if ($conn->query($query)) {
                api_response(true, 'Anggota berhasil ditambahkan');
            } else {
                api_response(false, 'Gagal menambahkan anggota: ' . $conn->error);
            }
        }
        break;
        
    case 'update':
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id = sanitize($_POST['id']);
            $nama_lengkap = sanitize($_POST['nama_lengkap']);
            $no_telepon = sanitize($_POST['no_telepon']);
            $alamat = sanitize($_POST['alamat']);
            
            $query = "UPDATE anggota SET nama_lengkap = '$nama_lengkap', no_telepon = '$no_telepon', alamat = '$alamat' WHERE id = $id";
            
            if ($conn->query($query)) {
                api_response(true, 'Anggota berhasil diupdate');
            } else {
                api_response(false, 'Gagal mengupdate anggota');
            }
        }
        break;
        
    case 'delete':
        $id = sanitize($_GET['id']);
        $query = "UPDATE anggota SET status_anggota = 'keluar' WHERE id = $id";
        
        if ($conn->query($query)) {
            api_response(true, 'Anggota berhasil dihapus');
        } else {
            api_response(false, 'Gagal menghapus anggota');
        }
        break;
        
    default:
        api_response(false, 'Action tidak dikenali');
}

?>
