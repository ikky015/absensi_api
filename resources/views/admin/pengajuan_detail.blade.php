@extends('layoutadmin.app')

@section('content')
@php
    $pageTitle = 'Detail Pengajuan';
@endphp
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">        
        <a href="{{ route('admin.pengajuan') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <div class="row align-items-start"> {{-- Added align-items-start for better vertical alignment --}}
                <div class="col-md-4 text-center mb-4 mb-md-0 border-end pe-md-4"> {{-- Added border-end for visual separation --}}
                    <h5 class="text-muted mb-3"><i class="bi bi-person-fill me-2"></i>Informasi Pegawai</h5>
                    @if ($pengajuan->karyawan && $pengajuan->karyawan->profile_picture)
                        <img src="{{ asset('storage/' . $pengajuan->karyawan->profile_picture) }}"
                             alt="Foto Profil"
                             class="img-fluid rounded-circle border border-3 border-primary mb-3"
                             style="width: 150px; height: 150px; object-fit: cover;">
                    @else
                        <div class="bg-light rounded-circle d-flex align-items-center justify-content-center mx-auto border border-3 border-secondary mb-3" style="width: 150px; height: 150px;">
                            <i class="bi bi-person-circle text-muted" style="font-size: 4rem;"></i>
                        </div>
                    @endif
                    <h4 class="mb-1 text-dark">{{ $pengajuan->karyawan->nama ?? $pengajuan->user->name }}</h4>
                    <p class="text-secondary">{{ $pengajuan->user->nip ?? 'NIP Tidak Tersedia' }}</p>
                    <p class="text-muted small">
                        <i class="bi bi-tags-fill me-1"></i> Jenis Pengajuan: <span class="fw-bold text-dark">{{ $pengajuan->jenis }}</span>
                    </p>
                </div>

                <div class="col-md-8 ps-md-4"> {{-- Adjusted padding for alignment --}}
                    <h5 class="text-muted mb-4"><i class="bi bi-file-earmark-bar-graph-fill me-2"></i>Detail Pengajuan</h5>
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-bold text-secondary"><i class="bi bi-calendar-check me-2"></i>Tanggal Pengajuan:</label>
                            <p class="form-control-plaintext text-dark">{{ \Carbon\Carbon::parse($pengajuan->tanggal_pengajuan)->format('d M Y H:i') }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-secondary"><i class="bi bi-calendar-range me-2"></i>Tanggal Mulai:</label>
                            <p class="form-control-plaintext text-dark">{{ \Carbon\Carbon::parse($pengajuan->tanggal_awal)->format('d M Y') }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-secondary"><i class="bi bi-calendar-range-fill me-2"></i>Tanggal Selesai:</label>
                            <p class="form-control-plaintext text-dark">{{ \Carbon\Carbon::parse($pengajuan->tanggal_akhir)->format('d M Y') }}</p>
                        </div>
<div class="col-12">
    <label class="form-label fw-bold text-secondary"><i class="bi bi-info-circle-fill me-2"></i>Keterangan:</label>
    {{-- Reduced padding from p-3 to p-2 and added small text class --}}
    <div class="p-2 bg-light border rounded text-dark small">
        {{ $pengajuan->alasan }}
    </div>
</div>
                        <div class="col-12">
                            <label class="form-label fw-bold text-secondary"><i class="bi bi-paperclip me-2"></i>Lampiran:</label>
                            @if ($pengajuan->lampiran)
                                <a href="{{ asset('storage/' . $pengajuan->lampiran) }}" target="_blank" class="btn btn-outline-info btn-sm mt-1">
                                    <i class="bi bi-box-arrow-up-right me-1"></i> Lihat Lampiran
                                </a>
                                <small class="d-block text-muted mt-1">{{ $pengajuan->lampiran }}</small>
                            @else
                                <p class="form-control-plaintext text-muted">Tidak ada lampiran</p>
                            @endif
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold text-secondary"><i class="bi bi-bar-chart-fill me-2"></i>Status:</label>
                            <p class="form-control-plaintext">
                                <span class="badge py-2 px-3 fs-6
                                    @if($pengajuan->status == 'diterima') bg-success text-white
                                    @elseif($pengajuan->status == 'ditolak') bg-danger text-white
                                    @else bg-warning text-dark
                                    @endif">
                                    {{ ucfirst($pengajuan->status) }}
                                </span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <hr class="my-4">

            <div class="d-flex justify-content-end gap-2">
                @if ($pengajuan->status == 'ditunda')
                    <form action="{{ route('admin.pengajuan.updateStatus', $pengajuan->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="diterima">
                        <button type="submit" class="btn btn-success ">
                            <i class="bi bi-check-circle me-2"></i>Terima Pengajuan
                        </button>
                    </form>

                    <form action="{{ route('admin.pengajuan.updateStatus', $pengajuan->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="ditolak">
                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-x-circle me-2"></i>Tolak Pengajuan
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection