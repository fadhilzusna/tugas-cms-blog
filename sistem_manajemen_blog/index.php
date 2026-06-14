<?php
require_once 'cek_login.php';

// Override header JSON dari koneksi.php (halaman ini HTML)
header('Content-Type: text/html; charset=utf-8');

$nama_lengkap = htmlspecialchars(
    $_SESSION['nama_depan'] . ' ' . $_SESSION['nama_belakang'],
    ENT_QUOTES,
    'UTF-8'
);

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrf_token = $_SESSION['csrf_token'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Manajemen Blog</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body{background:#f4f6f9}
        .sidebar{background:#2c3e50;min-height:100vh;color:#fff}
        .sidebar a{color:#bdc3c7;padding:12px 20px;display:block;text-decoration:none;cursor:pointer}
        .sidebar a:hover,.sidebar a.active{background:#34495e;color:#fff;border-left:4px solid #3498db}
        .sidebar .user-info{padding:12px 20px;border-top:1px solid #34495e;border-bottom:1px solid #34495e;font-size:.85rem}
        .sidebar .btn-logout{background:#fa5252;border-color:#fa5252;color:#fff;width:100%}
        .sidebar .btn-logout:hover{background:#e03131;border-color:#e03131;color:#fff}
        .main{padding:20px}
        .thumb{width:50px;height:50px;object-fit:cover;border-radius:50%}
        .card-header{background:#fff}
    </style>
</head>
<body>
<div class="d-flex">
    <div class="sidebar col-2 d-flex flex-column">
        <h4 class="text-center py-4 mb-0">Blog CMS</h4>
        <hr class="m-0">
        <div class="user-info">
            Login sebagai:<br>
            <strong><?= $nama_lengkap ?></strong>
        </div>
        <a href="#" onclick="loadPage('penulis')" id="nav-penulis" class="active">Kelola Penulis</a>
        <a href="#" onclick="loadPage('artikel')" id="nav-artikel">Kelola Artikel</a>
        <a href="#" onclick="loadPage('kategori')" id="nav-kategori">Kelola Kategori Artikel</a>
        <a href="dashboard.php">Dashboard</a>
        <div class="mt-auto p-3">
            <form action="logout.php" method="POST" class="m-0">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token, ENT_QUOTES, 'UTF-8') ?>">
                <button type="submit" class="btn btn-logout btn-sm">Keluar</button>
            </form>
        </div>
    </div>
    <div class="main col-10">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0" id="page-title">Kelola Penulis</h5>
                <button class="btn btn-primary" onclick="openModal('tambah')">+ Tambah</button>
            </div>
            <div class="card-body" id="content-area"></div>
        </div>
    </div>
</div>

<!-- MODAL PENULIS -->
<div class="modal fade" id="modalPenulis" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="formPenulis" enctype="multipart/form-data">
                <input type="hidden" name="id" id="p_id">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="p_title">Tambah Penulis</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Nama Depan</label>
                        <input type="text" class="form-control" name="nama_depan" required>
                    </div>
                    <div class="mb-3">
                        <label>Nama Belakang</label>
                        <input type="text" class="form-control" name="nama_belakang" required>
                    </div>
                    <div class="mb-3">
                        <label>Username</label>
                        <input type="text" class="form-control" name="user_name" required>
                    </div>
                    <div class="mb-3">
                        <label>Password</label>
                        <input type="password" class="form-control" name="password" id="p_pass" required>
                    </div>
                    <div class="mb-3">
                        <label>Foto</label>
                        <input type="file" class="form-control" name="foto" accept="image/*" id="p_foto">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL KATEGORI -->
<div class="modal fade" id="modalKategori" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="formKategori">
                <input type="hidden" name="id" id="k_id">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title" id="k_title">Tambah Kategori</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Nama Kategori</label>
                        <input type="text" class="form-control" name="nama_kategori" required>
                    </div>
                    <div class="mb-3">
                        <label>Keterangan</label>
                        <textarea class="form-control" name="keterangan" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL ARTIKEL -->
<div class="modal fade" id="modalArtikel" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="formArtikel" enctype="multipart/form-data">
                <input type="hidden" name="id" id="a_id">
                <div class="modal-header bg-warning">
                    <h5 class="modal-title" id="a_title">Tambah Artikel</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Judul</label>
                        <input type="text" class="form-control" name="judul" required>
                    </div>
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label>Penulis</label>
                            <select class="form-select" name="id_penulis" id="sel_penulis" required>
                                <option value="">Pilih...</option>
                            </select>
                        </div>
                        <div class="col-6 mb-3">
                            <label>Kategori</label>
                            <select class="form-select" name="id_kategori" id="sel_kategori" required>
                                <option value="">Pilih...</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label>Isi Artikel</label>
                        <textarea class="form-control" name="isi" rows="5" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label>Gambar</label>
                        <input type="file" class="form-control" name="gambar" accept="image/*" id="a_gambar">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Global variables
let current = 'penulis';
let modalPenulis, modalKategori, modalArtikel;

// Initialize modals when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    modalPenulis = new bootstrap.Modal(document.getElementById('modalPenulis'));
    modalKategori = new bootstrap.Modal(document.getElementById('modalKategori'));
    modalArtikel = new bootstrap.Modal(document.getElementById('modalArtikel'));
    
    // Load initial page
    loadPage('penulis');
    
    // Setup form handlers
    document.getElementById('formPenulis').onsubmit = handleFormSubmit('penulis');
    document.getElementById('formKategori').onsubmit = handleFormSubmit('kategori');
    document.getElementById('formArtikel').onsubmit = handleFormSubmit('artikel');
});

// Helper: handle response 401 (session habis)
function handleUnauthorized(json) {
    if (json && json.message && json.message.toLowerCase().includes('login')) {
        alert('Sesi Anda telah berakhir. Silakan login kembali.');
        window.location.href = 'login.php';
        return true;
    }
    return false;
}

// Load page function
async function loadPage(type) {
    current = type;
    
    // Update active menu
    document.querySelectorAll('.sidebar a').forEach(a => a.classList.remove('active'));
    const navEl = document.getElementById('nav-' + type);
    if (navEl) navEl.classList.add('active');
    
    // Update page title
    const titles = {
        'penulis': 'Kelola Penulis',
        'artikel': 'Kelola Artikel',
        'kategori': 'Kelola Kategori Artikel'
    };
    document.getElementById('page-title').textContent = titles[type];
    
    try {
        const response = await fetch('ambil_' + type + '.php');

        if (response.status === 401) {
            window.location.href = 'login.php';
            return;
        }

        const json = await response.json();
        
        console.log('Response for ' + type + ':', json);
        
        if (json.success && json.data) {
            renderTable(type, json.data);
        } else {
            document.getElementById('content-area').innerHTML = 
                '<div class="alert alert-danger">Gagal memuat data: ' + (json.message || 'Unknown error') + '</div>';
        }
    } catch (error) {
        console.error('Error loading ' + type + ':', error);
        document.getElementById('content-area').innerHTML = 
            '<div class="alert alert-danger">Terjadi kesalahan: ' + error.message + '</div>';
    }
    
    // Load dropdowns for artikel
    if (type === 'artikel') {
        loadDropdowns();
    }
}

// Render table function
function renderTable(type, data) {
    console.log('Rendering table for ' + type + ' with data:', data);
    
    let html = '<table class="table table-hover align-middle"><thead class="table-dark">';
    
    if (type === 'penulis') {
        html += '<tr><th>Foto</th><th>Nama</th><th>Username</th><th>Password</th><th>Aksi</th></tr></thead><tbody>';
        
        if (!data || data.length === 0) {
            html += '<tr><td colspan="5" class="text-center">Belum ada data penulis</td></tr>';
        } else {
            data.forEach(function(r) {
                const foto = r.foto && r.foto !== 'default.png' ? 'uploads_penulis/' + r.foto : 'uploads_penulis/default.png';
                html += '<tr>' +
                    '<td><img src="' + foto + '" class="thumb"></td>' +
                    '<td>' + esc(r.nama_depan) + ' ' + esc(r.nama_belakang) + '</td>' +
                    '<td>' + esc(r.user_name) + '</td>' +
                    '<td>******</td>' +
                    '<td>' +
                    '<button class="btn btn-sm btn-warning me-1" onclick="openModal(\'edit\', ' + r.id + ')">Edit</button>' +
                    '<button class="btn btn-sm btn-danger" onclick="deleteItem(\'' + type + '\', ' + r.id + ')">Hapus</button>' +
                    '</td></tr>';
            });
        }
    } else if (type === 'kategori') {
        html += '<tr><th>Nama Kategori</th><th>Keterangan</th><th>Aksi</th></tr></thead><tbody>';
        
        if (!data || data.length === 0) {
            html += '<tr><td colspan="3" class="text-center">Belum ada data kategori</td></tr>';
        } else {
            data.forEach(function(r) {
                html += '<tr>' +
                    '<td>' + esc(r.nama_kategori) + '</td>' +
                    '<td>' + esc(r.keterangan || '-') + '</td>' +
                    '<td>' +
                    '<button class="btn btn-sm btn-warning me-1" onclick="openModal(\'edit\', ' + r.id + ')">Edit</button>' +
                    '<button class="btn btn-sm btn-danger" onclick="deleteItem(\'' + type + '\', ' + r.id + ')">Hapus</button>' +
                    '</td></tr>';
            });
        }
    } else if (type === 'artikel') {
        html += '<tr><th>Gambar</th><th>Judul</th><th>Kategori</th><th>Penulis</th><th>Tanggal</th><th>Aksi</th></tr></thead><tbody>';
        
        if (!data || data.length === 0) {
            html += '<tr><td colspan="6" class="text-center">Belum ada data artikel</td></tr>';
        } else {
            data.forEach(function(r) {
                html += '<tr>' +
                    '<td><img src="uploads_artikel/' + esc(r.gambar) + '" class="thumb" style="border-radius:4px"></td>' +
                    '<td>' + esc(r.judul) + '</td>' +
                    '<td>' + esc(r.nama_kategori) + '</td>' +
                    '<td>' + esc(r.nama_penulis) + '</td>' +
                    '<td>' + esc(r.hari_tanggal) + '</td>' +
                    '<td>' +
                    '<button class="btn btn-sm btn-warning me-1" onclick="openModal(\'edit\', ' + r.id + ')">Edit</button>' +
                    '<button class="btn btn-sm btn-danger" onclick="deleteItem(\'' + type + '\', ' + r.id + ')">Hapus</button>' +
                    '</td></tr>';
            });
        }
    }
    
    html += '</tbody></table>';
    document.getElementById('content-area').innerHTML = html;
}

// Open modal function - GLOBAL FUNCTION
function openModal(mode, id) {
    console.log('Opening modal - mode:', mode, 'id:', id, 'current:', current);
    
    const modalMap = {
        'penulis': modalPenulis,
        'kategori': modalKategori,
        'artikel': modalArtikel
    };
    
    const modal = modalMap[current];
    
    // Reset form
    const formId = 'form' + current.charAt(0).toUpperCase() + current.slice(1);
    document.getElementById(formId).reset();
    
    // Set title
    const titleMap = {
        'penulis': 'p_title',
        'kategori': 'k_title',
        'artikel': 'a_title'
    };
    const titleElement = document.getElementById(titleMap[current]);
    titleElement.textContent = mode === 'tambah' ? 'Tambah ' + current.charAt(0).toUpperCase() + current.slice(1) : 'Edit ' + current.charAt(0).toUpperCase() + current.slice(1);
    
    // Set ID field
    const idMap = {
        'penulis': 'p_id',
        'kategori': 'k_id',
        'artikel': 'a_id'
    };
    document.getElementById(idMap[current]).value = id || '';
    
    // Handle edit mode
    if (mode === 'edit' && id) {
        fetch('ambil_satu_' + current + '.php?id=' + id)
            .then(response => {
                if (response.status === 401) {
                    window.location.href = 'login.php';
                    return Promise.reject('unauthorized');
                }
                return response.json();
            })
            .then(res => {
                console.log('Edit data:', res);
                if (res.success && res.data) {
                    const d = res.data;
                    
                    if (current === 'penulis') {
                        document.querySelector('#formPenulis [name="nama_depan"]').value = d.nama_depan || '';
                        document.querySelector('#formPenulis [name="nama_belakang"]').value = d.nama_belakang || '';
                        document.querySelector('#formPenulis [name="user_name"]').value = d.user_name || '';
                        document.getElementById('p_pass').placeholder = 'Kosongkan jika tidak diubah';
                        document.getElementById('p_pass').required = false;
                    } else if (current === 'kategori') {
                        document.querySelector('#formKategori [name="nama_kategori"]').value = d.nama_kategori || '';
                        document.querySelector('#formKategori [name="keterangan"]').value = d.keterangan || '';
                    } else if (current === 'artikel') {
                        document.querySelector('#formArtikel [name="judul"]').value = d.judul || '';
                        document.getElementById('sel_penulis').value = d.id_penulis || '';
                        document.getElementById('sel_kategori').value = d.id_kategori || '';
                        document.querySelector('#formArtikel [name="isi"]').value = d.isi || '';
                        document.getElementById('a_gambar').required = false;
                    }
                }
            })
            .catch(error => {
                if (error === 'unauthorized') return;
                console.error('Error loading data:', error);
                alert('Gagal memuat data');
            });
    } else {
        // Reset required fields for tambah mode
        if (current === 'artikel') {
            document.getElementById('a_gambar').required = true;
        }
        if (current === 'penulis') {
            document.getElementById('p_pass').required = true;
        }
    }
    
    // Show modal
    if (modal) {
        modal.show();
    } else {
        console.error('Modal not initialized for', current);
    }
}

// Load dropdowns for artikel form
async function loadDropdowns() {
    try {
        const [pResponse, kResponse] = await Promise.all([
            fetch('ambil_penulis.php'),
            fetch('ambil_kategori.php')
        ]);

        if (pResponse.status === 401 || kResponse.status === 401) {
            window.location.href = 'login.php';
            return;
        }
        
        const pData = await pResponse.json();
        const kData = await kResponse.json();
        
        const selPenulis = document.getElementById('sel_penulis');
        const selKategori = document.getElementById('sel_kategori');
        
        if (pData.success) {
            selPenulis.innerHTML = '<option value="">Pilih Penulis...</option>';
            pData.data.forEach(function(r) {
                selPenulis.innerHTML += '<option value="' + r.id + '">' + esc(r.nama_depan) + ' ' + esc(r.nama_belakang) + '</option>';
            });
        }
        
        if (kData.success) {
            selKategori.innerHTML = '<option value="">Pilih Kategori...</option>';
            kData.data.forEach(function(r) {
                selKategori.innerHTML += '<option value="' + r.id + '">' + esc(r.nama_kategori) + '</option>';
            });
        }
    } catch (error) {
        console.error('Error loading dropdowns:', error);
    }
}

// Handle form submit
function handleFormSubmit(type) {
    return async function(e) {
        e.preventDefault();
        
        const idField = {
            'penulis': 'p_id',
            'kategori': 'k_id',
            'artikel': 'a_id'
        };
        
        const id = document.getElementById(idField[type]).value;
        const url = id ? 'update_' + type + '.php' : 'simpan_' + type + '.php';
        const formData = new FormData(e.target);
        
        try {
            const response = await fetch(url, {
                method: 'POST',
                body: formData
            });

            if (response.status === 401) {
                window.location.href = 'login.php';
                return;
            }

            const json = await response.json();
            
            console.log('Submit response:', json);
            
            if (json.success) {
                const modalMap = {
                    'penulis': modalPenulis,
                    'kategori': modalKategori,
                    'artikel': modalArtikel
                };
                modalMap[type].hide();
                loadPage(type);
                alert('Data berhasil disimpan');
            } else {
                alert('Gagal menyimpan data: ' + json.message);
            }
        } catch (error) {
            console.error('Error submitting form:', error);
            alert('Gagal menyimpan data');
        }
    };
}

// Delete item
async function deleteItem(type, id) {
    if (!confirm('Apakah Anda yakin ingin menghapus data ini?')) {
        return;
    }
    
    try {
        const response = await fetch('hapus_' + type + '.php?id=' + id, {
            method: 'POST'
        });

        if (response.status === 401) {
            window.location.href = 'login.php';
            return;
        }

        const json = await response.json();
        
        console.log('Delete response:', json);
        
        if (json.success) {
            loadPage(type);
            alert('Data berhasil dihapus');
        } else {
            alert('Gagal menghapus data: ' + json.message);
        }
    } catch (error) {
        console.error('Error deleting item:', error);
        alert('Gagal menghapus data');
    }
}

// Escape HTML
function esc(s) {
    if (!s) return '';
    return String(s)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
}
</script>
</body>
</html>