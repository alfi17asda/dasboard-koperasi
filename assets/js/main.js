// JavaScript untuk Dashboard Koperasi

// Fetch API dengan error handling
async function fetchAPI(url, options = {}) {
    try {
        const response = await fetch(url, {
            ...options,
            headers: {
                'Content-Type': 'application/json',
                ...options.headers
            }
        });
        
        const data = await response.json();
        return data;
    } catch (error) {
        console.error('Error:', error);
        return { success: false, message: error.message };
    }
}

// Tampilkan alert
function showAlert(message, type = 'info') {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type}`;
    alertDiv.textContent = message;
    
    const container = document.querySelector('.container') || document.body;
    container.insertBefore(alertDiv, container.firstChild);
    
    setTimeout(() => alertDiv.remove(), 5000);
}

// Format rupiah
function formatRupiah(angka) {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0
    }).format(angka);
}

// Format tanggal
function formatTanggal(tanggal) {
    const date = new Date(tanggal);
    return date.toLocaleDateString('id-ID', {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    });
}

// Login handler
function handleLogin(event) {
    event.preventDefault();
    
    const username = document.querySelector('input[name="username"]').value;
    const password = document.querySelector('input[name="password"]').value;
    
    const formData = new FormData();
    formData.append('action', 'login');
    formData.append('username', username);
    formData.append('password', password);
    
    fetch('api/auth.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            window.location.href = data.data.redirect;
        } else {
            showAlert(data.message, 'danger');
        }
    });
}

// Load anggota
async function loadAnggota() {
    const result = await fetchAPI('api/anggota.php?action=get_all');
    
    if (result.success) {
        const tbody = document.querySelector('table tbody');
        if (tbody) {
            tbody.innerHTML = '';
            result.data.forEach(anggota => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${anggota.no_anggota}</td>
                    <td>${anggota.nama_lengkap}</td>
                    <td>${anggota.no_telepon || '-'}</td>
                    <td>${anggota.status_anggota}</td>
                    <td>
                        <button class="btn btn-primary" onclick="editAnggota(${anggota.id})">Edit</button>
                        <button class="btn btn-danger" onclick="deleteAnggota(${anggota.id})">Hapus</button>
                    </td>
                `;
                tbody.appendChild(row);
            });
        }
    }
}

// Load statistik dashboard
async function loadStatistik() {
    const result = await fetchAPI('api/anggota.php?action=get_stats');
    
    if (result.success) {
        const stats = result.data;
        document.querySelector('[data-stat="anggota"]').textContent = stats.total_anggota;
        document.querySelector('[data-stat="simpanan"]').textContent = formatRupiah(stats.total_simpanan);
        document.querySelector('[data-stat="pinjaman"]').textContent = formatRupiah(stats.total_pinjaman_aktif);
        document.querySelector('[data-stat="lunas"]').textContent = formatRupiah(stats.total_pinjaman_lunas);
    }
}

// Tambah anggota
async function handleAddAnggota(event) {
    event.preventDefault();
    
    const formData = new FormData(event.target);
    formData.append('action', 'add');
    
    const response = await fetch('api/anggota.php?action=add', {
        method: 'POST',
        body: formData
    });
    
    const data = await response.json();
    
    if (data.success) {
        showAlert('Anggota berhasil ditambahkan', 'success');
        event.target.reset();
        setTimeout(() => loadAnggota(), 1000);
    } else {
        showAlert(data.message, 'danger');
    }
}

// Tambah simpanan
async function handleAddSimpanan(event) {
    event.preventDefault();
    
    const formData = new FormData(event.target);
    formData.append('action', 'add');
    
    const response = await fetch('api/simpanan.php?action=add', {
        method: 'POST',
        body: formData
    });
    
    const data = await response.json();
    
    if (data.success) {
        showAlert('Simpanan berhasil ditambahkan', 'success');
        event.target.reset();
        setTimeout(() => loadSimpanan(), 1000);
    } else {
        showAlert(data.message, 'danger');
    }
}

// Load simpanan
async function loadSimpanan() {
    const result = await fetchAPI('api/simpanan.php?action=get_all');
    
    if (result.success) {
        const tbody = document.querySelector('table tbody');
        if (tbody) {
            tbody.innerHTML = '';
            result.data.forEach(simpanan => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${simpanan.no_anggota}</td>
                    <td>${simpanan.nama_lengkap}</td>
                    <td>${simpanan.jenis_simpanan}</td>
                    <td>${formatRupiah(simpanan.jumlah)}</td>
                    <td>${formatTanggal(simpanan.tanggal_simpan)}</td>
                `;
                tbody.appendChild(row);
            });
        }
    }
}

// Logout
function handleLogout() {
    if (confirm('Apakah Anda yakin ingin logout?')) {
        const formData = new FormData();
        formData.append('action', 'logout');

        fetch('api/auth.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                window.location.href = data.data && data.data.redirect ? data.data.redirect : 'login.php';
            } else {
                showAlert(data.message, 'danger');
            }
        })
        .catch(err => {
            console.error(err);
            showAlert('Gagal melakukan logout', 'danger');
        });
    }
}

// Initialize saat halaman dimuat
document.addEventListener('DOMContentLoaded', function() {
    const loginForm = document.querySelector('form[onsubmit="handleLogin(event)"]');
    if (loginForm) {
        loginForm.addEventListener('submit', handleLogin);
    }

    // Laporan page
    const btnLihat = document.getElementById('btnLihat');
    const btnPDF = document.getElementById('btnPDF');
    const btnWord = document.getElementById('btnWord');

    if (btnLihat) btnLihat.addEventListener('click', generateLaporan);
    if (btnPDF) btnPDF.addEventListener('click', exportPDF);
    if (btnWord) btnWord.addEventListener('click', exportWord);
});

// Generate laporan (ambil data dari API dan isi ke template)
async function generateLaporan() {
    const bulan = document.getElementById('bulan').value;
    const tahun = document.getElementById('tahun').value;

    // gunakan endpoint stats untuk total sederhana
    const result = await fetchAPI('api/anggota.php?action=get_stats');

    if (result.success) {
        const stats = result.data;
        document.getElementById('total_simpanan').textContent = formatRupiah(stats.total_simpanan || 0);
        document.getElementById('total_pinjaman').textContent = formatRupiah(stats.total_pinjaman_aktif || 0);
        // Pendapatan dan beban belum tersedia di API; tampilkan 0 untuk sekarang
        document.getElementById('total_pendapatan').textContent = formatRupiah(0);
        document.getElementById('total_beban').textContent = formatRupiah(0);

        const saldo = (stats.total_simpanan || 0) - (stats.total_pinjaman_aktif || 0);
        document.getElementById('saldo_akhir').innerHTML = '<strong>' + formatRupiah(saldo) + '</strong>';
        showAlert('Laporan berhasil dimuat', 'success');
    } else {
        showAlert('Gagal memuat data laporan', 'danger');
    }
}

// Export printable window for PDF (user can Save as PDF)
function exportPDF() {
    const content = document.getElementById('reportContent');
    if (!content) return showAlert('Tidak ada laporan untuk dicetak', 'danger');

    const win = window.open('', '_blank');
    win.document.write('<html><head><title>Laporan Keuangan</title>');
    win.document.write('<link rel="stylesheet" href="../assets/css/style.css">');
    win.document.write('</head><body>');
    win.document.write(content.outerHTML);
    win.document.write('</body></html>');
    win.document.close();
    win.focus();
    // delay untuk memastikan resources termuat
    setTimeout(() => win.print(), 500);
}

// Export Word (.doc) by generating HTML blob
function exportWord() {
    const content = document.getElementById('reportContent');
    if (!content) return showAlert('Tidak ada laporan untuk diekspor', 'danger');

    const header = '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:w="urn:schemas-microsoft-com:office:word" xmlns="http://www.w3.org/TR/REC-html40">\n<head><meta charset="utf-8"><title>Laporan Keuangan</title></head><body>';
    const footer = '</body></html>';
    const sourceHTML = header + content.outerHTML + footer;

    const blob = new Blob(['\ufeff', sourceHTML], {
        type: 'application/msword'
    });

    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = 'laporan_keuangan.doc';
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
    URL.revokeObjectURL(url);
}
