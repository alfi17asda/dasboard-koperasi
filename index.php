<?php
// INDEX - File untuk menampilkan daftar file proyek (tidak perlu diakses via browser)
// Gunakan file ini sebagai referensi struktur proyek

/*
STRUKTUR PROYEK SISTEM DASHBOARD KOPERASI
==========================================

testdashboard/
│
├── 📋 FILE DOKUMENTASI
│   ├── README.md              - Dokumentasi lengkap sistem
│   ├── QUICKSTART.md          - Panduan setup cepat (mulai dari sini!)
│   └── index.php              - File ini (referensi struktur)
│
├── 🔐 FILE KONFIGURASI & LOGIN
│   ├── config.php             - Konfigurasi database & fungsi umum
│   └── login.php              - Halaman login pengguna
│
├── 📊 HALAMAN UTAMA
│   ├── dashboard.php          - Dashboard home & statistik
│   ├── anggota.php            - Manajemen data anggota
│   ├── simpanan.php           - Pencatatan simpanan anggota
│   ├── pinjaman.php           - Manajemen pinjaman (dev)
│   └── laporan.php            - Laporan keuangan bulanan
│
├── api/
│   ├── auth.php               - API login/logout
│   ├── anggota.php            - API CRUD anggota
│   └── simpanan.php           - API CRUD simpanan
│
├── database/
│   └── koperasi.sql           - File SQL untuk membuat database
│
└── assets/
    ├── css/
    │   └── style.css          - Styling CSS seluruh aplikasi
    └── js/
        └── main.js            - Fungsi JavaScript utama
*/

// QUICK ACCESS GUIDE
echo "<pre>";
echo "═══════════════════════════════════════════════════════════\n";
echo "  SISTEM DASHBOARD KOPERASI - FILE STRUCTURE\n";
echo "═══════════════════════════════════════════════════════════\n\n";

echo "📖 MULAI DARI SINI:\n";
echo "  1. Baca: QUICKSTART.md (setup cepat 10 menit)\n";
echo "  2. Baca: README.md (dokumentasi lengkap)\n";
echo "  3. Setup database via: database/koperasi.sql\n";
echo "  4. Login ke: login.php\n\n";

echo "🔧 KONFIGURASI:\n";
echo "  • config.php - Edit konfigurasi database di file ini\n";
echo "  • Database: localhost, user: root, pass: (kosong)\n";
echo "  • Default login: admin / admin123\n\n";

echo "📊 HALAMAN UTAMA:\n";
echo "  • login.php        - Halaman masuk sistem\n";
echo "  • dashboard.php    - Dashboard statistik\n";
echo "  • anggota.php      - Kelola data anggota\n";
echo "  • simpanan.php     - Catat simpanan anggota\n";
echo "  • pinjaman.php     - Kelola pinjaman (dev)\n";
echo "  • laporan.php      - Laporan keuangan\n\n";

echo "⚙️  API ENDPOINTS:\n";
echo "  • api/auth.php          - Login/logout\n";
echo "  • api/anggota.php       - CRUD anggota\n";
echo "  • api/simpanan.php      - CRUD simpanan\n\n";

echo "🎨 STYLING & SCRIPTS:\n";
echo "  • assets/css/style.css  - CSS styling\n";
echo "  • assets/js/main.js     - JavaScript functions\n\n";

echo "🗄️  DATABASE:\n";
echo "  • database/koperasi.sql - Import file ini ke MySQL\n\n";

echo "═══════════════════════════════════════════════════════════\n";
echo "</pre>";

?>
