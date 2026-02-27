@extends('admin.layouts.app')

@section('page-title', 'Activity Log')

@section('content')
<div class="card shadow-sm">
    <div class="card-header d-flex align-items-center justify-content-between">
        <div class="fw-semibold">
            <i class="fas fa-history me-2"></i> Riwayat Aktivitas Pengguna
        </div>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-sm table-hover align-middle">
                <thead class="table-light text-center">
                    <tr>
                        <th width="4%">No</th>
                        <th>User</th>
                        <th width="10%">Role</th>
                        <th>Aktivitas</th>
                        <th width="15%">Waktu</th>
                        <th width="12%">Status</th>
                    </tr>
                </thead>
                <tbody id="activityLogTable">
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            <i class="fas fa-spinner fa-spin me-2"></i> Memuat data...
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const token = localStorage.getItem('token');

/* ==============================
   STATUS BADGE
============================== */
function getStatus(aktivitas) {
    const text = aktivitas.toLowerCase();
    if (text.includes('login')) return { label: 'Login', class: 'bg-info' };
    if (text.includes('tambah')) return { label: 'Create', class: 'bg-success' };
    if (text.includes('edit')) return { label: 'Update', class: 'bg-warning' };
    if (text.includes('hapus')) return { label: 'Delete', class: 'bg-danger' };
    return { label: 'Aktivitas', class: 'bg-secondary' };
}

/* ==============================
   ESCAPE HTML (AMAN)
============================== */
function escapeHtml(text) {
    return text
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;")
        .replace(/'/g, "&#039;");
}

/* ==============================
   TOGGLE AKTIVITAS (GLOBAL)
============================== */
function toggleActivity(el) {
    const div = el.previousElementSibling;
    const fullText = div.getAttribute('data-full');

    if (el.innerText === 'Lihat selengkapnya') {
        div.innerText = fullText;
        el.innerText = 'Sembunyikan';
    } else {
        div.innerText = fullText.substring(0, 80) + '...';
        el.innerText = 'Lihat selengkapnya';
    }
}

/* ==============================
   LOAD ACTIVITY LOG
============================== */
function loadLogs() {
    fetch('/api/admin/activity-logs', {
        headers: {
            'Authorization': 'Bearer ' + token,
            'Accept': 'application/json'
        }
    })
    .then(res => res.json())
    .then(data => {
        const table = document.getElementById('activityLogTable');
        table.innerHTML = '';

        if (!data.length) {
            table.innerHTML = `
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">
                        Tidak ada aktivitas
                    </td>
                </tr>`;
            return;
        }

        data.forEach((log, index) => {
            const role = log.user?.role ?? '-';
            const roleBadge = role === 'admin' ? 'bg-primary' : 'bg-success';
            const status = getStatus(log.aktivitas);

            const time = new Date(log.created_at);
            const jam = time.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
            const tanggal = time.toLocaleDateString('id-ID');

            const aktivitas = escapeHtml(log.aktivitas);

            table.innerHTML += `
                <tr>
                    <td class="text-center">${index + 1}</td>

                    <td>
                        <div class="fw-semibold">${log.user?.name ?? '-'}</div>
                        <small class="text-muted">${log.user?.username ?? ''}</small>
                    </td>

                    <td class="text-center">
                        <span class="badge ${roleBadge} text-capitalize">${role}</span>
                    </td>

                    <td style="max-width:420px;">
                        <div class="activity-text" data-full="${aktivitas}">
                            ${aktivitas.length > 80 ? aktivitas.substring(0, 80) + '...' : aktivitas}
                        </div>

                        ${aktivitas.length > 80 ? `
                            <a href="javascript:void(0)"
                               class="text-primary small"
                               onclick="toggleActivity(this)">
                               Lihat selengkapnya
                            </a>
                        ` : ''}
                    </td>

                    <td class="text-center">
                        <div class="fw-semibold">${jam}</div>
                        <small class="text-muted">${tanggal}</small>
                    </td>

                    <td class="text-center">
                        <span class="badge ${status.class}">
                            ${status.label}
                        </span>
                    </td>
                </tr>
            `;
        });
    })
    .catch(() => {
        document.getElementById('activityLogTable').innerHTML = `
            <tr>
                <td colspan="6" class="text-danger text-center py-4">
                    Gagal memuat data
                </td>
            </tr>`;
    });
}

document.addEventListener('DOMContentLoaded', loadLogs);
</script>

@endpush
