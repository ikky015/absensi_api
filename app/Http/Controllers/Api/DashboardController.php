<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Bapenda\Attendance;
use App\Models\Bapenda\Karyawan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;

class DashboardController extends Controller
{
    public function dashboard(Request $request)
    {
        $user = Auth::user();
        $today = Carbon::today();

        // Get karyawan data
        $karyawan = Karyawan::where('user_id', $user->id)->first();

        // Today's attendance
        $todayAttendance = Attendance::where('user_id', $user->id)
            ->whereDate('check_in_time', $today)
            ->first();

        // Monthly data
        $startOfMonth = $today->copy()->startOfMonth();
        $endOfMonth = $today->copy()->endOfMonth();

        $monthlyAttendances = Attendance::where('user_id', $user->id)
            ->whereBetween('check_in_time', [$startOfMonth, $endOfMonth])
            ->get();

        // Calendar data
        $calendarData = [];
        $daysInMonth = $startOfMonth->daysInMonth;
        $firstWeekday = $startOfMonth->dayOfWeekIso;

        // Add empty days for first week
        for ($i = 1; $i < $firstWeekday; $i++) {
            $calendarData[] = ['day' => '', 'status' => 'empty'];
        }

        // Add days of month
        for ($i = 1; $i <= $daysInMonth; $i++) {
            $date = Carbon::create($startOfMonth->year, $startOfMonth->month, $i);

            $attendanceRecord = $monthlyAttendances->first(function ($record) use ($date) {
                return Carbon::parse($record->check_in_time)->isSameDay($date);
            });

            $dayStatus = 'kosong';

            if ($attendanceRecord && $attendanceRecord->check_in_time && $attendanceRecord->check_out_time) {
                $dayStatus = 'complete';
            } elseif (!$attendanceRecord && $date->isPast() && !$date->isToday() && $date->isWeekday()) {
                $dayStatus = 'absent';
            }

            if ($date->isToday()) {
                $dayStatus .= ' today';
            }

            $calendarData[] = [
                'day' => $i,
                'status' => $dayStatus,
                'date' => $date->toDateString(),
            ];
        }

        // Complete calendar grid
        while (count($calendarData) % 7 !== 0) {
            $calendarData[] = ['day' => '', 'status' => 'empty'];
        }

        // Attendance history
        $attendanceHistory = Attendance::where('user_id', $user->id)
            ->orderByDesc('check_in_time')
            ->limit(3)
            ->get()
            ->map(function ($item) {
                $checkIn = Carbon::parse($item->check_in_time);
                $checkOut = $item->check_out_time ? Carbon::parse($item->check_out_time) : null;
                
                $duration = '-';
                if ($checkOut) {
                    $diff = $checkOut->diff($checkIn);
                    $duration = $diff->h > 0 ? $diff->h . ' jam ' . $diff->i . ' menit' : $diff->i . ' menit';
                }

                return [
                    'date' => $checkIn->format('d M Y'),
                    'check_in' => $checkIn->format('H:i'),
                    'check_out' => $checkOut ? $checkOut->format('H:i') : '-',
                    'is_late' => $checkIn->gt(Carbon::parse('08:15')),
                    'duration' => $duration,
                ];
            });

        // Statistics
        $presentDays = $monthlyAttendances->whereNotNull('check_in_time')->count();
        
        // Hitung hari kerja dalam bulan ini
        $totalWorkDays = 0;
        $currentDay = $startOfMonth->copy();
        while ($currentDay->lte($endOfMonth)) {
            if ($currentDay->isWeekday()) {
                $totalWorkDays++;
            }
            $currentDay->addDay();
        }
        
        $absentDays = $totalWorkDays - $presentDays;
        $attendancePercentage = $totalWorkDays > 0 ? round(($presentDays / $totalWorkDays) * 100) : 0;
        
        // PERBAIKAN: Generate full URL untuk profile picture
        $profilePicture = null;
        if ($karyawan && $karyawan->profile_picture) {
            $path = $karyawan->profile_picture;
            
            // Jika path diawali 'public/', hilangkan
            if (strpos($path, 'public/') === 0) {
                $path = str_replace('public/', '', $path);
            }
            
            // Cek apakah file ada di storage
            if (Storage::disk('public')->exists($path)) {
                // PENTING: Gunakan url() untuk mendapatkan full URL
                $profilePicture = url('storage/' . $path);
            }
        }

        return response()->json([
            'success' => true,
            'data' => [
                'user' => [
                    'id' => $user->id,
                    'nip' => $user->nip,
                    'name' => $user->name,
                ],
                'karyawan' => $karyawan ? [
                    'nama' => $karyawan->nama,
                    'profile_picture' => $profilePicture, // URL lengkap atau null
                ] : null,
                'today_attendance' => $todayAttendance ? [
                    'has_checked_in' => true,
                    'check_in_time' => $todayAttendance->check_in_time,
                    'check_out_time' => $todayAttendance->check_out_time,
                    'is_late' => Carbon::parse($todayAttendance->check_in_time)->gt(Carbon::parse('08:15')),
                ] : [
                    'has_checked_in' => false,
                    'check_in_time' => null,
                    'check_out_time' => null,
                    'is_late' => false,
                ],
                'statistics' => [
                    'present_days' => $presentDays,
                    'attendance_percentage' => $attendancePercentage,
                    'permission_days' => 0,
                    'absent_days' => $absentDays > 0 ? $absentDays : 0,
                    'total_work_days' => $totalWorkDays,
                ],
                'calendar_data' => $calendarData,
                'attendance_history' => $attendanceHistory,
                'current_date' => Carbon::now()->translatedFormat('l, d F Y'),
            ]
        ]);
    }
}