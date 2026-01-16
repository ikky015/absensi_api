@extends('layoutadmin.app')

@section('content')
@php
    $pageTitle = 'Riwayat Absensi';
@endphp

<style>

    /* Action Buttons */
.action-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 32px;
    height: 32px;
    border-radius: 6px;
    text-decoration: none;
    transition: var(--transition);
}

.detail-btn {
    background: linear-gradient(135deg, #dbeafe, #bfdbfe);
    color: #1e40af;
    border: 1px solid #93c5fd;
}

.detail-btn:hover {
    background: linear-gradient(135deg, #bfdbfe, #93c5fd);
    color: #1e3a8a;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(59, 130, 246, 0.3);
}
    /* NIP Badge */
    .employee-nip {
        margin-top: 0.25rem;
    }

    .nip-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
        padding: 0.25rem 0.5rem;
        background: var(--light-bg);
        border-radius: 4px;
        font-size: 0.65rem;
        color: #64748b;
        border: 1px solid var(--border-color);
        font-family: 'SF Mono', Monaco, Consolas, 'Liberation Mono', monospace;
    }

    /* Deduction Display */
    .deduction-display {
        display: flex;
        justify-content: center;
    }

    .deduction-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
        padding: 0.375rem 0.5rem;
        background: linear-gradient(135deg, #fef2f2, #fee2e2);
        border-radius: 6px;
        border: 1px solid #fca5a5;
        color: #b91c1c;
        font-size: 0.7rem;
        font-weight: 500;
        cursor: pointer;
        transition: var(--transition);
    }

    .deduction-badge:hover {
        background: linear-gradient(135deg, #fee2e2, #fecaca);
        transform: translateY(-1px);
        box-shadow: 0 2px 4px rgba(239, 68, 68, 0.1);
    }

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

    /* Header Section */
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

    /* Filter Card */
    .filter-card {
        background: white;
        border-radius: var(--radius);
        padding: 1.25rem;
        margin-bottom: 1.5rem;
        box-shadow: var(--shadow-sm);
        border: 1px solid var(--border-color);
    }

    .filter-title {
        font-size: 0.875rem;
        font-weight: 600;
        color: var(--dark-color);
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .filter-title i {
        color: var(--primary-color);
        font-size: 0.875rem;
    }

    /* Date Filter */
    .date-filter-form {
        margin-bottom: 1.25rem;
    }

    .form-label-small {
        font-size: 0.75rem;
        font-weight: 500;
        color: var(--dark-color);
        margin-bottom: 0.375rem;
        display: block;
    }

    .form-control-sm-custom {
        padding: 0.5rem 0.75rem;
        border: 1px solid var(--border-color);
        border-radius: 6px;
        font-size: 0.75rem;
        transition: var(--transition);
        width: 180px;
    }

    .form-control-sm-custom:focus {
        outline: none;
        border-color: var(--primary-color);
        box-shadow: 0 0 0 2px rgba(79, 70, 229, 0.1);
    }

    .btn-filter-primary {
        padding: 0.5rem 1rem;
        background: var(--primary-color);
        color: white;
        border: none;
        border-radius: 6px;
        font-size: 0.75rem;
        font-weight: 500;
        cursor: pointer;
        transition: var(--transition);
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
    }

    .btn-filter-primary:hover {
        background: var(--primary-dark);
        transform: translateY(-1px);
    }

    .btn-filter-outline {
        padding: 0.5rem 1rem;
        background: white;
        color: #64748b;
        border: 1px solid var(--border-color);
        border-radius: 6px;
        font-size: 0.75rem;
        font-weight: 500;
        cursor: pointer;
        transition: var(--transition);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
    }

    .btn-filter-outline:hover {
        background: var(--light-bg);
        border-color: #cbd5e1;
        color: var(--dark-color);
        text-decoration: none;
    }

    /* Day Filter Buttons */
    .day-filter-container {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
        margin-top: 1rem;
    }

    .day-filter-btn {
        padding: 0.375rem 0.75rem;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 500;
        cursor: pointer;
        transition: var(--transition);
        border: 1px solid var(--border-color);
        text-decoration: none;
    }

    .day-filter-btn-all {
        background: var(--light-bg);
        color: var(--dark-color);
        border-color: var(--border-color);
    }

    .day-filter-btn-all.active {
        background: var(--primary-color);
        color: white;
        border-color: var(--primary-color);
    }

    .day-filter-btn-day {
        background: var(--light-bg);
        color: #64748b;
        border-color: var(--border-color);
    }

    .day-filter-btn-day.active {
        background: var(--info-color);
        color: white;
        border-color: var(--info-color);
    }

    .day-filter-btn:hover {
        transform: translateY(-1px);
        box-shadow: var(--shadow-sm);
    }

    /* Table Card */
    .table-card {
        background: white;
        border-radius: var(--radius);
        box-shadow: var(--shadow-sm);
        overflow: hidden;
        border: 1px solid var(--border-color);
    }

    .table-header {
        padding: 1rem 1.25rem;
        background: linear-gradient(135deg, var(--light-bg), white);
        border-bottom: 1px solid var(--border-color);
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 1rem;
    }

    .table-title {
        font-size: 0.875rem;
        font-weight: 600;
        color: var(--dark-color);
        margin: 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .table-title i {
        color: var(--primary-color);
        font-size: 0.875rem;
    }

    .table-header-right {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .total-badge {
        background: var(--light-bg);
        padding: 0.375rem 0.75rem;
        border-radius: 20px;
        font-size: 0.75rem;
        color: var(--dark-color);
        border: 1px solid var(--border-color);
    }

    .export-form {
        margin: 0;
    }

    .btn-export-excel {
        padding: 0.5rem 1rem;
        background: linear-gradient(135deg, #10b981, #059669);
        color: white;
        border: none;
        border-radius: 6px;
        font-size: 0.75rem;
        font-weight: 500;
        cursor: pointer;
        transition: var(--transition);
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
    }

    .btn-export-excel:hover {
        background: linear-gradient(135deg, #059669, #047857);
        transform: translateY(-1px);
        box-shadow: 0 2px 6px rgba(16, 185, 129, 0.3);
    }

    .table-body {
        padding: 0;
    }

    .table-modern {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        font-size: 0.75rem;
    }

    .table-modern thead tr {
        background: linear-gradient(135deg, var(--light-bg), white);
    }

    .table-modern th {
        padding: 0.75rem 1rem;
        font-weight: 600;
        color: var(--dark-color);
        border-bottom: 1px solid var(--border-color);
        white-space: nowrap;
        font-size: 0.7rem;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }

    .table-modern th i {
        font-size: 0.65rem;
        margin-right: 0.25rem;
    }

    .table-modern td {
        padding: 0.75rem 1rem;
        border-bottom: 1px solid var(--border-color);
        vertical-align: middle;
    }

    .table-modern tbody tr {
        transition: var(--transition);
    }

    .table-modern tbody tr:nth-child(even) {
        background: #fafafa;
    }

    .table-modern tbody tr:nth-child(odd) {
        background: white;
    }

    .table-modern tbody tr:hover {
        background: linear-gradient(135deg, #f8fafc, #f1f5f9) !important;
        transform: translateY(-1px);
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    }

    /* Serial Number */
    .serial-number {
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

    /* Employee Name */
    .employee-name {
        font-weight: 600;
        color: var(--dark-color);
        margin: 0;
        font-size: 0.8rem;
        line-height: 1.2;
    }

    /* Time Display */
    .time-display {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .time-icon {
        font-size: 0.75rem;
        color: var(--info-color);
    }

    .time-text {
        font-size: 0.75rem;
        font-weight: 500;
        color: var(--dark-color);
    }

    .time-date {
        font-size: 0.65rem;
        color: #64748b;
        margin-left: 0.25rem;
    }

    /* Location Coordinates */
    .location-coordinates {
        font-family: 'SF Mono', Monaco, Consolas, 'Liberation Mono', monospace;
        font-size: 0.65rem;
        color: #64748b;
        background: var(--light-bg);
        padding: 0.375rem 0.5rem;
        border-radius: 4px;
        display: inline-block;
        border: 1px solid var(--border-color);
        cursor: pointer;
        transition: var(--transition);
    }

    .location-coordinates:hover {
        background: #e0f2fe;
        border-color: var(--info-color);
    }

    /* Status Badges */
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
        padding: 0.375rem 0.625rem;
        border-radius: 12px;
        font-size: 0.65rem;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }

    .status-ontime {
        background: linear-gradient(135deg, #dcfce7, #bbf7d0);
        color: #065f46;
        border: 1px solid #86efac;
    }

    .status-late {
        background: linear-gradient(135deg, #fef3c7, #fde68a);
        color: #92400e;
        border: 1px solid #fcd34d;
    }

    .status-present {
        background: linear-gradient(135deg, #dbeafe, #bfdbfe);
        color: #1e40af;
        border: 1px solid #93c5fd;
    }

    .status-unknown {
        background: linear-gradient(135deg, #f3f4f6, #e5e7eb);
        color: #374151;
        border: 1px solid #d1d5db;
    }

    .status-notout {
        background: linear-gradient(135deg, #fef2f2, #fee2e2);
        color: #991b1b;
        border: 1px solid #fca5a5;
    }

    /* Empty State */
    .empty-state {
        padding: 3rem 1rem;
        text-align: center;
    }

    .empty-state-icon {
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

    .empty-state-title {
        font-size: 0.875rem;
        font-weight: 600;
        color: var(--dark-color);
        margin-bottom: 0.5rem;
    }

    .empty-state-text {
        font-size: 0.75rem;
        color: #64748b;
        margin-bottom: 1rem;
    }

    .btn-empty-action {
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

    .btn-empty-action:hover {
        transform: translateY(-1px);
        box-shadow: 0 2px 8px rgba(79, 70, 229, 0.3);
        color: white;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .form-control-sm-custom {
            width: 150px;
        }
        
        .table-modern {
            font-size: 0.7rem;
        }
        
        .table-modern th,
        .table-modern td {
            padding: 0.5rem;
        }
        
        .table-modern th:nth-child(3),
        .table-modern td:nth-child(3),
        .table-modern th:nth-child(4),
        .table-modern td:nth-child(4) {
            min-width: 140px;
        }
        
        .table-modern th:nth-child(5),
        .table-modern td:nth-child(5),
        .table-modern th:nth-child(6),
        .table-modern td:nth-child(6) {
            min-width: 160px;
        }
        
        .table-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 1rem;
        }
        
        .table-header-right {
            width: 100%;
            justify-content: space-between;
        }
    }

    @media (max-width: 576px) {
        .form-control-sm-custom {
            width: 100%;
        }
        
        .filter-actions {
            flex-direction: column;
            gap: 0.5rem;
        }
        
        .table-header {
            flex-direction: column;
            gap: 0.75rem;
            align-items: flex-start;
        }
        
        .table-header-right {
            flex-direction: column;
            width: 100%;
            gap: 0.5rem;
        }
    }

    /* Animations */
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .animate__animated {
        animation-duration: 0.3s;
        animation-fill-mode: both;
    }

    .animate__fadeIn {
        animation-name: fadeIn;
    }
</style>

<div class="container-fluid px-3 py-3">
    <!-- Header -->
    <div class="page-header-section mb-4">
        <div class="header-content">
            <h1 class="header-title compact">Riwayat Absensi</h1>
            <div class="header-subtitle compact">Sistem Monitoring Kehadiran Pegawai</div>
        </div>
        <div class="header-divider compact"></div>
    </div>

    <!-- Filter Section -->
    <div class="filter-card animate__animated animate__fadeIn">
        <div class="filter-title">
            <i class="fas fa-filter"></i>
            Filter Absensi
        </div>

        <!-- Date Filter -->
        <form action="{{ route('admin.absensi') }}" method="GET" class="date-filter-form">
            <label class="form-label-small">Pilih Tanggal Spesifik:</label>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <input type="date" class="form-control-sm-custom" id="filter_date" name="date" 
                       value="{{ $filterDate ?? '' }}">
                <div class="d-flex gap-2 filter-actions">
                    <button type="submit" class="btn-filter-primary">
                        <i class="fas fa-calendar-day"></i>
                        Tampilkan Tanggal
                    </button>
                    @if($filterDate)
                        @php
                            $dayNames = [
                                0 => 'Minggu',
                                1 => 'Senin',
                                2 => 'Selasa',
                                3 => 'Rabu',
                                4 => 'Kamis',
                                5 => 'Jumat',
                                6 => 'Sabtu',
                            ];
                            $carbonDate = \Carbon\Carbon::parse($filterDate);
                            $dayName = $dayNames[$carbonDate->dayOfWeek];
                        @endphp
                        <a href="{{ route('admin.absensi', ['day_of_week' => $filterDayOfWeek]) }}" 
                           class="btn-filter-outline">
                            <i class="fas fa-times"></i>
                            Reset Tanggal
                        </a>
                        <div class="ms-2">
                            <small class="text-muted">Hari: <strong>{{ $dayName }}</strong></small>
                        </div>
                    @endif
                </div>
            </div>
        </form>

        <!-- Day of Week Filter -->
        <div class="mt-3">
            <label class="form-label-small">Filter Berdasarkan Hari:</label>
            <div class="day-filter-container">
                @php
                    $days = [
                        1 => 'Senin',
                        2 => 'Selasa',
                        3 => 'Rabu',
                        4 => 'Kamis',
                        5 => 'Jumat',
                    ];

                    $activeDayButton = null;
                    if ($filterDate) {
                        $carbonDateForButton = \Carbon\Carbon::parse($filterDate);
                        $activeDayButton = (string)$carbonDateForButton->dayOfWeek;
                    } elseif ($filterDayOfWeek !== null && $filterDayOfWeek !== '') {
                        $activeDayButton = (string)$filterDayOfWeek;
                    }
                @endphp

                <a href="{{ route('admin.absensi', ['date' => null, 'day_of_week' => null]) }}"
                   class="day-filter-btn day-filter-btn-all {{ ($activeDayButton === null && $filterDate === null) ? 'active' : '' }}">
                    Semua Hari
                </a>

                @foreach($days as $num => $name)
                    <a href="{{ route('admin.absensi', ['day_of_week' => $num, 'date' => null]) }}"
                       class="day-filter-btn day-filter-btn-day {{ (string)$num === $activeDayButton ? 'active' : '' }}">
                        {{ $name }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Table Section -->
    <div class="table-card animate__animated animate__fadeIn" style="animation-delay: 0.2s">
        <div class="table-header">
            <h5 class="table-title">
                <i class="fas fa-history"></i>
                Data Riwayat Absensi
            </h5>
            <div class="table-header-right">
                <div class="total-badge">
                    Total: {{ $attendances->count() }} data
                </div>
                <form action="{{ route('admin.absensi.export') }}" method="GET" class="export-form">
                    <input type="hidden" name="date" value="{{ $filterDate ?? '' }}">
                    <input type="hidden" name="day_of_week" value="{{ $filterDayOfWeek ?? '' }}">
                    <button type="submit" class="btn-export-excel">
                        <i class="fas fa-file-excel"></i>
                        Export Excel
                    </button>
                </form>
            </div>
        </div>
        <div class="table-body">
            <div class="table-responsive">
                <table class="table-modern">
                    <thead>
                        <tr>
                            <th width="60">
                                <div class="th-content">
                                    <i class="fas fa-hashtag fa-xs"></i> No
                                </div>
                            </th>
                            <th>
                                <div class="th-content">
                                    <i class="fas fa-user fa-xs"></i> Nama
                                </div>
                            </th>
                            <th>
                                <div class="th-content">
                                    <i class="fas fa-id-badge fa-xs"></i> NIP
                                </div>
                            </th>
                            <th>
                                <div class="th-content">
                                    <i class="fas fa-sign-in-alt fa-xs"></i> Waktu Masuk
                                </div>
                            </th>
                            <th>
                                <div class="th-content">
                                    <i class="fas fa-sign-out-alt fa-xs"></i> Waktu Keluar
                                </div>
                            </th>
                            <!-- Kolom Baru: Potongan Gaji -->
                            <th width="120" class="text-center">
                                <div class="th-content">
                                    <i class="fas fa-money-bill-wave fa-xs"></i> Potongan
                                </div>
                            </th>
                            <th>
                                <div class="th-content">
                                    <i class="fas fa-map-marker-alt fa-xs"></i> Lokasi Masuk
                                </div>
                            </th>
                            <th>
                                <div class="th-content">
                                    <i class="fas fa-map-marker-alt fa-xs"></i> Lokasi Keluar
                                </div>
                            </th>
                            <th width="100" class="text-center">
                                <div class="th-content">
                                    <i class="fas fa-info-circle fa-xs"></i> Status absen masuk
                                </div>
                            </th>
                            <th width="80" class="text-center">
                                <div class="th-content">
                                    <i class="fas fa-eye fa-xs"></i> Aksi
                                </div>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($attendances as $index => $absen)
                            <tr>
                                <td class="text-center">
                                    <div class="serial-number">
                                        <span class="serial-badge">{{ $index + 1 }}</span>
                                    </div>
                                </td>
                                <td>
                                    <div class="employee-name">
                                        {{ $absen->karyawan->nama ?? 'N/A' }}
                                    </div>
                                </td>
                                <td>
                                    <div class="employee-nip">
                                        <span class="nip-badge">
                                            {{ $absen->user->nip ?? '-' }}
                                        </span>
                                    </div>
                                </td>
                                <td>
                                    <div class="time-display">
                                        <i class="fas fa-clock time-icon"></i>
                                        <span class="time-text">
                                            {{ \Carbon\Carbon::parse($absen->check_in_time)->format('H:i') }}
                                        </span>
                                        <span class="time-date">
                                            {{ \Carbon\Carbon::parse($absen->check_in_time)->format('d M Y') }}
                                        </span>
                                    </div>
                                </td>
                                <td>
                                    @if($absen->check_out_time)
                                        <div class="time-display">
                                            <i class="fas fa-clock time-icon"></i>
                                            <span class="time-text">
                                                {{ \Carbon\Carbon::parse($absen->check_out_time)->format('H:i') }}
                                            </span>
                                            <span class="time-date">
                                                {{ \Carbon\Carbon::parse($absen->check_out_time)->format('d M Y') }}
                                            </span>
                                        </div>
                                    @else
                                        <div class="time-display">
                                            <i class="fas fa-clock time-icon text-muted"></i>
                                            <span class="time-text text-muted">
                                                Belum Keluar
                                            </span>
                                        </div>
                                    @endif
                                </td>
                                <!-- Kolom Baru: Potongan Gaji -->
                                <td class="text-center">
                                    @php
                                        $totalDeductions = $absen->user ? $absen->user->salaryDeductions->where('status', 'active')->sum('amount') : 0;
                                    @endphp
                                    @if($totalDeductions > 0)
                                        <div class="deduction-display">
                                            <span class="deduction-badge">
                                                <i class="fas fa-exclamation-circle me-1 fa-xs"></i>
                                                {{ number_format($totalDeductions, 0, ',', '.') }}
                                            </span>
                                        </div>
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="location-coordinates" title="Klik untuk menyalin">
                                        {{ number_format($absen->check_in_latitude, 6) }}, {{ number_format($absen->check_in_longitude, 6) }}
                                    </div>
                                </td>
                                <td>
                                    @if($absen->check_out_latitude && $absen->check_out_longitude)
                                        <div class="location-coordinates" title="Klik untuk menyalin">
                                            {{ number_format($absen->check_out_latitude, 6) }}, {{ number_format($absen->check_out_longitude, 6) }}
                                        </div>
                                    @else
                                        <div class="location-coordinates text-muted">
                                            -
                                        </div>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if($absen->status == 'Tepat Waktu')
                                        <span class="status-badge status-ontime">
                                            <i class="fas fa-check-circle fa-xs"></i>
                                            Tepat
                                        </span>
                                    @elseif($absen->status == 'Terlambat')
                                        <span class="status-badge status-late">
                                            <i class="fas fa-clock fa-xs"></i>
                                            Terlambat
                                        </span>
                                    @elseif($absen->status == 'Hadir')
                                        <span class="status-badge status-present">
                                            <i class="fas fa-user-check fa-xs"></i>
                                            Hadir
                                        </span>
                                    @elseif(!$absen->check_out_time)
                                        <span class="status-badge status-notout">                        
                                            Belum Keluar
                                        </span>
                                    @else
                                        <span class="status-badge status-unknown">
                                            <i class="fas fa-question-circle fa-xs"></i>
                                            {{ $absen->status ?? 'N/A' }}
                                        </span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('admin.absensi.detail', $absen->id) }}" 
                                    class="action-btn detail-btn" 
                                    title="Lihat Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9">
                                    <div class="empty-state">
                                        <div class="empty-state-icon">
                                            <i class="fas fa-history"></i>
                                        </div>
                                        <h5 class="empty-state-title">Belum Ada Data Absensi</h5>
                                        <p class="empty-state-text">
                                            Tidak ada data absensi untuk filter yang dipilih.
                                        </p>
                                        @if($filterDate || $filterDayOfWeek)
                                            <button onclick="window.location.href='{{ route('admin.absensi') }}'" class="btn-empty-action">
                                                <i class="fas fa-redo me-1"></i>Reset Filter
                                            </button>
                                        @endif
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
    // Auto-submit date filter on change
    const dateFilter = document.getElementById('filter_date');
    if (dateFilter) {
        dateFilter.addEventListener('change', function() {
            this.closest('form').submit();
        });
    }

    // Highlight active filter
    const activeDay = '{{ $activeDayButton ?? null }}';
    if (activeDay) {
        const activeButton = document.querySelector(`.day-filter-btn[href*="day_of_week=${activeDay}"]`);
        if (activeButton) {
            activeButton.classList.add('active');
        }
    }

    // Add hover effect to table rows
    const tableRows = document.querySelectorAll('.table-modern tbody tr');
    tableRows.forEach(row => {
        row.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-2px)';
            this.style.boxShadow = '0 4px 12px rgba(0, 0, 0, 0.08)';
        });
        
        row.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
            this.style.boxShadow = 'none';
        });
    });

    // Copy location coordinates on click
    const locationElements = document.querySelectorAll('.location-coordinates');
    locationElements.forEach(element => {
        if (!element.classList.contains('text-muted')) {
            element.style.cursor = 'pointer';
            element.title = 'Klik untuk menyalin koordinat';
            
            element.addEventListener('click', function() {
                const text = this.textContent.trim();
                if (text !== '-') {
                    navigator.clipboard.writeText(text).then(() => {
                        const originalText = this.textContent;
                        const originalClass = this.className;
                        this.textContent = '✓ Disalin!';
                        this.className = 'location-coordinates text-success';
                        this.style.background = 'linear-gradient(135deg, #dcfce7, #bbf7d0)';
                        this.style.borderColor = '#86efac';
                        
                        setTimeout(() => {
                            this.textContent = originalText;
                            this.className = originalClass;
                            this.style.background = '';
                            this.style.borderColor = '';
                        }, 1500);
                    });
                }
            });
        }
    });

    // Add filter day highlighting
    const filterDay = '{{ $filterDayOfWeek ?? null }}';
    if (filterDay) {
        const dayElements = document.querySelectorAll('.day-filter-btn-day');
        dayElements.forEach(btn => {
            const href = btn.getAttribute('href');
            if (href && href.includes(`day_of_week=${filterDay}`)) {
                btn.classList.add('active');
            }
        });
    }
});
</script>
@endsection