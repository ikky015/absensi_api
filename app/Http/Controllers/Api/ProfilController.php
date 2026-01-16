<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Bapenda\Attendance;
use App\Models\Bapenda\Karyawan;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\SalaryDeduction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProfilController extends Controller
{
    public function getProfile() {
        try {
            $user = Auth::user();
            $karyawan = Karyawan::where('user_id', $user->id)->first();
            
            // Get recent attendances (last 7 days)
            $recentAttendances = Attendance::where('user_id', $user->id)
                ->latest()
                ->take(7)
                ->get()
                ->map(function($attendance) {
                    return [
                        'id' => (int) $attendance->id,
                        'date' => Carbon::parse($attendance->date)->format('Y-m-d'),
                        'day' => Carbon::parse($attendance->date)->translatedFormat('l'),
                        'check_in' => $attendance->check_in,
                        'check_out' => $attendance->check_out,
                        'status' => $attendance->status,
                    ];
                });
            
            // Calculate total deductions
            $totalDeductions = 0;
            $netSalary = 0;
            
            if ($karyawan) {
                $totalDeductions = SalaryDeduction::where('user_id', $user->id)
                    ->where('status', 'active')
                    ->sum('amount');
                    
                $netSalary = $user->salary - $totalDeductions;
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'user' => [
                        'id' => (int) $user->id,
                        'name' => (string) $user->name,
                        'nip' => (string) $user->nip,
                        'email' => (string) $user->email,
                        'position' => (string) $user->position,
                        'department' => (string) $user->department,
                        'pangkat' => (string) $user->pangkat,
                        'salary' => (float) $user->salary,
                        'join_date' => (string) $user->join_date,
                    ],
                    'karyawan' => $karyawan ? [
                        'id' => (int) $karyawan->id,
                        'nama' => (string) $karyawan->nama,
                        'alamat' => (string) $karyawan->alamat,
                        'jenis_kelamin' => (string) $karyawan->jenis_kelamin,
                        'no_hp' => (string) $karyawan->no_hp,
                        'email' => (string) $karyawan->email,
                        'profile_picture' => $karyawan->profile_picture 
                            ? url('storage/' . $karyawan->profile_picture)
                            : null,
                    ] : null,
                    'total_deductions' => (float) $totalDeductions,
                    'net_salary' => (float) $netSalary,
                    'recent_attendances' => $recentAttendances->toArray(),
                    'has_profile' => (bool) ($karyawan !== null),
                ]
            ]);
        } catch (\Exception $e) {
            Log::error('Get profile error: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            return response()->json([
                'success' => false,
                'message' => 'Failed to load profile data',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function checkProfile() {
        try {
            $user = Auth::user();
            $karyawan = Karyawan::where('user_id', $user->id)->first();
            
            return response()->json([
                'success' => true,
                'has_profile' => (bool) ($karyawan !== null),
                'karyawan_id' => $karyawan ? (int) $karyawan->id : null
            ]);
        } catch (\Exception $e) {
            Log::error('Check profile error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to check profile'
            ], 500);
        }
    }

    public function store(Request $request) {
        try {
            $user = Auth::user();
            
            // Check if profile already exists
            $existingKaryawan = Karyawan::where('user_id', $user->id)->first();
            if ($existingKaryawan) {
                return response()->json([
                    'success' => false,
                    'message' => 'Profil sudah ada'
                ], 400);
            }

            $request->validate([
                'nama' => 'required|string|max:255',
                'alamat' => 'required',
                'jenis_kelamin' => 'required',
                'no_hp' => 'required|unique:karyawans|regex:/^[0-9]+$/',
                'email' => 'required|email|unique:karyawans',
                'profile_picture' => 'nullable|string'
            ], [                
                'no_hp.regex' => 'Nomor HP hanya boleh berisi angka.'
            ]);

            $data = [
                'user_id' => $user->id,
                'nama' => $request->nama,
                'nip' => $user->nip,
                'jabatan' => $user->position,
                'pangkat' => $user->pangkat,
                'alamat' => $request->alamat,
                'jenis_kelamin' => $request->jenis_kelamin,
                'no_hp' => $request->no_hp,
                'email' => $request->email,
                'kantor' => $user->department,
            ];

            // Handle base64 image if provided
            if ($request->has('profile_picture') && $request->profile_picture) {
                $imageData = $request->profile_picture;
                if (preg_match('/^data:image\/(\w+);base64,/', $imageData)) {
                    $imageData = preg_replace('/^data:image\/\w+;base64,/', '', $imageData);
                    $imageData = str_replace(' ', '+', $imageData);
                    $imageName = 'karyawan_' . Str::random(10) . '_' . time() . '.jpg';
                    Storage::disk('public')->put("karyawan/{$imageName}", base64_decode($imageData));
                    $data['profile_picture'] = "karyawan/{$imageName}";
                }
            }

            $karyawan = Karyawan::create($data);

            return response()->json([
                'success' => true,
                'message' => 'Profil berhasil dilengkapi!',
                'karyawan_id' => (int) $karyawan->id
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Store profile error: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan profil',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request, $id) {
        try {
            $karyawan = Karyawan::findOrFail($id);
            $user = Auth::user();

            // Verify ownership
            if ($karyawan->user_id !== $user->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Akses ditolak'
                ], 403);
            }

            $request->validate([
                'nama' => 'required|string|max:255',
                'alamat' => 'required',
                'jenis_kelamin' => 'required',
                'no_hp' => 'required',
                'email' => 'required|email',
            ]);

            $data = $request->only([
                'nama', 'alamat', 'jenis_kelamin', 'no_hp', 'email'
            ]);

            // Add data from user
            $data['nip'] = $user->nip;
            $data['jabatan'] = $user->position;
            $data['kantor'] = $user->department;
            $data['pangkat'] = $user->pangkat;

            // Handle image update
            if ($request->has('profile_picture') && $request->profile_picture) {
                $imageData = $request->profile_picture;
                if (preg_match('/^data:image\/(\w+);base64,/', $imageData)) {
                    // Delete old image if exists
                    if ($karyawan->profile_picture) {
                        Storage::disk('public')->delete($karyawan->profile_picture);
                    }
                    
                    $imageData = preg_replace('/^data:image\/\w+;base64,/', '', $imageData);
                    $imageData = str_replace(' ', '+', $imageData);
                    $imageName = 'karyawan_' . Str::random(10) . '_' . time() . '.jpg';
                    Storage::disk('public')->put("karyawan/{$imageName}", base64_decode($imageData));
                    $data['profile_picture'] = "karyawan/{$imageName}";
                }
            }

            $karyawan->update($data);

            return response()->json([
                'success' => true,
                'message' => 'Data berhasil diperbarui',
                'profile_picture' => $karyawan->profile_picture 
                    ? (string) asset('storage/' . $karyawan->profile_picture)
                    : null
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Update profile error: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui data',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function uploadImage(Request $request) {
        try {
            $request->validate([
                'image' => 'required|string'
            ]);

            $imageData = $request->image;
            if (preg_match('/^data:image\/(\w+);base64,/', $imageData)) {
                $imageData = preg_replace('/^data:image\/\w+;base64,/', '', $imageData);
                $imageData = str_replace(' ', '+', $imageData);
                $imageName = 'temp_' . Str::random(10) . '_' . time() . '.jpg';
                Storage::disk('public')->put("temp/{$imageName}", base64_decode($imageData));
                
                return response()->json([
                    'success' => true,
                    'image_url' => asset('storage/temp/' . $imageName)
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Format gambar tidak valid'
            ], 400);
        } catch (\Exception $e) {
            Log::error('Upload image error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengupload gambar',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}