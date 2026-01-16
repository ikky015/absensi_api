@extends('layoutadmin.app')

@section('content')
@php
    $pageTitle = 'Daftar Pegawai';
@endphp
<div class="container-fluid px-3 py-3">
    <!-- Compact Header -->
    <div class="page-header-section mb-4 animate__animated animate__fadeInDown">
        <div class="row align-items-center">
            <div class="col-md-12">
                <div class="header-content">
                    <h1 class="header-title compact">Daftar Pegawai</h1>
                    <div class="header-subtitle compact">Sistem Manajemen Pegawai</div>
                </div>
            </div>
        </div>
        <div class="header-divider compact"></div>
    </div>

    <!-- Success/Error Messages -->
    @if (session('success'))
        <div class="notification-modern notification-success compact animate__animated animate__bounceIn">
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

    @if (session('error'))
        <div class="notification-modern notification-error compact animate__animated animate__bounceIn">
            <div class="notification-icon compact">
                <i class="fas fa-exclamation-circle"></i>
            </div>
            <div class="notification-content">
                <h6 class="notification-title compact">Gagal!</h6>
                <p class="notification-message compact">{{ session('error') }}</p>
            </div>
            <button class="notification-close compact" onclick="this.parentElement.remove()">
                <i class="fas fa-times fa-xs"></i>
            </button>
        </div>
    @endif

    <!-- Data Table Card -->
    <div class="table-card compact animate__animated animate__fadeInUp" style="animation-delay: 0.5s">
        <div class="table-card-header compact">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                <div class="d-flex align-items-center">
                    <div class="table-icon compact">
                        <i class="fas fa-users fa-sm"></i>
                    </div>
                    <div>
                        <h5 class="mb-0 compact">Data Pegawai</h5>
                        <small class="text-muted compact">Menampilkan {{ $karyawan->count() }} Pegawai</small>
                    </div>
                </div>
                <div class="table-actions">
                    <div class="d-flex align-items-center gap-2">
                        <form action="{{ route('karyawan.index') }}" method="GET" class="search-form">
                            <div class="search-box compact">
                                <i class="fas fa-search search-icon compact"></i>
                                <input type="text" name="search" class="search-input compact" placeholder="Cari pegawai..." value="{{ $keyword ?? '' }}">
                            </div>
                        </form>
                        <button class="btn-table-action compact" title="Refresh Data" onclick="window.location.reload()">
                            <i class="fas fa-redo-alt fa-xs"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="table-card-body compact">
            <div class="table-responsive">
                <table class="table-modern compact" id="employeeTable">
                    <thead>
                        <tr>
                            <th width="60">
                                <div class="th-content compact">
                                    <div class="table-sortable">No</div>
                                </div>
                            </th>
                            <th>
                                <div class="th-content compact">
                                    <div class="table-sortable">
                                        <i class="fas fa-user me-1 fa-xs"></i>Nama Pegawai
                                    </div>
                                </div>
                            </th>
                            <th>
                                <div class="th-content compact">
                                    <div class="table-sortable">
                                        <i class="fas fa-id-badge me-1 fa-xs"></i>NIP
                                    </div>
                                </div>
                            </th>
                            <th>
                                <div class="th-content compact">
                                    <div class="table-sortable">
                                        <i class="fas fa-star me-1 fa-xs"></i>Pangkat
                                    </div>
                                </div>
                            </th>
                            <th>
                                <div class="th-content compact">
                                    <div class="table-sortable">
                                        <i class="fas fa-user-tie me-1 fa-xs"></i>Jabatan
                                    </div>
                                </div>
                            </th>
                            <th>
                                <div class="th-content compact">
                                    <div class="table-sortable">
                                        <i class="fas fa-building me-1 fa-xs"></i>Kantor
                                    </div>
                                </div>
                            </th>
                            <th>
                                <div class="th-content compact">
                                    <div class="table-sortable">
                                        <i class="fas fa-money-bill-wave me-1 fa-xs"></i>Gaji
                                    </div>
                                </div>
                            </th>
                            <th>
                                <div class="th-content compact">
                                    <div class="table-sortable">
                                        <i class="fas fa-envelope me-1 fa-xs"></i>Email
                                    </div>
                                </div>
                            </th>
                            <th>
                                <div class="th-content compact">
                                    <div class="table-sortable">
                                        <i class="fas fa-phone me-1 fa-xs"></i>No Hp
                                    </div>
                                </div>
                            </th>
                            <th width="100" class="text-center">
                                <div class="th-content compact">
                                    <i class="fas fa-cogs me-1 fa-xs"></i>Aksi
                                </div>
                            </th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($karyawan as $data)
                        <tr class="table-row compact hover-animate">
                            <td>
                                <div class="td-content">
                                    <div class="serial-number compact">
                                        <span class="serial-badge">{{ $loop->iteration }}</span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="td-content">
                                    <div class="employee-profile compact">
                                        <div class="employee-avatar compact">
                                            <div class="avatar-circle">
                                                <span class="avatar-initials">{{ strtoupper(substr($data->nama, 0, 2)) }}</span>
                                            </div>
                                        </div>
                                        <div class="employee-details compact">
                                            <div class="employee-main-info">
                                                <h6 class="employee-name compact">{{ $data->nama }}</h6>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="td-content">
                                    <div class="identifier-badge compact">
                                        <i class="fas fa-hashtag identifier-icon"></i>
                                        <span class="identifier-value">{{ $data->user->nip ?? '-' }}</span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="td-content">
                                    @if($data->user->pangkat ?? false)
                                        <div class="rank-display compact">
                                            <div class="rank-icon">
                                                <i class="fas fa-award"></i>
                                            </div>
                                            <span class="rank-value">{{ $data->user->pangkat }}</span>
                                        </div>
                                    @else
                                        <span class="empty-data compact">-</span>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <div class="td-content">
                                    @if($data->user->position ?? false)
                                        <div class="position-badge compact">
                                            <div class="position-icon">
                                                <i class="fas fa-user-tie"></i>
                                            </div>
                                            <span class="position-title">{{ $data->user->position }}</span>
                                        </div>
                                    @else
                                        <span class="empty-data compact">-</span>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <div class="td-content">
                                    @if($data->user->department ?? false)
                                        <div class="department-badge compact">
                                            <div class="department-icon">
                                                <i class="fas fa-building"></i>
                                            </div>
                                            <span class="department-name">{{ $data->user->department }}</span>
                                        </div>
                                    @else
                                        <span class="empty-data compact">-</span>
                                    @endif
                                </div>
                            </td>
                                <td>
                                    <div class="td-content">
                                        @if($data->user && $data->user->salary)
                                            <div class="salary-display compact">
                                                <div class="salary-amount">
                                                    <i class="fas fa-wallet salary-icon"></i>
                                                    <span class="salary-value">{{ number_format($data->user->salary, 0, ',', '.') }}</span>
                                                </div>
                                                @if($data->user->salaryDeductions->where('status', 'active')->count() > 0)
                                                <div class="salary-deduction-info">
                                                    <i class="fas fa-exclamation-circle deduction-icon"></i>
                                                    <span class="deduction-amount">
                                                        Potongan:{{ number_format($data->user->salaryDeductions->where('status', 'active')->sum('amount'), 0, ',', '.') }}
                                                    </span>
                                                </div>
                                            @endif
                                            </div>
                                        @else
                                            <span class="empty-data compact">-</span>
                                        @endif
                                    </div>
                                </td>
                            <td>
                                <div class="td-content">
                                    <div class="employee-contact compact">
                                        <i class="fas fa-envelope contact-icon"></i>
                                        <span class="contact-text">{{ $data->email }}</span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="td-content">
                                    <div class="employee-contact compact">
                                        <i class="fas fa-phone contact-icon"></i>
                                        <span class="contact-text">{{ $data->no_hp }}</span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="td-content">
                                    <div class="action-buttons compact">
                                        <div class="btn-group-action">
                                            <a href="{{ route('karyawan.show', $data->id) }}" 
                                               class="btn-action btn-action-edit compact"
                                               title="Detail">
                                                <i class="fas fa-eye fa-xs"></i>
                                            </a>
                                            <button class="btn-action btn-action-delete compact" 
                                                    onclick="confirmDelete({{ $data->id }}, '{{ $data->nama }}')"
                                                    title="Hapus">
                                                <i class="fas fa-trash-alt fa-xs"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9">
                                <div class="empty-table-state compact">
                                    <div class="empty-table-icon">
                                        <i class="fas fa-user-slash"></i>
                                    </div>
                                    <div class="empty-table-content">
                                        <h5 class="empty-table-title">Data Pegawai Kosong</h5>
                                        <p class="empty-table-text">Belum ada data pegawai yang tersedia</p>
                                        @if($keyword)
                                            <button onclick="window.location.href='{{ route('karyawan.index') }}'" class="btn-empty-action compact">
                                                <i class="fas fa-redo me-1"></i>Reset Pencarian
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($karyawan->count() > 0)
            <div class="table-card-footer compact">
                <div class="table-footer-content">
                    <div class="table-info">
                        <span class="info-text">
                            Menampilkan {{ $karyawan->firstItem() }} - {{ $karyawan->lastItem() }} dari {{ $karyawan->total() }} data
                        </span>
                    </div>
                    <div>
                        {{ $karyawan->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal-overlay compact" id="deleteModal">
    <div class="modal-container compact">
        <div class="modal-header-modern compact">
            <div class="modal-icon-danger compact">
                <i class="fas fa-exclamation-triangle fa-sm"></i>
            </div>
        </div>
        <div class="modal-body-modern compact">
            <h4 class="modal-title-modern compact">Konfirmasi Penghapusan</h4>
            <p class="modal-text-modern compact">
                Hapus Pegawai <strong id="employeeName"></strong>?
            </p>
            <p class="modal-warning compact">
                <i class="fas fa-info-circle me-1 fa-xs"></i>
                Data yang dihapus tidak dapat dikembalikan.
            </p>
        </div>
        <div class="modal-footer-modern compact">
            <button class="btn-modal btn-modal-cancel compact" onclick="closeDeleteModal()">
                <i class="fas fa-times me-1 fa-xs"></i>Batal
            </button>
            <form id="deleteForm" method="POST" style="display: inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-modal btn-modal-delete compact">
                    <i class="fas fa-trash-alt me-1 fa-xs"></i>Hapus
                </button>
            </form>
        </div>
    </div>
</div>

<style>

    /* Salary Display Enhancement */
.salary-display.compact {
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
}

.salary-amount {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.salary-icon {
    font-size: 0.75rem;
    color: var(--success-color);
}

.salary-value {
    font-size: 0.8rem;
    font-weight: 600;
    color: var(--dark-color);
}

.salary-deduction-info {
    display: flex;
    align-items: center;
    gap: 0.375rem;
    padding: 0.25rem 0.5rem;
    background: linear-gradient(135deg, #fef2f2, #fee2e2);
    border-radius: 4px;
    border-left: 3px solid var(--danger-color);
}

.deduction-icon {
    font-size: 0.7rem;
    color: var(--danger-color);
}

.deduction-amount {
    font-size: 0.7rem;
    color: #b91c1c;
    font-weight: 500;
}
/* Compact Variables */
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

/* Page Header Section */
.page-header-section {
    position: relative;
    padding: 0.5rem 0;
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

/* Notification Modern Compact */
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
}

.notification-success.compact {
    background: linear-gradient(135deg, #f0fdf4, #dcfce7);
    border-left: 3px solid var(--success-color);
}

.notification-error.compact {
    background: linear-gradient(135deg, #fef2f2, #fee2e2);
    border-left: 3px solid var(--danger-color);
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

.notification-error.compact .notification-icon.compact {
    background: var(--danger-color);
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

/* Table Card Compact */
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

.search-form {
    margin: 0;
}

.search-box.compact {
    position: relative;
}

.search-icon.compact {
    position: absolute;
    left: 0.75rem;
    top: 50%;
    transform: translateY(-50%);
    color: #94a3b8;
    font-size: 0.75rem;
}

.search-input.compact {
    padding: 0.375rem 0.75rem 0.375rem 2rem;
    border: 1px solid var(--border-color);
    border-radius: 6px;
    width: 200px;
    transition: var(--transition);
    font-size: 0.75rem;
}

.search-input.compact:focus {
    outline: none;
    border-color: var(--primary-color);
    box-shadow: 0 0 0 2px rgba(79, 70, 229, 0.1);
}

/* Table Action Button */
.btn-table-action.compact {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 32px;
    height: 32px;
    border-radius: 6px;
    background: white;
    border: 1px solid var(--border-color);
    color: #64748b;
    cursor: pointer;
    transition: var(--transition);
}

.btn-table-action.compact:hover {
    background: var(--primary-color);
    color: white;
    border-color: var(--primary-color);
    transform: rotate(90deg);
}

/* Modern Table Compact */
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
}

.th-content.compact {
    display: flex;
    align-items: center;
    font-size: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 0.3px;
}

/* Table Sortable */
.table-sortable {
    display: flex;
    align-items: center;
    gap: 0.375rem;
    cursor: pointer;
    transition: var(--transition);
    padding: 0.25rem;
    border-radius: 4px;
}

.table-sortable:hover {
    background: rgba(79, 70, 229, 0.05);
}

/* Table Row */
.table-row.compact {
    transition: var(--transition);
    border-bottom: 1px solid var(--border-color);
}

/* Alternating Row Colors */
.table-row.compact:nth-child(even) {
    background: #fafafa;
}

.table-row.compact:nth-child(odd) {
    background: white;
}

/* Hover Animation */
.hover-animate {
    transition: var(--transition);
}

.hover-animate:hover {
    background: linear-gradient(135deg, #f8fafc, #f1f5f9) !important;
    transform: translateY(-1px);
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
}

.td-content {
    padding: 0.75rem 1rem;
}

/* Serial Number Styling */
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

/* Employee Profile Enhancement */
.employee-profile.compact {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.avatar-circle {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--primary-color), var(--purple-color));
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: 600;
    font-size: 0.875rem;
    position: relative;
}

.avatar-initials {
    font-size: 0.875rem;
}

.employee-main-info {
    display: flex;
    flex-direction: column;
    gap: 0.125rem;
}

.employee-name.compact {
    font-weight: 600;
    color: var(--dark-color);
    margin: 0;
    font-size: 0.8rem;
    line-height: 1.2;
}

/* Identifier Badge */
.identifier-badge.compact {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.375rem 0.75rem;
    background: var(--light-bg);
    border-radius: 6px;
    border: 1px solid var(--border-color);
}

.identifier-icon {
    font-size: 0.75rem;
    color: var(--info-color);
}

.identifier-value {
    font-size: 0.75rem;
    font-weight: 500;
    color: var(--dark-color);
}

/* Rank Display */
.rank-display.compact {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.rank-icon {
    width: 24px;
    height: 24px;
    border-radius: 4px;
    background: linear-gradient(135deg, #fffbeb, #fef3c7);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #d97706;
    font-size: 0.75rem;
}

.rank-value {
    font-size: 0.75rem;
    font-weight: 500;
    color: var(--dark-color);
}

/* Empty Data */
.empty-data.compact {
    display: inline-flex;
    align-items: center;
    gap: 0.375rem;
    padding: 0.25rem 0.5rem;
    background: var(--light-bg);
    border-radius: 4px;
    color: #94a3b8;
    font-size: 0.7rem;
    font-style: italic;
}

/* Salary Display Enhancement */
.salary-display.compact {
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
}

.salary-amount {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.salary-icon {
    font-size: 0.75rem;
    color: var(--success-color);
}

.salary-value {
    font-size: 0.8rem;
    font-weight: 600;
    color: var(--dark-color);
}

/* Position Badge */
.position-badge.compact {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.375rem 0.75rem;
    background: var(--light-bg);
    border-radius: 6px;
    border: 1px solid var(--border-color);
}

.position-icon {
    width: 24px;
    height: 24px;
    border-radius: 4px;
    background: linear-gradient(135deg, #e0f2fe, #bae6fd);
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--info-color);
    font-size: 0.75rem;
}

.position-title {
    font-size: 0.75rem;
    font-weight: 500;
    color: var(--dark-color);
}

/* Department Badge */
.department-badge.compact {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.375rem 0.75rem;
    background: var(--light-bg);
    border-radius: 6px;
    border: 1px solid var(--border-color);
}

.department-icon {
    width: 24px;
    height: 24px;
    border-radius: 4px;
    background: linear-gradient(135deg, #ede9fe, #ddd6fe);
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--purple-color);
    font-size: 0.75rem;
}

.department-name {
    font-size: 0.75rem;
    font-weight: 500;
    color: var(--dark-color);
}

/* Employee Contact */
.employee-contact.compact {
    display: flex;
    align-items: center;
    gap: 0.375rem;
}

.contact-icon {
    font-size: 0.6rem;
    color: #94a3b8;
}

.contact-text {
    font-size: 0.7rem;
    color: var(--dark-color);
}

/* Action Buttons Enhancement */
.btn-group-action {
    display: flex;
    align-items: center;
    gap: 0.375rem;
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
    text-decoration: none;
}

.btn-action-edit.compact {
    background: linear-gradient(135deg, #e0f2fe, #bae6fd);
    color: var(--info-color);
    border: 1px solid #7dd3fc;
}

.btn-action-edit.compact:hover {
    background: var(--info-color);
    color: white;
    transform: translateY(-1px);
    box-shadow: 0 2px 6px rgba(59, 130, 246, 0.3);
}

.btn-action-delete.compact {
    background: linear-gradient(135deg, #fee2e2, #fecaca);
    color: var(--danger-color);
    border: 1px solid #fca5a5;
}

.btn-action-delete.compact:hover {
    background: var(--danger-color);
    color: white;
    transform: translateY(-1px);
    box-shadow: 0 2px 6px rgba(239, 68, 68, 0.3);
}

/* Empty Table State */
.empty-table-state.compact {
    padding: 2rem 1rem;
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

.btn-empty-action.compact {
    display: inline-flex;
    align-items: center;
    gap: 0.375rem;
    padding: 0.5rem 1rem;
    background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
    color: white;
    border-radius: var(--radius);
    text-decoration: none;
    font-weight: 500;
    transition: var(--transition);
    font-size: 0.7rem;
    border: none;
    cursor: pointer;
}

.btn-empty-action.compact:hover {
    transform: translateY(-1px);
    box-shadow: 0 2px 8px rgba(79, 70, 229, 0.3);
    color: white;
}

/* Table Footer */
.table-card-footer.compact {
    padding: 0.75rem 1rem;
    border-top: 1px solid var(--border-color);
    background: var(--light-bg);
}

.table-footer-content {
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.info-text {
    font-size: 0.7rem;
    color: #64748b;
}

/* Pagination Styling */
.pagination {
    margin-bottom: 0;
}

.page-link {
    border: none;
    color: #64748b;
    border-radius: 6px;
    margin: 0 2px;
    padding: 0.25rem 0.5rem;
    font-size: 0.75rem;
}

.page-link:hover {
    background: var(--primary-color);
    color: white;
}

.page-item.active .page-link {
    background: var(--primary-color);
    color: white;
}

/* Modal Styles Compact */
.modal-overlay.compact {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.6);
    backdrop-filter: blur(4px);
    z-index: 9999;
    align-items: center;
    justify-content: center;
    animation: fadeIn 0.2s ease;
}

.modal-overlay.compact.active {
    display: flex;
}

.modal-container.compact {
    background: white;
    border-radius: var(--radius);
    max-width: 400px;
    width: 90%;
    overflow: hidden;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
    animation: modalSlideIn 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
}

.modal-header-modern.compact {
    padding: 1.25rem;
    background: linear-gradient(135deg, #fef2f2, #fee2e2);
    display: flex;
    justify-content: center;
}

.modal-icon-danger.compact {
    width: 48px;
    height: 48px;
    border-radius: 50%;
    background: var(--danger-color);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.25rem;
    color: white;
    animation: modalIconPulse 1.5s ease infinite;
}

.modal-body-modern.compact {
    padding: 1.25rem;
    text-align: center;
}

.modal-title-modern.compact {
    font-size: 1rem;
    font-weight: 600;
    color: var(--dark-color);
    margin-bottom: 0.75rem;
}

.modal-text-modern.compact {
    color: #64748b;
    margin-bottom: 0.75rem;
    font-size: 0.8rem;
    line-height: 1.3;
}

.modal-text-modern.compact strong {
    color: var(--danger-color);
    font-weight: 600;
}

.modal-warning.compact {
    display: inline-flex;
    align-items: center;
    padding: 0.5rem 0.75rem;
    background: linear-gradient(135deg, #fffbeb, #fef3c7);
    border: 1px solid #fcd34d;
    border-radius: 6px;
    color: #92400e;
    font-size: 0.7rem;
    font-weight: 500;
}

.modal-footer-modern.compact {
    padding: 1rem;
    background: var(--light-bg);
    display: flex;
    gap: 0.75rem;
    justify-content: center;
}

.btn-modal.compact {
    flex: 1;
    padding: 0.5rem 1rem;
    border: none;
    border-radius: 6px;
    font-weight: 500;
    cursor: pointer;
    transition: var(--transition);
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.375rem;
    font-size: 0.75rem;
}

.btn-modal-cancel.compact {
    background: white;
    color: #64748b;
    border: 1px solid var(--border-color);
}

.btn-modal-cancel.compact:hover {
    background: var(--light-bg);
    border-color: #cbd5e1;
}

.btn-modal-delete.compact {
    background: linear-gradient(135deg, var(--danger-color), #dc2626);
    color: white;
    box-shadow: 0 2px 6px rgba(239, 68, 68, 0.3);
}

.btn-modal-delete.compact:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 10px rgba(239, 68, 68, 0.4);
}

/* Animations */
@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

@keyframes modalSlideIn {
    from {
        opacity: 0;
        transform: translateY(-30px) scale(0.95);
    }
    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

@keyframes modalIconPulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.05); }
}

@keyframes fadeInDown {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes bounceIn {
    0% {
        opacity: 0;
        transform: scale(0.5);
    }
    60% {
        opacity: 1;
        transform: scale(1.05);
    }
    80% {
        transform: scale(0.95);
    }
    100% {
        transform: scale(1);
    }
}

.animate__animated {
    animation-duration: 0.3s;
    animation-fill-mode: both;
}

.animate__fadeInDown {
    animation-name: fadeInDown;
}

.animate__fadeInUp {
    animation-name: fadeInUp;
}

.animate__bounceIn {
    animation-name: bounceIn;
    animation-duration: 0.4s;
}

/* Responsive */
@media (max-width: 768px) {
    .header-title.compact {
        font-size: 1rem;
    }
    
    .search-input.compact {
        width: 150px;
    }
    
    .table-modern.compact {
        font-size: 0.7rem;
    }
    
    .modal-container.compact {
        width: 95%;
        max-width: 320px;
    }
    
    .employee-profile.compact {
        flex-direction: column;
        align-items: flex-start;
        gap: 0.5rem;
    }
    
    .avatar-circle {
        width: 32px;
        height: 32px;
    }
    
    .btn-group-action {
        flex-direction: column;
        gap: 0.25rem;
    }
    
    .btn-action {
        width: 26px;
        height: 26px;
    }
    
    .table-footer-content {
        flex-direction: column;
        gap: 0.5rem;
        text-align: center;
    }
}

@media (max-width: 576px) {
    .search-input.compact {
        width: 120px;
    }
    
    .table-card-body.compact {
        padding: 0.75rem;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-hide notifications
    const notifications = document.querySelectorAll('.notification-modern.compact');
    notifications.forEach(notification => {
        setTimeout(() => {
            notification.style.opacity = '0';
            notification.style.transform = 'translateY(-10px)';
            setTimeout(() => notification.remove(), 300);
        }, 3000);
    });

    // Submit search form on enter
    const searchInput = document.querySelector('.search-input.compact');
    if (searchInput) {
        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                this.closest('form').submit();
            }
        });
    }
});

// Delete confirmation modal
let deleteFormId = null;

function confirmDelete(id, name) {
    deleteFormId = id;
    document.getElementById('employeeName').textContent = name;
    
    // Update form action
    const deleteForm = document.getElementById('deleteForm');
    deleteForm.action = `/admin/karyawan/${id}`;
    
    // Show modal
    document.getElementById('deleteModal').classList.add('active');
}

function closeDeleteModal() {
    document.getElementById('deleteModal').classList.remove('active');
    deleteFormId = null;
}

// Close modal on overlay click
document.getElementById('deleteModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeDeleteModal();
    }
});

// Close modal on ESC key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeDeleteModal();
    }
});
</script>
@endsection