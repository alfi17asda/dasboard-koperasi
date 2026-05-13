<?php
include '../config.php';

// Handle login
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = isset($_POST['action']) ? sanitize($_POST['action']) : '';
    
    switch ($action) {
        case 'login':
            $username = sanitize($_POST['username']);
            $password = sanitize($_POST['password']);
            
$query = "SELECT * FROM admin WHERE username = '$username' AND password = '$password' AND status = 'aktif'";
            $result = $conn->query($query);
            
            if ($result->num_rows > 0) {
                $row = $result->fetch_assoc();
                $_SESSION['admin_id'] = $row['id'];
                $_SESSION['username'] = $row['username'];
                $_SESSION['nama_lengkap'] = $row['nama_lengkap'];
                $_SESSION['role'] = $row['role'];
                
                api_response(true, 'Login berhasil', ['redirect' => 'dashboard.php']);
            } else {
                api_response(false, 'Username atau password salah');
            }
            break;
            
        case 'logout':
            session_destroy();
            api_response(true, 'Logout berhasil', ['redirect' => 'login.php']);
            break;
            
        default:
            api_response(false, 'Action tidak dikenali');
    }
}

api_response(false, 'Metode tidak diizinkan');
?>
