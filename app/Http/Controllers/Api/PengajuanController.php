<?php

namespace App\Http\Controllers\Api;

use App\Models\Bapenda\Pengajuan;
use App\Models\User;
use App\Models\Bapenda\Karyawan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;

class PengajuanController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    // API Methods for Flutter
    public function indexApi()
    {
        try {
            $pengajuans = Pengajuan::where('user_id', Auth::id())
                ->orderBy('created_at', 'desc')
                ->get();
            
            return response()->json([
                'success' => true,
                'data' => $pengajuans
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to load pengajuan data',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function storeApi(Request $request)
    {
        try {
            $karyawan = Karyawan::where('user_id', Auth::id())->first();
            if (!$karyawan) {
                return response()->json([
                    'success' => false,
                    'message' => 'Silakan lengkapi data karyawan terlebih dahulu sebelum mengajukan cuti.'
                ], 400);
            }

            $request->validate([
                'jenis'            => 'required|string|max:255',
                'tanggal_mulai'    => 'required|date',
                'tanggal_selesai'  => 'required|date|after_or_equal:tanggal_mulai',
                'alasan'           => 'required|string',
                'lampiran'         => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            ]);

            $lampiranPath = null;

            if ($request->hasFile('lampiran')) {
                $file = $request->file('lampiran');
                $fileName = 'lampiran_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                Storage::disk('public')->putFileAs('lampiran_pengajuan', $file, $fileName);
                $lampiranPath = 'lampiran_pengajuan/' . $fileName;
            }

            $tanggalMulai = Carbon::parse($request->tanggal_mulai);
            $tanggalSelesai = Carbon::parse($request->tanggal_selesai);
            $durasi = $tanggalMulai->diffInDays($tanggalSelesai) + 1;

            $pengajuan = Pengajuan::create([
                'user_id'         => Auth::id(),
                'jenis'           => $request->jenis,
                'tanggal_mulai'   => $request->tanggal_mulai,
                'tanggal_selesai' => $request->tanggal_selesai,
                'alasan'          => $request->alasan,
                'lampiran'        => $lampiranPath,
                'durasi'          => $durasi,
                'status'          => 'ditunda',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Pengajuan cuti berhasil dikirim!',
                'data' => $pengajuan
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create pengajuan',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function destroyApi($id)
    {
        try {
            $pengajuan = Pengajuan::find($id);
            
            if (!$pengajuan) {
                return response()->json([
                    'success' => false,
                    'message' => 'Pengajuan tidak ditemukan'
                ], 404);
            }

            if ($pengajuan->user_id != Auth::id()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda tidak memiliki izin untuk menghapus pengajuan ini'
                ], 403);
            }

            if ($pengajuan->lampiran) {
                Storage::disk('public')->delete($pengajuan->lampiran);
            }

            $pengajuan->delete();

            return response()->json([
                'success' => true,
                'message' => 'Pengajuan cuti berhasil dihapus!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus pengajuan',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}