<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bapenda\Pengajuan;
use App\Models\Bapenda\Karyawan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class DaftarPengajuan extends Controller
{
    public function index(Request $request)
    {
        $karyawan = Karyawan::with('user');
        $pengajuan = Pengajuan::with(['user', 'karyawan'])
                               ->orderBy('created_at', 'desc')
                               ->paginate(10);
        $admin = Auth::guard('admin')->user();
        return view('admin.pengajuan', compact('pengajuan', 'karyawan', 'admin'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:diterima,ditolak',
        ]);

        $pengajuan = Pengajuan::findOrFail($id);
        $pengajuan->status = $request->status;
        $pengajuan->save();

        return redirect()->back()->with('success', 'Status pengajuan berhasil diperbarui.');
    }

    public function viewLampiran($filename)
    {
        if (!preg_match('/^[a-zA-Z0-9._-]+$/', $filename)) {
            abort(400, 'Nama file lampiran tidak valid.');
        }

        $path = 'pengajuan_lampiran/' . $filename;

        if (Storage::disk('public')->exists($path)) {
            return response()->file(Storage::disk('public')->path($path));
        }

        abort(404, 'Lampiran tidak ditemukan.');
    }

        public function detail($id)
    {
        $pengajuan = Pengajuan::with(['user', 'karyawan'])->findOrFail($id);
        $admin = Auth::guard('admin')->user();
        return view('admin.pengajuan_detail', compact('pengajuan', 'admin'));
    }

}
