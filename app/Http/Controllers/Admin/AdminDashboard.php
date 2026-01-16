<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bapenda\Karyawan;
use App\Models\Bapenda\Attendance;
use App\Models\Bapenda\Pengajuan;
use App\Models\Admin;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class AdminDashboard extends Controller
{
    public function index()
    {       
        $admin = Auth::guard('admin')->user();
        $karyawans = Karyawan::latest()->paginate(10);
        $totalKaryawan = Karyawan::count();

        $today = Carbon::today();
        $kehadiranHariIni = Attendance::whereDate('created_at', $today)->count();
        $totalPengajuanPending = Pengajuan::where('status', 'ditunda')->count();
        $pengajuanPendingList = Pengajuan::with(['user', 'karyawan'])
                                    ->where('status', 'ditunda')
                                    ->latest()
                                    ->take(10)
                                    ->get();
        $absensiTerbaru = Attendance::with('karyawan')
                            ->latest()
                            ->take(5)
                            ->get();

        return view('admin.index', compact(
            'karyawans',
            'totalKaryawan',
            'kehadiranHariIni',
            'totalPengajuanPending',
            'pengajuanPendingList',
            'absensiTerbaru',
            'admin'
        ));
    }
}
