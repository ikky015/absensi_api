<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Bapenda\Karyawan;
use App\Models\Bapenda\Attendance;
use App\Models\Bapenda\Pengajuan;
use App\Models\SalaryDeduction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class TambahKaryawanController extends Controller
{
    public function index()
    {
        $karyawan = User::orderBy('created_at', 'desc')->get();
        $totalSalary = $karyawan->sum('salary');
        
        return view('admin.karyawan.index', compact('karyawan', 'totalSalary'));
    }

    public function createform()
    {
        return view('admin.karyawan.create');
    }

    public function create(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:100',
            'nip'      => 'required|string|unique:users,nip|max:20',
            'password' => 'required|confirmed|min:6',
            'salary'   => 'required|numeric|min:0',
            'pangkat'  => 'nullable|string|max:50',
            'position' => 'nullable|string|max:100',
            'department' => 'nullable|string|max:100',
            'join_date' => 'nullable|date',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'nip'      => $request->nip,
            'password' => Hash::make($request->password),
            'salary'   => $request->salary,
            'pangkat'  => $request->pangkat,
            'employee_id' => $this->generateEmployeeId(),
            'position' => $request->position,
            'department' => $request->department,
            'join_date' => $request->join_date,
        ]);

        return redirect()->route('akun.karyawan.index')->with('success', 'Karyawan berhasil ditambahkan!');
    }

 public function edit($id)
    {
        $karyawan = User::findOrFail($id);
        return view('admin.karyawan.edit', compact('karyawan'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'nip' => 'required|string|max:20|unique:users,nip,' . $id,
            'pangkat' => 'nullable|string|max:50',
            'salary' => 'required|numeric|min:0',
            'position' => 'nullable|string|max:100',
            'department' => 'nullable|string|max:100',
            'join_date' => 'nullable|date',
            'password' => 'nullable|confirmed|min:6',
        ]);

        $karyawan = User::findOrFail($id);
        $updateData = [
            'name' => $request->name,
            'nip' => $request->nip,
            'pangkat' => $request->pangkat,
            'salary' => $request->salary,
            'position' => $request->position,
            'department' => $request->department,
            'join_date' => $request->join_date,
        ];

        // Jika password diisi, update password
        if ($request->filled('password')) {
            $updateData['password'] = Hash::make($request->password);
        }

        $karyawan->update($updateData);

        return redirect()->route('akun.karyawan.index')->with('success', 'Data karyawan berhasil diperbarui!');
    }

public function destroy($id) // Ubah parameter dari model binding ke ID
{
    try {
        Log::info('Starting deletion of user and related data', [
            'user_id' => $id
        ]);

        // 1. Ambil user berdasarkan ID
        $user = User::findOrFail($id);
        
        // 2. Hapus data terkait dengan urutan yang tepat
        // a. Hapus salary deductions terlebih dahulu
        if (\Schema::hasTable('salary_deductions')) {
            SalaryDeduction::where('user_id', $user->id)->delete();
            Log::info('Deleted salary deductions');
        }

        // b. Hapus attendances dengan foto
        $attendances = Attendance::where('user_id', $user->id)->get();
        foreach ($attendances as $attendance) {
            // Hapus foto check-in
            if ($attendance->check_in_photo) {
                $checkInPath = 'public/attendance_photos/' . $attendance->check_in_photo;
                if (Storage::exists($checkInPath)) {
                    Storage::delete($checkInPath);
                }
            }
            
            // Hapus foto check-out
            if ($attendance->check_out_photo) {
                $checkOutPath = 'public/attendance_photos/' . $attendance->check_out_photo;
                if (Storage::exists($checkOutPath)) {
                    Storage::delete($checkOutPath);
                }
            }
        }
        Attendance::where('user_id', $user->id)->delete();
        Log::info('Deleted ' . $attendances->count() . ' attendance records');

        // c. Hapus pengajuans dengan lampiran
        $pengajuans = Pengajuan::where('user_id', $user->id)->get();
        foreach ($pengajuans as $pengajuan) {
            if ($pengajuan->lampiran) {
                $lampiranPath = 'public/pengajuan_lampiran/' . $pengajuan->lampiran;
                if (Storage::exists($lampiranPath)) {
                    Storage::delete($lampiranPath);
                }
            }
        }
        Pengajuan::where('user_id', $user->id)->delete();
        Log::info('Deleted ' . $pengajuans->count() . ' pengajuan records');

        // d. Hapus data karyawan (profile picture)
        $karyawan = Karyawan::where('user_id', $user->id)->first();
        if ($karyawan && $karyawan->profile_picture) {
            // Normalize path
            $profilePath = $karyawan->profile_picture;
            if (strpos($profilePath, 'storage/') === 0) {
                $profilePath = 'public/' . substr($profilePath, 8);
            }
            
            if (Storage::exists($profilePath)) {
                Storage::delete($profilePath);
            }
            
            $karyawan->delete();
            Log::info('Deleted karyawan data');
        } elseif ($karyawan) {
            $karyawan->delete();
        }

        // e. Hapus user terakhir
        $user->delete();
        Log::info('User deleted successfully');

        return redirect()->route('akun.karyawan.index')->with('success', 'Akun karyawan dan semua data terkait berhasil dihapus!');
        
    } catch (\Exception $e) {
        Log::error('Error deleting user and related data: ' . $e->getMessage(), [
            'user_id' => $id,
            'trace' => $e->getTraceAsString()
        ]);
        
        return redirect()->back()->with('error', 'Gagal menghapus karyawan: ' . $e->getMessage());
    }
}

    private function generateEmployeeId()
    {
        $prefix = 'EMP';
        $year = date('Y');
        $month = date('m');
        
        do {
            $random = strtoupper(Str::random(4));
            $employeeId = "{$prefix}{$year}{$month}{$random}";
        } while (User::where('employee_id', $employeeId)->exists());

        return $employeeId;
    }
}