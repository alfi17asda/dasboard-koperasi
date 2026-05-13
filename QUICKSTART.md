# 🚀 QUICK START - Panduan Cepat Setup

## Langkah 1: Setup Database (5 menit)

### Jika menggunakan XAMPP:
1. **Pastikan XAMPP berjalan:**
   - Buka XAMPP Control Panel
   - Klik "Start" untuk Apache dan MySQL

2. **Buka PHPMyAdmin:**
   - Buka browser → http://localhost/phpmyadmin
   - Login dengan username: `root` (tanpa password)

3. **Import Database:**
   - Klik tab **Import** di menu atas
   - Klik **Choose File** → Pilih `database/koperasi.sql`
   - Scroll ke bawah, klik **Import**
   - Tunggu sampai muncul pesan "Import berhasil"

## Langkah 2: Letakkan File di Folder Web (2 menit)

1. Copy folder `testdashboard` ke:
   - **Windows XAMPP:** `C:\xampp\htdocs\testdashboard`
   - **macOS XAMPP:** `/Applications/XAMPP/xamppfiles/htdocs/testdashboard`
   - **Linux XAMPP:** `/opt/lampp/htdocs/testdashboard`

2. Buka file `config.php` dan verifikasi konfigurasi:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');  // Kosongkan jika tidak ada password
   define('DB_NAME', 'koperasi');
   ```

## Langkah 3: Akses Aplikasi (1 menit)

1. Buka browser
2. Masuk ke: **http://localhost/testdashboard/login.php**

3. Login dengan:
   - **Username:** admin
   - **Password:** admin123

## Langkah 4: Mulai Gunakan (1 menit)

Setelah login, Anda bisa:

### 📊 Dashboard
- Lihat statistik anggota, simpanan, dan pinjaman

### 👥 Data Anggota
- Klik "Tambah Anggota"
- Isi data anggota (nomor, nama, KTP, alamat, dll)
- Klik Simpan

### 💰 Simpanan
- Klik "Tambah Simpanan"
- Pilih anggota
- Masukkan jumlah simpanan
- Klik Simpan

### 📈 Laporan
- Pilih bulan dan tahun
- Lihat ringkasan keuangan bulanan

---

## ⚠️ Jika Ada Error

### "Koneksi database gagal"
- Pastikan MySQL sudah dijalankan di XAMPP
- Cek konfigurasi di `config.php`

### "Table tidak ditemukan"
- Import ulang file SQL di PHPMyAdmin
- Pastikan memilih database `koperasi` sebelum import

### Tidak bisa login
- Username: **admin** (jangan salah ketik)
- Password: **admin123**
- Pastikan Cookies diaktifkan di browser

---

## 📱 Struktur Menu Aplikasi

```
Login
  ↓
Dashboard (Home)
  ├─ Data Anggota
  │  └─ Tambah Anggota
  ├─ Simpanan
  │  └─ Tambah Simpanan
  ├─ Pinjaman (sedang dikembangkan)
  ├─ Laporan
  │  └─ Filter Laporan
  └─ Logout
```

---

## 🔧 Konfigurasi untuk Different Databases

### Untuk MySQL Lain (tidak XAMPP)
Edit `config.php`:
```php
define('DB_HOST', 'localhost');     // Ganti sesuai host
define('DB_USER', 'username');      // Username database
define('DB_PASS', 'password');      // Password database
define('DB_NAME', 'koperasi');
```

### Untuk Database Online (Hosting)
```php
define('DB_HOST', 'your-host.com');
define('DB_USER', 'cpanel_username');
define('DB_PASS', 'database_password');
define('DB_NAME', 'database_name');
```

---

## 📋 Checklist Setup

- [ ] MySQL/MariaDB sudah berjalan
- [ ] Database `koperasi` sudah di-import
- [ ] File `config.php` sudah dikonfigurasi
- [ ] Folder `testdashboard` di `htdocs`
- [ ] Bisa akses http://localhost/testdashboard/login.php
- [ ] Bisa login dengan admin/admin123
- [ ] Bisa lihat dashboard

---

## 🎯 Next Steps

1. **Ubah Password Admin:**
   - Login → Settings (akan ditambahkan)
   - Ubah password dari `admin123` ke password yang kuat

2. **Tambah Anggota Baru:**
   - Menu Data Anggota → Tambah Anggota
   - Isi data dengan lengkap

3. **Catat Simpanan:**
   - Menu Simpanan → Tambah Simpanan
   - Pilih anggota dan masukkan jumlah

4. **Lihat Laporan:**
   - Menu Laporan → Pilih bulan/tahun
   - Download PDF (fitur akan ditambahkan)

---

## 💡 Tips

- Gunakan nomor anggota yang konsisten (contoh: KOOP-001, KOOP-002)
- Catat simpanan setiap bulan untuk laporan yang akurat
- Backup database secara berkala via PHPMyAdmin
- Pastikan session login tidak timeout (default 30 menit)

---

**Selamat menggunakan Sistem Dashboard Koperasi! 🎉**

Jika ada pertanyaan atau error, silakan baca bagian troubleshooting di README.md
