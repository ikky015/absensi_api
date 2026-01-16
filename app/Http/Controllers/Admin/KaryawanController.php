<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bapenda\Karyawan;
use App\Models\Bapenda\Attendance;
use App\Models\Bapenda\Pengajuan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class KaryawanController extends Controller
{
    public function index(Request $request)
    {
        $admin = Auth::guard('admin')->user();
        $keyword = $request->query('search');

        $karyawan = Karyawan::with('user')
            ->when($keyword, function ($query) use ($keyword) {
                $query->where('nama', 'like', '%' . $keyword . '%')
                      ->orWhere('nip', 'like', '%' . $keyword . '%')
                      ->orWhere('pangkat', 'like', '%' . $keyword . '%')
                      ->orWhere('jabatan', 'like', '%' . $keyword . '%')
                      ->orWhereHas('user', function ($q) use ($keyword) {
                          $q->where('email', 'like', '%' . $keyword . '%')
                            ->orWhere('department', 'like', '%' . $keyword . '%')
                            ->orWhere('position', 'like', '%' . $keyword . '%')
                            ->orWhere('salary', 'like', '%' . $keyword . '%');
                      });
            })
            ->orderBy('nama')
            ->paginate(10);

        return view('admin.karyawan', compact('karyawan', 'keyword', 'admin'));
    }

    public function show(Karyawan $karyawan)
    {
        $admin = Auth::guard('admin')->user();
        $karyawan->load('user', 'attendances', 'pengajuans');
        
        // Hitung jumlah data untuk informasi
        $attendanceCount = $karyawan->attendances()->count();
        $pengajuanCount = $karyawan->pengajuans()->count();
        
        return view('admin.detail', compact('karyawan', 'admin', 'attendanceCount', 'pengajuanCount'));
    }

    public function destroy(Karyawan $karyawan)
    {
        try {
            DB::transaction(function () use ($karyawan) {
                // Dapatkan user_id terlebih dahulu
                $userId = $karyawan->user_id;
                
                // 1. Hapus semua attendance yang terkait dengan user ini
                Attendance::where('user_id', $userId)->delete();
                
                // 2. Hapus semua pengajuan yang terkait dengan user ini
                Pengajuan::where('user_id', $userId)->delete();
                
                // 3. Hapus foto profil karyawan jika ada
                if ($karyawan->profile_picture && Storage::exists(str_replace('storage/', 'public/', $karyawan->profile_picture))) {
                    Storage::delete(str_replace('storage/', 'public/', $karyawan->profile_picture));
                }
                
                // 4. Hapus record karyawan
                $karyawan->delete();
                
                // User TIDAK dihapus agar bisa digunakan untuk karyawan lain
            });

            return redirect()->route('karyawan.index')->with('success', 'Karyawan dan semua data terkait (absensi & pengajuan) berhasil dihapus!');
        } catch (\Exception $e) {
            Log::error('Error deleting karyawan: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal menghapus karyawan: ' . $e->getMessage());
        }
    }
}