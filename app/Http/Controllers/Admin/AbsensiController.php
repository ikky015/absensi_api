<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bapenda\Attendance;
use App\Models\Bapenda\Karyawan;
use App\Models\AttendanceConfig;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Color;

class AbsensiController extends Controller
{
    public function index(Request $request)
    {
        $filterDate = $request->input('date');
        $filterDayOfWeek = $request->input('day_of_week');
        
        $attendancesQuery = Attendance::with(['user', 'karyawan', 'user.salaryDeductions'])
            ->whereNotNull('check_in_time');

        if ($filterDate) {
            $attendancesQuery->whereDate('check_in_time', $filterDate);
        } elseif ($filterDayOfWeek !== null && $filterDayOfWeek !== '') {
            $driver = DB::connection()->getDriverName();
            $dayOfWeekValue = (int)$filterDayOfWeek;

            if ($driver === 'mysql') {
                $mysqlDayOfWeek = ($dayOfWeekValue === 0) ? 7 : $dayOfWeekValue + 1;
                $attendancesQuery->whereRaw('DAYOFWEEK(check_in_time) = ?', [$mysqlDayOfWeek]);
            } elseif ($driver === 'pgsql') {
                $attendancesQuery->whereRaw('EXTRACT(DOW FROM check_in_time) = ?', [$dayOfWeekValue]);
            } else {
                $attendancesQuery->whereDayOfWeek('check_in_time', $dayOfWeekValue);
            }
        }

        $attendances = $attendancesQuery->orderBy('check_in_time', 'desc')->get();
        
        return view('admin.absensi', compact('attendances', 'filterDate', 'filterDayOfWeek'));
    }
        
    public function detail($id)
    {
        try {
            $attendance = Attendance::with([
                'user',
                'karyawan',
                'user.salaryDeductions' => function($query) use ($id) {
                    $query->where('attendance_id', $id)->orWhere('status', 'active');
                }
            ])->findOrFail($id);

            $checkInTime = $attendance->check_in_time ? Carbon::parse($attendance->check_in_time) : null;
            $checkOutTime = $attendance->check_out_time ? Carbon::parse($attendance->check_out_time) : null;
            $config = AttendanceConfig::getActiveConfig();
            $isLate = false;
            $minutesLate = 0;
            $deductionPercentage = 0;
            
            if ($config && $checkInTime) {
                $lateThreshold = Carbon::createFromFormat('H:i:s', $config->late_threshold_time);
                $checkInTimeOnly = Carbon::createFromFormat('H:i:s', $checkInTime->format('H:i:s'));
                
                if ($checkInTimeOnly->gt($lateThreshold)) {
                    $isLate = true;
                    $minutesLate = $checkInTimeOnly->diffInMinutes($lateThreshold);
                    
                    if ($minutesLate <= 30) {
                        $deductionPercentage = $config->late_1_30_minutes;
                    } elseif ($minutesLate <= 60) {
                        $deductionPercentage = $config->late_31_60_minutes;
                    } elseif ($minutesLate <= 90) {
                        $deductionPercentage = $config->late_61_90_minutes;
                    } else {
                        $deductionPercentage = $config->late_over_90_minutes;
                    }
                }
            }
            
            $isEarlyCheckout = false;
            $earlyCheckoutPercentage = 0;
            
            if ($config && $checkOutTime) {
                $checkOutStart = Carbon::createFromFormat('H:i:s', $config->check_out_start_time);
                $checkOutTimeOnly = Carbon::createFromFormat('H:i:s', $checkOutTime->format('H:i:s'));
                
                if ($checkOutTimeOnly->lt($checkOutStart)) {
                    $isEarlyCheckout = true;
                    $earlyCheckoutPercentage = $config->early_checkout_percentage;
                }
            }

            $checkInPhotoUrl = $attendance->check_in_photo 
                ? asset('storage/attendance_photos/' . $attendance->check_in_photo)
                : null;
                
            $checkOutPhotoUrl = $attendance->check_out_photo 
                ? asset('storage/attendance_photos/' . $attendance->check_out_photo)
                : null;

            $profilePhotoUrl = null;
            if ($attendance->karyawan && $attendance->karyawan->profile_picture) {
                $profilePhotoUrl = asset('storage/' . $attendance->karyawan->profile_picture);
            }

            $totalDeductions = $attendance->user->salaryDeductions
                ->where('attendance_id', $id)
                ->sum('amount');

            return view('admin.absensi-detail', compact(
                'attendance',
                'checkInTime',
                'checkOutTime',
                'isLate',
                'minutesLate',
                'deductionPercentage',
                'isEarlyCheckout',
                'earlyCheckoutPercentage',
                'checkInPhotoUrl',
                'checkOutPhotoUrl',
                'profilePhotoUrl',
                'totalDeductions',
                'config'
            ));

        } catch (\Exception $e) {
            return redirect()->route('admin.absensi')
                ->with('error', 'Data absensi tidak ditemukan.');
        }
    }

    public function export(Request $request)
    {
        $filterDate = $request->input('date');
        $filterDayOfWeek = $request->input('day_of_week');

        $attendancesQuery = Attendance::with(['user', 'karyawan', 'user.salaryDeductions'])
            ->whereNotNull('check_in_time');

        if ($filterDate) {
            $attendancesQuery->whereDate('check_in_time', $filterDate);
        } elseif ($filterDayOfWeek !== null && $filterDayOfWeek !== '') {
            $driver = DB::connection()->getDriverName();
            $dayOfWeekValue = (int)$filterDayOfWeek;

            if ($driver === 'mysql') {
                $mysqlDayOfWeek = ($dayOfWeekValue === 0) ? 7 : $dayOfWeekValue + 1;
                $attendancesQuery->whereRaw('DAYOFWEEK(check_in_time) = ?', [$mysqlDayOfWeek]);
            } elseif ($driver === 'pgsql') {
                $attendancesQuery->whereRaw('EXTRACT(DOW FROM check_in_time) = ?', [$dayOfWeekValue]);
            } else {
                $attendancesQuery->whereDayOfWeek('check_in_time', $dayOfWeekValue);
            }
        }

        $attendances = $attendancesQuery->orderBy('check_in_time', 'desc')->get();

        return $this->exportToExcel($attendances, $filterDate, $filterDayOfWeek);
    }

    public function config()
    {
        $config = AttendanceConfig::getActiveConfig();
        
        return view('admin.absensi-config', compact('config'));
    }

    public function updateConfig(Request $request)
    {
        // 1. Ambil input mentah
        $latInput = $request->input('office_latitude');
        $lngInput = $request->input('office_longitude');

        // 2. Paksa ganti koma ke titik (jika user nekad ketik koma)
        $latClean = str_replace(',', '.', $latInput);
        $lngClean = str_replace(',', '.', $lngInput);

        // 3. Merge kembali ke request untuk validasi
        $request->merge([
            'office_latitude' => $latClean,
            'office_longitude' => $lngClean,
        ]);

        // 4. Ubah validasi latitude & longitude menjadi 'required|string' atau 'regex'
        $request->validate([
            'office_latitude' => 'required|regex:/^-?\d{1,3}(\.\d+)?$/', // Harus format angka dengan titik
            'office_longitude' => 'required|regex:/^-?\d{1,3}(\.\d+)?$/', // Harus format angka dengan titik
            'radius' => 'required|numeric|min:1|max:2000',
            'check_in_start_time' => 'required|date_format:H:i',
            'check_in_end_time' => 'required|date_format:H:i|after:check_in_start_time',
            'check_out_start_time' => 'required|date_format:H:i',
            'check_out_end_time' => 'required|date_format:H:i|after:check_out_start_time',
            'late_threshold_time' => 'required|date_format:H:i',
            'late_1_30_minutes' => 'required|integer|min:0|max:100',
            'late_31_60_minutes' => 'required|integer|min:0|max:100',
            'late_61_90_minutes' => 'required|integer|min:0|max:100',
            'late_over_90_minutes' => 'required|integer|min:0|max:100',
            'early_checkout_percentage' => 'required|integer|min:0|max:100',
        ]);

        $checkInStart = Carbon::createFromFormat('H:i', $request->check_in_start_time);
        $checkInEnd = Carbon::createFromFormat('H:i', $request->check_in_end_time);
        $lateThreshold = Carbon::createFromFormat('H:i', $request->late_threshold_time);
        
        if ($lateThreshold->lt($checkInStart) || $lateThreshold->gt($checkInEnd)) {
            return redirect()->back()
                ->withErrors(['late_threshold_time' => 'Batas waktu terlambat harus berada di antara waktu mulai dan akhir absen masuk'])
                ->withInput();
        }

        $existingConfig = AttendanceConfig::getActiveConfig();
        
        $configData = $request->only([
            'office_latitude',
            'office_longitude',
            'radius', 
            'late_1_30_minutes',
            'late_31_60_minutes',
            'late_61_90_minutes',
            'late_over_90_minutes',
            'early_checkout_percentage'
        ]);
        
        // PERBAIKAN DI SINI: Perbaiki typo pada 'late_threshold_time'
        // Sebelumnya: 'late_tableshold_time' (SALAH)
        $timeFields = ['check_in_start_time', 'check_in_end_time', 'check_out_start_time', 'check_out_end_time', 'late_threshold_time'];
        
        foreach ($timeFields as $field) {
            $configData[$field] = $request->$field . ':00';
        }
        
        if ($existingConfig) {
            $existingConfig->update($configData);
            $existingConfig->activate();
        } else {
            $configData['is_active'] = true;
            $newConfig = AttendanceConfig::create($configData);
            $newConfig->activate();
        }

        return redirect()->route('admin.absensi.config')
            ->with('success', 'Konfigurasi absensi berhasil diperbarui.');
    }

    public function getAttendanceConfig()
    {
        try {
            $config = AttendanceConfig::getActiveConfig();
            
            if (!$config) {
                return null;
            }
            
            return $config->toArray();
            
        } catch (\Exception $e) {
            \Log::error('Error getting attendance config: ' . $e->getMessage());
            return null;
        }
    }

    private function exportToExcel($attendances, $filterDate = null, $filterDayOfWeek = null)
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        
        $title = 'LAPORAN ABSENSI PEGAWAI';
        if ($filterDate) {
            $title .= ' - ' . Carbon::parse($filterDate)->format('d F Y');
        } elseif ($filterDayOfWeek) {
            $days = [1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis', 5 => 'Jumat'];
            $title .= ' - Hari ' . ($days[$filterDayOfWeek] ?? '');
        } else {
            $title .= ' - Semua Data';
        }
        
        $sheet->setCellValue('A1', $title);
        $sheet->mergeCells('A1:L1');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A1')->getFont()->getColor()->setARGB(Color::COLOR_WHITE);
        $sheet->getStyle('A1')->getFill()->setFillType(Fill::FILL_SOLID)
            ->getStartColor()->setARGB('FF4F46E5');
        
        $filterInfo = 'Dicetak: ' . date('d/m/Y H:i:s');
        if ($filterDate) {
            $carbonDate = Carbon::parse($filterDate);
            $dayNames = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
            $filterInfo .= ' | Tanggal: ' . $carbonDate->format('d/m/Y') . ' (' . $dayNames[$carbonDate->dayOfWeek] . ')';
        } elseif ($filterDayOfWeek) {
            $days = [1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis', 5 => 'Jumat'];
            $filterInfo .= ' | Hari: ' . ($days[$filterDayOfWeek] ?? '');
        }
        $sheet->setCellValue('A2', $filterInfo);
        $sheet->mergeCells('A2:L2');
        $sheet->getStyle('A2')->getFont()->setSize(10)->setItalic(true);
        $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A2')->getFill()->setFillType(Fill::FILL_SOLID)
            ->getStartColor()->setARGB('FFF8FAFC');
        
        $sheet->setCellValue('A3', '');
        $sheet->mergeCells('A3:L3');
        
        $headers = [
            'No', 
            'Nama Pegawai', 
            'NIP', 
            'Tanggal', 
            'Waktu Masuk', 
            'Waktu Keluar', 
            'Status', 
            'Potongan (Rp)', 
            'Lokasi Masuk', 
            'Lokasi Keluar',
            'Foto Masuk',
            'Foto Keluar'
        ];
        
        $headerRow = 4;
        $columnLetters = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J', 'K', 'L'];
        
        foreach ($headers as $col => $header) {
            $cell = $columnLetters[$col] . $headerRow;
            $sheet->setCellValue($cell, $header);
            
            $style = $sheet->getStyle($cell);
            $style->getFont()->setBold(true);
            $style->getFill()->setFillType(Fill::FILL_SOLID)
                ->getStartColor()->setARGB('FFE2E8F0');
            $style->getFont()->getColor()->setARGB(Color::COLOR_BLACK);
            $style->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $style->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
            
            $style->getBorders()->getTop()->setBorderStyle(Border::BORDER_THIN);
            $style->getBorders()->getBottom()->setBorderStyle(Border::BORDER_THIN);
            $style->getBorders()->getLeft()->setBorderStyle(Border::BORDER_THIN);
            $style->getBorders()->getRight()->setBorderStyle(Border::BORDER_THIN);
            
            $style->getBorders()->getTop()->getColor()->setARGB('FFCBD5E1');
            $style->getBorders()->getBottom()->getColor()->setARGB('FFCBD5E1');
            $style->getBorders()->getLeft()->getColor()->setARGB('FFCBD5E1');
            $style->getBorders()->getRight()->getColor()->setARGB('FFCBD5E1');
            
            $sheet->getRowDimension($headerRow)->setRowHeight(25);
        }
        
        $row = $headerRow + 1;
        foreach ($attendances as $index => $absen) {
            $totalDeductions = $absen->user ? $absen->user->salaryDeductions->where('status', 'active')->sum('amount') : 0;
            $sheet->getRowDimension($row)->setRowHeight(75);
            
            $sheet->setCellValue('A' . $row, $index + 1);
            $sheet->setCellValue('B' . $row, $absen->karyawan->nama ?? 'N/A');
            $sheet->setCellValue('C' . $row, $absen->user->nip ?? '-');
            $sheet->setCellValue('D' . $row, Carbon::parse($absen->check_in_time)->format('d/m/Y'));
            $sheet->setCellValue('E' . $row, Carbon::parse($absen->check_in_time)->format('H:i'));
            
            if ($absen->check_out_time) {
                $sheet->setCellValue('F' . $row, Carbon::parse($absen->check_out_time)->format('H:i'));
            } else {
                $sheet->setCellValue('F' . $row, '-');
            }
            
            $sheet->setCellValue('G' . $row, $absen->status ?? 'N/A');
            $sheet->setCellValue('H' . $row, $totalDeductions > 0 ? $totalDeductions : '-');
            $sheet->setCellValue('I' . $row, number_format($absen->check_in_latitude, 6) . ', ' . number_format($absen->check_in_longitude, 6));
            
            if ($absen->check_out_latitude && $absen->check_out_longitude) {
                $sheet->setCellValue('J' . $row, number_format($absen->check_out_latitude, 6) . ', ' . number_format($absen->check_out_longitude, 6));
            } else {
                $sheet->setCellValue('J' . $row, '-');
            }
            
            if ($absen->check_in_photo) {
                $photoPath = storage_path('app/public/attendance_photos/' . $absen->check_in_photo);
                if (file_exists($photoPath)) {
                    try {
                        $drawing = new \PhpOffice\PhpSpreadsheet\Worksheet\Drawing();
                        $drawing->setPath($photoPath);
                        $drawing->setCoordinates('K' . $row);
                        $drawing->setHeight(70);
                        $drawing->setOffsetX(5);
                        $drawing->setOffsetY(5);
                        $drawing->setWorksheet($sheet);
                    } catch (\Exception $e) {
                        $sheet->setCellValue('K' . $row, 'Error loading image');
                        \Log::error('Error loading check-in photo: ' . $e->getMessage());
                    }
                } else {
                    $sheet->setCellValue('K' . $row, 'Foto tidak ditemukan');
                }
            } else {
                $sheet->setCellValue('K' . $row, '-');
            }

            if ($absen->check_out_photo) {
                $photoPath = storage_path('app/public/attendance_photos/' . $absen->check_out_photo);
                if (file_exists($photoPath)) {
                    try {
                        $drawing = new \PhpOffice\PhpSpreadsheet\Worksheet\Drawing();
                        $drawing->setPath($photoPath);
                        $drawing->setCoordinates('L' . $row);
                        $drawing->setHeight(70);
                        $drawing->setOffsetX(5);
                        $drawing->setOffsetY(5);
                        $drawing->setWorksheet($sheet);
                    } catch (\Exception $e) {
                        $sheet->setCellValue('L' . $row, 'Error loading image');
                        \Log::error('Error loading check-out photo: ' . $e->getMessage());
                    }
                } else {
                    $sheet->setCellValue('L' . $row, 'Foto tidak ditemukan');
                }
            } else {
                $sheet->setCellValue('L' . $row, '-');
            }
            
            $fillColor = ($index % 2 == 0) ? 'FFFFFFFF' : 'FFF8FAFC';
            
            foreach ($columnLetters as $col) {
                $cell = $col . $row;
                $style = $sheet->getStyle($cell);
                
                $style->getFill()->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()->setARGB($fillColor);
                
                $style->getBorders()->getTop()->setBorderStyle(Border::BORDER_THIN);
                $style->getBorders()->getBottom()->setBorderStyle(Border::BORDER_THIN);
                $style->getBorders()->getLeft()->setBorderStyle(Border::BORDER_THIN);
                $style->getBorders()->getRight()->setBorderStyle(Border::BORDER_THIN);
                
                $style->getBorders()->getTop()->getColor()->setARGB('FFE2E8F0');
                $style->getBorders()->getBottom()->getColor()->setARGB('FFE2E8F0');
                $style->getBorders()->getLeft()->getColor()->setARGB('FFE2E8F0');
                $style->getBorders()->getRight()->getColor()->setARGB('FFE2E8F0');
                
                if (in_array($col, ['K', 'L'])) {
                    $style->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    $style->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
                } elseif (in_array($col, ['A', 'E', 'F', 'G', 'H'])) {
                    $style->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                }
                
                if ($col == 'H') {
                    if ($totalDeductions > 0) {
                        $sheet->getStyle($cell)->getNumberFormat()->setFormatCode('#,##0');
                        $sheet->getStyle($cell)->getFont()->getColor()->setARGB('FFB91C1C');
                        $sheet->getStyle($cell)->getFont()->setBold(true);
                    }
                }
                
                if ($col == 'G') {
                    $status = $sheet->getCell($cell)->getValue();
                    
                    if ($status == 'Tepat Waktu') {
                        $sheet->getStyle($cell)->getFont()->getColor()->setARGB('FF065F46');
                    } elseif ($status == 'Terlambat') {
                        $sheet->getStyle($cell)->getFont()->getColor()->setARGB('FF92400E');
                    } elseif ($status == 'Hadir') {
                        $sheet->getStyle($cell)->getFont()->getColor()->setARGB('FF1E40AF');
                    } elseif ($status == 'Belum Keluar') {
                        $sheet->getStyle($cell)->getFont()->getColor()->setARGB('FF991B1B');
                    }
                    
                    $sheet->getStyle($cell)->getFont()->setBold(true);
                }
            }
            
            $row++;
        }
        
        $sheet->getColumnDimension('A')->setWidth(8);
        $sheet->getColumnDimension('B')->setWidth(25);
        $sheet->getColumnDimension('C')->setWidth(20);
        $sheet->getColumnDimension('D')->setWidth(15);
        $sheet->getColumnDimension('E')->setWidth(12);
        $sheet->getColumnDimension('F')->setWidth(12);
        $sheet->getColumnDimension('G')->setWidth(15);
        $sheet->getColumnDimension('H')->setWidth(15);
        $sheet->getColumnDimension('I')->setWidth(25);
        $sheet->getColumnDimension('J')->setWidth(25);
        $sheet->getColumnDimension('K')->setWidth(15);
        $sheet->getColumnDimension('L')->setWidth(15);
        
        $summaryRow = $row + 1;
        $sheet->setCellValue('A' . $summaryRow, 'TOTAL DATA: ' . count($attendances));
        $sheet->mergeCells('A' . $summaryRow . ':C' . $summaryRow);
        $sheet->getStyle('A' . $summaryRow)->getFont()->setBold(true)->setSize(11);
        $sheet->getStyle('A' . $summaryRow)->getFill()->setFillType(Fill::FILL_SOLID)
            ->getStartColor()->setARGB('FF4F46E5');
        $sheet->getStyle('A' . $summaryRow)->getFont()->getColor()->setARGB(Color::COLOR_WHITE);
        $sheet->getStyle('A' . $summaryRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        
        $sheet->freezePane('A5');
        
        $filename = 'Laporan_Absensi_' . date('Ymd_His') . '.xlsx';
        
        $writer = new Xlsx($spreadsheet);
        
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        
        $writer->save('php://output');
        exit;
    }
}