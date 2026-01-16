@extends('layoutadmin.app')

@section('content')
@php
    $pageTitle = 'Detail Absensi';
@endphp

<style>
    :root {
        --primary-color: #4f46e5;
        --primary-dark: #4338ca;
        --success-color: #10b981;
        --danger-color: #ef4444;
        --warning-color: #f59e0b;
        --info-color: #3b82f6;
        --dark-color: #1e293b;
        --light-bg: #f8fafc;
        --border-color: #e2e8f0;
        --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.05);
        --shadow-md: 0 2px 8px rgba(0, 0, 0, 0.06);
        --shadow-lg: 0 4px 12px rgba(0, 0, 0, 0.08);
        --radius: 12px;
        --transition: all 0.3s ease;
    }

    /* Header */
    .detail-header {
        position: relative;
        padding: 1rem 0;
        margin-bottom: 2rem;
        background: linear-gradient(135deg, #f8fafc, white);
        border-radius: var(--radius);
    }

    .detail-header-content {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-bottom: 1rem;
    }

    .back-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.75rem 1.25rem;
        background: white;
        color: var(--dark-color);
        border: 1px solid var(--border-color);
        border-radius: var(--radius);
        text-decoration: none;
        font-weight: 500;
        transition: var(--transition);
        font-size: 0.875rem;
    }

    .back-btn:hover {
        background: var(--light-bg);
        border-color: #cbd5e1;
        transform: translateX(-3px);
    }

    .detail-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--dark-color);
        margin: 0;
        flex: 1;
    }

    .detail-subtitle {
        color: #64748b;
        font-size: 0.875rem;
        margin-top: 0.25rem;
    }

    .detail-header-divider {
        height: 3px;
        background: linear-gradient(90deg, var(--primary-color), var(--info-color), transparent);
        border-radius: 2px;
        margin-top: 1rem;
    }

    /* Main Content */
    .detail-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    /* Card Styling */
    .detail-card {
        background: white;
        border-radius: var(--radius);
        box-shadow: var(--shadow-md);
        border: 1px solid var(--border-color);
        overflow: hidden;
    }

    .card-header {
        padding: 1.25rem 1.5rem;
        background: linear-gradient(135deg, var(--light-bg), white);
        border-bottom: 1px solid var(--border-color);
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .card-icon {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
    }

    .card-icon.employee {
        background: linear-gradient(135deg, #ede9fe, #ddd6fe);
        color: var(--primary-color);
    }

    .card-icon.attendance {
        background: linear-gradient(135deg, #f0f9ff, #e0f2fe);
        color: var(--info-color);
    }

    .card-icon.payment {
        background: linear-gradient(135deg, #fef3c7, #fde68a);
        color: var(--warning-color);
    }

    .card-icon.photo {
        background: linear-gradient(135deg, #dcfce7, #bbf7d0);
        color: var(--success-color);
    }

    .card-title {
        font-size: 1rem;
        font-weight: 600;
        color: var(--dark-color);
        margin: 0;
        flex: 1;
    }

    .card-body {
        padding: 1.5rem;
    }

    /* Info Grid */
    .info-grid {
        display: grid;
        gap: 1rem;
    }

    .info-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-bottom: 0.75rem;
        border-bottom: 1px solid var(--border-color);
    }

    .info-row:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .info-label {
        font-size: 0.875rem;
        color: #64748b;
        font-weight: 500;
    }

    .info-value {
        font-size: 0.875rem;
        font-weight: 600;
        color: var(--dark-color);
        text-align: right;
        max-width: 60%;
        word-break: break-word;
    }

    .info-value.nip {
        font-family: 'SF Mono', Monaco, Consolas, monospace;
        background: var(--light-bg);
        padding: 0.25rem 0.5rem;
        border-radius: 4px;
        border: 1px solid var(--border-color);
    }

    /* Status Badge */
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
        padding: 0.5rem 0.875rem;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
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

    /* Time Display */
    .time-display-large {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        margin-bottom: 0.5rem;
    }

    .time-icon-large {
        font-size: 1.25rem;
        color: var(--info-color);
    }

    .time-text-large {
        font-size: 1.125rem;
        font-weight: 600;
        color: var(--dark-color);
    }

    .time-subtext {
        font-size: 0.75rem;
        color: #64748b;
        margin-left: 1.75rem;
    }

    /* Location Display */
    .location-display {
        background: var(--light-bg);
        padding: 0.75rem;
        border-radius: 8px;
        border: 1px solid var(--border-color);
        margin-top: 0.5rem;
        cursor: pointer;
        transition: var(--transition);
    }

    .location-display:hover {
        background: #f0f9ff;
        border-color: var(--info-color);
    }

    .location-coordinates {
        font-family: 'SF Mono', Monaco, Consolas, monospace;
        font-size: 0.75rem;
        color: var(--dark-color);
        margin: 0;
    }

    .location-label {
        font-size: 0.7rem;
        color: #64748b;
        margin-bottom: 0.25rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    /* Profile Photo */
    .profile-photo-container {
        width: 120px;
        height: 120px;
        margin: 0 auto;
        border-radius: 50%;
        overflow: hidden;
        border: 3px solid var(--primary-color);
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.2);
    }

    .profile-photo {
        width: 100%;
        height: 100%;
        object-fit: cover;
        cursor: pointer;
        transition: transform 0.3s ease;
    }

    .profile-photo:hover {
        transform: scale(1.05);
    }

    .profile-photo-placeholder {
        width: 120px;
        height: 120px;
        margin: 0 auto;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: var(--light-bg);
        border: 3px dashed var(--border-color);
    }

    /* Improved Photo Evidence */
    .photo-section {
        display: grid;
        grid-template-columns: 1fr;
        gap: 1.5rem;
    }

    .photo-group {
        background: white;
        border-radius: var(--radius);
        border: 1px solid var(--border-color);
        overflow: hidden;
        box-shadow: var(--shadow-sm);
    }

    .photo-group-header {
        padding: 1rem 1.5rem;
        background: linear-gradient(135deg, var(--light-bg), white);
        border-bottom: 1px solid var(--border-color);
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .photo-group-header i {
        color: var(--info-color);
        font-size: 1rem;
    }

    .photo-group-title {
        font-size: 0.9rem;
        font-weight: 600;
        color: var(--dark-color);
        margin: 0;
    }

    .photo-group-body {
        padding: 1.5rem;
    }

    .photo-gallery {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 1rem;
    }

    .photo-item {
        border-radius: 8px;
        overflow: hidden;
        border: 1px solid var(--border-color);
        background: var(--light-bg);
        transition: var(--transition);
    }

    .photo-item:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
    }

    .photo-item-label {
        padding: 0.75rem;
        background: white;
        border-bottom: 1px solid var(--border-color);
        font-size: 0.75rem;
        font-weight: 600;
        color: var(--dark-color);
        text-align: center;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .photo-item-img {
        width: 100%;
        height: 150px;
        object-fit: cover;
        display: block;
        cursor: pointer;
    }

    .photo-no-photo {
        padding: 2rem 1rem;
        text-align: center;
        color: #94a3b8;
        font-size: 0.875rem;
    }

    .photo-no-photo i {
        font-size: 2rem;
        margin-bottom: 0.5rem;
        opacity: 0.5;
    }

    /* Deduction Info */
    .deduction-info {
        background: linear-gradient(135deg, #fef2f2, #fee2e2);
        border-radius: 8px;
        padding: 1rem;
        margin-top: 1rem;
        border: 1px solid #fca5a5;
    }

    .deduction-title {
        font-size: 0.875rem;
        font-weight: 600;
        color: #b91c1c;
        margin-bottom: 0.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .deduction-details {
        font-size: 0.75rem;
        color: #dc2626;
        line-height: 1.6;
    }

    /* Amount Display */
    .amount-display {
        font-size: 1.25rem;
        font-weight: 700;
        color: #b91c1c;
        text-align: center;
        margin: 1rem 0;
    }

    /* Copy Location Button */
    .btn-copy-location {
        background: linear-gradient(135deg, #dbeafe, #bfdbfe);
        color: #1e40af;
        border: none;
        padding: 0.375rem 0.75rem;
        border-radius: 4px;
        font-size: 0.7rem;
        font-weight: 500;
        cursor: pointer;
        transition: var(--transition);
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
        margin-top: 0.5rem;
    }

    .btn-copy-location:hover {
        background: linear-gradient(135deg, #bfdbfe, #93c5fd);
        transform: translateY(-1px);
    }

    .btn-copy-location i {
        font-size: 0.65rem;
    }

    /* Coordinates Display */
    .coordinates-display {
        font-family: 'SF Mono', Monaco, Consolas, monospace;
        font-size: 0.7rem;
        color: var(--dark-color);
        background: var(--light-bg);
        padding: 0.5rem;
        border-radius: 4px;
        border: 1px solid var(--border-color);
        text-align: center;
        line-height: 1.4;
        margin-top: 0.25rem;
    }

    /* Action Buttons */
    .action-buttons {
        display: flex;
        gap: 1rem;
        margin-top: 2rem;
        padding-top: 1.5rem;
        border-top: 1px solid var(--border-color);
    }

    .btn-secondary {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.75rem 1.5rem;
        background: white;
        color: var(--dark-color);
        border: 1px solid var(--border-color);
        border-radius: var(--radius);
        text-decoration: none;
        font-weight: 500;
        transition: var(--transition);
        font-size: 0.875rem;
    }

    .btn-secondary:hover {
        background: var(--light-bg);
        border-color: #cbd5e1;
        transform: translateY(-2px);
        box-shadow: var(--shadow-sm);
    }

    .btn-print {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.75rem 1.5rem;
        background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
        color: white;
        border: none;
        border-radius: var(--radius);
        text-decoration: none;
        font-weight: 500;
        transition: var(--transition);
        font-size: 0.875rem;
        cursor: pointer;
    }

    .btn-print:hover {
        background: linear-gradient(135deg, var(--primary-dark), var(--primary-color));
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
    }

    /* Modal for Photo */
    .photo-modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.9);
        z-index: 9999;
        align-items: center;
        justify-content: center;
        padding: 1rem;
    }

    .modal-content {
        max-width: 90%;
        max-height: 90%;
        position: relative;
    }

    .modal-photo {
        width: auto;
        height: auto;
        max-width: 100%;
        max-height: 80vh;
        border-radius: 8px;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
        cursor: zoom-in;
        transition: transform 0.3s ease;
    }

    .modal-close {
        position: absolute;
        top: -40px;
        right: 0;
        background: white;
        color: var(--dark-color);
        border: none;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        font-size: 1.25rem;
        transition: var(--transition);
    }

    .modal-close:hover {
        background: #ef4444;
        color: white;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .detail-grid {
            grid-template-columns: 1fr;
        }
        
        .photo-gallery {
            grid-template-columns: 1fr;
        }
        
        .action-buttons {
            flex-direction: column;
        }
        
        .btn-secondary,
        .btn-print {
            width: 100%;
            justify-content: center;
        }
        
        .profile-photo-container {
            width: 100px;
            height: 100px;
        }
    }

    /* Animations */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .animate-fade-in-up {
        animation: fadeInUp 0.5s ease-out;
    }
</style>

<div class="container-fluid px-3 py-3">
    <!-- Header -->
    <div class="detail-header animate-fade-in-up">
        <div class="detail-header-content">
            <a href="{{ route('admin.absensi') }}" class="back-btn">
                <i class="fas fa-arrow-left"></i>
                Kembali
            </a>
            <div style="flex: 1;">
                <h1 class="detail-title">Detail Absensi</h1>
                <div class="detail-subtitle">
                    ID: {{ $attendance->id }} | 
                    Tanggal: {{ $checkInTime ? $checkInTime->format('d F Y') : 'N/A' }}
                </div>
            </div>
        </div>
        <div class="detail-header-divider"></div>
    </div>

    <!-- Main Content Grid -->
    <div class="detail-grid">
        <!-- Employee Information Card -->
        <div class="detail-card animate-fade-in-up" style="animation-delay: 0.1s">
            <div class="card-header">
                <div class="card-icon employee">
                    <i class="fas fa-user"></i>
                </div>
                <h3 class="card-title">Informasi Pegawai</h3>
            </div>
            <div class="card-body">
                <!-- Profile Photo Section -->
                <div class="text-center mb-4">
                    @if($profilePhotoUrl)
                        <div class="profile-photo-container mb-3">
                            <img src="{{ $profilePhotoUrl }}" 
                                 alt="Profile Photo" 
                                 class="profile-photo"
                                 onclick="showPhotoModal('{{ $profilePhotoUrl }}')">
                        </div>
                    @else
                        <div class="profile-photo-placeholder mb-3">
                            <i class="fas fa-user-circle fa-4x text-muted"></i>
                        </div>
                    @endif
                </div>
                
                <div class="info-grid">
                    <div class="info-row">
                        <span class="info-label">Nama</span>
                        <span class="info-value">{{ $attendance->karyawan->nama ?? 'N/A' }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">NIP</span>
                        <span class="info-value nip">{{ $attendance->user->nip ?? '-' }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Pangkat</span>
                        <span class="info-value">{{ $attendance->user->pangkat ?? 'N/A' }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Jabatan</span>
                        <span class="info-value">{{ $attendance->user->position ?? 'N/A' }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Divisi</span>
                        <span class="info-value">{{ $attendance->user->department ?? 'N/A' }}</span>
                    </div>
                    @if($attendance->karyawan)
                        <div class="info-row">
                            <span class="info-label">Nomor HP</span>
                            <span class="info-value">{{ $attendance->karyawan->no_hp ?? 'N/A' }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Email</span>
                            <span class="info-value">{{ $attendance->karyawan->email ?? 'N/A' }}</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Attendance Information Card -->
        <div class="detail-card animate-fade-in-up" style="animation-delay: 0.2s">
            <div class="card-header">
                <div class="card-icon attendance">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <h3 class="card-title">Informasi Absensi</h3>
            </div>
            <div class="card-body">
                <!-- Status -->
                <div class="info-row">
                    <span class="info-label">Status absen masuk</span>
                    @if($attendance->status == 'Tepat Waktu')
                        <span class="status-badge status-ontime">
                            <i class="fas fa-check-circle"></i>
                            Tepat Waktu
                        </span>
                    @elseif($attendance->status == 'Terlambat')
                        <span class="status-badge status-late">
                            <i class="fas fa-clock"></i>
                            Terlambat
                        </span>
                    @else
                        <span class="status-badge status-present">
                            <i class="fas fa-user-check"></i>
                            {{ $attendance->status }}
                        </span>
                    @endif
                </div>

                <!-- Check In Time -->
                <div class="time-display-large">
                    <i class="fas fa-sign-in-alt time-icon-large"></i>
                    <div>
                        <div class="time-text-large">
                            {{ $checkInTime ? $checkInTime->format('H:i') : 'N/A' }}
                        </div>
                        <div class="time-subtext">
                            Check-in • {{ $checkInTime ? $checkInTime->format('d F Y') : 'N/A' }}
                        </div>
                    </div>
                </div>

                <!-- Check Out Time -->
                @if($checkOutTime)
                <div class="time-display-large">
                    <i class="fas fa-sign-out-alt time-icon-large"></i>
                    <div>
                        <div class="time-text-large">
                            {{ $checkOutTime->format('H:i') }}
                        </div>
                        <div class="time-subtext">
                            Check-out • {{ $checkOutTime->format('d F Y') }}
                        </div>
                    </div>
                </div>
                @endif

                <!-- Check In Location -->
                <div class="location-display mt-3" onclick="copyToClipboard('{{ $attendance->check_in_latitude }}, {{ $attendance->check_in_longitude }}')">
                    <div class="location-label">Lokasi Masuk</div>
                    <div class="location-coordinates">
                        {{ number_format($attendance->check_in_latitude, 6) }}, {{ number_format($attendance->check_in_longitude, 6) }}
                    </div>
                </div>

                <!-- Check Out Location -->
                @if($attendance->check_out_latitude)
                <div class="location-display mt-2" onclick="copyToClipboard('{{ $attendance->check_out_latitude }}, {{ $attendance->check_out_longitude }}')">
                    <div class="location-label">Lokasi Keluar</div>
                    <div class="location-coordinates">
                        {{ number_format($attendance->check_out_latitude, 6) }}, {{ number_format($attendance->check_out_longitude, 6) }}
                    </div>
                </div>
                @endif
            </div>
        </div>

        <!-- Salary Deduction Card -->
        <div class="detail-card animate-fade-in-up" style="animation-delay: 0.3s">
            <div class="card-header">
                <div class="card-icon payment">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
                <h3 class="card-title">Informasi Potongan</h3>
            </div>
            <div class="card-body">
                @if($totalDeductions > 0)
                    <div class="amount-display">
                        Rp {{ number_format($totalDeductions, 0, ',', '.') }}
                    </div>

                    @if($isLate)
                        <div class="deduction-info">
                            <div class="deduction-title">
                                <i class="fas fa-clock"></i>
                                Keterlambatan
                            </div>
                            <div class="deduction-details">
                                • Terlambat {{ $minutesLate }} menit<br>
                                • Potongan {{ $deductionPercentage }}% dari gaji<br>
                                • Batas waktu: {{ $config->late_threshold_time ?? 'N/A' }}
                            </div>
                        </div>
                    @endif

                    @if($isEarlyCheckout)
                        <div class="deduction-info mt-2">
                            <div class="deduction-title">
                                <i class="fas fa-running"></i>
                                Pulang Lebih Cepat
                            </div>
                            <div class="deduction-details">
                                • Potongan {{ $earlyCheckoutPercentage }}% dari gaji<br>
                                • Batas waktu pulang: {{ $config->check_out_start_time ?? 'N/A' }}
                            </div>
                        </div>
                    @endif
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                        <p class="text-muted mb-0">Tidak ada potongan gaji</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Photo Evidence Card -->
        <div class="detail-card animate-fade-in-up" style="animation-delay: 0.4s">
            <div class="card-header">
                <div class="card-icon photo">
                    <i class="fas fa-camera"></i>
                </div>
                <h3 class="card-title">Bukti Foto</h3>
            </div>
            <div class="card-body">
                <div class="photo-section">
                    <!-- Check-in Photo Section -->
                    <div class="photo-group">
                        <div class="photo-group-header">
                            <i class="fas fa-sign-in-alt"></i>
                            <h4 class="photo-group-title">Check-in ({{ $checkInTime ? $checkInTime->format('H:i') : 'N/A' }})</h4>
                        </div>
                        <div class="photo-group-body">
                            <div class="photo-gallery">
                                <div class="photo-item">
                                    <div class="photo-item-label">Foto Check-in</div>
                                    @if($checkInPhotoUrl)
                                        <img src="{{ $checkInPhotoUrl }}" 
                                             alt="Check-in Photo" 
                                             class="photo-item-img"
                                             onclick="showPhotoModal('{{ $checkInPhotoUrl }}')">
                                    @else
                                        <div class="photo-no-photo">
                                            <i class="fas fa-camera"></i>
                                            <p>Tidak ada foto check-in</p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Check-out Photo Section -->
                    @if($checkOutTime)
                    <div class="photo-group">
                        <div class="photo-group-header">
                            <i class="fas fa-sign-out-alt"></i>
                            <h4 class="photo-group-title">Check-out ({{ $checkOutTime->format('H:i') }})</h4>
                        </div>
                        <div class="photo-group-body">
                            <div class="photo-gallery">
                                <div class="photo-item">
                                    <div class="photo-item-label">Foto Check-out</div>
                                    @if($checkOutPhotoUrl)
                                        <img src="{{ $checkOutPhotoUrl }}" 
                                             alt="Check-out Photo" 
                                             class="photo-item-img"
                                             onclick="showPhotoModal('{{ $checkOutPhotoUrl }}')">
                                    @else
                                        <div class="photo-no-photo">
                                            <i class="fas fa-camera"></i>
                                            <p>Tidak ada foto check-out</p>
                                        </div>
                                    @endif
                                </div>                                
                            </div>
                        </div>
                    </div>
                    @endif
                    
                </div>
            </div>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="action-buttons animate-fade-in-up" style="animation-delay: 0.5s">
        <a href="{{ route('admin.absensi') }}" class="btn-secondary">
            <i class="fas fa-arrow-left"></i>
            Kembali ke Daftar
        </a>
    </div>
</div>

<!-- Photo Modal -->
<div id="photoModal" class="photo-modal">
    <div class="modal-content">
        <button class="modal-close" onclick="closePhotoModal()">
            <i class="fas fa-times"></i>
        </button>
        <img id="modalPhoto" class="modal-photo" src="" alt="Photo">
    </div>
</div>

<script>
    function copyToClipboard(text) {
        navigator.clipboard.writeText(text).then(() => {
            showToast('Koordinat disalin!', 'success');
        });
    }

    function showPhotoModal(photoUrl) {
        const modalPhoto = document.getElementById('modalPhoto');
        const photoModal = document.getElementById('photoModal');
        
        modalPhoto.src = photoUrl;
        photoModal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
        
        // Reset zoom
        modalPhoto.style.transform = 'scale(1)';
        
        // Add zoom functionality on click
        let isZoomed = false;
        modalPhoto.onclick = function(e) {
            e.stopPropagation();
            isZoomed = !isZoomed;
            this.style.transform = isZoomed ? 'scale(1.5)' : 'scale(1)';
            this.style.transition = 'transform 0.3s ease';
            this.style.cursor = isZoomed ? 'zoom-out' : 'zoom-in';
        };
    }

    function closePhotoModal() {
        const photoModal = document.getElementById('photoModal');
        const modalPhoto = document.getElementById('modalPhoto');
        
        photoModal.style.display = 'none';
        document.body.style.overflow = 'auto';
        modalPhoto.style.transform = 'scale(1)';
        modalPhoto.style.cursor = 'zoom-in';
    }

    function showToast(message, type = 'info') {
        // Check if toast already exists
        let toast = document.querySelector('.toast-notification');
        if (toast) {
            toast.remove();
        }
        
        // Create toast element
        toast = document.createElement('div');
        toast.className = `toast-notification toast-${type}`;
        toast.innerHTML = `
            <div class="toast-content">
                <i class="fas fa-${type === 'success' ? 'check-circle' : 'info-circle'}"></i>
                <span>${message}</span>
            </div>
            <button class="toast-close" onclick="this.parentElement.remove()">
                <i class="fas fa-times"></i>
            </button>
        `;
        
        // Add CSS for toast
        const styleId = 'toast-style';
        let toastStyle = document.getElementById(styleId);
        if (!toastStyle) {
            toastStyle = document.createElement('style');
            toastStyle.id = styleId;
            toastStyle.textContent = `
                .toast-notification {
                    position: fixed;
                    bottom: 20px;
                    right: 20px;
                    background: white;
                    border-radius: 8px;
                    padding: 12px 16px;
                    display: flex;
                    align-items: center;
                    justify-content: space-between;
                    gap: 12px;
                    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
                    z-index: 10000;
                    animation: slideInRight 0.3s ease-out;
                    border-left: 4px solid #3b82f6;
                    max-width: 350px;
                }
                
                .toast-success {
                    border-left-color: #10b981;
                }
                
                .toast-info {
                    border-left-color: #3b82f6;
                }
                
                .toast-content {
                    display: flex;
                    align-items: center;
                    gap: 8px;
                    color: var(--dark-color);
                    font-size: 14px;
                    font-weight: 500;
                }
                
                .toast-content i {
                    color: #3b82f6;
                }
                
                .toast-success .toast-content i {
                    color: #10b981;
                }
                
                .toast-close {
                    background: none;
                    border: none;
                    color: #94a3b8;
                    cursor: pointer;
                    padding: 4px;
                    border-radius: 4px;
                    transition: all 0.2s;
                }
                
                .toast-close:hover {
                    background: #f1f5f9;
                    color: var(--dark-color);
                }
                
                @keyframes slideInRight {
                    from {
                        transform: translateX(100%);
                        opacity: 0;
                    }
                    to {
                        transform: translateX(0);
                        opacity: 1;
                    }
                }
                
                @keyframes slideOutRight {
                    from {
                        transform: translateX(0);
                        opacity: 1;
                    }
                    to {
                        transform: translateX(100%);
                        opacity: 0;
                    }
                }
            `;
            document.head.appendChild(toastStyle);
        }
        
        document.body.appendChild(toast);
        
        // Auto remove after 5 seconds
        setTimeout(() => {
            if (toast.parentElement) {
                toast.style.animation = 'slideOutRight 0.3s ease-out';
                setTimeout(() => {
                    if (toast.parentElement) {
                        toast.remove();
                    }
                }, 300);
            }
        }, 5000);
    }

    // Close modal on ESC key
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closePhotoModal();
        }
    });

    // Close modal on outside click
    document.getElementById('photoModal').addEventListener('click', (e) => {
        if (e.target.id === 'photoModal') {
            closePhotoModal();
        }
    });

    // Add print styles
    const printStyle = document.createElement('style');
    printStyle.textContent = `
        @media print {
            .back-btn,
            .btn-print,
            .action-buttons,
            .btn-copy-location,
            .photo-item-img,
            .profile-photo {
                cursor: default !important;
            }
            
            .detail-card {
                break-inside: avoid !important;
                box-shadow: none !important;
                border: 1px solid #000 !important;
            }
            
            .photo-item-img,
            .profile-photo {
                max-height: 150px !important;
                object-fit: contain !important;
            }
            
            .photo-modal {
                display: none !important;
            }
            
            .photo-group {
                page-break-inside: avoid !important;
            }
            
            .btn-copy-location {
                display: none !important;
            }
            
            .detail-header-divider {
                background: #000 !important;
            }
        }
    `;
    printStyle.media = 'print';
    document.head.appendChild(printStyle);
</script>
@endsection