@extends('layoutadmin.app')

@section('content')
@php
    $pageTitle = 'Detail Pegawai';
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

/* Profile Card */
.profile-card {
    background: white;
    border-radius: var(--radius);
    box-shadow: var(--shadow-sm);
    overflow: hidden;
    border: 1px solid var(--border-color);
    margin-bottom: 1.5rem;
}

.profile-header {
    padding: 1.5rem;
    background: linear-gradient(135deg, var(--light-bg), white);
    border-bottom: 1px solid var(--border-color);
    display: flex;
    align-items: center;
    gap: 1rem;
}

.profile-avatar-large {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--primary-color), var(--purple-color));
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: 600;
    font-size: 1.5rem;
    border: 3px solid white;
    box-shadow: var(--shadow-md);
}

.profile-avatar-img {
    width: 10%;
    height: 10%;
    border-radius: 50%;
    object-fit: cover;
    border: 3px solid white;
    box-shadow: var(--shadow-md);
}

.profile-info-header {
    flex: 1;
}

.profile-name {
    font-size: 1.25rem;
    font-weight: 700;
    color: var(--dark-color);
    margin-bottom: 0.25rem;
}

.profile-position {
    font-size: 0.875rem;
    color: #64748b;
    margin-bottom: 0.5rem;
}

.profile-status {
    display: inline-flex;
    align-items: center;
    gap: 0.375rem;
    padding: 0.25rem 0.5rem;
    background: var(--light-bg);
    border-radius: 12px;
    font-size: 0.7rem;
    color: var(--dark-color);
    border: 1px solid var(--border-color);
}

.profile-status i {
    font-size: 0.6rem;
    color: var(--success-color);
}

/* Profile Body */
.profile-body {
    padding: 1.5rem;
}

.info-section {
    margin-bottom: 1.5rem;
}

.section-title {
    font-size: 0.875rem;
    font-weight: 600;
    color: var(--dark-color);
    margin-bottom: 1rem;
    padding-bottom: 0.5rem;
    border-bottom: 1px solid var(--border-color);
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.section-title i {
    color: var(--primary-color);
    font-size: 0.875rem;
}

/* Info Grid */
.info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 1rem;
}

.info-item {
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
    padding: 0.75rem;
    background: var(--light-bg);
    border-radius: 6px;
    border: 1px solid var(--border-color);
}

.info-label {
    font-size: 0.7rem;
    font-weight: 500;
    color: #64748b;
    text-transform: uppercase;
    letter-spacing: 0.3px;
    display: flex;
    align-items: center;
    gap: 0.375rem;
}

.info-label i {
    font-size: 0.65rem;
    color: var(--info-color);
}

.info-value {
    font-size: 0.875rem;
    font-weight: 500;
    color: var(--dark-color);
}

/* Badge Styling */
.identifier-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.375rem 0.75rem;
    background: white;
    border-radius: 6px;
    border: 1px solid var(--border-color);
}

.identifier-icon {
    font-size: 0.75rem;
    color: var(--info-color);
}

.rank-display {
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

.position-badge {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.375rem 0.75rem;
    background: white;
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

.department-badge {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.375rem 0.75rem;
    background: white;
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

/* Salary Card */
.salary-card {
    background: linear-gradient(135deg, #f0f9ff, #e0f2fe);
    border-radius: var(--radius);
    padding: 1.25rem;
    border: 1px solid #7dd3fc;
    margin-top: 0.5rem;
}

.salary-amount {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    margin-bottom: 0.5rem;
}

.salary-icon {
    font-size: 1rem;
    color: var(--success-color);
    background: white;
    width: 32px;
    height: 32px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 1px solid #86efac;
}

.salary-value {
    font-size: 1.25rem;
    font-weight: 700;
    color: var(--dark-color);
}

.salary-period {
    font-size: 0.7rem;
    color: #64748b;
}

.salary-deduction-info {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.5rem 0.75rem;
    background: linear-gradient(135deg, #fef2f2, #fee2e2);
    border-radius: 6px;
    border-left: 3px solid var(--danger-color);
    margin-top: 0.5rem;
}

.deduction-icon {
    font-size: 0.8rem;
    color: var(--danger-color);
}

.deduction-amount {
    font-size: 0.8rem;
    color: #b91c1c;
    font-weight: 500;
}

/* Contact Info */
.contact-item {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.375rem 0;
}

.contact-icon {
    font-size: 0.75rem;
    color: var(--info-color);
    width: 16px;
    text-align: center;
}

/* Footer Actions */
.footer-actions {
    padding: 1.5rem;
    border-top: 1px solid var(--border-color);
    background: var(--light-bg);
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.btn-back {
    padding: 0.5rem 1.25rem;
    background: white;
    color: #64748b;
    border: 1px solid var(--border-color);
    border-radius: 6px;
    font-weight: 500;
    text-decoration: none;
    transition: var(--transition);
    display: inline-flex;
    align-items: center;
    gap: 0.375rem;
}

.btn-back:hover {
    background: var(--light-bg);
    color: var(--dark-color);
    text-decoration: none;
}

.btn-delete {
    padding: 0.5rem 1.25rem;
    background: linear-gradient(135deg, var(--danger-color), #dc2626);
    color: white;
    border: none;
    border-radius: 6px;
    font-weight: 500;
    cursor: pointer;
    transition: var(--transition);
    display: inline-flex;
    align-items: center;
    gap: 0.375rem;
}

.btn-delete:hover {
    transform: translateY(-1px);
    box-shadow: 0 2px 6px rgba(239, 68, 68, 0.3);
}

/* Empty State */
.empty-value {
    color: #94a3b8;
    font-style: italic;
    font-size: 0.8rem;
}

/* Responsive */
@media (max-width: 768px) {
    .profile-header {
        flex-direction: column;
        text-align: center;
        padding: 1rem;
    }
    
    .profile-avatar-large {
        width: 70px;
        height: 70px;
        font-size: 1.25rem;
    }
    
    .info-grid {
        grid-template-columns: 1fr;
    }
    
    .footer-actions {
        flex-direction: column;
        gap: 0.75rem;
    }
    
    .btn-back, .btn-delete {
        width: 100%;
        justify-content: center;
    }
}

@media (max-width: 576px) {
    .profile-body {
        padding: 1rem;
    }
    
    .salary-amount {
        flex-direction: column;
        align-items: flex-start;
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
            <h1 class="header-title compact">Detail Pegawai</h1>
            <div class="header-subtitle compact">Informasi Lengkap Data Pegawai</div>
        </div>
        <div class="header-divider compact"></div>
    </div>

    <!-- Profile Card -->
    <div class="profile-card animate__animated animate__fadeIn">
        <!-- Profile Header -->
        <div class="profile-header">
            @if($karyawan->profile_picture)
                <img src="{{ asset('storage/' . $karyawan->profile_picture) }}" 
                     alt="Foto Profil" 
                     class="profile-avatar-img">
            @else
                <div class="profile-avatar-large">
                    {{ strtoupper(substr($karyawan->nama, 0, 2)) }}
                </div>
            @endif
            <div class="profile-info-header">
                <h2 class="profile-name">{{ $karyawan->nama }}</h2>
                <p class="profile-position">{{ $karyawan->user->position ?? $karyawan->jabatan ?? 'Tidak ada jabatan' }}</p>
            </div>
        </div>

        <!-- Profile Body -->
        <div class="profile-body">
            <!-- Personal Information Section -->
            <div class="info-section">
                <h3 class="section-title">
                    <i class="fas fa-user"></i>
                    Informasi Pribadi
                </h3>
                <div class="info-grid">
                    <div class="info-item">
                        <span class="info-label">
                            <i class="fas fa-id-badge"></i>
                            NIP
                        </span>
                        <div class="identifier-badge">
                            <i class="fas fa-hashtag identifier-icon"></i>
                            <span class="info-value">{{ $karyawan->user->nip ?? $karyawan->nip ?? '-' }}</span>
                        </div>
                    </div>

                    <div class="info-item">
                        <span class="info-label">
                            <i class="fas fa-star"></i>
                            Pangkat
                        </span>
                        @if($karyawan->user->pangkat ?? false)
                            <div class="rank-display">
                                <div class="rank-icon">
                                    <i class="fas fa-award"></i>
                                </div>
                                <span class="info-value">{{ $karyawan->user->pangkat }}</span>
                            </div>
                        @else
                            <span class="info-value empty-value">-</span>
                        @endif
                    </div>

                    <div class="info-item">
                        <span class="info-label">
                            <i class="fas fa-venus-mars"></i>
                            Jenis Kelamin
                        </span>
                        <span class="info-value">{{ $karyawan->jenis_kelamin ?? '-' }}</span>
                    </div>

                    <div class="info-item">
                        <span class="info-label">
                            <i class="fas fa-calendar-alt"></i>
                            Bergabung
                        </span>
                        <span class="info-value">
                            {{ $karyawan->created_at->translatedFormat('d F Y') }}
                            <small class="text-muted d-block">({{ $karyawan->created_at->diffForHumans() }})</small>
                        </span>
                    </div>
                </div>
            </div>

            <!-- Employment Information Section -->
            <div class="info-section">
                <h3 class="section-title">
                    <i class="fas fa-briefcase"></i>
                    Informasi Kepegawaian
                </h3>
                <div class="info-grid">
                    <div class="info-item">
                        <span class="info-label">
                            <i class="fas fa-user-tie"></i>
                            Jabatan
                        </span>
                        @if($karyawan->user->position ?? false)
                            <div class="position-badge">
                                <div class="position-icon">
                                    <i class="fas fa-user-tie"></i>
                                </div>
                                <span class="info-value">{{ $karyawan->user->position }}</span>
                            </div>
                        @else
                            <span class="info-value empty-value">-</span>
                        @endif
                    </div>

                    <div class="info-item">
                        <span class="info-label">
                            <i class="fas fa-building"></i>
                            Kantor
                        </span>
                        @if($karyawan->user->department ?? false)
                            <div class="department-badge">
                                <div class="department-icon">
                                    <i class="fas fa-building"></i>
                                </div>
                                <span class="info-value">{{ $karyawan->user->department }}</span>
                            </div>
                        @else
                            <span class="info-value empty-value">-</span>
                        @endif
                    </div>

                    <div class="info-item">
                        <span class="info-label">
                            <i class="fas fa-money-bill-wave"></i>
                            Gaji Pokok
                        </span>
                        @if($karyawan->user && $karyawan->user->salary)
                            <div class="salary-card">
                                <div class="salary-amount">
                                    <div class="salary-icon">
                                        <i class="fas fa-wallet"></i>
                                    </div>
                                    <div>
                                        <div class="salary-value">Rp {{ number_format($karyawan->user->salary, 0, ',', '.') }}</div>
                                        <div class="salary-period">per bulan</div>
                                    </div>
                                </div>
                                @if($karyawan->user->salaryDeductions->where('status', 'active')->count() > 0)
                                    <div class="salary-deduction-info">
                                        <i class="fas fa-exclamation-circle deduction-icon"></i>
                                        <span class="deduction-amount">
                                            Potongan: Rp {{ number_format($karyawan->user->salaryDeductions->where('status', 'active')->sum('amount'), 0, ',', '.') }}
                                        </span>
                                    </div>
                                @endif
                            </div>
                        @else
                            <span class="info-value empty-value">-</span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Contact Information Section -->
            <div class="info-section">
                <h3 class="section-title">
                    <i class="fas fa-address-book"></i>
                    Kontak & Informasi Lainnya
                </h3>
                <div class="info-grid">
                    <div class="info-item">
                        <span class="info-label">
                            <i class="fas fa-envelope"></i>
                            Email
                        </span>
                        <div class="contact-item">
                            <i class="fas fa-envelope contact-icon"></i>
                            <span class="info-value">{{ $karyawan->email ?? '-' }}</span>
                        </div>
                    </div>

                    <div class="info-item">
                        <span class="info-label">
                            <i class="fas fa-phone"></i>
                            No. HP
                        </span>
                        <div class="contact-item">
                            <i class="fas fa-phone contact-icon"></i>
                            <span class="info-value">{{ $karyawan->no_hp ?? '-' }}</span>
                        </div>
                    </div>

                    <div class="info-item">
                        <span class="info-label">
                            <i class="fas fa-map-marker-alt"></i>
                            Alamat
                        </span>
                        <span class="info-value">{{ $karyawan->alamat ?? '-' }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer Actions -->
        <div class="footer-actions">
            <a href="{{ route('karyawan.index') }}" class="btn-back">
                <i class="fas fa-arrow-left"></i>
                Kembali ke Daftar
            </a>
            
            <form action="{{ route('karyawan.destroy', $karyawan->id) }}" method="POST" 
                  onsubmit="return confirm('Apakah Anda yakin ingin menghapus karyawan ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-delete">
                    <i class="fas fa-trash-alt"></i>
                    Hapus Pegawai
                </button>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Add fade-in animation to info items
    const infoItems = document.querySelectorAll('.info-item');
    infoItems.forEach((item, index) => {
        item.style.animationDelay = `${index * 0.05}s`;
        item.classList.add('animate__animated', 'animate__fadeIn');
    });
    
    // Highlight salary deduction info
    const deductionInfo = document.querySelector('.salary-deduction-info');
    if (deductionInfo) {
        deductionInfo.addEventListener('mouseenter', function() {
            this.style.transform = 'translateX(5px)';
            this.style.boxShadow = '0 2px 8px rgba(239, 68, 68, 0.2)';
        });
        
        deductionInfo.addEventListener('mouseleave', function() {
            this.style.transform = 'translateX(0)';
            this.style.boxShadow = 'none';
        });
    }
});
</script>
@endsection