@extends('layoutadmin.app')

@section('content')
@php
    $pageTitle = 'Daftar Pengajuan';
@endphp

<style>
:root {
    --primary-color: #4f46e5;
    --primary-dark: #4338ca;
    --success-color: #10b981;
    --danger-color: #ef4444;
    --warning-color: #f59e0b;
    --info-color: #3b82f6;
    --purple-color: #8b5cf6;
    --dark-color: #1e293b;
    --light-bg: #f8fafc;
    --border-color: #e2e8f0;
    --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.05);
    --shadow-md: 0 2px 8px rgba(0, 0, 0, 0.06);
    --shadow-lg: 0 4px 12px rgba(0, 0, 0, 0.08);
    --radius: 8px;
    --transition: all 0.2s ease;
}

/* Header Styles */
.page-header-section {
    position: relative;
    padding: 0.5rem 0;
    margin-bottom: 1.5rem;
}

.header-content {
    margin-bottom: 0.5rem;
}

.header-title.compact {
    font-size: 1.25rem;
    font-weight: 600;
    color: var(--dark-color);
    margin-bottom: 0.25rem;
}

.header-subtitle.compact {
    color: #64748b;
    font-size: 0.75rem;
    margin: 0;
}

.header-divider.compact {
    height: 2px;
    background: linear-gradient(90deg, var(--primary-color), var(--purple-color), transparent);
    border-radius: 4px;
    margin-top: 0.75rem;
}

/* Alert Notification */
.notification-modern.compact {
    position: relative;
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.75rem 1rem;
    border-radius: var(--radius);
    margin-bottom: 1rem;
    overflow: hidden;
    box-shadow: var(--shadow-md);
    animation: slideIn 0.3s ease;
}

.notification-success.compact {
    background: linear-gradient(135deg, #f0fdf4, #dcfce7);
    border-left: 3px solid var(--success-color);
}

.notification-icon.compact {
    width: 32px;
    height: 32px;
    border-radius: 6px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.875rem;
    flex-shrink: 0;
}

.notification-success.compact .notification-icon.compact {
    background: var(--success-color);
    color: white;
}

.notification-content {
    flex: 1;
}

.notification-title.compact {
    font-weight: 600;
    margin-bottom: 0.125rem;
    color: var(--dark-color);
    font-size: 0.75rem;
}

.notification-message.compact {
    margin: 0;
    color: #64748b;
    font-size: 0.7rem;
    line-height: 1.2;
}

.notification-close.compact {
    background: none;
    border: none;
    color: #94a3b8;
    cursor: pointer;
    padding: 0.25rem;
    border-radius: 4px;
    transition: var(--transition);
    font-size: 0.625rem;
}

.notification-close.compact:hover {
    background: rgba(0, 0, 0, 0.05);
    color: var(--dark-color);
}

/* Table Card */
.table-card.compact {
    background: white;
    border-radius: var(--radius);
    box-shadow: var(--shadow-sm);
    overflow: hidden;
    border: 1px solid var(--border-color);
}

.table-card-header.compact {
    padding: 1rem;
    background: linear-gradient(135deg, var(--light-bg), white);
    border-bottom: 1px solid var(--border-color);
}

.table-icon.compact {
    width: 32px;
    height: 32px;
    border-radius: 6px;
    background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 0.875rem;
    margin-right: 0.75rem;
}

h5.compact {
    font-size: 0.875rem;
    font-weight: 600;
    margin: 0;
}

.text-muted.compact {
    font-size: 0.7rem;
}

/* Modern Table */
.table-modern.compact {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    font-size: 0.75rem;
}

.table-modern.compact thead tr {
    background: linear-gradient(135deg, var(--light-bg), white);
}

.table-modern.compact th {
    padding: 0.75rem 1rem;
    font-weight: 600;
    color: var(--dark-color);
    border-bottom: 1px solid var(--border-color);
    white-space: nowrap;
    font-size: 0.7rem;
    text-transform: uppercase;
    letter-spacing: 0.3px;
}

.table-modern.compact th i {
    font-size: 0.65rem;
    margin-right: 0.25rem;
}

.table-modern.compact td {
    padding: 0.75rem 1rem;
    border-bottom: 1px solid var(--border-color);
    vertical-align: middle;
}

.table-modern.compact tbody tr {
    transition: var(--transition);
}

.table-modern.compact tbody tr:nth-child(even) {
    background: #fafafa;
}

.table-modern.compact tbody tr:nth-child(odd) {
    background: white;
}

.table-modern.compact tbody tr:hover {
    background: linear-gradient(135deg, #f8fafc, #f1f5f9) !important;
    transform: translateY(-1px);
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
}

/* Table Content */
.td-content {
    padding: 0.5rem 0;
}

.serial-number.compact {
    display: flex;
    justify-content: center;
}

.serial-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 28px;
    height: 28px;
    background: linear-gradient(135deg, var(--light-bg), #e2e8f0);
    color: #64748b;
    border-radius: 6px;
    font-weight: 600;
    font-size: 0.75rem;
    border: 1px solid #e2e8f0;
}

/* Employee Profile */
.employee-profile.compact {
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
}

.employee-name.compact {
    font-weight: 600;
    color: var(--dark-color);
    margin: 0;
    font-size: 0.8rem;
    line-height: 1.2;
}

/* Date Display */
.date-display {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.date-icon {
    width: 24px;
    height: 24px;
    border-radius: 4px;
    background: linear-gradient(135deg, #f0f9ff, #e0f2fe);
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--info-color);
    font-size: 0.75rem;
}

.date-text {
    font-size: 0.75rem;
    font-weight: 500;
    color: var(--dark-color);
}

/* Type Badge */
.type-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.375rem;
    padding: 0.375rem 0.75rem;
    border-radius: 20px;
    font-size: 0.7rem;
    font-weight: 500;
    text-transform: capitalize;
}

.type-badge.leave {
    background: linear-gradient(135deg, #fef3c7, #fde68a);
    color: #92400e;
    border: 1px solid #fcd34d;
}

.type-badge.permission {
    background: linear-gradient(135deg, #dbeafe, #bfdbfe);
    color: #1e40af;
    border: 1px solid #93c5fd;
}

.type-badge.sick {
    background: linear-gradient(135deg, #fee2e2, #fecaca);
    color: #991b1b;
    border: 1px solid #fca5a5;
}

/* Status Badge */
.status-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.375rem;
    padding: 0.5rem 0.75rem;
    border-radius: 20px;
    font-size: 0.7rem;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 0.3px;
}

.status-approved {
    background: linear-gradient(135deg, #dcfce7, #bbf7d0);
    color: #065f46;
    border: 1px solid #86efac;
}

.status-rejected {
    background: linear-gradient(135deg, #fee2e2, #fecaca);
    color: #991b1b;
    border: 1px solid #fca5a5;
}

.status-pending {
    background: linear-gradient(135deg, #fef3c7, #fde68a);
    color: #92400e;
    border: 1px solid #fcd34d;
}

/* Action Buttons */
.action-buttons.compact {
    display: flex;
    align-items: center;
    gap: 0.25rem;
    justify-content: center;
}

.btn-action {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 30px;
    height: 30px;
    border-radius: 6px;
    border: none;
    cursor: pointer;
    transition: var(--transition);
    font-size: 0.75rem;
}

.btn-action-accept {
    background: linear-gradient(135deg, #dcfce7, #bbf7d0);
    color: #065f46;
    border: 1px solid #86efac;
}

.btn-action-accept:hover {
    background: var(--success-color);
    color: white;
    transform: translateY(-1px);
    box-shadow: 0 2px 6px rgba(16, 185, 129, 0.3);
}

.btn-action-reject {
    background: linear-gradient(135deg, #fee2e2, #fecaca);
    color: #991b1b;
    border: 1px solid #fca5a5;
}

.btn-action-reject:hover {
    background: var(--danger-color);
    color: white;
    transform: translateY(-1px);
    box-shadow: 0 2px 6px rgba(239, 68, 68, 0.3);
}

.btn-action-detail {
    background: linear-gradient(135deg, #dbeafe, #bfdbfe);
    color: #1e40af;
    border: 1px solid #93c5fd;
    text-decoration: none;
}

.btn-action-detail:hover {
    background: var(--info-color);
    color: white;
    transform: translateY(-1px);
    box-shadow: 0 2px 6px rgba(59, 130, 246, 0.3);
    text-decoration: none;
}

/* Empty State */
.empty-table-state.compact {
    padding: 3rem 1rem;
    text-align: center;
}

.empty-table-icon {
    width: 64px;
    height: 64px;
    margin: 0 auto 1rem;
    border-radius: 50%;
    background: linear-gradient(135deg, #f8fafc, #f1f5f9);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    color: #cbd5e1;
}

.empty-table-content {
    max-width: 320px;
    margin: 0 auto;
}

.empty-table-title {
    font-size: 0.875rem;
    font-weight: 600;
    color: var(--dark-color);
    margin-bottom: 0.5rem;
}

.empty-table-text {
    font-size: 0.75rem;
    color: #64748b;
    margin-bottom: 1rem;
}

/* Animations */
@keyframes slideIn {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.animate__animated {
    animation-duration: 0.3s;
    animation-fill-mode: both;
}

.animate__fadeInDown {
    animation-name: slideIn;
}

.animate__fadeInUp {
    animation-name: fadeIn;
}

/* Responsive */
@media (max-width: 768px) {
    .table-modern.compact {
        font-size: 0.7rem;
    }
    
    .table-modern.compact th,
    .table-modern.compact td {
        padding: 0.5rem;
    }
    
    .action-buttons.compact {
        flex-direction: column;
        gap: 0.25rem;
    }
    
    .btn-action {
        width: 26px;
        height: 26px;
    }
}

@media (max-width: 576px) {
    .empty-table-state.compact {
        padding: 2rem 1rem;
    }
}
</style>

<div class="container-fluid px-3 py-3">
    <!-- Header -->
    <div class="page-header-section mb-4">
        <div class="header-content">
            <h1 class="header-title compact">Daftar Pengajuan</h1>
            <div class="header-subtitle compact">Manajemen Pengajuan Cuti & Izin Pegawai</div>
        </div>
        <div class="header-divider compact"></div>
    </div>

    <!-- Success Notification -->
    @if(session('success'))
        <div class="notification-modern notification-success compact animate__animated animate__fadeInDown">
            <div class="notification-icon compact">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="notification-content">
                <h6 class="notification-title compact">Berhasil!</h6>
                <p class="notification-message compact">{{ session('success') }}</p>
            </div>
            <button class="notification-close compact" onclick="this.parentElement.remove()">
                <i class="fas fa-times fa-xs"></i>
            </button>
        </div>
    @endif

    <!-- Table Card -->
    <div class="table-card compact animate__animated animate__fadeInUp">
        <div class="table-card-header compact">
            <div class="d-flex align-items-center">
                <div class="table-icon compact">
                    <i class="fas fa-file-alt fa-sm"></i>
                </div>
                <div>
                    <h5 class="mb-0 compact">Data Pengajuan</h5>
                    <small class="text-muted compact">Total {{ $pengajuan->count() }} pengajuan</small>
                </div>
            </div>
        </div>

        <div class="table-card-body compact">
            <div class="table-responsive">
                <table class="table-modern compact">
                    <thead>
                        <tr>
                            <th width="60">
                                <div class="th-content">
                                    <i class="fas fa-hashtag fa-xs"></i> No
                                </div>
                            </th>
                            <th>
                                <div class="th-content">
                                    <i class="fas fa-user fa-xs"></i> Nama Pegawai
                                </div>
                            </th>
                            <th>
                                <div class="th-content">
                                    <i class="fas fa-calendar-day fa-xs"></i> Tanggal Pengajuan
                                </div>
                            </th>
                            <th>
                                <div class="th-content">
                                    <i class="fas fa-tag fa-xs"></i> Jenis Pengajuan
                                </div>
                            </th>
                            <th width="120" class="text-center">
                                <div class="th-content">
                                    <i class="fas fa-info-circle fa-xs"></i> Status
                                </div>
                            </th>
                            <th width="140" class="text-center">
                                <div class="th-content">
                                    <i class="fas fa-cogs fa-xs"></i> Aksi
                                </div>
                            </th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($pengajuan as $index => $item)
                            <tr class="hover-animate">
                                <td>
                                    <div class="td-content">
                                        <div class="serial-number compact">
                                            <span class="serial-badge">{{ $index + 1 }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="td-content">
                                        <div class="employee-profile compact">
                                            <h6 class="employee-name compact">{{ $item->karyawan->nama ?? 'N/A' }}</h6>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="td-content">
                                        <div class="date-display">
                                            <div class="date-icon">
                                                <i class="fas fa-calendar-alt"></i>
                                            </div>
                                            <span class="date-text">
                                                {{ \Carbon\Carbon::parse($item->tanggal_pengajuan)->format('d M Y') }}
                                            </span>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="td-content">
                                        @php
                                            $typeClass = '';
                                            if ($item->jenis == 'cuti') $typeClass = 'leave';
                                            elseif ($item->jenis == 'izin') $typeClass = 'permission';
                                            elseif ($item->jenis == 'sakit') $typeClass = 'sick';
                                        @endphp
                                        <span class="type-badge {{ $typeClass }}">
                                            <i class="fas fa-{{ $item->jenis == 'cuti' ? 'umbrella-beach' : ($item->jenis == 'izin' ? 'user-clock' : 'user-md') }} fa-xs"></i>
                                            {{ ucfirst($item->jenis) }}
                                        </span>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <div class="td-content">
                                        @if ($item->status == 'diterima')
                                            <span class="status-badge status-approved">
                                                <i class="fas fa-check-circle fa-xs"></i>
                                                Diterima
                                            </span>
                                        @elseif ($item->status == 'ditolak')
                                            <span class="status-badge status-rejected">
                                                <i class="fas fa-times-circle fa-xs"></i>
                                                Ditolak
                                            </span>
                                        @else
                                            <span class="status-badge status-pending">
                                                <i class="fas fa-clock fa-xs"></i>
                                                Ditunda
                                            </span>
                                        @endif
                                    </div>
                                </td>
                                <td class="text-center">
                                    <div class="td-content">
                                        <div class="action-buttons compact">
                                            @if ($item->status == 'ditunda')
                                                <!-- Accept Button -->
                                                <form action="{{ route('admin.pengajuan.updateStatus', $item->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="diterima">
                                                    <button type="submit" class="btn-action btn-action-accept" 
                                                            title="Terima Pengajuan"
                                                            onclick="return confirm('Terima pengajuan ini?')">
                                                        <i class="fas fa-check fa-xs"></i>
                                                    </button>
                                                </form>

                                                <!-- Reject Button -->
                                                <form action="{{ route('admin.pengajuan.updateStatus', $item->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="ditolak">
                                                    <button type="submit" class="btn-action btn-action-reject" 
                                                            title="Tolak Pengajuan"
                                                            onclick="return confirm('Tolak pengajuan ini?')">
                                                        <i class="fas fa-times fa-xs"></i>
                                                    </button>
                                                </form>
                                            @endif

                                            <!-- Detail Button -->
                                            <a href="{{ route('admin.pengajuan.detail', $item->id) }}" 
                                               class="btn-action btn-action-detail"
                                               title="Lihat Detail">
                                                <i class="fas fa-eye fa-xs"></i>
                                            </a>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">
                                    <div class="empty-table-state compact">
                                        <div class="empty-table-icon">
                                            <i class="fas fa-file-invoice"></i>
                                        </div>
                                        <div class="empty-table-content">
                                            <h5 class="empty-table-title">Tidak Ada Pengajuan</h5>
                                            <p class="empty-table-text">Belum ada pengajuan cuti atau izin yang tersedia</p>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-hide notifications
    const notifications = document.querySelectorAll('.notification-modern.compact');
    notifications.forEach(notification => {
        setTimeout(() => {
            notification.style.opacity = '0';
            notification.style.transform = 'translateY(-10px)';
            setTimeout(() => notification.remove(), 300);
        }, 4000);
    });

    // Add row hover animations
    const tableRows = document.querySelectorAll('.table-modern.compact tbody tr');
    tableRows.forEach(row => {
        row.addEventListener('mouseenter', function() {
            if (!this.classList.contains('empty-state')) {
                this.style.transform = 'translateY(-2px)';
                this.style.boxShadow = '0 4px 12px rgba(0, 0, 0, 0.08)';
            }
        });
        
        row.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
            this.style.boxShadow = 'none';
        });
    });

    // Status update confirmation
    const acceptButtons = document.querySelectorAll('.btn-action-accept');
    const rejectButtons = document.querySelectorAll('.btn-action-reject');
    
    acceptButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            if (!confirm('Anda yakin ingin menerima pengajuan ini?')) {
                e.preventDefault();
            }
        });
    });
    
    rejectButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            if (!confirm('Anda yakin ingin menolak pengajuan ini?')) {
                e.preventDefault();
            }
        });
    });

    // Highlight pending applications
    const pendingRows = document.querySelectorAll('tr .status-pending');
    pendingRows.forEach(status => {
        const row = status.closest('tr');
        if (row) {
            row.style.animation = 'pulse 2s infinite';
            
            const style = document.createElement('style');
            style.textContent = `
                @keyframes pulse {
                    0%, 100% { opacity: 1; }
                    50% { opacity: 0.9; }
                }
            `;
            document.head.appendChild(style);
        }
    });
});
</script>
@endsection