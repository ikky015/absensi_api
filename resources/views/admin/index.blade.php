@extends('layoutadmin.app')

@section('content')
@php
    $pageTitle = 'Dashboard';
@endphp
<div class="container py-4">

<div class="row mb-4">
    {{-- Statistik Total Karyawan --}}
    <div class="col-md-4 mb-3">
        <div class="stat-card primary">
            <i class="fas fa-users icon-large"></i>
            <div class="card-content">
                <h5>Total Pegawai</h5>
                <h3>{{ $totalKaryawan }}</h3>
            </div>
        </div>
    </div>

    {{-- Statistik Hadir Hari Ini --}}
    <div class="col-md-4 mb-3">
        <div class="stat-card success">
            <i class="fas fa-user-check icon-large"></i>
            <div class="card-content">
                <h5>Hadir Hari Ini</h5>
                <h3>{{ $kehadiranHariIni }}</h3>
            </div>
        </div>
    </div>

    {{-- Statistik Pengajuan Pending --}}
    <div class="col-md-4 mb-3">
        <div class="stat-card warning">
            <i class="fas fa-clock icon-large"></i>
            <div class="card-content">
                <h5>Pengajuan Pending</h5>
                <h3>{{ $totalPengajuanPending }}</h3>
            </div>
        </div>
    </div>
</div>

    {{-- Tabel Pengajuan Cuti Pending --}}
    <div class="card shadow-sm mb-4"> {{-- Tambah shadow-sm untuk efek bayangan --}}
        <div class="card-header text-white d-flex justify-content-between align-items-center" style="background-color: #2c3e50;"> {{-- Warna header dan tata letak --}}
            <span><i class="fas fa-exclamation-circle me-2"></i> Pengajuan Cuti Pending</span>
            {{-- Opsional: Tambahkan tombol aksi di sini, misalnya untuk melihat semua --}}
            <a href="{{ route('admin.pengajuan') }}" class="btn btn-sm btn-light">Lihat Semua <i class="fas fa-arrow-right ms-1"></i></a>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover mb-0"> {{-- Tambah table-striped untuk selang-seling warna baris --}}
                    <thead class="bg-light"> {{-- Ganti table-light dengan bg-light --}}
                        <tr>
                            <th class="text-center">No</th> {{-- Rata tengah --}}
                            <th>Nama</th>
                            <th>Jenis</th>
                            <th>Mulai</th>
                            <th>Selesai</th>
                            <th>Alasan</th>
                            <th class="text-center">Status</th>
                            {{-- Opsional: Tambah kolom Aksi jika ada --}}
                            {{-- <th class="text-center">Aksi</th> --}}
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pengajuanPendingList as $pengajuan)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td>{{ $pengajuan->karyawan->nama ?? '-' }}</td>
                            <td>{{ ucfirst($pengajuan->jenis) }}</td>
                            <td>{{ \Carbon\Carbon::parse($pengajuan->tanggal_mulai)->format('d M Y') }}</td>
                            <td>{{ \Carbon\Carbon::parse($pengajuan->tanggal_selesai)->format('d M Y') }}</td>
                            <td>{{ Str::limit($pengajuan->alasan, 50) }}</td> {{-- Batasi panjang alasan --}}
                            <td class="text-center">
                                <span class="badge bg-warning text-dark px-2 py-1 rounded-pill"> {{-- Tambah text-dark dan rounded-pill --}}
                                    {{ ucfirst($pengajuan->status) }}
                                </span>
                            </td>
                            {{-- Opsional: Tambah tombol aksi --}}
                            {{-- <td class="text-center">
                                <a href="{{ route('pengajuan.show', $pengajuan->id) }}" class="btn btn-sm btn-info me-1" title="Detail"><i class="fas fa-eye"></i></a>
                                <a href="{{ route('pengajuan.approve', $pengajuan->id) }}" class="btn btn-sm btn-success" title="Setujui"><i class="fas fa-check"></i></a>
                            </td> --}}
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-3">Tidak ada pengajuan pending saat ini.</td> {{-- Perbarui colspan --}}
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Tabel Absensi Terbaru --}}
    <div class="card shadow-sm"> {{-- Tambah shadow-sm --}}
        <div class="card-header text-white d-flex justify-content-between align-items-center" style="background-color: #2c3e50;"> {{-- Warna header --}}
            <span><i class="fas fa-history me-2"></i> Absensi Terbaru</span>
            {{-- Opsional: Tambahkan tombol aksi di sini --}}
            <a href="{{ route('admin.absensi') }}" class="btn btn-sm btn-light">Lihat Semua <i class="fas fa-arrow-right ms-1"></i></a>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="text-center">No</th>
                            <th>Nama</th>
                            <th>Waktu Masuk</th>
                            <th>Waktu Keluar</th>
                            <th class="text-center">Status absen masuk</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($absensiTerbaru as $absen)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td>{{ $absen->karyawan->nama ?? '-' }}</td>
                            <td>{{ \Carbon\Carbon::parse($absen->check_in_time)->format('H:i:s') }}</td>
                            <td>{{ $absen->check_out_time ? \Carbon\Carbon::parse($absen->check_out_time)->format('H:i:s') : '-' }}</td>
                            <td class="text-center">
                                @if ($absen->status == 'tepat waktu')
                                    <span class="badge bg-success px-2 py-1 rounded-pill">Tepat Waktu</span>
                                @elseif ($absen->status == 'terlambat')
                                    <span class="badge bg-danger px-2 py-1 rounded-pill">Terlambat</span>
                                @else
                                    <span class="badge bg-secondary px-2 py-1 rounded-pill">{{ ucfirst($absen->status) }}</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-3">Belum ada data absensi hari ini.</td> {{-- Perbarui colspan --}}
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection