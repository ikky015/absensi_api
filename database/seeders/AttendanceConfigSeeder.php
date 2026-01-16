<?php

namespace Database\Seeders;

use App\Models\AttendanceConfig;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Log;

class AttendanceConfigSeeder extends Seeder
{
    public function run(): void
    {
        try {
            $existingConfigs = AttendanceConfig::count();
            
            if ($existingConfigs > 0) {
                $this->command->info('Konfigurasi absensi sudah ada, skipping seeder.');
                return;
            }

            $defaultConfig = [
                'office_latitude' => -0.899715,
                'office_longitude' => 119.882342,
                'radius' => 5.00,
                'check_in_start_time' => '07:00:00',
                'check_in_end_time' => '09:00:00',
                'check_out_start_time' => '16:00:00',
                'check_out_end_time' => '18:00:00',
                'late_threshold_time' => '08:00:00',
                'late_1_30_minutes' => 3,
                'late_31_60_minutes' => 6,
                'late_61_90_minutes' => 8,
                'late_over_90_minutes' => 10,
                'early_checkout_percentage' => 5,
                'is_active' => true,
            ];
            
            $config = AttendanceConfig::create($defaultConfig);
            
            $this->command->info('Konfigurasi absensi berhasil dibuat!');
            $this->command->info('Detail Konfigurasi:');
            $this->command->info('   - Lokasi Kantor: ' . $config->office_latitude . ', ' . $config->office_longitude);
            $this->command->info('   - Radius: ' . $config->radius . ' km');
            $this->command->info('   - Absen Masuk: ' . $config->formatTime($config->check_in_start_time) . ' - ' . $config->formatTime($config->check_in_end_time));
            $this->command->info('   - Absen Pulang: ' . $config->formatTime($config->check_out_start_time) . ' - ' . $config->formatTime($config->check_out_end_time));
            $this->command->info('   - Batas Terlambat: ' . $config->formatTime($config->late_threshold_time));
            $this->command->info('   - Potongan 1-30 menit terlambat: ' . $config->late_1_30_minutes . '%');
            $this->command->info('   - Potongan 31-60 menit terlambat: ' . $config->late_31_60_minutes . '%');
            $this->command->info('   - Potongan 61-90 menit terlambat: ' . $config->late_61_90_minutes . '%');
            $this->command->info('   - Potongan >90 menit terlambat: ' . $config->late_over_90_minutes . '%');
            $this->command->info('   - Potongan pulang lebih cepat: ' . $config->early_checkout_percentage . '%');
            
            Log::info('Attendance config seeded', ['id' => $config->id]);
            
        } catch (\Exception $e) {
            Log::error('Seeder Error: ' . $e->getMessage());
            $this->command->error('Gagal membuat konfigurasi absensi: ' . $e->getMessage());
        }
    }
    
    /**
     * Seeder untuk testing atau development dengan data berbeda
     */
    public function runTestingConfig(): void
    {
        try {
            AttendanceConfig::query()->update(['is_active' => false]);

            $testConfig = [
                'office_latitude' => -0.899715,
                'office_longitude' => 119.882342,
                'radius' => 5.00,
                'check_in_start_time' => '07:00:00',
                'check_in_end_time' => '09:00:00',
                'check_out_start_time' => '16:00:00',
                'check_out_end_time' => '18:00:00',
                'late_threshold_time' => '08:00:00',
                'late_1_30_minutes' => 3,
                'late_31_60_minutes' => 6,
                'late_61_90_minutes' => 8,
                'late_over_90_minutes' => 10,
                'early_checkout_percentage' => 5,
                'is_active' => true,
            ];
            
            $config = AttendanceConfig::create($testConfig);
            
            $this->command->info('Konfigurasi testing berhasil dibuat!');
            Log::info('Testing attendance config seeded', ['id' => $config->id]);
            
        } catch (\Exception $e) {
            Log::error('Testing Seeder Error: ' . $e->getMessage());
        }
    }
}