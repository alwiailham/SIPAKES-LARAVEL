@extends('admin.layouts.app')

@section('page-title', 'Kelola RW, RT & Akun RT')

@section('content')
<!-- ====================== STATISTICS CARDS ====================== -->
<div class="row">
    <div class="col-12 mb-4">
        <div class="row g-3">
            <div class="col-md-3">
                <div class="card bg-primary text-white shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-0">Total RW</h6>
                                <h2 class="mt-2 mb-0 fw-bold" id="totalRw">0</h2>
                            </div>
                            <i class="fas fa-building fa-2x opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-success text-white shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-0">Total RT</h6>
                                <h2 class="mt-2 mb-0 fw-bold" id="totalRt">0</h2>
                            </div>
                            <i class="fas fa-home fa-2x opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-info text-white shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-0">Total Akun RT</h6>
                                <h2 class="mt-2 mb-0 fw-bold" id="totalAkunRt">0</h2>
                            </div>
                            <i class="fas fa-users fa-2x opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-warning text-white shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-0">RT Tanpa Akun</h6>
                                <h2 class="mt-2 mb-0 fw-bold" id="rtTanpaAkun">0</h2>
                            </div>
                            <i class="fas fa-user-times fa-2x opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ====================== RW SECTION ====================== -->
    <div class="col-md-4">
        <div class="card border-primary mb-4 shadow-sm">
            <div class="card-header bg-primary text-white fw-semibold d-flex justify-content-between align-items-center">
                <span><i class="fas fa-building me-2"></i>Data RW</span>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label fw-medium">Nomor RW</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="fas fa-hashtag text-primary"></i></span>
                        <input type="number" id="nomorRw" class="form-control" placeholder="Contoh: 1, 2, 3" min="1">
                    </div>
                </div>
                <button class="btn btn-primary w-100 mb-3" onclick="tambahRw()">
                    <i class="fas fa-plus-circle me-2"></i>Tambah RW
                </button>

                <div class="mt-3">
                    <h6 class="border-bottom pb-2">Daftar RW</h6>
                    <div class="table-responsive" style="max-height: 300px; overflow-y: auto;">
                        <table class="table table-sm table-hover">
                            <thead class="table-light sticky-top">
                                <tr>
                                    <th>No</th>
                                    <th>RW</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="listRw">
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-3">
                                        <i class="fas fa-building fa-2x mb-2 d-block"></i>
                                        <span>Memuat data RW...</span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ====================== RT SECTION ====================== -->
    <div class="col-md-4">
        <div class="card border-success mb-4 shadow-sm">
            <div class="card-header bg-success text-white fw-semibold">
                <i class="fas fa-home me-2"></i>Data RT
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label fw-medium">Pilih RW</label>
                    <select id="rwSelect" class="form-select">
                        <option value="" disabled selected>-- Pilih RW --</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-medium">Nomor RT</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="fas fa-hashtag text-success"></i></span>
                        <input type="number" id="nomorRt" class="form-control" placeholder="Contoh: 1, 2" min="1">
                    </div>
                </div>
                <button class="btn btn-success w-100 mb-3" onclick="tambahRt()" id="btnTambahRt" disabled>
                    <i class="fas fa-plus-circle me-2"></i>Tambah RT
                </button>

                <div class="mt-3">
                    <h6 class="border-bottom pb-2">Daftar RT</h6>
                    <div class="table-responsive" style="max-height: 300px; overflow-y: auto;">
                        <table class="table table-sm table-hover">
                            <thead class="table-light sticky-top">
                                <tr>
                                    <th>No</th>
                                    <th>RT/RW</th>
                                    <th>Status</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="listRt">
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-3">
                                        <i class="fas fa-home fa-2x mb-2 d-block"></i>
                                        <span>Memuat data RT...</span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ====================== CREATE AKUN SECTION ====================== -->
    <div class="col-md-4">
        <div class="card border-warning mb-4 shadow-sm">
            <div class="card-header bg-warning text-white fw-semibold">
                <i class="fas fa-user-plus me-2"></i>Buat Akun Ketua RT
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label fw-medium">Nama Lengkap</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="fas fa-user text-warning"></i></span>
                        <input type="text" id="namaUser" class="form-control" placeholder="Nama Ketua RT">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-medium">Username</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="fas fa-at text-warning"></i></span>
                        <input type="text" id="username" class="form-control" placeholder="Username unik">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-medium">Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="fas fa-lock text-warning"></i></span>
                        <input type="password" id="password" class="form-control" placeholder="Minimal 6 karakter">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-medium">Pilih RT</label>
                    <select id="rtSelect" class="form-select">
                        <option value="" disabled selected>-- Pilih RT --</option>
                    </select>
                </div>
                <button class="btn btn-warning w-100" onclick="buatAkunRt()" id="btnBuatAkun" disabled>
                    <i class="fas fa-user-plus me-2"></i>Buat Akun RT
                </button>
            </div>
        </div>
    </div>

    <!-- ====================== AKUN RT LIST ====================== -->
    <div class="col-12">
        <div class="card border-info shadow">
            <div class="card-header bg-info text-white fw-semibold">
                <i class="fas fa-users me-2"></i>Daftar Akun Ketua RT
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="fas fa-search"></i></span>
                            <input type="text" id="searchAkun" class="form-control" placeholder="Cari nama, username, atau RT...">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex justify-content-end gap-2">
                            <select id="filterRw" class="form-select w-auto">
                                <option value="">Semua RW</option>
                            </select>
                            <button class="btn btn-outline-info" onclick="loadAkunRt()">
                                <i class="fas fa-sync-alt"></i>
                            </button>
                        </div>
                    </div>
                </div>
                
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-info">
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Username</th>
                                <th>RT/RW</th>
                                <th>Tanggal Dibuat</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="akunRtTable">
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    <i class="fas fa-users fa-3x mb-3 d-block"></i>
                                    <span>Memuat data akun...</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                
                <div id="emptyState" class="text-center mt-3"></div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Konfirmasi Hapus RW -->
<div class="modal fade" id="confirmDeleteRwModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi Hapus RW</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menghapus RW ini?</p>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>Peringatan:</strong> Semua RT dan akun yang terkait juga akan dihapus!
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-danger" id="confirmDeleteRwBtn">Ya, Hapus</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Detail Akun -->
<div class="modal fade" id="detailAkunModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detail Akun</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-4">
                    <div class="bg-info rounded-circle d-inline-flex p-3 mb-2">
                        <i class="fas fa-user fa-3x text-white"></i>
                    </div>
                    <h4 id="detailNama"></h4>
                    <p class="text-muted" id="detailUsername"></p>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="fw-medium text-muted">RT/RW</label>
                        <p class="fw-bold" id="detailRtRw"></p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="fw-medium text-muted">Tanggal Dibuat</label>
                        <p class="fw-bold" id="detailTanggal"></p>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Edit Akun -->
<div class="modal fade" id="editAkunModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Akun</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="editUserId">
                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" id="editNama" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" id="editUsername" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Password Baru (Opsional)</label>
                    <input type="password" id="editPassword" class="form-control" placeholder="Kosongkan jika tidak ingin mengubah">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" onclick="updateAkun()">Simpan</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.card {
    transition: transform 0.2s;
    border: none;
}
.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important;
}
.table td {
    vertical-align: middle;
}
.sticky-top {
    top: 0;
    z-index: 1;
}
.badge-status {
    padding: 5px 10px;
    border-radius: 20px;
    font-size: 0.75rem;
}
.badge-no-akun {
    background-color: #f8d7da;
    color: #721c24;
}
.badge-has-akun {
    background-color: #d1ecf1;
    color: #0c5460;
}
.action-buttons {
    display: flex;
    gap: 0.3rem;
    justify-content: center;
    flex-wrap: wrap;
}
.toast-container {
    z-index: 9999;
}
</style>
@endpush

@push('scripts')
<script>
// ======================
// CEK ELEMEN TERSEDIA
// ======================
function cekElemen() {
    console.log('Memeriksa ketersediaan elemen...');
    const elemen = {
        'totalRw': document.getElementById('totalRw'),
        'totalRt': document.getElementById('totalRt'),
        'totalAkunRt': document.getElementById('totalAkunRt'),
        'rtTanpaAkun': document.getElementById('rtTanpaAkun'),
        'listRw': document.getElementById('listRw'),
        'rwSelect': document.getElementById('rwSelect'),
        'filterRw': document.getElementById('filterRw'),
        'listRt': document.getElementById('listRt'),
        'rtSelect': document.getElementById('rtSelect'),
        'akunRtTable': document.getElementById('akunRtTable'),
        'emptyState': document.getElementById('emptyState'),
        'searchAkun': document.getElementById('searchAkun')
    };
    
    for (let [nama, el] of Object.entries(elemen)) {
        console.log(`- ${nama}: ${el ? '✓' : '✗'}`);
    }
    
    return Object.values(elemen).every(el => el !== null);
}

// ======================
// GLOBAL VARIABLES
// ======================
const token = localStorage.getItem('token');
const headers = {
    'Authorization': 'Bearer ' + token,
    'Content-Type': 'application/json',
    'Accept': 'application/json'
};

// ======================
// FORMAT DATE
// ======================
function formatDate(dateString) {
    if (!dateString) return '-';
    try {
        const date = new Date(dateString);
        return date.toLocaleDateString('id-ID', {
            day: '2-digit',
            month: 'long',
            year: 'numeric'
        });
    } catch {
        return dateString;
    }
}

// ======================
// SHOW TOAST
// ======================
function showToast(type, message) {
    let container = document.getElementById('toastContainer');
    if (!container) {
        container = document.createElement('div');
        container.id = 'toastContainer';
        container.className = 'toast-container position-fixed top-0 end-0 p-3';
        document.body.appendChild(container);
    }
    
    const toast = document.createElement('div');
    toast.className = `toast align-items-center text-white bg-${type === 'success' ? 'success' : type === 'warning' ? 'warning' : 'danger'} border-0`;
    toast.setAttribute('role', 'alert');
    toast.innerHTML = `
        <div class="d-flex">
            <div class="toast-body">${message}</div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    `;
    
    container.appendChild(toast);
    new bootstrap.Toast(toast).show();
    toast.addEventListener('hidden.bs.toast', () => toast.remove());
}

// ======================
// LOAD STATISTICS
// ======================
async function loadStatistics() {
    try {
        const [rwRes, rtRes, akunRes] = await Promise.all([
            fetch('/api/rw', { headers }),
            fetch('/api/rt', { headers }),
            fetch('/api/akun-rt', { headers })
        ]);
        
        const rwData = await rwRes.json();
        const rtData = await rtRes.json();
        const akunData = await akunRes.json();
        
        document.getElementById('totalRw').textContent = rwData.length || 0;
        document.getElementById('totalRt').textContent = rtData.length || 0;
        document.getElementById('totalAkunRt').textContent = akunData.length || 0;
        
        const rtWithAccounts = new Set(akunData.map(u => u.rt_id));
        const tanpaAkun = rtData.filter(rt => !rtWithAccounts.has(rt.id)).length;
        document.getElementById('rtTanpaAkun').textContent = tanpaAkun;
    } catch (error) {
        console.error('Error load statistics:', error);
    }
}

// ======================
// LOAD RW
// ======================
async function loadRw() {
    try {
        const res = await fetch('/api/rw', { headers });
        const data = await res.json();
        
        const listRw = document.getElementById('listRw');
        const rwSelect = document.getElementById('rwSelect');
        const filterRw = document.getElementById('filterRw');
        
        listRw.innerHTML = '';
        rwSelect.innerHTML = '<option value="" disabled selected>-- Pilih RW --</option>';
        filterRw.innerHTML = '<option value="">Semua RW</option>';
        
        if (!data || data.length === 0) {
            listRw.innerHTML = `
                <tr>
                    <td colspan="3" class="text-center text-muted py-3">
                        <i class="fas fa-building fa-2x mb-2 d-block"></i>
                        <span>Belum ada data RW</span>
                    </td>
                </tr>
            `;
        } else {
            data.forEach((rw, i) => {
                listRw.innerHTML += `
                    <tr>
                        <td>${i + 1}</td>
                        <td class="fw-semibold">RW ${rw.nomor_rw}</td>
                        <td class="text-end">
                            <button class="btn btn-sm btn-outline-danger" onclick="konfirmasiHapusRw(${rw.id}, '${rw.nomor_rw}')">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </td>
                    </tr>
                `;
                rwSelect.innerHTML += `<option value="${rw.id}">RW ${rw.nomor_rw}</option>`;
                filterRw.innerHTML += `<option value="${rw.id}">RW ${rw.nomor_rw}</option>`;
            });
        }
        
        updateButtonState();
        await loadStatistics();
    } catch (error) {
        console.error('Error load RW:', error);
        showToast('error', 'Gagal memuat data RW');
    }
}

// ======================
// TAMBAH RW
// ======================
async function tambahRw() {
    const nomor = document.getElementById('nomorRw').value.trim();
    if (!nomor) return showToast('error', 'Nomor RW wajib diisi');
    
    try {
        const res = await fetch('/api/rw', {
            method: 'POST',
            headers,
            body: JSON.stringify({ nomor_rw: parseInt(nomor) })
        });
        
        if (!res.ok) throw new Error();
        
        showToast('success', 'RW berhasil ditambahkan');
        document.getElementById('nomorRw').value = '';
        await loadRw();
        await loadRt();
    } catch {
        showToast('error', 'Gagal menambahkan RW');
    }
}

// ======================
// KONFIRMASI HAPUS RW
// ======================
function konfirmasiHapusRw(id, nomor) {
    const modal = new bootstrap.Modal(document.getElementById('confirmDeleteRwModal'));
    document.getElementById('confirmDeleteRwBtn').onclick = () => {
        hapusRw(id);
        modal.hide();
    };
    modal.show();
}

// ======================
// HAPUS RW
// ======================
async function hapusRw(id) {
    try {
        await fetch(`/api/rw/${id}`, { method: 'DELETE', headers });
        showToast('success', 'RW berhasil dihapus');
        await loadRw();
        await loadRt();
        await loadAkunRt();
    } catch {
        showToast('error', 'Gagal menghapus RW');
    }
}

// ======================
// LOAD RT
// ======================
async function loadRt() {
    try {
        const [akunRes, rtRes] = await Promise.all([
            fetch('/api/akun-rt', { headers }),
            fetch('/api/rt', { headers })
        ]);
        
        const akunData = await akunRes.json();
        const rtData = await rtRes.json();
        
        const rtWithAccounts = new Set(akunData.map(u => u.rt_id));
        
        const listRt = document.getElementById('listRt');
        const rtSelect = document.getElementById('rtSelect');
        
        listRt.innerHTML = '';
        rtSelect.innerHTML = '<option value="" disabled selected>-- Pilih RT --</option>';
        
        if (!rtData || rtData.length === 0) {
            listRt.innerHTML = `
                <tr>
                    <td colspan="4" class="text-center text-muted py-3">
                        <i class="fas fa-home fa-2x mb-2 d-block"></i>
                        <span>Belum ada data RT</span>
                    </td>
                </tr>
            `;
        } else {
            rtData.forEach((rt, i) => {
                const hasAccount = rtWithAccounts.has(rt.id);
                const rwNomor = rt.rw ? rt.rw.nomor_rw : '-';
                
                listRt.innerHTML += `
                    <tr>
                        <td>${i + 1}</td>
                        <td class="fw-semibold">RT ${rt.nomor_rt} / RW ${rwNomor}</td>
                        <td>
                            <span class="badge-status ${hasAccount ? 'badge-has-akun' : 'badge-no-akun'}">
                                ${hasAccount ? 'Sudah ada akun' : 'Belum ada akun'}
                            </span>
                        </td>
                        <td class="text-end">
                            <button class="btn btn-sm btn-outline-danger" onclick="hapusRt(${rt.id})">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </td>
                    </tr>
                `;
                
                if (!hasAccount) {
                    rtSelect.innerHTML += `
                        <option value="${rt.id}">
                            RT ${rt.nomor_rt} / RW ${rwNomor}
                        </option>
                    `;
                }
            });
        }
        
        updateButtonState();
        await loadStatistics();
    } catch (error) {
        console.error('Error load RT:', error);
        showToast('error', 'Gagal memuat data RT');
    }
}

// ======================
// TAMBAH RT
// ======================
async function tambahRt() {
    const rwId = document.getElementById('rwSelect').value;
    const nomor = document.getElementById('nomorRt').value.trim();
    
    if (!rwId || !nomor) return showToast('error', 'Semua field wajib diisi');
    
    try {
        const res = await fetch('/api/rt', {
            method: 'POST',
            headers,
            body: JSON.stringify({
                rw_id: parseInt(rwId),
                nomor_rt: parseInt(nomor)
            })
        });
        
        if (!res.ok) throw new Error();
        
        showToast('success', 'RT berhasil ditambahkan');
        document.getElementById('nomorRt').value = '';
        await loadRt();
    } catch {
        showToast('error', 'Gagal menambahkan RT');
    }
}

// ======================
// HAPUS RT
// ======================
async function hapusRt(id) {
    if (!confirm('Yakin ingin menghapus RT ini?')) return;
    
    try {
        await fetch(`/api/rt/${id}`, { method: 'DELETE', headers });
        showToast('success', 'RT berhasil dihapus');
        await loadRt();
        await loadAkunRt();
    } catch {
        showToast('error', 'Gagal menghapus RT');
    }
}

// ======================
// BUAT AKUN RT
// ======================
async function buatAkunRt() {
    const name = document.getElementById('namaUser').value.trim();
    const username = document.getElementById('username').value.trim();
    const password = document.getElementById('password').value;
    const rtId = document.getElementById('rtSelect').value;
    
    if (!name || !username || !password || !rtId) {
        return showToast('error', 'Semua field wajib diisi');
    }
    
    try {
        const res = await fetch('/api/akun-rt', {
            method: 'POST',
            headers,
            body: JSON.stringify({
                name, username, password,
                rt_id: parseInt(rtId)
            })
        });
        
        if (!res.ok) throw new Error();
        
        showToast('success', 'Akun berhasil dibuat');
        document.getElementById('namaUser').value = '';
        document.getElementById('username').value = '';
        document.getElementById('password').value = '';
        document.getElementById('rtSelect').value = '';
        
        await loadRt();
        await loadAkunRt();
    } catch {
        showToast('error', 'Gagal membuat akun');
    }
}

// ======================
// LOAD AKUN RT
// ======================
async function loadAkunRt() {
    try {
        const search = document.getElementById('searchAkun').value.toLowerCase();
        const rwFilter = document.getElementById('filterRw').value;
        
        const res = await fetch('/api/akun-rt', { headers });
        let data = await res.json();
        
        // Filter data
        data = data.filter(user => {
            if (!user.rt) return false;
            
            if (search) {
                const text = `${user.name} ${user.username} RT ${user.rt.nomor_rt} RW ${user.rt.rw?.nomor_rw || ''}`.toLowerCase();
                if (!text.includes(search)) return false;
            }
            
            if (rwFilter && user.rt.rw_id != rwFilter) return false;
            
            return true;
        });
        
        const tbody = document.getElementById('akunRtTable');
        const emptyState = document.getElementById('emptyState');
        
        if (data.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">
                        <i class="fas fa-user-slash fa-3x mb-3 d-block"></i>
                        <span>Tidak ada data akun</span>
                    </td>
                </tr>
            `;
            emptyState.innerHTML = '';
        } else {
            tbody.innerHTML = data.map((user, i) => {
                const rwNomor = user.rt.rw?.nomor_rw || '-';
                return `
                    <tr>
                        <td>${i + 1}</td>
                        <td class="fw-semibold">${user.name}</td>
                        <td><code>${user.username}</code></td>
                        <td>RT ${user.rt.nomor_rt} / RW ${rwNomor}</td>
                        <td>${formatDate(user.created_at)}</td>
                        <td class="text-center">
                            <div class="action-buttons">
                                <button class="btn btn-sm btn-info" onclick="detailAkun(${user.id})">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="btn btn-sm btn-primary" onclick='editAkun(${JSON.stringify(user)})'>
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-sm btn-danger" onclick="hapusAkun(${user.id})">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                `;
            }).join('');
            emptyState.innerHTML = '';
        }
        
        await loadStatistics();
    } catch (error) {
        console.error('Error load akun:', error);
    }
}

// ======================
// DETAIL AKUN
// ======================
function detailAkun(id) {
    fetch('/api/akun-rt', { headers })
    .then(res => res.json())
    .then(data => {
        const user = data.find(u => u.id === id);
        if (!user) return;
        
        const rwNomor = user.rt.rw?.nomor_rw || '-';
        
        document.getElementById('detailNama').textContent = user.name;
        document.getElementById('detailUsername').textContent = '@' + user.username;
        document.getElementById('detailRtRw').textContent = `RT ${user.rt.nomor_rt} / RW ${rwNomor}`;
        document.getElementById('detailTanggal').textContent = formatDate(user.created_at);
        
        new bootstrap.Modal(document.getElementById('detailAkunModal')).show();
    });
}

// ======================
// EDIT AKUN
// ======================
function editAkun(user) {
    document.getElementById('editUserId').value = user.id;
    document.getElementById('editNama').value = user.name;
    document.getElementById('editUsername').value = user.username;
    document.getElementById('editPassword').value = '';
    
    new bootstrap.Modal(document.getElementById('editAkunModal')).show();
}

// ======================
// UPDATE AKUN
// ======================
async function updateAkun() {
    const id = document.getElementById('editUserId').value;
    const name = document.getElementById('editNama').value.trim();
    const username = document.getElementById('editUsername').value.trim();
    const password = document.getElementById('editPassword').value;
    
    if (!name || !username) return showToast('error', 'Nama dan username wajib diisi');
    
    const data = { name, username };
    if (password) data.password = password;
    
    try {
        const res = await fetch(`/api/akun-rt/${id}`, {
            method: 'PUT',
            headers,
            body: JSON.stringify(data)
        });
        
        if (!res.ok) throw new Error();
        
        showToast('success', 'Akun berhasil diperbarui');
        bootstrap.Modal.getInstance(document.getElementById('editAkunModal')).hide();
        await loadAkunRt();
    } catch {
        showToast('error', 'Gagal memperbarui akun');
    }
}

// ======================
// HAPUS AKUN
// ======================
async function hapusAkun(id) {
    if (!confirm('Yakin ingin menghapus akun ini?')) return;
    
    try {
        await fetch(`/api/akun-rt/${id}`, { method: 'DELETE', headers });
        showToast('success', 'Akun berhasil dihapus');
        await loadRt();
        await loadAkunRt();
    } catch {
        showToast('error', 'Gagal menghapus akun');
    }
}

// ======================
// UPDATE BUTTON STATE
// ======================
function updateButtonState() {
    const rwSelect = document.getElementById('rwSelect');
    const nomorRt = document.getElementById('nomorRt');
    document.getElementById('btnTambahRt').disabled = !(rwSelect?.value && nomorRt?.value);
    
    const nama = document.getElementById('namaUser');
    const username = document.getElementById('username');
    const password = document.getElementById('password');
    const rtSelect = document.getElementById('rtSelect');
    document.getElementById('btnBuatAkun').disabled = !(nama?.value && username?.value && password?.value && rtSelect?.value);
}

// ======================
// EVENT LISTENERS
// ======================
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM siap, memuat data...');
    
    // Cek elemen tersedia
    if (!cekElemen()) {
        console.error('Beberapa elemen tidak ditemukan!');
        return;
    }
    
    // Load data
    loadRw();
    loadRt();
    loadAkunRt();
    loadStatistics();
    
    // Event listeners
    const inputs = ['rwSelect', 'nomorRt', 'namaUser', 'username', 'password', 'rtSelect'];
    inputs.forEach(id => {
        const el = document.getElementById(id);
        if (el) {
            el.addEventListener('input', updateButtonState);
            el.addEventListener('change', updateButtonState);
        }
    });
    
    // Search dengan debounce
    let timeout;
    document.getElementById('searchAkun').addEventListener('input', () => {
        clearTimeout(timeout);
        timeout = setTimeout(loadAkunRt, 300);
    });
    
    // Filter RW
    document.getElementById('filterRw').addEventListener('change', loadAkunRt);
    
    // Enter key
    document.getElementById('nomorRw').addEventListener('keypress', e => {
        if (e.key === 'Enter') tambahRw();
    });
    
    document.getElementById('nomorRt').addEventListener('keypress', e => {
        if (e.key === 'Enter' && !document.getElementById('btnTambahRt').disabled) {
            tambahRt();
        }
    });
    
    document.getElementById('password').addEventListener('keypress', e => {
        if (e.key === 'Enter' && !document.getElementById('btnBuatAkun').disabled) {
            buatAkunRt();
        }
    });
});
</script>
@endpush