<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Bapenda\Attendance;
use App\Models\Bapenda\Karyawan;
use App\Models\User;
use App\Models\SalaryDeduction;
use App\Models\AttendanceConfig;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Log;

class AttendanceController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function indexApi(Request $request)
    {
        try {
            $user = Auth::user();
            $todayAttendance = Attendance::where('user_id', $user->id)
                                         ->whereDate('check_in_time', Carbon::today())
                                         ->first();

            $attendances = Attendance::where('user_id', $user->id)
                ->orderBy('check_in_time', 'desc')
                ->take(10)
                ->get()
                ->map(function ($attendance) {
                    $checkIn = $attendance->check_in_time 
                        ? Carbon::parse($attendance->check_in_time) 
                        : null;
                    $checkOut = $attendance->check_out_time 
                        ? Carbon::parse($attendance->check_out_time) 
                        : null;
                    
                    return [
                        'id' => $attendance->id,
                        'date' => $checkIn ? $checkIn->format('d M Y') : null,
                        'check_in' => $checkIn ? $checkIn->format('H:i') : null,
                        'check_out' => $checkOut ? $checkOut->format('H:i') : null,
                        'check_in_photo' => $attendance->check_in_photo,
                        'check_out_photo' => $attendance->check_out_photo,
                        'check_in_latitude' => $attendance->check_in_latitude,
                        'check_in_longitude' => $attendance->check_in_longitude,
                        'check_out_latitude' => $attendance->check_out_latitude,
                        'check_out_longitude' => $attendance->check_out_longitude,
                        'check_in_location' => $attendance->check_in_location,
                        'check_out_location' => $attendance->check_out_location,
                        'status' => $attendance->status,
                    ];
                });
            
            $config = $this->getAttendanceConfig();
            
            if (!$config) {
                return response()->json([
                    'success' => false,
                    'message' => 'Konfigurasi absensi belum diatur',
                ], 400);
            }
            
            return response()->json([
                'success' => true,
                'data' => [
                    'today_attendance' => $todayAttendance ? [
                        'id' => $todayAttendance->id,
                        'check_in_time' => $todayAttendance->check_in_time,
                        'check_out_time' => $todayAttendance->check_out_time,
                        'has_checked_in' => !is_null($todayAttendance->check_in_time),
                        'has_checked_out' => !is_null($todayAttendance->check_out_time),
                        'status' => $todayAttendance->status,
                        'check_in_photo' => $todayAttendance->check_in_photo,
                        'check_out_photo' => $todayAttendance->check_out_photo,
                    ] : null,
                    'attendance_history' => $attendances,
                    'config' => $config,
                    'current_date' => Carbon::now()->format('d M Y H:i:s'),
                ],
            ]);
            
        } catch (\Exception $e) {
            Log::error('API Attendance Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage(),
            ], 500);
        }
    }
    
    public function checkInApi(Request $request)
    {
        try {
            $request->validate([
                'photo' => 'required|string',
                'latitude' => 'required|numeric',
                'longitude' => 'required|numeric',
            ]);
            
            $user = Auth::user();
            $karyawan = Karyawan::where('user_id', $user->id)->first();
            if (!$karyawan) {
                return response()->json([
                    'success' => false,
                    'message' => 'Lengkapi data diri terlebih dahulu sebelum absen.',
                ], 400);
            }

            $todayAttendance = Attendance::where('user_id', $user->id)
                                         ->whereDate('check_in_time', Carbon::today())
                                         ->first();
            
            if ($todayAttendance && $todayAttendance->check_in_time) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda sudah melakukan absensi masuk hari ini.',
                ], 400);
            }
            
            $config = $this->getAttendanceConfig();
            
            if (!$config) {
                return response()->json([
                    'success' => false,
                    'message' => 'Konfigurasi absensi belum diatur. Silakan hubungi administrator.',
                ], 400);
            }
            
            $now = Carbon::now();
            $checkInStart = Carbon::createFromTimeString($config['check_in_start_time']);
            $checkInEnd = Carbon::createFromTimeString($config['check_in_end_time']);
            $lateThreshold = Carbon::createFromTimeString($config['late_threshold_time']);
            if ($now->lt($checkInStart)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Absensi masuk belum dapat dilakukan. Mulai pukul ' . $checkInStart->format('H:i'),
                ], 400);
            }
            
            if ($now->gt($checkInEnd)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Absensi masuk sudah ditutup. Batas waktu pukul ' . $checkInEnd->format('H:i'),
                ], 400);
            }

            $photoBase64 = $request->photo;
            if (!str_starts_with($photoBase64, 'data:image/')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Format foto tidak valid.',
                ], 400);
            }

            try {
                preg_match('/^data:image\/(\w+);base64,/', $photoBase64, $matches);
                
                if (!$matches) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Format foto tidak valid.',
                    ], 400);
                }
                
                $imageType = strtolower($matches[1]);
                $allowedTypes = ['jpeg', 'jpg', 'png'];
                
                if (!in_array($imageType, $allowedTypes)) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Format foto harus JPEG atau PNG.',
                    ], 400);
                }
                
                $imageData = substr($photoBase64, strpos($photoBase64, ',') + 1);
                $decodedImage = base64_decode($imageData, true);
                
                if ($decodedImage === false) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Gagal decode foto. Silakan ambil foto ulang.',
                    ], 400);
                }
                $imageSize = strlen($decodedImage);
                $maxSize = 5 * 1024 * 1024;
                
                if ($imageSize > $maxSize) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Ukuran foto terlalu besar (max 5MB).',
                    ], 400);
                }
                
                $photoName = time() . '_' . $user->id . '_checkin.' . $imageType;
                $photoPath = 'attendance_photos/' . $photoName;
                $saved = Storage::disk('public')->put($photoPath, $decodedImage);
                
                if (!$saved) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Gagal menyimpan foto.',
                    ], 500);
                }
                
                if (!Storage::disk('public')->exists($photoPath)) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Foto gagal disimpan ke storage.',
                    ], 500);
                }
                
            } catch (\Exception $e) {
                Log::error('Photo processing error: ' . $e->getMessage());
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal memproses foto: ' . $e->getMessage(),
                ], 500);
            }
            
            $officeLat = $config['office_latitude'];
            $officeLng = $config['office_longitude'];
            // Nilai radius dari DB sekarang dalam Meter
            $radiusFromDb = $config['radius']; 
            
            if (!$this->isWithinRadius($request->latitude, $request->longitude, $officeLat, $officeLng, $radiusFromDb)) {
                Storage::disk('public')->delete($photoPath);
                return response()->json([
                    'success' => false,
                    'message' => 'Anda berada di luar area absensi (maks. ' . $radiusFromDb . ' meter dari kantor).',
                ], 400);
            }

            $status = 'Tepat Waktu';
            $deductionPercentage = 0;
            $isLate = false;
            $deductionAmount = 0;
            $minutesLate = 0;
            
            if ($now->gt($lateThreshold)) {
                $status = 'Terlambat';
                $isLate = true;
                
                $minutesLate = $now->diffInMinutes($lateThreshold);
                if ($minutesLate <= 30) {
                    $deductionPercentage = $config['late_1_30_minutes'];
                } elseif ($minutesLate <= 60) {
                    $deductionPercentage = $config['late_31_60_minutes'];
                } elseif ($minutesLate <= 90) {
                    $deductionPercentage = $config['late_61_90_minutes'];
                } else {
                    $deductionPercentage = $config['late_over_90_minutes'];
                }
            }
            
            DB::beginTransaction();
            try {
                $attendance = Attendance::create([
                    'user_id' => $user->id,
                    'check_in_time' => $now,
                    'check_in_photo' => $photoName,
                    'check_in_latitude' => $request->latitude,
                    'check_in_longitude' => $request->longitude,
                    'status' => $status,
                ]);
                
                if ($isLate && $user->salary > 0) {
                    if (Schema::hasTable('salary_deductions')) {
                        $deductionAmount = ($user->salary * $deductionPercentage) / 100;
                        
                        SalaryDeduction::create([
                            'user_id' => $user->id,
                            'attendance_id' => $attendance->id,
                            'amount' => $deductionAmount,
                            'percentage' => $deductionPercentage,
                            'reason' => 'Keterlambatan absensi masuk selama ' . $minutesLate . ' menit pada ' . $now->format('d/m/Y H:i:s'),
                            'deduction_date' => $now,
                            'status' => 'active',
                        ]);
                        
                        $this->sendLateNotification($user, $deductionAmount, $attendance, $deductionPercentage, $minutesLate);
                    }
                }
                
                DB::commit();
                
                $message = 'Absensi masuk berhasil! (' . $status . ')';
                if ($isLate) {
                    $message .= "\nPerhatian: Gaji Anda akan dipotong " . $deductionPercentage . "% (" . $minutesLate . " menit terlambat).";
                }
                
                return response()->json([
                    'success' => true,
                    'message' => $message,
                    'data' => [
                        'attendance_id' => $attendance->id,
                        'check_in_time' => $attendance->check_in_time,
                        'status' => $attendance->status,
                        'deduction_percentage' => $deductionPercentage,
                        'minutes_late' => $minutesLate,
                    ],
                ]);
                
            } catch (\Exception $e) {
                DB::rollBack();
                if (isset($photoPath)) {
                    Storage::disk('public')->delete($photoPath);
                }
                Log::error('Check-in API Error: ' . $e->getMessage());
                return response()->json([
                    'success' => false,
                    'message' => 'Terjadi kesalahan: ' . $e->getMessage(),
                ], 500);
            }
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal: ' . json_encode($e->errors()),
            ], 422);
        } catch (\Exception $e) {
            Log::error('Check-in API Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function checkOutApi(Request $request)
    {
        try {
            $request->validate([
                'photo' => 'required|string',
                'latitude' => 'required|numeric',
                'longitude' => 'required|numeric',
            ]);
            
            $user = Auth::user();
            $karyawan = Karyawan::where('user_id', $user->id)->first();
            if (!$karyawan) {
                return response()->json([
                    'success' => false,
                    'message' => 'Lengkapi data diri terlebih dahulu sebelum absen.',
                ], 400);
            }
            
            $now = Carbon::now();
            $config = $this->getAttendanceConfig();
            
            if (!$config) {
                return response()->json([
                    'success' => false,
                    'message' => 'Konfigurasi absensi belum diatur. Silakan hubungi administrator.',
                ], 400);
            }
            
            $checkOutStart = Carbon::createFromTimeString($config['check_out_start_time']);
            $todayAttendance = Attendance::where('user_id', $user->id)
                                         ->whereDate('check_in_time', Carbon::today())
                                         ->first();
            
            if (!$todayAttendance || !$todayAttendance->check_in_time) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda belum melakukan absensi masuk hari ini.',
                ], 400);
            }
            
            if ($todayAttendance->check_out_time) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda sudah melakukan absensi keluar hari ini.',
                ], 400);
            }
            
            $photoBase64 = $request->photo;

            if (!str_starts_with($photoBase64, 'data:image/')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Format foto tidak valid.',
                ], 400);
            }

            try {
                preg_match('/^data:image\/(\w+);base64,/', $photoBase64, $matches);
                
                if (!$matches) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Format foto tidak valid.',
                    ], 400);
                }
                
                $imageType = strtolower($matches[1]);
                $allowedTypes = ['jpeg', 'jpg', 'png'];
                
                if (!in_array($imageType, $allowedTypes)) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Format foto harus JPEG atau PNG.',
                    ], 400);
                }
                
                $imageData = substr($photoBase64, strpos($photoBase64, ',') + 1);
                $decodedImage = base64_decode($imageData, true);
                
                if ($decodedImage === false) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Gagal decode foto. Silakan ambil foto ulang.',
                    ], 400);
                }
                
                $imageSize = strlen($decodedImage);
                $maxSize = 5 * 1024 * 1024;
                
                if ($imageSize > $maxSize) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Ukuran foto terlalu besar (max 5MB).',
                    ], 400);
                }
                
                $photoName = time() . '_' . $user->id . '_checkout.' . $imageType;
                $photoPath = 'attendance_photos/' . $photoName;
                
                $saved = Storage::disk('public')->put($photoPath, $decodedImage);
                
                if (!$saved) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Gagal menyimpan foto.',
                    ], 500);
                }
                
                if (!Storage::disk('public')->exists($photoPath)) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Foto gagal disimpan ke storage.',
                    ], 500);
                }
                
            } catch (\Exception $e) {
                Log::error('Photo processing error: ' . $e->getMessage());
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal memproses foto: ' . $e->getMessage(),
                ], 500);
            }
            
            $officeLat = $config['office_latitude'];
            $officeLng = $config['office_longitude'];
            // Nilai radius dari DB sekarang dalam Meter
            $radiusFromDb = $config['radius'];
            
            if (!$this->isWithinRadius($request->latitude, $request->longitude, $officeLat, $officeLng, $radiusFromDb)) {
                Storage::disk('public')->delete($photoPath);
                return response()->json([
                    'success' => false,
                    'message' => 'Anda berada di luar area absensi (maks. ' . $radiusFromDb . ' meter dari kantor).',
                ], 400);
            }
            
            $earlyCheckoutPercentage = 0;
            $isEarlyCheckout = false;
            $deductionAmount = 0;
            
            if ($now->lt($checkOutStart)) {
                $earlyCheckoutPercentage = $config['early_checkout_percentage'];
                $isEarlyCheckout = true;
                $deductionAmount = ($user->salary * $earlyCheckoutPercentage) / 100;
            }
            
            $todayAttendance->update([
                'check_out_time' => $now,
                'check_out_photo' => $photoName,
                'check_out_latitude' => $request->latitude,
                'check_out_longitude' => $request->longitude,
            ]);

            if ($isEarlyCheckout && $user->salary > 0) {
                if (Schema::hasTable('salary_deductions')) {
                    SalaryDeduction::create([
                        'user_id' => $user->id,
                        'attendance_id' => $todayAttendance->id,
                        'amount' => $deductionAmount,
                        'percentage' => $earlyCheckoutPercentage,
                        'reason' => 'Pulang lebih cepat pada ' . $now->format('d/m/Y H:i:s'),
                        'deduction_date' => $now,
                        'status' => 'active',
                    ]);
                    
                    $this->sendEarlyCheckoutNotification($user, $deductionAmount, $todayAttendance, $earlyCheckoutPercentage);
                }
            }
            
            return response()->json([
                'success' => true,
                'message' => 'Absensi keluar berhasil!' . 
                           ($isEarlyCheckout ? ' (Pulang lebih cepat - Gaji akan dipotong ' . $earlyCheckoutPercentage . '%)' : ''),
                'data' => [
                    'attendance_id' => $todayAttendance->id,
                    'check_out_time' => $now,
                    'is_early_checkout' => $isEarlyCheckout,
                    'early_checkout_percentage' => $earlyCheckoutPercentage,
                ],
            ]);
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal: ' . json_encode($e->errors()),
            ], 422);
        } catch (\Exception $e) {
            Log::error('Check-out API Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Menghitung jarak user dan kantor lalu membandingkannya dengan radius.
     * Catatan: $radiusValueMeter diambil dari database (satuan Meter).
     * Fungsi ini menangani konversi internal ke Kilometer untuk perhitungan Haversine.
     */
    private function isWithinRadius($latUser, $lonUser, $latOffice, $lonOffice, $radiusValueMeter)
    {
        $earthRadius = 6371; // Radius Bumi dalam Kilometer
        
        $dLat = deg2rad($latUser - $latOffice);
        $dLon = deg2rad($lonUser - $lonOffice);
        
        $a = sin($dLat / 2) * sin($dLat / 2) +
             cos(deg2rad($latOffice)) * cos(deg2rad($latUser)) *
             sin($dLon / 2) * sin($dLon / 2);
             
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        $distance = $earthRadius * $c; // Jarak dalam Kilometer

        // Konversi radius dari Meter ke Kilometer untuk pembandingan
        // 100 Meter = 0.1 KM
        $radiusInKm = $radiusValueMeter / 1000;

        return $distance <= $radiusInKm;
    }

    private function sendLateNotification($user, $deductionAmount, $attendance, $percentage, $minutesLate)
    {
        Log::info('Salary deduction applied for lateness', [
            'user_id' => $user->id,
            'user_name' => $user->name,
            'attendance_id' => $attendance->id,
            'deduction_amount' => $deductionAmount,
            'check_in_time' => $attendance->check_in_time,
            'percentage' => $percentage,
            'minutes_late' => $minutesLate,
        ]);
    }

    private function sendEarlyCheckoutNotification($user, $deductionAmount, $attendance, $percentage)
    {
        Log::info('Salary deduction applied for early checkout', [
            'user_id' => $user->id,
            'user_name' => $user->name,
            'attendance_id' => $attendance->id,
            'deduction_amount' => $deductionAmount,
            'check_out_time' => $attendance->check_out_time,
            'percentage' => $percentage,
        ]);
    }

    private function getAttendanceConfig()
    {
        try {
            if (!Schema::hasTable('attendance_configs')) {
                Log::error('Table attendance_configs does not exist');
                return null;
            }

            $config = AttendanceConfig::where('is_active', true)
                                      ->orderBy('id', 'desc')
                                      ->first();
            
            if (!$config) {
                Log::warning('No active config found, trying to get latest config');
                $config = AttendanceConfig::orderBy('id', 'desc')->first();
                
                if ($config) {
                    $config->update(['is_active' => true]);
                    Log::info('Activated latest config', ['config_id' => $config->id]);
                }
            }
            
            if (!$config) {
                Log::error('No attendance config found in database');
                return null;
            }
            
            return [
                'check_in_start_time' => $config->check_in_start_time,
                'check_in_end_time' => $config->check_in_end_time,
                'check_out_start_time' => $config->check_out_start_time,
                'check_out_end_time' => $config->check_out_end_time,
                'late_threshold_time' => $config->late_threshold_time,
                'office_latitude' => $config->office_latitude,
                'office_longitude' => $config->office_longitude,
                'radius' => $config->radius, // Dikembalikan apa adanya (Meter)
                'late_1_30_minutes' => $config->late_1_30_minutes,
                'late_31_60_minutes' => $config->late_31_60_minutes,
                'late_61_90_minutes' => $config->late_61_90_minutes,
                'late_over_90_minutes' => $config->late_over_90_minutes,
                'early_checkout_percentage' => $config->early_checkout_percentage,
                'is_active' => $config->is_active,
            ];
            
        } catch (\Exception $e) {
            Log::error('Error getting attendance config: ' . $e->getMessage());
            return null;
        }
    }
}