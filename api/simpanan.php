<?php
include '../config.php';
cek_login();

header('Content-Type: application/json');

$action = isset($_GET['action']) ? sanitize($_GET['action']) : '';

switch ($action) {
    case 'get_all':
        $query = "SELECT s.*, a.nama_lengkap, a.no_anggota FROM simpanan s 
                  JOIN anggota a ON s.id_anggota = a.id 
                  ORDER BY s.tanggal_simpan DESC";
        $result = $conn->query($query);
        $data = [];
        
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        
        api_response(true, 'Data simpanan berhasil diambil', $data);
        break;
        
    case 'get_by_anggota':
        $id_anggota = sanitize($_GET['id_anggota']);
        $query = "SELECT * FROM simpanan WHERE id_anggota = $id_anggota ORDER BY tanggal_simpan DESC";
        $result = $conn->query($query);
        $data = [];
        
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        
        api_response(true, 'Data simpanan anggota berhasil diambil', $data);
        break;
        
    case 'add':
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id_anggota = sanitize($_POST['id_anggota']);
            $jenis_simpanan = sanitize($_POST['jenis_simpanan']);
            $jumlah = sanitize($_POST['jumlah']);
            $tanggal_simpan = sanitize($_POST['tanggal_simpan']);
            $keterangan = sanitize($_POST['keterangan']);
            
            $conn->begin_transaction();
            
            try {
                // Insert ke tabel simpanan
                $query = "INSERT INTO simpanan (id_anggota, jenis_simpanan, jumlah, tanggal_simpan, keterangan) 
                         VALUES ($id_anggota, '$jenis_simpanan', $jumlah, '$tanggal_simpan', '$keterangan')";
                $conn->query($query);
                
                // Insert ke tabel transaksi
                $query2 = "INSERT INTO transaksi (jenis_transaksi, id_anggota, deskripsi, kredit, tanggal_transaksi) 
                          VALUES ('simpan', $id_anggota, 'Simpanan $jenis_simpanan', $jumlah, '$tanggal_simpan')";
                $conn->query($query2);
                
                $conn->commit();
                api_response(true, 'Simpanan berhasil ditambahkan');
            } catch (Exception $e) {
                $conn->rollback();
                api_response(false, 'Gagal menambahkan simpanan');
            }
        }
        break;
        
    default:
        api_response(false, 'Action tidak dikenali');
}

?>
