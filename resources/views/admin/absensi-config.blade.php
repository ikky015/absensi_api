@extends('layoutadmin.app')

@section('title', 'Konfigurasi Absensi')

@section('content')
<div class="container-fluid py-3">
    <div class="row">
        <div class="col-12">
            <!-- Header -->
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div>
                    <h4 class="fw-bold text-gradient-primary">
                        <i class="fas fa-cogs me-2"></i>Konfigurasi Absensi
                    </h4>
                    <p class="text-muted mb-0">Atur lokasi, waktu, dan aturan absensi Pegawai</p>
                </div>
                @if($config)
                    <div class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill">
                        <i class="fas fa-check-circle me-1"></i> Konfigurasi Aktif
                    </div>
                @endif
            </div>

            <!-- Alert Section -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <i class="fas fa-check-circle fa-lg"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="alert-heading mb-1">Berhasil!</h6>
                            <p class="mb-0">{{ session('success') }}</p>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <i class="fas fa-exclamation-circle fa-lg"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="alert-heading mb-1">Terjadi Kesalahan</h6>
                            <ul class="mb-0 ps-3">
                                @foreach($errors->all() as $error)
                                    <li class="small">{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                </div>
            @endif

            @if(!$config)
                <div class="alert alert-warning border-0 shadow-sm mb-4" role="alert">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <i class="fas fa-exclamation-triangle fa-lg"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="alert-heading mb-1">Konfigurasi Belum Diatur</h6>
                            <p class="mb-0">Silakan lengkapi form di bawah ini untuk mengaktifkan sistem absensi.</p>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Main Form -->
            <form action="{{ route('admin.absensi.config.update') }}" method="POST" id="configForm">
                @csrf
                
                <div class="row g-4">
                    <!-- Lokasi Kantor -->
                    <div class="col-lg-6">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-header bg-transparent border-bottom pb-3">
                                <div class="d-flex align-items-center">
                                    <div class="icon-wrapper bg-primary bg-opacity-10 p-3 rounded-circle me-3">
                                        <i class="fas fa-map-marker-alt text-primary"></i>
                                    </div>
                                    <div>
                                        <h5 class="mb-0 fw-bold">Lokasi Kantor</h5>
                                        <p class="text-muted mb-0 small">Atur koordinat dan radius area absensi</p>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="office_latitude" class="form-label fw-semibold">
                                                <i class="fas fa-globe-asia me-1 text-primary"></i> Latitude
                                            </label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-light">
                                                    <i class="fas fa-hashtag text-muted"></i>
                                                </span>
                                                <!-- DIUBAH: type="text" agar titik tidak berubah jadi koma -->
                                                <input type="text" 
                                                       class="form-control border-start-0 @error('office_latitude') is-invalid @enderror" 
                                                       id="office_latitude" name="office_latitude" 
                                                       value="{{ old('office_latitude', $config->office_latitude ?? '') }}" 
                                                       required placeholder="-0.886861"
                                                       onkeypress="return isNumberKey(event)">
                                                @error('office_latitude')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            <div class="form-text text-muted small mt-2">
                                                <i class="fas fa-info-circle me-1"></i> Rentang nilai: -90 hingga 90
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="office_longitude" class="form-label fw-semibold">
                                                <i class="fas fa-globe-asia me-1 text-primary"></i> Longitude
                                            </label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-light">
                                                    <i class="fas fa-hashtag text-muted"></i>
                                                </span>
                                                <!-- DIUBAH: type="text" agar titik tidak berubah jadi koma -->
                                                <input type="text" 
                                                       class="form-control border-start-0 @error('office_longitude') is-invalid @enderror" 
                                                       id="office_longitude" name="office_longitude" 
                                                       value="{{ old('office_longitude', $config->office_longitude ?? '') }}" 
                                                       required placeholder="119.861054"
                                                       onkeypress="return isNumberKey(event)">
                                                @error('office_longitude')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            <div class="form-text text-muted small mt-2">
                                                <i class="fas fa-info-circle me-1"></i> Rentang nilai: -180 hingga 180
                                            </div>
                                        </div>
                                    </div>

<!-- Radius Input Section -->
<div class="col-12">
    <div class="form-group">
        <label for="radius" class="form-label fw-semibold">
            <i class="fas fa-circle me-1 text-primary"></i> Radius Area (m)
        </label>
        <div class="input-group">
            <span class="input-group-text bg-light">
                <i class="fas fa-ruler text-muted"></i>
            </span>
            <!-- Update: min 1 max 2000 -->
            <input type="number" step="1" 
                   class="form-control border-start-0 @error('radius') is-invalid @enderror" 
                   id="radius" name="radius" 
                   value="{{ old('radius', $config->radius ?? '') }}" 
                   required min="1" max="2000" placeholder="10">
            <span class="input-group-text bg-light">m</span>
            @error('radius')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="form-text text-muted small mt-2">
            <i class="fas fa-info-circle me-1"></i> Jarak maksimum untuk absen (1 - 2000 m)
        </div>
    </div>
</div>
                                </div>                        
                            </div>
                        </div>
                    </div>

                    <!-- Waktu Absensi -->
                    <div class="col-lg-6">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-header bg-transparent border-bottom pb-3">
                                <div class="d-flex align-items-center">
                                    <div class="icon-wrapper bg-success bg-opacity-10 p-3 rounded-circle me-3">
                                        <i class="fas fa-clock text-success"></i>
                                    </div>
                                    <div>
                                        <h5 class="mb-0 fw-bold">Waktu Absensi</h5>
                                        <p class="text-muted mb-0 small">Atur jadwal absen masuk dan pulang</p>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <!-- Absen Masuk -->
                                <div class="time-section mb-4">
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="bg-primary bg-opacity-10 p-2 rounded me-2">
                                            <i class="fas fa-sign-in-alt text-primary"></i>
                                        </div>
                                        <h6 class="mb-0 fw-bold text-primary">Absen Masuk</h6>
                                    </div>
                                    
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="check_in_start_time" class="form-label fw-semibold small">
                                                    <i class="far fa-clock me-1 text-muted"></i> Mulai Absen
                                                </label>
                                                <div class="input-group">
                                                    <span class="input-group-text bg-light">
                                                        <i class="fas fa-play text-muted"></i>
                                                    </span>
                                                    <input type="time" 
                                                           class="form-control border-start-0 @error('check_in_start_time') is-invalid @enderror" 
                                                           id="check_in_start_time" name="check_in_start_time" 
                                                           value="{{ old('check_in_start_time', $config ? substr($config->check_in_start_time, 0, 5) : '') }}" 
                                                           required>
                                                    @error('check_in_start_time')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="check_in_end_time" class="form-label fw-semibold small">
                                                    <i class="far fa-clock me-1 text-muted"></i> Selesai Absen
                                                </label>
                                                <div class="input-group">
                                                    <span class="input-group-text bg-light">
                                                        <i class="fas fa-stop text-muted"></i>
                                                    </span>
                                                    <input type="time" 
                                                           class="form-control border-start-0 @error('check_in_end_time') is-invalid @enderror" 
                                                           id="check_in_end_time" name="check_in_end_time" 
                                                           value="{{ old('check_in_end_time', $config ? substr($config->check_in_end_time, 0, 5) : '') }}" 
                                                           required>
                                                    @error('check_in_end_time')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Batas Terlambat -->
                                    <div class="form-group mt-3">
                                        <label for="late_threshold_time" class="form-label fw-semibold small">
                                            <i class="fas fa-exclamation-triangle me-1 text-warning"></i> Batas Waktu Terlambat
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light">
                                                <i class="fas fa-hourglass-half text-muted"></i>
                                            </span>
                                            <input type="time" 
                                                   class="form-control border-start-0 @error('late_threshold_time') is-invalid @enderror" 
                                                   id="late_threshold_time" name="late_threshold_time" 
                                                   value="{{ old('late_threshold_time', $config ? substr($config->late_threshold_time, 0, 5) : '') }}" 
                                                   required>
                                            @error('late_threshold_time')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="form-text text-muted small mt-2">
                                            <i class="fas fa-info-circle me-1"></i> Absen setelah waktu ini akan dicatat sebagai terlambat
                                        </div>
                                    </div>
                                </div>

                                <!-- Divider -->
                                <hr class="my-4">

                                <!-- Absen Pulang -->
                                <div class="time-section">
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="bg-info bg-opacity-10 p-2 rounded me-2">
                                            <i class="fas fa-sign-out-alt text-info"></i>
                                        </div>
                                        <h6 class="mb-0 fw-bold text-info">Absen Pulang</h6>
                                    </div>
                                    
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="check_out_start_time" class="form-label fw-semibold small">
                                                    <i class="far fa-clock me-1 text-muted"></i> Mulai Absen
                                                </label>
                                                <div class="input-group">
                                                    <span class="input-group-text bg-light">
                                                        <i class="fas fa-play text-muted"></i>
                                                    </span>
                                                    <input type="time" 
                                                           class="form-control border-start-0 @error('check_out_start_time') is-invalid @enderror" 
                                                           id="check_out_start_time" name="check_out_start_time" 
                                                           value="{{ old('check_out_start_time', $config ? substr($config->check_out_start_time, 0, 5) : '') }}" 
                                                           required>
                                                    @error('check_out_start_time')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="check_out_end_time" class="form-label fw-semibold small">
                                                    <i class="far fa-clock me-1 text-muted"></i> Selesai Absen
                                                </label>
                                                <div class="input-group">
                                                    <span class="input-group-text bg-light">
                                                        <i class="fas fa-stop text-muted"></i>
                                                    </span>
                                                    <input type="time" 
                                                           class="form-control border-start-0 @error('check_out_end_time') is-invalid @enderror" 
                                                           id="check_out_end_time" name="check_out_end_time" 
                                                           value="{{ old('check_out_end_time', $config ? substr($config->check_out_end_time, 0, 5) : '') }}" 
                                                           required>
                                                    @error('check_out_end_time')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Aturan Potongan Gaji Keterlambatan -->
                    <div class="col-12">
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-transparent border-bottom pb-3">
                                <div class="d-flex align-items-center">
                                    <div class="icon-wrapper bg-danger bg-opacity-10 p-3 rounded-circle me-3">
                                        <i class="fas fa-percentage text-danger"></i>
                                    </div>
                                    <div>
                                        <h5 class="mb-0 fw-bold">Aturan Potongan Gaji Keterlambatan</h5>
                                        <p class="text-muted mb-0 small">Konfigurasi persentase potongan berdasarkan durasi keterlambatan</p>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row g-4">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="late_1_30_minutes" class="form-label fw-semibold">
                                                <i class="fas fa-clock me-1 text-warning"></i> 1-30 Menit Terlambat
                                            </label>
                                            <div class="input-group w-auto">
                                                <span class="input-group-text bg-light">
                                                    <i class="fas fa-percentage text-muted"></i>
                                                </span>
                                                <input type="number" step="1" 
                                                       class="form-control border-start-0 @error('late_1_30_minutes') is-invalid @enderror" 
                                                       id="late_1_30_minutes" name="late_1_30_minutes" 
                                                       value="{{ old('late_1_30_minutes', $config->late_1_30_minutes ?? 3) }}" 
                                                       required min="0" max="100" placeholder="3" style="width: 100px;"
                                                       pattern="\d*"
                                                       onkeypress="return event.charCode >= 48 && event.charCode <= 57">
                                                <span class="input-group-text bg-light">%</span>
                                                @error('late_1_30_minutes')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="late_31_60_minutes" class="form-label fw-semibold">
                                                <i class="fas fa-clock me-1 text-orange"></i> 31-60 Menit Terlambat
                                            </label>
                                            <div class="input-group w-auto">
                                                <span class="input-group-text bg-light">
                                                    <i class="fas fa-percentage text-muted"></i>
                                                </span>
                                                <input type="number" step="1" 
                                                       class="form-control border-start-0 @error('late_31_60_minutes') is-invalid @enderror" 
                                                       id="late_31_60_minutes" name="late_31_60_minutes" 
                                                       value="{{ old('late_31_60_minutes', $config->late_31_60_minutes ?? 6) }}" 
                                                       required min="0" max="100" placeholder="6" style="width: 100px;"
                                                       pattern="\d*"
                                                       onkeypress="return event.charCode >= 48 && event.charCode <= 57">
                                                <span class="input-group-text bg-light">%</span>
                                                @error('late_31_60_minutes')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="late_61_90_minutes" class="form-label fw-semibold">
                                                <i class="fas fa-clock me-1 text-red"></i> 61-90 Menit Terlambat
                                            </label>
                                            <div class="input-group w-auto">
                                                <span class="input-group-text bg-light">
                                                    <i class="fas fa-percentage text-muted"></i>
                                                </span>
                                                <input type="number" step="1" 
                                                       class="form-control border-start-0 @error('late_61_90_minutes') is-invalid @enderror" 
                                                       id="late_61_90_minutes" name="late_61_90_minutes" 
                                                       value="{{ old('late_61_90_minutes', $config->late_61_90_minutes ?? 8) }}" 
                                                       required min="0" max="100" placeholder="8" style="width: 100px;"
                                                       pattern="\d*"
                                                       onkeypress="return event.charCode >= 48 && event.charCode <= 57">
                                                <span class="input-group-text bg-light">%</span>
                                                @error('late_61_90_minutes')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="late_over_90_minutes" class="form-label fw-semibold">
                                                <i class="fas fa-clock me-1 text-red"></i> >90 Menit Terlambat
                                            </label>
                                            <div class="input-group w-auto">
                                                <span class="input-group-text bg-light">
                                                    <i class="fas fa-percentage text-muted"></i>
                                                </span>
                                                <input type="number" step="1" 
                                                       class="form-control border-start-0 @error('late_over_90_minutes') is-invalid @enderror" 
                                                       id="late_over_90_minutes" name="late_over_90_minutes" 
                                                       value="{{ old('late_over_90_minutes', $config->late_over_90_minutes ?? 10) }}" 
                                                       required min="0" max="100" placeholder="10" style="width: 100px;"
                                                       pattern="\d*"
                                                       onkeypress="return event.charCode >= 48 && event.charCode <= 57">
                                                <span class="input-group-text bg-light">%</span>
                                                @error('late_over_90_minutes')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Aturan Potongan Gaji Pulang Lebih Cepat -->
                                <div class="mt-4">
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="bg-purple bg-opacity-10 p-2 rounded me-2">
                                            <i class="fas fa-sign-out-alt text-purple"></i>
                                        </div>
                                        <h6 class="mb-0 fw-bold text-purple">Potongan Pulang Lebih Cepat</h6>
                                    </div>
                                    
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="early_checkout_percentage" class="form-label fw-semibold">
                                                    <i class="fas fa-clock me-1 text-purple"></i> Persentase Potongan
                                                </label>
                                                <div class="input-group w-auto">
                                                    <span class="input-group-text bg-light">
                                                        <i class="fas fa-percentage text-muted"></i>
                                                    </span>
                                                    <input type="number" step="1" 
                                                           class="form-control border-start-0 @error('early_checkout_percentage') is-invalid @enderror" 
                                                           id="early_checkout_percentage" name="early_checkout_percentage" 
                                                           value="{{ old('early_checkout_percentage', $config->early_checkout_percentage ?? 5) }}" 
                                                           required min="0" max="100" placeholder="5" style="width: 100px;"
                                                           pattern="\d*"
                                                           onkeypress="return event.charCode >= 48 && event.charCode <= 57">
                                                    <span class="input-group-text bg-light">%</span>
                                                    @error('early_checkout_percentage')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="sticky-bottom mt-4 py-3 bg-white border-top shadow-sm" style="position: sticky; bottom: 0; z-index: 100;">
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-12">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        @if($config)
                                            <small class="text-muted">
                                                <i class="fas fa-history me-1"></i> 
                                                Terakhir diubah: {{ $config->updated_at->format('d M Y H:i') }}
                                            </small>
                                        @endif
                                    </div>
                                    <div>
                                        <button type="reset" class="btn btn-outline-secondary me-2">
                                            <i class="fas fa-redo me-1"></i> Reset
                                        </button>
                                        <button type="submit" class="btn btn-primary px-4" id="submitBtn">
                                            <i class="fas fa-save me-2"></i> Simpan Konfigurasi
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Custom Styles -->
<style>
    :root {
        --primary-gradient: linear-gradient(135deg, #4361ee 0%, #3a0ca3 100%);
        --success-gradient: linear-gradient(135deg, #4cc9f0 0%, #4361ee 100%);
    }

    .text-gradient-primary {
        background: var(--primary-gradient);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .card {
        border-radius: 12px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        overflow: hidden;
    }

    .card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1) !important;
    }

    .card-header {
        background: linear-gradient(to right, #f8f9fa, #fff);
        border-bottom: 1px solid rgba(0,0,0,0.08);
    }

    .form-control {
        border: 1px solid #e1e5e9;
        border-radius: 8px;
        padding: 0.75rem 1rem;
        font-size: 0.95rem;
        transition: all 0.3s ease;
    }

    .form-control:focus {
        border-color: #4361ee;
        box-shadow: 0 0 0 4px rgba(67, 97, 238, 0.15);
        transform: translateY(-1px);
    }

    .input-group-text {
        background-color: #f8f9fa;
        border: 1px solid #e1e5e9;
        border-right: none;
        transition: all 0.3s ease;
    }

    .form-control.border-start-0 {
        border-left: none;
    }

    .form-control.border-start-0:focus {
        border-left: none;
    }

    .icon-wrapper {
        transition: transform 0.3s ease;
    }

    .icon-wrapper:hover {
        transform: scale(1.1);
    }

    .time-section {
        background: linear-gradient(to bottom, #ffffff, #fafbfe);
        padding: 1.5rem;
        border-radius: 10px;
        border: 1px solid rgba(0,0,0,0.05);
    }

    .btn-primary {
        background: var(--primary-gradient);
        border: none;
        padding: 0.75rem 2rem;
        border-radius: 8px;
        font-weight: 600;
        letter-spacing: 0.5px;
        transition: all 0.3s ease;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(67, 97, 238, 0.3);
    }

    .btn-outline-secondary {
        border-radius: 8px;
        padding: 0.75rem 1.5rem;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .btn-outline-secondary:hover {
        transform: translateY(-2px);
    }

    .info-box {
        transition: all 0.3s ease;
    }

    .info-box:hover {
        transform: translateX(5px);
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    }

    .alert {
        border-radius: 10px;
        border: none;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    }

    .badge {
        font-weight: 500;
        letter-spacing: 0.5px;
    }

    .sticky-bottom {
        backdrop-filter: blur(10px);
        background: rgba(255, 255, 255, 0.95);
    }

    /* Custom scrollbar */
    ::-webkit-scrollbar {
        width: 8px;
    }

    ::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 4px;
    }

    ::-webkit-scrollbar-thumb {
        background: linear-gradient(135deg, #4361ee 0%, #3a0ca3 100%);
        border-radius: 4px;
    }

    ::-webkit-scrollbar-thumb:hover {
        background: linear-gradient(135deg, #3a56d4 0%, #2d0b8a 100%);
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        .card-header .d-flex {
            flex-direction: column;
            text-align: center;
        }
        
        .icon-wrapper {
            margin: 0 auto 1rem auto;
        }
        
        .sticky-bottom .d-flex {
            flex-direction: column;
            gap: 1rem;
            text-align: center;
        }
        
        .sticky-bottom .d-flex > div:first-child {
            order: 2;
        }
        
        .sticky-bottom .d-flex > div:last-child {
            order: 1;
        }
    }
</style>

<!-- JavaScript for enhanced UI -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('configForm');
        const submitBtn = document.getElementById('submitBtn');
        
        // FUNGSI BARU: Membatasi input koordinat hanya angka, titik, dan minus
        // Ini mencegah user memasukkan huruf, namun tetap mengizinkan titik
        window.isNumberKey = function(evt) {
            var charCode = (evt.which) ? evt.which : evt.keyCode;
            if (charCode > 31 && (charCode < 48 || charCode > 57) && charCode !== 46 && charCode !== 45) {
                return false;
            }
            return true;
        }
        
        // Form validation on submit
        form.addEventListener('submit', function(e) {
            let isValid = true;
            
            // Validasi latitude (Input Text)
            const latInput = document.getElementById('office_latitude').value;
            // Ganti koma ke titik jika ada, lalu parse
            const lat = parseFloat(latInput.replace(',', '.'));
            
            if (isNaN(lat) || lat < -90 || lat > 90) {
                e.preventDefault();
                showToast('error', 'Latitude harus angka antara -90 dan 90');
                document.getElementById('office_latitude').classList.add('is-invalid');
                isValid = false;
                return;
            } else {
                document.getElementById('office_latitude').classList.remove('is-invalid');
            }
            
            // Validasi longitude (Input Text)
            const lngInput = document.getElementById('office_longitude').value;
            const lng = parseFloat(lngInput.replace(',', '.'));
            
            if (isNaN(lng) || lng < -180 || lng > 180) {
                e.preventDefault();
                showToast('error', 'Longitude harus angka antara -180 dan 180');
                document.getElementById('office_longitude').classList.add('is-invalid');
                isValid = false;
                return;
            } else {
                document.getElementById('office_longitude').classList.remove('is-invalid');
            }
            
            // Validasi radius
            const radius = parseFloat(document.getElementById('radius').value);
            // Validasi max 2000
            if (isNaN(radius) || radius < 1 || radius > 2000) {
                e.preventDefault();
                showToast('error', 'Radius harus antara 1 dan 2000 m');
                isValid = false;
                return;
            }
            
            // Validasi potongan gaji keterlambatan
            const late1_30 = parseInt(document.getElementById('late_1_30_minutes').value);
            const late31_60 = parseInt(document.getElementById('late_31_60_minutes').value);
            const late61_90 = parseInt(document.getElementById('late_61_90_minutes').value);
            const lateOver90 = parseInt(document.getElementById('late_over_90_minutes').value);
            const earlyCheckout = parseInt(document.getElementById('early_checkout_percentage').value);
            
            // Cek apakah input kosong
            if (isNaN(late1_30) || isNaN(late31_60) || isNaN(late61_90) || isNaN(lateOver90) || isNaN(earlyCheckout)) {
                e.preventDefault();
                showToast('error', 'Semua persentase potongan harus diisi');
                isValid = false;
                return;
            }
            
            // Cek range
            if (late1_30 < 0 || late1_30 > 100 || 
                late31_60 < 0 || late31_60 > 100 || 
                late61_90 < 0 || late61_90 > 100 || 
                lateOver90 < 0 || lateOver90 > 100 || 
                earlyCheckout < 0 || earlyCheckout > 100) {
                e.preventDefault();
                showToast('error', 'Semua persentase potongan harus antara 0 dan 100');
                isValid = false;
                return;
            }
            
            // Validasi waktu
            const checkInStart = document.getElementById('check_in_start_time').value;
            const checkInEnd = document.getElementById('check_in_end_time').value;
            const lateThreshold = document.getElementById('late_threshold_time').value;
            const checkOutStart = document.getElementById('check_out_start_time').value;
            const checkOutEnd = document.getElementById('check_out_end_time').value;
            
            if (!checkInStart || !checkInEnd || !lateThreshold || !checkOutStart || !checkOutEnd) {
                e.preventDefault();
                showToast('error', 'Semua waktu harus diisi');
                isValid = false;
                return;
            }
            
            // Validasi waktu masuk
            if (checkInStart >= checkInEnd) {
                e.preventDefault();
                showToast('error', 'Waktu selesai absen masuk harus setelah waktu mulai');
                isValid = false;
                return;
            }
            
            // Validasi waktu pulang
            if (checkOutStart >= checkOutEnd) {
                e.preventDefault();
                showToast('error', 'Waktu selesai absen pulang harus setelah waktu mulai');
                isValid = false;
                return;
            }
            
            // Validasi batas terlambat harus antara waktu mulai dan selesai
            if (lateThreshold <= checkInStart || lateThreshold >= checkInEnd) {
                e.preventDefault();
                showToast('error', 'Batas waktu terlambat harus berada di antara waktu mulai dan selesai absen masuk');
                isValid = false;
                return;
            }
            
            // Jika semua valid, tampilkan loading
            if (isValid) {
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Menyimpan...';
                submitBtn.disabled = true;
            }
        });
        
        // Toast notification function
        function showToast(type, message) {
            // Hapus toast sebelumnya jika ada
            const existingToasts = document.querySelectorAll('.toast');
            existingToasts.forEach(toast => {
                toast.remove();
            });
            
            const toast = document.createElement('div');
            toast.className = `toast align-items-center text-white bg-${type} border-0 position-fixed top-0 end-0 m-4`;
            toast.style.zIndex = '1056';
            toast.setAttribute('role', 'alert');
            toast.setAttribute('aria-live', 'assertive');
            toast.setAttribute('aria-atomic', 'true');
            
            toast.innerHTML = `
                <div class="d-flex">
                    <div class="toast-body d-flex align-items-center">
                        <i class="fas fa-${type === 'error' ? 'exclamation-circle' : 'check-circle'} me-2 fa-lg"></i>
                        <span class="me-3">${message}</span>
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
            `;
            
            document.body.appendChild(toast);
            
            const bsToast = new bootstrap.Toast(toast, {
                autohide: true,
                delay: 5000
            });
            bsToast.show();
            
            toast.addEventListener('hidden.bs.toast', function() {
                document.body.removeChild(toast);
            });
        }
        
        // Validasi real-time untuk semua input persentase
        const percentageInputs = [
            'late_1_30_minutes',
            'late_31_60_minutes', 
            'late_61_90_minutes',
            'late_over_90_minutes',
            'early_checkout_percentage'
        ];
        
        percentageInputs.forEach(inputId => {
            const input = document.getElementById(inputId);
            input.addEventListener('input', function() {
                const value = this.value.trim();
                const feedbackElement = this.parentNode.querySelector('.invalid-feedback') || 
                                     document.querySelector(`.invalid-feedback[for="${inputId}"]`);
                
                if (value === '') {
                    this.classList.remove('is-invalid');
                    this.classList.remove('is-valid');
                    if (feedbackElement) {
                        feedbackElement.style.display = 'none';
                    }
                    return;
                }
                
                const numValue = parseInt(value);
                
                if (isNaN(numValue)) {
                    this.classList.add('is-invalid');
                    this.classList.remove('is-valid');
                    if (feedbackElement) {
                        feedbackElement.textContent = 'Harus berupa angka';
                        feedbackElement.style.display = 'block';
                    }
                } else if (numValue < 0 || numValue > 100) {
                    this.classList.add('is-invalid');
                    this.classList.remove('is-valid');
                    if (feedbackElement) {
                        feedbackElement.textContent = 'Harus antara 0 dan 100';
                        feedbackElement.style.display = 'block';
                    }
                } else {
                    this.classList.remove('is-invalid');
                    this.classList.add('is-valid');
                    if (feedbackElement) {
                        feedbackElement.style.display = 'none';
                    }
                }
            });
        });
        
        // Validasi real-time untuk latitude dan longitude
        const validateNumberInput = (inputId, min, max, decimal) => {
            const input = document.getElementById(inputId);
            
            // PENTING: Skip formatting untuk Latitude dan Longitude
            // Agar input text tidak berubah format saat blur
            if (inputId === 'office_latitude' || inputId === 'office_longitude') {
                return; 
            }
            
            input.addEventListener('blur', function() {
                const value = parseFloat(this.value);
                if (!isNaN(value)) {
                    if (decimal) {
                        this.value = value.toFixed(6);
                    }
                    
                    if (value < min || value > max) {
                        this.classList.add('is-invalid');
                        this.classList.remove('is-valid');
                    } else {
                        this.classList.remove('is-invalid');
                        this.classList.add('is-valid');
                    }
                }
            });
        };
        
        // Panggil helper (Lat/Lng akan diskip otomatis oleh logika di atas)
        validateNumberInput('office_latitude', -90, 90, true);
        validateNumberInput('office_longitude', -180, 180, true);
        validateNumberInput('radius', 1, 2000, false);
        
        // Validasi waktu
        const timeInputs = document.querySelectorAll('input[type="time"]');
        timeInputs.forEach(input => {
            input.addEventListener('change', function() {
                const value = this.value;
                if (!value) {
                    this.classList.remove('is-invalid');
                    this.classList.remove('is-valid');
                    return;
                }
                
                const [hours, minutes] = value.split(':').map(Number);
                
                if (hours < 0 || hours > 23 || minutes < 0 || minutes > 59) {
                    this.classList.add('is-invalid');
                    this.classList.remove('is-valid');
                } else {
                    this.classList.remove('is-invalid');
                    this.classList.add('is-valid');
                }
                
                // Validasi hubungan antar waktu
                validateTimeRelations();
            });
        });
        
        function validateTimeRelations() {
            const checkInStart = document.getElementById('check_in_start_time').value;
            const checkInEnd = document.getElementById('check_in_end_time').value;
            const lateThreshold = document.getElementById('late_threshold_time').value;
            const checkOutStart = document.getElementById('check_out_start_time').value;
            const checkOutEnd = document.getElementById('check_out_end_time').value;
            
            if (checkInStart && checkInEnd) {
                const startElem = document.getElementById('check_in_start_time');
                const endElem = document.getElementById('check_in_end_time');
                
                if (checkInStart >= checkInEnd) {
                    endElem.classList.add('is-invalid');
                    startElem.classList.remove('is-valid');
                } else {
                    endElem.classList.remove('is-invalid');
                    startElem.classList.add('is-valid');
                    endElem.classList.add('is-valid');
                }
            }
            
            if (checkOutStart && checkOutEnd) {
                const startElem = document.getElementById('check_out_start_time');
                const endElem = document.getElementById('check_out_end_time');
                
                if (checkOutStart >= checkOutEnd) {
                    endElem.classList.add('is-invalid');
                    startElem.classList.remove('is-valid');
                } else {
                    endElem.classList.remove('is-invalid');
                    startElem.classList.add('is-valid');
                    endElem.classList.add('is-valid');
                }
            }
            
            if (checkInStart && lateThreshold && checkInEnd) {
                const thresholdElem = document.getElementById('late_threshold_time');
                
                if (lateThreshold <= checkInStart || lateThreshold >= checkInEnd) {
                    thresholdElem.classList.add('is-invalid');
                } else {
                    thresholdElem.classList.remove('is-invalid');
                    thresholdElem.classList.add('is-valid');
                }
            }
        }
        
        // Reset form validation saat tombol reset ditekan
        document.querySelector('button[type="reset"]').addEventListener('click', function() {
            const formInputs = form.querySelectorAll('.form-control');
            formInputs.forEach(input => {
                input.classList.remove('is-invalid', 'is-valid');
            });
            
            // Reset tombol submit
            submitBtn.innerHTML = '<i class="fas fa-save me-2"></i> Simpan Konfigurasi';
            submitBtn.disabled = false;
            
            // Hapus semua toast
            document.querySelectorAll('.toast').forEach(toast => {
                toast.remove();
            });
        });
        
        // Initialize time validation
        validateTimeRelations();
    });
</script>
@endsection