<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $fillable = [
        'name', 
        'nip',
        'password', 
        'salary', 
        'pangkat', // Tambah field pangkat
        'employee_id', 
        'position', 
        'department', 
        'join_date'
    ];

    protected $hidden = ['password', 'remember_token'];
    
    protected $casts = [
        'join_date' => 'date',
        'salary' => 'decimal:2'
    ];

    public function findForPassport($identifier)
    {
        return $this->where('nip', $identifier)->first();
    }

    // Relationships
    public function karyawan()
    {
        return $this->hasOne(Karyawan::class, 'user_id');
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class, 'user_id');
    }

    public function pengajuans()
    {
        return $this->hasMany(Pengajuan::class, 'user_id');
    }

    public function salaryDeductions()
    {
        return $this->hasMany(SalaryDeduction::class, 'user_id');
    }

    public function getNetSalaryAttribute()
    {
        $totalDeductions = $this->salaryDeductions()
            ->whereMonth('deduction_date', now()->month)
            ->whereYear('deduction_date', now()->year)
            ->sum('amount');
        
        return $this->salary - $totalDeductions;
    }
}