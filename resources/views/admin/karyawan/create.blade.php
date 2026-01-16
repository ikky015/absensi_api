@extends('layoutadmin.app')

@section('title', 'Tambah Pegawai - Sistem E-Absensi Pegawai')

@section('content')
<div class="container-fluid px-3 py-3">
    <!-- Compact Header -->
    <div class="page-header mb-4 animate__animated animate__fadeInDown">
        <div class="d-flex align-items-center mb-2">
            <a href="{{ route('akun.karyawan.index') }}" class="btn-back me-2">
                <i class="fas fa-arrow-left fa-sm"></i>
            </a>
            <div>
                <h1 class="page-title mb-1">
                    <i class="fas fa-user-plus text-primary me-1"></i>
                    Buat Akun Pegawai
                </h1>                
            </div>
        </div>
        <!-- Progress Indicator -->
        <div class="progress-line"></div>
    </div>

    <!-- Main Form Card -->
    <div class="row justify-content-center">
        <div class="col-xl-8 col-lg-10">
            <!-- Error Messages -->
            @if($errors->any())
                <div class="alert-modern alert-danger mb-3 animate__animated animate__shakeX">
                    <div class="alert-icon small">
                        <i class="fas fa-exclamation-triangle fa-sm"></i>
                    </div>
                    <div class="alert-content">
                        <h6 class="alert-title mb-1">Perhatian!</h6>
                        <p class="mb-1 small">Terdapat kesalahan dalam pengisian form:</p>
                        <ul class="mb-0 small">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    <button type="button" class="alert-close small" onclick="this.parentElement.remove()">
                        <i class="fas fa-times fa-xs"></i>
                    </button>
                </div>
            @endif

            <div class="card-modern compact animate__animated animate__fadeInUp">
                <div class="card-modern-header compact">
                    <div class="d-flex align-items-center">
                        <div class="header-icon small">
                            <i class="fas fa-file-alt"></i>
                        </div>
                        <div>
                            <h5 class="mb-0 small-title">Informasi Akun Pegawai</h5>                            
                        </div>
                    </div>
                </div>

                <div class="card-modern-body compact">
                    <form method="POST" action="{{ route('akun.karyawan.store') }}" id="formTambahKaryawan">
                        @csrf

                        <!-- Nama Lengkap -->
                        <div class="form-group-modern mb-3">
                            <label for="name" class="form-label-modern small">
                                <i class="fas fa-user me-1"></i>Nama Lengkap                                 
                            </label>
                            <div class="input-group-modern small">
                                <span class="input-prefix small">
                                    <i class="fas fa-id-card"></i>
                                </span>
                                <input type="text" 
                                       id="name" 
                                       name="name" 
                                       value="{{ old('name') }}"
                                       class="form-control-modern small"
                                       required
                                       maxlength="100"
                                       placeholder="Contoh: John Doe"
                                       autofocus>
                                <span class="input-focus-border"></span>
                            </div>
                        </div>

                        <!-- NIP -->
                        <div class="form-group-modern mb-3">
                            <label for="nip" class="form-label-modern small">
                                <i class="fas fa-id-badge me-1"></i>NIP                                 
                            </label>
                            <div class="input-group-modern small">
                                <span class="input-prefix small">
                                    <i class="fas fa-hashtag"></i>
                                </span>
                                <input type="text" 
                                       id="nip" 
                                       name="nip" 
                                       value="{{ old('nip') }}"
                                       class="form-control-modern small"
                                       required
                                       maxlength="20"
                                       placeholder="Contoh: 12345678901234567890">
                                <span class="input-focus-border"></span>
                            </div>
                        </div>

                        <!-- PANGKAT (NEW) -->
                        <div class="form-group-modern mb-3">
                            <label for="pangkat" class="form-label-modern small">
                                <i class="fas fa-star me-1"></i>Pangkat/Golongan
                            </label>
                            <div class="input-group-modern small">
                                <span class="input-prefix small">
                                    <i class="fas fa-award"></i>
                                </span>
                                <input type="text" 
                                    id="pangkat" 
                                    name="pangkat" 
                                    value="{{ old('pangkat') }}"
                                    class="form-control-modern small"
                                    maxlength="50"
                                    placeholder="Contoh: III/A, IV/B, Penata Tk. I">
                                <span class="input-focus-border"></span>
                            </div>
                        </div>

                        <!-- Gaji Pokok -->
                        <div class="form-group-modern mb-3">
                            <label for="salary" class="form-label-modern small">
                                <i class="fas fa-money-bill-wave me-1"></i>Gaji Pokok                                 
                            </label>
                            <div class="input-group-modern small">
                                <span class="input-prefix small">
                                    <i class="fas fa-money-bill"></i>
                                </span>
                                <input type="number" 
                                    id="salary" 
                                    name="salary" 
                                    value="{{ old('salary') }}"
                                    class="form-control-modern small"
                                    required
                                    min="0"
                                    step="0.01"
                                    placeholder="Contoh: 5000000">
                                <span class="input-suffix small">
                                    IDR
                                </span>
                                <span class="input-focus-border"></span>
                            </div>
                        </div>

                        <!-- Posisi/Jabatan -->
                        <div class="form-group-modern mb-3">
                            <label for="position" class="form-label-modern small">
                                <i class="fas fa-briefcase me-1"></i>Posisi/Jabatan
                            </label>
                            <div class="input-group-modern small">
                                <span class="input-prefix small">
                                    <i class="fas fa-user-tie"></i>
                                </span>
                                <input type="text" 
                                    id="position" 
                                    name="position" 
                                    value="{{ old('position') }}"
                                    class="form-control-modern small"
                                    placeholder="Contoh: Staff IT">
                                <span class="input-focus-border"></span>
                            </div>
                        </div>

                        <!-- Departemen -->
                        <div class="form-group-modern mb-3">
                            <label for="department" class="form-label-modern small">
                                <i class="fas fa-building me-1"></i>Departemen
                            </label>
                            <div class="input-group-modern small">
                                <span class="input-prefix small">
                                    <i class="fas fa-sitemap"></i>
                                </span>
                                <input type="text" 
                                    id="department" 
                                    name="department" 
                                    value="{{ old('department') }}"
                                    class="form-control-modern small"
                                    placeholder="Contoh: IT">
                                <span class="input-focus-border"></span>
                            </div>
                        </div>

                        <!-- Tanggal Bergabung -->
                        <div class="form-group-modern mb-3">
                            <label for="join_date" class="form-label-modern small">
                                <i class="fas fa-calendar-plus me-1"></i>Tanggal Bergabung
                            </label>
                            <div class="input-group-modern small">
                                <span class="input-prefix small">
                                    <i class="fas fa-calendar-alt"></i>
                                </span>
                                <input type="date" 
                                    id="join_date" 
                                    name="join_date" 
                                    value="{{ old('join_date') }}"
                                    class="form-control-modern small"
                                    max="{{ now()->format('Y-m-d') }}">
                                <span class="input-focus-border"></span>
                            </div>
                            <small class="form-hint small">
                                <i class="fas fa-info-circle me-1"></i>
                                Tanggal Pegawai mulai bekerja
                            </small>
                        </div>

                        <!-- Password -->
                        <div class="form-group-modern mb-3">
                            <label for="password" class="form-label-modern small">
                                <i class="fas fa-lock me-1"></i>Password                                 
                            </label>
                            <div class="input-group-modern small">
                                <span class="input-prefix small">
                                    <i class="fas fa-key"></i>
                                </span>
                                <input type="password" 
                                       id="password" 
                                       name="password" 
                                       class="form-control-modern small"
                                       required
                                       minlength="6"
                                       placeholder="Minimal 6 karakter">
                                <button class="input-suffix small" type="button" id="togglePassword">
                                    <i class="fas fa-eye fa-xs"></i>
                                </button>
                                <span class="input-focus-border"></span>
                            </div>
                            <div class="password-strength small" id="passwordStrength">
                                <div class="strength-bars compact">
                                    <span class="strength-bar"></span>
                                    <span class="strength-bar"></span>
                                    <span class="strength-bar"></span>
                                    <span class="strength-bar"></span>
                                </div>
                                <small class="strength-text small">Kekuatan password</small>
                            </div>
                        </div>

                        <!-- Konfirmasi Password -->
                        <div class="form-group-modern mb-3">
                            <label for="password_confirmation" class="form-label-modern small">
                                <i class="fas fa-shield-alt me-1"></i>Konfirmasi Password                                 
                            </label>
                            <div class="input-group-modern small">
                                <span class="input-prefix small">
                                    <i class="fas fa-check-double"></i>
                                </span>
                                <input type="password" 
                                       id="password_confirmation" 
                                       name="password_confirmation" 
                                       class="form-control-modern small"
                                       required
                                       minlength="6"
                                       placeholder="Ulangi password yang sama">
                                <button class="input-suffix small" type="button" id="togglePasswordConfirmation">
                                    <i class="fas fa-eye fa-xs"></i>
                                </button>
                                <span class="input-focus-border"></span>
                            </div>
                            <small class="form-hint small" id="passwordMatch"></small>
                        </div>

                        <!-- Compact Divider -->
                        <div class="divider-modern my-4 compact">
                            <span class="divider-text compact">
                                <i class="fas fa-fingerprint"></i>
                            </span>
                        </div>

                        <!-- Action Buttons -->
                        <div class="row g-2">
                            <div class="col-md-6">
                                <button type="submit" class="btn-modern btn-primary compact w-100">
                                    <span class="btn-icon">
                                        <i class="fas fa-user-plus"></i>
                                    </span>
                                    <span class="btn-text">Tambah Pegawai</span>
                                </button>
                            </div>
                            <div class="col-md-6">
                                <a href="{{ route('akun.karyawan.index') }}" class="btn-modern btn-secondary compact w-100">
                                    <span class="btn-icon">
                                        <i class="fas fa-times"></i>
                                    </span>
                                    <span class="btn-text">Batal</span>
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Compact Variables */
:root {
    --primary-color: #4f46e5;
    --primary-dark: #4338ca;
    --primary-light: #818cf8;
    --success-color: #10b981;
    --danger-color: #ef4444;
    --warning-color: #f59e0b;
    --dark-color: #1e293b;
    --light-color: #f8fafc;
    --border-radius: 12px;
    --transition: all 0.2s ease;
}

/* Page Header */
.page-header {
    position: relative;
}

.page-title {
    font-size: 1.25rem;
    font-weight: 600;
    color: var(--dark-color);
    margin: 0;
}

.page-subtitle {
    color: #64748b;
    font-size: 0.75rem;
}

.btn-back {
    width: 32px;
    height: 32px;
    border-radius: 8px;
    background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
    border: none;
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: var(--transition);
    box-shadow: 0 2px 8px rgba(79, 70, 229, 0.3);
    font-size: 0.75rem;
}

.btn-back:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(79, 70, 229, 0.4);
}

.progress-line {
    height: 2px;
    background: linear-gradient(90deg, var(--primary-color) 0%, var(--primary-light) 100%);
    border-radius: 10px;
    margin-top: 0.5rem;
    animation: progressSlide 2s ease-in-out infinite;
}

@keyframes progressSlide {
    0%, 100% { opacity: 0.5; }
    50% { opacity: 1; }
}

/* Modern Card */
.card-modern.compact {
    border-radius: var(--border-radius);
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.06);
    overflow: hidden;
    transition: var(--transition);
    border: 1px solid #e2e8f0;
}

.card-modern.compact:hover {
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
}

.card-modern-header.compact {
    padding: 1rem 1.25rem;
    background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    border-bottom: 1px solid #e2e8f0;
}

.header-icon.small {
    width: 36px;
    height: 36px;
    border-radius: 8px;
    background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 0.875rem;
    margin-right: 0.75rem;
    box-shadow: 0 2px 8px rgba(79, 70, 229, 0.3);
}

.small-title {
    font-size: 0.875rem;
    font-weight: 600;
    margin: 0;
}

.card-modern-body.compact {
    padding: 1.25rem;
}

/* Modern Form Group */
.form-group-modern {
    position: relative;
}

.form-label-modern.small {
    display: flex;
    align-items: center;
    font-weight: 500;
    color: var(--dark-color);
    margin-bottom: 0.5rem;
    font-size: 0.75rem;
}

.badge-required.small {
    background: linear-gradient(135deg, var(--danger-color), #dc2626);
    color: white;
    font-size: 0.6rem;
    padding: 0.1rem 0.4rem;
    border-radius: 4px;
    margin-left: auto;
    font-weight: 500;
}

.input-group-modern.small {
    position: relative;
    display: flex;
    align-items: center;
}

.input-prefix.small,
.input-suffix.small {
    position: absolute;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #94a3b8;
    transition: var(--transition);
    z-index: 2;
    font-size: 0.75rem;
}

.input-prefix.small {
    left: 0.75rem;
}

.input-suffix.small {
    right: 0.75rem;
    background: none;
    border: none;
    cursor: pointer;
    color: #94a3b8;
    padding: 0.25rem;
    border-radius: 4px;
    font-size: 0.75rem;
}

.input-suffix.small:hover {
    color: var(--primary-color);
    background: #f1f5f9;
}

.form-control-modern.small {
    width: 100%;
    padding: 0.5rem 2.25rem 0.5rem 2.25rem;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    font-size: 0.75rem;
    transition: var(--transition);
    background: white;
    position: relative;
}

.form-control-modern.small:focus {
    outline: none;
    border-color: var(--primary-color);
    box-shadow: 0 0 0 2px rgba(79, 70, 229, 0.1);
}

.form-control-modern.small:focus ~ .input-focus-border {
    width: 100%;
}

.form-control-modern.small:focus ~ .input-prefix {
    color: var(--primary-color);
}

.input-focus-border {
    position: absolute;
    bottom: 0;
    left: 0;
    height: 1px;
    width: 0;
    background: linear-gradient(90deg, var(--primary-color), var(--primary-light));
    transition: width 0.3s ease;
    pointer-events: none;
}

.form-hint.small {
    display: block;
    margin-top: 0.25rem;
    color: #64748b;
    font-size: 0.7rem;
}

/* Password Strength */
.password-strength.small {
    margin-top: 0.5rem;
}

.strength-bars.compact {
    display: flex;
    gap: 0.25rem;
    margin-bottom: 0.25rem;
}

.strength-bar {
    flex: 1;
    height: 3px;
    background: #e2e8f0;
    border-radius: 10px;
    transition: var(--transition);
}

.strength-bar.active-weak {
    background: var(--danger-color);
}

.strength-bar.active-medium {
    background: var(--warning-color);
}

.strength-bar.active-strong {
    background: var(--success-color);
}

.strength-text.small {
    color: #64748b;
    font-size: 0.7rem;
}

/* Divider */
.divider-modern.compact {
    position: relative;
    text-align: center;
    margin: 1rem 0;
}

.divider-modern.compact::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 0;
    right: 0;
    height: 1px;
    background: linear-gradient(90deg, transparent, #e2e8f0, transparent);
}

.divider-text.compact {
    position: relative;
    display: inline-block;
    padding: 0 0.75rem;
    background: white;
    color: #94a3b8;
    font-size: 0.75rem;
}

/* Modern Buttons */
.btn-modern.compact {
    position: relative;
    padding: 0.5rem 1rem;
    border: none;
    border-radius: 8px;
    font-weight: 500;
    font-size: 0.75rem;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    transition: var(--transition);
    overflow: hidden;
    text-decoration: none;
}

.btn-modern.compact.btn-primary {
    background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
    color: white;
    box-shadow: 0 2px 8px rgba(79, 70, 229, 0.3);
}

.btn-modern.compact.btn-primary:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(79, 70, 229, 0.4);
}

.btn-modern.compact.btn-secondary {
    background: white;
    color: var(--dark-color);
    border: 1px solid #e2e8f0;
}

.btn-modern.compact.btn-secondary:hover {
    background: #f8fafc;
    border-color: #cbd5e1;
}

/* Info Cards Compact */
.info-card.compact {
    padding: 0.75rem;
    border-radius: 8px;
    display: flex;
    gap: 0.75rem;
    transition: var(--transition);
    border: 1px solid;
    align-items: center;
}

.info-card-blue.compact {
    background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
    border-color: #93c5fd;
}

.info-card-green.compact {
    background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
    border-color: #86efac;
}

.info-card.compact:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
}

.info-icon.compact {
    width: 32px;
    height: 32px;
    border-radius: 6px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.875rem;
    flex-shrink: 0;
}

.info-card-blue.compact .info-icon.compact {
    background: linear-gradient(135deg, #3b82f6, #2563eb);
    color: white;
}

.info-card-green.compact .info-icon.compact {
    background: linear-gradient(135deg, var(--success-color), #059669);
    color: white;
}

.info-content.compact h6 {
    font-weight: 600;
    margin-bottom: 0.125rem;
    color: var(--dark-color);
    font-size: 0.75rem;
}

.info-content.compact p {
    margin: 0;
    font-size: 0.65rem;
    color: #64748b;
    line-height: 1.2;
}

/* Alert Modern */
.alert-modern {
    padding: 0.75rem 1rem;
    border-radius: 8px;
    display: flex;
    gap: 0.75rem;
    position: relative;
    border: 1px solid;
    align-items: flex-start;
}

.alert-modern.alert-danger {
    background: linear-gradient(135deg, #fef2f2 0%, #fee2e2 100%);
    border-color: #fca5a5;
}

.alert-icon.small {
    width: 24px;
    height: 24px;
    border-radius: 4px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.75rem;
    flex-shrink: 0;
    background: var(--danger-color);
    color: white;
    margin-top: 0.125rem;
}

.alert-content {
    flex: 1;
}

.alert-title {
    font-weight: 600;
    margin-bottom: 0.25rem;
    color: var(--dark-color);
    font-size: 0.75rem;
}

.alert-content ul {
    margin-bottom: 0;
    padding-left: 1rem;
    font-size: 0.7rem;
}

.alert-close.small {
    position: absolute;
    top: 0.5rem;
    right: 0.5rem;
    background: none;
    border: none;
    color: #64748b;
    cursor: pointer;
    padding: 0.125rem;
    transition: var(--transition);
    font-size: 0.625rem;
}

.alert-close.small:hover {
    color: var(--danger-color);
}

/* Animations */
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

@keyframes shakeX {
    0%, 100% { transform: translateX(0); }
    10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
    20%, 40%, 60%, 80% { transform: translateX(5px); }
}

.animate__animated {
    animation-duration: 0.4s;
    animation-fill-mode: both;
}

.animate__fadeInDown {
    animation-name: fadeInDown;
}

.animate__fadeInUp {
    animation-name: fadeInUp;
}

.animate__shakeX {
    animation-name: shakeX;
}

/* Responsive */
@media (max-width: 768px) {
    .page-title {
        font-size: 1rem;
    }
    
    .card-modern-body.compact {
        padding: 1rem;
    }
    
    .btn-modern.compact {
        padding: 0.375rem 0.75rem;
        font-size: 0.7rem;
    }
    
    .form-control-modern.small {
        padding: 0.375rem 2rem 0.375rem 2rem;
    }
    
    .info-card.compact {
        padding: 0.5rem;
    }
}
</style>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const password = document.getElementById('password');
    const passwordConfirmation = document.getElementById('password_confirmation');
    const togglePassword = document.getElementById('togglePassword');
    const togglePasswordConfirmation = document.getElementById('togglePasswordConfirmation');
    const passwordMatch = document.getElementById('passwordMatch');
    const strengthBars = document.querySelectorAll('.strength-bar');
    const strengthText = document.querySelector('.strength-text');

    // Toggle password visibility
    togglePassword.addEventListener('click', function() {
        const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
        password.setAttribute('type', type);
        this.innerHTML = type === 'password' 
            ? '<i class="fas fa-eye fa-xs"></i>' 
            : '<i class="fas fa-eye-slash fa-xs"></i>';
    });

    togglePasswordConfirmation.addEventListener('click', function() {
        const type = passwordConfirmation.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordConfirmation.setAttribute('type', type);
        this.innerHTML = type === 'password' 
            ? '<i class="fas fa-eye fa-xs"></i>' 
            : '<i class="fas fa-eye-slash fa-xs"></i>';
    });

    // Password strength indicator
    password.addEventListener('input', function() {
        const value = this.value;
        let strength = 0;

        if (value.length >= 6) strength++;
        if (value.length >= 10) strength++;
        if (/[a-z]/.test(value) && /[A-Z]/.test(value)) strength++;
        if (/\d/.test(value)) strength++;
        if (/[^a-zA-Z\d]/.test(value)) strength++;

        // Reset all bars
        strengthBars.forEach(bar => {
            bar.classList.remove('active-weak', 'active-medium', 'active-strong');
        });

        // Update strength bars
        if (strength > 0) {
            const className = strength <= 2 ? 'active-weak' : (strength <= 3 ? 'active-medium' : 'active-strong');
            for (let i = 0; i < Math.min(strength, 4); i++) {
                strengthBars[i].classList.add(className);
            }

            // Update text
            if (strength <= 2) {
                strengthText.textContent = 'Kekuatan: Lemah';
                strengthText.style.color = '#ef4444';
            } else if (strength <= 3) {
                strengthText.textContent = 'Kekuatan: Sedang';
                strengthText.style.color = '#f59e0b';
            } else {
                strengthText.textContent = 'Kekuatan: Kuat';
                strengthText.style.color = '#10b981';
            }
        } else {
            strengthText.textContent = 'Kekuatan password';
            strengthText.style.color = '#64748b';
        }
    });

    // Password match indicator
    function checkPasswordMatch() {
        if (passwordConfirmation.value === '') {
            passwordMatch.innerHTML = '';
            return;
        }

        if (password.value === passwordConfirmation.value) {
            passwordMatch.innerHTML = '<i class="fas fa-check-circle me-1" style="color: #10b981; font-size: 0.7rem;"></i><span style="color: #10b981; font-size: 0.7rem;">Password cocok!</span>';
        } else {
            passwordMatch.innerHTML = '<i class="fas fa-times-circle me-1" style="color: #ef4444; font-size: 0.7rem;"></i><span style="color: #ef4444; font-size: 0.7rem;">Password tidak cocok</span>';
        }
    }

    password.addEventListener('input', checkPasswordMatch);
    passwordConfirmation.addEventListener('input', checkPasswordMatch);

    // Form validation
    const form = document.getElementById('formTambahKaryawan');
    form.addEventListener('submit', function(e) {
        if (password.value !== passwordConfirmation.value) {
            e.preventDefault();
            
            // Shake animation for password fields
            [password, passwordConfirmation].forEach(field => {
                field.style.animation = 'shakeX 0.3s';
                setTimeout(() => field.style.animation = '', 300);
            });

            // Show custom alert
            showCustomAlert('Password dan Konfirmasi Password tidak sama!', 'error');
            password.focus();
        }
    });

    // Custom alert function
    function showCustomAlert(message, type) {
        const alertDiv = document.createElement('div');
        alertDiv.className = `alert-modern alert-${type} animate__animated animate__fadeInDown`;
        alertDiv.innerHTML = `
            <div class="alert-icon small">
                <i class="fas fa-${type === 'error' ? 'exclamation-triangle' : 'check-circle'} fa-sm"></i>
            </div>
            <div class="alert-content">
                <h6 class="alert-title">${type === 'error' ? 'Perhatian!' : 'Berhasil!'}</h6>
                <p class="mb-0 small">${message}</p>
            </div>
            <button type="button" class="alert-close small" onclick="this.parentElement.remove()">
                <i class="fas fa-times fa-xs"></i>
            </button>
        `;

        const container = document.querySelector('.container-fluid');
        container.insertBefore(alertDiv, container.firstChild);

        setTimeout(() => {
            alertDiv.classList.remove('animate__fadeInDown');
            alertDiv.classList.add('animate__fadeOutUp');
            setTimeout(() => alertDiv.remove(), 300);
        }, 3000);
    }
});
</script>
@endsection