# 🏢 Sistem Dashboard Koperasi

Sistem informasi untuk mengelola data anggota, simpanan, pinjaman, dan laporan keuangan koperasi secara digital.

## 📋 Fitur Utama

- 👥 **Manajemen Anggota**: Tambah, edit, dan kelola data anggota koperasi
- 💰 **Simpanan Anggota**: Catat simpanan pokok, wajib, dan sukarela
- 📊 **Dashboard Statistik**: Tampilan ringkas jumlah anggota, simpanan, dan pinjaman
- 📈 **Laporan Keuangan**: Laporan bulanan keuangan koperasi
- 🔐 **Sistem Login**: Keamanan dengan username dan password

## 🛠️ Persyaratan Sistem

- **PHP** 7.0 atau lebih tinggi
- **MySQL/MariaDB** 5.5 atau lebih tinggi
- **Web Server** (Apache, Nginx, atau sejenisnya)
- **PHPMyAdmin** (untuk manajemen database melalui GUI)

## 📁 Struktur Proyek

```
testdashboard/
├── database/
│   └── koperasi.sql          # File SQL untuk membuat database
├── api/
│   ├── auth.php              # API untuk login/logout
│   ├── anggota.php           # API untuk manajemen anggota
│   └── simpanan.php          # API untuk manajemen simpanan
├── assets/
│   ├── css/
│   │   └── style.css         # File CSS untuk styling
│   └── js/
│       └── main.js           # File JavaScript untuk fungsi
├── config.php                # Konfigurasi database
├── login.php                 # Halaman login
├── dashboard.php             # Halaman dashboard utama
├── anggota.php              # Halaman manajemen anggota
├── simpanan.php             # Halaman manajemen simpanan
├── pinjaman.php             # Halaman manajemen pinjaman (pengembangan)
├── laporan.php              # Halaman laporan keuangan
└── README.md                # File dokumentasi ini
```

## 🚀 Instalasi & Setup

### 1. Persiapan File

Pastikan semua file sudah ada di folder proyek Anda:
- Unduh atau buat semua file sesuai struktur di atas
- Letakkan di folder web server Anda (biasanya `htdocs` untuk XAMPP)

### 2. Setup Database dengan PHPMyAdmin

#### Cara 1: Import SQL File
1. Buka PHPMyAdmin (biasanya di `http://localhost/phpmyadmin`)
2. Klik tab **"Import"**
3. Pilih file `database/koperasi.sql`
4. Klik **"Go"** untuk mengimport
5. Database `koperasi` akan otomatis dibuat

#### Cara 2: Manual melalui Query
1. Buka PHPMyAdmin
2. Klik tab **"SQL"**
3. Copy seluruh isi file `database/koperasi.sql`
4. Paste ke kolom SQL
5. Klik **"Go"**

### 3. Konfigurasi Database (config.php)

Buka file `config.php` dan sesuaikan dengan konfigurasi database Anda:

```php
define('DB_HOST', 'localhost');      // Host database (biasanya localhost)
define('DB_USER', 'root');           // Username database
define('DB_PASS', '');               // Password database (kosongkan jika tidak ada)
define('DB_NAME', 'koperasi');       // Nama database
```

### 4. Akses Aplikasi

Buka browser dan akses:
```
http://localhost/testdashboard/login.php
```

## 🔑 Data Login Default

**Username:** `admin`  
**Password:** `admin123`

⚠️ **Penting:** Ubah password setelah login pertama kali!

## 📖 Panduan Penggunaan

### Dashboard Utama
- Menampilkan statistik ringkas:
  - Total anggota aktif
  - Total simpanan seluruh anggota
  - Total pinjaman yang aktif
  - Total pinjaman yang sudah lunas

### Manajemen Anggota
1. Klik menu **"Data Anggota"**
2. Klik tombol **"+ Tambah Anggota"**
3. Isi form dengan data anggota:
   - Nomor anggota (format: KOOP-001, KOOP-002, dst)
   - Nama lengkap
   - Jenis kelamin
   - Nomor identitas (KTP/SIM/Paspor)
   - Alamat
   - Nomor telepon
   - Tanggal bergabung
4. Klik **"Simpan"**

### Pencatatan Simpanan
1. Klik menu **"Simpanan"**
2. Klik tombol **"+ Tambah Simpanan"**
3. Pilih anggota dari dropdown
4. Isi data simpanan:
   - Jenis simpanan: Pokok, Wajib, atau Sukarela
   - Jumlah simpanan (Rp)
   - Tanggal simpan
   - Keterangan (opsional)
5. Klik **"Simpan"**
6. Transaksi akan otomatis tercatat di laporan

### Laporan Keuangan
1. Klik menu **"Laporan"**
2. Pilih bulan dan tahun
3. Lihat ringkasan keuangan:
   - Total simpanan
   - Total pinjaman
   - Total pendapatan
   - Total beban
   - Saldo akhir

## 🗄️ Struktur Database

### Tabel Utama

#### admin
Menyimpan data pengguna sistem
```
- id (INT) - Primary Key
- username (VARCHAR) - Unik
- password (VARCHAR) - Hash MD5
- nama_lengkap (VARCHAR)
- email (VARCHAR)
- role (ENUM) - admin/manager/staff
- status (ENUM) - aktif/nonaktif
```

#### anggota
Menyimpan data anggota koperasi
```
- id (INT) - Primary Key
- no_anggota (VARCHAR) - Unik
- nama_lengkap (VARCHAR)
- jenis_kelamin (ENUM)
- no_identitas (VARCHAR)
- alamat (TEXT)
- no_telepon (VARCHAR)
- email (VARCHAR)
- status_anggota (ENUM) - aktif/nonaktif/keluar
- tanggal_bergabung (DATE)
```

#### simpanan
Menyimpan data simpanan anggota
```
- id (INT) - Primary Key
- id_anggota (INT) - Foreign Key ke anggota
- jenis_simpanan (ENUM) - pokok/wajib/sukarela
- jumlah (DECIMAL)
- tanggal_simpan (DATE)
- keterangan (VARCHAR)
```

#### pinjaman
Menyimpan data pinjaman anggota
```
- id (INT) - Primary Key
- id_anggota (INT) - Foreign Key ke anggota
- no_pinjaman (VARCHAR) - Unik
- jumlah_pinjam (DECIMAL)
- bunga_persen (DECIMAL)
- jangka_waktu (INT) - dalam bulan
- status (ENUM) - pending/disetujui/ditolak/aktif/lunas
- cicilan_bulanan (DECIMAL)
```

#### transaksi
Menyimpan semua transaksi keuangan
```
- id (INT) - Primary Key
- jenis_transaksi (ENUM) - simpan/tarik/bayar_pinjaman/biaya/bonus
- id_anggota (INT) - Foreign Key
- deskripsi (VARCHAR)
- debit (DECIMAL)
- kredit (DECIMAL)
- tanggal_transaksi (DATE)
```

## 🔧 Troubleshooting

### Error: "Koneksi database gagal"
- Pastikan MySQL/MariaDB berjalan
- Cek konfigurasi di file `config.php`
- Verifikasi username dan password database

### Error: "Table tidak ditemukan"
- Import ulang file `database/koperasi.sql`
- Pastikan database `koperasi` terbuat
- Gunakan PHPMyAdmin untuk verifikasi

### Tidak bisa login
- Pastikan akun admin ada di database
- Default username: `admin`, password: `admin123`
- Check apakah status admin adalah `aktif`

### Halaman blank atau error 500
- Cek error log PHP di folder logs
- Pastikan file `config.php` tidak ada syntax error
- Verifikasi permissions folder (755 untuk folder, 644 untuk file)

## 📝 Tips Pengembangan

### Menambah Fitur Baru
1. Buat API baru di folder `api/`
2. Implementasikan di halaman PHP
3. Tambahkan JavaScript di `assets/js/main.js`
4. Update styling di `assets/css/style.css`

### Upgrade Database
1. Buat backup database terlebih dahulu
2. Jalankan query ALTER TABLE di PHPMyAdmin
3. Test ulang seluruh fitur

## 🔐 Keamanan

- Password disimpan dengan hash MD5 (untuk production gunakan bcrypt/password_hash)
- Input data di-sanitasi dengan `mysqli_real_escape_string`
- Cek session login di setiap halaman
- CORS headers untuk proteksi API

### Rekomendasi Keamanan Produksi:
1. Ganti hash MD5 dengan bcrypt atau Argon2
2. Implementasikan HTTPS
3. Gunakan parameterized queries (prepared statements)
4. Validasi input di server-side
5. Implementasikan rate limiting
6. Backup database berkala

## 📞 Support & Dokumentasi

Untuk informasi lebih lanjut tentang:
- **PHPMyAdmin**: https://www.phpmyadmin.net/docs/
- **MySQL**: https://dev.mysql.com/doc/
- **PHP**: https://www.php.net/manual/

## 📄 Lisensi

Sistem ini dapat dimodifikasi dan digunakan sesuai kebutuhan koperasi Anda.

## ✨ Catatan Pengembangan

Fitur yang masih dalam pengembangan:
- ✅ Dashboard & Statistik
- ✅ Manajemen Anggota
- ✅ Pencatatan Simpanan
- ⏳ Manajemen Pinjaman (versi lanjut)
- ⏳ Laporan Cetak PDF (versi lanjut)
- ⏳ Export ke Excel (versi lanjut)
- ⏳ Multi-user dengan role berbeda

---

**Dibuat dengan ❤️ untuk Koperasi Indonesia**  
Terakhir diupdate: 13 Mei 2026
