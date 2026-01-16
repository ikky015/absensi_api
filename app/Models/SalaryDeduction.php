<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalaryDeduction extends Model
{
    protected $table = 'salary_deductions';
    
    protected $fillable = [
        'user_id',
        'attendance_id',
        'amount',
        'percentage',
        'reason',
        'deduction_date',
        'status'
    ];

    protected $casts = [
        'deduction_date' => 'date',
        'amount' => 'decimal:2',
        'percentage' => 'decimal:2'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function attendance()
    {
        return $this->belongsTo(Attendance::class, 'attendance_id');
    }
}