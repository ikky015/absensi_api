<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;

class AttendanceConfig extends Model
{
    use HasFactory;

    protected $table = 'attendance_configs';

    protected $fillable = [
        'office_latitude',
        'office_longitude',
        'radius',
        'check_in_start_time',
        'check_in_end_time',
        'check_out_start_time',
        'check_out_end_time',
        'late_threshold_time',
        'late_1_30_minutes',
        'late_31_60_minutes',
        'late_61_90_minutes',
        'late_over_90_minutes',
        'early_checkout_percentage',
        'is_active'
    ];

    protected $casts = [
        'office_latitude' => 'float',
        'office_longitude' => 'float',
        'radius' => 'float',
        'late_1_30_minutes' => 'integer',
        'late_31_60_minutes' => 'integer',
        'late_61_90_minutes' => 'integer',
        'late_over_90_minutes' => 'integer',
        'early_checkout_percentage' => 'integer',
        'is_active' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Scope untuk mengambil konfigurasi aktif
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Get the current active configuration
     */
    public static function getActiveConfig()
    {
        try {
            // Coba ambil konfigurasi yang aktif
            $config = static::active()->orderBy('id', 'desc')->first();
            
            // Jika tidak ada yang aktif, ambil yang terbaru
            if (!$config) {
                Log::warning('No active attendance config found, trying to get latest');
                $config = static::orderBy('id', 'desc')->first();
                
                // Aktifkan config terbaru jika ada
                if ($config) {
                    $config->update(['is_active' => true]);
                    Log::info('Activated latest attendance config', ['id' => $config->id]);
                }
            }
            
            return $config;
        } catch (\Exception $e) {
            Log::error('Error in getActiveConfig: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Aktifkan konfigurasi ini dan nonaktifkan yang lain
     */
    public function activate()
    {
        try {
            // Nonaktifkan semua konfigurasi lain
            self::query()->where('id', '!=', $this->id)->update(['is_active' => false]);
            
            // Aktifkan konfigurasi ini
            $result = $this->update(['is_active' => true]);
            
            Log::info('Config activated', ['config_id' => $this->id]);
            
            return $result;
        } catch (\Exception $e) {
            Log::error('Error activating config: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Format waktu untuk display
     */
    public function formatTime($time)
    {
        return substr($time, 0, 5);
    }

    /**
     * Boot method untuk auto-activate jika ini adalah config pertama
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($config) {
            // Jika ini adalah config pertama, set sebagai aktif
            if (static::count() === 0) {
                $config->is_active = true;
                Log::info('First config created, set as active');
            }
        });

        static::created(function ($config) {
            Log::info('Attendance config created', [
                'id' => $config->id,
                'is_active' => $config->is_active
            ]);
        });
    }
}